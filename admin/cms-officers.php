<style>
    /* CMS OFFICERS DASHBOARD & MODAL STYLES */
    :root { 
        --primary-color: #2563eb; 
        --primary-hover: #1d4ed8; 
        --primary-light: #eff6ff; 
        --danger-color: #ef4444; 
        --danger-hover: #dc2626; 
        --danger-light: #fef2f2; 
        --text-dark: #0f172a; 
        --text-medium: #475569; 
        --text-muted: #64748b; 
        --border-color: #e2e8f0; 
        --bg-card: #ffffff; 
        --bg-subtle: #f8fafc; 
        --radius-sm: 6px; 
        --radius-md: 10px; 
        --radius-lg: 16px; 
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05); 
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); 
        --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); 
        --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); 
    }

    /* Section Header */
    .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; gap: 1rem; flex-wrap: wrap; }
    .section-header h2 { font-size: 1.5rem; font-weight: 700; color: var(--text-dark); margin: 0; }
    .header-actions { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; }

    /* Search Box Component */
    .search-box { position: relative; display: flex; align-items: center; min-width: 260px; }
    .search-box input { width: 100%; padding: 0.625rem 2.25rem 0.625rem 2.25rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.875rem; color: var(--text-dark); background-color: var(--bg-card); transition: var(--transition); }
    .search-box input:focus { font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15); }
    .search-box .search-icon { position: absolute; left: 0.75rem; color: var(--text-muted); font-size: 1.125rem; pointer-events: none; }
    .search-box .clear-search-btn { position: absolute; right: 0.625rem; background: none; border: none; color: var(--text-muted); font-size: 1.25rem; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; line-height: 1; }
    .search-box .clear-search-btn:hover { color: var(--text-dark); }

    /* Core Buttons */
    .icon-btn.action-accent-btn { display: inline-flex; align-items: center; gap: 0.5rem; background-color: var(--primary-color); color: #ffffff; border: none; border-radius: var(--radius-sm); padding: 0.625rem 1.125rem; font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: var(--transition); box-shadow: var(--shadow-sm); }
    .icon-btn.action-accent-btn:hover { background-color: var(--primary-hover); box-shadow: var(--shadow-md); transform: translateY(-1px); }
    .action-icon { width: 18px; height: 18px; stroke: currentColor; }

    /* CMS Table Container */
    .cms-table-card { font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); overflow: hidden; }
    .cms-card-heading { padding: 1rem 1.25rem; font-weight: 600; font-size: 0.95rem; color: var(--text-dark); border-bottom: 1px solid var(--border-color); background-color: var(--bg-subtle); }
    .table-responsive-wrapper { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }

    /* Table Styling */
    .cms-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem; }
    .cms-table thead tr { background-color: var(--bg-subtle); border-bottom: 1px solid var(--border-color); }
    .cms-table th { padding: 0.875rem 1rem; font-weight: 600; color: var(--text-medium); text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; white-space: nowrap; }
    .cms-table td { padding: 1rem; border-bottom: 1px solid var(--border-color); color: var(--text-medium); vertical-align: middle; }
    .cms-table tbody tr:last-child td { border-bottom: none; }
    .cms-table tbody tr:hover { background-color: var(--bg-subtle); }

    /* Status Pill / Badge */
    .status-pill { display: inline-block; padding: 0.25rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; text-transform: capitalize; background-color: var(--bg-subtle); color: #334155; border: 1px solid var(--border-color); }

    /* Table Action Buttons */
    .action-container { display: flex; align-items: center; justify-content: center; gap: 0.5rem; }
    .action-ui-btn { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-medium); cursor: pointer; text-decoration: none; transition: var(--transition); }
    .action-ui-btn .material-symbols-outlined { font-size: 18px; }
    .edit-trigger-btn:hover { border-color: var(--primary-color); color: var(--primary-color); background-color: var(--primary-light); }
    .delete-trigger-btn:hover { border-color: var(--danger-color); color: var(--danger-color); background-color: var(--danger-light); }

    /* Table Pagination Controls */
    .table-pagination-footer { display: flex; align-items: center; justify-content: space-between; padding: 0.875rem 1.25rem; border-top: 1px solid var(--border-color); background-color: var(--bg-card); gap: 1rem; flex-wrap: wrap; font-size: 0.875rem; color: var(--text-medium); }
    .pagination-length-control { display: flex; align-items: center; gap: 0.5rem; }
    .pagination-length-control select { padding: 0.375rem 0.625rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); background-color: var(--bg-card); color: var(--text-dark); font-size: 0.875rem; outline: none; cursor: pointer; transition: var(--transition); }
    .pagination-length-control select:focus { border-color: var(--primary-color); }
    .pagination-info { color: var(--text-muted); font-size: 0.875rem; }
    .pagination-controls { display: flex; align-items: center; gap: 0.375rem; }
    .pagination-btn { display: inline-flex; align-items: center; justify-content: center; padding: 0.375rem 0.75rem; border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-medium); border-radius: var(--radius-sm); font-size: 0.875rem; font-weight: 500; cursor: pointer; transition: var(--transition); user-select: none; }
    .pagination-btn:hover:not(:disabled) { border-color: var(--primary-color); color: var(--primary-color); background-color: var(--primary-light); }
    .pagination-btn.active { background-color: var(--primary-color); color: #ffffff; border-color: var(--primary-color); }
    .pagination-btn:disabled { opacity: 0.5; cursor: not-allowed; border-color: var(--border-color); color: var(--text-muted); background-color: var(--bg-subtle); }

    /* Global Viewport Modal Component */
    .article-modal-overlay { position: fixed; inset: 0; background-color: rgba(15, 23, 42, 0.5); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; z-index: 99999; opacity: 0; visibility: hidden; transition: var(--transition); padding: 1rem; }
    .article-modal-overlay.active { opacity: 1; visibility: visible; }
    .article-modal-card { background: var(--bg-card); width: 100%; max-width: 650px; max-height: 90vh; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); display: flex; flex-direction: column; overflow: hidden; transform: scale(0.95); transition: var(--transition); }
    .article-modal-overlay.active .article-modal-card { transform: scale(1); }
    .article-modal-header { display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-color); }
    .article-modal-header h3 { margin: 0; font-size: 1.125rem; font-weight: 600; color: var(--text-dark); }
    .article-modal-close-btn { background: transparent; border: none; color: var(--text-muted); cursor: pointer; padding: 0.25rem; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; transition: var(--transition); }
    .article-modal-close-btn:hover { color: var(--text-dark); background-color: var(--bg-subtle); }
    .article-modal-form { padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column; gap: 1.25rem; }

    /* Form Controls & Layout */
    .form-row-2col { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
    .form-group label { font-size: 0.875rem; font-weight: 600; color: var(--text-dark); }
    .form-group input[type="text"], 
    .form-group input[type="file"], 
    .form-group select, 
    .form-group textarea { width: 100%; padding: 0.625rem 0.875rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.875rem; color: var(--text-dark); background-color: #ffffff; box-sizing: border-box; transition: var(--transition); }
    .form-group input[type="text"]:focus, 
    .form-group select:focus, 
    .form-group textarea:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15); }
    .form-group select:disabled { background-color: var(--bg-subtle); cursor: not-allowed; color: var(--text-muted); }

    /* Modal Footer */
    .article-modal-footer { display: flex; justify-content: flex-end; gap: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--border-color); }
    .modal-cancel-btn { padding: 0.625rem 1rem; border: 1px solid var(--border-color); background: #ffffff; color: var(--text-medium); font-size: 0.875rem; font-weight: 600; border-radius: var(--radius-sm); cursor: pointer; transition: var(--transition); }
    .modal-cancel-btn:hover { background-color: var(--bg-subtle); }
    .modal-submit-btn { padding: 0.625rem 1.25rem; border: none; background-color: var(--primary-color); color: #ffffff; font-size: 0.875rem; font-weight: 600; border-radius: var(--radius-sm); cursor: pointer; transition: var(--transition); }
    .modal-submit-btn:hover { background-color: var(--primary-hover); }

    /* Mobile Responsive Breakpoints */
    @media (max-width: 640px) {
        .section-header { flex-direction: column; align-items: stretch; }
        .header-actions { flex-direction: column; align-items: stretch; }
        .search-box { width: 100%; }
        .icon-btn.action-accent-btn { justify-content: center; width: 100%; }
        .form-row-2col { grid-template-columns: 1fr; }
        .article-modal-card { max-height: 95vh; }
        .article-modal-footer { flex-direction: column-reverse; }
        .modal-cancel-btn, .modal-submit-btn { width: 100%; }
        .table-pagination-footer { flex-direction: column; align-items: center; text-align: center; }
        .pagination-length-control, .pagination-controls { justify-content: center; }
    }
</style>

<section id="manage-officers" class="dashboard-section active">
    <div class="section-header">
        <h2>Registered Officers Directory</h2>
        <div class="header-actions">
            <!-- Search Form Engine -->
            <form method="GET" action="dashboard.php" style="margin: 0;" id="officerSearchForm">
                <div class="search-box">
                    <span class="material-symbols-outlined search-icon">search</span>
                    <input type="text" id="officerSearchInput" name="search" value="<?= htmlspecialchars($searchQuery ?? '') ?>" placeholder="Search name, position, or ID..." autocomplete="off">
                    <button type="button" id="clearSearchBtn" class="clear-search-btn" style="<?= !empty($searchQuery) ? 'display:flex;' : 'display:none;' ?>" aria-label="Clear Search">&times;</button>
                </div>
            </form>

            <button class="icon-btn action-accent-btn" id="modalOpenOfficerBtn" aria-label="Add Officer">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="action-icon">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
                <span class="text-btn">Add Officer</span>
            </button>
        </div>
    </div>

    <div class="cms-table-card">
        <div class="cms-card-heading">Active Structural Profile Directories</div>
        <div class="table-responsive-wrapper">
            <table class="cms-table" id="officersTable">
                <thead>
                    <tr>
                        <th>Photo Reference</th>
                        <th>Full Name</th>
                        <th>Position Title</th>
                        <th>Category Placement</th>
                        <th style="text-align: center; width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allOfficers) || !is_array($allOfficers)): ?>
                        <tr class="static-empty-row">
                            <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 40px 20px;">
                                <span class="material-symbols-outlined" style="font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 8px;">badge</span>
                                No profile indexes populated matching framework standard variables.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($allOfficers as$officerProfileItem): ?>
                            <tr>
                                <td>
                                    <?php if(!empty($officerProfileItem['officer_photo']) && file_exists($officerProfileItem['officer_photo'])): ?>
                                        <?= htmlspecialchars(basename($officerProfileItem['officer_photo'])) ?>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted);">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-weight: 600; color: var(--text-dark);">
                                    <?= htmlspecialchars(($officerProfileItem['officer_firstname'] ?? '') . ' ' . ($officerProfileItem['officer_middleinitial'] ?? '') . ' ' . ($officerProfileItem['officer_lastname'] ?? '')) ?>
                                </td>
                                <td style="color: var(--text-medium); font-weight: 500;">
                                    <?= htmlspecialchars($officerProfileItem['officer_position'] ?? 'Unassigned') ?>
                                </td>
                                <td>
                                    <span class="status-pill">
                                        <?= htmlspecialchars($officerProfileItem['category_label'] ?? 'General') ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-container">
                                        <button type="button" class="action-ui-btn edit-trigger-btn" 
                                                title="Edit Profile"
                                                data-id="<?= (int)$officerProfileItem['officer_id'] ?>"
                                                data-fname="<?= htmlspecialchars($officerProfileItem['officer_firstname'] ?? '') ?>"
                                                data-mname="<?= htmlspecialchars($officerProfileItem['officer_middleinitial'] ?? '') ?>"
                                                data-lname="<?= htmlspecialchars($officerProfileItem['officer_lastname'] ?? '') ?>"
                                                data-position="<?= htmlspecialchars($officerProfileItem['officer_position'] ?? '') ?>"
                                                data-category="<?= htmlspecialchars($officerProfileItem['category_slug'] ?? '') ?>"
                                                data-photo="<?= htmlspecialchars($officerProfileItem['officer_photo'] ?? '') ?>">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                        <a href="dashboard.php?action=delete_officer&officer_id=<?= urlencode($officerProfileItem['officer_id'] ?? '') ?>&category=<?= urlencode($officerProfileItem['category_slug'] ?? '') ?>" 
                                           class="action-ui-btn delete-trigger-btn" 
                                           title="Delete Profile" 
                                           onclick="return confirm('Are you sure you want to permanently delete this officer profile?');">
                                            <span class="material-symbols-outlined">delete</span>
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
<div class="article-modal-overlay" id="officerModalOverlay">
    <div class="article-modal-card">
        <div class="article-modal-header">
            <h3 id="modalDynamicTitle">Add New Organizational Officer</h3>
            <button type="button" class="article-modal-close-btn" id="modalCloseOfficerBtn" aria-label="Close Modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="article-modal-form" id="officerFormEngine">
            <input type="hidden" name="action" value="update_officers_cms">
            <input type="hidden" name="form_mode" id="formModeControl" value="create">
            <input type="hidden" name="officer_id" id="formOfficerIdControl" value="">
            <input type="hidden" name="existing_photo" id="formExistingPhotoControl" value="">

            <div class="form-row-2col">
                <div class="form-group">
                    <label for="officer_firstname">First Name *</label>
                    <input type="text" id="officer_firstname" name="officer_firstname" required placeholder="John">
                </div>

                <div class="form-group">
                    <label for="officer_lastname">Last Name *</label>
                    <input type="text" id="officer_lastname" name="officer_lastname" required placeholder="Doe">
                </div>
            </div>

            <div class="form-group">
                <label for="officer_middleinitial">Middle Initial</label>
                <input type="text" id="officer_middleinitial" name="officer_middleinitial" placeholder="e.g. A.">
            </div>

            <div class="form-row-2col">
                <div class="form-group">
                    <label for="officer_position">Position / Rank Title *</label>
                    <input type="text" id="officer_position" name="officer_position" required placeholder="e.g. Managing Director">
                </div>

                <div class="form-group">
                    <label for="officer_category">Assigned Department Board *</label>
                    <select id="officer_category" name="officer_category" required>
                        <option value="bot">Board of Trustees</option>
                        <option value="ofad">Officers for Administration</option>
                        <option value="tit">Training and Instructions Team</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="officer_photo">Profile Photo Portrait</label>
                <input type="file" id="officer_photo" name="officer_photo" accept="image/*">
                <small id="photoChangeNotice" style="color: var(--text-muted); font-size: 0.75rem; margin-top: 4px; display: none;">Leave blank to preserve existing profile file portrait.</small>
            </div>

            <div class="article-modal-footer">
                <button type="button" class="modal-cancel-btn" id="modalCancelOfficerBtn">Cancel</button>
                <button type="submit" class="modal-submit-btn" id="modalSubmitBtnText">Create Profile</button>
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
                            <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 40px 20px;">
                                <span class="material-symbols-outlined" style="font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 8px;">search_off</span>
                                No officer profiles found matching "${searchInput.value}".
                            </td>
                        `;
                        tableBody.appendChild(noMatchRow);
                    } else {
                        noMatchRow.querySelector('td').innerHTML = `
                            <span class="material-symbols-outlined" style="font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 8px;">search_off</span>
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

        document.querySelectorAll('.edit-trigger-btn').forEach(btn => {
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