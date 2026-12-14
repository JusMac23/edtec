<?php
$enrInputClasses = "w-full py-[0.625rem] px-[0.875rem] border border-slate-200 dark:border-white/14 rounded-md font-sans text-sm text-slate-900 dark:text-slate-50 bg-white dark:bg-slate-950 box-border transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] focus:outline-none focus:border-blue-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.15)]";
$enrLabelClasses = "text-sm font-semibold text-slate-900 dark:text-slate-50";
$enrFilterBtnClasses = "enr-filter-btn py-[0.45rem] px-[0.9rem] border border-slate-200 dark:border-white/12 rounded-full bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 text-[0.82rem] font-semibold cursor-pointer transition-all duration-200 hover:border-blue-600 dark:hover:border-indigo-400 hover:text-blue-600 dark:hover:text-indigo-300 [&.active]:!bg-blue-600 dark:[&.active]:!bg-indigo-500 [&.active]:!text-white [&.active]:!border-blue-600 dark:[&.active]:!border-indigo-500";
$enrActionBtnBase = "inline-flex items-center justify-center w-[34px] h-[34px] rounded-md border border-slate-200 dark:border-white/12 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 cursor-pointer no-underline transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)]";
$enrStatusClasses = [
    'pending' => 'bg-blue-50 dark:bg-indigo-500/15 text-blue-600 dark:text-indigo-300 border-indigo-600/25 dark:border-indigo-400/30',
    'approved' => 'bg-emerald-500/14 text-emerald-600 dark:text-emerald-300 border-emerald-500/30',
    'deferred' => 'bg-orange-600/14 text-orange-700 dark:text-orange-300 border-orange-600/30',
];
?>

<section id="manage-enrollments" class="dashboard-section hidden opacity-0 translate-y-2.5 transition-[opacity,transform] duration-300 ease-in-out [&.active]:block [&.active]:opacity-100 [&.active]:translate-none [&.active]:animate-dash-reveal">
    <div class="flex justify-between items-center mb-6 gap-4 flex-wrap max-[640px]:flex-col max-[640px]:items-stretch">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-50 m-0">Student Enrollment Applications</h2>
        <a href="../enroll.php" target="_blank" class="inline-flex items-center gap-2 bg-blue-600 dark:bg-indigo-500 text-white border-0 rounded-md py-[0.625rem] px-[1.125rem] text-sm font-semibold cursor-pointer no-underline transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] hover:bg-blue-700 dark:hover:bg-indigo-400 hover:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06)] hover:-translate-y-px max-[640px]:justify-center">
            <span class="material-symbols-outlined !text-[18px]">open_in_new</span>
            <span class="font-sans">Open Enrollment Form</span>
        </a>
    </div>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(175px,1fr))] gap-[0.9rem] mb-5">
        <div class="bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-white/10 rounded-[10px] py-[0.9rem] px-[1.1rem] flex flex-col gap-1">
            <span class="text-xs font-bold uppercase tracking-[0.06em] text-slate-500 dark:text-slate-400">Total Applications</span>
            <strong class="text-2xl font-extrabold text-slate-900 dark:text-slate-50"><?= (int) $enrollmentCounts['all'] ?></strong>
        </div>
        <div class="bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-white/10 rounded-[10px] py-[0.9rem] px-[1.1rem] flex flex-col gap-1">
            <span class="text-xs font-bold uppercase tracking-[0.06em] text-slate-500 dark:text-slate-400">Pending Review</span>
            <strong class="text-2xl font-extrabold text-blue-600 dark:text-indigo-400"><?= (int) $enrollmentCounts['pending'] ?></strong>
        </div>
        <div class="bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-white/10 rounded-[10px] py-[0.9rem] px-[1.1rem] flex flex-col gap-1">
            <span class="text-xs font-bold uppercase tracking-[0.06em] text-slate-500 dark:text-slate-400">Approved (Receipts Issued)</span>
            <strong class="text-2xl font-extrabold text-emerald-500 dark:text-emerald-400"><?= (int) $enrollmentCounts['approved'] ?></strong>
        </div>
        <div class="bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-white/10 rounded-[10px] py-[0.9rem] px-[1.1rem] flex flex-col gap-1">
            <span class="text-xs font-bold uppercase tracking-[0.06em] text-slate-500 dark:text-slate-400">Deferred</span>
            <strong class="text-2xl font-extrabold text-amber-500 dark:text-amber-400"><?= (int) $enrollmentCounts['deferred'] ?></strong>
        </div>
    </div>

    <div class="flex justify-between items-center flex-wrap gap-[0.85rem] mb-[1.15rem]">
        <div class="flex flex-wrap gap-[0.45rem]" id="enrFilterPills">
            <button type="button" class="<?= $enrFilterBtnClasses ?> active" data-status="all">All (<?= (int) $enrollmentCounts['all'] ?>)</button>
            <button type="button" class="<?= $enrFilterBtnClasses ?>" data-status="pending">Pending (<?= (int) $enrollmentCounts['pending'] ?>)</button>
            <button type="button" class="<?= $enrFilterBtnClasses ?>" data-status="approved">Approved (<?= (int) $enrollmentCounts['approved'] ?>)</button>
            <button type="button" class="<?= $enrFilterBtnClasses ?>" data-status="deferred">Deferred (<?= (int) $enrollmentCounts['deferred'] ?>)</button>
        </div>

        <div class="relative flex items-center min-w-[260px] max-[640px]:w-full max-[640px]:min-w-0">
            <span class="material-symbols-outlined absolute left-3 text-slate-500 dark:text-slate-400 !text-[18px] pointer-events-none">search</span>
            <input type="text" id="enrSearchInput" placeholder="Search reference, student, course..." autocomplete="off" class="w-full py-[0.625rem] pr-[0.9rem] pl-9 border border-slate-200 dark:border-white/14 rounded-md font-sans text-sm text-slate-900 dark:text-slate-50 bg-white dark:bg-slate-900 transition-all duration-200 focus:outline-none focus:border-blue-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_3px_rgba(79,70,229,0.16)]">
        </div>
    </div>

    <div class="font-sans bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-[10px] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] overflow-hidden">
        <div class="py-4 px-5 font-semibold text-[0.95rem] text-slate-900 dark:text-slate-50 border-b border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-slate-800">Prospective Enrollees Directory</div>
        <div class="w-full overflow-x-auto [-webkit-overflow-scrolling:touch]">
            <table class="w-full border-collapse text-left text-sm" id="enrollmentsTable">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-white/10">
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Reference / Receipt</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Student Name</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Course Applied</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Contact</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Submitted</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Status</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($enrollmentsList)): ?>
                        <tr class="enr-static-empty">
                            <td colspan="7" class="text-center text-slate-500 dark:text-slate-400 py-10 px-5">
                                <span class="material-symbols-outlined !text-[46px] opacity-50 !block mb-2">how_to_reg</span>
                                No student enrollment applications have been submitted yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($enrollmentsList as $enr):
                            $fullName = edtec_format_full_name($enr);
                            $fullAddress = edtec_format_full_address($enr);
                            $st = (string) ($enr['status'] ?? 'pending');
                            $statusPillClass = $enrStatusClasses[$st] ?? $enrStatusClasses['pending'];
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
                            <tr class="enr-row transition-colors duration-150 hover:bg-slate-50 dark:hover:bg-slate-800/60 [&:not(:last-child)>td]:border-b [&:not(:last-child)>td]:border-slate-200 dark:[&:not(:last-child)>td]:border-white/10" data-status="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" data-payload="<?= $payloadJson ?>">
                                <td class="p-4 align-middle">
                                    <strong class="text-slate-900 dark:text-slate-50 font-semibold"><?= htmlspecialchars((string) $enr['reference_no'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <?php if (!empty($enr['receipt_no'])): ?>
                                        <div class="text-[0.76rem] text-emerald-500 dark:text-emerald-400 font-bold">Receipt: <?= htmlspecialchars((string) $enr['receipt_no'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 align-middle">
                                    <div class="font-semibold text-slate-900 dark:text-slate-50"><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="text-[0.78rem] text-slate-500 dark:text-slate-400"><?= htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td class="p-4 align-middle">
                                    <div class="font-semibold text-slate-900 dark:text-slate-50"><?= htmlspecialchars((string) $enr['course_name'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="text-[0.78rem] text-slate-500 dark:text-slate-400"><?= htmlspecialchars((string) $enr['program_category'], ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td class="p-4 align-middle">
                                    <div class="text-[0.84rem] text-slate-600 dark:text-slate-300"><?= htmlspecialchars((string) $enr['email'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="text-[0.78rem] text-slate-500 dark:text-slate-400"><?= htmlspecialchars((string) $enr['contact_number'], ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td class="p-4 text-[0.82rem] text-slate-500 dark:text-slate-400 align-middle">
                                    <?= !empty($enr['created_at']) ? date('M d, Y', strtotime((string) $enr['created_at'])) : '' ?>
                                </td>
                                <td class="p-4 align-middle">
                                    <span class="inline-flex items-center gap-[0.3rem] py-1 px-[0.65rem] rounded-full text-xs font-bold uppercase tracking-[0.04em] border <?= $statusPillClass ?>">
                                        <?= htmlspecialchars(ucfirst($st), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td class="p-4 align-middle">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" class="enr-view-btn <?= $enrActionBtnBase ?> hover:!border-blue-600 dark:hover:!border-indigo-400 hover:!text-blue-600 dark:hover:!text-indigo-300 hover:!bg-blue-50 dark:hover:!bg-indigo-500/16" title="View Complete Details" aria-label="View Details">
                                            <span class="material-symbols-outlined !text-[18px]">visibility</span>
                                        </button>
                                        <button type="button" class="enr-approve-btn <?= $enrActionBtnBase ?> hover:!border-emerald-500 hover:!text-emerald-600 dark:hover:!text-emerald-300 hover:!bg-emerald-500/12" title="Approve &amp; Issue Registrar Receipt" aria-label="Approve Enrollee">
                                            <span class="material-symbols-outlined !text-[18px]">check_circle</span>
                                        </button>
                                        <button type="button" class="enr-defer-btn <?= $enrActionBtnBase ?> hover:!border-amber-500 hover:!text-amber-600 dark:hover:!text-amber-300 hover:!bg-amber-500/12" title="Defer &amp; Request Missing Requirements" aria-label="Defer Enrollee">
                                            <span class="material-symbols-outlined !text-[18px]">assignment_late</span>
                                        </button>
                                        <?php if ($st === 'approved'): ?>
                                            <a href="../enroll-status.php?ref=<?= urlencode((string) $enr['reference_no']) ?>" target="_blank" class="enr-receipt-btn <?= $enrActionBtnBase ?> hover:!border-blue-600 dark:hover:!border-indigo-400 hover:!text-blue-600 dark:hover:!text-indigo-300 hover:!bg-blue-50 dark:hover:!bg-indigo-500/16" title="Open Printable Official Receipt" aria-label="View Official Receipt">
                                                <span class="material-symbols-outlined !text-[18px]">receipt_long</span>
                                            </a>
                                        <?php endif; ?>
                                        <form action="dashboard.php?tab=manage-enrollments" method="POST" class="inline" onsubmit="return confirm('Delete this enrollment application permanently?');">
                                            <input type="hidden" name="action" value="delete_enrollment_cms">
                                            <input type="hidden" name="enrollment_id" value="<?= (int) $enr['id'] ?>">
                                            <button type="submit" class="<?= $enrActionBtnBase ?> hover:border-red-500 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-500/16 dark:hover:text-red-300 dark:hover:border-red-500/35" title="Delete Application" aria-label="Delete Application">
                                                <span class="material-symbols-outlined !text-[18px]">delete</span>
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
<div class="enr-modal-overlay group/enrmodal fixed inset-0 bg-slate-900/55 dark:bg-slate-950/78 backdrop-blur-[5px] flex items-center justify-center p-4 z-[99999] opacity-0 invisible [&.active]:opacity-100 [&.active]:visible transition-all duration-250 ease-in-out" id="enrViewModal">
    <div class="w-full max-w-[720px] max-h-[90vh] bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-50 border border-slate-200 dark:border-white/10 rounded-2xl shadow-[0_10px_25px_-5px_rgba(0,0,0,0.1),0_8px_10px_-6px_rgba(0,0,0,0.1)] flex flex-col overflow-hidden scale-[0.96] group-[.active]/enrmodal:scale-100 transition-transform duration-250 ease-in-out">
        <div class="flex justify-between items-center py-[1.15rem] px-6 border-b border-slate-200 dark:border-white/10">
            <h3 id="enrViewTitle" class="m-0 text-[1.1rem] font-bold text-slate-900 dark:text-slate-50">Applicant Full Details</h3>
            <button type="button" class="bg-transparent border-0 text-slate-500 dark:text-slate-400 cursor-pointer p-1 rounded-md flex items-center justify-center transition-all duration-200 hover:text-slate-900 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800" id="enrViewCloseBtn" aria-label="Close Modal">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="py-[1.4rem] px-6 overflow-y-auto flex flex-col gap-[1.1rem] [&_.enr-detail-grid]:grid [&_.enr-detail-grid]:grid-cols-[repeat(auto-fit,minmax(210px,1fr))] [&_.enr-detail-grid]:gap-3 [&_.enr-detail-item]:py-[0.7rem] [&_.enr-detail-item]:px-[0.85rem] [&_.enr-detail-item]:rounded-lg [&_.enr-detail-item]:bg-slate-50 dark:[&_.enr-detail-item]:bg-slate-800/80 [&_.enr-detail-item]:border [&_.enr-detail-item]:border-slate-200 dark:[&_.enr-detail-item]:border-white/10 [&_.enr-detail-item_small]:block [&_.enr-detail-item_small]:text-[0.7rem] [&_.enr-detail-item_small]:font-bold [&_.enr-detail-item_small]:uppercase [&_.enr-detail-item_small]:tracking-[0.05em] [&_.enr-detail-item_small]:text-slate-500 dark:[&_.enr-detail-item_small]:text-slate-400 [&_.enr-detail-item_small]:mb-[0.2rem] [&_.enr-detail-item_strong]:text-[0.88rem] [&_.enr-detail-item_strong]:text-slate-900 dark:[&_.enr-detail-item_strong]:text-slate-50 [&_.enr-detail-item_strong]:break-words" id="enrViewBody"></div>
    </div>
</div>

<!-- Approve & Generate Over-the-Counter Registrar Receipt Modal -->
<div class="enr-modal-overlay group/enrmodal fixed inset-0 bg-slate-900/55 dark:bg-slate-950/78 backdrop-blur-[5px] flex items-center justify-center p-4 z-[99999] opacity-0 invisible [&.active]:opacity-100 [&.active]:visible transition-all duration-250 ease-in-out" id="enrApproveModal">
    <div class="w-full max-w-[580px] max-h-[90vh] bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-50 border border-slate-200 dark:border-white/10 rounded-2xl shadow-[0_10px_25px_-5px_rgba(0,0,0,0.1),0_8px_10px_-6px_rgba(0,0,0,0.1)] flex flex-col overflow-hidden scale-[0.96] group-[.active]/enrmodal:scale-100 transition-transform duration-250 ease-in-out">
        <div class="flex justify-between items-center py-[1.15rem] px-6 border-b border-slate-200 dark:border-white/10">
            <h3 class="m-0 text-[1.1rem] font-bold text-slate-900 dark:text-slate-50">Approve Enrollment &amp; Generate Receipt</h3>
            <button type="button" class="bg-transparent border-0 text-slate-500 dark:text-slate-400 cursor-pointer p-1 rounded-md flex items-center justify-center transition-all duration-200 hover:text-slate-900 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800" id="enrApproveCloseBtn" aria-label="Close Modal">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form action="dashboard.php?tab=manage-enrollments" method="POST" class="py-[1.4rem] px-6 overflow-y-auto flex flex-col gap-[1.1rem]" id="enrApproveForm">
            <input type="hidden" name="action" value="approve_enrollment_cms">
            <input type="hidden" name="enrollment_id" id="approveEnrollmentId" value="">

            <div class="py-[0.7rem] px-[0.85rem] rounded-lg bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-white/10">
                <small class="block text-[0.7rem] font-bold uppercase tracking-[0.05em] text-slate-500 dark:text-slate-400 mb-[0.2rem]">Approving Student &amp; Course</small>
                <strong id="approveStudentSummary" class="text-[0.88rem] text-slate-900 dark:text-slate-50 break-words">-</strong>
            </div>

            <div class="grid grid-cols-2 gap-4 max-[640px]:grid-cols-1">
                <div class="flex flex-col gap-2">
                    <label for="approveUnits" class="<?= $enrLabelClasses ?>">Assessed Units</label>
                    <input type="number" step="0.5" min="0" id="approveUnits" name="total_units" value="18" class="<?= $enrInputClasses ?>" required>
                </div>
                <div class="flex flex-col gap-2">
                    <label for="approvePerUnit" class="<?= $enrLabelClasses ?>">Tuition Rate / Unit (PHP)</label>
                    <input type="number" step="0.01" min="0" id="approvePerUnit" name="tuition_per_unit" value="150.00" class="<?= $enrInputClasses ?>" required>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label for="approveMiscFee" class="<?= $enrLabelClasses ?>">Miscellaneous Fee (PHP)</label>
                <input type="number" step="0.01" min="0" id="approveMiscFee" name="misc_fee" value="1200.00" class="<?= $enrInputClasses ?>" required>
            </div>

            <div class="py-4 px-[1.15rem] rounded-[10px] bg-blue-50 dark:bg-indigo-500/12 border border-indigo-600/25 dark:border-indigo-400/30 flex flex-col gap-[0.35rem] text-[0.88rem]">
                <div class="text-[1.12rem] font-extrabold text-blue-600 dark:text-indigo-300">Total Assessed Payable: PHP <span id="approveTotalPreview">3,900.00</span></div>
                <div id="approveBreakdownPreview" class="text-slate-600 dark:text-slate-300">Prelim (20%): PHP 780.00 &bull; Midterm (20%): PHP 780.00 &bull; Final (20%): PHP 780.00 &bull; Post Assessment (40%): PHP 1,560.00</div>
            </div>

            <div class="flex flex-col gap-2">
                <label for="approvePaymentInstructions" class="<?= $enrLabelClasses ?>">Registrar Over-the-Counter Payment Instructions</label>
                <textarea id="approvePaymentInstructions" name="payment_instructions" rows="3" class="<?= $enrInputClasses ?>" required>Please settle your assessed enrollment fees over the counter at the Office of the Registrar. Present this Official Receipt / Reference Number upon payment.</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-200 dark:border-white/10 max-[640px]:flex-col-reverse">
                <button type="button" class="py-[0.625rem] px-4 border border-slate-200 dark:border-white/12 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 hover:bg-slate-100 dark:hover:bg-slate-700 max-[640px]:w-full" id="enrApproveCancelBtn">Cancel</button>
                <button type="submit" class="py-[0.625rem] px-5 border-0 bg-emerald-500 text-white font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 hover:bg-emerald-600 max-[640px]:w-full">Approve &amp; Issue Receipt</button>
            </div>
        </form>
    </div>
</div>

<!-- Defer & Inform Student of Missing Requirements Modal -->
<div class="enr-modal-overlay group/enrmodal fixed inset-0 bg-slate-900/55 dark:bg-slate-950/78 backdrop-blur-[5px] flex items-center justify-center p-4 z-[99999] opacity-0 invisible [&.active]:opacity-100 [&.active]:visible transition-all duration-250 ease-in-out" id="enrDeferModal">
    <div class="w-full max-w-[600px] max-h-[90vh] bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-50 border border-slate-200 dark:border-white/10 rounded-2xl shadow-[0_10px_25px_-5px_rgba(0,0,0,0.1),0_8px_10px_-6px_rgba(0,0,0,0.1)] flex flex-col overflow-hidden scale-[0.96] group-[.active]/enrmodal:scale-100 transition-transform duration-250 ease-in-out">
        <div class="flex justify-between items-center py-[1.15rem] px-6 border-b border-slate-200 dark:border-white/10">
            <h3 class="m-0 text-[1.1rem] font-bold text-slate-900 dark:text-slate-50">Defer Enrollment — Specify Required Details</h3>
            <button type="button" class="bg-transparent border-0 text-slate-500 dark:text-slate-400 cursor-pointer p-1 rounded-md flex items-center justify-center transition-all duration-200 hover:text-slate-900 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800" id="enrDeferCloseBtn" aria-label="Close Modal">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form action="dashboard.php?tab=manage-enrollments" method="POST" class="py-[1.4rem] px-6 overflow-y-auto flex flex-col gap-[1.1rem]" id="enrDeferForm">
            <input type="hidden" name="action" value="defer_enrollment_cms">
            <input type="hidden" name="enrollment_id" id="deferEnrollmentId" value="">

            <div class="py-[0.7rem] px-[0.85rem] rounded-lg bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-white/10">
                <small class="block text-[0.7rem] font-bold uppercase tracking-[0.05em] text-slate-500 dark:text-slate-400 mb-[0.2rem]">Deferring Applicant</small>
                <strong id="deferStudentSummary" class="text-[0.88rem] text-slate-900 dark:text-slate-50 break-words">-</strong>
            </div>

            <div class="flex flex-col gap-2">
                <label class="<?= $enrLabelClasses ?>">Select Missing / Required Requirements to Inform Student</label>
                <div class="grid grid-cols-1 gap-2 [&_.enr-req-opt]:flex [&_.enr-req-opt]:items-start [&_.enr-req-opt]:gap-[0.6rem] [&_.enr-req-opt]:py-[0.6rem] [&_.enr-req-opt]:px-3 [&_.enr-req-opt]:rounded-lg [&_.enr-req-opt]:bg-slate-50 dark:[&_.enr-req-opt]:bg-slate-800/80 [&_.enr-req-opt]:border [&_.enr-req-opt]:border-slate-200 dark:[&_.enr-req-opt]:border-white/10 [&_.enr-req-opt]:text-[0.84rem] [&_.enr-req-opt]:text-slate-800 dark:[&_.enr-req-opt]:text-slate-200 [&_.enr-req-opt]:cursor-pointer [&_.enr-req-opt_input]:w-4 [&_.enr-req-opt_input]:h-4 [&_.enr-req-opt_input]:mt-0.5 [&_.enr-req-opt_input]:accent-blue-600 dark:[&_.enr-req-opt_input]:accent-indigo-500 [&_.enr-req-opt_input]:shrink-0 [&_.enr-missing-tag]:ml-auto [&_.enr-missing-tag]:text-[0.7rem] [&_.enr-missing-tag]:font-bold [&_.enr-missing-tag]:text-amber-600 dark:[&_.enr-missing-tag]:text-amber-300 [&_.enr-missing-tag]:bg-amber-500/14 [&_.enr-missing-tag]:py-[0.15rem] [&_.enr-missing-tag]:px-[0.45rem] [&_.enr-missing-tag]:rounded-full [&_.enr-missing-tag]:whitespace-nowrap" id="deferReqList"></div>
            </div>

            <div class="flex flex-col gap-2">
                <label for="deferReasonInput" class="<?= $enrLabelClasses ?>">Registrar Remarks / Details Student Must Provide <span class="text-red-500">*</span></label>
                <textarea id="deferReasonInput" name="deferral_reason" rows="3" class="<?= $enrInputClasses ?>" required placeholder="Specify exact details or missing documents the student needs to provide..."></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-200 dark:border-white/10 max-[640px]:flex-col-reverse">
                <button type="button" class="py-[0.625rem] px-4 border border-slate-200 dark:border-white/12 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 hover:bg-slate-100 dark:hover:bg-slate-700 max-[640px]:w-full" id="enrDeferCancelBtn">Cancel</button>
                <button type="submit" class="py-[0.625rem] px-5 border-0 bg-orange-600 text-white font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 hover:bg-orange-700 max-[640px]:w-full">Confirm Deferral &amp; Notify</button>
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
                    ? `<ul class="mt-[0.35rem] mb-0 ml-5 p-0 list-disc">${d.submitted_requirements.map((r) => `<li>${escapeHtml(r)}</li>`).join('')}</ul>`
                    : '<span>None checked by applicant</span>';

                const docHtml = d.supporting_document
                    ? `<a href="../${escapeHtml(d.supporting_document)}" target="_blank" class="text-blue-600 dark:text-indigo-400 font-bold hover:underline">Open Uploaded Document</a>`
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
                    ${d.status === 'approved' && d.receipt_no ? `<div class="enr-detail-item"><small>Approved Receipt (${escapeHtml(d.receipt_no)})</small><strong>Total Assessed: PHP ${Number(d.total_amount || 0).toLocaleString('en-US', { minimumFractionDigits: 2 })} — <a href="../enroll-status.php?ref=${encodeURIComponent(d.reference_no)}" target="_blank" class="text-blue-600 dark:text-indigo-400 hover:underline">Print Official Receipt</a></strong></div>` : ''}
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
