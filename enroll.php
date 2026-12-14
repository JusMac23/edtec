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
    <link rel="stylesheet" href="./public/assets/css/tailwind-site.css">
    <script src="./js/effects.js" defer></script>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 font-sans m-0 min-h-screen flex flex-col">

    <?php include 'header.php'; ?>

    <section class="hero-banner w-full pt-14 px-6 pb-10 bg-linear-to-b from-white to-slate-50 dark:from-slate-900 dark:to-slate-950 border-b border-slate-200/90 dark:border-white/9 text-center">
        <div class="hero-banner-content max-w-[920px] mx-auto">
            <span class="section-tag text-amber-500 dark:text-amber-400 text-[0.85rem] font-extrabold tracking-[0.12em] uppercase block mb-2">// STUDENT ADMISSIONS</span>
            <h1 class="text-[clamp(2rem,4vw,3rem)] font-extrabold tracking-[-0.025em] mt-0 mb-[0.85rem] leading-[1.2]">Enroll Now at EDTEC Academy</h1>
            <p class="text-[1.05rem] text-slate-500 dark:text-slate-400 m-0 mx-auto max-w-[720px] leading-[1.6]">Complete your student enrollment application below. Once reviewed and approved by the Registrar, you will receive your official payment assessment receipt for over-the-counter settlement.</p>
            <a href="enroll-status.php" class="inline-flex items-center gap-[0.45rem] mt-6 py-[0.55rem] px-[1.15rem] rounded-full bg-indigo-600/8 dark:bg-indigo-500/16 border border-indigo-600/20 dark:border-indigo-500/32 text-indigo-600 dark:text-indigo-300 no-underline text-sm font-semibold transition-all duration-250 ease-in-out hover:-translate-y-0.5 hover:shadow-[0_8px_20px_-6px_rgba(79,70,229,0.3)]">
                <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                Already Applied? Check Status &amp; Official Receipt
            </a>
        </div>
    </section>

    <?php
        $enrollCardClasses = "bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-white/9 rounded-[20px] py-8 px-9 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.05)] dark:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.35)] relative overflow-hidden before:content-[''] before:absolute before:top-0 before:left-0 before:w-1 before:h-full before:bg-linear-to-b before:from-indigo-600 before:to-amber-500 dark:before:from-indigo-500 dark:before:to-amber-400 max-[820px]:py-6 max-[820px]:px-5";
        $enrollCardHeaderClasses = "flex items-center gap-[0.85rem] mb-6 pb-4 border-b border-slate-200/90 dark:border-white/9";
        $enrollStepBadgeClasses = "w-[38px] h-[38px] rounded-[11px] bg-indigo-600/8 dark:bg-indigo-500/16 border border-indigo-600/20 dark:border-indigo-500/32 text-indigo-600 dark:text-indigo-300 flex items-center justify-center font-extrabold text-[0.95rem] shrink-0";
        $enrollCardTitleClasses = "m-0 text-[1.25rem] font-extrabold text-slate-900 dark:text-slate-50 tracking-[-0.015em]";
        $enrollCardDescClasses = "mt-[0.2rem] mb-0 text-[0.85rem] text-slate-500 dark:text-slate-400";
        $enrollFormGroupClasses = "flex flex-col gap-[0.45rem]";
        $enrollLabelClasses = "text-[0.85rem] font-semibold text-slate-900 dark:text-slate-50";
        $enrollReqStar = '<span class="text-red-500 ml-0.5">*</span>';
        $enrollControlClasses = "w-full py-[0.7rem] px-[0.95rem] border border-slate-300 dark:border-white/15 rounded-[11px] bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-50 font-inherit text-[0.925rem] box-border transition-[border-color,box-shadow] duration-200 ease-in-out placeholder:text-slate-500 dark:placeholder:text-slate-400 placeholder:opacity-75 focus:outline-none focus:border-indigo-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_4px_rgba(79,70,229,0.22)] dark:focus:shadow-[0_0_0_4px_rgba(129,140,248,0.28)] disabled:opacity-62 disabled:cursor-not-allowed disabled:bg-slate-100 dark:disabled:bg-slate-800";
        $enrollHintClasses = "text-[0.78rem] text-slate-500 dark:text-slate-400";
    ?>

    <main class="flex-1 max-w-[1080px] w-full mx-auto pt-11 px-6 pb-[4.5rem] box-border">
        <?php if (!empty($errors)): ?>
            <div class="py-4 px-5 rounded-[14px] mb-7 border border-red-500/35 bg-red-500/10 dark:bg-red-900/28 text-red-600 dark:text-red-300 text-[0.92rem]" role="alert">
                <strong>Please review the following before submitting:</strong>
                <ul class="mt-2 ml-[1.2rem] mb-0 p-0 list-disc">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="enroll.php" method="POST" enctype="multipart/form-data" class="flex flex-col gap-8" id="studentEnrollForm">
            <input type="hidden" name="action" value="submit_enrollment">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="absolute -left-[9999px] opacity-0 pointer-events-none" aria-hidden="true">
                <label for="website_url">Website</label>
                <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
            </div>

            <!-- 1. Program & Applicant Classification -->
            <section class="<?= $enrollCardClasses ?>" data-spotlight data-reveal="fade-up">
                <div class="<?= $enrollCardHeaderClasses ?>">
                    <div class="<?= $enrollStepBadgeClasses ?>">1</div>
                    <div>
                        <h2 class="<?= $enrollCardTitleClasses ?>">Program &amp; Applicant Classification</h2>
                        <p class="<?= $enrollCardDescClasses ?>">Select your desired course track, specific course, and admission category.</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-[1.2rem] max-[820px]:grid-cols-1">
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="program_key" class="<?= $enrollLabelClasses ?>">Program Track <?= $enrollReqStar ?></label>
                        <select id="program_key" name="program_key" class="<?= $enrollControlClasses ?>" required>
                            <?php foreach ($tracks as $tKey => $track): ?>
                                <option value="<?= htmlspecialchars($tKey, ENT_QUOTES, 'UTF-8') ?>" <?= $old['program_key'] === $tKey ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($track['label'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="course_name" class="<?= $enrollLabelClasses ?>">Course Applying For <?= $enrollReqStar ?></label>
                        <select id="course_name" name="course_name" class="<?= $enrollControlClasses ?>" required></select>
                    </div>

                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="applicant_type" class="<?= $enrollLabelClasses ?>">Applicant Type <?= $enrollReqStar ?></label>
                        <select id="applicant_type" name="applicant_type" class="<?= $enrollControlClasses ?>" required>
                            <option value="freshman" <?= $old['applicant_type'] === 'freshman' ? 'selected' : '' ?>>Freshman (New Student)</option>
                            <option value="transferee" <?= $old['applicant_type'] === 'transferee' ? 'selected' : '' ?>>Transferee</option>
                            <option value="re_admission" <?= $old['applicant_type'] === 're_admission' ? 'selected' : '' ?>>Re-Admission (Returning Student)</option>
                        </select>
                    </div>

                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="preferred_schedule" class="<?= $enrollLabelClasses ?>">Preferred Schedule <?= $enrollReqStar ?></label>
                        <select id="preferred_schedule" name="preferred_schedule" class="<?= $enrollControlClasses ?>" required>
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
            <section class="<?= $enrollCardClasses ?>" data-spotlight data-reveal="fade-up">
                <div class="<?= $enrollCardHeaderClasses ?>">
                    <div class="<?= $enrollStepBadgeClasses ?>">2</div>
                    <div>
                        <h2 class="<?= $enrollCardTitleClasses ?>">Personal Information</h2>
                        <p class="<?= $enrollCardDescClasses ?>">Provide your complete legal name and personal background as shown on your PSA Birth Certificate.</p>
                    </div>
                </div>
                <div class="grid grid-cols-[1.3fr_1.1fr_1.3fr_0.7fr] gap-[1.1rem] mb-[1.2rem] max-[820px]:grid-cols-1">
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="first_name" class="<?= $enrollLabelClasses ?>">First Name <?= $enrollReqStar ?></label>
                        <input type="text" id="first_name" name="first_name" class="<?= $enrollControlClasses ?>" required placeholder="Juan" value="<?= htmlspecialchars($old['first_name'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="middle_name" class="<?= $enrollLabelClasses ?>">Middle Name</label>
                        <input type="text" id="middle_name" name="middle_name" class="<?= $enrollControlClasses ?>" placeholder="Santos" value="<?= htmlspecialchars($old['middle_name'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="last_name" class="<?= $enrollLabelClasses ?>">Last Name <?= $enrollReqStar ?></label>
                        <input type="text" id="last_name" name="last_name" class="<?= $enrollControlClasses ?>" required placeholder="Dela Cruz" value="<?= htmlspecialchars($old['last_name'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="suffix" class="<?= $enrollLabelClasses ?>">Suffix</label>
                        <input type="text" id="suffix" name="suffix" class="<?= $enrollControlClasses ?>" placeholder="Jr., III" value="<?= htmlspecialchars($old['suffix'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-[1.2rem] max-[820px]:grid-cols-1">
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="date_of_birth" class="<?= $enrollLabelClasses ?>">Date of Birth <?= $enrollReqStar ?></label>
                        <input type="date" id="date_of_birth" name="date_of_birth" class="<?= $enrollControlClasses ?>" required max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($old['date_of_birth'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="sex" class="<?= $enrollLabelClasses ?>">Sex <?= $enrollReqStar ?></label>
                        <select id="sex" name="sex" class="<?= $enrollControlClasses ?>" required>
                            <option value="">Select...</option>
                            <?php foreach (['Male', 'Female', 'Prefer not to say'] as $sexOpt): ?>
                                <option value="<?= $sexOpt ?>" <?= $old['sex'] === $sexOpt ? 'selected' : '' ?>><?= $sexOpt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="civil_status" class="<?= $enrollLabelClasses ?>">Civil Status <?= $enrollReqStar ?></label>
                        <select id="civil_status" name="civil_status" class="<?= $enrollControlClasses ?>" required>
                            <?php foreach (['Single', 'Married', 'Widowed', 'Separated'] as $csOpt): ?>
                                <option value="<?= $csOpt ?>" <?= $old['civil_status'] === $csOpt ? 'selected' : '' ?>><?= $csOpt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="nationality" class="<?= $enrollLabelClasses ?>">Nationality <?= $enrollReqStar ?></label>
                        <input type="text" id="nationality" name="nationality" class="<?= $enrollControlClasses ?>" required value="<?= htmlspecialchars($old['nationality'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?> col-span-2 max-[820px]:col-span-auto">
                        <label for="place_of_birth" class="<?= $enrollLabelClasses ?>">Place of Birth <?= $enrollReqStar ?></label>
                        <input type="text" id="place_of_birth" name="place_of_birth" class="<?= $enrollControlClasses ?>" required placeholder="Municipality / City, Province" value="<?= htmlspecialchars($old['place_of_birth'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
            </section>

            <!-- 3. Contact & Residential Address -->
            <section class="<?= $enrollCardClasses ?>" data-spotlight data-reveal="fade-up">
                <div class="<?= $enrollCardHeaderClasses ?>">
                    <div class="<?= $enrollStepBadgeClasses ?>">3</div>
                    <div>
                        <h2 class="<?= $enrollCardTitleClasses ?>">Contact Information &amp; Complete Address</h2>
                        <p class="<?= $enrollCardDescClasses ?>">Your email address will be used to send approval receipts, payment instructions, or requirement notices.</p>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-[1.2rem] mb-[1.2rem] max-[820px]:grid-cols-1">
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="email" class="<?= $enrollLabelClasses ?>">Active Email Address <?= $enrollReqStar ?></label>
                        <input type="email" id="email" name="email" class="<?= $enrollControlClasses ?>" required placeholder="student@example.com" value="<?= htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="contact_number" class="<?= $enrollLabelClasses ?>">Mobile / Contact Number <?= $enrollReqStar ?></label>
                        <input type="tel" id="contact_number" name="contact_number" class="<?= $enrollControlClasses ?>" required placeholder="09XXXXXXXXX" value="<?= htmlspecialchars($old['contact_number'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="facebook_profile" class="<?= $enrollLabelClasses ?>">Facebook / Messenger Name</label>
                        <input type="text" id="facebook_profile" name="facebook_profile" class="<?= $enrollControlClasses ?>" placeholder="Optional for quick contact" value="<?= htmlspecialchars($old['facebook_profile'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-[1.2rem] mb-[1.2rem] max-[820px]:grid-cols-1">
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="province" class="<?= $enrollLabelClasses ?>">Province <?= $enrollReqStar ?></label>
                        <select id="province" name="province" class="<?= $enrollControlClasses ?>" required>
                            <option value="">-- Select Province --</option>
                            <?php foreach ($phProvinces as $prov): ?>
                                <?php $pName = (string) ($prov['name'] ?? ''); $pCode = (string) ($prov['code'] ?? ''); ?>
                                <option value="<?= htmlspecialchars($pName, ENT_QUOTES, 'UTF-8') ?>" data-code="<?= htmlspecialchars($pCode, ENT_QUOTES, 'UTF-8') ?>" <?= $old['province'] === $pName ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pName, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="city_municipality" class="<?= $enrollLabelClasses ?>">City / Municipality <?= $enrollReqStar ?></label>
                        <select id="city_municipality" name="city_municipality" class="<?= $enrollControlClasses ?>" required disabled>
                            <option value="">-- Select Province First --</option>
                        </select>
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="barangay" class="<?= $enrollLabelClasses ?>">Barangay <?= $enrollReqStar ?></label>
                        <select id="barangay" name="barangay" class="<?= $enrollControlClasses ?>" required disabled>
                            <option value="">-- Select City / Municipality First --</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-[1.2rem] max-[820px]:grid-cols-1">
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="street_address" class="<?= $enrollLabelClasses ?>">House No. / Street / Purok / Sitio <?= $enrollReqStar ?></label>
                        <input type="text" id="street_address" name="street_address" class="<?= $enrollControlClasses ?>" required placeholder="Zone 1, Sitio Caburas" value="<?= htmlspecialchars($old['street_address'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="zip_code" class="<?= $enrollLabelClasses ?>">ZIP / Postal Code <span class="<?= $enrollHintClasses ?>">(Automatic)</span></label>
                        <input type="text" id="zip_code" name="zip_code" class="<?= $enrollControlClasses ?> read-only:!bg-slate-100 dark:read-only:!bg-slate-800 read-only:font-bold read-only:!text-indigo-600 dark:read-only:!text-indigo-300 read-only:cursor-default" readonly placeholder="Auto-filled from selected address" value="<?= htmlspecialchars($old['zip_code'], ENT_QUOTES, 'UTF-8') ?>">
                        <span class="<?= $enrollHintClasses ?> [&.zip-matched]:text-indigo-600 dark:[&.zip-matched]:text-indigo-300 [&.zip-matched]:font-semibold" id="zipAutoHint">Automatically filled once City / Municipality &amp; Barangay are selected.</span>
                    </div>
                </div>
            </section>

            <!-- 4. Parent / Guardian / Emergency Contact -->
            <section class="<?= $enrollCardClasses ?>" data-spotlight data-reveal="fade-up">
                <div class="<?= $enrollCardHeaderClasses ?>">
                    <div class="<?= $enrollStepBadgeClasses ?>">4</div>
                    <div>
                        <h2 class="<?= $enrollCardTitleClasses ?>">Parent / Guardian / Emergency Contact</h2>
                        <p class="<?= $enrollCardDescClasses ?>">Person to contact in case of emergency or official academic coordination.</p>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-[1.2rem] max-[820px]:grid-cols-1">
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="guardian_name" class="<?= $enrollLabelClasses ?>">Full Name <?= $enrollReqStar ?></label>
                        <input type="text" id="guardian_name" name="guardian_name" class="<?= $enrollControlClasses ?>" required placeholder="Maria S. Dela Cruz" value="<?= htmlspecialchars($old['guardian_name'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="guardian_relationship" class="<?= $enrollLabelClasses ?>">Relationship <?= $enrollReqStar ?></label>
                        <select id="guardian_relationship" name="guardian_relationship" class="<?= $enrollControlClasses ?>" required>
                            <?php foreach (['Parent', 'Spouse', 'Sibling', 'Legal Guardian', 'Relative'] as $rel): ?>
                                <option value="<?= $rel ?>" <?= $old['guardian_relationship'] === $rel ? 'selected' : '' ?>><?= $rel ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="guardian_contact" class="<?= $enrollLabelClasses ?>">Contact Number <?= $enrollReqStar ?></label>
                        <input type="tel" id="guardian_contact" name="guardian_contact" class="<?= $enrollControlClasses ?>" required placeholder="09XXXXXXXXX" value="<?= htmlspecialchars($old['guardian_contact'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
            </section>

            <!-- 5. Educational Background -->
            <section class="<?= $enrollCardClasses ?>" data-spotlight data-reveal="fade-up">
                <div class="<?= $enrollCardHeaderClasses ?>">
                    <div class="<?= $enrollStepBadgeClasses ?>">5</div>
                    <div>
                        <h2 class="<?= $enrollCardTitleClasses ?>">Educational Background</h2>
                        <p class="<?= $enrollCardDescClasses ?>">Previous academic record used to evaluate admission eligibility.</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-[1.2rem] mb-[1.2rem] max-[820px]:grid-cols-1">
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="last_school_attended" class="<?= $enrollLabelClasses ?>">Last School Attended <?= $enrollReqStar ?></label>
                        <input type="text" id="last_school_attended" name="last_school_attended" class="<?= $enrollControlClasses ?>" required placeholder="Name of Senior High / College / Training Center" value="<?= htmlspecialchars($old['last_school_attended'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="school_address" class="<?= $enrollLabelClasses ?>">School Address</label>
                        <input type="text" id="school_address" name="school_address" class="<?= $enrollControlClasses ?>" placeholder="Municipality / City, Province" value="<?= htmlspecialchars($old['school_address'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
                <div class="grid grid-cols-[1.3fr_1.1fr_1.3fr_0.7fr] gap-[1.1rem] max-[820px]:grid-cols-1">
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="highest_attainment" class="<?= $enrollLabelClasses ?>">Highest Attainment <?= $enrollReqStar ?></label>
                        <select id="highest_attainment" name="highest_attainment" class="<?= $enrollControlClasses ?>" required>
                            <option value="">Select...</option>
                            <?php foreach (['Senior High School Graduate', 'High School Graduate (Old Curriculum)', 'College Level / Undergraduate', 'College Graduate', 'TESDA / Vocational Graduate', 'ALS Passer'] as $att): ?>
                                <option value="<?= $att ?>" <?= $old['highest_attainment'] === $att ? 'selected' : '' ?>><?= $att ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="year_graduated" class="<?= $enrollLabelClasses ?>">Year Graduated / Attended <?= $enrollReqStar ?></label>
                        <input type="text" id="year_graduated" name="year_graduated" class="<?= $enrollControlClasses ?>" required placeholder="e.g., 2025" value="<?= htmlspecialchars($old['year_graduated'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="general_average" class="<?= $enrollLabelClasses ?>">General Average (%)</label>
                        <input type="text" id="general_average" name="general_average" class="<?= $enrollControlClasses ?>" placeholder="e.g., 87.5%" value="<?= htmlspecialchars($old['general_average'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="lrn" class="<?= $enrollLabelClasses ?>">LRN (if applicable)</label>
                        <input type="text" id="lrn" name="lrn" class="<?= $enrollControlClasses ?>" placeholder="12-digit LRN" value="<?= htmlspecialchars($old['lrn'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
            </section>

            <!-- 6. Entry Requirements & Confirmation -->
            <section class="<?= $enrollCardClasses ?>" data-spotlight data-reveal="fade-up">
                <div class="<?= $enrollCardHeaderClasses ?>">
                    <div class="<?= $enrollStepBadgeClasses ?>">6</div>
                    <div>
                        <h2 class="<?= $enrollCardTitleClasses ?>">Admission Requirements &amp; Confirmation</h2>
                        <p class="<?= $enrollCardDescClasses ?>">Check the requirements you currently have ready. Missing requirements may defer your application until provided.</p>
                    </div>
                </div>

                <div class="<?= $enrollFormGroupClasses ?> mb-5">
                    <label class="<?= $enrollLabelClasses ?>">Entry Requirements Checklist (<span id="reqTypeLabel">Freshman</span>)</label>
                    <div class="grid grid-cols-[repeat(auto-fit,minmax(280px,1fr))] gap-3 mt-2 [&>.req-item]:flex [&>.req-item]:items-start [&>.req-item]:gap-[0.65rem] [&>.req-item]:py-3 [&>.req-item]:px-[0.9rem] [&>.req-item]:rounded-xl [&>.req-item]:bg-slate-100 dark:[&>.req-item]:bg-slate-800 [&>.req-item]:border [&>.req-item]:border-slate-200/90 dark:[&>.req-item]:border-white/9 [&>.req-item]:cursor-pointer [&>.req-item]:text-[0.86rem] [&>.req-item]:leading-[1.45] [&>.req-item]:text-slate-900 dark:[&>.req-item]:text-slate-50 [&>.req-item]:transition-[border-color,background-color] [&>.req-item]:duration-200 [&>.req-item]:ease-in-out [&>.req-item:hover]:border-indigo-600 dark:[&>.req-item:hover]:border-indigo-500 [&>.req-item_input[type='checkbox']]:w-[17px] [&>.req-item_input[type='checkbox']]:h-[17px] [&>.req-item_input[type='checkbox']]:mt-0.5 [&>.req-item_input[type='checkbox']]:accent-indigo-600 dark:[&>.req-item_input[type='checkbox']]:accent-indigo-500 [&>.req-item_input[type='checkbox']]:shrink-0" id="reqChecklistContainer"></div>
                </div>

                <div class="grid grid-cols-2 gap-[1.2rem] mb-5 max-[820px]:grid-cols-1">
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="supporting_document" class="<?= $enrollLabelClasses ?>">Upload Supporting Document (Optional)</label>
                        <input type="file" id="supporting_document" name="supporting_document" class="<?= $enrollControlClasses ?>" accept=".jpg,.jpeg,.png,.webp,.pdf">
                        <span class="<?= $enrollHintClasses ?>">Report Card (Form 138), TOR, PSA Birth Certificate, or combined PDF/Image (max 5 MB).</span>
                    </div>
                    <div class="<?= $enrollFormGroupClasses ?>">
                        <label for="student_notes" class="<?= $enrollLabelClasses ?>">Additional Notes / Questions for Registrar</label>
                        <textarea id="student_notes" name="student_notes" class="<?= $enrollControlClasses ?> min-h-24 resize-y" placeholder="Mention any scholarship, pending document date, or special request..."><?= htmlspecialchars($old['student_notes'], ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                </div>

                <div class="bg-indigo-600/8 dark:bg-indigo-500/16 border border-indigo-600/20 dark:border-indigo-500/32 rounded-[14px] py-[1.15rem] px-[1.35rem] mb-5 flex flex-col gap-[0.45rem]">
                    <strong class="text-indigo-600 dark:text-indigo-300 text-[0.95rem]">Tuition &amp; Registrar Payment Policy Reminder</strong>
                    <p class="m-0 text-[0.875rem] text-slate-500 dark:text-slate-400 leading-[1.55]">Standard rate is <strong>&#8369;150 / unit</strong> plus <strong>&#8369;1,200 miscellaneous fee</strong> (Prelim 20%, Midterm 20%, Final 20%, Post Assessment 40%). Once your application is approved, an official assessment receipt will be issued for <strong>over-the-counter payment at the Office of the Registrar</strong> (<?= htmlspecialchars($registrarContact['org_address'], ENT_QUOTES, 'UTF-8') ?>).</p>
                </div>

                <label class="flex items-start gap-[0.7rem] text-[0.9rem] leading-normal text-slate-900 dark:text-slate-50 cursor-pointer mb-6">
                    <input type="checkbox" class="w-[18px] h-[18px] mt-[3px] accent-indigo-600 dark:accent-indigo-500 shrink-0" name="agree_terms" value="1" required>
                    <span>I certify that all information provided in this enrollment application is true and accurate, and I agree to abide by the <a href="academic-rules.php" target="_blank" class="text-indigo-600 dark:text-indigo-500 font-semibold">Academic</a> and <a href="administrative-rules.php" target="_blank" class="text-indigo-600 dark:text-indigo-500 font-semibold">Administrative Rules</a> of EDTEC Academy Inc.</span>
                </label>

                <button type="submit" class="w-full h-[52px] border-0 rounded-[14px] cursor-pointer bg-linear-135 from-indigo-600 dark:from-indigo-500 to-indigo-500 text-white font-inherit text-base font-bold inline-flex items-center justify-center gap-[0.55rem] shadow-[0_10px_24px_-6px_rgba(79,70,229,0.45)] transition-[transform,box-shadow] duration-250 ease-in-out hover:-translate-y-0.5 hover:shadow-[0_14px_28px_-6px_rgba(79,70,229,0.55)]">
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
