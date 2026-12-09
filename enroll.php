<?php

require_once __DIR__ . '/auth/auth.php';
require_once __DIR__ . '/includes/enrollment_helper.php';
require_once __DIR__ . '/includes/ph_address_helper.php';

if (isset($_GET['ph_addr']) && $_GET['ph_addr'] === 'barangays') {
    header('Content-Type: application/json; charset=UTF-8');
    $cityCode = preg_replace('/[^0-9A-Za-z_-]/', '', (string) ($_GET['city_code'] ?? ''));
    $barangays = $cityCode !== '' ? edtec_get_ph_barangays_for_city($cityCode) : [];
    echo json_encode(['barangays' => $barangays], JSON_UNESCAPED_UNICODE);
    exit;
}

$phLocations = edtec_get_ph_provinces_cities();
$phProvinces = $phLocations['provinces'];
$phCitiesByProv = $phLocations['cities'];

$tracks = edtec_get_enrollment_courses($pdo ?? null);
$requirementCatalog = edtec_get_requirement_catalog();
$registrarContact = edtec_get_registrar_contact($pdo ?? null);

$programParam = strtolower(trim((string) ($_GET['program'] ?? $_POST['program_key'] ?? 'bundled')));
if (!isset($tracks[$programParam])) {
    $programParam = 'bundled';
}

if (empty($_SESSION['csrf_enroll_form'])) {
    try {
        $_SESSION['csrf_enroll_form'] = bin2hex(random_bytes(32));
    } catch (\Throwable $e) {
        $_SESSION['csrf_enroll_form'] = hash('sha256', uniqid('enroll_', true));
    }
}
$csrfToken = $_SESSION['csrf_enroll_form'];

$errors = [];
$old = [
    'program_key'           => $programParam,
    'course_name'           => trim((string) ($_POST['course_name'] ?? '')),
    'applicant_type'        => trim((string) ($_POST['applicant_type'] ?? 'freshman')),
    'preferred_schedule'    => trim((string) ($_POST['preferred_schedule'] ?? 'Weekday (Morning)')),
    'first_name'            => trim((string) ($_POST['first_name'] ?? '')),
    'middle_name'           => trim((string) ($_POST['middle_name'] ?? '')),
    'last_name'             => trim((string) ($_POST['last_name'] ?? '')),
    'suffix'                => trim((string) ($_POST['suffix'] ?? '')),
    'date_of_birth'         => trim((string) ($_POST['date_of_birth'] ?? '')),
    'sex'                   => trim((string) ($_POST['sex'] ?? '')),
    'civil_status'          => trim((string) ($_POST['civil_status'] ?? 'Single')),
    'nationality'           => trim((string) ($_POST['nationality'] ?? 'Filipino')),
    'place_of_birth'        => trim((string) ($_POST['place_of_birth'] ?? '')),
    'email'                 => trim((string) ($_POST['email'] ?? '')),
    'contact_number'        => trim((string) ($_POST['contact_number'] ?? '')),
    'facebook_profile'      => trim((string) ($_POST['facebook_profile'] ?? '')),
    'street_address'        => trim((string) ($_POST['street_address'] ?? '')),
    'barangay'              => trim((string) ($_POST['barangay'] ?? '')),
    'city_municipality'     => trim((string) ($_POST['city_municipality'] ?? '')),
    'province'              => trim((string) ($_POST['province'] ?? '')),
    'zip_code'              => trim((string) ($_POST['zip_code'] ?? '')),
    'guardian_name'         => trim((string) ($_POST['guardian_name'] ?? '')),
    'guardian_relationship' => trim((string) ($_POST['guardian_relationship'] ?? 'Parent')),
    'guardian_contact'      => trim((string) ($_POST['guardian_contact'] ?? '')),
    'last_school_attended'  => trim((string) ($_POST['last_school_attended'] ?? '')),
    'school_address'        => trim((string) ($_POST['school_address'] ?? '')),
    'highest_attainment'    => trim((string) ($_POST['highest_attainment'] ?? '')),
    'year_graduated'        => trim((string) ($_POST['year_graduated'] ?? '')),
    'general_average'       => trim((string) ($_POST['general_average'] ?? '')),
    'lrn'                   => trim((string) ($_POST['lrn'] ?? '')),
    'student_notes'         => trim((string) ($_POST['student_notes'] ?? '')),
    'submitted_reqs'        => isset($_POST['submitted_reqs']) && is_array($_POST['submitted_reqs']) ? array_values($_POST['submitted_reqs']) : [],
];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_enrollment') {
    $postedCsrf = (string) ($_POST['csrf_token'] ?? '');
    if ($postedCsrf === '' || !hash_equals($csrfToken, $postedCsrf)) {
        $errors[] = 'Your session expired. Please refresh and submit the enrollment form again.';
    }

    // Simple honeypot check
    if (!empty($_POST['website_url'])) {
        $errors[] = 'Invalid form submission detected.';
    }

    $selectedTrackKey = (string) ($old['program_key'] ?? '');
    if (!isset($tracks[$selectedTrackKey])) {
        $errors[] = 'Please select a valid program category.';
    } else {
        $validCourses = $tracks[$selectedTrackKey]['courses'];
        if ($old['course_name'] === '' || !in_array($old['course_name'], $validCourses, true)) {
            $errors[] = 'Please choose a valid course under the selected program.';
        }
    }

    if (!in_array($old['applicant_type'], ['freshman', 'transferee', 're_admission'], true)) {
        $errors[] = 'Please select a valid applicant classification.';
    }

    $requiredFields = [
        'first_name'            => 'First Name',
        'last_name'             => 'Last Name',
        'date_of_birth'         => 'Date of Birth',
        'sex'                   => 'Sex',
        'civil_status'          => 'Civil Status',
        'nationality'           => 'Nationality',
        'place_of_birth'        => 'Place of Birth',
        'email'                 => 'Email Address',
        'contact_number'        => 'Contact Number',
        'street_address'        => 'Street / House No. / Sitio',
        'barangay'              => 'Barangay',
        'city_municipality'     => 'City / Municipality',
        'province'              => 'Province',
        'guardian_name'         => 'Parent / Guardian Full Name',
        'guardian_relationship' => 'Guardian Relationship',
        'guardian_contact'      => 'Guardian Contact Number',
        'last_school_attended'  => 'Last School Attended',
        'highest_attainment'    => 'Highest Educational Attainment',
        'year_graduated'        => 'Year Graduated / Last Attended',
    ];

    foreach ($requiredFields as $field => $label) {
        if ($old[$field] === '') {
            $errors[] = "{$label} is required.";
        }
    }

    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($old['date_of_birth'] !== '') {
        $dobTs = strtotime($old['date_of_birth']);
        if ($dobTs === false || $dobTs > time()) {
            $errors[] = 'Please enter a valid date of birth.';
        }
    }

    if ($old['province'] !== '' && $old['city_municipality'] !== '') {
        $autoZip = edtec_resolve_ph_zip($old['province'], $old['city_municipality'], $old['barangay']);
        if ($autoZip !== '') {
            $old['zip_code'] = $autoZip;
        }
    }

    if (empty($_POST['agree_terms'])) {
        $errors[] = 'Please confirm the declaration and acknowledge the enrollment policies.';
    }

    $docPath = '';
    if (empty($errors) && isset($_FILES['supporting_document'])) {
        $uploadRes = edtec_store_enrollment_document($_FILES['supporting_document'], __DIR__);
        if (!$uploadRes['ok']) {
            $errors[] = (string) ($uploadRes['error'] ?? 'Supporting document upload failed.');
        } else {
            $docPath = (string) ($uploadRes['path'] ?? '');
        }
    }

    if (empty($errors)) {
        try {
            edtec_ensure_enrollments_table($pdo);
            $referenceNo = edtec_generate_reference_no($pdo);
            $programCategory = $tracks[$selectedTrackKey]['label'];

            $allowedReqs = $requirementCatalog[$old['applicant_type']] ?? [];
            $cleanReqs = array_values(array_filter(
                array_map('strval', $old['submitted_reqs']),
                static fn(string $item): bool => in_array($item, $allowedReqs, true)
            ));

            $insertStmt = $pdo->prepare("
                INSERT INTO student_enrollments (
                    reference_no, program_category, course_name, applicant_type, preferred_schedule,
                    first_name, middle_name, last_name, suffix, date_of_birth, sex, civil_status, nationality, place_of_birth,
                    email, contact_number, facebook_profile, street_address, barangay, city_municipality, province, zip_code,
                    guardian_name, guardian_relationship, guardian_contact,
                    last_school_attended, school_address, highest_attainment, year_graduated, general_average, lrn,
                    submitted_requirements, student_notes, supporting_document, status
                ) VALUES (
                    :reference_no, :program_category, :course_name, :applicant_type, :preferred_schedule,
                    :first_name, :middle_name, :last_name, :suffix, :date_of_birth, :sex, :civil_status, :nationality, :place_of_birth,
                    :email, :contact_number, :facebook_profile, :street_address, :barangay, :city_municipality, :province, :zip_code,
                    :guardian_name, :guardian_relationship, :guardian_contact,
                    :last_school_attended, :school_address, :highest_attainment, :year_graduated, :general_average, :lrn,
                    :submitted_requirements, :student_notes, :supporting_document, 'pending'
                )
            ");

            $insertStmt->execute([
                'reference_no'           => $referenceNo,
                'program_category'       => $programCategory,
                'course_name'            => $old['course_name'],
                'applicant_type'         => $old['applicant_type'],
                'preferred_schedule'     => $old['preferred_schedule'],
                'first_name'             => $old['first_name'],
                'middle_name'            => $old['middle_name'] !== '' ? $old['middle_name'] : null,
                'last_name'              => $old['last_name'],
                'suffix'                 => $old['suffix'] !== '' ? $old['suffix'] : null,
                'date_of_birth'          => $old['date_of_birth'],
                'sex'                    => $old['sex'],
                'civil_status'           => $old['civil_status'],
                'nationality'            => $old['nationality'],
                'place_of_birth'         => $old['place_of_birth'],
                'email'                  => $old['email'],
                'contact_number'         => $old['contact_number'],
                'facebook_profile'       => $old['facebook_profile'] !== '' ? $old['facebook_profile'] : null,
                'street_address'         => $old['street_address'],
                'barangay'               => $old['barangay'],
                'city_municipality'      => $old['city_municipality'],
                'province'               => $old['province'],
                'zip_code'               => $old['zip_code'] !== '' ? $old['zip_code'] : null,
                'guardian_name'          => $old['guardian_name'],
                'guardian_relationship'  => $old['guardian_relationship'],
                'guardian_contact'       => $old['guardian_contact'],
                'last_school_attended'   => $old['last_school_attended'],
                'school_address'         => $old['school_address'] !== '' ? $old['school_address'] : null,
                'highest_attainment'     => $old['highest_attainment'],
                'year_graduated'         => $old['year_graduated'],
                'general_average'        => $old['general_average'] !== '' ? $old['general_average'] : null,
                'lrn'                    => $old['lrn'] !== '' ? $old['lrn'] : null,
                'submitted_requirements' => json_encode($cleanReqs, JSON_UNESCAPED_UNICODE),
                'student_notes'          => $old['student_notes'] !== '' ? $old['student_notes'] : null,
                'supporting_document'    => $docPath !== '' ? $docPath : null,
            ]);

            if (!isset($_SESSION['enrollment_access_refs']) || !is_array($_SESSION['enrollment_access_refs'])) {
                $_SESSION['enrollment_access_refs'] = [];
            }
            $_SESSION['enrollment_access_refs'][$referenceNo] = strtolower($old['email']);

            // Rotate CSRF token after successful submit
            $_SESSION['csrf_enroll_form'] = bin2hex(random_bytes(32));

            $savedRow = array_merge($old, [
                'reference_no'     => $referenceNo,
                'program_category' => $programCategory,
            ]);
            $statusUrl = edtec_build_public_url('enroll-status.php?ref=' . urlencode($referenceNo) . '&email=' . urlencode($old['email']));
            edtec_send_enrollment_email($savedRow, $registrarContact, 'submitted', $statusUrl);

            header('Location: enroll-status.php?ref=' . urlencode($referenceNo) . '&submitted=1');
            exit;
        } catch (\Throwable $e) {
            error_log('Enrollment Submit Error: ' . $e->getMessage());
            $errors[] = 'We could not save your enrollment right now. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enroll Now - EDTEC Academy</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <script>
        (function () {
            var t = localStorage.getItem('theme');
            if (t === 'dark' || (!t && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else if (t === 'light') {
                document.documentElement.setAttribute('data-theme', 'light');
            }
            document.documentElement.classList.add('edtec-js', 'edtec-entering');
        })();
    </script>
    <link rel="stylesheet" href="./css/effects.css">
    <script src="./js/effects.js" defer></script>
    <style>
        :root {
            --page-bg: #f8fafc; --card-bg: #ffffff; --card-border: rgba(226, 232, 240, 0.9);
            --text-main: #0f172a; --text-subtle: #64748b; --accent-primary: #4f46e5;
            --accent-primary-hover: #4338ca; --accent-amber: #f59e0b;
            --badge-bg: rgba(79, 70, 229, 0.08); --badge-border: rgba(79, 70, 229, 0.2); --badge-text: #4f46e5;
            --input-bg: #ffffff; --input-border: #cbd5e1; --focus-ring: rgba(79, 70, 229, 0.22);
            --subtle-surface: #f1f5f9;
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05); --shadow-md: 0 12px 28px -6px rgba(15, 23, 42, 0.08);
        }
        [data-theme="dark"], body.dark {
            --page-bg: #020617; --card-bg: #0f172a; --card-border: rgba(255, 255, 255, 0.09);
            --text-main: #f8fafc; --text-subtle: #94a3b8; --accent-primary: #6366f1;
            --accent-primary-hover: #818cf8; --accent-amber: #fbbf24;
            --badge-bg: rgba(99, 102, 241, 0.16); --badge-border: rgba(99, 102, 241, 0.32); --badge-text: #a5b4fc;
            --input-bg: #020617; --input-border: rgba(255, 255, 255, 0.15); --focus-ring: rgba(129, 140, 248, 0.28);
            --subtle-surface: #1e293b;
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.35); --shadow-md: 0 12px 28px -6px rgba(0, 0, 0, 0.5);
        }

        body { background-color: var(--page-bg); color: var(--text-main); font-family: 'Inter', 'Poppins', -apple-system, sans-serif; margin: 0; min-height: 100vh; display: flex; flex-direction: column; }

        .hero-banner { width: 100%; padding: 3.5rem 1.5rem 2.5rem; background: linear-gradient(180deg, var(--card-bg) 0%, var(--page-bg) 100%); border-bottom: 1px solid var(--card-border); text-align: center; }
        .hero-banner-content { max-width: 920px; margin: 0 auto; }
        .hero-banner span.section-tag { color: var(--accent-amber); font-size: 0.85rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; display: block; margin-bottom: 0.5rem; }
        .hero-banner h1 { font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; letter-spacing: -0.025em; margin: 0 0 0.85rem 0; line-height: 1.2; }
        .hero-banner p { font-size: 1.05rem; color: var(--text-subtle); margin: 0 auto; max-width: 720px; line-height: 1.6; }

        .hero-status-link { display: inline-flex; align-items: center; gap: 0.45rem; margin-top: 1.5rem; padding: 0.55rem 1.15rem; border-radius: 9999px; background: var(--badge-bg); border: 1px solid var(--badge-border); color: var(--badge-text); text-decoration: none; font-size: 0.875rem; font-weight: 600; transition: all 0.25s ease; }
        .hero-status-link:hover { transform: translateY(-2px); box-shadow: 0 8px 20px -6px rgba(79, 70, 229, 0.3); }

        main.enroll-wrapper { flex: 1; max-width: 1080px; width: 100%; margin: 0 auto; padding: 2.75rem 1.5rem 4.5rem; box-sizing: border-box; }

        .enroll-alert { padding: 1rem 1.25rem; border-radius: 14px; margin-bottom: 1.75rem; border: 1px solid rgba(239, 68, 68, 0.35); background: rgba(239, 68, 68, 0.1); color: #dc2626; font-size: 0.92rem; }
        html[data-theme="dark"] .enroll-alert { color: #fca5a5; background: rgba(127, 29, 29, 0.28); }
        .enroll-alert ul { margin: 0.5rem 0 0 1.2rem; padding: 0; }

        .enroll-form-layout { display: flex; flex-direction: column; gap: 2rem; }

        .enroll-card { background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 20px; padding: 2rem 2.25rem; box-shadow: var(--shadow-sm); position: relative; overflow: hidden; }
        .enroll-card::before { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: linear-gradient(180deg, var(--accent-primary), var(--accent-amber)); }

        .enroll-card-header { display: flex; align-items: center; gap: 0.85rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--card-border); }
        .enroll-step-badge { width: 38px; height: 38px; border-radius: 11px; background: var(--badge-bg); border: 1px solid var(--badge-border); color: var(--badge-text); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.95rem; flex-shrink: 0; }
        .enroll-card-header h2 { margin: 0; font-size: 1.25rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.015em; }
        .enroll-card-header p { margin: 0.2rem 0 0; font-size: 0.85rem; color: var(--text-subtle); }

        .form-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.2rem; }
        .form-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.2rem; }
        .form-grid-4 { display: grid; grid-template-columns: 1.3fr 1.1fr 1.3fr 0.7fr; gap: 1.1rem; }
        .span-2 { grid-column: span 2; }

        .form-group { display: flex; flex-direction: column; gap: 0.45rem; }
        .form-group label { font-size: 0.85rem; font-weight: 600; color: var(--text-main); }
        .req-star { color: #ef4444; margin-left: 2px; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 0.7rem 0.95rem; border: 1px solid var(--input-border); border-radius: 11px;
            background: var(--input-bg); color: var(--text-main); font-family: inherit; font-size: 0.925rem;
            box-sizing: border-box; transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .form-group input::placeholder, .form-group textarea::placeholder { color: var(--text-subtle); opacity: 0.75; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none; border-color: var(--accent-primary); box-shadow: 0 0 0 4px var(--focus-ring);
        }
        .form-group select:disabled { opacity: 0.62; cursor: not-allowed; background: var(--subtle-surface); }
        .form-group input.zip-auto-input[readonly] { background: var(--subtle-surface); font-weight: 700; color: var(--badge-text); cursor: default; }
        .form-group textarea { min-height: 96px; resize: vertical; }
        .field-hint { font-size: 0.78rem; color: var(--text-subtle); }
        .zip-auto-hint.zip-matched { color: var(--badge-text); font-weight: 600; }

        .req-checklist { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 0.75rem; margin-top: 0.5rem; }
        .req-item { display: flex; align-items: flex-start; gap: 0.65rem; padding: 0.75rem 0.9rem; border-radius: 12px; background: var(--subtle-surface); border: 1px solid var(--card-border); cursor: pointer; font-size: 0.86rem; line-height: 1.45; color: var(--text-main); transition: border-color 0.2s ease, background-color 0.2s ease; }
        .req-item:hover { border-color: var(--accent-primary); }
        .req-item input[type="checkbox"] { width: 17px; height: 17px; margin-top: 2px; accent-color: var(--accent-primary); flex-shrink: 0; }

        .fee-notice-box { background: var(--badge-bg); border: 1px solid var(--badge-border); border-radius: 14px; padding: 1.15rem 1.35rem; margin-bottom: 1.25rem; display: flex; flex-direction: column; gap: 0.45rem; }
        .fee-notice-box strong { color: var(--badge-text); font-size: 0.95rem; }
        .fee-notice-box p { margin: 0; font-size: 0.875rem; color: var(--text-subtle); line-height: 1.55; }

        .agree-row { display: flex; align-items: flex-start; gap: 0.7rem; font-size: 0.9rem; line-height: 1.5; color: var(--text-main); cursor: pointer; margin-bottom: 1.5rem; }
        .agree-row input { width: 18px; height: 18px; margin-top: 3px; accent-color: var(--accent-primary); flex-shrink: 0; }

        .submit-enroll-btn {
            width: 100%; height: 52px; border: none; border-radius: 14px; cursor: pointer;
            background: linear-gradient(135deg, var(--accent-primary), #6366f1); color: #ffffff;
            font-family: inherit; font-size: 1rem; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 0.55rem;
            box-shadow: 0 10px 24px -6px rgba(79, 70, 229, 0.45); transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .submit-enroll-btn:hover { transform: translateY(-2px); box-shadow: 0 14px 28px -6px rgba(79, 70, 229, 0.55); }

        @media screen and (max-width: 820px) {
            .form-grid-4, .form-grid-3, .form-grid-2 { grid-template-columns: 1fr; }
            .span-2 { grid-column: auto; }
            .enroll-card { padding: 1.5rem 1.25rem; }
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="hero-banner">
        <div class="hero-banner-content">
            <span class="section-tag">// STUDENT ADMISSIONS</span>
            <h1>Enroll Now at EDTEC Academy</h1>
            <p>Complete your student enrollment application below. Once reviewed and approved by the Registrar, you will receive your official payment assessment receipt for over-the-counter settlement.</p>
            <a href="enroll-status.php" class="hero-status-link">
                <span class="material-symbols-outlined" style="font-size: 18px;">receipt_long</span>
                Already Applied? Check Status &amp; Official Receipt
            </a>
        </div>
    </section>

    <main class="enroll-wrapper">
        <?php if (!empty($errors)): ?>
            <div class="enroll-alert" role="alert">
                <strong>Please review the following before submitting:</strong>
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="enroll.php" method="POST" enctype="multipart/form-data" class="enroll-form-layout" id="studentEnrollForm">
            <input type="hidden" name="action" value="submit_enrollment">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div style="position:absolute;left:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
                <label for="website_url">Website</label>
                <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
            </div>

            <!-- 1. Program & Applicant Classification -->
            <section class="enroll-card" data-spotlight data-reveal="fade-up">
                <div class="enroll-card-header">
                    <div class="enroll-step-badge">1</div>
                    <div>
                        <h2>Program &amp; Applicant Classification</h2>
                        <p>Select your desired course track, specific course, and admission category.</p>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="program_key">Program Track <span class="req-star">*</span></label>
                        <select id="program_key" name="program_key" required>
                            <?php foreach ($tracks as $tKey => $track): ?>
                                <option value="<?= htmlspecialchars($tKey, ENT_QUOTES, 'UTF-8') ?>" <?= $old['program_key'] === $tKey ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($track['label'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="course_name">Course Applying For <span class="req-star">*</span></label>
                        <select id="course_name" name="course_name" required></select>
                    </div>

                    <div class="form-group">
                        <label for="applicant_type">Applicant Type <span class="req-star">*</span></label>
                        <select id="applicant_type" name="applicant_type" required>
                            <option value="freshman" <?= $old['applicant_type'] === 'freshman' ? 'selected' : '' ?>>Freshman (New Student)</option>
                            <option value="transferee" <?= $old['applicant_type'] === 'transferee' ? 'selected' : '' ?>>Transferee</option>
                            <option value="re_admission" <?= $old['applicant_type'] === 're_admission' ? 'selected' : '' ?>>Re-Admission (Returning Student)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="preferred_schedule">Preferred Schedule <span class="req-star">*</span></label>
                        <select id="preferred_schedule" name="preferred_schedule" required>
                            <?php foreach (['Weekday (Morning)', 'Weekday (Afternoon)', 'Weekend (Saturday)', 'Flexible / Blended'] as $sched): ?>
                                <option value="<?= htmlspecialchars($sched, ENT_QUOTES, 'UTF-8') ?>" <?= $old['preferred_schedule'] === $sched ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($sched, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </section>

            <!-- 2. Personal Information -->
            <section class="enroll-card" data-spotlight data-reveal="fade-up">
                <div class="enroll-card-header">
                    <div class="enroll-step-badge">2</div>
                    <div>
                        <h2>Personal Information</h2>
                        <p>Provide your complete legal name and personal background as shown on your PSA Birth Certificate.</p>
                    </div>
                </div>
                <div class="form-grid-4" style="margin-bottom: 1.2rem;">
                    <div class="form-group">
                        <label for="first_name">First Name <span class="req-star">*</span></label>
                        <input type="text" id="first_name" name="first_name" required placeholder="Juan" value="<?= htmlspecialchars($old['first_name'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="middle_name">Middle Name</label>
                        <input type="text" id="middle_name" name="middle_name" placeholder="Santos" value="<?= htmlspecialchars($old['middle_name'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name <span class="req-star">*</span></label>
                        <input type="text" id="last_name" name="last_name" required placeholder="Dela Cruz" value="<?= htmlspecialchars($old['last_name'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="suffix">Suffix</label>
                        <input type="text" id="suffix" name="suffix" placeholder="Jr., III" value="<?= htmlspecialchars($old['suffix'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-grid-3">
                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth <span class="req-star">*</span></label>
                        <input type="date" id="date_of_birth" name="date_of_birth" required max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($old['date_of_birth'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="sex">Sex <span class="req-star">*</span></label>
                        <select id="sex" name="sex" required>
                            <option value="">Select...</option>
                            <?php foreach (['Male', 'Female', 'Prefer not to say'] as $sexOpt): ?>
                                <option value="<?= $sexOpt ?>" <?= $old['sex'] === $sexOpt ? 'selected' : '' ?>><?= $sexOpt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="civil_status">Civil Status <span class="req-star">*</span></label>
                        <select id="civil_status" name="civil_status" required>
                            <?php foreach (['Single', 'Married', 'Widowed', 'Separated'] as $csOpt): ?>
                                <option value="<?= $csOpt ?>" <?= $old['civil_status'] === $csOpt ? 'selected' : '' ?>><?= $csOpt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nationality">Nationality <span class="req-star">*</span></label>
                        <input type="text" id="nationality" name="nationality" required value="<?= htmlspecialchars($old['nationality'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group span-2">
                        <label for="place_of_birth">Place of Birth <span class="req-star">*</span></label>
                        <input type="text" id="place_of_birth" name="place_of_birth" required placeholder="Municipality / City, Province" value="<?= htmlspecialchars($old['place_of_birth'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
            </section>

            <!-- 3. Contact & Residential Address -->
            <section class="enroll-card" data-spotlight data-reveal="fade-up">
                <div class="enroll-card-header">
                    <div class="enroll-step-badge">3</div>
                    <div>
                        <h2>Contact Information &amp; Complete Address</h2>
                        <p>Your email address will be used to send approval receipts, payment instructions, or requirement notices.</p>
                    </div>
                </div>
                <div class="form-grid-3" style="margin-bottom: 1.2rem;">
                    <div class="form-group">
                        <label for="email">Active Email Address <span class="req-star">*</span></label>
                        <input type="email" id="email" name="email" required placeholder="student@example.com" value="<?= htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="contact_number">Mobile / Contact Number <span class="req-star">*</span></label>
                        <input type="tel" id="contact_number" name="contact_number" required placeholder="09XXXXXXXXX" value="<?= htmlspecialchars($old['contact_number'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="facebook_profile">Facebook / Messenger Name</label>
                        <input type="text" id="facebook_profile" name="facebook_profile" placeholder="Optional for quick contact" value="<?= htmlspecialchars($old['facebook_profile'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-grid-3" style="margin-bottom: 1.2rem;">
                    <div class="form-group">
                        <label for="province">Province <span class="req-star">*</span></label>
                        <select id="province" name="province" required>
                            <option value="">-- Select Province --</option>
                            <?php foreach ($phProvinces as $prov): ?>
                                <?php $pName = (string) ($prov['name'] ?? ''); $pCode = (string) ($prov['code'] ?? ''); ?>
                                <option value="<?= htmlspecialchars($pName, ENT_QUOTES, 'UTF-8') ?>" data-code="<?= htmlspecialchars($pCode, ENT_QUOTES, 'UTF-8') ?>" <?= $old['province'] === $pName ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pName, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="city_municipality">City / Municipality <span class="req-star">*</span></label>
                        <select id="city_municipality" name="city_municipality" required disabled>
                            <option value="">-- Select Province First --</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="barangay">Barangay <span class="req-star">*</span></label>
                        <select id="barangay" name="barangay" required disabled>
                            <option value="">-- Select City / Municipality First --</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="street_address">House No. / Street / Purok / Sitio <span class="req-star">*</span></label>
                        <input type="text" id="street_address" name="street_address" required placeholder="Zone 1, Sitio Caburas" value="<?= htmlspecialchars($old['street_address'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="zip_code">ZIP / Postal Code <span class="field-hint">(Automatic)</span></label>
                        <input type="text" id="zip_code" name="zip_code" class="zip-auto-input" readonly placeholder="Auto-filled from selected address" value="<?= htmlspecialchars($old['zip_code'], ENT_QUOTES, 'UTF-8') ?>">
                        <span class="field-hint zip-auto-hint" id="zipAutoHint">Automatically filled once City / Municipality &amp; Barangay are selected.</span>
                    </div>
                </div>
            </section>

            <!-- 4. Parent / Guardian / Emergency Contact -->
            <section class="enroll-card" data-spotlight data-reveal="fade-up">
                <div class="enroll-card-header">
                    <div class="enroll-step-badge">4</div>
                    <div>
                        <h2>Parent / Guardian / Emergency Contact</h2>
                        <p>Person to contact in case of emergency or official academic coordination.</p>
                    </div>
                </div>
                <div class="form-grid-3">
                    <div class="form-group">
                        <label for="guardian_name">Full Name <span class="req-star">*</span></label>
                        <input type="text" id="guardian_name" name="guardian_name" required placeholder="Maria S. Dela Cruz" value="<?= htmlspecialchars($old['guardian_name'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="guardian_relationship">Relationship <span class="req-star">*</span></label>
                        <select id="guardian_relationship" name="guardian_relationship" required>
                            <?php foreach (['Parent', 'Spouse', 'Sibling', 'Legal Guardian', 'Relative'] as $rel): ?>
                                <option value="<?= $rel ?>" <?= $old['guardian_relationship'] === $rel ? 'selected' : '' ?>><?= $rel ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="guardian_contact">Contact Number <span class="req-star">*</span></label>
                        <input type="tel" id="guardian_contact" name="guardian_contact" required placeholder="09XXXXXXXXX" value="<?= htmlspecialchars($old['guardian_contact'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
            </section>

            <!-- 5. Educational Background -->
            <section class="enroll-card" data-spotlight data-reveal="fade-up">
                <div class="enroll-card-header">
                    <div class="enroll-step-badge">5</div>
                    <div>
                        <h2>Educational Background</h2>
                        <p>Previous academic record used to evaluate admission eligibility.</p>
                    </div>
                </div>
                <div class="form-grid-2" style="margin-bottom: 1.2rem;">
                    <div class="form-group">
                        <label for="last_school_attended">Last School Attended <span class="req-star">*</span></label>
                        <input type="text" id="last_school_attended" name="last_school_attended" required placeholder="Name of Senior High / College / Training Center" value="<?= htmlspecialchars($old['last_school_attended'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="school_address">School Address</label>
                        <input type="text" id="school_address" name="school_address" placeholder="Municipality / City, Province" value="<?= htmlspecialchars($old['school_address'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
                <div class="form-grid-4">
                    <div class="form-group">
                        <label for="highest_attainment">Highest Attainment <span class="req-star">*</span></label>
                        <select id="highest_attainment" name="highest_attainment" required>
                            <option value="">Select...</option>
                            <?php foreach (['Senior High School Graduate', 'High School Graduate (Old Curriculum)', 'College Level / Undergraduate', 'College Graduate', 'TESDA / Vocational Graduate', 'ALS Passer'] as $att): ?>
                                <option value="<?= $att ?>" <?= $old['highest_attainment'] === $att ? 'selected' : '' ?>><?= $att ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="year_graduated">Year Graduated / Attended <span class="req-star">*</span></label>
                        <input type="text" id="year_graduated" name="year_graduated" required placeholder="e.g., 2025" value="<?= htmlspecialchars($old['year_graduated'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="general_average">General Average (%)</label>
                        <input type="text" id="general_average" name="general_average" placeholder="e.g., 87.5%" value="<?= htmlspecialchars($old['general_average'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="lrn">LRN (if applicable)</label>
                        <input type="text" id="lrn" name="lrn" placeholder="12-digit LRN" value="<?= htmlspecialchars($old['lrn'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
            </section>

            <!-- 6. Entry Requirements & Confirmation -->
            <section class="enroll-card" data-spotlight data-reveal="fade-up">
                <div class="enroll-card-header">
                    <div class="enroll-step-badge">6</div>
                    <div>
                        <h2>Admission Requirements &amp; Confirmation</h2>
                        <p>Check the requirements you currently have ready. Missing requirements may defer your application until provided.</p>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label>Entry Requirements Checklist (<span id="reqTypeLabel">Freshman</span>)</label>
                    <div class="req-checklist" id="reqChecklistContainer"></div>
                </div>

                <div class="form-grid-2" style="margin-bottom: 1.25rem;">
                    <div class="form-group">
                        <label for="supporting_document">Upload Supporting Document (Optional)</label>
                        <input type="file" id="supporting_document" name="supporting_document" accept=".jpg,.jpeg,.png,.webp,.pdf">
                        <span class="field-hint">Report Card (Form 138), TOR, PSA Birth Certificate, or combined PDF/Image (max 5 MB).</span>
                    </div>
                    <div class="form-group">
                        <label for="student_notes">Additional Notes / Questions for Registrar</label>
                        <textarea id="student_notes" name="student_notes" placeholder="Mention any scholarship, pending document date, or special request..."><?= htmlspecialchars($old['student_notes'], ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                </div>

                <div class="fee-notice-box">
                    <strong>Tuition &amp; Registrar Payment Policy Reminder</strong>
                    <p>Standard rate is <strong>&#8369;150 / unit</strong> plus <strong>&#8369;1,200 miscellaneous fee</strong> (Prelim 20%, Midterm 20%, Final 20%, Post Assessment 40%). Once your application is approved, an official assessment receipt will be issued for <strong>over-the-counter payment at the Office of the Registrar</strong> (<?= htmlspecialchars($registrarContact['org_address'], ENT_QUOTES, 'UTF-8') ?>).</p>
                </div>

                <label class="agree-row">
                    <input type="checkbox" name="agree_terms" value="1" required>
                    <span>I certify that all information provided in this enrollment application is true and accurate, and I agree to abide by the <a href="academic-rules.php" target="_blank" style="color:var(--accent-primary);font-weight:600;">Academic</a> and <a href="administrative-rules.php" target="_blank" style="color:var(--accent-primary);font-weight:600;">Administrative Rules</a> of EDTEC Academy Inc.</span>
                </label>

                <button type="submit" class="submit-enroll-btn">
                    <span class="material-symbols-outlined">how_to_reg</span>
                    Submit Enrollment Application
                </button>
            </section>
        </form>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        (function () {
            const tracksData = <?= json_encode($tracks, JSON_UNESCAPED_UNICODE) ?>;
            const reqCatalog = <?= json_encode($requirementCatalog, JSON_UNESCAPED_UNICODE) ?>;
            const savedCourse = <?= json_encode($old['course_name'], JSON_UNESCAPED_UNICODE) ?>;
            const savedReqs = <?= json_encode($old['submitted_reqs'], JSON_UNESCAPED_UNICODE) ?>;

            const programSelect = document.getElementById('program_key');
            const courseSelect = document.getElementById('course_name');
            const applicantSelect = document.getElementById('applicant_type');
            const reqContainer = document.getElementById('reqChecklistContainer');
            const reqTypeLabel = document.getElementById('reqTypeLabel');

            const typeNames = {
                freshman: 'Freshman',
                transferee: 'Transferee',
                re_admission: 'Re-Admission'
            };

            const renderCourses = (preselectCourse = '') => {
                if (!programSelect || !courseSelect) return;
                const key = programSelect.value;
                const track = tracksData[key];
                const list = track && Array.isArray(track.courses) ? track.courses : [];
                courseSelect.innerHTML = '';

                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = '-- Select a Course --';
                courseSelect.appendChild(placeholder);

                list.forEach((courseTitle) => {
                    const opt = document.createElement('option');
                    opt.value = courseTitle;
                    opt.textContent = courseTitle;
                    if (preselectCourse && preselectCourse === courseTitle) {
                        opt.selected = true;
                    }
                    courseSelect.appendChild(opt);
                });
            };

            const renderRequirements = () => {
                if (!applicantSelect || !reqContainer) return;
                const typeKey = applicantSelect.value || 'freshman';
                if (reqTypeLabel) reqTypeLabel.textContent = typeNames[typeKey] || 'Freshman';
                const reqs = reqCatalog[typeKey] || [];
                reqContainer.innerHTML = '';

                reqs.forEach((labelText) => {
                    const label = document.createElement('label');
                    label.className = 'req-item';

                    const cb = document.createElement('input');
                    cb.type = 'checkbox';
                    cb.name = 'submitted_reqs[]';
                    cb.value = labelText;
                    if (Array.isArray(savedReqs) && savedReqs.includes(labelText)) {
                        cb.checked = true;
                    }

                    const span = document.createElement('span');
                    span.textContent = labelText;

                    label.appendChild(cb);
                    label.appendChild(span);
                    reqContainer.appendChild(label);
                });
            };

            if (programSelect) {
                programSelect.addEventListener('change', () => renderCourses(''));
                renderCourses(savedCourse);
            }
            if (applicantSelect) {
                applicantSelect.addEventListener('change', renderRequirements);
                renderRequirements();
            }

            // Cascading Philippine Address Dropdowns & Automatic ZIP Code Resolution
            const phCitiesByProv = <?= json_encode($phCitiesByProv, JSON_UNESCAPED_UNICODE) ?>;
            const oldAddress = {
                province: <?= json_encode($old['province'], JSON_UNESCAPED_UNICODE) ?>,
                city: <?= json_encode($old['city_municipality'], JSON_UNESCAPED_UNICODE) ?>,
                barangay: <?= json_encode($old['barangay'], JSON_UNESCAPED_UNICODE) ?>,
                zip: <?= json_encode($old['zip_code'], JSON_UNESCAPED_UNICODE) ?>
            };

            const provSelect = document.getElementById('province');
            const citySelect = document.getElementById('city_municipality');
            const brgySelect = document.getElementById('barangay');
            const zipInput = document.getElementById('zip_code');
            const zipHint = document.getElementById('zipAutoHint');
            const barangayCache = new Map();

            const resetSelect = (sel, placeholderText, disabled = true) => {
                if (!sel) return;
                sel.innerHTML = '';
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = placeholderText;
                sel.appendChild(opt);
                sel.disabled = disabled;
            };

            const updateAutoZip = (cityObj, brgyName = '') => {
                if (!zipInput) return;
                if (!cityObj) {
                    zipInput.value = '';
                    if (zipHint) {
                        zipHint.textContent = 'Automatically filled once City / Municipality & Barangay are selected.';
                        zipHint.classList.remove('zip-matched');
                    }
                    return;
                }

                let resolved = cityObj.zip || '';
                if (brgyName && cityObj.brgyZips && typeof cityObj.brgyZips === 'object' && cityObj.brgyZips[brgyName]) {
                    resolved = cityObj.brgyZips[brgyName];
                }
                zipInput.value = resolved;

                if (zipHint) {
                    if (resolved) {
                        const scope = brgyName && cityObj.brgyZips && cityObj.brgyZips[brgyName]
                            ? `${brgyName}, ${cityObj.name}`
                            : cityObj.name;
                        zipHint.textContent = `Auto-filled PHLPost ZIP code for ${scope}.`;
                        zipHint.classList.add('zip-matched');
                    } else {
                        zipHint.textContent = 'ZIP code not available for selection.';
                        zipHint.classList.remove('zip-matched');
                    }
                }
            };

            const getSelectedCityObject = () => {
                if (!provSelect || !citySelect) return null;
                const provOpt = provSelect.options[provSelect.selectedIndex];
                const provCode = provOpt ? (provOpt.dataset.code || '') : '';
                const cities = phCitiesByProv[provCode] || [];
                const cityVal = citySelect.value;
                return cities.find((c) => c.name === cityVal) || null;
            };

            const fetchBarangaysForCity = async (cityCode) => {
                if (!cityCode) return [];
                if (barangayCache.has(cityCode)) {
                    return barangayCache.get(cityCode);
                }
                const resp = await fetch(`enroll.php?ph_addr=barangays&city_code=${encodeURIComponent(cityCode)}`);
                if (!resp.ok) {
                    throw new Error('Failed to load barangays');
                }
                const data = await resp.json();
                const list = Array.isArray(data.barangays) ? data.barangays : [];
                barangayCache.set(cityCode, list);
                return list;
            };

            const populateBarangays = async (cityObj, preselectBrgy = '') => {
                if (!brgySelect) return;
                if (!cityObj) {
                    resetSelect(brgySelect, '-- Select City / Municipality First --', true);
                    return;
                }

                resetSelect(brgySelect, 'Loading barangays...', true);
                try {
                    const expectedCityCode = cityObj.code;
                    const list = await fetchBarangaysForCity(expectedCityCode);
                    const currentCityObj = getSelectedCityObject();
                    if (!currentCityObj || currentCityObj.code !== expectedCityCode) {
                        return;
                    }

                    resetSelect(brgySelect, '-- Select Barangay --', false);
                    list.forEach((bName) => {
                        const opt = document.createElement('option');
                        opt.value = bName;
                        opt.textContent = bName;
                        if (preselectBrgy && preselectBrgy === bName) {
                            opt.selected = true;
                        }
                        brgySelect.appendChild(opt);
                    });

                    updateAutoZip(currentCityObj, brgySelect.value);
                } catch (err) {
                    console.error(err);
                    resetSelect(brgySelect, '-- Unable to load barangays --', false);
                }
            };

            const populateCities = (preselectCity = '', preselectBrgy = '') => {
                if (!provSelect || !citySelect) return;
                const provOpt = provSelect.options[provSelect.selectedIndex];
                const provCode = provOpt ? (provOpt.dataset.code || '') : '';
                const cities = phCitiesByProv[provCode] || [];

                if (!provCode || cities.length === 0) {
                    resetSelect(citySelect, '-- Select Province First --', true);
                    resetSelect(brgySelect, '-- Select City / Municipality First --', true);
                    updateAutoZip(null);
                    return;
                }

                resetSelect(citySelect, '-- Select City / Municipality --', false);
                let matchedCityObj = null;
                cities.forEach((cObj) => {
                    const opt = document.createElement('option');
                    opt.value = cObj.name;
                    opt.textContent = cObj.name;
                    opt.dataset.code = cObj.code;
                    if (preselectCity && preselectCity === cObj.name) {
                        opt.selected = true;
                        matchedCityObj = cObj;
                    }
                    citySelect.appendChild(opt);
                });

                if (matchedCityObj) {
                    updateAutoZip(matchedCityObj, preselectBrgy);
                    populateBarangays(matchedCityObj, preselectBrgy);
                } else {
                    resetSelect(brgySelect, '-- Select City / Municipality First --', true);
                    updateAutoZip(null);
                }
            };

            if (provSelect) {
                provSelect.addEventListener('change', () => {
                    populateCities('', '');
                });
            }

            if (citySelect) {
                citySelect.addEventListener('change', () => {
                    const cityObj = getSelectedCityObject();
                    updateAutoZip(cityObj, '');
                    populateBarangays(cityObj, '');
                });
            }

            if (brgySelect) {
                brgySelect.addEventListener('change', () => {
                    const cityObj = getSelectedCityObject();
                    updateAutoZip(cityObj, brgySelect.value);
                });
            }

            if (provSelect && oldAddress.province) {
                populateCities(oldAddress.city, oldAddress.barangay);
                if (oldAddress.zip && zipInput && !zipInput.value) {
                    zipInput.value = oldAddress.zip;
                }
            }
        })();
    </script>
</body>
</html>
