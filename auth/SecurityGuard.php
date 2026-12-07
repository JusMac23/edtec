<?php

declare(strict_types=1);

/**
 * SecurityGuard — Centralized security helper for the admin login flow.
 *
 * Provides:
 *  - CSRF token generation & validation
 *  - IP-based & email-based brute-force rate limiting
 *  - Account lockout with progressive delay messaging
 *  - Login attempt logging (success & failure)
 *  - Client IP detection (proxy-aware)
 *  - Security headers injection
 */
class SecurityGuard
{
    // ── Configurable thresholds ──────────────────────────────────────────
    private const MAX_ATTEMPTS_PER_IP    = 10;  // Max failed attempts per IP within window
    private const MAX_ATTEMPTS_PER_EMAIL = 5;   // Max failed attempts per email within window
    private const LOCKOUT_WINDOW_MINUTES = 15;  // Sliding window duration in minutes
    private const CSRF_TOKEN_NAME        = 'csrf_admin_login';

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // ═════════════════════════════════════════════════════════════════════
    //  CSRF TOKEN MANAGEMENT
    // ═════════════════════════════════════════════════════════════════════

    /**
     * Generate a cryptographically secure CSRF token and store it in the session.
     */
    public function generateCsrfToken(): string
    {
        $token = bin2hex(random_bytes(32));
        $_SESSION[self::CSRF_TOKEN_NAME] = $token;
        return $token;
    }

    /**
     * Validate the submitted CSRF token against the session token.
     * Uses hash_equals() to prevent timing-based leakage.
     */
    public function validateCsrfToken(string $submittedToken): bool
    {
        $sessionToken = $_SESSION[self::CSRF_TOKEN_NAME] ?? '';

        if (empty($sessionToken) || empty($submittedToken)) {
            return false;
        }

        $valid = hash_equals($sessionToken, $submittedToken);

        // Rotate token after each validation attempt (one-time use tokens)
        unset($_SESSION[self::CSRF_TOKEN_NAME]);

        return $valid;
    }

    // ═════════════════════════════════════════════════════════════════════
    //  BRUTE-FORCE RATE LIMITING
    // ═════════════════════════════════════════════════════════════════════

    /**
     * Count failed login attempts for a given IP within the lockout window.
     */
    public function getFailedAttemptsByIp(string $ip): int
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM login_attempts 
             WHERE ip_address = :ip 
               AND is_successful = 0 
               AND attempted_at > NOW() - INTERVAL :window MINUTE"
        );
        $stmt->execute([
            'ip'     => $ip,
            'window' => self::LOCKOUT_WINDOW_MINUTES,
        ]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Count failed login attempts for a given email within the lockout window.
     */
    public function getFailedAttemptsByEmail(string $email): int
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM login_attempts 
             WHERE email = :email 
               AND is_successful = 0 
               AND attempted_at > NOW() - INTERVAL :window MINUTE"
        );
        $stmt->execute([
            'email'  => $email,
            'window' => self::LOCKOUT_WINDOW_MINUTES,
        ]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Check if the IP address is currently locked out.
     */
    public function isIpLocked(string $ip): bool
    {
        return $this->getFailedAttemptsByIp($ip) >= self::MAX_ATTEMPTS_PER_IP;
    }

    /**
     * Check if the email account is currently locked out.
     */
    public function isEmailLocked(string $email): bool
    {
        return $this->getFailedAttemptsByEmail($email) >= self::MAX_ATTEMPTS_PER_EMAIL;
    }

    /**
     * Calculate remaining lockout time in minutes for an IP or email.
     */
    public function getRemainingLockoutMinutes(string $ip, string $email = ''): int
    {
        // Find the earliest attempt still within the window — that's when lockout started
        $conditions = ["ip_address = :ip"];
        $params = ['ip' => $ip, 'window' => self::LOCKOUT_WINDOW_MINUTES];

        if (!empty($email)) {
            // Check both IP and email, use whichever has the oldest first attempt
            $stmt = $this->pdo->prepare(
                "SELECT MIN(attempted_at) AS oldest FROM login_attempts 
                 WHERE (ip_address = :ip OR email = :email) 
                   AND is_successful = 0 
                   AND attempted_at > NOW() - INTERVAL :window MINUTE"
            );
            $stmt->execute([
                'ip'     => $ip,
                'email'  => $email,
                'window' => self::LOCKOUT_WINDOW_MINUTES,
            ]);
        } else {
            $stmt = $this->pdo->prepare(
                "SELECT MIN(attempted_at) AS oldest FROM login_attempts 
                 WHERE ip_address = :ip 
                   AND is_successful = 0 
                   AND attempted_at > NOW() - INTERVAL :window MINUTE"
            );
            $stmt->execute(['ip' => $ip, 'window' => self::LOCKOUT_WINDOW_MINUTES]);
        }

        $row = $stmt->fetch();
        if (!$row || !$row['oldest']) {
            return 0;
        }

        $oldestTime = strtotime($row['oldest']);
        $unlockTime = $oldestTime + (self::LOCKOUT_WINDOW_MINUTES * 60);
        $remaining  = $unlockTime - time();

        return max(1, (int) ceil($remaining / 60));
    }

    /**
     * Log a login attempt (success or failure) for audit and rate limiting.
     */
    public function logAttempt(string $ip, string $email, bool $success): void
    {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO login_attempts (ip_address, email, is_successful, user_agent, attempted_at) 
                 VALUES (:ip, :email, :success, :ua, NOW())"
            );
            $stmt->execute([
                'ip'      => $ip,
                'email'   => $email,
                'success' => $success ? 1 : 0,
                'ua'      => substr($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown', 0, 512),
            ]);
        } catch (\PDOException $e) {
            // Never let logging failures break the login flow
            error_log("SecurityGuard: Failed to log login attempt: " . $e->getMessage());
        }
    }

    /**
     * Clear failed attempts after a successful login (optional — keeps IP clean).
     */
    public function clearFailedAttempts(string $ip, string $email): void
    {
        try {
            $stmt = $this->pdo->prepare(
                "DELETE FROM login_attempts 
                 WHERE ip_address = :ip AND email = :email AND is_successful = 0"
            );
            $stmt->execute(['ip' => $ip, 'email' => $email]);
        } catch (\PDOException $e) {
            error_log("SecurityGuard: Failed to clear login attempts: " . $e->getMessage());
        }
    }

    // ═════════════════════════════════════════════════════════════════════
    //  CLIENT IP DETECTION
    // ═════════════════════════════════════════════════════════════════════

    /**
     * Get the real client IP address, considering reverse proxies.
     * Validates and sanitizes to prevent IP spoofing via header injection.
     */
    public static function getClientIp(): string
    {
        $headers = [
            'HTTP_CF_CONNECTING_IP',    // Cloudflare
            'HTTP_X_FORWARDED_FOR',     // Standard proxy header
            'HTTP_X_REAL_IP',           // Nginx reverse proxy
            'REMOTE_ADDR',             // Direct connection fallback
        ];

        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                // X-Forwarded-For can contain comma-separated IPs — take the first (client)
                $ip = trim(explode(',', $_SERVER[$header])[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }

        // Fallback to REMOTE_ADDR without private-range restriction (for localhost dev)
        return filter_var($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', FILTER_VALIDATE_IP) ?: '0.0.0.0';
    }

    // ═════════════════════════════════════════════════════════════════════
    //  SECURITY HEADERS
    // ═════════════════════════════════════════════════════════════════════

    /**
     * Send hardened HTTP security headers for the login page.
     */
    public static function sendSecurityHeaders(): void
    {
        // Prevent clickjacking via iframe embedding
        header('X-Frame-Options: DENY');

        // Prevent MIME-type sniffing exploits
        header('X-Content-Type-Options: nosniff');

        // Enable browser XSS filter (defense-in-depth for older browsers)
        header('X-XSS-Protection: 1; mode=block');

        // Prevent referrer leakage of the login page URL
        header('Referrer-Policy: no-referrer');

        // Enforce strict permissions policy — disable unnecessary browser APIs
        header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');

        // Content Security Policy — restrict script/style/font sources while allowing Google Fonts Inter
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data:; frame-ancestors 'none'; form-action 'self';");

        // Prevent caching of login pages (sensitive data)
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
    }

    // ═════════════════════════════════════════════════════════════════════
    //  INPUT VALIDATION
    // ═════════════════════════════════════════════════════════════════════

    /**
     * Sanitize and validate an email address strictly.
     */
    public static function sanitizeEmail(string $email): string|false
    {
        $email = trim($email);
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        return filter_var($email, FILTER_VALIDATE_EMAIL) ?: false;
    }
}
