<?php
$officerInputClasses = "w-full py-[0.625rem] px-[0.875rem] border border-slate-200 dark:border-white/14 rounded-md font-sans text-sm text-slate-900 dark:text-slate-50 bg-white dark:bg-slate-950 box-border transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] focus:outline-none focus:border-blue-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.15)]";
$officerLabelClasses = "text-sm font-semibold text-slate-900 dark:text-slate-50";
?>

<section id="manage-officers" class="dashboard-section active hidden opacity-0 translate-y-2.5 transition-[opacity,transform] duration-300 ease-in-out [&.active]:block [&.active]:opacity-100 [&.active]:translate-none [&.active]:animate-dash-reveal">
    <div class="flex justify-between items-center mb-6 gap-4 flex-wrap max-[640px]:flex-col max-[640px]:items-stretch">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-50 m-0">Registered Officers Directory</h2>
        <div class="flex items-center gap-3 flex-wrap max-[640px]:flex-col max-[640px]:items-stretch">
            <!-- Search Form Engine -->
            <form method="GET" action="dashboard.php" class="m-0" id="officerSearchForm">
                <div class="relative flex items-center min-w-[260px] max-[640px]:w-full max-[640px]:min-w-0">
                    <span class="material-symbols-outlined absolute left-3 text-slate-500 dark:text-slate-400 !text-[18px] pointer-events-none">search</span>
                    <input type="text" id="officerSearchInput" name="search" value="<?= htmlspecialchars($searchQuery ?? '') ?>" placeholder="Search name, position, or ID..." autocomplete="off" class="w-full py-[0.625rem] px-9 border border-slate-200 dark:border-white/14 rounded-md font-sans text-sm text-slate-900 dark:text-slate-50 bg-white dark:bg-slate-900 transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] focus:outline-none focus:border-blue-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.15)]">
                    <button type="button" id="clearSearchBtn" class="absolute right-[0.625rem] bg-transparent border-0 text-slate-500 dark:text-slate-400 text-xl cursor-pointer p-0 items-center justify-center leading-none hover:text-slate-900 dark:hover:text-slate-100" style="<?= !empty($searchQuery) ? 'display:flex;' : 'display:none;' ?>" aria-label="Clear Search">&times;</button>
                </div>
            </form>

            <button class="inline-flex items-center gap-2 bg-blue-600 dark:bg-indigo-500 text-white border-0 rounded-md py-[0.625rem] px-[1.125rem] text-sm font-semibold cursor-pointer transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] hover:bg-blue-700 dark:hover:bg-indigo-400 hover:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06)] hover:-translate-y-px max-[640px]:justify-center max-[640px]:w-full" id="modalOpenOfficerBtn" aria-label="Add Officer">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-[18px] h-[18px] stroke-current">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
                <span class="font-sans">Add Officer</span>
            </button>
        </div>
    </div>

    <div class="font-sans bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-[10px] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] overflow-hidden">
        <div class="py-4 px-5 font-semibold text-[0.95rem] text-slate-900 dark:text-slate-50 border-b border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-slate-800">Active Structural Profile Directories</div>
        <div class="w-full overflow-x-auto [-webkit-overflow-scrolling:touch]">
            <table class="w-full border-collapse text-left text-sm" id="officersTable">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-white/10">
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Photo Reference</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Full Name</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Position Title</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Category Placement</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap text-center w-[120px]">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allOfficers) || !is_array($allOfficers)): ?>
                        <tr class="static-empty-row">
                            <td colspan="6" class="text-center text-slate-500 dark:text-slate-400 py-10 px-5">
                                <span class="material-symbols-outlined !text-[48px] text-slate-300 dark:text-slate-600 !block mb-2">badge</span>
                                No profile indexes populated matching framework standard variables.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($allOfficers as $officerProfileItem): ?>
                            <tr class="transition-colors duration-150 hover:bg-slate-50 dark:hover:bg-slate-800/60 [&:not(:last-child)>td]:border-b [&:not(:last-child)>td]:border-slate-200 dark:[&:not(:last-child)>td]:border-white/10">
                                <td class="p-4 text-slate-600 dark:text-slate-300 align-middle">
                                    <?php if(!empty($officerProfileItem['officer_photo']) && file_exists($officerProfileItem['officer_photo'])): ?>
                                        <?= htmlspecialchars(basename($officerProfileItem['officer_photo'])) ?>
                                    <?php else: ?>
                                        <span class="text-slate-500 dark:text-slate-400">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 font-semibold text-slate-900 dark:text-slate-50 align-middle">
                                    <?= htmlspecialchars(($officerProfileItem['officer_firstname'] ?? '') . ' ' . ($officerProfileItem['officer_middleinitial'] ?? '') . ' ' . ($officerProfileItem['officer_lastname'] ?? '')) ?>
                                </td>
                                <td class="p-4 text-slate-600 dark:text-slate-300 font-medium align-middle">
                                    <?= htmlspecialchars($officerProfileItem['officer_position'] ?? 'Unassigned') ?>
                                </td>
                                <td class="p-4 text-slate-600 dark:text-slate-300 align-middle">
                                    <span class="inline-block py-1 px-[0.625rem] rounded-full text-xs font-semibold capitalize bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-white/12">
                                        <?= htmlspecialchars($officerProfileItem['category_label'] ?? 'General') ?>
                                    </span>
                                </td>
                                <td class="p-4 text-slate-600 dark:text-slate-300 align-middle">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" class="edit-trigger-btn inline-flex items-center justify-center w-[34px] h-[34px] rounded-md border border-slate-200 dark:border-white/12 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 cursor-pointer no-underline transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] hover:border-blue-600 dark:hover:border-indigo-400 hover:text-blue-600 dark:hover:text-indigo-300 hover:bg-blue-50 dark:hover:bg-indigo-500/16" 
                                                title="Edit Profile"
                                                data-id="<?= (int)$officerProfileItem['officer_id'] ?>"
                                                data-fname="<?= htmlspecialchars($officerProfileItem['officer_firstname'] ?? '') ?>"
                                                data-mname="<?= htmlspecialchars($officerProfileItem['officer_middleinitial'] ?? '') ?>"
                                                data-lname="<?= htmlspecialchars($officerProfileItem['officer_lastname'] ?? '') ?>"
                                                data-position="<?= htmlspecialchars($officerProfileItem['officer_position'] ?? '') ?>"
                                                data-category="<?= htmlspecialchars($officerProfileItem['category_slug'] ?? '') ?>"
                                                data-photo="<?= htmlspecialchars($officerProfileItem['officer_photo'] ?? '') ?>">
                                            <span class="material-symbols-outlined !text-[18px]">edit</span>
                                        </button>
                                        <a href="dashboard.php?action=delete_officer&officer_id=<?= urlencode($officerProfileItem['officer_id'] ?? '') ?>&category=<?= urlencode($officerProfileItem['category_slug'] ?? '') ?>" 
                                           class="inline-flex items-center justify-center w-[34px] h-[34px] rounded-md border border-slate-200 dark:border-white/12 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 cursor-pointer no-underline transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] hover:border-red-500 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-500/16 dark:hover:text-red-300 dark:hover:border-red-500/35" 
                                           title="Delete Profile" 
                                           onclick="return confirm('Are you sure you want to permanently delete this officer profile?');">
                                            <span class="material-symbols-outlined !text-[18px]">delete</span>
                                        </a>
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

<!-- MODAL PLACED OUTSIDE THE DASHBOARD SECTION CONTAINER -->
<div class="article-modal-overlay group/offmodal fixed inset-0 bg-slate-900/50 dark:bg-slate-950/75 backdrop-blur-xs flex items-center justify-center z-[99999] opacity-0 invisible [&.active]:opacity-100 [&.active]:visible transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] p-4" id="officerModalOverlay">
    <div class="bg-white dark:bg-slate-900 border border-transparent dark:border-white/10 w-full max-w-[650px] max-h-[90vh] max-[640px]:max-h-[95vh] rounded-2xl shadow-[0_10px_25px_-5px_rgba(0,0,0,0.1),0_8px_10px_-6px_rgba(0,0,0,0.1)] flex flex-col overflow-hidden scale-95 group-[.active]/offmodal:scale-100 transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)]">
        <div class="flex items-center justify-between py-5 px-6 border-b border-slate-200 dark:border-white/10">
            <h3 id="modalDynamicTitle" class="m-0 text-lg font-semibold text-slate-900 dark:text-slate-50">Add New Organizational Officer</h3>
            <button type="button" class="bg-transparent border-0 text-slate-500 dark:text-slate-400 cursor-pointer p-1 rounded-md flex items-center justify-center transition-all duration-200 hover:text-slate-900 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800" id="modalCloseOfficerBtn" aria-label="Close Modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="p-6 overflow-y-auto flex flex-col gap-5" id="officerFormEngine">
            <input type="hidden" name="action" value="update_officers_cms">
            <input type="hidden" name="form_mode" id="formModeControl" value="create">
            <input type="hidden" name="officer_id" id="formOfficerIdControl" value="">
            <input type="hidden" name="existing_photo" id="formExistingPhotoControl" value="">

            <div class="grid grid-cols-2 gap-4 max-[640px]:grid-cols-1">
                <div class="flex flex-col gap-2">
                    <label for="officer_firstname" class="<?= $officerLabelClasses ?>">First Name *</label>
                    <input type="text" id="officer_firstname" name="officer_firstname" class="<?= $officerInputClasses ?>" required placeholder="John">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="officer_lastname" class="<?= $officerLabelClasses ?>">Last Name *</label>
                    <input type="text" id="officer_lastname" name="officer_lastname" class="<?= $officerInputClasses ?>" required placeholder="Doe">
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label for="officer_middleinitial" class="<?= $officerLabelClasses ?>">Middle Initial</label>
                <input type="text" id="officer_middleinitial" name="officer_middleinitial" class="<?= $officerInputClasses ?>" placeholder="e.g. A.">
            </div>

            <div class="grid grid-cols-2 gap-4 max-[640px]:grid-cols-1">
                <div class="flex flex-col gap-2">
                    <label for="officer_position" class="<?= $officerLabelClasses ?>">Position / Rank Title *</label>
                    <input type="text" id="officer_position" name="officer_position" class="<?= $officerInputClasses ?>" required placeholder="e.g. Managing Director">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="officer_category" class="<?= $officerLabelClasses ?>">Assigned Department Board *</label>
                    <select id="officer_category" name="officer_category" class="<?= $officerInputClasses ?> disabled:bg-slate-50 dark:disabled:bg-slate-800 disabled:cursor-not-allowed disabled:text-slate-500 dark:disabled:text-slate-400" required>
                        <option value="bot">Board of Trustees</option>
                        <option value="ofad">Officers for Administration</option>
                        <option value="tit">Training and Instructions Team</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label for="officer_photo" class="<?= $officerLabelClasses ?>">Profile Photo Portrait</label>
                <input type="file" id="officer_photo" name="officer_photo" accept="image/*" class="<?= $officerInputClasses ?>">
                <small id="photoChangeNotice" class="text-slate-500 dark:text-slate-400 text-xs mt-1 hidden">Leave blank to preserve existing profile file portrait.</small>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-200 dark:border-white/10 max-[640px]:flex-col-reverse">
                <button type="button" class="py-[0.625rem] px-4 border border-slate-200 dark:border-white/12 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 hover:bg-slate-100 dark:hover:bg-slate-700 max-[640px]:w-full" id="modalCancelOfficerBtn">Cancel</button>
                <button type="submit" class="py-[0.625rem] px-5 border-0 bg-blue-600 dark:bg-indigo-500 text-white font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 hover:bg-blue-700 dark:hover:bg-indigo-400 max-[640px]:w-full" id="modalSubmitBtnText">Create Profile</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // --- REAL-TIME LIVE SEARCH LOGIC ---
        const searchInput = document.getElementById('officerSearchInput');
        const clearBtn = document.getElementById('clearSearchBtn');
        const tableBody = document.querySelector('#officersTable tbody');

        if (searchInput && tableBody) {
            const filterTableRows = () => {
                const query = searchInput.value.toLowerCase().trim();
                const rows = tableBody.querySelectorAll('tr:not(.no-search-results):not(.static-empty-row)');
                let visibleCount = 0;

                if (clearBtn) {
                    clearBtn.style.display = query.length > 0 ? 'flex' : 'none';
                }

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(query)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Display dynamic "No matching profiles found" row
                let noMatchRow = document.getElementById('noSearchMatchRow');
                if (visibleCount === 0 && rows.length > 0 && query.length > 0) {
                    if (!noMatchRow) {
                        noMatchRow = document.createElement('tr');
                        noMatchRow.id = 'noSearchMatchRow';
                        noMatchRow.className = 'no-search-results';
                        noMatchRow.innerHTML = `
                            <td colspan="6" class="text-center text-slate-500 dark:text-slate-400 py-10 px-5">
                                <span class="material-symbols-outlined !text-[48px] text-slate-300 dark:text-slate-600 !block mb-2">search_off</span>
                                No officer profiles found matching "${searchInput.value}".
                            </td>
                        `;
                        tableBody.appendChild(noMatchRow);
                    } else {
                        noMatchRow.querySelector('td').innerHTML = `
                            <span class="material-symbols-outlined !text-[48px] text-slate-300 dark:text-slate-600 !block mb-2">search_off</span>
                            No officer profiles found matching "${searchInput.value}".
                        `;
                        noMatchRow.style.display = '';
                    }
                } else if (noMatchRow) {
                    noMatchRow.style.display = 'none';
                }
            };

            searchInput.addEventListener('input', filterTableRows);

            if (clearBtn) {
                clearBtn.addEventListener('click', () => {
                    searchInput.value = '';
                    filterTableRows();
                    // Optional submit to reset server GET state
                    if (window.location.search.includes('search=')) {
                        document.getElementById('officerSearchForm').submit();
                    } else {
                        searchInput.focus();
                    }
                });
            }

            // Run initial check if page loaded with pre-filled search term
            if (searchInput.value.trim() !== '') {
                filterTableRows();
            }
        }

        // --- MODAL ENGINE LOGIC ---
        const overlay = document.getElementById('officerModalOverlay');
        
        if (overlay && overlay.parentNode !== document.body) {
            document.body.appendChild(overlay);
        }

        const openBtn = document.getElementById('modalOpenOfficerBtn');
        const closeBtn = document.getElementById('modalCloseOfficerBtn');
        const cancelBtn = document.getElementById('modalCancelOfficerBtn');
        
        const formEngine = document.getElementById('officerFormEngine');
        const modalTitle = document.getElementById('modalDynamicTitle');
        const modalSubmitBtn = document.getElementById('modalSubmitBtnText');
        const modeInput = document.getElementById('formModeControl');
        const idInput = document.getElementById('formOfficerIdControl');
        const existingPhotoInput = document.getElementById('formExistingPhotoControl');
        const photoNotice = document.getElementById('photoChangeNotice');
        const categorySelect = document.getElementById('officer_category');

        const resetToCreateMode = () => {
            formEngine.reset();
            modalTitle.innerText = "Add New Organizational Officer";
            modalSubmitBtn.innerText = "Create Profile";
            modeInput.value = "create";
            idInput.value = "";
            existingPhotoInput.value = "";
            categorySelect.disabled = false;
            photoNotice.style.display = "none";
        };

        if (openBtn) {
            openBtn.addEventListener('click', () => {
                resetToCreateMode();
                overlay.classList.add('active');
            });
        }

        const closeModal = () => overlay.classList.remove('active');

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
        
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeModal();
        });

        document.querySelectorAll('#officersTable .edit-trigger-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                modalTitle.innerText = "Modify Officer Profile";
                modalSubmitBtn.innerText = "Save Adjustments";
                modeInput.value = "edit";
                
                idInput.value = btn.getAttribute('data-id') || '';
                document.getElementById('officer_firstname').value = btn.getAttribute('data-fname') || '';
                document.getElementById('officer_middleinitial').value = btn.getAttribute('data-mname') || '';
                document.getElementById('officer_lastname').value = btn.getAttribute('data-lname') || '';
                document.getElementById('officer_position').value = btn.getAttribute('data-position') || '';
                existingPhotoInput.value = btn.getAttribute('data-photo') || '';
                
                categorySelect.value = btn.getAttribute('data-category') || 'bot';
                categorySelect.disabled = true;

                photoNotice.style.display = "block";
                overlay.classList.add('active');
            });
        });

        formEngine.addEventListener('submit', () => {
            categorySelect.disabled = false;
        });
    });
</script>