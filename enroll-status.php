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
    <link rel="stylesheet" href="./css/effects.css">
    <script src="./js/effects.js" defer></script>
    <style>
        :root {
            --page-bg: #f8fafc; --card-bg: #ffffff; --card-border: rgba(226, 232, 240, 0.9);
            --text-main: #0f172a; --text-subtle: #64748b; --accent-primary: #4f46e5;
            --accent-amber: #f59e0b; --badge-bg: rgba(79, 70, 229, 0.08);
            --badge-border: rgba(79, 70, 229, 0.22); --badge-text: #4f46e5;
            --input-bg: #ffffff; --input-border: #cbd5e1; --subtle-surface: #f1f5f9;
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05); --shadow-md: 0 12px 30px -6px rgba(15, 23, 42, 0.09);
        }
        [data-theme="dark"], body.dark {
            --page-bg: #020617; --card-bg: #0f172a; --card-border: rgba(255, 255, 255, 0.09);
            --text-main: #f8fafc; --text-subtle: #94a3b8; --accent-primary: #6366f1;
            --accent-amber: #fbbf24; --badge-bg: rgba(99, 102, 241, 0.16);
            --badge-border: rgba(99, 102, 241, 0.34); --badge-text: #a5b4fc;
            --input-bg: #020617; --input-border: rgba(255, 255, 255, 0.14); --subtle-surface: #1e293b;
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.35); --shadow-md: 0 12px 30px -6px rgba(0, 0, 0, 0.55);
        }

        body { background-color: var(--page-bg); color: var(--text-main); font-family: 'Inter', 'Poppins', -apple-system, sans-serif; margin: 0; min-height: 100vh; display: flex; flex-direction: column; }

        .hero-banner { width: 100%; padding: 3.25rem 1.5rem 2.25rem; background: linear-gradient(180deg, var(--card-bg) 0%, var(--page-bg) 100%); border-bottom: 1px solid var(--card-border); text-align: center; }
        .hero-banner-content { max-width: 900px; margin: 0 auto; }
        .hero-banner span.section-tag { color: var(--accent-amber); font-size: 0.85rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; display: block; margin-bottom: 0.5rem; }
        .hero-banner h1 { font-size: clamp(1.85rem, 4vw, 2.85rem); font-weight: 800; letter-spacing: -0.025em; margin: 0 0 0.75rem 0; }
        .hero-banner p { font-size: 1.02rem; color: var(--text-subtle); margin: 0 auto; max-width: 680px; line-height: 1.6; }

        main.status-wrapper { flex: 1; max-width: 980px; width: 100%; margin: 0 auto; padding: 2.5rem 1.5rem 4.5rem; box-sizing: border-box; display: flex; flex-direction: column; gap: 2rem; }

        .status-card { background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 20px; padding: 2rem; box-shadow: var(--shadow-md); position: relative; overflow: hidden; }
        .lookup-form { display: grid; grid-template-columns: 1fr 1.2fr auto; gap: 1rem; align-items: end; }
        .form-group { display: flex; flex-direction: column; gap: 0.45rem; }
        .form-group label { font-size: 0.84rem; font-weight: 600; color: var(--text-main); }
        .form-group input, .form-group textarea { width: 100%; padding: 0.72rem 0.95rem; border: 1px solid var(--input-border); border-radius: 11px; background: var(--input-bg); color: var(--text-main); font-family: inherit; font-size: 0.92rem; box-sizing: border-box; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: var(--accent-primary); box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.22); }

        .btn-action { height: 46px; padding: 0 1.4rem; border: none; border-radius: 11px; background: linear-gradient(135deg, var(--accent-primary), #6366f1); color: #ffffff; font-family: inherit; font-size: 0.92rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 0.45rem; text-decoration: none; transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .btn-action:hover { transform: translateY(-1px); box-shadow: 0 8px 20px -6px rgba(79, 70, 229, 0.5); }
        .btn-outline { height: 44px; padding: 0 1.25rem; border: 1px solid var(--card-border); border-radius: 11px; background: var(--subtle-surface); color: var(--text-main); font-family: inherit; font-size: 0.9rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 0.45rem; text-decoration: none; }

        .banner-notice { padding: 1rem 1.25rem; border-radius: 14px; font-weight: 600; font-size: 0.92rem; display: flex; align-items: flex-start; gap: 0.75rem; line-height: 1.5; }
        .banner-success { background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.35); color: #059669; }
        html[data-theme="dark"] .banner-success { color: #6ee7b7; }
        .banner-error { background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.35); color: #dc2626; }
        html[data-theme="dark"] .banner-error { color: #fca5a5; }
        .banner-warning { background: rgba(245, 158, 11, 0.12); border: 1px solid rgba(245, 158, 11, 0.35); color: #b45309; }
        html[data-theme="dark"] .banner-warning { color: #fcd34d; }

        /* Status Pills & Progress */
        .status-header-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--card-border); margin-bottom: 1.5rem; }
        .status-badge { display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.45rem 1rem; border-radius: 9999px; font-size: 0.84rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; }
        .status-pending { background: rgba(79, 70, 229, 0.12); color: var(--badge-text); border: 1px solid var(--badge-border); }
        .status-approved { background: rgba(16, 185, 129, 0.14); color: #059669; border: 1px solid rgba(16, 185, 129, 0.35); }
        html[data-theme="dark"] .status-approved { color: #6ee7b7; }
        .status-deferred { background: rgba(234, 88, 12, 0.14); color: #c2410c; border: 1px solid rgba(234, 88, 12, 0.35); }
        html[data-theme="dark"] .status-deferred { color: #fdba74; }

        .details-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; }
        .detail-box { padding: 0.9rem 1rem; border-radius: 12px; background: var(--subtle-surface); border: 1px solid var(--card-border); }
        .detail-box span { display: block; font-size: 0.74rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-subtle); margin-bottom: 0.25rem; }
        .detail-box strong { font-size: 0.95rem; color: var(--text-main); word-break: break-word; }

        /* Official Registrar Receipt */
        .receipt-card { background: var(--card-bg); border: 2px solid var(--accent-primary); border-radius: 20px; overflow: hidden; box-shadow: var(--shadow-md); }
        .receipt-top { background: linear-gradient(135deg, #0f172a, #1e1b4b); color: #ffffff; padding: 1.75rem 2rem; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; }
        .receipt-brand { display: flex; align-items: center; gap: 0.9rem; min-width: 0; }
        .receipt-logo { width: 72px; height: 72px; padding: 4px; border-radius: 12px; box-sizing: border-box; background: #ffffff; object-fit: contain; flex: 0 0 auto; }
        .receipt-brand-copy { min-width: 0; }
        .receipt-top h2 { margin: 0; font-size: 1.35rem; font-weight: 800; }
        .receipt-top p { margin: 0.25rem 0 0; font-size: 0.85rem; color: #cbd5e1; max-width: 520px; }
        .receipt-num-box { text-align: right; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.16); padding: 0.75rem 1rem; border-radius: 12px; }
        .receipt-num-box small { display: block; font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase; color: #fbbf24; font-weight: 700; }
        .receipt-num-box strong { font-size: 1.1rem; letter-spacing: 0.04em; color: #ffffff; }

        .receipt-body { padding: 2rem; display: flex; flex-direction: column; gap: 1.5rem; }
        .receipt-table { width: 100%; border-collapse: collapse; border: 1px solid var(--card-border); border-radius: 12px; overflow: hidden; }
        .receipt-table th, .receipt-table td { padding: 0.9rem 1.15rem; border-bottom: 1px solid var(--card-border); text-align: left; font-size: 0.92rem; }
        .receipt-table thead th { background: var(--subtle-surface); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-subtle); }
        .receipt-table td:last-child, .receipt-table th:last-child { text-align: right; font-weight: 700; }
        .receipt-table tr.total-line td { background: var(--badge-bg); color: var(--badge-text); font-weight: 800; font-size: 1.05rem; border-bottom: none; }

        .otc-box { border: 1px dashed var(--accent-amber); background: rgba(245, 158, 11, 0.08); border-radius: 14px; padding: 1.25rem 1.5rem; }
        .otc-box h3 { margin: 0 0 0.5rem 0; font-size: 1.05rem; color: var(--accent-amber); display: flex; align-items: center; gap: 0.45rem; }
        .otc-box p { margin: 0.35rem 0; font-size: 0.92rem; color: var(--text-main); line-height: 1.55; }

        /* Deferral Box */
        .deferral-list { margin: 0.75rem 0; padding-left: 1.25rem; }
        .deferral-list li { margin-bottom: 0.4rem; font-weight: 600; }
        .req-checklist { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 0.65rem; margin-top: 0.5rem; }
        .req-item { display: flex; align-items: flex-start; gap: 0.6rem; padding: 0.7rem 0.85rem; border-radius: 10px; background: var(--subtle-surface); border: 1px solid var(--card-border); font-size: 0.85rem; cursor: pointer; }
        .req-item input { width: 16px; height: 16px; margin-top: 2px; accent-color: var(--accent-primary); flex-shrink: 0; }

        @media screen and (max-width: 768px) {
            .lookup-form { grid-template-columns: 1fr; }
            .receipt-num-box { text-align: left; width: 100%; }
            .receipt-body, .status-card { padding: 1.35rem; }
        }

        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        @media print {
            header, footer, .hero-banner, .no-print, #edtecPageTransition, #edtecScrollProgress, #edtecBackToTop {
                display: none !important;
            }
            html, body { width: 100% !important; height: auto !important; background: #ffffff !important; color: #0f172a !important; }
            main.status-wrapper { display: block !important; width: 194mm !important; max-width: 194mm !important; margin: 0 !important; padding: 0 !important; }
            .receipt-card { width: 194mm !important; box-sizing: border-box !important; border: 1px solid #0f172a !important; border-radius: 0 !important; box-shadow: none !important; background: #ffffff !important; color: #0f172a !important; break-inside: avoid !important; page-break-inside: avoid !important; }
            .receipt-top { padding: 3.5mm 4mm !important; gap: 3mm !important; flex-wrap: nowrap !important; align-items: center !important; background: #ffffff !important; color: #0f172a !important; border-bottom: 1px solid #cbd5e1 !important; }
            .receipt-brand { gap: 3mm !important; }
            .receipt-logo { width: 16mm !important; height: 16mm !important; padding: 1mm !important; border-radius: 2mm !important; }
            .receipt-top h2 { font-size: 12pt !important; }
            .receipt-top p { margin-top: 1mm !important; font-size: 7.5pt !important; line-height: 1.25 !important; color: #334155 !important; }
            .receipt-num-box { padding: 2mm 3mm !important; border: 1px solid #cbd5e1 !important; border-radius: 2mm !important; background: #f8fafc !important; }
            .receipt-num-box small { font-size: 6.5pt !important; color: #475569 !important; }
            .receipt-num-box strong, .receipt-num-box div { color: #0f172a !important; }
            .receipt-num-box strong { font-size: 9pt !important; }
            .receipt-body { padding: 4mm !important; gap: 3mm !important; }
            .details-grid { grid-template-columns: repeat(4, minmax(0, 1fr)) !important; gap: 2mm !important; }
            .detail-box { padding: 2mm !important; border-radius: 2mm !important; }
            .detail-box span { margin-bottom: 0.75mm !important; font-size: 6.2pt !important; letter-spacing: 0.03em !important; }
            .detail-box strong { font-size: 7.4pt !important; line-height: 1.25 !important; }
            .receipt-body h3 { margin: 0 0 2mm 0 !important; font-size: 8.5pt !important; }
            .receipt-table th, .receipt-table td { padding: 1.8mm 2.5mm !important; font-size: 7.4pt !important; }
            .receipt-table thead th { font-size: 6.4pt !important; }
            .receipt-table tr.total-line td { font-size: 8pt !important; }
            .otc-box { padding: 2.5mm 3mm !important; border-radius: 2mm !important; }
            .otc-box h3 { margin-bottom: 1mm !important; font-size: 8pt !important; }
            .otc-box p { margin: 0.75mm 0 !important; font-size: 7.2pt !important; line-height: 1.3 !important; }
            .detail-box, .receipt-table thead th, .receipt-table tr.total-line td { background: #f8fafc !important; color: #0f172a !important; border-color: #cbd5e1 !important; }
            .detail-box span, .detail-box strong, .receipt-table td, .otc-box p { color: #0f172a !important; }
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="hero-banner">
        <div class="hero-banner-content">
            <span class="section-tag">// APPLICATION TRACKER &amp; RECEIPT</span>
            <h1>Enrollment Status &amp; Payment Receipt</h1>
            <p>Check your application review status, view missing requirement notices, or print your official Registrar payment receipt.</p>
        </div>
    </section>

    <main class="status-wrapper">

        <?php if ($justSubmitted): ?>
            <div class="banner-notice banner-success no-print">
                <span class="material-symbols-outlined">check_circle</span>
                <div>
                    <strong>Application Submitted Successfully!</strong> Save your Reference Number below to track Registrar approval and print your payment receipt once approved.
                </div>
            </div>
        <?php endif; ?>

        <?php if ($justResubmitted): ?>
            <div class="banner-notice banner-success no-print">
                <span class="material-symbols-outlined">task_alt</span>
                <div>
                    <strong>Requirements Updated!</strong> Your updated documents/notes have been resubmitted and returned to the Registrar queue for review.
                </div>
            </div>
        <?php endif; ?>

        <!-- Lookup Form -->
        <section class="status-card no-print" data-spotlight>
            <h2 style="margin:0 0 1rem 0;font-size:1.15rem;font-weight:800;">Look Up Your Application</h2>
            <form action="enroll-status.php" method="GET" class="lookup-form">
                <div class="form-group">
                    <label for="lookup_ref">Enrollment Reference No.</label>
                    <input type="text" id="lookup_ref" name="ref" required placeholder="e.g., ENR-2026-A1B2C3" value="<?= htmlspecialchars($refParam, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group">
                    <label for="lookup_email">Registered Email Address</label>
                    <input type="email" id="lookup_email" name="email" <?= $isAdminLoggedIn ? '' : 'required' ?> placeholder="student@example.com" value="<?= htmlspecialchars($emailParam !== '' ? $emailParam : (string) ($enrollment['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <button type="submit" class="btn-action">
                    <span class="material-symbols-outlined" style="font-size:19px;">search</span>
                    Check Status
                </button>
            </form>
            <?php if ($lookupError !== ''): ?>
                <div class="banner-notice banner-error" style="margin-top:1rem;">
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
                <div class="no-print" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;">
                    <div class="status-badge status-approved">
                        <span class="material-symbols-outlined" style="font-size:18px;">verified</span>
                        Application Approved — Ready for Over-the-Counter Payment
                    </div>
                    <button type="button" class="btn-action" onclick="window.print()">
                        <span class="material-symbols-outlined" style="font-size:19px;">print</span>
                        Print / Save Official Receipt
                    </button>
                </div>

                <article class="receipt-card" id="officialReceiptCard">
                    <div class="receipt-top">
                        <div class="receipt-brand">
                            <img class="receipt-logo" src="public/assets/edtec-logo.jpg" alt="EDTEC Academy logo">
                            <div class="receipt-brand-copy">
                                <h2><?= htmlspecialchars($registrarContact['org_name'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <p>OFFICIAL ENROLLMENT ASSESSMENT &amp; PAYMENT RECEIPT<br>SEC Registration No.: 2025040199006-61</p>
                            </div>
                        </div>
                        <div class="receipt-num-box">
                            <small>Official Receipt / Slip No.</small>
                            <strong><?= htmlspecialchars((string) ($enrollment['receipt_no'] ?? 'PENDING'), ENT_QUOTES, 'UTF-8') ?></strong>
                            <div style="font-size:0.78rem;color:#e2e8f0;margin-top:4px;">Ref: <?= htmlspecialchars((string) $enrollment['reference_no'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    </div>

                    <div class="receipt-body">
                        <div class="details-grid">
                            <div class="detail-box">
                                <span>Student Full Name</span>
                                <strong><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="detail-box">
                                <span>Applicant Classification</span>
                                <strong><?= htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="detail-box">
                                <span>Date Approved</span>
                                <strong><?= !empty($enrollment['approved_at']) ? date('F d, Y h:i A', strtotime((string) $enrollment['approved_at'])) : date('F d, Y') ?></strong>
                            </div>
                            <div class="detail-box">
                                <span>Program Track</span>
                                <strong><?= htmlspecialchars((string) $enrollment['program_category'], ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="detail-box">
                                <span>Course Enrolled</span>
                                <strong><?= htmlspecialchars((string) $enrollment['course_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="detail-box">
                                <span>Preferred Schedule</span>
                                <strong><?= htmlspecialchars((string) $enrollment['preferred_schedule'], ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="detail-box">
                                <span>Email &amp; Mobile</span>
                                <strong><?= htmlspecialchars((string) $enrollment['email'] . ' | ' . $enrollment['contact_number'], ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="detail-box" style="grid-column: span 2;">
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
                            <h3 style="margin:0 0 0.75rem 0;font-size:1rem;font-weight:800;">Assessment &amp; Payment Breakdown</h3>
                            <table class="receipt-table">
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
                                    <tr class="total-line">
                                        <td colspan="2">TOTAL ASSESSED AMOUNT PAYABLE</td>
                                        <td>&#8369;<?= number_format($totalPayable, 2) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div>
                            <h3 style="margin:0 0 0.75rem 0;font-size:1rem;font-weight:800;">Term Payment Breakdown (Academic Rules Schedule)</h3>
                            <div class="details-grid">
                                <div class="detail-box"><span>Prelim (20%)</span><strong>&#8369;<?= number_format($totalPayable * 0.20, 2) ?></strong></div>
                                <div class="detail-box"><span>Midterm (20%)</span><strong>&#8369;<?= number_format($totalPayable * 0.20, 2) ?></strong></div>
                                <div class="detail-box"><span>Final (20%)</span><strong>&#8369;<?= number_format($totalPayable * 0.20, 2) ?></strong></div>
                                <div class="detail-box"><span>Post Assessment (40%)</span><strong>&#8369;<?= number_format($totalPayable * 0.40, 2) ?></strong></div>
                            </div>
                        </div>

                        <div class="otc-box">
                            <h3>
                                <span class="material-symbols-outlined">payments</span>
                                Payment Channel: Over the Counter — Office of the Registrar
                            </h3>
                            <p><strong>Instructions:</strong> <?= nl2br(htmlspecialchars((string) ($enrollment['payment_instructions'] ?: 'Present this Official Assessment Receipt (or Reference Number) over the counter at the Office of the Registrar to complete your payment and official enrollment.'), ENT_QUOTES, 'UTF-8')) ?></p>
                            <p><strong>Office of the Registrar Location:</strong> <?= htmlspecialchars($registrarContact['org_address'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Registrar Contact:</strong> Globe <?= htmlspecialchars($registrarContact['org_contact_number_globe'], ENT_QUOTES, 'UTF-8') ?> &bull; Smart <?= htmlspecialchars($registrarContact['org_contact_number_smart'], ENT_QUOTES, 'UTF-8') ?> &bull; <?= htmlspecialchars($registrarContact['org_email'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    </div>
                </article>

            <?php elseif ($status === 'deferred'): ?>
                <?php
                    $missingList = json_decode((string) ($enrollment['missing_requirements'] ?? '[]'), true);
                    if (!is_array($missingList)) $missingList = [];
                    $reqPool = $requirementCatalog[$enrollment['applicant_type'] ?? 'freshman'] ?? $requirementCatalog['freshman'];
                ?>
                <section class="status-card">
                    <div class="status-header-row">
                        <div>
                            <h2 style="margin:0;font-size:1.35rem;font-weight:800;"><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></h2>
                            <div style="color:var(--text-subtle);font-size:0.9rem;margin-top:0.25rem;">
                                Ref: <strong><?= htmlspecialchars((string) $enrollment['reference_no'], ENT_QUOTES, 'UTF-8') ?></strong> &bull; <?= htmlspecialchars((string) $enrollment['course_name'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        </div>
                        <span class="status-badge status-deferred">
                            <span class="material-symbols-outlined" style="font-size:18px;">assignment_late</span>
                            Deferred — Action Required
                        </span>
                    </div>

                    <div class="banner-notice banner-warning" style="flex-direction:column;gap:0.4rem;margin-bottom:1.75rem;">
                        <div style="display:flex;align-items:center;gap:0.5rem;">
                            <span class="material-symbols-outlined">warning</span>
                            <strong>Your application has been deferred pending the requirements below:</strong>
                        </div>
                        <?php if (!empty($missingList)): ?>
                            <ul class="deferral-list">
                                <?php foreach ($missingList as $reqItem): ?>
                                    <li><?= htmlspecialchars((string) $reqItem, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <?php if (!empty($enrollment['deferral_reason'])): ?>
                            <p style="margin:0.4rem 0 0;font-weight:500;"><strong>Registrar Remarks:</strong> <?= nl2br(htmlspecialchars((string) $enrollment['deferral_reason'], ENT_QUOTES, 'UTF-8')) ?></p>
                        <?php endif; ?>
                    </div>

                    <h3 style="margin:0 0 0.75rem 0;font-size:1.08rem;font-weight:800;">Provide Missing Requirement Details / Documents</h3>
                    <p style="margin:0 0 1.25rem 0;font-size:0.9rem;color:var(--text-subtle);">
                        Upload your missing document scan/photo below or bring the physical copies to the Office of the Registrar (<?= htmlspecialchars($registrarContact['org_address'], ENT_QUOTES, 'UTF-8') ?>).
                    </p>

                    <?php if ($resubmitError !== ''): ?>
                        <div class="banner-notice banner-error" style="margin-bottom:1rem;">
                            <span class="material-symbols-outlined">error</span>
                            <div><?= htmlspecialchars($resubmitError, ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    <?php endif; ?>

                    <form action="enroll-status.php?ref=<?= urlencode((string) $enrollment['reference_no']) ?>" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:1.2rem;">
                        <input type="hidden" name="action" value="resubmit_requirements">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="ref" value="<?= htmlspecialchars((string) $enrollment['reference_no'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="email" value="<?= htmlspecialchars((string) $enrollment['email'], ENT_QUOTES, 'UTF-8') ?>">

                        <div class="form-group">
                            <label>Check Newly Prepared / Available Requirements</label>
                            <div class="req-checklist">
                                <?php foreach ($reqPool as $reqLabel): ?>
                                    <label class="req-item">
                                        <input type="checkbox" name="submitted_reqs[]" value="<?= htmlspecialchars($reqLabel, ENT_QUOTES, 'UTF-8') ?>" <?= in_array($reqLabel, $submittedReqs, true) ? 'checked' : '' ?>>
                                        <span><?= htmlspecialchars($reqLabel, ENT_QUOTES, 'UTF-8') ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="resubmit_doc">Upload Missing Supporting Document (JPG, PNG, WebP, or PDF — max 5 MB)</label>
                            <input type="file" id="resubmit_doc" name="supporting_document" accept=".jpg,.jpeg,.png,.webp,.pdf">
                        </div>

                        <div class="form-group">
                            <label for="student_resubmit_notes">Details / Message for Registrar</label>
                            <textarea id="student_resubmit_notes" name="student_resubmit_notes" rows="3" placeholder="Explain the requirements you attached or when you will bring hardcopies to the Registrar..."></textarea>
                        </div>

                        <div>
                            <button type="submit" class="btn-action">
                                <span class="material-symbols-outlined" style="font-size:19px;">upload_file</span>
                                Resubmit Requirements for Review
                            </button>
                        </div>
                    </form>
                </section>

            <?php else: ?>
                <!-- PENDING REVIEW VIEW -->
                <section class="status-card">
                    <div class="status-header-row">
                        <div>
                            <h2 style="margin:0;font-size:1.35rem;font-weight:800;"><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></h2>
                            <div style="color:var(--text-subtle);font-size:0.9rem;margin-top:0.25rem;">
                                Ref: <strong><?= htmlspecialchars((string) $enrollment['reference_no'], ENT_QUOTES, 'UTF-8') ?></strong> &bull; Submitted <?= date('M d, Y h:i A', strtotime((string) $enrollment['created_at'])) ?>
                            </div>
                        </div>
                        <span class="status-badge status-pending">
                            <span class="material-symbols-outlined" style="font-size:18px;">hourglass_top</span>
                            Pending Registrar Review
                        </span>
                    </div>

                    <div class="details-grid" style="margin-bottom: 1.5rem;">
                        <div class="detail-box"><span>Program Track</span><strong><?= htmlspecialchars((string) $enrollment['program_category'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                        <div class="detail-box"><span>Course Applied</span><strong><?= htmlspecialchars((string) $enrollment['course_name'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                        <div class="detail-box"><span>Applicant Type</span><strong><?= htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8') ?></strong></div>
                        <div class="detail-box"><span>Preferred Schedule</span><strong><?= htmlspecialchars((string) $enrollment['preferred_schedule'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                    </div>

                    <div class="otc-box">
                        <h3><span class="material-symbols-outlined">info</span> What Happens Next?</h3>
                        <p>The Office of the Registrar is currently reviewing your application and entry requirements. Once approved, your <strong>Official Payment Receipt</strong> (for over-the-counter settlement at the Office of the Registrar) will appear right here and be sent to <strong><?= htmlspecialchars((string) $enrollment['email'], ENT_QUOTES, 'UTF-8') ?></strong>.</p>
                    </div>
                </section>
            <?php endif; ?>

            <div class="no-print" style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                <a href="enroll.php" class="btn-outline">
                    <span class="material-symbols-outlined" style="font-size:18px;">add_circle</span>
                    Submit Another Application
                </a>
                <a href="courses.php" class="btn-outline">
                    <span class="material-symbols-outlined" style="font-size:18px;">menu_book</span>
                    Browse Courses
                </a>
            </div>
        <?php endif; ?>

    </main>

    <?php include 'footer.php'; ?>

</body>
</html>
