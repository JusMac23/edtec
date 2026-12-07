<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$respond = static function (int $statusCode, array $payload): void {
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $respond(405, ['success' => false, 'message' => 'Method not allowed.']);
}

if (!isset($userId) || !$userId || !isset($currentUser)) {
    $respond(401, ['success' => false, 'message' => 'Your session has expired. Please sign in again.']);
}

$sessionCsrf = (string) ($_SESSION['csrf_account_password'] ?? '');
$postedCsrf  = (string) ($_POST['csrf_token'] ?? '');

if ($sessionCsrf === '' || $postedCsrf === '' || !hash_equals($sessionCsrf, $postedCsrf)) {
    $respond(403, ['success' => false, 'message' => 'Security verification failed. Please refresh the page and try again.']);
}

$currentPassword = (string) ($_POST['current_password'] ?? '');
$newPassword     = (string) ($_POST['new_password'] ?? '');
$confirmPassword = (string) ($_POST['confirm_password'] ?? '');

if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
    $respond(422, ['success' => false, 'message' => 'Please fill out all password fields.']);
}

if (strlen($currentPassword) > 72) {
    $respond(422, ['success' => false, 'message' => 'Current password is incorrect.']);
}

if (strlen($newPassword) < 8) {
    $respond(422, ['success' => false, 'message' => 'New password must be at least 8 characters long.']);
}

if (strlen($newPassword) > 72) {
    $respond(422, ['success' => false, 'message' => 'New password is too long (maximum 72 characters).']);
}

if ($newPassword !== $confirmPassword) {
    $respond(422, ['success' => false, 'message' => 'New passwords do not match.']);
}

try {
    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => (int) $userId]);
    $userRecord = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$userRecord || empty($userRecord['password_hash'])) {
        $respond(404, ['success' => false, 'message' => 'Account record could not be verified.']);
    }

    if (!password_verify($currentPassword, (string) $userRecord['password_hash'])) {
        $respond(422, ['success' => false, 'message' => 'Current password is incorrect.']);
    }

    if (password_verify($newPassword, (string) $userRecord['password_hash'])) {
        $respond(422, ['success' => false, 'message' => 'New password must be different from your current password.']);
    }

    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);

    $updateStmt = $pdo->prepare('UPDATE users SET password_hash = :hash, updated_at = NOW() WHERE id = :id');
    $updateStmt->execute([
        'hash' => $newHash,
        'id'   => (int) $userId,
    ]);

    $nextCsrf = bin2hex(random_bytes(32));
    $_SESSION['csrf_account_password'] = $nextCsrf;

    $respond(200, [
        'success'    => true,
        'message'    => 'Your password has been updated successfully.',
        'csrf_token' => $nextCsrf,
    ]);
} catch (\PDOException $e) {
    error_log('Account Password Reset Error: ' . $e->getMessage());
    $respond(500, ['success' => false, 'message' => 'Unable to update password right now. Please try again.']);
}
