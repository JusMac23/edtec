<?php

if (!defined('EDTEC_ADMIN_CONTROLLER')) {
    http_response_code(403);
    exit('Access Denied');
}

// ==========================================
// ABOUT PAGE CONTROLLER
// ==========================================

// Safe programmatic fallback values
$aboutData = [
    'hero_title'        => 'About our organization.',
    'hero_desc1'        => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
    'hero_desc2'        => '', 'hero_desc3' => '', 'hero_desc4' => '', 'hero_desc5' => '',
    'mission_title'     => 'Our Mission', 'mission_p' => '', 'mission_img' => '',
    'vision_title'      => 'Our Vision', 'vision_p' => '', 'vision_img' => '',
    'goals_title'       => 'Our Goals',
    'goals_p1'          => '', 'goals_p2' => '', 'goals_p3' => '', 'goals_p4' => '',
    'goals_p5'          => '', 'goals_p6' => '', 'goals_p7' => '', 'goals_p8' => '',
    'tagline_title'     => 'Our Tagline',
    'tagline_p1'        => '', 'tagline_p2' => '', 'tagline_p3' => '', 'tagline_p4' => '', 'tagline_p5' => ''
];

$aboutParagraphs = ['Lorem ipsum dolor sit amet, consectetur adipiscing elit.'];
$aboutGoals = [''];
$aboutTaglines = [''];

if ($db instanceof PDO) {
    // 1. HANDLE SYNCHRONOUS DATABASE UPDATE
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_about_cms') {
        try {
            $ensureExtraFieldsTable($db, 'cms_about_extra_fields');

            // Get current images from DB to retain them if no new files are uploaded
            $imgStmt = $db->query("SELECT mission_img, vision_img FROM cms_about_page LIMIT 1");
            $currentImages = $imgStmt->fetch(PDO::FETCH_ASSOC);

            $mission_img = $currentImages['mission_img'] ?? '';
            $vision_img = $currentImages['vision_img'] ?? '';

            // Handle File Uploads safely
            $aboutUploadDir = './uploads/about/';
            if (!is_dir($aboutUploadDir)) {
                mkdir($aboutUploadDir, 0755, true);
            }

            if (!empty($_FILES['mission_img_file']['name']) && $_FILES['mission_img_file']['error'] === UPLOAD_ERR_OK) {
                $mission_ext = pathinfo($_FILES['mission_img_file']['name'], PATHINFO_EXTENSION);
                $mission_img = $aboutUploadDir . 'mission_' . time() . '.' . $mission_ext;
                move_uploaded_file($_FILES['mission_img_file']['tmp_name'], $mission_img);
            }

            if (!empty($_FILES['vision_img_file']['name']) && $_FILES['vision_img_file']['error'] === UPLOAD_ERR_OK) {
                $vision_ext = pathinfo($_FILES['vision_img_file']['name'], PATHINFO_EXTENSION);
                $vision_img = $aboutUploadDir . 'vision_' . time() . '.' . $vision_ext;
                move_uploaded_file($_FILES['vision_img_file']['tmp_name'], $vision_img);
            }

            $heroParagraphs = $collectRepeatingPostItems($_POST, 'hero_desc', 'hero_desc', 5);
            $goalsItems     = $collectRepeatingPostItems($_POST, 'goals_p', 'goals_p', 8);
            $taglineItems   = $collectRepeatingPostItems($_POST, 'tagline_p', 'tagline_p', 5);

            // Prepare dataset payload (first 5 / 8 / 5 map to legacy columns; any extra go to cms_about_extra_fields)
            $payload = [
                ':hero_title'    => $_POST['hero_title'] ?? '',
                ':hero_desc1'    => $heroParagraphs[0] ?? '',
                ':hero_desc2'    => $heroParagraphs[1] ?? '',
                ':hero_desc3'    => $heroParagraphs[2] ?? '',
                ':hero_desc4'    => $heroParagraphs[3] ?? '',
                ':hero_desc5'    => $heroParagraphs[4] ?? '',
                ':mission_title' => $_POST['mission_title'] ?? '',
                ':mission_p'     => $_POST['mission_p'] ?? '',
                ':mission_img'   => $mission_img,
                ':vision_title'  => $_POST['vision_title'] ?? '',
                ':vision_p'      => $_POST['vision_p'] ?? '',
                ':vision_img'    => $vision_img,
                ':goals_title'   => $_POST['goals_title'] ?? '',
                ':goals_p1'      => $goalsItems[0] ?? '',
                ':goals_p2'      => $goalsItems[1] ?? '',
                ':goals_p3'      => $goalsItems[2] ?? '',
                ':goals_p4'      => $goalsItems[3] ?? '',
                ':goals_p5'      => $goalsItems[4] ?? '',
                ':goals_p6'      => $goalsItems[5] ?? '',
                ':goals_p7'      => $goalsItems[6] ?? '',
                ':goals_p8'      => $goalsItems[7] ?? '',
                ':tagline_title' => $_POST['tagline_title'] ?? '',
                ':tagline_p1'    => $taglineItems[0] ?? '',
                ':tagline_p2'    => $taglineItems[1] ?? '',
                ':tagline_p3'    => $taglineItems[2] ?? '',
                ':tagline_p4'    => $taglineItems[3] ?? '',
                ':tagline_p5'    => $taglineItems[4] ?? ''
            ];

            $db->beginTransaction();

            // Verify if record exists to decide between INSERT or UPDATE
            $count = $db->query("SELECT COUNT(*) FROM cms_about_page")->fetchColumn();

            if ($count == 0) {
                $sql = "INSERT INTO cms_about_page (
                            hero_title, hero_desc1, hero_desc2, hero_desc3, hero_desc4, hero_desc5,
                            mission_title, mission_p, mission_img, vision_title, vision_p, vision_img,
                            goals_title, goals_p1, goals_p2, goals_p3, goals_p4, goals_p5, goals_p6, goals_p7, goals_p8,
                            tagline_title, tagline_p1, tagline_p2, tagline_p3, tagline_p4, tagline_p5
                        ) VALUES (
                            :hero_title, :hero_desc1, :hero_desc2, :hero_desc3, :hero_desc4, :hero_desc5,
                            :mission_title, :mission_p, :mission_img, :vision_title, :vision_p, :vision_img,
                            :goals_title, :goals_p1, :goals_p2, :goals_p3, :goals_p4, :goals_p5, :goals_p6, :goals_p7, :goals_p8,
                            :tagline_title, :tagline_p1, :tagline_p2, :tagline_p3, :tagline_p4, :tagline_p5
                        )";
            } else {
                $sql = "UPDATE cms_about_page SET 
                            hero_title = :hero_title, hero_desc1 = :hero_desc1, hero_desc2 = :hero_desc2, hero_desc3 = :hero_desc3, hero_desc4 = :hero_desc4, hero_desc5 = :hero_desc5,
                            mission_title = :mission_title, mission_p = :mission_p, mission_img = :mission_img, vision_title = :vision_title, vision_p = :vision_p, vision_img = :vision_img,
                            goals_title = :goals_title, goals_p1 = :goals_p1, goals_p2 = :goals_p2, goals_p3 = :goals_p3, goals_p4 = :goals_p4, goals_p5 = :goals_p5, goals_p6 = :goals_p6, goals_p7 = :goals_p7, goals_p8 = :goals_p8,
                            tagline_title = :tagline_title, tagline_p1 = :tagline_p1, tagline_p2 = :tagline_p2, tagline_p3 = :tagline_p3, tagline_p4 = :tagline_p4, tagline_p5 = :tagline_p5
                        LIMIT 1";
            }

            $stmt = $db->prepare($sql);
            $stmt->execute($payload);

            $syncExtraFieldsTable($db, 'cms_about_extra_fields', [
                'hero_desc' => array_slice($heroParagraphs, 5),
                'goals_p'   => array_slice($goalsItems, 8),
                'tagline_p' => array_slice($taglineItems, 5)
            ]);

            $db->commit();
            $messageSuccess = "About Us content updated and synchronized successfully!";
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $messageError = "Database Error: " . htmlspecialchars($e->getMessage()) . " Please check your input and try again.";
        }
    }

    // 2. FETCH DATA FROM DATABASE TO VIEW WITHIN FORM
    try {
        $stmt = $db->prepare("SELECT * FROM cms_about_page LIMIT 1");
        $stmt->execute();
        $dbData = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($dbData) {
            $aboutData = array_merge($aboutData, array_filter($dbData, function($val) {
                return $val !== null;
            }));
        }

        $extraFieldsMap  = $fetchExtraFieldsMap($db, 'cms_about_extra_fields', ['hero_desc', 'goals_p', 'tagline_p']);
        $aboutParagraphs = $buildCmsFieldList($aboutData, $extraFieldsMap['hero_desc'], 'hero_desc', 5);
        $aboutGoals      = $buildCmsFieldList($aboutData, $extraFieldsMap['goals_p'], 'goals_p', 8);
        $aboutTaglines   = $buildCmsFieldList($aboutData, $extraFieldsMap['tagline_p'], 'tagline_p', 5);
    } catch (PDOException $e) {
        $messageError = "Failed to fetch layout content: " . $e->getMessage();
    }
}
