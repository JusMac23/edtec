<?php

if (!defined('EDTEC_ADMIN_CONTROLLER')) {
    http_response_code(403);
    exit('Access Denied');
}

// ==========================================
// POLICY GUIDELINES PAGE CONTROLLER
// ==========================================

// Safe programmatic fallback values instantiated inside dashboard workspace
$policyData = [
    'policy_title' => 'Administrative Rules',
    'policy_desc1' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
    'policy_desc2' => 'Additional description for the policy section.',
    'policy_desc3' => 'Yet another description for the policy section.',
    'policy_desc4' => 'One more description for the policy section.',
];

$policyDescriptions = [$policyData['policy_desc1']];

if ($db instanceof PDO) {
    // 1. HANDLE SYNCHRONOUS DATABASE UPDATE
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_policy_cms') {
        try {
            $ensureExtraFieldsTable($db, 'cms_policy_extra_fields');

            $policyItems = $collectRepeatingPostItems($_POST, 'policy_desc', 'policy_desc', 4);

            // Prepare dataset payload (first 4 map to legacy columns; any extra go to cms_policy_extra_fields)
            $payload = [
                ':policy_title' => $_POST['policy_title'] ?? '',
                ':policy_desc1' => $policyItems[0] ?? '',
                ':policy_desc2' => $policyItems[1] ?? '',
                ':policy_desc3' => $policyItems[2] ?? '',
                ':policy_desc4' => $policyItems[3] ?? '',
            ];

            $db->beginTransaction();

            // Verify if record exists to decide between INSERT or UPDATE
            $count = $db->query("SELECT COUNT(*) FROM cms_policy_page")->fetchColumn();

            if ($count == 0) {
                $sql = "INSERT INTO cms_policy_page (
                            policy_title, policy_desc1, policy_desc2, policy_desc3, policy_desc4
                        ) VALUES (
                            :policy_title, :policy_desc1, :policy_desc2, :policy_desc3, :policy_desc4
                        )";
            } else {
                $sql = "UPDATE cms_policy_page SET 
                            policy_title = :policy_title, policy_desc1 = :policy_desc1, policy_desc2 = :policy_desc2, policy_desc3 = :policy_desc3, policy_desc4 = :policy_desc4
                        LIMIT 1";
            }

            $stmt = $db->prepare($sql);
            $stmt->execute($payload);

            $syncExtraFieldsTable($db, 'cms_policy_extra_fields', [
                'policy_desc' => array_slice($policyItems, 4),
            ]);

            $db->commit();
            $messageSuccess = "Policy content updated and synchronized successfully!";
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $messageError = "Database Error: " . htmlspecialchars($e->getMessage()) . " Please check your input and try again.";
        }
    }

    // 2. FETCH DATA FROM DATABASE TO VIEW WITHIN FORM
    try {
        $stmt = $db->prepare("SELECT * FROM cms_policy_page LIMIT 1");
        $stmt->execute();
        $dbData = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($dbData) {
            $policyData = array_merge($policyData, array_filter($dbData, function($value) {
                return $value !== null;
            }));
        }

        $extraPolicyMap = $fetchExtraFieldsMap($db, 'cms_policy_extra_fields', ['policy_desc']);
        $policyDescriptions = $buildCmsFieldList($policyData, $extraPolicyMap['policy_desc'], 'policy_desc', 4);
    } catch (PDOException $e) {
        $messageError = "Failed to fetch layout content: " . $e->getMessage();
    }
}
