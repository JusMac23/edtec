<?php
// 1. Include the Database wrapper class to perform database updates
require_once __DIR__ . '/database/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. TIMESTAMP FIX: Update the exact logout time before destroying the session
if (isset($_SESSION['user_id'])) {
    try {
        $pdo = Database::getInstance()->getConnection();
        $updateLogoutStmt = $pdo->prepare("UPDATE users SET last_logout_at = NOW() WHERE id = :id");
        $updateLogoutStmt->execute(['id' => $_SESSION['user_id']]);
    } catch (\PDOException $e) {
        // Log the error so failures don't disrupt user session cleanup
        error_log("Database execution fault during logout timestamp logging: " . $e->getMessage());
    }
}

// 3. Unset all session variables
$_SESSION = array();

// 4. Erase the session cookie completely from the browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"]
        // $params["secure"], $params["httponly"]
    );
}

// 5. Destroy the server session data
session_destroy();

// 6. Redirect back to the login screen
header("Location: index.php");
exit;
?>