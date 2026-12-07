<?php

declare(strict_types=1);

class BrevoMailer
{
    private const API_BASE = 'https://api.brevo.com/v3';

    /**
     * Send a password-reset OTP email via Brevo Transactional Email API.
     *
     * @return array{success: bool, messageId?: string, error?: string}
     */
    public static function sendOtpEmail(string $recipientEmail, string $recipientName, string $otpCode): array
    {
        $apiKey      = self::getConfig('BREVO_API_KEY');
        $senderEmail = self::getConfig('BREVO_SENDER_EMAIL');
        $senderName  = self::getConfig('BREVO_SENDER_NAME', 'Admin Support');
        $appName     = self::getConfig('APP_NAME', 'EDTEC');

        if ($apiKey === '') {
            return ['success' => false, 'error' => 'Brevo API Key is missing. Ensure your .env file defines BREVO_API_KEY.'];
        }

        if ($senderEmail === '' || !filter_var($senderEmail, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'error' => 'Sender Email is missing or invalid. Ensure your .env file defines a valid BREVO_SENDER_EMAIL.'];
        }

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

        $payload = [
            'sender' => [
                'name'  => $senderName,
                'email' => $senderEmail,
            ],
            'replyTo' => [
                'name'  => $senderName,
                'email' => $senderEmail,
            ],
            'to' => [
                [
                    'email' => $recipientEmail,
                    'name'  => $safeName,
                ],
            ],
            'subject'     => "Your {$appName} Password Reset OTP Code",
            'htmlContent' => $htmlContent,
            'textContent' => $textContent,
            'tags'        => ['password-reset-otp'],
        ];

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

        $query = ['limit' => 5, 'sort' => 'desc'];
        if ($messageId !== '') {
            $query['messageId'] = $messageId;
        }
        if ($recipientEmail !== '') {
            $query['email'] = $recipientEmail;
        }

        $result = self::request('GET', '/smtp/statistics/events?' . http_build_query($query), $apiKey);
        if (!$result['ok'] || empty($result['data']['events']) || !is_array($result['data']['events'])) {
            return null;
        }

        $latest = $result['data']['events'][0];
        return [
            'event'  => (string) ($latest['event'] ?? 'unknown'),
            'reason' => (string) ($latest['reason'] ?? ''),
            'date'   => (string) ($latest['date'] ?? ''),
        ];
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
