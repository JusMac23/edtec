<?php

require_once __DIR__ . '/auth/auth.php';
require_once __DIR__ . '/includes/enrollment_helper.php';

$registrarContact = edtec_get_registrar_contact($pdo ?? null);
$requirementCatalog = edtec_get_requirement_catalog();

if (empty($_SESSION['csrf_enroll_status'])) {
    try {
        $_SESSION['csrf_enroll_status'] = bin2hex(random_bytes(32));
    } catch (\Throwable $e) {
        $_SESSION['csrf_enroll_status'] = hash('sha256', uniqid('status_', true));
    }
}
$csrfToken = $_SESSION['csrf_enroll_status'];

$refParam = strtoupper(trim((string) ($_GET['ref'] ?? $_POST['ref'] ?? '')));
$emailParam = trim((string) ($_GET['email'] ?? $_POST['email'] ?? ''));
$justSubmitted = isset($_GET['submitted']) && $_GET['submitted'] === '1';
$justResubmitted = isset($_GET['resubmitted']) && $_GET['resubmitted'] === '1';

$isAdminLoggedIn = isset($userId) && $userId && isset($currentUser) && (($currentUser['role'] ?? '') === 'administrator');
$lookupError = '';
$resubmitError = '';
$enrollment = null;

try {
    edtec_ensure_enrollments_table($pdo);

    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'resubmit_requirements') {
        $postedCsrf = (string) ($_POST['csrf_token'] ?? '');
        if ($postedCsrf === '' || !hash_equals($csrfToken, $postedCsrf)) {
            $resubmitError = 'Session expired. Please refresh the page and try again.';
        } elseif ($refParam === '') {
            $resubmitError = 'Invalid enrollment reference number.';
        } else {
            $stmt = $pdo->prepare('SELECT * FROM student_enrollments WHERE reference_no = :ref LIMIT 1');
            $stmt->execute(['ref' => $refParam]);
            $candidate = $stmt->fetch(PDO::FETCH_ASSOC);

            $sessionAuthorized = isset($_SESSION['enrollment_access_refs'][$refParam])
                && strtolower((string) $_SESSION['enrollment_access_refs'][$refParam]) === strtolower((string) ($candidate['email'] ?? ''));

            if (!$candidate || (!$sessionAuthorized && !$isAdminLoggedIn && strtolower($emailParam) !== strtolower((string) ($candidate['email'] ?? '')))) {
                $resubmitError = 'Authorization check failed for this reference number.';
            } elseif (($candidate['status'] ?? '') !== 'deferred') {
                $resubmitError = 'Only deferred applications can submit updated requirements.';
            } else {
                $newDocPath = (string) ($candidate['supporting_document'] ?? '');
                if (isset($_FILES['supporting_document']) && ($_FILES['supporting_document']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    $uploadRes = edtec_store_enrollment_document($_FILES['supporting_document'], __DIR__);
                    if (!$uploadRes['ok']) {
                        $resubmitError = (string) ($uploadRes['error'] ?? 'Could not upload document.');
                    } else {
                        $newDocPath = (string) ($uploadRes['path'] ?? '');
                    }
                }

                $postedReqs = isset($_POST['submitted_reqs']) && is_array($_POST['submitted_reqs']) ? array_values($_POST['submitted_reqs']) : [];
                $noteAddition = trim((string) ($_POST['student_resubmit_notes'] ?? ''));

                if ($resubmitError === '' && $newDocPath === (string) ($candidate['supporting_document'] ?? '') && empty($postedReqs) && $noteAddition === '') {
                    $resubmitError = 'Please attach a document, check provided items, or enter your updated requirement details.';
                }

                if ($resubmitError === '') {
                    $existingReqs = json_decode((string) ($candidate['submitted_requirements'] ?? '[]'), true);
                    if (!is_array($existingReqs)) {
                        $existingReqs = [];
                    }
                    $mergedReqs = array_values(array_unique(array_merge($existingReqs, array_map('strval', $postedReqs))));
                    $combinedNotes = trim((string) ($candidate['student_notes'] ?? ''));
                    if ($noteAddition !== '') {
                        $stamp = date('M d, Y h:i A');
                        $combinedNotes = ($combinedNotes !== '' ? $combinedNotes . "\n\n" : '') . "[Student Update - {$stamp}]: {$noteAddition}";
                    }

                    $upd = $pdo->prepare("
                        UPDATE student_enrollments
                        SET submitted_requirements = :reqs,
                            student_notes = :notes,
                            supporting_document = :doc,
                            status = 'pending',
                            updated_at = NOW()
                        WHERE id = :id
                    ");
                    $upd->execute([
                        'reqs'  => json_encode($mergedReqs, JSON_UNESCAPED_UNICODE),
                        'notes' => $combinedNotes !== '' ? $combinedNotes : null,
                        'doc'   => $newDocPath !== '' ? $newDocPath : null,
                        'id'    => (int) $candidate['id'],
                    ]);

                    header('Location: enroll-status.php?ref=' . urlencode($refParam) . '&resubmitted=1');
                    exit;
                }
            }
        }
    }

    if ($refParam !== '') {
        $stmt = $pdo->prepare('SELECT * FROM student_enrollments WHERE reference_no = :ref LIMIT 1');
        $stmt->execute(['ref' => $refParam]);
        $found = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($found) {
            $sessionAuthorized = isset($_SESSION['enrollment_access_refs'][$refParam])
                && strtolower((string) $_SESSION['enrollment_access_refs'][$refParam]) === strtolower((string) $found['email']);
            $emailAuthorized = $emailParam !== '' && strtolower($emailParam) === strtolower((string) $found['email']);

            if ($sessionAuthorized || $emailAuthorized || $isAdminLoggedIn) {
                $enrollment = $found;
                if (!isset($_SESSION['enrollment_access_refs']) || !is_array($_SESSION['enrollment_access_refs'])) {
                    $_SESSION['enrollment_access_refs'] = [];
                }
                $_SESSION['enrollment_access_refs'][$refParam] = strtolower((string) $found['email']);
            } elseif ($emailParam !== '') {
                $lookupError = 'The email address does not match that enrollment reference number.';
            }
        } elseif (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' || $emailParam !== '') {
            $lookupError = 'No enrollment application was found with that reference number.';
        }
    }
} catch (\Throwable $e) {
    error_log('Enrollment Status Error: ' . $e->getMessage());
    $lookupError = 'Unable to retrieve enrollment records right now.';
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Status &amp; Official Receipt - EDTEC Academy</title>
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
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 font-sans m-0 min-h-screen flex flex-col print:!w-full print:!h-auto print:!bg-white print:!text-slate-900">

    <?php include 'header.php'; ?>

    <section class="hero-banner w-full pt-[3.25rem] px-6 pb-9 bg-linear-to-b from-white to-slate-50 dark:from-slate-900 dark:to-slate-950 border-b border-slate-200/90 dark:border-white/9 text-center print:hidden">
        <div class="hero-banner-content max-w-[900px] mx-auto">
            <span class="section-tag text-amber-500 dark:text-amber-400 text-[0.85rem] font-extrabold tracking-[0.12em] uppercase block mb-2">// APPLICATION TRACKER &amp; RECEIPT</span>
            <h1 class="text-[clamp(1.85rem,4vw,2.85rem)] font-extrabold tracking-[-0.025em] mt-0 mb-3">Enrollment Status &amp; Payment Receipt</h1>
            <p class="text-[1.02rem] text-slate-500 dark:text-slate-400 m-0 mx-auto max-w-[680px] leading-[1.6]">Check your application review status, view missing requirement notices, or print your official Registrar payment receipt.</p>
        </div>
    </section>

    <?php
        $statusCardClasses = "bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-white/9 rounded-[20px] p-8 shadow-[0_12px_30px_-6px_rgba(15,23,42,0.09)] dark:shadow-[0_12px_30px_-6px_rgba(0,0,0,0.55)] relative overflow-hidden max-[768px]:p-[1.35rem]";
        $statusFieldLabel = "text-[0.84rem] font-semibold text-slate-900 dark:text-slate-50";
        $statusFieldControl = "w-full py-[0.72rem] px-[0.95rem] border border-slate-300 dark:border-white/14 rounded-[11px] bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-50 font-inherit text-[0.92rem] box-border focus:outline-none focus:border-indigo-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_3px_rgba(99,102,241,0.22)]";
        $btnActionClasses = "h-[46px] px-[1.4rem] border-0 rounded-[11px] bg-linear-135 from-indigo-600 dark:from-indigo-500 to-indigo-500 text-white font-inherit text-[0.92rem] font-bold cursor-pointer inline-flex items-center justify-center gap-[0.45rem] no-underline transition-[transform,box-shadow] duration-200 ease-in-out hover:-translate-y-px hover:shadow-[0_8px_20px_-6px_rgba(79,70,229,0.5)]";
        $btnOutlineClasses = "h-11 px-5 border border-slate-200/90 dark:border-white/9 rounded-[11px] bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-slate-50 font-inherit text-[0.9rem] font-semibold cursor-pointer inline-flex items-center justify-center gap-[0.45rem] no-underline";
        $bannerBase = "py-4 px-5 rounded-[14px] font-semibold text-[0.92rem] flex items-start gap-3 leading-normal";
        $bannerSuccess = "$bannerBase bg-emerald-500/12 border border-emerald-500/35 text-emerald-600 dark:text-emerald-300";
        $bannerError = "$bannerBase bg-red-500/12 border border-red-500/35 text-red-600 dark:text-red-300";
        $bannerWarning = "$bannerBase bg-amber-500/12 border border-amber-500/35 text-amber-700 dark:text-amber-300";
        $detailBoxClasses = "p-[0.9rem_1rem] rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200/90 dark:border-white/9 print:!p-[2mm] print:!rounded-[2mm] print:!bg-slate-50 print:!text-slate-900 print:!border-slate-300 [&_span]:block [&_span]:text-[0.74rem] [&_span]:font-bold [&_span]:uppercase [&_span]:tracking-[0.06em] [&_span]:text-slate-500 dark:[&_span]:text-slate-400 [&_span]:mb-1 print:[&_span]:!mb-[0.75mm] print:[&_span]:!text-[6.2pt] print:[&_span]:!tracking-[0.03em] print:[&_span]:!text-slate-900 [&_strong]:text-[0.95rem] [&_strong]:text-slate-900 dark:[&_strong]:text-slate-50 [&_strong]:break-words print:[&_strong]:!text-[7.4pt] print:[&_strong]:!leading-[1.25] print:[&_strong]:!text-slate-900";
    ?>

    <main class="flex-1 max-w-[980px] w-full mx-auto pt-10 px-6 pb-[4.5rem] box-border flex flex-col gap-8 print:!block print:!w-[194mm] print:!max-w-[194mm] print:!m-0 print:!p-0">

        <?php if ($justSubmitted): ?>
            <div class="<?= $bannerSuccess ?> print:hidden">
                <span class="material-symbols-outlined">check_circle</span>
                <div>
                    <strong>Application Submitted Successfully!</strong> Save your Reference Number below to track Registrar approval and print your payment receipt once approved.
                </div>
            </div>
        <?php endif; ?>

        <?php if ($justResubmitted): ?>
            <div class="<?= $bannerSuccess ?> print:hidden">
                <span class="material-symbols-outlined">task_alt</span>
                <div>
                    <strong>Requirements Updated!</strong> Your updated documents/notes have been resubmitted and returned to the Registrar queue for review.
                </div>
            </div>
        <?php endif; ?>

        <!-- Lookup Form -->
        <section class="<?= $statusCardClasses ?> print:hidden" data-spotlight>
            <h2 class="mt-0 mb-4 text-[1.15rem] font-extrabold">Look Up Your Application</h2>
            <form action="enroll-status.php" method="GET" class="grid grid-cols-[1fr_1.2fr_auto] gap-4 items-end max-[768px]:grid-cols-1">
                <div class="flex flex-col gap-[0.45rem]">
                    <label for="lookup_ref" class="<?= $statusFieldLabel ?>">Enrollment Reference No.</label>
                    <input type="text" id="lookup_ref" name="ref" class="<?= $statusFieldControl ?>" required placeholder="e.g., ENR-2026-A1B2C3" value="<?= htmlspecialchars($refParam, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="flex flex-col gap-[0.45rem]">
                    <label for="lookup_email" class="<?= $statusFieldLabel ?>">Registered Email Address</label>
                    <input type="email" id="lookup_email" name="email" class="<?= $statusFieldControl ?>" <?= $isAdminLoggedIn ? '' : 'required' ?> placeholder="student@example.com" value="<?= htmlspecialchars($emailParam !== '' ? $emailParam : (string) ($enrollment['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <button type="submit" class="<?= $btnActionClasses ?>">
                    <span class="material-symbols-outlined text-[19px]">search</span>
                    Check Status
                </button>
            </form>
            <?php if ($lookupError !== ''): ?>
                <div class="<?= $bannerError ?> mt-4">
                    <span class="material-symbols-outlined">error</span>
                    <div><?= htmlspecialchars($lookupError, ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            <?php endif; ?>
        </section>

        <?php if ($enrollment): ?>
            <?php
                $status = (string) ($enrollment['status'] ?? 'pending');
                $fullName = edtec_format_full_name($enrollment);
                $fullAddr = edtec_format_full_address($enrollment);
                $typeLabel = edtec_applicant_type_label((string) ($enrollment['applicant_type'] ?? 'freshman'));
                $submittedReqs = json_decode((string) ($enrollment['submitted_requirements'] ?? '[]'), true);
                if (!is_array($submittedReqs)) $submittedReqs = [];
            ?>

            <?php if ($status === 'approved'): ?>
                <!-- OFFICIAL PAYMENT ASSESSMENT RECEIPT -->
                <div class="flex justify-between items-center flex-wrap gap-3 print:hidden">
                    <div class="inline-flex items-center gap-[0.45rem] py-[0.45rem] px-4 rounded-full text-[0.84rem] font-extrabold uppercase tracking-[0.06em] bg-emerald-500/14 text-emerald-600 dark:text-emerald-300 border border-emerald-500/35">
                        <span class="material-symbols-outlined text-[18px]">verified</span>
                        Application Approved — Ready for Over-the-Counter Payment
                    </div>
                    <button type="button" class="<?= $btnActionClasses ?>" onclick="window.print()">
                        <span class="material-symbols-outlined text-[19px]">print</span>
                        Print / Save Official Receipt
                    </button>
                </div>

                <article class="bg-white dark:bg-slate-900 border-2 border-indigo-600 dark:border-indigo-500 rounded-[20px] overflow-hidden shadow-[0_12px_30px_-6px_rgba(15,23,42,0.09)] dark:shadow-[0_12px_30px_-6px_rgba(0,0,0,0.55)] print:!w-[194mm] print:!box-border print:!border print:!border-slate-900 print:!rounded-none print:!shadow-none print:!bg-white print:!text-slate-900 print:break-inside-avoid" id="officialReceiptCard">
                    <div class="bg-linear-135 from-slate-900 to-indigo-950 text-white py-7 px-8 flex justify-between items-start flex-wrap gap-4 print:!py-[3.5mm] print:!px-[4mm] print:!gap-[3mm] print:!flex-nowrap print:!items-center print:!bg-none print:!bg-white print:!text-slate-900 print:!border-b print:!border-slate-300">
                        <div class="flex items-center gap-[0.9rem] min-w-0 print:!gap-[3mm]">
                            <img class="w-[72px] h-[72px] p-1 rounded-xl box-border bg-white object-contain flex-none print:!w-[16mm] print:!h-[16mm] print:!p-[1mm] print:!rounded-[2mm]" src="public/assets/edtec-logo.jpg" alt="EDTEC Academy logo">
                            <div class="min-w-0">
                                <h2 class="m-0 text-[1.35rem] font-extrabold print:!text-[12pt]"><?= htmlspecialchars($registrarContact['org_name'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <p class="mt-1 mb-0 text-[0.85rem] text-slate-300 max-w-[520px] print:!mt-[1mm] print:!text-[7.5pt] print:!leading-[1.25] print:!text-slate-700">OFFICIAL ENROLLMENT ASSESSMENT &amp; PAYMENT RECEIPT<br>SEC Registration No.: 2025040199006-61</p>
                            </div>
                        </div>
                        <div class="text-right bg-white/8 border border-white/16 py-3 px-4 rounded-xl max-[768px]:text-left max-[768px]:w-full print:!py-[2mm] print:!px-[3mm] print:!border print:!border-slate-300 print:!rounded-[2mm] print:!bg-slate-50">
                            <small class="block text-[0.7rem] tracking-[0.1em] uppercase text-amber-400 font-bold print:!text-[6.5pt] print:!text-slate-600">Official Receipt / Slip No.</small>
                            <strong class="text-[1.1rem] tracking-[0.04em] text-white print:!text-[9pt] print:!text-slate-900"><?= htmlspecialchars((string) ($enrollment['receipt_no'] ?? 'PENDING'), ENT_QUOTES, 'UTF-8') ?></strong>
                            <div class="text-[0.78rem] text-slate-200 mt-1 print:!text-slate-900">Ref: <?= htmlspecialchars((string) $enrollment['reference_no'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    </div>

                    <div class="p-8 flex flex-col gap-6 max-[768px]:p-[1.35rem] print:!p-[4mm] print:!gap-[3mm]">
                        <div class="grid grid-cols-[repeat(auto-fit,minmax(220px,1fr))] gap-4 print:!grid-cols-4 print:!gap-[2mm]">
                            <div class="<?= $detailBoxClasses ?>">
                                <span>Student Full Name</span>
                                <strong><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="<?= $detailBoxClasses ?>">
                                <span>Applicant Classification</span>
                                <strong><?= htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="<?= $detailBoxClasses ?>">
                                <span>Date Approved</span>
                                <strong><?= !empty($enrollment['approved_at']) ? date('F d, Y h:i A', strtotime((string) $enrollment['approved_at'])) : date('F d, Y') ?></strong>
                            </div>
                            <div class="<?= $detailBoxClasses ?>">
                                <span>Program Track</span>
                                <strong><?= htmlspecialchars((string) $enrollment['program_category'], ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="<?= $detailBoxClasses ?>">
                                <span>Course Enrolled</span>
                                <strong><?= htmlspecialchars((string) $enrollment['course_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="<?= $detailBoxClasses ?>">
                                <span>Preferred Schedule</span>
                                <strong><?= htmlspecialchars((string) $enrollment['preferred_schedule'], ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="<?= $detailBoxClasses ?>">
                                <span>Email &amp; Mobile</span>
                                <strong><?= htmlspecialchars((string) $enrollment['email'] . ' | ' . $enrollment['contact_number'], ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="<?= $detailBoxClasses ?> col-span-2 max-[768px]:col-span-1">
                                <span>Complete Address</span>
                                <strong><?= htmlspecialchars($fullAddr, ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                        </div>

                        <?php
                            $units = (float) ($enrollment['total_units'] ?? 0);
                            $perUnit = (float) ($enrollment['tuition_per_unit'] ?? 150);
                            $tuitionSub = $units * $perUnit;
                            $miscFee = (float) ($enrollment['misc_fee'] ?? 1200);
                            $totalPayable = (float) ($enrollment['total_amount'] ?? ($tuitionSub + $miscFee));
                        ?>

                        <div>
                            <h3 class="mt-0 mb-3 text-base font-extrabold print:!mt-0 print:!mb-[2mm] print:!text-[8.5pt]">Assessment &amp; Payment Breakdown</h3>
                            <table class="w-full border-collapse border border-slate-200/90 dark:border-white/9 rounded-xl overflow-hidden [&_th]:py-[0.9rem] [&_th]:px-[1.15rem] [&_th]:border-b [&_th]:border-slate-200/90 dark:[&_th]:border-white/9 [&_th]:text-left [&_th]:text-[0.92rem] [&_td]:py-[0.9rem] [&_td]:px-[1.15rem] [&_td]:border-b [&_td]:border-slate-200/90 dark:[&_td]:border-white/9 [&_td]:text-left [&_td]:text-[0.92rem] [&_thead_th]:bg-slate-100 dark:[&_thead_th]:bg-slate-800 [&_thead_th]:text-[0.78rem] [&_thead_th]:uppercase [&_thead_th]:tracking-[0.06em] [&_thead_th]:text-slate-500 dark:[&_thead_th]:text-slate-400 [&_td:last-child]:text-right [&_td:last-child]:font-bold [&_th:last-child]:text-right [&_th:last-child]:font-bold print:[&_th]:!py-[1.8mm] print:[&_th]:!px-[2.5mm] print:[&_th]:!text-[7.4pt] print:[&_td]:!py-[1.8mm] print:[&_td]:!px-[2.5mm] print:[&_td]:!text-[7.4pt] print:[&_td]:!text-slate-900 print:[&_thead_th]:!text-[6.4pt] print:[&_thead_th]:!bg-slate-50 print:[&_thead_th]:!text-slate-900 print:[&_thead_th]:!border-slate-300">
                                <thead>
                                    <tr>
                                        <th>Fee Description</th>
                                        <th>Computation</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Tuition Fee</td>
                                        <td><?= number_format($units, 2) ?> unit(s) &times; &#8369;<?= number_format($perUnit, 2) ?></td>
                                        <td>&#8369;<?= number_format($tuitionSub, 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Miscellaneous Fee</td>
                                        <td>Standard Institutional Misc. Assessment</td>
                                        <td>&#8369;<?= number_format($miscFee, 2) ?></td>
                                    </tr>
                                    <tr class="[&>td]:bg-indigo-600/8 dark:[&>td]:bg-indigo-500/16 [&>td]:text-indigo-600 dark:[&>td]:text-indigo-300 [&>td]:font-extrabold [&>td]:text-[1.05rem] [&>td]:border-b-0 print:[&>td]:!text-[8pt] print:[&>td]:!bg-slate-50 print:[&>td]:!text-slate-900 print:[&>td]:!border-slate-300">
                                        <td colspan="2">TOTAL ASSESSED AMOUNT PAYABLE</td>
                                        <td>&#8369;<?= number_format($totalPayable, 2) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div>
                            <h3 class="mt-0 mb-3 text-base font-extrabold print:!mt-0 print:!mb-[2mm] print:!text-[8.5pt]">Term Payment Breakdown (Academic Rules Schedule)</h3>
                            <div class="grid grid-cols-[repeat(auto-fit,minmax(220px,1fr))] gap-4 print:!grid-cols-4 print:!gap-[2mm]">
                                <div class="<?= $detailBoxClasses ?>"><span>Prelim (20%)</span><strong>&#8369;<?= number_format($totalPayable * 0.20, 2) ?></strong></div>
                                <div class="<?= $detailBoxClasses ?>"><span>Midterm (20%)</span><strong>&#8369;<?= number_format($totalPayable * 0.20, 2) ?></strong></div>
                                <div class="<?= $detailBoxClasses ?>"><span>Final (20%)</span><strong>&#8369;<?= number_format($totalPayable * 0.20, 2) ?></strong></div>
                                <div class="<?= $detailBoxClasses ?>"><span>Post Assessment (40%)</span><strong>&#8369;<?= number_format($totalPayable * 0.40, 2) ?></strong></div>
                            </div>
                        </div>

                        <div class="border border-dashed border-amber-500 dark:border-amber-400 bg-amber-500/8 rounded-[14px] py-5 px-6 print:!py-[2.5mm] print:!px-[3mm] print:!rounded-[2mm]">
                            <h3 class="mt-0 mb-2 text-[1.05rem] text-amber-500 dark:text-amber-400 flex items-center gap-[0.45rem] print:!mb-[1mm] print:!text-[8pt]">
                                <span class="material-symbols-outlined">payments</span>
                                Payment Channel: Over the Counter — Office of the Registrar
                            </h3>
                            <p class="my-[0.35rem] text-[0.92rem] text-slate-900 dark:text-slate-50 leading-[1.55] print:!my-[0.75mm] print:!text-[7.2pt] print:!leading-[1.3] print:!text-slate-900"><strong>Instructions:</strong> <?= nl2br(htmlspecialchars((string) ($enrollment['payment_instructions'] ?: 'Present this Official Assessment Receipt (or Reference Number) over the counter at the Office of the Registrar to complete your payment and official enrollment.'), ENT_QUOTES, 'UTF-8')) ?></p>
                            <p class="my-[0.35rem] text-[0.92rem] text-slate-900 dark:text-slate-50 leading-[1.55] print:!my-[0.75mm] print:!text-[7.2pt] print:!leading-[1.3] print:!text-slate-900"><strong>Office of the Registrar Location:</strong> <?= htmlspecialchars($registrarContact['org_address'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="my-[0.35rem] text-[0.92rem] text-slate-900 dark:text-slate-50 leading-[1.55] print:!my-[0.75mm] print:!text-[7.2pt] print:!leading-[1.3] print:!text-slate-900"><strong>Registrar Contact:</strong> Globe <?= htmlspecialchars($registrarContact['org_contact_number_globe'], ENT_QUOTES, 'UTF-8') ?> &bull; Smart <?= htmlspecialchars($registrarContact['org_contact_number_smart'], ENT_QUOTES, 'UTF-8') ?> &bull; <?= htmlspecialchars($registrarContact['org_email'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    </div>
                </article>

            <?php elseif ($status === 'deferred'): ?>
                <?php
                    $missingList = json_decode((string) ($enrollment['missing_requirements'] ?? '[]'), true);
                    if (!is_array($missingList)) $missingList = [];
                    $reqPool = $requirementCatalog[$enrollment['applicant_type'] ?? 'freshman'] ?? $requirementCatalog['freshman'];
                ?>
                <section class="<?= $statusCardClasses ?>">
                    <div class="flex justify-between items-center flex-wrap gap-4 pb-5 border-b border-slate-200/90 dark:border-white/9 mb-6">
                        <div>
                            <h2 class="m-0 text-[1.35rem] font-extrabold"><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></h2>
                            <div class="text-slate-500 dark:text-slate-400 text-[0.9rem] mt-1">
                                Ref: <strong><?= htmlspecialchars((string) $enrollment['reference_no'], ENT_QUOTES, 'UTF-8') ?></strong> &bull; <?= htmlspecialchars((string) $enrollment['course_name'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-[0.45rem] py-[0.45rem] px-4 rounded-full text-[0.84rem] font-extrabold uppercase tracking-[0.06em] bg-orange-600/14 text-orange-700 dark:text-orange-300 border border-orange-600/35">
                            <span class="material-symbols-outlined text-[18px]">assignment_late</span>
                            Deferred — Action Required
                        </span>
                    </div>

                    <div class="<?= $bannerWarning ?> flex-col gap-[0.4rem] mb-7">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined">warning</span>
                            <strong>Your application has been deferred pending the requirements below:</strong>
                        </div>
                        <?php if (!empty($missingList)): ?>
                            <ul class="my-3 pl-5 list-disc [&>li]:mb-[0.4rem] [&>li]:font-semibold">
                                <?php foreach ($missingList as $reqItem): ?>
                                    <li><?= htmlspecialchars((string) $reqItem, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <?php if (!empty($enrollment['deferral_reason'])): ?>
                            <p class="mt-[0.4rem] mb-0 font-medium"><strong>Registrar Remarks:</strong> <?= nl2br(htmlspecialchars((string) $enrollment['deferral_reason'], ENT_QUOTES, 'UTF-8')) ?></p>
                        <?php endif; ?>
                    </div>

                    <h3 class="mt-0 mb-3 text-[1.08rem] font-extrabold">Provide Missing Requirement Details / Documents</h3>
                    <p class="mt-0 mb-5 text-[0.9rem] text-slate-500 dark:text-slate-400">
                        Upload your missing document scan/photo below or bring the physical copies to the Office of the Registrar (<?= htmlspecialchars($registrarContact['org_address'], ENT_QUOTES, 'UTF-8') ?>).
                    </p>

                    <?php if ($resubmitError !== ''): ?>
                        <div class="<?= $bannerError ?> mb-4">
                            <span class="material-symbols-outlined">error</span>
                            <div><?= htmlspecialchars($resubmitError, ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    <?php endif; ?>

                    <form action="enroll-status.php?ref=<?= urlencode((string) $enrollment['reference_no']) ?>" method="POST" enctype="multipart/form-data" class="flex flex-col gap-[1.2rem]">
                        <input type="hidden" name="action" value="resubmit_requirements">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="ref" value="<?= htmlspecialchars((string) $enrollment['reference_no'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="email" value="<?= htmlspecialchars((string) $enrollment['email'], ENT_QUOTES, 'UTF-8') ?>">

                        <div class="flex flex-col gap-[0.45rem]">
                            <label class="<?= $statusFieldLabel ?>">Check Newly Prepared / Available Requirements</label>
                            <div class="grid grid-cols-[repeat(auto-fit,minmax(260px,1fr))] gap-[0.65rem] mt-2">
                                <?php foreach ($reqPool as $reqLabel): ?>
                                    <label class="flex items-start gap-[0.6rem] py-[0.7rem] px-[0.85rem] rounded-[10px] bg-slate-100 dark:bg-slate-800 border border-slate-200/90 dark:border-white/9 text-[0.85rem] cursor-pointer">
                                        <input type="checkbox" class="w-4 h-4 mt-0.5 accent-indigo-600 dark:accent-indigo-500 shrink-0" name="submitted_reqs[]" value="<?= htmlspecialchars($reqLabel, ENT_QUOTES, 'UTF-8') ?>" <?= in_array($reqLabel, $submittedReqs, true) ? 'checked' : '' ?>>
                                        <span><?= htmlspecialchars($reqLabel, ENT_QUOTES, 'UTF-8') ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="flex flex-col gap-[0.45rem]">
                            <label for="resubmit_doc" class="<?= $statusFieldLabel ?>">Upload Missing Supporting Document (JPG, PNG, WebP, or PDF — max 5 MB)</label>
                            <input type="file" id="resubmit_doc" name="supporting_document" class="<?= $statusFieldControl ?>" accept=".jpg,.jpeg,.png,.webp,.pdf">
                        </div>

                        <div class="flex flex-col gap-[0.45rem]">
                            <label for="student_resubmit_notes" class="<?= $statusFieldLabel ?>">Details / Message for Registrar</label>
                            <textarea id="student_resubmit_notes" name="student_resubmit_notes" class="<?= $statusFieldControl ?>" rows="3" placeholder="Explain the requirements you attached or when you will bring hardcopies to the Registrar..."></textarea>
                        </div>

                        <div>
                            <button type="submit" class="<?= $btnActionClasses ?>">
                                <span class="material-symbols-outlined text-[19px]">upload_file</span>
                                Resubmit Requirements for Review
                            </button>
                        </div>
                    </form>
                </section>

            <?php else: ?>
                <!-- PENDING REVIEW VIEW -->
                <section class="<?= $statusCardClasses ?>">
                    <div class="flex justify-between items-center flex-wrap gap-4 pb-5 border-b border-slate-200/90 dark:border-white/9 mb-6">
                        <div>
                            <h2 class="m-0 text-[1.35rem] font-extrabold"><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></h2>
                            <div class="text-slate-500 dark:text-slate-400 text-[0.9rem] mt-1">
                                Ref: <strong><?= htmlspecialchars((string) $enrollment['reference_no'], ENT_QUOTES, 'UTF-8') ?></strong> &bull; Submitted <?= date('M d, Y h:i A', strtotime((string) $enrollment['created_at'])) ?>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-[0.45rem] py-[0.45rem] px-4 rounded-full text-[0.84rem] font-extrabold uppercase tracking-[0.06em] bg-indigo-600/12 text-indigo-600 dark:text-indigo-300 border border-indigo-600/22 dark:border-indigo-500/34">
                            <span class="material-symbols-outlined text-[18px]">hourglass_top</span>
                            Pending Registrar Review
                        </span>
                    </div>

                    <div class="grid grid-cols-[repeat(auto-fit,minmax(220px,1fr))] gap-4 mb-6">
                        <div class="<?= $detailBoxClasses ?>"><span>Program Track</span><strong><?= htmlspecialchars((string) $enrollment['program_category'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                        <div class="<?= $detailBoxClasses ?>"><span>Course Applied</span><strong><?= htmlspecialchars((string) $enrollment['course_name'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                        <div class="<?= $detailBoxClasses ?>"><span>Applicant Type</span><strong><?= htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8') ?></strong></div>
                        <div class="<?= $detailBoxClasses ?>"><span>Preferred Schedule</span><strong><?= htmlspecialchars((string) $enrollment['preferred_schedule'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                    </div>

                    <div class="border border-dashed border-amber-500 dark:border-amber-400 bg-amber-500/8 rounded-[14px] py-5 px-6">
                        <h3 class="mt-0 mb-2 text-[1.05rem] text-amber-500 dark:text-amber-400 flex items-center gap-[0.45rem]"><span class="material-symbols-outlined">info</span> What Happens Next?</h3>
                        <p class="my-[0.35rem] text-[0.92rem] text-slate-900 dark:text-slate-50 leading-[1.55]">The Office of the Registrar is currently reviewing your application and entry requirements. Once approved, your <strong>Official Payment Receipt</strong> (for over-the-counter settlement at the Office of the Registrar) will appear right here and be sent to <strong><?= htmlspecialchars((string) $enrollment['email'], ENT_QUOTES, 'UTF-8') ?></strong>.</p>
                    </div>
                </section>
            <?php endif; ?>

            <div class="flex gap-3 flex-wrap print:hidden">
                <a href="enroll.php" class="<?= $btnOutlineClasses ?>">
                    <span class="material-symbols-outlined text-[18px]">add_circle</span>
                    Submit Another Application
                </a>
                <a href="courses.php" class="<?= $btnOutlineClasses ?>">
                    <span class="material-symbols-outlined text-[18px]">menu_book</span>
                    Browse Courses
                </a>
            </div>
        <?php endif; ?>

    </main>

    <?php include 'footer.php'; ?>

</body>
</html>
