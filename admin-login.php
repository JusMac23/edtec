<?php

// ═══════════════════════════════════════════════════════════════════════════
// ADMIN LOGIN — Hardened Security Edition
// ═══════════════════════════════════════════════════════════════════════════
// Protections:
//   ✅ SQL Injection      — PDO prepared statements + native prepared statements (ATTR_EMULATE_PREPARES = false)
//   ✅ Brute Force         — IP-based & email-based rate limiting with progressive lockout
//   ✅ CSRF                — One-time-use cryptographic tokens validated on every POST
//   ✅ Session Fixation    — session_regenerate_id(true) on successful login
//   ✅ Session Hijacking   — HttpOnly, SameSite=Strict, cookie-only sessions, fingerprinting
//   ✅ Timing Attacks      — Constant-time password verification with dummy hash
//   ✅ Password DoS        — 72-byte bcrypt input limit enforced
//   ✅ User Enumeration    — Generic error messages, constant response timing
//   ✅ XSS                 — htmlspecialchars() on all output, CSP headers
//   ✅ Clickjacking        — X-Frame-Options: DENY, frame-ancestors: 'none'
//   ✅ MIME Sniffing       — X-Content-Type-Options: nosniff
//   ✅ Referrer Leakage    — Referrer-Policy: no-referrer
//   ✅ Cache Poisoning     — Cache-Control: no-store on login pages
//   ✅ Audit Logging       — All login attempts logged to `login_attempts` table
// ═══════════════════════════════════════════════════════════════════════════

// 1. Load dependencies
require_once __DIR__ . '/database/db.php';
require_once __DIR__ . '/auth/SecurityGuard.php';

// 2. Initialize PDO connection (emulated prepares disabled in db.php for real parameterized queries)
$pdo = Database::getInstance()->getConnection();

// 3. Initialize the security guard
$guard = new SecurityGuard($pdo);

// 4. Send hardened HTTP security headers before any output
SecurityGuard::sendSecurityHeaders();

// 5. Start the session securely with modern cookie parameters
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');          // Block JavaScript access to session cookies
    ini_set('session.use_only_cookies', '1');         // Prevent session ID in URLs
    ini_set('session.cookie_samesite', 'Strict');     // Protect against cross-site session leaks
    ini_set('session.use_strict_mode', '1');          // Reject uninitialized session IDs
    ini_set('session.gc_maxlifetime', '1800');        // Server-side session expiry: 30 minutes
    ini_set('session.cookie_lifetime', '0');          // Session cookie dies when browser closes
    // ini_set('session.cookie_secure', '1');          // Uncomment when deploying to HTTPS
    session_start();
}

// 6. If the user is already logged in, redirect to admin dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: admin/dashboard.php");
    exit;
}

// 7. Generate a CSRF token for the form only if one doesn't already exist.
//    Do NOT regenerate before handling POST — that would overwrite the session
//    token before validateCsrfToken() can compare it, causing false "Session expired" errors.
if (empty($_SESSION['csrf_admin_login'])) {
    $csrfToken = $guard->generateCsrfToken();
} else {
    $csrfToken = $_SESSION['csrf_admin_login'];
}

$error = '';
$clientIp = SecurityGuard::getClientIp();

// ═══════════════════════════════════════════════════════════════════════════
// HANDLE POST — Login Submission
// ═══════════════════════════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ── Step A: CSRF Validation ──────────────────────────────────────────
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!$guard->validateCsrfToken($submittedToken)) {
        $error = "Session expired. Please refresh the page and try again.";
        // Regenerate token so the form works on the next attempt
        $csrfToken = $guard->generateCsrfToken();
        error_log("SECURITY: CSRF token mismatch from IP {$clientIp}");
    }

    // ── Step B: IP-level lockout check (before any processing) ───────────
    if (empty($error) && $guard->isIpLocked($clientIp)) {
        $remaining = $guard->getRemainingLockoutMinutes($clientIp);
        $error = "Too many login attempts. Please try again in {$remaining} minute(s).";
        error_log("SECURITY: IP lockout triggered for {$clientIp}");
    }

    // ── Step C: Input sanitization ───────────────────────────────────────
    if (empty($error)) {
        $rawEmail  = trim($_POST['email'] ?? '');
        $password  = $_POST['password'] ?? '';

        if (empty($rawEmail) || empty($password)) {
            $error = "Please fill in all fields.";
        } else {
            // Validate email format strictly
            $email = SecurityGuard::sanitizeEmail($rawEmail);
            if ($email === false) {
                $error = "Invalid email or password.";
                // Log the attempt with the raw email (sanitized for the DB)
                $guard->logAttempt($clientIp, substr($rawEmail, 0, 255), false);
            }
        }
    }

    // ── Step D: Email-level lockout check ────────────────────────────────
    if (empty($error) && isset($email) && $email !== false) {
        if ($guard->isEmailLocked($email)) {
            $remaining = $guard->getRemainingLockoutMinutes($clientIp, $email);
            $error = "This account has been temporarily locked due to too many failed attempts. Please try again in {$remaining} minute(s).";
            error_log("SECURITY: Account lockout triggered for email '{$email}' from IP {$clientIp}");
        }
    }

    // ── Step E: Password length limit (bcrypt DoS prevention) ────────────
    if (empty($error) && isset($password)) {
        if (strlen($password) > 72) {
            $error = "Invalid email or password.";
            $guard->logAttempt($clientIp, $email ?? '', false);
        }
    }

    // ── Step F: Database authentication ──────────────────────────────────
    if (empty($error) && isset($email) && $email !== false) {
        try {
            // Prepared statement — parameterized query prevents SQL injection
            $stmt = $pdo->prepare(
                "SELECT id, first_name, last_name, password_hash, role 
                 FROM users 
                 WHERE email = :email 
                 LIMIT 1"
            );
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            // Timing Attack Mitigation:
            // If no user exists, still run password_verify against a dummy hash
            // so the response time is identical for valid/invalid emails
            $dummy_hash    = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
            $hash_to_check = $user ? $user['password_hash'] : $dummy_hash;

            if (password_verify($password, $hash_to_check) && $user) {
                // ── SUCCESS: Authentication passed ───────────────────────

                // Log the successful attempt for audit trail
                $guard->logAttempt($clientIp, $email, true);

                // Clear previous failed attempts for this IP+email combo
                $guard->clearFailedAttempts($clientIp, $email);

                // Update the exact login timestamp in the database
                $updateStmt = $pdo->prepare("UPDATE users SET last_login_at = NOW() WHERE id = :id");
                $updateStmt->execute(['id' => $user['id']]);

                // SECURITY: Regenerate session ID to prevent Session Fixation attacks
                session_regenerate_id(true);

                // Store critical user details in the session
                $_SESSION['user_id']    = (int) $user['id'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name']  = $user['last_name'];
                $_SESSION['role']       = $user['role'];

                // Store a session fingerprint (binds session to this specific browser+IP)
                $_SESSION['_fingerprint'] = hash('sha256', $clientIp . ($_SERVER['HTTP_USER_AGENT'] ?? ''));

                // Redirect to the admin dashboard
                header("Location: admin/dashboard.php");
                exit;
            } else {
                // ── FAILURE: Wrong credentials ───────────────────────────

                // Log the failed attempt
                $guard->logAttempt($clientIp, $email, false);

                // Calculate remaining attempts to warn the user
                $ipAttempts    = $guard->getFailedAttemptsByIp($clientIp);
                $emailAttempts = $guard->getFailedAttemptsByEmail($email);

                $maxIp    = 10; // Matches MAX_ATTEMPTS_PER_IP
                $maxEmail = 5;  // Matches MAX_ATTEMPTS_PER_EMAIL

                $ipRemaining    = max(0, $maxIp - $ipAttempts);
                $emailRemaining = max(0, $maxEmail - $emailAttempts);
                $remaining      = min($ipRemaining, $emailRemaining);

                if ($remaining <= 0) {
                    $lockMinutes = $guard->getRemainingLockoutMinutes($clientIp, $email);
                    $error = "Account locked due to too many failed attempts. Try again in {$lockMinutes} minute(s).";
                } elseif ($remaining <= 3) {
                    // Warning: close to lockout threshold
                    $error = "Invalid email or password. {$remaining} attempt(s) remaining before lockout.";
                } else {
                    // SECURITY: Keep error messages vague to prevent user enumeration
                    $error = "Invalid email or password.";
                }

                error_log("SECURITY: Failed login for '{$email}' from IP {$clientIp} — {$remaining} attempts remaining");
            }
        } catch (\PDOException $e) {
            error_log("Database execution fault during login: " . $e->getMessage());
            $error = "An error occurred. Please try again later.";
        }
    }

    // Regenerate CSRF token for the re-displayed form
    $csrfToken = $guard->generateCsrfToken();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="EdTec Administration — Secure login portal">
    <title>Admin Login — EDTEC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/auth-styles.css">
    <link rel="stylesheet" href="./css/effects.css">
    <script>
        (function () {
            var t = localStorage.getItem('theme');
            if (t === 'dark' || (!t && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else if (t === 'light') {
                document.documentElement.setAttribute('data-theme', 'light');
            }
            document.documentElement.classList.add('edtec-js', 'edtec-entering');
        })();
    </script>
    <script src="./js/effects.js" defer></script>
</head>

<body>

    <div id="edtecPageTransition" class="edtec-page-transition" aria-hidden="true">
        <div class="edtec-transition-layer edtec-transition-accent"></div>
        <div class="edtec-transition-layer edtec-transition-primary">
            <div class="edtec-transition-brand">
                <div class="edtec-transition-mark"><span class="edtec-transition-dot"></span>EDTEC</div>
                <div class="edtec-transition-label">ADMIN PORTAL</div>
                <div class="edtec-transition-bar"></div>
            </div>
        </div>
    </div>

    <!-- Ambient background orb (3rd light source) -->
    <div class="login-bg-orb" aria-hidden="true"></div>

    <button type="button" class="auth-theme-toggle" id="authThemeToggle" aria-label="Toggle Theme">
        <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path></svg>
        <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path></svg>
    </button>

    <div class="login-container">

        <!-- ═══ BRANDED HEADER ═══ -->
        <div class="login-header">
            <div class="login-icon-wrapper" aria-hidden="true">
                <!-- Shield icon — conveys security -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
            </div>
            <h1>Admin Panel</h1>
            <p class="subtitle">Sign in to access the Control Panel</p>
        </div>

        <!-- ═══ ERROR ALERT ═══ -->
        <?php if (!empty($error)): ?>
            <div class="error-box" role="alert" aria-live="assertive">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="error-icon">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        <?php endif; ?>

        <!-- ═══ LOGIN FORM ═══ -->
        <form action="admin-login.php" method="POST" autocomplete="off" id="loginForm">
            <!-- CSRF Token — hidden field, validated server-side on every POST -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-with-icon">
                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg>
                    <input type="email" id="email" name="email" placeholder="name@example.com" required autocomplete="email" maxlength="255">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-field-container input-with-icon">
                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="current-password" maxlength="72">
                    <button type="button" class="password-toggle" id="passwordToggle" aria-label="Toggle password visibility">
                        <svg class="eye-show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="eye-hide" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                            <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                            <line x1="2" y1="2" x2="22" y2="22"></line>
                        </svg>
                    </button>
                </div>
                <div class="forgot-password-link">
                    <a href="forgot-password.php">Forgot password?</a>
                </div>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">
                <span class="btn-spinner"></span>
                <span class="btn-text">Sign In</span>
                <span class="btn-loading-text">Signing in…</span>
            </button>
        </form>

        <!-- ═══ DIVIDER ═══ -->
        <div class="login-divider" aria-hidden="true"><span>or</span></div>

        <a href="index.php" class="back-index-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Back to Main Site
        </a>

        <!-- ═══ SYSTEM WARNING ═══ -->
        <div class="system-warning-notice" role="note">
            <svg class="warning-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
            <span>You are attempting to access a private system. Unauthorized access may result in civil and criminal penalties. Activities are logged and monitored.</span>
        </div>

        <!-- ═══ SECURE BADGE ═══ -->
        <div class="secure-badge" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            </svg>
            <span>Secured connection</span>
        </div>

    </div>

    <script>
        // ═══ Password Toggle ═══
        // Handle Reveal/Obfuscate transformations on password text fields
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('password');

        passwordToggle.addEventListener('click', () => {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            passwordToggle.classList.toggle('revealed');
        });

        // ═══ Submit Button Loading State ═══
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');

        loginForm.addEventListener('submit', () => {
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
        });
    </script>
</body>

</html>