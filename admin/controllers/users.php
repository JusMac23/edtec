<?php

if (!defined('EDTEC_ADMIN_CONTROLLER')) {
    http_response_code(403);
    exit('Access Denied');
}

// ==========================================
// REGISTERED SYSTEM USERS ENGINE
// ==========================================

$users_list = [];
$adminExists = false;

if ($db instanceof PDO) {
    // Check if an admin exists to dictate fallback framework UI logic constraints
    try {
        $adminCount = $db->query("SELECT COUNT(*) FROM users WHERE role = 'administrator'")->fetchColumn();
        $adminExists = ($adminCount > 0);
    } catch (PDOException $e) {
        $adminExists = false;
    }

    // 1. HANDLE SYSTEM USER REGISTRATION VIA FORM
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_user_cms') {
        $firstName     = trim($_POST['first_name'] ?? '');
        $lastName      = trim($_POST['last_name'] ?? '');
        $email         = trim($_POST['email'] ?? '');
        $contactNumber = trim($_POST['contact_number'] ?? '');
        $role          = $_POST['role'] ?? 'subscriber';
        $address       = trim($_POST['address'] ?? '');
        $password      = $_POST['password'] ?? '';
        $confirmPass   = $_POST['confirm_password'] ?? '';

        // Validation constraints
        if ($password !== $confirmPass) {
            $error = "Verification mismatch: Passwords do not match.";
        } elseif (strlen($password) < 8) {
            $error = "Security validation error: Password must be at least 8 characters.";
        } else {
            try {
                // Assert uniqueness of Email Address
                $checkEmail = $db->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
                $checkEmail->execute([$email]);

                if ($checkEmail->fetchColumn() > 0) {
                    $error = "Conflict: This email address is already assigned to a profile index.";
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                    $insertUser = $db->prepare("INSERT INTO users (first_name, last_name, email, contact_number, role, address, password_hash, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
                    $insertUser->execute([$firstName, $lastName, $email, $contactNumber, $role, $address, $hashedPassword]);

                    $success = "Operational success: System user account compiled and synced.";
                    $modalSuccess = "System user account created successfully!";

                    // Refresh admin constraints status
                    $adminCount = $db->query("SELECT COUNT(*) FROM users WHERE role = 'administrator'")->fetchColumn();
                    $adminExists = ($adminCount > 0);
                }
            } catch (PDOException $e) {
                $error = "Structural Database failure: " . $e->getMessage();
            }
        }
    }

    // 2. RETRIEVE ALL ACCOUNTS TO FILL VIEW INDEXES
    try {
        // Added last_login_at and last_logout_at to the SELECT statement
        $usersStmt = $db->query("SELECT id, first_name, last_name, email, role, created_at, last_login_at, last_logout_at FROM users ORDER BY id ASC");
        $users_list = $usersStmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $users_list = [];
    }
}
