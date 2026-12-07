<?php

declare(strict_types=1);

class SmtpMailer
{
    /**
     * Send a multipart (plain-text + HTML) email over authenticated SMTP (STARTTLS or SSL).
     *
     * @param array{
     *     host: string,
     *     port: int,
     *     encryption: string,
     *     username: string,
     *     password: string,
     *     fromEmail: string,
     *     fromName: string,
     *     toEmail: string,
     *     toName: string,
     *     subject: string,
     *     htmlBody: string,
     *     textBody: string
     * } $config
     * @return array{success: bool, messageId?: string, error?: string}
     */
    public static function send(array $config): array
    {
        $host       = self::cleanHeader((string) ($config['host'] ?? ''));
        $port       = (int) ($config['port'] ?? 587);
        $encryption = strtolower(trim((string) ($config['encryption'] ?? ($port === 465 ? 'ssl' : 'tls'))));
        $username   = (string) ($config['username'] ?? '');
        $password   = (string) ($config['password'] ?? '');
        $fromEmail  = self::cleanHeader((string) ($config['fromEmail'] ?? ''));
        $fromName   = self::cleanHeader((string) ($config['fromName'] ?? ''));
        $toEmail    = self::cleanHeader((string) ($config['toEmail'] ?? ''));
        $toName     = self::cleanHeader((string) ($config['toName'] ?? ''));
        $subject    = self::cleanHeader((string) ($config['subject'] ?? ''));
        $htmlBody   = (string) ($config['htmlBody'] ?? '');
        $textBody   = (string) ($config['textBody'] ?? '');

        if ($host === '' || $username === '' || $password === '') {
            return ['success' => false, 'error' => 'SMTP configuration is incomplete (SMTP_HOST, SMTP_USER, SMTP_PASS required).'];
        }
        if (!filter_var($fromEmail, FILTER_VALIDATE_EMAIL) || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'error' => 'Invalid sender or recipient email address for SMTP.'];
        }

        $remote = ($encryption === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
        $socket = @stream_socket_client($remote, $errno, $errstr, 15);
        if (!is_resource($socket)) {
            return ['success' => false, 'error' => "SMTP connection failed: {$errstr} ({$errno})."];
        }

        stream_set_timeout($socket, 20);

        try {
            self::expect($socket, [220]);
            $ehloHost = preg_replace('/[^a-zA-Z0-9.-]/', '', $_SERVER['SERVER_NAME'] ?? 'localhost') ?: 'localhost';
            self::command($socket, "EHLO {$ehloHost}", [250]);

            if ($encryption === 'tls') {
                self::command($socket, 'STARTTLS', [220]);
                $cryptoOk = @stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
                if ($cryptoOk !== true) {
                    throw new \RuntimeException('Failed to establish STARTTLS encryption with SMTP server.');
                }
                self::command($socket, "EHLO {$ehloHost}", [250]);
            }

            self::command($socket, 'AUTH LOGIN', [334]);
            self::command($socket, base64_encode($username), [334]);
            self::command($socket, base64_encode($password), [235]);

            self::command($socket, "MAIL FROM:<{$fromEmail}>", [250]);
            self::command($socket, "RCPT TO:<{$toEmail}>", [250, 251]);
            self::command($socket, 'DATA', [354]);

            $domainPart = strstr($fromEmail, '@') ?: '@localhost';
            $messageId  = '<' . bin2hex(random_bytes(12)) . $domainPart . '>';
            $rawMessage = self::buildMimeMessage([
                'messageId' => $messageId,
                'fromEmail' => $fromEmail,
                'fromName'  => $fromName,
                'toEmail'   => $toEmail,
                'toName'    => $toName,
                'subject'   => $subject,
                'htmlBody'  => $htmlBody,
                'textBody'  => $textBody,
            ]);

            $stuffed = preg_replace('/^\./m', '..', $rawMessage) ?? $rawMessage;
            fwrite($socket, $stuffed . "\r\n.\r\n");
            self::expect($socket, [250]);

            @fwrite($socket, "QUIT\r\n");
            fclose($socket);

            return ['success' => true, 'messageId' => 'smtp:' . $messageId];
        } catch (\Throwable $e) {
            if (is_resource($socket)) {
                @fwrite($socket, "QUIT\r\n");
                fclose($socket);
            }
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * @param array<string, string> $data
     */
    private static function buildMimeMessage(array $data): string
    {
        $boundary = 'bnd_' . bin2hex(random_bytes(12));
        $fromHeader = $data['fromName'] !== ''
            ? self::encodeHeader($data['fromName']) . " <{$data['fromEmail']}>"
            : $data['fromEmail'];
        $toHeader = $data['toName'] !== '' && $data['toName'] !== $data['toEmail']
            ? self::encodeHeader($data['toName']) . " <{$data['toEmail']}>"
            : $data['toEmail'];

        $headers = [
            'Date: ' . date('r'),
            'Message-ID: ' . $data['messageId'],
            'From: ' . $fromHeader,
            'Reply-To: ' . $fromHeader,
            'To: ' . $toHeader,
            'Subject: ' . self::encodeHeader($data['subject']),
            'MIME-Version: 1.0',
            "Content-Type: multipart/alternative; boundary=\"{$boundary}\"",
        ];

        $body = "--{$boundary}\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($data['textBody'])) . "\r\n"
            . "--{$boundary}\r\n"
            . "Content-Type: text/html; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($data['htmlBody'])) . "\r\n"
            . "--{$boundary}--";

        return implode("\r\n", $headers) . "\r\n\r\n" . $body;
    }

    /**
     * @param resource $socket
     * @param int[] $expectedCodes
     */
    private static function command($socket, string $cmd, array $expectedCodes): string
    {
        fwrite($socket, $cmd . "\r\n");
        return self::expect($socket, $expectedCodes);
    }

    /**
     * @param resource $socket
     * @param int[] $expectedCodes
     */
    private static function expect($socket, array $expectedCodes): string
    {
        $fullResponse = '';
        $code = 0;

        while (($line = fgets($socket, 2048)) !== false) {
            $fullResponse .= $line;
            if (preg_match('/^(\d{3})([\s-])/', $line, $m)) {
                $code = (int) $m[1];
                if ($m[2] === ' ') {
                    break;
                }
            } else {
                break;
            }
        }

        if ($code === 0 || !in_array($code, $expectedCodes, true)) {
            $msg = trim($fullResponse) !== '' ? trim($fullResponse) : 'No response from SMTP server.';
            throw new \RuntimeException("SMTP error ({$code}): {$msg}");
        }

        return $fullResponse;
    }

    private static function cleanHeader(string $value): string
    {
        return trim(str_replace(["\r", "\n"], '', $value));
    }

    private static function encodeHeader(string $value): string
    {
        if (preg_match('/[^\x20-\x7E]/', $value)) {
            return '=?UTF-8?B?' . base64_encode($value) . '?=';
        }
        return $value;
    }
}
