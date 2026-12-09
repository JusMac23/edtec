<?php

if (!defined('EDTEC_ADMIN_CONTROLLER')) {
    http_response_code(403);
    exit('Access Denied');
}

require_once dirname(__DIR__, 2) . '/includes/enrollment_helper.php';

$enrollmentsList = [];
$enrollmentCounts = ['all' => 0, 'pending' => 0, 'approved' => 0, 'deferred' => 0];
$enrollmentReqCatalog = edtec_get_requirement_catalog();
$registrarContactInfo = edtec_get_registrar_contact($db instanceof PDO ? $db : null);

if ($db instanceof PDO) {
    try {
        edtec_ensure_enrollments_table($db);
    } catch (PDOException $e) {
        error_log('Enrollments table init failed: ' . $e->getMessage());
    }

    // 1. APPROVE ENROLLEE & GENERATE OFFICIAL PAYMENT RECEIPT
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'approve_enrollment_cms') {
        $enrollmentId = (int) ($_POST['enrollment_id'] ?? 0);
        $totalUnits   = max(0.0, (float) ($_POST['total_units'] ?? 0));
        $perUnit      = max(0.0, (float) ($_POST['tuition_per_unit'] ?? 150));
        $miscFee      = max(0.0, (float) ($_POST['misc_fee'] ?? 1200));
        $instructions = trim((string) ($_POST['payment_instructions'] ?? ''));

        if ($instructions === '') {
            $instructions = 'Please settle your assessed enrollment fees over the counter at the Office of the Registrar. Present this Official Receipt / Reference Number upon payment.';
        }

        if ($enrollmentId <= 0) {
            $modalError = 'Invalid enrollment record selected.';
        } else {
            try {
                $stmt = $db->prepare('SELECT * FROM student_enrollments WHERE id = ? LIMIT 1');
                $stmt->execute([$enrollmentId]);
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$existing) {
                    $modalError = 'Enrollment application could not be found.';
                } else {
                    $receiptNo = !empty($existing['receipt_no'])
                        ? (string) $existing['receipt_no']
                        : edtec_generate_receipt_no($db);

                    $totalAmount = round(($totalUnits * $perUnit) + $miscFee, 2);

                    $upd = $db->prepare("
                        UPDATE student_enrollments
                        SET status = 'approved',
                            receipt_no = :receipt_no,
                            total_units = :units,
                            tuition_per_unit = :per_unit,
                            misc_fee = :misc,
                            total_amount = :total,
                            payment_instructions = :instr,
                            reviewed_by = :reviewer,
                            reviewed_at = NOW(),
                            approved_at = NOW(),
                            missing_requirements = NULL,
                            deferral_reason = NULL
                        WHERE id = :id
                    ");
                    $upd->execute([
                        'receipt_no' => $receiptNo,
                        'units'      => $totalUnits,
                        'per_unit'   => $perUnit,
                        'misc'       => $miscFee,
                        'total'      => $totalAmount,
                        'instr'      => $instructions,
                        'reviewer'   => isset($userId) ? (int) $userId : null,
                        'id'         => $enrollmentId,
                    ]);

                    $refresh = $db->prepare('SELECT * FROM student_enrollments WHERE id = ? LIMIT 1');
                    $refresh->execute([$enrollmentId]);
                    $updatedRow = $refresh->fetch(PDO::FETCH_ASSOC) ?: $existing;

                    $statusUrl = edtec_build_public_url('enroll-status.php?ref=' . urlencode((string) $updatedRow['reference_no']) . '&email=' . urlencode((string) $updatedRow['email']));
                    $mailRes = edtec_send_enrollment_email($updatedRow, $registrarContactInfo, 'approved', $statusUrl);
                    $mailNote = !empty($mailRes['success'])
                        ? ' Email receipt sent to student.'
                        : ' (Email notification skipped/not configured; receipt is available in the student portal.)';

                    $modalSuccess = "Enrollment approved! Official Receipt {$receiptNo} generated (Total: PHP " . number_format($totalAmount, 2) . ").{$mailNote}";
                }
            } catch (PDOException $e) {
                $modalError = 'Database error while approving enrollment: ' . $e->getMessage();
            }
        }
    }

    // 2. DEFER ENROLLEE & SPECIFY MISSING REQUIREMENTS
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'defer_enrollment_cms') {
        $enrollmentId = (int) ($_POST['enrollment_id'] ?? 0);
        $missingItems = isset($_POST['missing_requirements']) && is_array($_POST['missing_requirements'])
            ? array_values(array_filter(array_map(static fn($v): string => trim((string) $v), $_POST['missing_requirements'])))
            : [];
        $deferReason = trim((string) ($_POST['deferral_reason'] ?? ''));

        if ($enrollmentId <= 0) {
            $modalError = 'Invalid enrollment record selected.';
        } elseif (empty($missingItems) && $deferReason === '') {
            $modalError = 'Please select at least one missing requirement or provide instructions for the student.';
        } else {
            try {
                $stmt = $db->prepare('SELECT * FROM student_enrollments WHERE id = ? LIMIT 1');
                $stmt->execute([$enrollmentId]);
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$existing) {
                    $modalError = 'Enrollment application could not be found.';
                } else {
                    if ($deferReason === '') {
                        $deferReason = 'Please provide the listed missing requirements to the Office of the Registrar or upload them through your Enrollment Status portal.';
                    }

                    $upd = $db->prepare("
                        UPDATE student_enrollments
                        SET status = 'deferred',
                            missing_requirements = :missing,
                            deferral_reason = :reason,
                            reviewed_by = :reviewer,
                            reviewed_at = NOW(),
                            deferred_at = NOW()
                        WHERE id = :id
                    ");
                    $upd->execute([
                        'missing'  => json_encode($missingItems, JSON_UNESCAPED_UNICODE),
                        'reason'   => $deferReason,
                        'reviewer' => isset($userId) ? (int) $userId : null,
                        'id'       => $enrollmentId,
                    ]);

                    $refresh = $db->prepare('SELECT * FROM student_enrollments WHERE id = ? LIMIT 1');
                    $refresh->execute([$enrollmentId]);
                    $updatedRow = $refresh->fetch(PDO::FETCH_ASSOC) ?: $existing;

                    $statusUrl = edtec_build_public_url('enroll-status.php?ref=' . urlencode((string) $updatedRow['reference_no']) . '&email=' . urlencode((string) $updatedRow['email']));
                    $mailRes = edtec_send_enrollment_email($updatedRow, $registrarContactInfo, 'deferred', $statusUrl);
                    $mailNote = !empty($mailRes['success'])
                        ? ' Student notified via email.'
                        : ' (Email notification skipped/not configured; requirement details are visible in the student portal.)';

                    $modalSuccess = "Enrollment {$updatedRow['reference_no']} marked as Deferred.{$mailNote}";
                }
            } catch (PDOException $e) {
                $modalError = 'Database error while deferring enrollment: ' . $e->getMessage();
            }
        }
    }

    // 3. DELETE ENROLLMENT APPLICATION
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_enrollment_cms') {
        $enrollmentId = (int) ($_POST['enrollment_id'] ?? 0);
        if ($enrollmentId > 0) {
            try {
                $stmt = $db->prepare('SELECT supporting_document FROM student_enrollments WHERE id = ? LIMIT 1');
                $stmt->execute([$enrollmentId]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                $del = $db->prepare('DELETE FROM student_enrollments WHERE id = ?');
                $del->execute([$enrollmentId]);

                if ($row && !empty($row['supporting_document'])) {
                    $relPath = str_replace(['../', '..\\'], '', (string) $row['supporting_document']);
                    if (strpos($relPath, 'uploads/enrollments/') === 0) {
                        $absFile = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relPath);
                        if (is_file($absFile)) {
                            @unlink($absFile);
                        }
                    }
                }
                $modalSuccess = 'Enrollment application deleted.';
            } catch (PDOException $e) {
                $modalError = 'Unable to delete enrollment record: ' . $e->getMessage();
            }
        }
    }

    // 4. FETCH ALL ENROLLEES
    try {
        $stmt = $db->query("
            SELECT *
            FROM student_enrollments
            ORDER BY FIELD(status, 'pending', 'deferred', 'approved'), created_at DESC
        ");
        $enrollmentsList = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

        $enrollmentCounts['all'] = count($enrollmentsList);
        foreach ($enrollmentsList as $enr) {
            $st = (string) ($enr['status'] ?? 'pending');
            if (isset($enrollmentCounts[$st])) {
                $enrollmentCounts[$st]++;
            }
        }
    } catch (PDOException $e) {
        $enrollmentsList = [];
    }
}
