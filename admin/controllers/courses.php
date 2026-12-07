<?php

if (!defined('EDTEC_ADMIN_CONTROLLER')) {
    http_response_code(403);
    exit('Access Denied');
}

// ==========================================
// COURSES PAGE CONTROLLER & DATA SYNC
// ==========================================

// Smart PDO Connection Detector
$pdo_conn = $db ?? $conn ?? $pdo ?? null;

$courseBundledDescriptions = [''];
$courseNominalDescriptions = [''];
$courseSpecialDescriptions = [''];
$course2yrbundledData = [];
$coursenominaldurationData = [];
$coursespecialtrainingData = [];

if ($pdo_conn instanceof PDO) {
    $courseSectionsConfig = [
        'bundled' => ['table' => 'cms_course_2yr_bundled', 'baseCount' => 5],
        'nominal' => ['table' => 'cms_course_nominal_duration', 'baseCount' => 7],
        'special' => ['table' => 'cms_course_special_training', 'baseCount' => 8],
    ];

    // ---------------------------------------------------------
    // 1. UPDATE ACTION HANDLER (FORM SUBMISSION)
    // ---------------------------------------------------------
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_courses_cms') {
        try {
            $ensureExtraFieldsTable($pdo_conn, 'cms_course_extra_fields');

            // Helper function to handle UPSERT (Update if exists, Insert if missing) for static blocks
            $updateCourseSection = function($table, $data, $columns) use ($pdo_conn) {
                // Check if row 1 exists
                $check = $pdo_conn->query("SELECT course_id FROM {$table} ORDER BY course_id ASC LIMIT 1")->fetch();

                if ($check) {
                    // Update existing
                    $id = $check['course_id'];
                    $setClause = implode(", ", array_map(fn($col) => "{$col} = :{$col}", $columns));
                    $sql = "UPDATE {$table} SET {$setClause} WHERE course_id = :id";
                } else {
                    // Insert new
                    $cols = implode(", ", $columns);
                    $vals = implode(", ", array_map(fn($col) => ":{$col}", $columns));
                    $sql = "INSERT INTO {$table} ({$cols}) VALUES ({$vals})";
                }

                $stmt = $pdo_conn->prepare($sql);
                $payload = [];
                if ($check) $payload[':id'] = $id;

                foreach ($columns as $col) {
                    $payload[":{$col}"] = $data[$col] ?? '';
                }
                $stmt->execute($payload);
            };

            $pdo_conn->beginTransaction();

            $extraCourseSections = [];
            foreach ($courseSectionsConfig as $sectionKey => $cfg) {
                if (!isset($_POST[$sectionKey]) || !is_array($_POST[$sectionKey])) {
                    continue;
                }
                $descriptions = $collectRepeatingPostItems($_POST[$sectionKey], 'course_desc', 'course_desc', $cfg['baseCount']);
                $columns = ['course_title'];
                $rowPayload = ['course_title' => $_POST[$sectionKey]['course_title'] ?? ''];

                for ($i = 1; $i <= $cfg['baseCount']; $i++) {
                    $colName = 'course_desc' . $i;
                    $columns[] = $colName;
                    $rowPayload[$colName] = $descriptions[$i - 1] ?? '';
                }

                $updateCourseSection($cfg['table'], $rowPayload, $columns);
                $extraCourseSections[$sectionKey] = array_slice($descriptions, $cfg['baseCount']);
            }

            $syncExtraFieldsTable($pdo_conn, 'cms_course_extra_fields', $extraCourseSections);

            $pdo_conn->commit();
            $messageSuccess = "Course sections have been successfully updated!";
        } catch (PDOException $e) {
            if ($pdo_conn->inTransaction()) {
                $pdo_conn->rollBack();
            }
            $messageError = "Database Operation Failure: " . htmlspecialchars($e->getMessage());
        }
    }

    // ---------------------------------------------------------
    // 2. RETRIEVE DATA FOR RENDERING THE VIEW
    // ---------------------------------------------------------
    try {
        // Fetch 2-Year Bundled
        $stmt = $pdo_conn->query("SELECT * FROM cms_course_2yr_bundled ORDER BY course_id ASC LIMIT 1");
        $course2yrbundledData = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        // Fetch Nominal Duration
        $stmt = $pdo_conn->query("SELECT * FROM cms_course_nominal_duration ORDER BY course_id ASC LIMIT 1");
        $coursenominaldurationData = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        // Fetch Special Training
        $stmt = $pdo_conn->query("SELECT * FROM cms_course_special_training ORDER BY course_id ASC LIMIT 1");
        $coursespecialtrainingData = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $extraCourseMap = $fetchExtraFieldsMap($pdo_conn, 'cms_course_extra_fields', ['bundled', 'nominal', 'special']);
        $courseBundledDescriptions = $buildCmsFieldList($course2yrbundledData, $extraCourseMap['bundled'], 'course_desc', 5);
        $courseNominalDescriptions = $buildCmsFieldList($coursenominaldurationData, $extraCourseMap['nominal'], 'course_desc', 7);
        $courseSpecialDescriptions = $buildCmsFieldList($coursespecialtrainingData, $extraCourseMap['special'], 'course_desc', 8);
    } catch (PDOException $e) {
        $messageError = "Database Fetch Error: " . htmlspecialchars($e->getMessage());
    }
}
