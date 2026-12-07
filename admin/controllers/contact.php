<?php

if (!defined('EDTEC_ADMIN_CONTROLLER')) {
    http_response_code(403);
    exit('Access Denied');
}

// ==========================================
// CONTACT US PAGE CONTROLLER
// ==========================================

// Safe programmatic fallback values instantiated inside dashboard workspace
$contactData = [
    'org_name' => 'Company Name',
    'org_address' => 'Cubao, Quezon City, Metro Manila, Philippines',
    'org_email' => 'sample@gmail.com',
    'org_contact_number_globe' => 'No Contact Number.',
    'org_contact_number_smart' => 'No Contact Number.',
];

if ($db instanceof PDO) {
    // 1. HANDLE SYNCHRONOUS DATABASE UPDATE
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_contact_cms') {
        try {
            // Prepare dataset payload (matching the exact database columns)
            $payload = [
                ':org_name' => $_POST['org_name'] ?? '',
                ':org_address' => $_POST['org_address'] ?? '',
                ':org_email' => $_POST['org_email'] ?? '',
                ':org_contact_number_globe' => $_POST['org_contact_number_globe'] ?? '',
                ':org_contact_number_smart' => $_POST['org_contact_number_smart'] ?? '',
            ];

            // Check if record exists and grab its ID
            $check = $db->query("SELECT org_id FROM cms_contact_page LIMIT 1")->fetch(PDO::FETCH_ASSOC);

            if (!$check) {
                $sql = "INSERT INTO cms_contact_page (
                            org_name, org_address, org_email, org_contact_number_globe, org_contact_number_smart
                        ) VALUES (
                            :org_name, :org_address, :org_email, :org_contact_number_globe, :org_contact_number_smart
                        )";
                $stmt = $db->prepare($sql);
                $stmt->execute($payload);
            } else {
                // Safely update specific row using Primary Key instead of LIMIT 1
                $payload[':org_id'] = $check['org_id'];
                $sql = "UPDATE cms_contact_page SET 
                            org_name = :org_name, 
                            org_address = :org_address, 
                            org_email = :org_email, 
                            org_contact_number_globe = :org_contact_number_globe, 
                            org_contact_number_smart = :org_contact_number_smart
                        WHERE org_id = :org_id";
                $stmt = $db->prepare($sql);
                $stmt->execute($payload);
            }

            $messageSuccess = "Contact information updated and synchronized successfully!";
        } catch (PDOException $e) {
            // This will now print the exact database error in red
            $messageError = "Database Error: " . htmlspecialchars($e->getMessage());
        }
    }

    // 2. FETCH DATA FROM DATABASE TO VIEW WITHIN FORM
    try {
        $stmt = $db->prepare("SELECT * FROM cms_contact_page LIMIT 1");
        $stmt->execute();
        $dbData = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($dbData) {
            $contactData = array_merge($contactData, array_filter($dbData, function($value) {
                return $value !== null;
            }));
        }
    } catch (PDOException $e) {
        $messageError = "Failed to fetch contact information: " . $e->getMessage();
    }
}
