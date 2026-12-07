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
$editUserError = '';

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
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email format: please enter a valid email address.";
        } elseif ($password !== $confirmPass) {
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

    // 2. HANDLE SYSTEM USER PROFILE UPDATE (FULL NAME & EMAIL) VIA MODAL
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && in_array($_POST['action'], ['update_user_cms', 'update_user_email_cms'], true)) {
        $isFullUpdate = ($_POST['action'] === 'update_user_cms');
        $targetUserId = (int) ($_POST['user_id'] ?? 0);
        $newFirstName = trim($_POST['first_name'] ?? '');
        $newLastName  = trim($_POST['last_name'] ?? '');
        $newEmail     = trim($_POST['new_email'] ?? ($_POST['email'] ?? ''));

        if ($targetUserId <= 0) {
            $editUserError = "Selected user account could not be found.";
        } elseif ($isFullUpdate && ($newFirstName === '' || $newLastName === '')) {
            $editUserError = "Please enter both first name and last name.";
        } elseif (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $editUserError = "Please enter a valid email address.";
        } else {
            try {
                $targetCheck = $db->prepare("SELECT id, first_name, last_name FROM users WHERE id = ? LIMIT 1");
                $targetCheck->execute([$targetUserId]);
                $existingTarget = $targetCheck->fetch(PDO::FETCH_ASSOC);

                if (!$existingTarget) {
                    $editUserError = "Selected user account could not be found.";
                } else {
                    $dupCheck = $db->prepare("SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?");
                    $dupCheck->execute([$newEmail, $targetUserId]);

                    if ($dupCheck->fetchColumn() > 0) {
                        $editUserError = "Conflict: That email address is already assigned to another account.";
                    } else {
                        $finalFirstName = $isFullUpdate ? $newFirstName : (string) ($existingTarget['first_name'] ?? '');
                        $finalLastName  = $isFullUpdate ? $newLastName : (string) ($existingTarget['last_name'] ?? '');

                        $updateUserStmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, updated_at = NOW() WHERE id = ?");
                        $updateUserStmt->execute([$finalFirstName, $finalLastName, $newEmail, $targetUserId]);

                        if (isset($userId) && (int) $userId === $targetUserId && is_array($currentUser)) {
                            $currentUser['first_name'] = $finalFirstName;
                            $currentUser['last_name']  = $finalLastName;
                            $currentUser['email']      = $newEmail;
                        }

                        $updatedFullName = trim("{$finalFirstName} {$finalLastName}");
                        $modalSuccess = "User profile updated for {$updatedFullName} ({$newEmail}).";
                    }
                }
            } catch (PDOException $e) {
                $editUserError = "Structural Database failure: " . $e->getMessage();
            }
        }

        if ($editUserError !== '') {
            $modalError = $editUserError;
        }
    }

    // 3. RETRIEVE ALL ACCOUNTS TO FILL VIEW INDEXES
    try {
        // Added last_login_at and last_logout_at to the SELECT statement
        $usersStmt = $db->query("SELECT id, first_name, last_name, email, role, created_at, last_login_at, last_logout_at FROM users ORDER BY id ASC");
        $users_list = $usersStmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $users_list = [];
    }
}
