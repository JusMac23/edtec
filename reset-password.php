<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Guard check: Ensure user verified OTP before accessing this page
if (empty($_SESSION['otp_verified']) || empty($_SESSION['reset_email'])) {
    header("Location: forgot-password.php");
    exit;
}

require_once __DIR__ . '/database/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($new_password) || empty($confirm_password)) {
        $error = "Please fill out all fields.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($new_password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } elseif (strlen($new_password) > 72) {
        $error = "Password is too long (maximum 72 characters).";
    } else {
        try {
            $pdo = Database::getInstance()->getConnection();
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Hash password securely
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);

            // Update user password by verified session email
            $updateStmt = $pdo->prepare("UPDATE users SET password_hash = :pass WHERE email = :email");
            $updateStmt->execute([
                'pass'  => $new_password_hash,
                'email' => $_SESSION['reset_email']
            ]);

            // Clear password reset session state
            unset($_SESSION['reset_email'], $_SESSION['reset_otp'], $_SESSION['otp_expiry'], $_SESSION['otp_verified']);

            $success = "Your password has been successfully reset! You can now log in.";
        } catch (PDOException $e) {
            $error = "Database execution fault: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password</title>
    <link rel="stylesheet" href="./css/auth.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="login-container">
        <h1>Set New Password</h1>
        <p class="subtitle">Create a new secure password for your account</p>

        <?php if (!empty($error)): ?>
            <div class="error-box" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="error-icon"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="error-box" role="alert" style="background-color: rgba(16, 185, 129, 0.1); border-color: #10B981; color: #10B981;">
                <span><?= htmlspecialchars($success) ?></span>
            </div>
            <a href="admin-login.php" class="submit-btn" style="text-align: center; text-decoration: none; display: block; margin-top: 1rem;">Go to Login</a>
        <?php else: ?>
            <form action="reset-password.php" method="POST">
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" placeholder="••••••••" required autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="••••••••" required autocomplete="new-password">
                </div>

                <button type="submit" class="submit-btn">Reset Password</button>
            </form>
        <?php endif; ?>
    </div>

    <script>
        const currentTheme = localStorage.getItem('theme');
        if (currentTheme === 'dark' || (!currentTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>
</body>
</html>