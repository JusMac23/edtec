<style>
    /* CMS ENROLLEES MANAGEMENT STYLES */
    .enr-kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 0.9rem; margin-bottom: 1.25rem; }
    .enr-kpi-card { background: var(--bg-subtle); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 0.9rem 1.1rem; display: flex; flex-direction: column; gap: 0.25rem; }
    .enr-kpi-card span { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); }
    .enr-kpi-card strong { font-size: 1.5rem; font-weight: 800; color: var(--text-dark); }

    .enr-toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.85rem; margin-bottom: 1.15rem; }
    .enr-toolbar .search-box { position: relative; display: flex; align-items: center; min-width: 260px; }
    .enr-toolbar .search-box input { width: 100%; padding: 0.625rem 0.9rem 0.625rem 2.25rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); font-family: inherit; font-size: 0.875rem; color: var(--text-dark); background: var(--bg-card); transition: var(--transition); }
    .enr-toolbar .search-box input:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.16); }
    .enr-toolbar .search-box .search-icon { position: absolute; left: 0.75rem; color: var(--text-muted); font-size: 1.125rem; pointer-events: none; }
    #manage-enrollments .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; gap: 1rem; flex-wrap: wrap; }
    #manage-enrollments .section-header h2 { font-size: 1.5rem; font-weight: 700; color: var(--text-dark); margin: 0; }
    #manage-enrollments .icon-btn.action-accent-btn { display: inline-flex; align-items: center; gap: 0.5rem; background-color: var(--primary-color); color: #ffffff; border: none; border-radius: var(--radius-sm); padding: 0.625rem 1.125rem; font-size: 0.875rem; font-weight: 600; cursor: pointer; text-decoration: none; transition: var(--transition); box-shadow: var(--shadow-sm); }
    #manage-enrollments .icon-btn.action-accent-btn:hover { background-color: var(--primary-hover); box-shadow: var(--shadow-md); transform: translateY(-1px); }
    .enr-filter-pills { display: flex; flex-wrap: wrap; gap: 0.45rem; }
    .enr-filter-btn { padding: 0.45rem 0.9rem; border: 1px solid var(--border-color); border-radius: 9999px; background: var(--bg-card); color: var(--text-medium); font-size: 0.82rem; font-weight: 600; cursor: pointer; transition: var(--transition); }
    .enr-filter-btn:hover { border-color: var(--primary-color); color: var(--primary-color); }
    .enr-filter-btn.active { background: var(--primary-color); color: #ffffff; border-color: var(--primary-color); }

    .enr-status-pill { display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.25rem 0.65rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; border: 1px solid transparent; }
    .enr-status-pending { background: var(--primary-light); color: var(--primary-color); border-color: rgba(79, 70, 229, 0.25); }
    .enr-status-approved { background: rgba(16, 185, 129, 0.14); color: #059669; border-color: rgba(16, 185, 129, 0.3); }
    .enr-status-deferred { background: rgba(234, 88, 12, 0.14); color: #c2410c; border-color: rgba(234, 88, 12, 0.3); }
    html[data-theme="dark"] .enr-status-pending { color: #a5b4fc; }
    html[data-theme="dark"] .enr-status-approved { color: #6ee7b7; }
    html[data-theme="dark"] .enr-status-deferred { color: #fdba74; }

    .enr-approve-btn:hover { border-color: #10b981 !important; color: #059669 !important; background-color: rgba(16, 185, 129, 0.12) !important; }
    .enr-defer-btn:hover { border-color: #f59e0b !important; color: #d97706 !important; background-color: rgba(245, 158, 11, 0.12) !important; }
    .enr-view-btn:hover, .enr-receipt-btn:hover { border-color: var(--primary-color) !important; color: var(--primary-color) !important; background-color: var(--primary-light) !important; }
    html[data-theme="dark"] .enr-approve-btn:hover { color: #6ee7b7 !important; }
    html[data-theme="dark"] .enr-defer-btn:hover { color: #fcd34d !important; }
    html[data-theme="dark"] .enr-view-btn:hover, html[data-theme="dark"] .enr-receipt-btn:hover { color: #a5b4fc !important; }

    .enr-modal-overlay { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(5px); display: flex; align-items: center; justify-content: center; padding: 1rem; z-index: 99999; opacity: 0; visibility: hidden; transition: all 0.25s ease; }
    .enr-modal-overlay.active { opacity: 1; visibility: visible; }
    html[data-theme="dark"] .enr-modal-overlay { background: rgba(2, 6, 23, 0.78); }
    .enr-modal-card { width: 100%; max-width: 720px; max-height: 90vh; background: var(--bg-card); color: var(--text-dark); border: 1px solid var(--border-color); border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); display: flex; flex-direction: column; overflow: hidden; transform: scale(0.96); transition: transform 0.25s ease; }
    .enr-modal-overlay.active .enr-modal-card { transform: scale(1); }
    .enr-modal-header { display: flex; justify-content: space-between; align-items: center; padding: 1.15rem 1.5rem; border-bottom: 1px solid var(--border-color); }
    .enr-modal-header h3 { margin: 0; font-size: 1.1rem; font-weight: 700; color: var(--text-dark); }
    .enr-modal-body { padding: 1.4rem 1.5rem; overflow-y: auto; display: flex; flex-direction: column; gap: 1.1rem; }

    .enr-detail-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 0.75rem; }
    .enr-detail-item { padding: 0.7rem 0.85rem; border-radius: 8px; background: var(--bg-subtle); border: 1px solid var(--border-color); }
    .enr-detail-item small { display: block; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 0.2rem; }
    .enr-detail-item strong { font-size: 0.88rem; color: var(--text-dark); word-break: break-word; }

    .enr-calc-preview { padding: 1rem 1.15rem; border-radius: 10px; background: var(--primary-light); border: 1px solid rgba(79, 70, 229, 0.25); display: flex; flex-direction: column; gap: 0.35rem; font-size: 0.88rem; }
    .enr-calc-preview .enr-calc-total { font-size: 1.12rem; font-weight: 800; color: var(--primary-color); }
    html[data-theme="dark"] .enr-calc-preview .enr-calc-total { color: #a5b4fc; }

    .enr-req-list { display: grid; grid-template-columns: 1fr; gap: 0.5rem; }
    .enr-req-opt { display: flex; align-items: flex-start; gap: 0.6rem; padding: 0.6rem 0.75rem; border-radius: 8px; background: var(--bg-subtle); border: 1px solid var(--border-color); font-size: 0.84rem; cursor: pointer; }
    .enr-req-opt input { width: 16px; height: 16px; margin-top: 2px; accent-color: var(--primary-color); flex-shrink: 0; }
    .enr-req-opt .enr-missing-tag { margin-left: auto; font-size: 0.7rem; font-weight: 700; color: #d97706; background: rgba(245, 158, 11, 0.14); padding: 0.15rem 0.45rem; border-radius: 9999px; white-space: nowrap; }
</style>

<section id="manage-enrollments" class="dashboard-section">
    <div class="section-header">
        <h2>Student Enrollment Applications</h2>
        <a href="../enroll.php" target="_blank" class="icon-btn action-accent-btn" style="text-decoration:none;">
            <span class="material-symbols-outlined" style="font-size:18px;">open_in_new</span>
            <span class="text-btn">Open Enrollment Form</span>
        </a>
    </div>

    <div class="enr-kpi-grid">
        <div class="enr-kpi-card">
            <span>Total Applications</span>
            <strong><?= (int) $enrollmentCounts['all'] ?></strong>
        </div>
        <div class="enr-kpi-card">
            <span>Pending Review</span>
            <strong style="color:var(--primary-color);"><?= (int) $enrollmentCounts['pending'] ?></strong>
        </div>
        <div class="enr-kpi-card">
            <span>Approved (Receipts Issued)</span>
            <strong style="color:#10b981;"><?= (int) $enrollmentCounts['approved'] ?></strong>
        </div>
        <div class="enr-kpi-card">
            <span>Deferred</span>
            <strong style="color:#f59e0b;"><?= (int) $enrollmentCounts['deferred'] ?></strong>
        </div>
    </div>

    <div class="enr-toolbar">
        <div class="enr-filter-pills" id="enrFilterPills">
            <button type="button" class="enr-filter-btn active" data-status="all">All (<?= (int) $enrollmentCounts['all'] ?>)</button>
            <button type="button" class="enr-filter-btn" data-status="pending">Pending (<?= (int) $enrollmentCounts['pending'] ?>)</button>
            <button type="button" class="enr-filter-btn" data-status="approved">Approved (<?= (int) $enrollmentCounts['approved'] ?>)</button>
            <button type="button" class="enr-filter-btn" data-status="deferred">Deferred (<?= (int) $enrollmentCounts['deferred'] ?>)</button>
        </div>

        <div class="search-box">
            <span class="material-symbols-outlined search-icon">search</span>
            <input type="text" id="enrSearchInput" placeholder="Search reference, student, course..." autocomplete="off">
        </div>
    </div>

    <div class="cms-table-card">
        <div class="cms-card-heading">Prospective Enrollees Directory</div>
        <div class="table-responsive-wrapper">
            <table class="cms-table" id="enrollmentsTable">
                <thead>
                    <tr>
                        <th>Reference / Receipt</th>
                        <th>Student Name</th>
                        <th>Course Applied</th>
                        <th>Contact</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th style="text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($enrollmentsList)): ?>
                        <tr class="enr-static-empty">
                            <td colspan="7" style="text-align:center;color:var(--text-muted);padding:40px 20px;">
                                <span class="material-symbols-outlined" style="font-size:46px;opacity:0.5;display:block;margin-bottom:8px;">how_to_reg</span>
                                No student enrollment applications have been submitted yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($enrollmentsList as $enr):
                            $fullName = edtec_format_full_name($enr);
                            $fullAddress = edtec_format_full_address($enr);
                            $st = (string) ($enr['status'] ?? 'pending');
                            $typeLabel = edtec_applicant_type_label((string) ($enr['applicant_type'] ?? 'freshman'));
                            $submittedReqs = json_decode((string) ($enr['submitted_requirements'] ?? '[]'), true);
                            if (!is_array($submittedReqs)) $submittedReqs = [];
                            $missingReqs = json_decode((string) ($enr['missing_requirements'] ?? '[]'), true);
                            if (!is_array($missingReqs)) $missingReqs = [];

                            $payloadJson = htmlspecialchars(json_encode([
                                'id'                     => (int) $enr['id'],
                                'reference_no'           => (string) $enr['reference_no'],
                                'receipt_no'             => (string) ($enr['receipt_no'] ?? ''),
                                'program_category'       => (string) $enr['program_category'],
                                'course_name'            => (string) $enr['course_name'],
                                'applicant_type'         => (string) $enr['applicant_type'],
                                'applicant_type_label'   => $typeLabel,
                                'preferred_schedule'     => (string) $enr['preferred_schedule'],
                                'full_name'              => $fullName,
                                'date_of_birth'          => (string) $enr['date_of_birth'],
                                'sex'                    => (string) $enr['sex'],
                                'civil_status'           => (string) $enr['civil_status'],
                                'nationality'            => (string) $enr['nationality'],
                                'place_of_birth'         => (string) $enr['place_of_birth'],
                                'email'                  => (string) $enr['email'],
                                'contact_number'         => (string) $enr['contact_number'],
                                'facebook_profile'       => (string) ($enr['facebook_profile'] ?? ''),
                                'full_address'           => $fullAddress,
                                'guardian_name'          => (string) $enr['guardian_name'],
                                'guardian_relationship'  => (string) $enr['guardian_relationship'],
                                'guardian_contact'       => (string) $enr['guardian_contact'],
                                'last_school_attended'   => (string) $enr['last_school_attended'],
                                'school_address'         => (string) ($enr['school_address'] ?? ''),
                                'highest_attainment'     => (string) $enr['highest_attainment'],
                                'year_graduated'         => (string) $enr['year_graduated'],
                                'general_average'        => (string) ($enr['general_average'] ?? ''),
                                'lrn'                    => (string) ($enr['lrn'] ?? ''),
                                'submitted_requirements' => $submittedReqs,
                                'missing_requirements'   => $missingReqs,
                                'student_notes'          => (string) ($enr['student_notes'] ?? ''),
                                'supporting_document'    => (string) ($enr['supporting_document'] ?? ''),
                                'status'                 => $st,
                                'total_units'            => (float) ($enr['total_units'] ?? 0),
                                'tuition_per_unit'       => (float) ($enr['tuition_per_unit'] ?? 150),
                                'misc_fee'               => (float) ($enr['misc_fee'] ?? 1200),
                                'total_amount'           => (float) ($enr['total_amount'] ?? 0),
                                'payment_instructions'   => (string) ($enr['payment_instructions'] ?? ''),
                                'deferral_reason'        => (string) ($enr['deferral_reason'] ?? ''),
                                'created_at'             => !empty($enr['created_at']) ? date('M d, Y h:i A', strtotime((string) $enr['created_at'])) : '',
                            ], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                        ?>
                            <tr class="enr-row" data-status="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" data-payload="<?= $payloadJson ?>">
                                <td>
                                    <strong style="color:var(--text-dark);"><?= htmlspecialchars((string) $enr['reference_no'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <?php if (!empty($enr['receipt_no'])): ?>
                                        <div style="font-size:0.76rem;color:#10b981;font-weight:700;">Receipt: <?= htmlspecialchars((string) $enr['receipt_no'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="font-weight:600;color:var(--text-dark);"><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></div>
                                    <div style="font-size:0.78rem;color:var(--text-muted);"><?= htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td>
                                    <div style="font-weight:600;color:var(--text-dark);"><?= htmlspecialchars((string) $enr['course_name'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <div style="font-size:0.78rem;color:var(--text-muted);"><?= htmlspecialchars((string) $enr['program_category'], ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td>
                                    <div style="font-size:0.84rem;color:var(--text-medium);"><?= htmlspecialchars((string) $enr['email'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <div style="font-size:0.78rem;color:var(--text-muted);"><?= htmlspecialchars((string) $enr['contact_number'], ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td style="font-size:0.82rem;color:var(--text-muted);">
                                    <?= !empty($enr['created_at']) ? date('M d, Y', strtotime((string) $enr['created_at'])) : '' ?>
                                </td>
                                <td>
                                    <span class="enr-status-pill enr-status-<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars(ucfirst($st), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-container" style="justify-content:center;">
                                        <button type="button" class="action-ui-btn enr-view-btn" title="View Complete Details" aria-label="View Details">
                                            <span class="material-symbols-outlined">visibility</span>
                                        </button>
                                        <button type="button" class="action-ui-btn enr-approve-btn" title="Approve &amp; Issue Registrar Receipt" aria-label="Approve Enrollee">
                                            <span class="material-symbols-outlined">check_circle</span>
                                        </button>
                                        <button type="button" class="action-ui-btn enr-defer-btn" title="Defer &amp; Request Missing Requirements" aria-label="Defer Enrollee">
                                            <span class="material-symbols-outlined">assignment_late</span>
                                        </button>
                                        <?php if ($st === 'approved'): ?>
                                            <a href="../enroll-status.php?ref=<?= urlencode((string) $enr['reference_no']) ?>" target="_blank" class="action-ui-btn enr-receipt-btn" title="Open Printable Official Receipt" aria-label="View Official Receipt">
                                                <span class="material-symbols-outlined">receipt_long</span>
                                            </a>
                                        <?php endif; ?>
                                        <form action="dashboard.php?tab=manage-enrollments" method="POST" style="display:inline;" onsubmit="return confirm('Delete this enrollment application permanently?');">
                                            <input type="hidden" name="action" value="delete_enrollment_cms">
                                            <input type="hidden" name="enrollment_id" value="<?= (int) $enr['id'] ?>">
                                            <button type="submit" class="action-ui-btn delete-trigger-btn" title="Delete Application" aria-label="Delete Application">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- View Full Student Details Modal -->
<div class="enr-modal-overlay" id="enrViewModal">
    <div class="enr-modal-card">
        <div class="enr-modal-header">
            <h3 id="enrViewTitle">Applicant Full Details</h3>
            <button type="button" class="user-modal-close-btn" id="enrViewCloseBtn" aria-label="Close Modal">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="enr-modal-body" id="enrViewBody"></div>
    </div>
</div>

<!-- Approve & Generate Over-the-Counter Registrar Receipt Modal -->
<div class="enr-modal-overlay" id="enrApproveModal">
    <div class="enr-modal-card" style="max-width: 580px;">
        <div class="enr-modal-header">
            <h3>Approve Enrollment &amp; Generate Receipt</h3>
            <button type="button" class="user-modal-close-btn" id="enrApproveCloseBtn" aria-label="Close Modal">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form action="dashboard.php?tab=manage-enrollments" method="POST" class="enr-modal-body" id="enrApproveForm">
            <input type="hidden" name="action" value="approve_enrollment_cms">
            <input type="hidden" name="enrollment_id" id="approveEnrollmentId" value="">

            <div class="enr-detail-item">
                <small>Approving Student &amp; Course</small>
                <strong id="approveStudentSummary">-</strong>
            </div>

            <div class="form-row-2col">
                <div class="form-group">
                    <label for="approveUnits">Assessed Units</label>
                    <input type="number" step="0.5" min="0" id="approveUnits" name="total_units" value="18" required>
                </div>
                <div class="form-group">
                    <label for="approvePerUnit">Tuition Rate / Unit (PHP)</label>
                    <input type="number" step="0.01" min="0" id="approvePerUnit" name="tuition_per_unit" value="150.00" required>
                </div>
            </div>

            <div class="form-group">
                <label for="approveMiscFee">Miscellaneous Fee (PHP)</label>
                <input type="number" step="0.01" min="0" id="approveMiscFee" name="misc_fee" value="1200.00" required>
            </div>

            <div class="enr-calc-preview">
                <div class="enr-calc-total">Total Assessed Payable: PHP <span id="approveTotalPreview">3,900.00</span></div>
                <div id="approveBreakdownPreview" style="color:var(--text-medium);">Prelim (20%): PHP 780.00 &bull; Midterm (20%): PHP 780.00 &bull; Final (20%): PHP 780.00 &bull; Post Assessment (40%): PHP 1,560.00</div>
            </div>

            <div class="form-group">
                <label for="approvePaymentInstructions">Registrar Over-the-Counter Payment Instructions</label>
                <textarea id="approvePaymentInstructions" name="payment_instructions" rows="3" required>Please settle your assessed enrollment fees over the counter at the Office of the Registrar. Present this Official Receipt / Reference Number upon payment.</textarea>
            </div>

            <div class="user-modal-footer">
                <button type="button" class="modal-cancel-btn" id="enrApproveCancelBtn">Cancel</button>
                <button type="submit" class="modal-submit-btn" style="background:#10b981;">Approve &amp; Issue Receipt</button>
            </div>
        </form>
    </div>
</div>

<!-- Defer & Inform Student of Missing Requirements Modal -->
<div class="enr-modal-overlay" id="enrDeferModal">
    <div class="enr-modal-card" style="max-width: 600px;">
        <div class="enr-modal-header">
            <h3>Defer Enrollment — Specify Required Details</h3>
            <button type="button" class="user-modal-close-btn" id="enrDeferCloseBtn" aria-label="Close Modal">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form action="dashboard.php?tab=manage-enrollments" method="POST" class="enr-modal-body" id="enrDeferForm">
            <input type="hidden" name="action" value="defer_enrollment_cms">
            <input type="hidden" name="enrollment_id" id="deferEnrollmentId" value="">

            <div class="enr-detail-item">
                <small>Deferring Applicant</small>
                <strong id="deferStudentSummary">-</strong>
            </div>

            <div class="form-group">
                <label>Select Missing / Required Requirements to Inform Student</label>
                <div class="enr-req-list" id="deferReqList"></div>
            </div>

            <div class="form-group">
                <label for="deferReasonInput">Registrar Remarks / Details Student Must Provide <span style="color:#ef4444;">*</span></label>
                <textarea id="deferReasonInput" name="deferral_reason" rows="3" required placeholder="Specify exact details or missing documents the student needs to provide..."></textarea>
            </div>

            <div class="user-modal-footer">
                <button type="button" class="modal-cancel-btn" id="enrDeferCancelBtn">Cancel</button>
                <button type="submit" class="modal-submit-btn" style="background:#ea580c;">Confirm Deferral &amp; Notify</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const reqCatalog = <?= json_encode($enrollmentReqCatalog, JSON_UNESCAPED_UNICODE) ?>;
        const section = document.getElementById('manage-enrollments');
        if (!section) return;

        // Move modals to body root so backdrop-filter covers full viewport
        ['enrViewModal', 'enrApproveModal', 'enrDeferModal'].forEach((id) => {
            const el = document.getElementById(id);
            if (el && el.parentNode !== document.body) {
                document.body.appendChild(el);
            }
        });

        const escapeHtml = (str) => String(str ?? '').replace(/[&<>"']/g, (m) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[m]);

        const bindModal = (overlayId, closeIds) => {
            const overlay = document.getElementById(overlayId);
            if (!overlay) return { open: () => {}, close: () => {} };
            const open = () => {
                overlay.classList.add('active');
                document.body.classList.add('modal-open');
            };
            const close = () => {
                overlay.classList.remove('active');
                if (!document.querySelector('.enr-modal-overlay.active, .user-modal-overlay.active, .article-modal-overlay.active')) {
                    document.body.classList.remove('modal-open');
                }
            };
            closeIds.forEach((id) => document.getElementById(id)?.addEventListener('click', close));
            overlay.addEventListener('click', (e) => { if (e.target === overlay) close(); });
            return { overlay, open, close };
        };

        const viewModal = bindModal('enrViewModal', ['enrViewCloseBtn']);
        const approveModal = bindModal('enrApproveModal', ['enrApproveCloseBtn', 'enrApproveCancelBtn']);
        const deferModal = bindModal('enrDeferModal', ['enrDeferCloseBtn', 'enrDeferCancelBtn']);

        // Search + Status Filter
        let currentStatusFilter = 'all';
        const filterBtns = section.querySelectorAll('.enr-filter-btn');
        const searchInput = document.getElementById('enrSearchInput');
        const rows = Array.from(section.querySelectorAll('#enrollmentsTable tbody tr.enr-row'));

        const applyFilters = () => {
            const q = (searchInput?.value || '').toLowerCase().trim();
            rows.forEach((row) => {
                const statusMatch = currentStatusFilter === 'all' || row.dataset.status === currentStatusFilter;
                const textMatch = !q || row.textContent.toLowerCase().includes(q);
                row.style.display = (statusMatch && textMatch) ? '' : 'none';
            });
        };

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                filterBtns.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                currentStatusFilter = btn.dataset.status || 'all';
                applyFilters();
            });
        });
        if (searchInput) searchInput.addEventListener('input', applyFilters);

        // Live Assessment Calculator inside Approve Modal
        const unitsEl = document.getElementById('approveUnits');
        const perUnitEl = document.getElementById('approvePerUnit');
        const miscEl = document.getElementById('approveMiscFee');
        const totalOutEl = document.getElementById('approveTotalPreview');
        const breakdownOutEl = document.getElementById('approveBreakdownPreview');

        const recalcAssessment = () => {
            const u = parseFloat(unitsEl?.value || '0') || 0;
            const p = parseFloat(perUnitEl?.value || '0') || 0;
            const m = parseFloat(miscEl?.value || '0') || 0;
            const tot = Math.max(0, (u * p) + m);
            const fmt = (n) => n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            if (totalOutEl) totalOutEl.textContent = fmt(tot);
            if (breakdownOutEl) {
                breakdownOutEl.textContent = `Prelim (20%): PHP ${fmt(tot * 0.2)} • Midterm (20%): PHP ${fmt(tot * 0.2)} • Final (20%): PHP ${fmt(tot * 0.2)} • Post Assessment (40%): PHP ${fmt(tot * 0.4)}`;
            }
        };
        [unitsEl, perUnitEl, miscEl].forEach((el) => el?.addEventListener('input', recalcAssessment));

        // Row Action Listeners (strictly scoped to #enrollmentsTable)
        rows.forEach((row) => {
            const getPayload = () => {
                try { return JSON.parse(row.dataset.payload || '{}'); } catch { return {}; }
            };

            row.querySelector('.enr-view-btn')?.addEventListener('click', () => {
                const d = getPayload();
                const titleEl = document.getElementById('enrViewTitle');
                const bodyEl = document.getElementById('enrViewBody');
                if (titleEl) titleEl.textContent = `${d.full_name} (${d.reference_no})`;
                if (!bodyEl) return;

                const reqHtml = Array.isArray(d.submitted_requirements) && d.submitted_requirements.length
                    ? `<ul style="margin:0.35rem 0 0 1.2rem;padding:0;">${d.submitted_requirements.map((r) => `<li>${escapeHtml(r)}</li>`).join('')}</ul>`
                    : '<span>None checked by applicant</span>';

                const docHtml = d.supporting_document
                    ? `<a href="../${escapeHtml(d.supporting_document)}" target="_blank" style="color:var(--primary-color);font-weight:700;">Open Uploaded Document</a>`
                    : '<span>No file uploaded</span>';

                bodyEl.innerHTML = `
                    <div class="enr-detail-grid">
                        <div class="enr-detail-item"><small>Program &amp; Course</small><strong>${escapeHtml(d.program_category)} — ${escapeHtml(d.course_name)}</strong></div>
                        <div class="enr-detail-item"><small>Applicant Type &amp; Schedule</small><strong>${escapeHtml(d.applicant_type_label)} (${escapeHtml(d.preferred_schedule)})</strong></div>
                        <div class="enr-detail-item"><small>Birth Date / Sex / Civil Status</small><strong>${escapeHtml(d.date_of_birth)} &bull; ${escapeHtml(d.sex)} &bull; ${escapeHtml(d.civil_status)}</strong></div>
                        <div class="enr-detail-item"><small>Nationality &amp; Birthplace</small><strong>${escapeHtml(d.nationality)} &bull; ${escapeHtml(d.place_of_birth)}</strong></div>
                        <div class="enr-detail-item"><small>Email &amp; Mobile</small><strong>${escapeHtml(d.email)}<br>${escapeHtml(d.contact_number)}</strong></div>
                        <div class="enr-detail-item"><small>Complete Address</small><strong>${escapeHtml(d.full_address)}</strong></div>
                        <div class="enr-detail-item"><small>Parent / Guardian</small><strong>${escapeHtml(d.guardian_name)} (${escapeHtml(d.guardian_relationship)})<br>${escapeHtml(d.guardian_contact)}</strong></div>
                        <div class="enr-detail-item"><small>Educational Background</small><strong>${escapeHtml(d.last_school_attended)} (${escapeHtml(d.year_graduated)})<br>${escapeHtml(d.highest_attainment)}${d.general_average ? ' • Avg: ' + escapeHtml(d.general_average) : ''}</strong></div>
                        <div class="enr-detail-item"><small>Supporting Document</small>${docHtml}</div>
                    </div>
                    <div class="enr-detail-item"><small>Declared Ready Requirements</small>${reqHtml}</div>
                    ${d.student_notes ? `<div class="enr-detail-item"><small>Student Notes</small><strong>${escapeHtml(d.student_notes)}</strong></div>` : ''}
                    ${d.status === 'approved' && d.receipt_no ? `<div class="enr-detail-item"><small>Approved Receipt (${escapeHtml(d.receipt_no)})</small><strong>Total Assessed: PHP ${Number(d.total_amount || 0).toLocaleString('en-US', { minimumFractionDigits: 2 })} — <a href="../enroll-status.php?ref=${encodeURIComponent(d.reference_no)}" target="_blank" style="color:var(--primary-color);">Print Official Receipt</a></strong></div>` : ''}
                    ${d.status === 'deferred' && d.deferral_reason ? `<div class="enr-detail-item"><small>Deferral Notice</small><strong>${escapeHtml(d.deferral_reason)}</strong></div>` : ''}
                `;
                viewModal.open();
            });

            row.querySelector('.enr-approve-btn')?.addEventListener('click', () => {
                const d = getPayload();
                document.getElementById('approveEnrollmentId').value = d.id || '';
                document.getElementById('approveStudentSummary').textContent = `${d.full_name} (${d.reference_no}) — ${d.course_name}`;
                if (unitsEl) unitsEl.value = d.total_units > 0 ? d.total_units : 18;
                if (perUnitEl) perUnitEl.value = d.tuition_per_unit > 0 ? d.tuition_per_unit : 150;
                if (miscEl) miscEl.value = d.misc_fee >= 0 && d.status === 'approved' ? d.misc_fee : 1200;
                const instrEl = document.getElementById('approvePaymentInstructions');
                if (instrEl && d.payment_instructions) instrEl.value = d.payment_instructions;
                recalcAssessment();
                approveModal.open();
            });

            row.querySelector('.enr-defer-btn')?.addEventListener('click', () => {
                const d = getPayload();
                document.getElementById('deferEnrollmentId').value = d.id || '';
                document.getElementById('deferStudentSummary').textContent = `${d.full_name} (${d.reference_no}) — ${d.applicant_type_label}`;
                const listEl = document.getElementById('deferReqList');
                const reasonEl = document.getElementById('deferReasonInput');
                const catalog = reqCatalog[d.applicant_type] || reqCatalog.freshman || [];
                const submitted = Array.isArray(d.submitted_requirements) ? d.submitted_requirements : [];
                const prevMissing = Array.isArray(d.missing_requirements) ? d.missing_requirements : [];

                if (listEl) {
                    listEl.innerHTML = '';
                    catalog.forEach((reqText) => {
                        const wasSubmitted = submitted.includes(reqText);
                        const shouldCheckMissing = prevMissing.length > 0 ? prevMissing.includes(reqText) : !wasSubmitted;
                        const label = document.createElement('label');
                        label.className = 'enr-req-opt';
                        label.innerHTML = `
                            <input type="checkbox" name="missing_requirements[]" value="${escapeHtml(reqText)}" ${shouldCheckMissing ? 'checked' : ''}>
                            <span>${escapeHtml(reqText)}</span>
                            ${!wasSubmitted ? '<span class="enr-missing-tag">Not checked by student</span>' : ''}
                        `;
                        listEl.appendChild(label);
                    });
                }
                if (reasonEl) {
                    reasonEl.value = d.deferral_reason || 'Please submit the checked missing admission requirements to the Office of the Registrar or upload them via your Enrollment Status page so we can process your approval.';
                }
                deferModal.open();
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                viewModal.close();
                approveModal.close();
                deferModal.close();
            }
        });
    });
</script>
