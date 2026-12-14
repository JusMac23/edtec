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
                <div class="edtec-transition-label">VERIFY OTP</div>
                <div class="edtec-transition-bar"></div>
            </div>
        </div>
    </div>

    <div class="fixed w-[500px] h-[500px] max-[520px]:w-[300px] max-[520px]:h-[300px] bg-amber-500/16 dark:bg-amber-400/10 rounded-full blur-[80px] -top-[10%] -left-[10%] z-0 pointer-events-none animate-auth-orb-1" aria-hidden="true"></div>
    <div class="fixed w-[400px] h-[400px] max-[520px]:w-[250px] max-[520px]:h-[250px] bg-orange-600/10 rounded-full blur-[80px] -bottom-[8%] -right-[8%] z-0 pointer-events-none animate-auth-orb-2" aria-hidden="true"></div>
    <div class="fixed w-[350px] h-[350px] bg-slate-900/8 dark:bg-white/4 rounded-full blur-[80px] top-1/2 left-[60%] z-0 pointer-events-none animate-auth-orb-3" aria-hidden="true"></div>

    <button type="button" class="auth-theme-toggle" id="authThemeToggle" aria-label="Toggle Theme">
        <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path></svg>
        <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path></svg>
    </button>

    <?php
    $otpStatusStyles = [
        'success' => 'bg-green-50 dark:bg-green-500/12 text-green-800 dark:text-green-300 border-green-200 dark:border-green-500/30',
        'error'   => 'bg-red-50 dark:bg-red-500/12 text-red-600 dark:text-red-300 border-red-200 dark:border-red-500/30',
        'warning' => 'bg-amber-500/10 dark:bg-amber-400/8 text-amber-800 dark:text-amber-400 border-amber-500/25 dark:border-amber-400/20',
        'info'    => 'bg-orange-600/9 dark:bg-amber-400/14 text-slate-900 dark:text-slate-50 border-orange-600/25 dark:border-amber-400/25',
    ];
    $otpStatusBoxClass = $otpStatusStyles[$status_type ?? 'info'] ?? $otpStatusStyles['info'];
    ?>
    <div class="relative z-[1] bg-white/86 dark:bg-slate-900/88 backdrop-blur-lg backdrop-saturate-[1.8] border border-white/60 dark:border-white/10 rounded-3xl pt-11 px-10 pb-9 max-[520px]:pt-8 max-[520px]:px-6 max-[520px]:pb-7 max-[520px]:rounded-[20px] max-[380px]:py-6 max-[380px]:px-5 max-[380px]:rounded-2xl w-full max-w-[460px] max-[520px]:max-w-full shadow-[0_8px_32px_rgba(15,23,42,0.1),0_2px_8px_rgba(15,23,42,0.05)] dark:shadow-[0_8px_32px_rgba(0,0,0,0.55),0_2px_8px_rgba(0,0,0,0.3)] hover:shadow-[0_12px_48px_rgba(15,23,42,0.15),0_4px_12px_rgba(15,23,42,0.07)] dark:hover:shadow-[0_12px_48px_rgba(0,0,0,0.65),0_4px_12px_rgba(0,0,0,0.4)] animate-auth-card transition-[box-shadow,transform] duration-300 ease-in-out">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 max-[520px]:w-14 max-[520px]:h-14 rounded-[18px] max-[520px]:rounded-2xl bg-linear-135 from-orange-600 to-amber-500 dark:from-amber-400 dark:to-amber-500 shadow-[0_8px_24px_rgba(234,88,12,0.28)] dark:shadow-[0_8px_24px_rgba(251,191,36,0.28)] mb-5 animate-auth-icon [&_svg]:w-7 [&_svg]:h-7 max-[520px]:[&_svg]:w-6 max-[520px]:[&_svg]:h-6 [&_svg]:text-white [&_svg]:stroke-white" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
            </div>
            <h1 class="text-[1.625rem] max-[520px]:text-[1.375rem] text-slate-900 dark:text-slate-50 font-extrabold text-center mb-1.5 tracking-[-0.035em] leading-[1.2]">Verify OTP Code</h1>
            <p class="text-center text-slate-500 dark:text-slate-300 text-[0.9rem] mb-0 leading-[1.5] font-normal [&_strong]:text-slate-900 dark:[&_strong]:text-slate-50 [&_strong]:font-semibold">Enter the 6-digit code sent to<br><strong><?= htmlspecialchars($_SESSION['reset_email']) ?></strong></p>
        </div>

        <?php if (!empty($error_msg)): ?>
            <div class="flex items-start gap-3 py-[0.875rem] px-4 rounded-[14px] text-sm font-medium mb-6 border border-red-200 dark:border-red-500/30 bg-red-50 dark:bg-red-500/12 text-red-600 dark:text-red-300 leading-[1.5] animate-auth-error" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 shrink-0 mt-px text-red-500 dark:text-red-400"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?= htmlspecialchars($error_msg) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($status_msg)): ?>
            <div class="flex items-start gap-3 py-[0.875rem] px-4 rounded-[14px] text-sm font-medium mb-6 border leading-[1.5] animate-auth-alert <?= $otpStatusBoxClass ?>" role="status">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 shrink-0 mt-px"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                <span><?= htmlspecialchars($status_msg) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="verify-otp.php">
            <input type="hidden" name="otp_action" value="verify">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($otpCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="group/fg mb-5">
                <label for="otp" class="block text-[0.8125rem] font-semibold mb-1.5 text-slate-500 dark:text-slate-300 tracking-[0.01em] transition-colors duration-200 group-focus-within/fg:text-orange-600 dark:group-focus-within/fg:text-amber-400">One-Time Password</label>
                <input type="text" id="otp" name="otp" class="w-full py-3 pr-4 pl-[1.55rem] border-[1.5px] border-slate-300 dark:border-slate-600 bg-white/78 dark:bg-slate-950/72 text-slate-900 dark:text-slate-50 rounded-xl font-sans outline-none transition-all duration-250 ease-[cubic-bezier(0.4,0,0.2,1)] placeholder:text-slate-400 placeholder:font-normal hover:border-slate-400 dark:hover:border-slate-500 focus:border-orange-600 dark:focus:border-amber-400 focus:shadow-[0_0_0_4px_rgba(234,88,12,0.22)] dark:focus:shadow-[0_0_0_4px_rgba(251,191,36,0.24)] focus:bg-white dark:focus:bg-slate-950/92 text-center tracking-[0.55rem] text-[1.375rem] font-bold tabular-nums" placeholder="000000" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required autocomplete="one-time-code">
            </div>

            <button type="submit" class="w-full py-[0.8rem] px-4 max-[380px]:py-[0.7rem] max-[380px]:text-sm bg-linear-135 from-orange-600 to-amber-500 dark:from-amber-400 dark:to-amber-500 text-white border-0 rounded-[14px] font-sans text-[0.9375rem] font-semibold no-underline cursor-pointer mt-2 tracking-[0.01em] shadow-[0_4px_16px_rgba(234,88,12,0.28)] dark:shadow-[0_4px_16px_rgba(251,191,36,0.28)] transition-all duration-300 ease-[cubic-bezier(0.4,0,0.2,1)] relative overflow-hidden flex items-center justify-center gap-2 hover:-translate-y-0.5 hover:shadow-[0_8px_28px_rgba(234,88,12,0.28)] dark:hover:shadow-[0_8px_28px_rgba(251,191,36,0.28)] active:translate-y-0 active:shadow-[0_2px_8px_rgba(234,88,12,0.28)] before:content-[''] before:absolute before:top-0 before:-left-full before:w-full before:h-full before:bg-linear-to-r before:from-transparent before:via-white/15 before:to-transparent before:transition-[left] before:duration-500 hover:before:left-full">Verify Code</button>
        </form>

        <div class="flex gap-3 mt-4 flex-wrap justify-center">
            <form method="POST" action="verify-otp.php" class="otp-resend-form flex-none min-w-0" data-cooldown="<?= $resendCooldown ?>">
                <input type="hidden" name="otp_action" value="resend">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($otpCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="group/resend w-auto min-h-10 mt-0 py-2 px-3 bg-white/78 dark:bg-slate-950/72 text-slate-900 dark:text-slate-50 border-[1.5px] border-slate-300 dark:border-slate-600 rounded-xl font-sans text-[0.82rem] font-semibold cursor-pointer transition-all duration-200 inline-flex items-center justify-center gap-[0.4rem] shadow-none relative overflow-visible hover:not-disabled:text-orange-600 dark:hover:not-disabled:text-amber-400 hover:not-disabled:border-orange-600 dark:hover:not-disabled:border-amber-400 hover:not-disabled:bg-orange-600/9 dark:hover:not-disabled:bg-amber-400/14 hover:not-disabled:shadow-[0_4px_12px_rgba(234,88,12,0.28)] dark:hover:not-disabled:shadow-[0_4px_12px_rgba(251,191,36,0.28)] hover:not-disabled:-translate-y-px active:not-disabled:shadow-none active:not-disabled:translate-y-0 focus-visible:outline-[3px] focus-visible:outline-orange-600/22 dark:focus-visible:outline-amber-400/24 focus-visible:outline-offset-2 disabled:cursor-not-allowed disabled:text-slate-400 disabled:border-slate-200 dark:disabled:border-slate-700 disabled:bg-slate-50 dark:disabled:bg-slate-950 disabled:shadow-none disabled:opacity-78 disabled:transform-none [&.is-loading]:cursor-wait [&_svg]:w-4 [&_svg]:h-4 [&_svg]:shrink-0 group-[.is-loading]/resend:[&_svg]:animate-spin" id="resendOtpButton" aria-describedby="resendOtpHelp resendOtpCountdown"<?= $resendCooldown > 0 ? ' disabled' : '' ?>>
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

        <p class="min-h-5 mt-[0.65rem] text-center text-slate-500 dark:text-slate-300 text-[0.78rem] leading-[1.45] [&_strong]:text-slate-900 dark:[&_strong]:text-slate-50 [&_strong]:tabular-nums" id="resendOtpCountdown" role="status" aria-live="polite">
            <?php if ($resendCooldown > 0): ?>
                You can request another code in <strong><?= $resendCooldown ?> second<?= $resendCooldown === 1 ? '' : 's' ?></strong>.
            <?php else: ?>
                Need a new code? You can request one now.
            <?php endif; ?>
        </p>
        <p class="mt-[0.35rem] text-center text-[0.8rem] leading-[1.5] text-slate-500 dark:text-slate-300" id="resendOtpHelp">Didn't receive the email? Check your Spam/Junk folder before requesting another code.</p>

        <div class="flex items-center my-6 gap-3 before:content-[''] before:flex-1 before:h-px before:bg-slate-200 dark:before:bg-slate-700 after:content-[''] after:flex-1 after:h-px after:bg-slate-200 dark:after:bg-slate-700" aria-hidden="true"><span class="text-slate-400 text-xs font-medium uppercase tracking-[0.05em]">or</span></div>

        <a href="forgot-password.php" class="group/back flex items-center justify-center mt-5 py-[0.625rem] px-4 text-sm font-medium text-slate-500 dark:text-slate-300 no-underline rounded-xl transition-all duration-200 gap-1.5 hover:text-orange-600 dark:hover:text-amber-400 hover:bg-orange-600/9 dark:hover:bg-amber-400/14">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="transition-transform duration-200 group-hover/back:-translate-x-[3px]">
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
