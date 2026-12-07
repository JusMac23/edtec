<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database/db.php';
require_once __DIR__ . '/auth/BrevoMailer.php';

$error_msg = "";
$entered_email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $entered_email = $email;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Invalid email format.";
    } else {
        try {
            $pdo = Database::getInstance()->getConnection();
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->prepare("SELECT id, first_name, last_name FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $userRecord = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($userRecord) {
                $otp = (string) random_int(100000, 999999);
                $recipientName = trim(($userRecord['first_name'] ?? '') . ' ' . ($userRecord['last_name'] ?? ''));
                $sendResult = BrevoMailer::sendOtpEmail($email, $recipientName, $otp);

                if ($sendResult['success']) {
                    $_SESSION['reset_email']    = $email;
                    $_SESSION['reset_name']     = $recipientName;
                    $_SESSION['reset_otp']      = $otp;
                    $_SESSION['otp_expiry']     = time() + 900; // 15 minutes
                    $_SESSION['otp_message_id'] = $sendResult['messageId'] ?? '';
                    $_SESSION['otp_last_sent']  = time();
                    unset($_SESSION['otp_verified'], $_SESSION['otp_attempts']);

                    header("Location: verify-otp.php");
                    exit;
                } else {
                    $error_msg = "<strong>Record found, but email failed to send:</strong><br>" . htmlspecialchars($sendResult['error'] ?? 'Unknown error');
                }
            } else {
                $error_msg = "We couldn't find an account associated with that email address.";
            }
        } catch (PDOException $e) {
            $error_msg = "<strong>Database Error:</strong> " . htmlspecialchars($e->getMessage());
        } catch (Exception $e) {
            $error_msg = "<strong>System Error:</strong> " . htmlspecialchars($e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Recovery — EDTEC</title>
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
                <div class="edtec-transition-label">ACCOUNT RECOVERY</div>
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
                    <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                </svg>
            </div>
            <h1>Account Recovery</h1>
            <p class="subtitle">Enter your registered email address to receive an OTP</p>
        </div>

        <?php if (!empty($error_msg)): ?>
            <div class="error-box" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="error-icon"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?= $error_msg ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="forgot-password.php">
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-with-icon">
                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg>
                    <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" value="<?= htmlspecialchars($entered_email) ?>" required autocomplete="email">
                </div>
            </div>

            <button type="submit" class="submit-btn">Send OTP Code</button>
        </form>

        <div class="login-divider" aria-hidden="true"><span>or</span></div>

        <a href="admin-login.php" class="back-index-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Back to Login
        </a>
    </div>
</body>
</html>