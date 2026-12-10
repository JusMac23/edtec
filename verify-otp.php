<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if no reset flow is active
if (!isset($_SESSION['reset_email']) || !isset($_SESSION['reset_otp'])) {
    header("Location: forgot-password.php");
    exit;
}

require_once __DIR__ . '/database/db.php';
require_once __DIR__ . '/auth/BrevoMailer.php';

// Ensure .env is loaded for BrevoMailer when resending an OTP.
Database::getInstance();

if (empty($_SESSION['csrf_verify_otp'])) {
    try {
        $_SESSION['csrf_verify_otp'] = bin2hex(random_bytes(32));
    } catch (\Throwable $e) {
        $_SESSION['csrf_verify_otp'] = hash('sha256', uniqid('verify_otp_', true));
    }
}

$otpCsrfToken = (string) $_SESSION['csrf_verify_otp'];
$error_msg   = '';
$status_msg  = '';
$status_type = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formAction      = (string) ($_POST['otp_action'] ?? '');
    $postedCsrfToken = (string) ($_POST['csrf_token'] ?? '');

    if ($postedCsrfToken === '' || !hash_equals($otpCsrfToken, $postedCsrfToken)) {
        $error_msg = 'Your session has expired. Please refresh the page and try again.';
    } elseif ($formAction === 'resend') {
        $elapsed = time() - (int) ($_SESSION['otp_last_sent'] ?? 0);
        if ($elapsed < 60) {
            $waitSeconds = 60 - $elapsed;
            $error_msg = "Please wait {$waitSeconds} second(s) before requesting a new OTP code.";
        } else {
            $newOtp = (string) random_int(100000, 999999);
            $sendResult = BrevoMailer::sendOtpEmail(
                (string) $_SESSION['reset_email'],
                (string) ($_SESSION['reset_name'] ?? ''),
                $newOtp
            );

            if ($sendResult['success']) {
                $_SESSION['reset_otp']      = $newOtp;
                $_SESSION['otp_expiry']     = time() + 900;
                $_SESSION['otp_message_id'] = $sendResult['messageId'] ?? '';
                $_SESSION['otp_last_sent']  = time();
                $_SESSION['otp_attempts']   = 0;
                $status_type = 'success';
                $status_msg  = 'A new 6-digit OTP code has been sent. Please check your Inbox and Spam/Junk folder.';
            } else {
                $error_msg = 'Failed to resend OTP: ' . ($sendResult['error'] ?? 'Unknown error');
            }
        }
    } elseif ($formAction === 'verify') {
        $entered_otp = trim($_POST['otp'] ?? '');
        $attempts    = (int) ($_SESSION['otp_attempts'] ?? 0);

        if ($attempts >= 5) {
            $error_msg = 'Too many invalid OTP attempts. Please request a new OTP code.';
        } elseif ($entered_otp === '') {
            $error_msg = 'Please enter the 6-digit OTP code.';
        } elseif (time() > ($_SESSION['otp_expiry'] ?? 0)) {
            $error_msg = 'OTP has expired. Please request a new code.';
        } elseif (hash_equals((string) $_SESSION['reset_otp'], $entered_otp)) {
            $_SESSION['otp_verified'] = true;
            unset($_SESSION['otp_attempts']);
            header("Location: reset-password.php");
            exit;
        } else {
            $_SESSION['otp_attempts'] = $attempts + 1;
            $error_msg = 'Invalid OTP code. Please check your email and try again.';
        }
    } else {
        $error_msg = 'Invalid request. Please refresh the page and try again.';
    }
}

$resendCooldown = max(0, 60 - (time() - (int) ($_SESSION['otp_last_sent'] ?? 0)));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP — EDTEC</title>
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
                <div class="edtec-transition-label">VERIFY OTP</div>
                <div class="edtec-transition-bar"></div>
            </div>
        </div>
    </div>

    <div class="login-bg-orb" aria-hidden="true"></div>

    <button type="button" class="auth-theme-toggle" id="authThemeToggle" aria-label="Toggle Theme">
        <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path></svg>
        <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path></svg>
    </button>

    <div class="login-container">
        <div class="login-header">
            <div class="login-icon-wrapper" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
            </div>
            <h1>Verify OTP Code</h1>
            <p class="subtitle">Enter the 6-digit code sent to<br><strong><?= htmlspecialchars($_SESSION['reset_email']) ?></strong></p>
        </div>

        <?php if (!empty($error_msg)): ?>
            <div class="error-box" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="error-icon"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?= htmlspecialchars($error_msg) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($status_msg)): ?>
            <div class="alert-box alert-<?= htmlspecialchars($status_type) ?>" role="status">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="alert-icon"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                <span><?= htmlspecialchars($status_msg) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="verify-otp.php">
            <input type="hidden" name="otp_action" value="verify">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($otpCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="form-group">
                <label for="otp">One-Time Password</label>
                <input type="text" id="otp" name="otp" class="form-control otp-input" placeholder="000000" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required autocomplete="one-time-code">
            </div>

            <button type="submit" class="submit-btn">Verify Code</button>
        </form>

        <div class="otp-actions-row">
            <form method="POST" action="verify-otp.php" class="otp-resend-form" data-cooldown="<?= $resendCooldown ?>">
                <input type="hidden" name="otp_action" value="resend">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($otpCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="secondary-btn otp-resend-btn" id="resendOtpButton" aria-describedby="resendOtpHelp resendOtpCountdown"<?= $resendCooldown > 0 ? ' disabled' : '' ?>>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12a9 9 0 0 1 15.55-6.16L21 8"></path>
                        <path d="M21 3v5h-5"></path>
                        <path d="M21 12a9 9 0 0 1-15.55 6.16L3 16"></path>
                        <path d="M3 21v-5h5"></path>
                    </svg>
                    <span class="otp-resend-label">Resend code</span>
                </button>
            </form>
        </div>

        <p class="otp-resend-feedback" id="resendOtpCountdown" role="status" aria-live="polite">
            <?php if ($resendCooldown > 0): ?>
                You can request another code in <strong><?= $resendCooldown ?> second<?= $resendCooldown === 1 ? '' : 's' ?></strong>.
            <?php else: ?>
                Need a new code? You can request one now.
            <?php endif; ?>
        </p>
        <p class="otp-delivery-hint" id="resendOtpHelp">Didn't receive the email? Check your Spam/Junk folder before requesting another code.</p>

        <div class="login-divider" aria-hidden="true"><span>or</span></div>

        <a href="forgot-password.php" class="back-index-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Change Email / Back
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const resendForm = document.querySelector('.otp-resend-form');
            const resendButton = document.getElementById('resendOtpButton');
            const resendLabel = resendButton ? resendButton.querySelector('.otp-resend-label') : null;
            const resendCountdown = document.getElementById('resendOtpCountdown');

            if (!resendForm || !resendButton || !resendLabel || !resendCountdown) return;

            let remaining = Math.max(0, Number(resendForm.dataset.cooldown || 0));
            let timerId = null;

            const updateResendState = function () {
                if (remaining > 0) {
                    resendButton.disabled = true;
                    resendButton.classList.remove('is-loading');
                    resendButton.removeAttribute('aria-busy');
                    resendLabel.textContent = 'Resend available in ' + remaining + 's';
                    resendCountdown.innerHTML = 'You can request another code in <strong>' + remaining + ' second' + (remaining === 1 ? '' : 's') + '</strong>.';
                    return;
                }

                resendButton.disabled = false;
                resendLabel.textContent = 'Resend code';
                resendCountdown.textContent = 'Need a new code? You can request one now.';
                if (timerId) window.clearInterval(timerId);
            };

            updateResendState();
            if (remaining > 0) {
                timerId = window.setInterval(function () {
                    remaining -= 1;
                    updateResendState();
                }, 1000);
            }

            resendForm.addEventListener('submit', function () {
                if (resendButton.disabled) return;
                resendButton.disabled = true;
                resendButton.classList.add('is-loading');
                resendButton.setAttribute('aria-busy', 'true');
                resendLabel.textContent = 'Sending a new code…';
                resendCountdown.textContent = 'Sending a new code to your email address…';
            });
        });
    </script>
</body>
</html>
