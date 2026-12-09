<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/auth/BrevoMailer.php';

/**
 * Ensure the `student_enrollments` table exists before querying or writing.
 */
function edtec_ensure_enrollments_table(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `student_enrollments` (
            `id`                     INT UNSIGNED  NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `reference_no`           VARCHAR(32)   NOT NULL,
            `receipt_no`             VARCHAR(32)   DEFAULT NULL,
            `program_category`       VARCHAR(100)  NOT NULL,
            `course_name`            VARCHAR(255)  NOT NULL,
            `applicant_type`         ENUM('freshman', 'transferee', 're_admission') NOT NULL DEFAULT 'freshman',
            `preferred_schedule`     VARCHAR(80)   NOT NULL DEFAULT 'Weekday (Morning)',
            `first_name`             VARCHAR(100)  NOT NULL,
            `middle_name`            VARCHAR(100)  DEFAULT NULL,
            `last_name`              VARCHAR(100)  NOT NULL,
            `suffix`                 VARCHAR(20)   DEFAULT NULL,
            `date_of_birth`          DATE          NOT NULL,
            `sex`                    VARCHAR(24)   NOT NULL,
            `civil_status`           VARCHAR(32)   NOT NULL,
            `nationality`            VARCHAR(64)   NOT NULL DEFAULT 'Filipino',
            `place_of_birth`         VARCHAR(180)  NOT NULL,
            `email`                  VARCHAR(255)  NOT NULL,
            `contact_number`         VARCHAR(32)   NOT NULL,
            `facebook_profile`       VARCHAR(255)  DEFAULT NULL,
            `street_address`         VARCHAR(255)  NOT NULL,
            `barangay`               VARCHAR(120)  NOT NULL,
            `city_municipality`      VARCHAR(120)  NOT NULL,
            `province`               VARCHAR(120)  NOT NULL,
            `zip_code`               VARCHAR(16)   DEFAULT NULL,
            `guardian_name`          VARCHAR(180)  NOT NULL,
            `guardian_relationship`  VARCHAR(60)   NOT NULL,
            `guardian_contact`       VARCHAR(32)   NOT NULL,
            `last_school_attended`   VARCHAR(255)  NOT NULL,
            `school_address`         VARCHAR(255)  DEFAULT NULL,
            `highest_attainment`     VARCHAR(120)  NOT NULL,
            `year_graduated`         VARCHAR(24)   NOT NULL,
            `general_average`        VARCHAR(24)   DEFAULT NULL,
            `lrn`                    VARCHAR(32)   DEFAULT NULL,
            `submitted_requirements` TEXT          DEFAULT NULL,
            `student_notes`          TEXT          DEFAULT NULL,
            `supporting_document`    VARCHAR(255)  DEFAULT NULL,
            `status`                 ENUM('pending', 'approved', 'deferred') NOT NULL DEFAULT 'pending',
            `reviewed_by`            INT UNSIGNED  DEFAULT NULL,
            `reviewed_at`            DATETIME      DEFAULT NULL,
            `total_units`            DECIMAL(6,2)  NOT NULL DEFAULT 0.00,
            `tuition_per_unit`       DECIMAL(10,2) NOT NULL DEFAULT 150.00,
            `misc_fee`               DECIMAL(10,2) NOT NULL DEFAULT 1200.00,
            `total_amount`           DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            `payment_instructions`   TEXT          DEFAULT NULL,
            `approved_at`            DATETIME      DEFAULT NULL,
            `missing_requirements`   TEXT          DEFAULT NULL,
            `deferral_reason`        TEXT          DEFAULT NULL,
            `deferred_at`            DATETIME      DEFAULT NULL,
            `created_at`             TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at`             TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY `uniq_reference_no` (`reference_no`),
            UNIQUE KEY `uniq_receipt_no` (`receipt_no`),
            INDEX `idx_status_created` (`status`, `created_at`),
            INDEX `idx_email_ref` (`email`, `reference_no`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
}

/**
 * Cleanly normalize CMS course line strings into readable course titles.
 */
function edtec_clean_course_item(string $raw): string
{
    $cleaned = trim($raw);
    $cleaned = preg_replace('/^[A-Z0-9]+\.\s*/', '', $cleaned) ?? $cleaned;
    $cleaned = preg_replace('/,\s*and$/i', '', $cleaned) ?? $cleaned;
    return trim($cleaned);
}

/**
 * Fetch live course tracks and selectable courses from the CMS tables.
 *
 * @return array<string, array{slug: string, label: string, courses: string[]}>
 */
function edtec_get_enrollment_courses(?PDO $pdo): array
{
    $tracks = [
        'bundled' => [
            'slug'    => 'bundled',
            'label'   => '2-Year Bundled Courses',
            'table'   => 'cms_course_2yr_bundled',
            'count'   => 5,
            'courses' => [
                'Associate in Office Administration',
                'Associate in Training Development and Management',
                'Basic and Digital Illustration',
                'Associate in Health Care Services',
                'Associate in Performing Arts',
            ],
        ],
        'nominal' => [
            'slug'    => 'nominal',
            'label'   => 'Nominal Duration Courses',
            'table'   => 'cms_course_nominal_duration',
            'count'   => 7,
            'courses' => [
                'Trainers Methodology 1&2',
                'Bookkeeping NC III',
                'EPAS NC II',
                'Organic Agri Production NC II',
                'Heavy Equipment NC II',
                'Events Management NC III',
                'Cooperative Development and Management Level IV (NTR)',
            ],
        ],
        'special' => [
            'slug'    => 'special',
            'label'   => 'Special Training Courses',
            'table'   => 'cms_course_special_training',
            'count'   => 8,
            'courses' => [
                'Good Governance and Management',
                'Conflict Management',
                'Gender Responsiveness, Planning and Management',
                'Parliamentary Procedure',
                'Rules Formulation and Policy Review',
                'Environment Protection, Preservation, Planning and Management',
                'Disaster Risk Reduction and Responsiveness',
                'Other cooperative and livelihood courses in partnership with: DTI, DOST, DOLE, TESDA, DILG, BFAR, and DSWD',
            ],
        ],
    ];

    if (!$pdo instanceof PDO) {
        return $tracks;
    }

    $extraMap = ['bundled' => [], 'nominal' => [], 'special' => []];
    try {
        $extraStmt = $pdo->query("SELECT section_key, content FROM cms_course_extra_fields ORDER BY sort_order ASC, id ASC");
        if ($extraStmt) {
            while ($row = $extraStmt->fetch(PDO::FETCH_ASSOC)) {
                $k = (string) ($row['section_key'] ?? '');
                $v = edtec_clean_course_item((string) ($row['content'] ?? ''));
                if (isset($extraMap[$k]) && $v !== '') {
                    $extraMap[$k][] = $v;
                }
            }
        }
    } catch (PDOException $e) {
        // Optional extra-fields table may not exist yet
    }

    foreach ($tracks as $key => &$track) {
        try {
            $stmt = $pdo->query("SELECT * FROM {$track['table']} ORDER BY course_id ASC LIMIT 1");
            $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;
            if (is_array($row)) {
                $title = trim((string) ($row['course_title'] ?? ''));
                if ($title !== '') {
                    $track['label'] = $title;
                }

                $items = [];
                for ($i = 1; $i <= $track['count']; $i++) {
                    $val = edtec_clean_course_item((string) ($row['course_desc' . $i] ?? ''));
                    if ($val !== '') {
                        $items[] = $val;
                    }
                }
                foreach ($extraMap[$key] as $extraItem) {
                    if ($extraItem !== '') {
                        $items[] = $extraItem;
                    }
                }
                if (!empty($items)) {
                    $track['courses'] = array_values(array_unique($items));
                }
            }
        } catch (PDOException $e) {
            error_log("Enrollment course fetch warning ({$key}): " . $e->getMessage());
        }
    }
    unset($track);

    return $tracks;
}

/**
 * Fetch Registrar / Academy contact details for receipts and instructions.
 *
 * @return array{org_name: string, org_address: string, org_email: string, org_contact_number_globe: string, org_contact_number_smart: string}
 */
function edtec_get_registrar_contact(?PDO $pdo): array
{
    $defaults = [
        'org_name'                 => 'ExpertDev and TechEd Channels (EDTEC) Academy Inc.',
        'org_address'              => 'RVM Farmview, Sitio Caburas, Zone 1, Mambulo Nuevo, Libmanan, Camarines Sur, Region 5, Philippines, 4407',
        'org_email'                => 'edtec2025@gmail.com',
        'org_contact_number_globe' => '09175183081',
        'org_contact_number_smart' => '09985531732',
    ];

    if (!$pdo instanceof PDO) {
        return $defaults;
    }

    try {
        $stmt = $pdo->query("SELECT * FROM cms_contact_page ORDER BY org_id ASC LIMIT 1");
        $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;
        if (is_array($row)) {
            foreach ($defaults as $k => $fallback) {
                $val = trim((string) ($row[$k] ?? ''));
                if ($val !== '') {
                    $defaults[$k] = $val;
                }
            }
        }
    } catch (PDOException $e) {
        error_log("Enrollment registrar contact warning: " . $e->getMessage());
    }

    return $defaults;
}

/**
 * Entry requirements catalog matching academic-rules.php.
 *
 * @return array<string, string[]>
 */
function edtec_get_requirement_catalog(): array
{
    return [
        'freshman' => [
            'Passed Entrance Examination (or scheduled for assessment)',
            'Duly accomplished Application for Admission Form (2 copies upon physical filing)',
            'Original Form 138 (High School Report Card, General Average >= 80%)',
            'Photocopy of High School Diploma',
            'Certificate of Good Moral Character',
            'Two (2) pcs. 2x2 colored ID pictures with white background & name tag',
            'One (1) pc. 1x1 colored ID picture with white background',
            'Photocopy of PSA / NSO Birth Certificate',
        ],
        'transferee' => [
            'Passed Entrance Examination (or scheduled for assessment)',
            'Duly accomplished Application for Admission Form (2 copies upon physical filing)',
            'Official Transcript of Records (TOR)',
            'Certificate of Good Moral Character',
            'Two (2) pcs. 1x1 colored ID pictures with white background & name tag',
            'One (1) pc. 1x1 colored ID picture with white background',
            'Honorable Dismissal / Transfer Credential',
            'Photocopy of PSA / NSO Birth Certificate',
        ],
        're_admission' => [
            'Settled all outstanding back accounts with the Treasurer\'s Office',
            'Duly accomplished Clearance Form from the Office of the Registrar',
            'Updated ID Picture / Re-Admission Request Confirmation',
        ],
    ];
}

function edtec_applicant_type_label(string $type): string
{
    return match ($type) {
        'freshman'     => 'Freshman',
        'transferee'   => 'Transferee',
        're_admission' => 'Re-Admission',
        default        => ucfirst($type),
    };
}

function edtec_format_full_name(array $row): string
{
    $parts = [
        trim((string) ($row['first_name'] ?? '')),
        trim((string) ($row['middle_name'] ?? '')),
        trim((string) ($row['last_name'] ?? '')),
        trim((string) ($row['suffix'] ?? '')),
    ];
    return trim(implode(' ', array_filter($parts, static fn(string $p): bool => $p !== '')));
}

function edtec_format_full_address(array $row): string
{
    $parts = [
        trim((string) ($row['street_address'] ?? '')),
        trim((string) ($row['barangay'] ?? '')),
        trim((string) ($row['city_municipality'] ?? '')),
        trim((string) ($row['province'] ?? '')),
        trim((string) ($row['zip_code'] ?? '')),
    ];
    return implode(', ', array_filter($parts, static fn(string $p): bool => $p !== ''));
}

function edtec_generate_reference_no(PDO $pdo): string
{
    $year = date('Y');
    for ($i = 0; $i < 10; $i++) {
        $code = 'ENR-' . $year . '-' . strtoupper(bin2hex(random_bytes(3)));
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM student_enrollments WHERE reference_no = ?');
        $stmt->execute([$code]);
        if ((int) $stmt->fetchColumn() === 0) {
            return $code;
        }
    }
    return 'ENR-' . $year . '-' . strtoupper(bin2hex(random_bytes(4)));
}

function edtec_generate_receipt_no(PDO $pdo): string
{
    $year = date('Y');
    for ($i = 0; $i < 10; $i++) {
        $code = 'REG-' . $year . '-' . strtoupper(bin2hex(random_bytes(3)));
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM student_enrollments WHERE receipt_no = ?');
        $stmt->execute([$code]);
        if ((int) $stmt->fetchColumn() === 0) {
            return $code;
        }
    }
    return 'REG-' . $year . '-' . strtoupper(bin2hex(random_bytes(4)));
}

/**
 * Validate and store optional supporting enrollment document upload.
 *
 * @return array{ok: bool, path?: string, error?: string}
 */
function edtec_store_enrollment_document(array $file, string $projectRoot): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => ''];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Failed to upload supporting document. Please try again.'];
    }

    $maxBytes = 5 * 1024 * 1024;
    if ((int) ($file['size'] ?? 0) > $maxBytes) {
        return ['ok' => false, 'error' => 'Supporting document must not exceed 5 MB.'];
    }

    $tmpPath = (string) ($file['tmp_name'] ?? '');
    if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
        return ['ok' => false, 'error' => 'Invalid file upload submission.'];
    }

    $allowedMimes = [
        'image/jpeg'      => 'jpg',
        'image/png'       => 'png',
        'image/webp'      => 'webp',
        'application/pdf' => 'pdf',
    ];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? (string) finfo_file($finfo, $tmpPath) : '';
    if ($finfo) {
        finfo_close($finfo);
    }

    if (!isset($allowedMimes[$mime])) {
        return ['ok' => false, 'error' => 'Supporting document must be a JPG, PNG, WebP image or PDF file.'];
    }

    $uploadDir = rtrim($projectRoot, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'enrollments';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        return ['ok' => false, 'error' => 'Server upload folder is unavailable.'];
    }

    $ext = $allowedMimes[$mime];
    $fileName = 'doc_' . date('Ymd') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $destPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        return ['ok' => false, 'error' => 'Could not save uploaded document.'];
    }

    return ['ok' => true, 'path' => 'uploads/enrollments/' . $fileName];
}

/**
 * Build public base URL for links inside transactional notifications.
 */
function edtec_build_public_url(string $relativePath): string
{
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443);
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '/');
    $scriptDir = preg_replace('#/admin$#', '', str_replace('\\', '/', $scriptDir)) ?? '';
    $base = rtrim($scriptDir, '/');
    return "{$scheme}://{$host}{$base}/" . ltrim($relativePath, '/');
}

/**
 * Send confirmation, approval receipt, or deferral missing-requirements email to student.
 *
 * @return array{success: bool, messageId?: string, error?: string}
 */
function edtec_send_enrollment_email(array $enrollment, array $orgContact, string $eventType, string $statusUrl): array
{
    $recipientEmail = trim((string) ($enrollment['email'] ?? ''));
    if (!filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'error' => 'Invalid student email address.'];
    }

    $studentName = edtec_format_full_name($enrollment);
    $safeName    = htmlspecialchars($studentName, ENT_QUOTES, 'UTF-8');
    $safeRef     = htmlspecialchars((string) ($enrollment['reference_no'] ?? ''), ENT_QUOTES, 'UTF-8');
    $safeCourse  = htmlspecialchars((string) ($enrollment['course_name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $safeProgram = htmlspecialchars((string) ($enrollment['program_category'] ?? ''), ENT_QUOTES, 'UTF-8');
    $safeOrg     = htmlspecialchars((string) ($orgContact['org_name'] ?? 'EDTEC Academy Inc.'), ENT_QUOTES, 'UTF-8');
    $safeAddress = htmlspecialchars((string) ($orgContact['org_address'] ?? ''), ENT_QUOTES, 'UTF-8');
    $safeUrl     = htmlspecialchars($statusUrl, ENT_QUOTES, 'UTF-8');
    $globe       = htmlspecialchars((string) ($orgContact['org_contact_number_globe'] ?? ''), ENT_QUOTES, 'UTF-8');
    $smart       = htmlspecialchars((string) ($orgContact['org_contact_number_smart'] ?? ''), ENT_QUOTES, 'UTF-8');

    if ($eventType === 'approved') {
        $receiptNo = htmlspecialchars((string) ($enrollment['receipt_no'] ?? ''), ENT_QUOTES, 'UTF-8');
        $units     = number_format((float) ($enrollment['total_units'] ?? 0), 2);
        $perUnit   = number_format((float) ($enrollment['tuition_per_unit'] ?? 150), 2);
        $tuition   = number_format((float) ($enrollment['total_units'] ?? 0) * (float) ($enrollment['tuition_per_unit'] ?? 150), 2);
        $misc      = number_format((float) ($enrollment['misc_fee'] ?? 1200), 2);
        $totalNum  = (float) ($enrollment['total_amount'] ?? 0);
        $total     = number_format($totalNum, 2);
        $p20       = number_format($totalNum * 0.20, 2);
        $p40       = number_format($totalNum * 0.40, 2);
        $notes     = nl2br(htmlspecialchars((string) ($enrollment['payment_instructions'] ?? 'Please proceed to the Office of the Registrar for over-the-counter payment.'), ENT_QUOTES, 'UTF-8'));

        $subject = "Enrollment Approved — Official Payment Receipt ({$enrollment['receipt_no']})";
        $htmlContent = "
        <div style='font-family:Arial,Helvetica,sans-serif;background:#f8fafc;padding:24px;color:#0f172a;'>
          <div style='max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;'>
            <div style='background:#0f172a;color:#ffffff;padding:20px 24px;'>
              <h2 style='margin:0;font-size:18px;'>{$safeOrg}</h2>
              <p style='margin:4px 0 0;font-size:13px;color:#cbd5e1;'>Official Enrollment Assessment &amp; Payment Receipt</p>
            </div>
            <div style='padding:24px;'>
              <p style='margin:0 0 12px;'>Hello <strong>{$safeName}</strong>,</p>
              <p style='margin:0 0 16px;color:#475569;'>Your enrollment application for <strong>{$safeCourse}</strong> ({$safeProgram}) has been <strong>APPROVED</strong>.</p>
              <div style='background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:14px 16px;margin-bottom:18px;'>
                <div style='font-size:12px;color:#15803d;font-weight:700;'>RECEIPT NO: {$receiptNo} &nbsp;|&nbsp; REF NO: {$safeRef}</div>
                <div style='font-size:20px;font-weight:800;color:#166534;margin-top:6px;'>Total Assessed Fee: PHP {$total}</div>
              </div>
              <table width='100%' cellspacing='0' cellpadding='6' style='border-collapse:collapse;font-size:13px;margin-bottom:16px;'>
                <tr style='border-bottom:1px solid #e2e8f0;'><td>Tuition ({$units} units &times; PHP {$perUnit})</td><td align='right'><strong>PHP {$tuition}</strong></td></tr>
                <tr style='border-bottom:1px solid #e2e8f0;'><td>Miscellaneous Fee</td><td align='right'><strong>PHP {$misc}</strong></td></tr>
                <tr style='background:#f8fafc;'><td><strong>Total Amount Payable</strong></td><td align='right'><strong>PHP {$total}</strong></td></tr>
              </table>
              <p style='margin:0 0 6px;font-size:13px;'><strong>Installment Schedule:</strong> Prelim (20%): PHP {$p20} | Midterm (20%): PHP {$p20} | Final (20%): PHP {$p20} | Post Assessment (40%): PHP {$p40}</p>
              <div style='background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:14px 16px;margin:16px 0;'>
                <div style='font-weight:700;color:#92400e;margin-bottom:4px;'>Payment Method: Over the Counter — Office of the Registrar</div>
                <div style='font-size:13px;color:#78350f;'>{$notes}</div>
                <div style='font-size:12px;color:#78350f;margin-top:8px;'><strong>Registrar Office:</strong> {$safeAddress}<br>Globe: {$globe} | Smart: {$smart}</div>
              </div>
              <p style='margin:16px 0 0;'><a href='{$safeUrl}' style='display:inline-block;padding:10px 18px;background:#4f46e5;color:#ffffff;text-decoration:none;border-radius:8px;font-weight:600;'>View &amp; Print Official Receipt</a></p>
            </div>
          </div>
        </div>";

        $textContent = "Enrollment Approved!\nReceipt No: {$enrollment['receipt_no']}\nReference No: {$enrollment['reference_no']}\n"
            . "Student: {$studentName}\nCourse: {$enrollment['course_name']}\nTotal Assessed: PHP {$total}\n"
            . "Payment Method: Over the Counter at the Office of the Registrar ({$orgContact['org_address']})\n"
            . "View/Print Receipt: {$statusUrl}\n";
    } elseif ($eventType === 'deferred') {
        $missing = json_decode((string) ($enrollment['missing_requirements'] ?? '[]'), true);
        $missingHtml = '';
        $missingText = '';
        if (is_array($missing) && !empty($missing)) {
            $missingHtml .= '<ul style="margin:8px 0 0;padding-left:18px;">';
            foreach ($missing as $item) {
                $missingHtml .= '<li style="margin-bottom:4px;">' . htmlspecialchars((string) $item, ENT_QUOTES, 'UTF-8') . '</li>';
                $missingText .= ' - ' . (string) $item . "\n";
            }
            $missingHtml .= '</ul>';
        }
        $reason = nl2br(htmlspecialchars((string) ($enrollment['deferral_reason'] ?? 'Please provide the required admission documents.'), ENT_QUOTES, 'UTF-8'));

        $subject = "Action Required: Enrollment Application Deferred ({$enrollment['reference_no']})";
        $htmlContent = "
        <div style='font-family:Arial,Helvetica,sans-serif;background:#f8fafc;padding:24px;color:#0f172a;'>
          <div style='max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;'>
            <div style='background:#9a3412;color:#ffffff;padding:20px 24px;'>
              <h2 style='margin:0;font-size:18px;'>{$safeOrg}</h2>
              <p style='margin:4px 0 0;font-size:13px;color:#ffedd5;'>Enrollment Application Status: Deferred — Requirements Needed</p>
            </div>
            <div style='padding:24px;'>
              <p style='margin:0 0 12px;'>Hello <strong>{$safeName}</strong>,</p>
              <p style='margin:0 0 16px;color:#475569;'>Your application (Ref: <strong>{$safeRef}</strong>) for <strong>{$safeCourse}</strong> has been <strong>DEFERRED</strong> pending submission of the required details/documents below:</p>
              <div style='background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;padding:14px 16px;margin-bottom:16px;color:#9a3412;'>
                <strong>Required Details / Missing Requirements:</strong>
                {$missingHtml}
                <p style='margin:10px 0 0;font-size:13px;'>{$reason}</p>
              </div>
              <p style='font-size:13px;color:#475569;'>You may upload supporting files online or present the physical documents at the Office of the Registrar ({$safeAddress}).</p>
              <p style='margin:16px 0 0;'><a href='{$safeUrl}' style='display:inline-block;padding:10px 18px;background:#ea580c;color:#ffffff;text-decoration:none;border-radius:8px;font-weight:600;'>View Missing Requirements &amp; Resubmit</a></p>
            </div>
          </div>
        </div>";

        $textContent = "Enrollment Application Deferred (Ref: {$enrollment['reference_no']})\n"
            . "Hello {$studentName},\n\nYour application for {$enrollment['course_name']} requires the following:\n"
            . $missingText . "\nNotes: {$enrollment['deferral_reason']}\nView/Resubmit: {$statusUrl}\n";
    } else {
        $subject = "Enrollment Application Received ({$enrollment['reference_no']})";
        $htmlContent = "
        <div style='font-family:Arial,Helvetica,sans-serif;background:#f8fafc;padding:24px;color:#0f172a;'>
          <div style='max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;'>
            <div style='background:#0f172a;color:#ffffff;padding:20px 24px;'>
              <h2 style='margin:0;font-size:18px;'>{$safeOrg}</h2>
              <p style='margin:4px 0 0;font-size:13px;color:#cbd5e1;'>Enrollment Application Confirmation</p>
            </div>
            <div style='padding:24px;'>
              <p style='margin:0 0 12px;'>Hello <strong>{$safeName}</strong>,</p>
              <p style='margin:0 0 16px;color:#475569;'>Thank you for submitting your enrollment application for <strong>{$safeCourse}</strong> ({$safeProgram}).</p>
              <div style='background:#eef2ff;border:1px solid #c7d2fe;border-radius:10px;padding:14px 16px;margin-bottom:16px;'>
                <div style='font-size:12px;color:#4f46e5;font-weight:700;'>YOUR ENROLLMENT REFERENCE NUMBER</div>
                <div style='font-size:22px;font-weight:800;color:#312e81;margin-top:4px;'>{$safeRef}</div>
              </div>
              <p style='font-size:13px;color:#475569;'>The Office of the Registrar will review your credentials. Keep your Reference Number to check your status or print your official over-the-counter payment receipt once approved.</p>
              <p style='margin:16px 0 0;'><a href='{$safeUrl}' style='display:inline-block;padding:10px 18px;background:#4f46e5;color:#ffffff;text-decoration:none;border-radius:8px;font-weight:600;'>Check Enrollment Status</a></p>
            </div>
          </div>
        </div>";

        $textContent = "Enrollment Application Received\nReference No: {$enrollment['reference_no']}\n"
            . "Student: {$studentName}\nCourse: {$enrollment['course_name']}\nTrack Status: {$statusUrl}\n";
    }

    return BrevoMailer::sendTransactionalEmail(
        $recipientEmail,
        $studentName,
        $subject,
        $htmlContent,
        $textContent,
        ['enrollment-' . $eventType]
    );
}
