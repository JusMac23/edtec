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

$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entered_otp = trim($_POST['otp'] ?? '');

    if (empty($entered_otp)) {
        $error_msg = "Please enter the 6-digit OTP code.";
    } elseif (time() > ($_SESSION['otp_expiry'] ?? 0)) {
        $error_msg = "OTP has expired. Please request a new code.";
    } elseif ($entered_otp == $_SESSION['reset_otp']) {
        // Mark OTP as verified and allow access to reset-password.php
        $_SESSION['otp_verified'] = true;
        header("Location: reset-password.php");
        exit;
    } else {
        $error_msg = "Invalid OTP code. Please check your email and try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
    <link rel="stylesheet" href="./css/auth-styles.css">
</head>
<body>

    <div class="login-container">
        <h1>Verify OTP Code</h1>
        <p class="subtitle">Enter the 6-digit code sent to<br><strong><?= htmlspecialchars($_SESSION['reset_email']) ?></strong></p>

        <?php if (!empty($error_msg)): ?>
            <div class="error-box" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="error-icon"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?= htmlspecialchars($error_msg) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="verify-otp.php">
            <div class="form-group">
                <label for="otp">One-Time Password</label>
                <input type="text" id="otp" name="otp" class="form-control" placeholder="123456" maxlength="6" pattern="[0-9]{6}" required autocomplete="one-time-code" style="text-align: center; letter-spacing: 0.5rem; font-size: 1.25rem; font-weight: 600;">
            </div>

            <button type="submit" class="submit-btn">Verify Code</button>

            <a href="forgot-password.php" class="back-index-btn">
                <svg style="margin-right: 0.5rem;" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Resend Code / Back
            </a>
        </form>
    </div>

    <script>
        const currentTheme = localStorage.getItem('theme');
        if (currentTheme === 'dark' || (!currentTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>
</body>
</html>