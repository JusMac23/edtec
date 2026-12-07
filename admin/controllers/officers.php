<?php

if (!defined('EDTEC_ADMIN_CONTROLLER')) {
    http_response_code(403);
    exit('Access Denied');
}

// ==========================================
// OFFICERS PAGE CONTROLLER (CRUD OPERATIONS)
// ==========================================

$allOfficers = [];
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($db instanceof PDO) {
    // ---------------------------------------------------------
    // 1. DELETE ACTION HANDLER
    // ---------------------------------------------------------
    if (isset($_GET['action']) && $_GET['action'] === 'delete_officer' && isset($_GET['officer_id']) && isset($_GET['category'])) {
        try {
            $officerId = (int)$_GET['officer_id'];
            $category = $_GET['category'];

            $tables = [
                'bot'  => 'cms_officers_bot_page',
                'ofad' => 'cms_officers_ofad_page',
                'tit'  => 'cms_officers_tit_page'
            ];

            if (array_key_exists($category, $tables)) {
                $targetTable = $tables[$category];

                // Optional: Fetch old photo to delete file from disk storage
                $imgStmt = $db->prepare("SELECT officer_photo FROM {$targetTable} WHERE officer_id = :id");
                $imgStmt->execute([':id' => $officerId]);
                $oldPhoto = $imgStmt->fetchColumn();
                if (!empty($oldPhoto) && file_exists($oldPhoto)) {
                    unlink($oldPhoto);
                }

                // Execute Deletion
                $stmt = $db->prepare("DELETE FROM {$targetTable} WHERE officer_id = :id");
                $stmt->execute([':id' => $officerId]);

                $messageSuccess = "Officer profile successfully deleted";
            }
        } catch (PDOException $e) {
            $messageError = "Deletion Fault: " . htmlspecialchars($e->getMessage());
        }
    }

    // ---------------------------------------------------------
    // 2. CREATE AND UPDATE ACTION HANDLER
    // ---------------------------------------------------------
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_officers_cms') {
        try {
            $category = $_POST['officer_category'] ?? 'bot';
            $formMode = $_POST['form_mode'] ?? 'create'; // Detect create vs edit
            $officerId = isset($_POST['officer_id']) ? (int)$_POST['officer_id'] : 0;

            $tables = [
                'bot'  => 'cms_officers_bot_page',
                'ofad' => 'cms_officers_ofad_page',
                'tit'  => 'cms_officers_tit_page'
            ];

            $targetTable = $tables[$category] ?? 'cms_officers_bot_page';
            $officersUploadDir = './uploads/officers/';

            if (!is_dir($officersUploadDir)) {
                mkdir($officersUploadDir, 0755, true);
            }

            // Photo Handler
            $officer_photo = $_POST['existing_photo'] ?? ''; // fallback to old photo if editing
            if (!empty($_FILES['officer_photo']['name']) && $_FILES['officer_photo']['error'] === UPLOAD_ERR_OK) {
                // Delete old image if it exists during update
                if (!empty($_POST['existing_photo']) && file_exists($_POST['existing_photo'])) {
                    unlink($_POST['existing_photo']);
                }
                $ext = pathinfo($_FILES['officer_photo']['name'], PATHINFO_EXTENSION);
                $officer_photo = $officersUploadDir . $category . '_officer_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['officer_photo']['tmp_name'], $officer_photo);
            }

            $payload = [
                ':officer_firstname'     => $_POST['officer_firstname'] ?? '',
                ':officer_middleinitial' => $_POST['officer_middleinitial'] ?? '',
                ':officer_lastname'      => $_POST['officer_lastname'] ?? '',
                ':officer_position'      => $_POST['officer_position'] ?? '',
                ':officer_photo'         => $officer_photo
            ];

            if ($formMode === 'edit' && $officerId > 0) {
                // Update Route
                $payload[':id'] = $officerId;
                $sql = "UPDATE {$targetTable} SET 
                            officer_firstname = :officer_firstname, 
                            officer_middleinitial = :officer_middleinitial, 
                            officer_lastname = :officer_lastname, 
                            officer_position = :officer_position, 
                            officer_photo = :officer_photo 
                        WHERE officer_id = :id";
                $stmt = $db->prepare($sql);
                $stmt->execute($payload);
                $messageSuccess = "Officer profile updated successfully!";
            } else {
                // Create Route
                $sql = "INSERT INTO {$targetTable} (
                            officer_firstname, officer_middleinitial, officer_lastname, officer_position, officer_photo
                        ) VALUES (
                            :officer_firstname, :officer_middleinitial, :officer_lastname, :officer_position, :officer_photo
                        )";
                $stmt = $db->prepare($sql);
                $stmt->execute($payload);
                $messageSuccess = "New Officer successfully added!";
            }
        } catch (PDOException $e) {
            $messageError = "Database Operation Failure: " . htmlspecialchars($e->getMessage());
        }
    }

    // ---------------------------------------------------------
    // 3. RETRIEVE ALL PROFILES FOR RE-RENDERING (WITH SEARCH)
    // ---------------------------------------------------------
    try {
        $allOfficers = [];

        $tablesConfig = [
            ['table' => 'cms_officers_bot_page',  'slug' => 'bot',  'label' => 'Board of Trustees'],
            ['table' => 'cms_officers_ofad_page', 'slug' => 'ofad', 'label' => 'Administration'],
            ['table' => 'cms_officers_tit_page',  'slug' => 'tit',  'label' => 'Training & Instructions']
        ];

        foreach ($tablesConfig as $config) {
            $tableName = $config['table'];

            if (!empty($searchQuery)) {
                $sql = "SELECT * FROM {$tableName} WHERE 
                        officer_firstname LIKE :search OR 
                        officer_middleinitial LIKE :search OR 
                        officer_lastname LIKE :search OR 
                        officer_position LIKE :search OR 
                        CAST(officer_id AS CHAR) LIKE :search 
                        ORDER BY officer_id ASC";
                $stmt = $db->prepare($sql);
                $stmt->execute([':search' => '%' . $searchQuery . '%']);
            } else {
                $stmt = $db->query("SELECT * FROM {$tableName} ORDER BY officer_id ASC");
            }

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $row['category_slug'] = $config['slug'];
                $row['category_label'] = $config['label'];
                $allOfficers[] = $row;
            }
        }
    } catch (PDOException $e) {
        $messageError = "System Synchronization Error: " . $e->getMessage();
    }
}
