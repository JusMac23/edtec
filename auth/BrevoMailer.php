<?php

declare(strict_types=1);

require_once __DIR__ . '/SmtpMailer.php';

class BrevoMailer
{
    private const API_BASE = 'https://api.brevo.com/v3';

    /**
     * Send a password-reset OTP email via SMTP (when configured) or Brevo Transactional Email API.
     *
     * @return array{success: bool, messageId?: string, error?: string}
     */
    public static function sendOtpEmail(string $recipientEmail, string $recipientName, string $otpCode): array
    {
        $appName  = self::getConfig('APP_NAME', 'EDTEC');
        $safeName = trim($recipientName) !== '' ? trim($recipientName) : $recipientEmail;
        $safeOtp  = htmlspecialchars($otpCode, ENT_QUOTES, 'UTF-8');
        $safeApp  = htmlspecialchars($appName, ENT_QUOTES, 'UTF-8');
        $safeUser = htmlspecialchars($safeName, ENT_QUOTES, 'UTF-8');

        $htmlContent = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset OTP</title>
</head>
<body style="margin:0;padding:24px;background-color:#f8fafc;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
        <tr>
            <td style="padding:28px 28px 16px 28px;">
                <h2 style="margin:0 0 12px 0;font-size:20px;color:#0f172a;">Password Reset Verification</h2>
                <p style="margin:0 0 16px 0;font-size:14px;line-height:1.6;color:#475569;">Hello ' . $safeUser . ',</p>
                <p style="margin:0 0 20px 0;font-size:14px;line-height:1.6;color:#475569;">Use the One-Time Password (OTP) below to reset your ' . $safeApp . ' account password:</p>
                <div style="margin:0 0 20px 0;padding:16px;background-color:#eef2ff;border:1px solid #c7d2fe;border-radius:10px;text-align:center;">
                    <span style="font-size:28px;font-weight:700;letter-spacing:6px;color:#4f46e5;">' . $safeOtp . '</span>
                </div>
                <p style="margin:0 0 8px 0;font-size:13px;line-height:1.5;color:#64748b;">This code expires in <strong>15 minutes</strong>.</p>
                <p style="margin:0;font-size:13px;line-height:1.5;color:#64748b;">If you did not request a password reset, you can safely ignore this email.</p>
            </td>
        </tr>
    </table>
</body>
</html>';

        $textContent = "Password Reset Verification\n\n"
            . "Hello {$safeName},\n\n"
            . "Your One-Time Password (OTP) to reset your {$appName} account password is: {$otpCode}\n\n"
            . "This code expires in 15 minutes.\n"
            . "If you did not request this, you can safely ignore this email.\n";

        $subject = "Your {$appName} Password Reset OTP Code";

        return self::sendTransactionalEmail(
            $recipientEmail,
            $recipientName,
            $subject,
            $htmlContent,
            $textContent,
            ['password-reset-otp']
        );
    }

    /**
     * Send a transactional HTML/text email using the active SMTP or Brevo configuration.
     *
     * @param string[] $tags
     * @return array{success: bool, messageId?: string, error?: string}
     */
    public static function sendTransactionalEmail(
        string $recipientEmail,
        string $recipientName,
        string $subject,
        string $htmlContent,
        string $textContent,
        array $tags = []
    ): array {
        $driver      = strtolower(self::getConfig('MAIL_DRIVER', 'auto'));
        $smtpHost    = self::getConfig('SMTP_HOST');
        $smtpUser    = self::getConfig('SMTP_USER');
        $smtpPass    = self::getConfig('SMTP_PASS');

        $apiKey      = self::getConfig('BREVO_API_KEY');
        $senderEmail = self::getConfig('SMTP_FROM_EMAIL') ?: self::getConfig('BREVO_SENDER_EMAIL') ?: $smtpUser;
        $senderName  = self::getConfig('SMTP_FROM_NAME') ?: self::getConfig('BREVO_SENDER_NAME', 'Admin Support');
        $safeName    = trim($recipientName) !== '' ? trim($recipientName) : $recipientEmail;

        $useSmtp = ($driver === 'smtp') || ($driver === 'auto' && $smtpHost !== '' && $smtpUser !== '' && $smtpPass !== '');
        if ($useSmtp) {
            return SmtpMailer::send([
                'host'       => $smtpHost,
                'port'       => (int) self::getConfig('SMTP_PORT', '587'),
                'encryption' => self::getConfig('SMTP_ENCRYPTION', 'tls'),
                'username'   => $smtpUser,
                'password'   => $smtpPass,
                'fromEmail'  => $senderEmail,
                'fromName'   => $senderName,
                'toEmail'    => $recipientEmail,
                'toName'     => $safeName,
                'subject'    => $subject,
                'htmlBody'   => $htmlContent,
                'textBody'   => $textContent,
            ]);
        }

        $brevoSenderEmail = self::getConfig('BREVO_SENDER_EMAIL');
        $brevoSenderName  = self::getConfig('BREVO_SENDER_NAME', 'Admin Support');

        if ($apiKey === '') {
            return ['success' => false, 'error' => 'Brevo API Key is missing. Ensure your .env file defines BREVO_API_KEY.'];
        }

        if ($brevoSenderEmail === '' || !filter_var($brevoSenderEmail, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'error' => 'Sender Email is missing or invalid. Ensure your .env file defines a valid BREVO_SENDER_EMAIL.'];
        }

        $blockedInfo = self::getBlockedContactInfo($recipientEmail);
        if ($blockedInfo !== null) {
            return [
                'success' => false,
                'error'   => "Brevo cannot deliver to {$recipientEmail} because it is on Brevo's Blocked Contacts list ("
                    . self::formatBlockedReason($blockedInfo)
                    . '). Verify that the email address exists, then unblock it in Brevo (Transactional -> Settings -> Blocked contacts) or use another valid email.',
            ];
        }

        $recipientEntry = ['email' => $recipientEmail];
        if (trim($recipientName) !== '') {
            $recipientEntry['name'] = trim($recipientName);
        }

        $payload = [
            'sender' => [
                'name'  => $brevoSenderName,
                'email' => $brevoSenderEmail,
            ],
            'replyTo' => [
                'name'  => $brevoSenderName,
                'email' => $brevoSenderEmail,
            ],
            'to'          => [$recipientEntry],
            'subject'     => $subject,
            'htmlContent' => $htmlContent,
            'textContent' => $textContent,
        ];
        if (!empty($tags)) {
            $payload['tags'] = array_values($tags);
        }

        $result = self::request('POST', '/smtp/email', $apiKey, $payload);

        if (!$result['ok']) {
            return ['success' => false, 'error' => $result['error']];
        }

        return [
            'success'   => true,
            'messageId' => (string) ($result['data']['messageId'] ?? ''),
        ];
    }

    /**
     * Fetch the latest transactional delivery event for a sent message from Brevo.
     *
     * @return array{event: string, reason: string, date: string}|null
     */
    public static function getDeliveryStatus(string $messageId, string $recipientEmail): ?array
    {
        $apiKey = self::getConfig('BREVO_API_KEY');
        if ($apiKey === '' || ($messageId === '' && $recipientEmail === '')) {
            return null;
        }

        $queries = [];
        if ($messageId !== '') {
            $byId = ['limit' => 10, 'sort' => 'desc', 'messageId' => $messageId];
            if ($recipientEmail !== '') {
                $byId['email'] = $recipientEmail;
            }
            $queries[] = $byId;
        }
        if ($recipientEmail !== '') {
            $queries[] = ['limit' => 10, 'sort' => 'desc', 'email' => $recipientEmail];
        }

        foreach ($queries as $query) {
            $result = self::request('GET', '/smtp/statistics/events?' . http_build_query($query), $apiKey);
            if ($result['ok'] && !empty($result['data']['events']) && is_array($result['data']['events'])) {
                $best = self::pickBestEvent($result['data']['events']);
                if ($best !== null) {
                    $eventName = (string) ($best['event'] ?? 'unknown');
                    $reason    = (string) ($best['reason'] ?? '');
                    if (strtolower($eventName) === 'blocked' && $reason === '' && $recipientEmail !== '') {
                        $blockedInfo = self::getBlockedContactInfo($recipientEmail);
                        if ($blockedInfo !== null) {
                            $reason = self::formatBlockedReason($blockedInfo);
                        }
                    }
                    return [
                        'event'  => $eventName,
                        'reason' => $reason,
                        'date'   => (string) ($best['date'] ?? ''),
                    ];
                }
            }
        }

        return null;
    }

    /**
     * Look up whether a recipient address is on Brevo's Transactional Blocked Contacts list.
     *
     * @return array{code: string, message: string, blockedAt: string}|null
     */
    public static function getBlockedContactInfo(string $recipientEmail): ?array
    {
        $apiKey = self::getConfig('BREVO_API_KEY');
        $target = strtolower(trim($recipientEmail));
        if ($apiKey === '' || $target === '') {
            return null;
        }

        $limit = 50;
        for ($page = 0; $page < 10; $page++) {
            $offset = $page * $limit;
            $result = self::request('GET', "/smtp/blockedContacts?limit={$limit}&offset={$offset}", $apiKey);
            $contacts = $result['ok'] ? ($result['data']['contacts'] ?? null) : null;
            if (!is_array($contacts) || count($contacts) === 0) {
                return null;
            }

            foreach ($contacts as $entry) {
                if (strtolower(trim((string) ($entry['email'] ?? ''))) === $target) {
                    $rawReason = $entry['reason'] ?? '';
                    $code      = is_array($rawReason) ? (string) ($rawReason['code'] ?? '') : '';
                    $message   = is_array($rawReason) ? (string) ($rawReason['message'] ?? '') : (string) $rawReason;
                    return [
                        'code'      => $code,
                        'message'   => $message,
                        'blockedAt' => (string) ($entry['blockedAt'] ?? ''),
                    ];
                }
            }

            if (count($contacts) < $limit) {
                return null;
            }
        }

        return null;
    }

    /**
     * Check whether the configured BREVO_SENDER_EMAIL domain is authenticated (DKIM/DMARC) in Brevo.
     */
    public static function getSenderDomainWarning(): ?string
    {
        $apiKey      = self::getConfig('BREVO_API_KEY');
        $senderEmail = self::getConfig('BREVO_SENDER_EMAIL');
        if ($apiKey === '' || $senderEmail === '' || strpos($senderEmail, '@') === false) {
            return null;
        }

        $domain = strtolower(substr(strrchr($senderEmail, '@') ?: '', 1));
        if ($domain === '') {
            return null;
        }

        $result = self::request('GET', '/senders/domains', $apiKey);
        if (!$result['ok'] || !isset($result['data']['domains']) || !is_array($result['data']['domains'])) {
            return null;
        }

        $matched = null;
        foreach ($result['data']['domains'] as $entry) {
            if (strtolower((string) ($entry['domain_name'] ?? '')) === $domain) {
                $matched = $entry;
                break;
            }
        }

        if ($matched === null) {
            return "Sender domain '{$domain}' is not added/authenticated in Brevo Domains, so external providers like gmail.com may bounce or block emails from {$senderEmail}.";
        }

        $authenticated = (bool) ($matched['authenticated'] ?? false);
        $verified      = (bool) ($matched['verified'] ?? false);
        if (!$authenticated || !$verified) {
            return "Sender domain '{$domain}' is not fully authenticated (DKIM/DMARC) in Brevo.";
        }

        $detail = self::request('GET', '/senders/domains/' . rawurlencode($domain), $apiKey);
        $records = $detail['ok'] ? ($detail['data']['dns_records'] ?? null) : null;
        if (is_array($records)) {
            $failing = [];
            foreach (['dkim_record', 'dkim1Record', 'dkim2Record', 'dmarc_record'] as $key) {
                $rec = $records[$key] ?? null;
                if (is_array($rec) && array_key_exists('status', $rec) && $rec['status'] === false) {
                    $host = (string) ($rec['host_name'] ?? $key);
                    $failing[] = $host;
                }
            }
            if ($failing !== []) {
                $list = implode(', ', $failing);
                return "Sender domain '{$domain}' has unverified DNS record(s) in Brevo ({$list}), which can reduce Inbox delivery on external providers like gmail.com.";
            }
        }

        return null;
    }

    /**
     * Pick the most informative/final delivery event when Brevo logs multiple events at the same timestamp.
     *
     * @param array<int, array<string, mixed>> $events
     * @return array<string, mixed>|null
     */
    private static function pickBestEvent(array $events): ?array
    {
        $priorityMap = [
            'opened'        => 4,
            'clicks'        => 4,
            'click'         => 4,
            'delivered'     => 3,
            'hardbounces'   => 3,
            'hard_bounce'   => 3,
            'softbounces'   => 3,
            'soft_bounce'   => 3,
            'blocked'       => 3,
            'invalid'       => 3,
            'invalid_email' => 3,
            'error'         => 3,
            'spam'          => 3,
            'unsubscribed'  => 3,
            'deferred'      => 2,
            'requests'      => 1,
        ];

        $best     = null;
        $bestTs   = -1;
        $bestRank = -1;

        foreach ($events as $ev) {
            if (!is_array($ev)) {
                continue;
            }
            $ts   = strtotime((string) ($ev['date'] ?? '')) ?: 0;
            $name = strtolower((string) ($ev['event'] ?? ''));
            $rank = $priorityMap[$name] ?? 0;

            if ($best === null || $ts > $bestTs || ($ts === $bestTs && $rank > $bestRank)) {
                $best     = $ev;
                $bestTs   = $ts;
                $bestRank = $rank;
            }
        }

        return $best;
    }

    /**
     * @param array{code: string, message: string, blockedAt: string} $info
     */
    private static function formatBlockedReason(array $info): string
    {
        $parts = [];
        if ($info['code'] !== '') {
            $parts[] = $info['code'];
        }
        if ($info['message'] !== '') {
            $parts[] = $info['message'];
        }
        if ($info['blockedAt'] !== '') {
            $parts[] = 'blocked since ' . $info['blockedAt'];
        }
        return $parts !== [] ? implode(' — ', $parts) : 'recipient previously bounced or was blocked';
    }

    private static function getConfig(string $key, string $default = ''): string
    {
        $val = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($val === false || $val === null) {
            return $default;
        }
        $trimmed = trim((string) $val);
        return $trimmed !== '' ? $trimmed : $default;
    }

    /**
     * @return array{ok: bool, data?: array, error?: string}
     */
    private static function request(string $method, string $path, string $apiKey, ?array $payload = null): array
    {
        if (!function_exists('curl_init')) {
            return ['ok' => false, 'error' => 'PHP cURL extension is not enabled.'];
        }

        $ch = curl_init(self::API_BASE . $path);
        if ($ch === false) {
            return ['ok' => false, 'error' => 'Failed to initialize cURL request.'];
        }

        $headers = [
            'accept: application/json',
            'api-key: ' . $apiKey,
        ];

        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => 20,
        ];

        if ($method === 'POST') {
            $headers[] = 'content-type: application/json';
            $options[CURLOPT_POST]       = true;
            $options[CURLOPT_POSTFIELDS] = json_encode($payload);
        }

        $options[CURLOPT_HTTPHEADER] = $headers;
        curl_setopt_array($ch, $options);

        $response  = curl_exec($ch);
        $httpCode  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError !== '') {
            return ['ok' => false, 'error' => 'cURL Network Error: ' . $curlError];
        }

        $decoded = is_string($response) ? json_decode($response, true) : null;
        if ($httpCode >= 200 && $httpCode < 300) {
            return ['ok' => true, 'data' => is_array($decoded) ? $decoded : []];
        }

        $apiMsg = is_array($decoded) ? ($decoded['message'] ?? '') : '';
        return [
            'ok'    => false,
            'error' => $apiMsg !== '' ? $apiMsg : "Brevo API request failed (HTTP {$httpCode}).",
        ];
    }
}
