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
    <title>Admin Login - EDTEC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./public/assets/css/tailwind-site.css">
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

<body class="font-sans bg-linear-135 from-[#fff7ed] via-[#f8fafc] to-[#ffedd5] dark:from-[#020617] dark:via-[#0f172a] dark:to-[#1e293b] [background-size:400%_400%] animate-auth-gradient text-slate-900 dark:text-slate-50 flex justify-center items-center min-h-screen py-8 px-6 max-[520px]:p-4 max-[520px]:items-start max-[520px]:pt-8 relative overflow-x-hidden overflow-y-auto transition-colors duration-400 antialiased motion-reduce:[&_*]:!animate-none motion-reduce:[&_*]:!transition-none">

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

    <!-- Ambient background orbs -->
    <div class="fixed w-[500px] h-[500px] max-[520px]:w-[300px] max-[520px]:h-[300px] bg-amber-500/16 dark:bg-amber-400/10 rounded-full blur-[80px] -top-[10%] -left-[10%] z-0 pointer-events-none animate-auth-orb-1" aria-hidden="true"></div>
    <div class="fixed w-[400px] h-[400px] max-[520px]:w-[250px] max-[520px]:h-[250px] bg-orange-600/10 rounded-full blur-[80px] -bottom-[8%] -right-[8%] z-0 pointer-events-none animate-auth-orb-2" aria-hidden="true"></div>
    <div class="fixed w-[350px] h-[350px] bg-slate-900/8 dark:bg-white/4 rounded-full blur-[80px] top-1/2 left-[60%] z-0 pointer-events-none animate-auth-orb-3" aria-hidden="true"></div>

    <button type="button" class="auth-theme-toggle" id="authThemeToggle" aria-label="Toggle Theme">
        <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path></svg>
        <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path></svg>
    </button>

    <div class="relative z-[1] bg-white/86 dark:bg-slate-900/88 backdrop-blur-lg backdrop-saturate-[1.8] border border-white/60 dark:border-white/10 rounded-3xl pt-11 px-10 pb-9 max-[520px]:pt-8 max-[520px]:px-6 max-[520px]:pb-7 max-[520px]:rounded-[20px] max-[380px]:py-6 max-[380px]:px-5 max-[380px]:rounded-2xl w-full max-w-[460px] max-[520px]:max-w-full shadow-[0_8px_32px_rgba(15,23,42,0.1),0_2px_8px_rgba(15,23,42,0.05)] dark:shadow-[0_8px_32px_rgba(0,0,0,0.55),0_2px_8px_rgba(0,0,0,0.3)] hover:shadow-[0_12px_48px_rgba(15,23,42,0.15),0_4px_12px_rgba(15,23,42,0.07)] dark:hover:shadow-[0_12px_48px_rgba(0,0,0,0.65),0_4px_12px_rgba(0,0,0,0.4)] animate-auth-card transition-[box-shadow,transform] duration-300 ease-in-out">

        <!-- ═══ BRANDED HEADER ═══ -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 max-[520px]:w-14 max-[520px]:h-14 rounded-[18px] max-[520px]:rounded-2xl bg-linear-135 from-orange-600 to-amber-500 dark:from-amber-400 dark:to-amber-500 shadow-[0_8px_24px_rgba(234,88,12,0.28)] dark:shadow-[0_8px_24px_rgba(251,191,36,0.28)] mb-5 animate-auth-icon [&_svg]:w-7 [&_svg]:h-7 max-[520px]:[&_svg]:w-6 max-[520px]:[&_svg]:h-6 [&_svg]:text-white [&_svg]:stroke-white" aria-hidden="true">
                <!-- Shield icon — conveys security -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
            </div>
            <h1 class="text-[1.625rem] max-[520px]:text-[1.375rem] text-slate-900 dark:text-slate-50 font-extrabold text-center mb-1.5 tracking-[-0.035em] leading-[1.2]">Admin Panel</h1>
            <p class="text-center text-slate-500 dark:text-slate-300 text-[0.9rem] mb-0 leading-[1.5] font-normal">Sign in to access the Control Panel</p>
        </div>

        <!-- ═══ ERROR ALERT ═══ -->
        <?php if (!empty($error)): ?>
            <div class="flex items-start gap-3 py-[0.875rem] px-4 rounded-[14px] text-sm font-medium mb-6 border border-red-200 dark:border-red-500/30 bg-red-50 dark:bg-red-500/12 text-red-600 dark:text-red-300 leading-[1.5] animate-auth-error" role="alert" aria-live="assertive">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 shrink-0 mt-px text-red-500 dark:text-red-400">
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

            <div class="group/fg mb-5">
                <label for="email" class="block text-[0.8125rem] font-semibold mb-1.5 text-slate-500 dark:text-slate-300 tracking-[0.01em] transition-colors duration-200 group-focus-within/fg:text-orange-600 dark:group-focus-within/fg:text-amber-400">Email Address</label>
                <div class="relative">
                    <svg class="absolute left-[0.875rem] top-1/2 -translate-y-1/2 w-[18px] h-[18px] text-slate-400 pointer-events-none transition-colors duration-200 group-focus-within/fg:text-orange-600 dark:group-focus-within/fg:text-amber-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg>
                    <input type="email" id="email" name="email" placeholder="name@example.com" required autocomplete="email" maxlength="255" class="w-full py-3 pl-11 pr-4 border-[1.5px] border-slate-300 dark:border-slate-600 bg-white/78 dark:bg-slate-950/72 text-slate-900 dark:text-slate-50 rounded-xl text-[0.9375rem] font-sans outline-none transition-all duration-250 ease-[cubic-bezier(0.4,0,0.2,1)] placeholder:text-slate-400 placeholder:font-normal hover:border-slate-400 dark:hover:border-slate-500 focus:border-orange-600 dark:focus:border-amber-400 focus:shadow-[0_0_0_4px_rgba(234,88,12,0.22)] dark:focus:shadow-[0_0_0_4px_rgba(251,191,36,0.24)] focus:bg-white dark:focus:bg-slate-950/92">
                </div>
            </div>

            <div class="group/fg mb-5">
                <label for="password" class="block text-[0.8125rem] font-semibold mb-1.5 text-slate-500 dark:text-slate-300 tracking-[0.01em] transition-colors duration-200 group-focus-within/fg:text-orange-600 dark:group-focus-within/fg:text-amber-400">Password</label>
                <div class="relative flex items-center w-full">
                    <svg class="absolute left-[0.875rem] top-1/2 -translate-y-1/2 w-[18px] h-[18px] text-slate-400 pointer-events-none transition-colors duration-200 group-focus-within/fg:text-orange-600 dark:group-focus-within/fg:text-amber-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="current-password" maxlength="72" class="w-full py-3 pl-11 pr-12 border-[1.5px] border-slate-300 dark:border-slate-600 bg-white/78 dark:bg-slate-950/72 text-slate-900 dark:text-slate-50 rounded-xl text-[0.9375rem] font-sans outline-none transition-all duration-250 ease-[cubic-bezier(0.4,0,0.2,1)] placeholder:text-slate-400 placeholder:font-normal hover:border-slate-400 dark:hover:border-slate-500 focus:border-orange-600 dark:focus:border-amber-400 focus:shadow-[0_0_0_4px_rgba(234,88,12,0.22)] dark:focus:shadow-[0_0_0_4px_rgba(251,191,36,0.24)] focus:bg-white dark:focus:bg-slate-950/92">
                    <button type="button" class="password-toggle group/pw absolute right-2.5 bg-transparent border-0 text-slate-400 cursor-pointer flex items-center justify-center p-1.5 rounded-lg transition-all duration-200 hover:text-orange-600 dark:hover:text-amber-400 hover:bg-orange-600/9 dark:hover:bg-amber-400/14 [&_svg]:w-[18px] [&_svg]:h-[18px]" id="passwordToggle" aria-label="Toggle password visibility">
                        <svg class="block group-[.revealed]/pw:hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="hidden group-[.revealed]/pw:block" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                            <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                            <line x1="2" y1="2" x2="22" y2="22"></line>
                        </svg>
                    </button>
                </div>
                <div class="text-right mt-2 text-[0.8125rem]">
                    <a href="forgot-password.php" class="text-orange-600 dark:text-amber-400 no-underline font-medium transition-colors duration-200 relative after:content-[''] after:absolute after:-bottom-px after:left-0 after:w-0 after:h-[1.5px] after:bg-orange-600 dark:after:bg-amber-400 after:transition-[width] after:duration-250 hover:text-orange-700 dark:hover:text-amber-300 hover:after:w-full">Forgot password?</a>
                </div>
            </div>

            <button type="submit" class="group/btn w-full py-[0.8rem] px-4 max-[380px]:py-[0.7rem] max-[380px]:text-sm bg-linear-135 from-orange-600 to-amber-500 dark:from-amber-400 dark:to-amber-500 text-white border-0 rounded-[14px] font-sans text-[0.9375rem] font-semibold no-underline cursor-pointer mt-2 tracking-[0.01em] shadow-[0_4px_16px_rgba(234,88,12,0.28)] dark:shadow-[0_4px_16px_rgba(251,191,36,0.28)] transition-all duration-300 ease-[cubic-bezier(0.4,0,0.2,1)] relative overflow-hidden flex items-center justify-center gap-2 hover:-translate-y-0.5 hover:shadow-[0_8px_28px_rgba(234,88,12,0.28)] dark:hover:shadow-[0_8px_28px_rgba(251,191,36,0.28)] active:translate-y-0 active:shadow-[0_2px_8px_rgba(234,88,12,0.28)] [&.loading]:pointer-events-none [&.loading]:opacity-85 before:content-[''] before:absolute before:top-0 before:-left-full before:w-full before:h-full before:bg-linear-to-r before:from-transparent before:via-white/15 before:to-transparent before:transition-[left] before:duration-500 hover:before:left-full" id="submitBtn">
                <span class="hidden group-[.loading]/btn:inline-block w-[18px] h-[18px] border-[2.5px] border-white/30 border-t-white rounded-full animate-spin"></span>
                <span class="inline group-[.loading]/btn:hidden">Sign In</span>
                <span class="hidden group-[.loading]/btn:inline">Signing in…</span>
            </button>
        </form>

        <!-- ═══ DIVIDER ═══ -->
        <div class="flex items-center my-6 gap-3 before:content-[''] before:flex-1 before:h-px before:bg-slate-200 dark:before:bg-slate-700 after:content-[''] after:flex-1 after:h-px after:bg-slate-200 dark:after:bg-slate-700" aria-hidden="true"><span class="text-slate-400 text-xs font-medium uppercase tracking-[0.05em]">or</span></div>

        <a href="index.php" class="group/back flex items-center justify-center mt-5 py-[0.625rem] px-4 text-sm font-medium text-slate-500 dark:text-slate-300 no-underline rounded-xl transition-all duration-200 gap-1.5 hover:text-orange-600 dark:hover:text-amber-400 hover:bg-orange-600/9 dark:hover:bg-amber-400/14">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="transition-transform duration-200 group-hover/back:-translate-x-[3px]">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Back to Main Site
        </a>

        <!-- ═══ SYSTEM WARNING ═══ -->
        <div class="flex items-start gap-2.5 mt-7 py-3 px-[0.875rem] bg-amber-500/10 dark:bg-amber-400/8 border border-amber-500/25 dark:border-amber-400/20 rounded-xl text-amber-800 dark:text-amber-400 text-xs leading-[1.5] font-normal" role="note">
            <svg class="w-4 h-4 shrink-0 mt-0.5 stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
            <span>You are attempting to access a private system. Unauthorized access may result in civil and criminal penalties. Activities are logged and monitored.</span>
        </div>

        <!-- ═══ SECURE BADGE ═══ -->
        <div class="flex items-center justify-center gap-1.5 mt-6 pt-5 border-t border-slate-200 dark:border-slate-700 text-slate-400 text-xs font-medium" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-[14px] h-[14px]">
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
