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

// Ensure .env is loaded for BrevoMailer when checking delivery or resending
Database::getInstance();

$error_msg   = '';
$status_msg  = '';
$status_type = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formAction = $_POST['otp_action'] ?? 'verify';

    if ($formAction === 'resend') {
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
    } elseif ($formAction === 'check_status') {
        $event = BrevoMailer::getDeliveryStatus(
            (string) ($_SESSION['otp_message_id'] ?? ''),
            (string) ($_SESSION['reset_email'] ?? '')
        );

        if ($event === null) {
            $status_type = 'info';
            $status_msg  = 'Brevo has queued the email, and no final delivery event is reported yet. Wait 10–30 seconds, check Spam/Junk, or verify your sender domain DNS in Brevo.';
        } else {
            $evName   = strtolower($event['event']);
            $evReason = $event['reason'] !== '' ? ' Reason: ' . $event['reason'] : '';

            if ($evName === 'delivered') {
                $status_type = 'success';
                $status_msg  = 'Brevo reports this OTP email as delivered to your mail server. Please check your Spam/Junk or Promotions folder.';
            } elseif (in_array($evName, ['hard_bounce', 'soft_bounce', 'blocked', 'invalid_email', 'error'], true)) {
                $status_type = 'warning';
                $status_msg  = "Brevo delivery status: {$evName}.{$evReason} If your BREVO_SENDER_EMAIL domain is not SPF/DKIM/DMARC authenticated in Brevo, the recipient mail server may reject or block it.";
            } else {
                $status_type = 'info';
                $status_msg  = "Brevo delivery status: {$evName}.{$evReason}";
            }
        }
    } else {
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
    }
}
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
</head>
<body>

    <div class="login-bg-orb" aria-hidden="true"></div>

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
            <div class="form-group">
                <label for="otp">One-Time Password</label>
                <input type="text" id="otp" name="otp" class="form-control otp-input" placeholder="000000" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required autocomplete="one-time-code">
            </div>

            <button type="submit" class="submit-btn">Verify Code</button>
        </form>

        <div class="otp-actions-row">
            <form method="POST" action="verify-otp.php">
                <input type="hidden" name="otp_action" value="resend">
                <button type="submit" class="secondary-btn">Resend OTP</button>
            </form>
            <form method="POST" action="verify-otp.php">
                <input type="hidden" name="otp_action" value="check_status">
                <button type="submit" class="secondary-btn">Check Delivery</button>
            </form>
        </div>

        <p class="otp-delivery-hint">Didn't receive the email? Check your Spam/Junk folder or click <strong>Check Delivery</strong> to view the Brevo status.</p>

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
        const currentTheme = localStorage.getItem('theme');
        if (currentTheme === 'dark' || (!currentTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>
</body>
</html>