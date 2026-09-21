<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database/db.php';

function sendOtpViaBrevo($recipientEmail, $otpCode) {
    $apiKey      = $_ENV['BREVO_API_KEY']      ?? getenv('BREVO_API_KEY')      ?? $_SERVER['BREVO_API_KEY']      ?? '';
    $senderEmail = $_ENV['BREVO_SENDER_EMAIL'] ?? getenv('BREVO_SENDER_EMAIL') ?? $_SERVER['BREVO_SENDER_EMAIL'] ?? '';
    $senderName  = $_ENV['BREVO_SENDER_NAME']  ?? getenv('BREVO_SENDER_NAME')  ?? $_SERVER['BREVO_SENDER_NAME']  ?? 'Admin Support';

    if (empty(trim($apiKey))) {
        return 'Brevo API Key is missing. Ensure your .env file defines BREVO_API_KEY.';
    }

    if (empty(trim($senderEmail))) {
        return 'Sender Email is missing. Ensure your .env file defines BREVO_SENDER_EMAIL with a verified Brevo email.';
    }

    $url = 'https://api.brevo.com/v3/smtp/email';

    $payload = [
        'sender' => [
            'name'  => $senderName,
            'email' => $senderEmail
        ],
        'to' => [
            ['email' => $recipientEmail]
        ],
        'subject' => 'Your Password Reset OTP Code',
        'htmlContent' => '<h3>Password Reset Request</h3>' .
                         '<p>Your One-Time Password (OTP) for resetting your password is:</p>' .
                         '<h2 style="color: #4F46E5; letter-spacing: 2px;">' . $otpCode . '</h2>' .
                         '<p>This code will expire in 15 minutes. If you did not request this, please ignore this email.</p>'
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'accept: application/json',
        'api-key: ' . trim($apiKey),
        'content-type: application/json'
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError) {
        return 'cURL Network Error: ' . $curlError;
    }

    if ($httpCode === 201 || $httpCode === 200) {
        return true;
    } else {
        $responseData = json_decode($response, true);
        return $responseData['message'] ?? 'Failed to send email via Brevo API (HTTP Code: ' . $httpCode . ').';
    }
}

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

            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $userRecord = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($userRecord) {
                $otp = rand(100000, 999999);
                $result = sendOtpViaBrevo($email, $otp);

                if ($result === true) {
                    $_SESSION['reset_email']  = $email;
                    $_SESSION['reset_otp']    = $otp; 
                    $_SESSION['otp_expiry']   = time() + 900; // 15 minutes
                    unset($_SESSION['otp_verified']);

                    header("Location: verify-otp.php"); 
                    exit;
                } else {
                    $error_msg = "<strong>Record found, but email failed to send:</strong><br>" . $result;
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
    <title>Forgot Password</title>
    <link rel="stylesheet" href="./css/auth-styles.css">
</head>
<body>

    <div class="login-container">
        <h1>Account Recovery</h1>
        <p class="subtitle">Enter your registered email address to receive an OTP</p>

        <?php if (!empty($error_msg)): ?>
            <div class="error-box" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="error-icon"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?= $error_msg ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="forgot-password.php">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" value="<?= htmlspecialchars($entered_email) ?>" required autocomplete="email">
            </div>

            <button type="submit" class="submit-btn">Send OTP Code</button>

            <a href="admin-login.php" class="back-index-btn">
                <svg style="margin-right: 0.5rem;" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Back to Login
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