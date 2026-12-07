<style>
    /* CMS USERS DASHBOARD & MODAL STYLES */
    :root { --primary-color: #2563eb; --primary-hover: #1d4ed8; --primary-light: #eff6ff; --danger-color: #ef4444; --danger-hover: #dc2626; --danger-light: #fef2f2; --text-dark: #0f172a; --text-medium: #475569; --text-muted: #64748b; --border-color: #e2e8f0; --bg-card: #ffffff; --bg-subtle: #f8fafc; --radius-sm: 6px; --radius-md: 10px; --radius-lg: 16px; --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05); --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }

    /* Section Header */
    .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; gap: 1rem; flex-wrap: wrap; }
    .section-header h2 { font-size: 1.5rem; font-weight: 700; color: var(--text-dark); margin: 0; }
    
    /* Core Buttons */
    .icon-btn.action-accent-btn { display: inline-flex; align-items: center; gap: 0.5rem; background-color: var(--primary-color); color: #ffffff; border: none; border-radius: var(--radius-sm); padding: 0.625rem 1.125rem; font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: var(--transition); box-shadow: var(--shadow-sm); }
    .icon-btn.action-accent-btn:hover { background-color: var(--primary-hover); box-shadow: var(--shadow-md); transform: translateY(-1px); }
    .action-icon { width: 18px; height: 18px; stroke: currentColor; }
    .action-container { display: flex; align-items: center; justify-content: center; gap: 0.5rem; }
    .action-ui-btn { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-medium); cursor: pointer; text-decoration: none; transition: var(--transition); }
    .action-ui-btn .material-symbols-outlined { font-size: 18px; }
    .edit-user-btn:hover { border-color: var(--primary-color); color: var(--primary-color); background-color: var(--primary-light); }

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

    /* Role Badges */
    .badge { display: inline-block; padding: 0.25rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; text-transform: capitalize; border: 1px solid transparent; }
    .badge-administrator { background-color: var(--danger-light); color: var(--danger-color); border-color: #fecaca; }
    .badge-subscriber { background-color: var(--primary-light); color: var(--primary-color); border-color: #bfdbfe; }

    /* Global Viewport Modal Component */
    .user-modal-overlay { position: fixed; inset: 0; background-color: rgba(15, 23, 42, 0.5); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; z-index: 99999; opacity: 0; visibility: hidden; transition: var(--transition); padding: 1rem; }
    .user-modal-overlay.active { opacity: 1; visibility: visible; }
    .user-modal-card { background: var(--bg-card); width: 100%; max-width: 650px; max-height: 90vh; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); display: flex; flex-direction: column; overflow: hidden; transform: scale(0.95); transition: var(--transition); }
    .user-modal-overlay.active .user-modal-card { transform: scale(1); }
    
    .user-modal-header { display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-color); }
    .user-modal-header h3 { margin: 0; font-size: 1.125rem; font-weight: 600; color: var(--text-dark); }
    .user-modal-close-btn { background: transparent; border: none; color: var(--text-muted); cursor: pointer; padding: 0.25rem; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; transition: var(--transition); }
    .user-modal-close-btn:hover { color: var(--text-dark); background-color: var(--bg-subtle); }
    
    .user-modal-form { padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column; gap: 1.25rem; }

    /* Alert Boxes */
    .modal-alert-box { padding: 0.875rem 1rem; border-radius: var(--radius-sm); font-size: 0.875rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; }
    .error-alert { background-color: var(--danger-light); color: var(--danger-hover); border: 1px solid #fecaca; }
    .success-alert { background-color: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }

    /* Form Controls & Layout */
    .form-row-2col { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
    .form-group label { font-size: 0.875rem; font-weight: 600; color: var(--text-dark); }
    .form-group input[type="text"], .form-group input[type="email"], .form-group input[type="tel"], .form-group input[type="password"], .form-group select { width: 100%; padding: 0.625rem 0.875rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.875rem; color: var(--text-dark); background-color: var(--bg-card); box-sizing: border-box; transition: var(--transition); }
    .form-group input:focus, .form-group select:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15); }
    
    .disabled-input-look { background-color: var(--bg-subtle) !important; cursor: not-allowed; color: var(--text-muted) !important; }

    /* Modal Footer */
    .user-modal-footer { display: flex; justify-content: flex-end; gap: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--border-color); }
    .modal-cancel-btn { padding: 0.625rem 1rem; border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-medium); font-size: 0.875rem; font-weight: 600; border-radius: var(--radius-sm); cursor: pointer; transition: var(--transition); }
    .modal-cancel-btn:hover { background-color: var(--bg-subtle); }
    .modal-submit-btn { padding: 0.625rem 1.25rem; border: none; background-color: var(--primary-color); color: #ffffff; font-size: 0.875rem; font-weight: 600; border-radius: var(--radius-sm); cursor: pointer; transition: var(--transition); }
    .modal-submit-btn:hover { background-color: var(--primary-hover); }

    /* Mobile Responsive Breakpoints */
    @media (max-width: 640px) {
        .section-header { flex-direction: column; align-items: stretch; }
        .icon-btn.action-accent-btn { justify-content: center; width: 100%; }
        .form-row-2col { grid-template-columns: 1fr; }
        .user-modal-card { max-height: 95vh; }
        .user-modal-footer { flex-direction: column-reverse; }
        .modal-cancel-btn, .modal-submit-btn { width: 100%; }
    }
</style>

<section id="system-users" class="dashboard-section">
    <div class="section-header">
        <h2>Registered System Users Directory</h2>
        <button class="icon-btn action-accent-btn" id="modalOpenUserBtn" aria-label="Add User">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="action-icon">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="8.5" cy="7" r="4"></circle>
                <line x1="20" y1="8" x2="20" y2="14"></line>
                <line x1="23" y1="11" x2="17" y2="11"></line>
            </svg>
            <span class="text-btn">Add User</span>
        </button>
    </div>

    <div class="cms-table-card">
        <div class="cms-card-heading">Security Accounts Syncing Logs</div>
        <div class="table-responsive-wrapper">
            <table class="cms-table">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Email Address</th>
                        <th>Role</th>
                        <th>Timestamp Logged-In</th>
                        <th>Timestamp Logged-Out</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users_list) || !is_array($users_list)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 40px 20px;">
                                <span class="material-symbols-outlined" style="font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 8px;">manage_accounts</span>
                                No profile indexes populated matching framework standard variables.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users_list as $userProfileItem): ?>
                            <?php $fullName = trim(($userProfileItem['first_name'] ?? '') . ' ' . ($userProfileItem['last_name'] ?? '')); ?>
                            <tr>
                                <td style="font-weight: 600; color: var(--text-dark);"><?= htmlspecialchars($fullName) ?></td>
                                <td style="color: var(--text-medium);"><?= htmlspecialchars($userProfileItem['email'] ?? '') ?></td>
                                <td>
                                    <span class="badge badge-<?= (($userProfileItem['role'] ?? '') === 'administrator') ? 'administrator' : 'subscriber' ?>">
                                        <?= htmlspecialchars($userProfileItem['role'] ?? 'user') ?>
                                    </span>
                                </td>
                                <td style="color: var(--text-muted); font-size: 0.85rem;">
                                    <?= htmlspecialchars($userProfileItem['last_login_at'] ?? 'N/A') ?>
                                </td>
                                <td style="color: var(--text-muted); font-size: 0.85rem;">
                                    <?= htmlspecialchars($userProfileItem['last_logout_at'] ?? 'N/A') ?>
                                </td>
                                <td>
                                    <div class="action-container">
                                        <button type="button"
                                                class="action-ui-btn edit-user-btn"
                                                title="Edit User"
                                                aria-label="Edit User <?= htmlspecialchars($fullName) ?>"
                                                data-user-id="<?= (int) ($userProfileItem['id'] ?? 0) ?>"
                                                data-user-fname="<?= htmlspecialchars($userProfileItem['first_name'] ?? '') ?>"
                                                data-user-lname="<?= htmlspecialchars($userProfileItem['last_name'] ?? '') ?>"
                                                data-user-email="<?= htmlspecialchars($userProfileItem['email'] ?? '') ?>">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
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

<div class="user-modal-overlay" id="userModalOverlay">
    <div class="user-modal-card">
        <div class="user-modal-header">
            <h3>Add New System User</h3>
            <button type="button" class="user-modal-close-btn" id="modalCloseUserBtn" title="Close Modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form action="dashboard.php?tab=system-users" method="POST" class="user-modal-form">
            <input type="hidden" name="action" value="register_user_cms">

            <?php if (!empty($error)): ?>
                <div class="modal-alert-box error-alert">
                    ⚠️ <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="modal-alert-box success-alert">
                    ✓ <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <div class="form-row-2col">
                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" required 
                            value="<?= isset($_POST['first_name']) && empty($success) ? htmlspecialchars($_POST['first_name']) : '' ?>" 
                            placeholder="John" autocomplete="given-name">
                </div>

                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" required 
                            value="<?= isset($_POST['last_name']) && empty($success) ? htmlspecialchars($_POST['last_name']) : '' ?>" 
                            placeholder="Doe" autocomplete="family-name">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required 
                        value="<?= isset($_POST['email']) && empty($success) ? htmlspecialchars($_POST['email']) : '' ?>" 
                        placeholder="you@example.com" autocomplete="email">
            </div>

            <div class="form-row-2col">
                <div class="form-group">
                    <label for="contact_number">Contact Number</label>
                    <input type="tel" id="contact_number" name="contact_number" required 
                            value="<?= isset($_POST['contact_number']) && empty($success) ? htmlspecialchars($_POST['contact_number']) : '' ?>" 
                            placeholder="e.g., 09123456789" autocomplete="tel">
                </div>

                <div class="form-group">
                    <label for="role">User Authority Level / Role</label>
                    <?php if (isset($adminExists) && $adminExists): ?>
                        <input type="text" value="Subscriber" disabled class="disabled-input-look">
                        <input type="hidden" name="role" value="subscriber">
                    <?php else: ?>
                        <select id="role" name="role" required>
                            <option value="subscriber" <?= (isset($_POST['role']) && $_POST['role'] === 'subscriber') ? 'selected' : '' ?>>Subscriber</option>
                            <option value="administrator" <?= (isset($_POST['role']) && $_POST['role'] === 'administrator') ? 'selected' : '' ?>>Administrator</option>
                        </select>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <label for="address">Home Address</label>
                <input type="text" id="address" name="address" required 
                        value="<?= isset($_POST['address']) && empty($success) ? htmlspecialchars($_POST['address']) : '' ?>" 
                        placeholder="Street, City, Province" autocomplete="street-address">
            </div>

            <div class="form-row-2col">
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required 
                            placeholder="Minimum 8 characters" autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required 
                            placeholder="Repeat password" autocomplete="new-password">
                </div>
            </div>

            <div class="user-modal-footer">
                <button type="button" class="modal-cancel-btn" id="modalCancelUserBtn">Cancel</button>
                <button type="submit" class="modal-submit-btn">Create Account</button>
            </div>
        </form>
    </div>
</div>

<div class="user-modal-overlay" id="editUserModalOverlay">
    <div class="user-modal-card" style="max-width: 520px;">
        <div class="user-modal-header">
            <h3>Edit User Profile</h3>
            <button type="button" class="user-modal-close-btn" id="modalCloseEditUserBtn" title="Close Modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form action="dashboard.php?tab=system-users" method="POST" class="user-modal-form">
            <input type="hidden" name="action" value="update_user_cms">
            <input type="hidden" name="user_id" id="editUserId" value="<?= !empty($editUserError) ? htmlspecialchars((string) ($_POST['user_id'] ?? '')) : '' ?>">

            <?php if (!empty($editUserError)): ?>
                <div class="modal-alert-box error-alert">
                    ⚠️ <?= htmlspecialchars($editUserError) ?>
                </div>
            <?php endif; ?>

            <div class="form-row-2col">
                <div class="form-group">
                    <label for="editFirstName">First Name</label>
                    <input type="text" id="editFirstName" name="first_name" required
                           value="<?= !empty($editUserError) ? htmlspecialchars($_POST['first_name'] ?? '') : '' ?>"
                           placeholder="First Name" autocomplete="given-name">
                </div>

                <div class="form-group">
                    <label for="editLastName">Last Name</label>
                    <input type="text" id="editLastName" name="last_name" required
                           value="<?= !empty($editUserError) ? htmlspecialchars($_POST['last_name'] ?? '') : '' ?>"
                           placeholder="Last Name" autocomplete="family-name">
                </div>
            </div>

            <div class="form-group">
                <label for="editNewEmail">Email Address</label>
                <input type="email" id="editNewEmail" name="new_email" required
                       value="<?= !empty($editUserError) ? htmlspecialchars($_POST['new_email'] ?? '') : '' ?>"
                       placeholder="name@example.com" autocomplete="email">
            </div>

            <div class="user-modal-footer">
                <button type="button" class="modal-cancel-btn" id="modalCancelEditUserBtn">Cancel</button>
                <button type="submit" class="modal-submit-btn">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const bindUserModal = (overlayId, closeIds) => {
            const overlay = document.getElementById(overlayId);
            if (!overlay) return { overlay: null, open: () => {}, close: () => {} };

            // Keep modal backdrop at the body root so blur covers the full viewport.
            document.body.appendChild(overlay);

            const open = () => {
                overlay.classList.add('active');
                document.body.classList.add('modal-open');
            };

            const close = () => {
                overlay.classList.remove('active');
                if (!document.querySelector('.user-modal-overlay.active')) {
                    document.body.classList.remove('modal-open');
                }
            };

            closeIds.forEach((id) => {
                const btn = document.getElementById(id);
                if (btn) btn.addEventListener('click', close);
            });

            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) close();
            });

            return { overlay, open, close };
        };

        const addUserModal = bindUserModal('userModalOverlay', ['modalCloseUserBtn', 'modalCancelUserBtn']);
        const openUserBtn = document.getElementById('modalOpenUserBtn');
        if (openUserBtn) openUserBtn.addEventListener('click', addUserModal.open);

        const editUserModal = bindUserModal('editUserModalOverlay', ['modalCloseEditUserBtn', 'modalCancelEditUserBtn']);
        const editUserId = document.getElementById('editUserId');
        const editFirstName = document.getElementById('editFirstName');
        const editLastName = document.getElementById('editLastName');
        const editNewEmail = document.getElementById('editNewEmail');

        document.querySelectorAll('#system-users .edit-user-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (editUserId) editUserId.value = btn.getAttribute('data-user-id') || '';
                if (editFirstName) editFirstName.value = btn.getAttribute('data-user-fname') || '';
                if (editLastName) editLastName.value = btn.getAttribute('data-user-lname') || '';
                if (editNewEmail) editNewEmail.value = btn.getAttribute('data-user-email') || '';
                editUserModal.open();
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (addUserModal.overlay && addUserModal.overlay.classList.contains('active')) addUserModal.close();
                if (editUserModal.overlay && editUserModal.overlay.classList.contains('active')) editUserModal.close();
            }
        });

        // Auto-reopen modal if validation errors occur during user creation or profile editing
        <?php if (!empty($error) && isset($_POST['action']) && $_POST['action'] === 'register_user_cms'): ?>
            addUserModal.open();
        <?php endif; ?>
        <?php if (!empty($editUserError)): ?>
            editUserModal.open();
        <?php endif; ?>
    });
</script>