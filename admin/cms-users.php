<?php
$userInputClasses = "w-full py-[0.625rem] px-[0.875rem] border border-slate-200 dark:border-white/14 rounded-md font-sans text-sm text-slate-900 dark:text-slate-50 bg-white dark:bg-slate-950 box-border transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] focus:outline-none focus:border-blue-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.15)]";
$userLabelClasses = "text-sm font-semibold text-slate-900 dark:text-slate-50";
?>

<section id="system-users" class="dashboard-section hidden opacity-0 translate-y-2.5 transition-[opacity,transform] duration-300 ease-in-out [&.active]:block [&.active]:opacity-100 [&.active]:translate-none [&.active]:animate-dash-reveal">
    <div class="flex justify-between items-center mb-6 gap-4 flex-wrap max-[640px]:flex-col max-[640px]:items-stretch">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-50 m-0">Registered System Users Directory</h2>
        <button class="inline-flex items-center gap-2 bg-blue-600 dark:bg-indigo-500 text-white border-0 rounded-md py-[0.625rem] px-[1.125rem] text-sm font-semibold cursor-pointer transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] hover:bg-blue-700 dark:hover:bg-indigo-400 hover:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06)] hover:-translate-y-px max-[640px]:justify-center max-[640px]:w-full" id="modalOpenUserBtn" aria-label="Add User">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-[18px] h-[18px] stroke-current">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="8.5" cy="7" r="4"></circle>
                <line x1="20" y1="8" x2="20" y2="14"></line>
                <line x1="23" y1="11" x2="17" y2="11"></line>
            </svg>
            <span class="font-sans">Add User</span>
        </button>
    </div>

    <div class="font-sans bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-[10px] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] overflow-hidden">
        <div class="py-4 px-5 font-semibold text-[0.95rem] text-slate-900 dark:text-slate-50 border-b border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-slate-800">Security Accounts Syncing Logs</div>
        <div class="w-full overflow-x-auto [-webkit-overflow-scrolling:touch]">
            <table class="w-full border-collapse text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-white/10">
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Full Name</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Email Address</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Role</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Timestamp Logged-In</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Timestamp Logged-Out</th>
                        <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users_list) || !is_array($users_list)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-slate-500 dark:text-slate-400 py-10 px-5">
                                <span class="material-symbols-outlined !text-[48px] text-slate-300 dark:text-slate-600 !block mb-2">manage_accounts</span>
                                No profile indexes populated matching framework standard variables.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users_list as $userProfileItem): ?>
                            <?php
                                $fullName = trim(($userProfileItem['first_name'] ?? '') . ' ' . ($userProfileItem['last_name'] ?? ''));
                                $isAdminRole = (($userProfileItem['role'] ?? '') === 'administrator');
                            ?>
                            <tr class="transition-colors duration-150 hover:bg-slate-50 dark:hover:bg-slate-800/60 [&:not(:last-child)>td]:border-b [&:not(:last-child)>td]:border-slate-200 dark:[&:not(:last-child)>td]:border-white/10">
                                <td class="p-4 font-semibold text-slate-900 dark:text-slate-50 align-middle"><?= htmlspecialchars($fullName) ?></td>
                                <td class="p-4 text-slate-600 dark:text-slate-300 align-middle"><?= htmlspecialchars($userProfileItem['email'] ?? '') ?></td>
                                <td class="p-4 align-middle">
                                    <span class="inline-block py-1 px-[0.625rem] rounded-full text-xs font-semibold capitalize border <?= $isAdminRole ? 'bg-red-50 dark:bg-red-500/15 text-red-500 dark:text-red-300 border-red-200 dark:border-red-500/30' : 'bg-blue-50 dark:bg-indigo-500/15 text-blue-600 dark:text-indigo-300 border-blue-200 dark:border-indigo-500/30' ?>">
                                        <?= htmlspecialchars($userProfileItem['role'] ?? 'user') ?>
                                    </span>
                                </td>
                                <td class="p-4 text-slate-500 dark:text-slate-400 text-[0.85rem] align-middle">
                                    <?= htmlspecialchars($userProfileItem['last_login_at'] ?? 'N/A') ?>
                                </td>
                                <td class="p-4 text-slate-500 dark:text-slate-400 text-[0.85rem] align-middle">
                                    <?= htmlspecialchars($userProfileItem['last_logout_at'] ?? 'N/A') ?>
                                </td>
                                <td class="p-4 align-middle">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button"
                                                class="edit-user-btn inline-flex items-center justify-center w-[34px] h-[34px] rounded-md border border-slate-200 dark:border-white/12 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 cursor-pointer no-underline transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] hover:border-blue-600 dark:hover:border-indigo-400 hover:text-blue-600 dark:hover:text-indigo-300 hover:bg-blue-50 dark:hover:bg-indigo-500/16"
                                                title="Edit User"
                                                aria-label="Edit User <?= htmlspecialchars($fullName) ?>"
                                                data-user-id="<?= (int) ($userProfileItem['id'] ?? 0) ?>"
                                                data-user-fname="<?= htmlspecialchars($userProfileItem['first_name'] ?? '') ?>"
                                                data-user-lname="<?= htmlspecialchars($userProfileItem['last_name'] ?? '') ?>"
                                                data-user-email="<?= htmlspecialchars($userProfileItem['email'] ?? '') ?>">
                                            <span class="material-symbols-outlined !text-[18px]">edit</span>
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

<div class="user-modal-overlay group/usermodal fixed inset-0 bg-slate-900/50 dark:bg-slate-950/75 backdrop-blur-xs flex items-center justify-center z-[99999] opacity-0 invisible [&.active]:opacity-100 [&.active]:visible transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] p-4" id="userModalOverlay">
    <div class="bg-white dark:bg-slate-900 border border-transparent dark:border-white/10 w-full max-w-[650px] max-h-[90vh] max-[640px]:max-h-[95vh] rounded-2xl shadow-[0_10px_25px_-5px_rgba(0,0,0,0.1),0_8px_10px_-6px_rgba(0,0,0,0.1)] flex flex-col overflow-hidden scale-95 group-[.active]/usermodal:scale-100 transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)]">
        <div class="flex items-center justify-between py-5 px-6 border-b border-slate-200 dark:border-white/10">
            <h3 class="m-0 text-lg font-semibold text-slate-900 dark:text-slate-50">Add New System User</h3>
            <button type="button" class="bg-transparent border-0 text-slate-500 dark:text-slate-400 cursor-pointer p-1 rounded-md flex items-center justify-center transition-all duration-200 hover:text-slate-900 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800" id="modalCloseUserBtn" title="Close Modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form action="dashboard.php?tab=system-users" method="POST" class="p-6 overflow-y-auto flex flex-col gap-5">
            <input type="hidden" name="action" value="register_user_cms">

            <?php if (!empty($error)): ?>
                <div class="py-[0.875rem] px-4 rounded-md text-sm font-medium flex items-center gap-2 bg-red-50 dark:bg-red-500/15 text-red-600 dark:text-red-300 border border-red-200 dark:border-red-500/35">
                    ⚠️ <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="py-[0.875rem] px-4 rounded-md text-sm font-medium flex items-center gap-2 bg-green-50 dark:bg-emerald-500/15 text-green-700 dark:text-emerald-300 border border-green-200 dark:border-emerald-500/35">
                    ✓ <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-2 gap-4 max-[640px]:grid-cols-1">
                <div class="flex flex-col gap-2">
                    <label for="first_name" class="<?= $userLabelClasses ?>">First Name</label>
                    <input type="text" id="first_name" name="first_name" class="<?= $userInputClasses ?>" required 
                            value="<?= isset($_POST['first_name']) && empty($success) ? htmlspecialchars($_POST['first_name']) : '' ?>" 
                            placeholder="John" autocomplete="given-name">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="last_name" class="<?= $userLabelClasses ?>">Last Name</label>
                    <input type="text" id="last_name" name="last_name" class="<?= $userInputClasses ?>" required 
                            value="<?= isset($_POST['last_name']) && empty($success) ? htmlspecialchars($_POST['last_name']) : '' ?>" 
                            placeholder="Doe" autocomplete="family-name">
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label for="email" class="<?= $userLabelClasses ?>">Email Address</label>
                <input type="email" id="email" name="email" class="<?= $userInputClasses ?>" required 
                        value="<?= isset($_POST['email']) && empty($success) ? htmlspecialchars($_POST['email']) : '' ?>" 
                        placeholder="you@example.com" autocomplete="email">
            </div>

            <div class="grid grid-cols-2 gap-4 max-[640px]:grid-cols-1">
                <div class="flex flex-col gap-2">
                    <label for="contact_number" class="<?= $userLabelClasses ?>">Contact Number</label>
                    <input type="tel" id="contact_number" name="contact_number" class="<?= $userInputClasses ?>" required 
                            value="<?= isset($_POST['contact_number']) && empty($success) ? htmlspecialchars($_POST['contact_number']) : '' ?>" 
                            placeholder="e.g., 09123456789" autocomplete="tel">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="role" class="<?= $userLabelClasses ?>">User Authority Level / Role</label>
                    <?php if (isset($adminExists) && $adminExists): ?>
                        <input type="text" value="Subscriber" disabled class="w-full py-[0.625rem] px-[0.875rem] border border-slate-200 dark:border-white/14 rounded-md font-sans text-sm box-border bg-slate-50 dark:bg-slate-800 cursor-not-allowed text-slate-500 dark:text-slate-400">
                        <input type="hidden" name="role" value="subscriber">
                    <?php else: ?>
                        <select id="role" name="role" class="<?= $userInputClasses ?>" required>
                            <option value="subscriber" <?= (isset($_POST['role']) && $_POST['role'] === 'subscriber') ? 'selected' : '' ?>>Subscriber</option>
                            <option value="administrator" <?= (isset($_POST['role']) && $_POST['role'] === 'administrator') ? 'selected' : '' ?>>Administrator</option>
                        </select>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label for="address" class="<?= $userLabelClasses ?>">Home Address</label>
                <input type="text" id="address" name="address" class="<?= $userInputClasses ?>" required 
                        value="<?= isset($_POST['address']) && empty($success) ? htmlspecialchars($_POST['address']) : '' ?>" 
                        placeholder="Street, City, Province" autocomplete="street-address">
            </div>

            <div class="grid grid-cols-2 gap-4 max-[640px]:grid-cols-1">
                <div class="flex flex-col gap-2">
                    <label for="password" class="<?= $userLabelClasses ?>">Password</label>
                    <input type="password" id="password" name="password" class="<?= $userInputClasses ?>" required 
                            placeholder="Minimum 8 characters" autocomplete="new-password">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="confirm_password" class="<?= $userLabelClasses ?>">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="<?= $userInputClasses ?>" required 
                            placeholder="Repeat password" autocomplete="new-password">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-200 dark:border-white/10 max-[640px]:flex-col-reverse">
                <button type="button" class="py-[0.625rem] px-4 border border-slate-200 dark:border-white/12 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 hover:bg-slate-100 dark:hover:bg-slate-700 max-[640px]:w-full" id="modalCancelUserBtn">Cancel</button>
                <button type="submit" class="py-[0.625rem] px-5 border-0 bg-blue-600 dark:bg-indigo-500 text-white font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 hover:bg-blue-700 dark:hover:bg-indigo-400 max-[640px]:w-full">Create Account</button>
            </div>
        </form>
    </div>
</div>

<div class="user-modal-overlay group/usermodal fixed inset-0 bg-slate-900/50 dark:bg-slate-950/75 backdrop-blur-xs flex items-center justify-center z-[99999] opacity-0 invisible [&.active]:opacity-100 [&.active]:visible transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] p-4" id="editUserModalOverlay">
    <div class="bg-white dark:bg-slate-900 border border-transparent dark:border-white/10 w-full max-w-[520px] max-h-[90vh] max-[640px]:max-h-[95vh] rounded-2xl shadow-[0_10px_25px_-5px_rgba(0,0,0,0.1),0_8px_10px_-6px_rgba(0,0,0,0.1)] flex flex-col overflow-hidden scale-95 group-[.active]/usermodal:scale-100 transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)]">
        <div class="flex items-center justify-between py-5 px-6 border-b border-slate-200 dark:border-white/10">
            <h3 class="m-0 text-lg font-semibold text-slate-900 dark:text-slate-50">Edit User Profile</h3>
            <button type="button" class="bg-transparent border-0 text-slate-500 dark:text-slate-400 cursor-pointer p-1 rounded-md flex items-center justify-center transition-all duration-200 hover:text-slate-900 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800" id="modalCloseEditUserBtn" title="Close Modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form action="dashboard.php?tab=system-users" method="POST" class="p-6 overflow-y-auto flex flex-col gap-5">
            <input type="hidden" name="action" value="update_user_cms">
            <input type="hidden" name="user_id" id="editUserId" value="<?= !empty($editUserError) ? htmlspecialchars((string) ($_POST['user_id'] ?? '')) : '' ?>">

            <?php if (!empty($editUserError)): ?>
                <div class="py-[0.875rem] px-4 rounded-md text-sm font-medium flex items-center gap-2 bg-red-50 dark:bg-red-500/15 text-red-600 dark:text-red-300 border border-red-200 dark:border-red-500/35">
                    ⚠️ <?= htmlspecialchars($editUserError) ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-2 gap-4 max-[640px]:grid-cols-1">
                <div class="flex flex-col gap-2">
                    <label for="editFirstName" class="<?= $userLabelClasses ?>">First Name</label>
                    <input type="text" id="editFirstName" name="first_name" class="<?= $userInputClasses ?>" required
                           value="<?= !empty($editUserError) ? htmlspecialchars($_POST['first_name'] ?? '') : '' ?>"
                           placeholder="First Name" autocomplete="given-name">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="editLastName" class="<?= $userLabelClasses ?>">Last Name</label>
                    <input type="text" id="editLastName" name="last_name" class="<?= $userInputClasses ?>" required
                           value="<?= !empty($editUserError) ? htmlspecialchars($_POST['last_name'] ?? '') : '' ?>"
                           placeholder="Last Name" autocomplete="family-name">
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label for="editNewEmail" class="<?= $userLabelClasses ?>">Email Address</label>
                <input type="email" id="editNewEmail" name="new_email" class="<?= $userInputClasses ?>" required
                       value="<?= !empty($editUserError) ? htmlspecialchars($_POST['new_email'] ?? '') : '' ?>"
                       placeholder="name@example.com" autocomplete="email">
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-200 dark:border-white/10 max-[640px]:flex-col-reverse">
                <button type="button" class="py-[0.625rem] px-4 border border-slate-200 dark:border-white/12 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 hover:bg-slate-100 dark:hover:bg-slate-700 max-[640px]:w-full" id="modalCancelEditUserBtn">Cancel</button>
                <button type="submit" class="py-[0.625rem] px-5 border-0 bg-blue-600 dark:bg-indigo-500 text-white font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 hover:bg-blue-700 dark:hover:bg-indigo-400 max-[640px]:w-full">Save Changes</button>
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