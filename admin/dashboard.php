<?php

// 1. Authenticate and initialize database connections
require_once __DIR__ . '/functions.php';

?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>CMS Administrative Workspace - EDTEC</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>

    <style>
        /* Theme Variables & Design System */
        :root { 
            --page-bg: #f8fafc; 
            --card-bg: #ffffff; 
            --card-border: rgba(226, 232, 240, 0.9); 
            --sidebar-bg: #ffffff; 
            --sidebar-border: rgba(226, 232, 240, 0.8); 
            --sidebar-hover: #f1f5f9; 
            --sidebar-active-bg: rgba(79, 70, 229, 0.08); 
            --sidebar-active-border: #4f46e5; 
            --text-main: #0f172a; 
            --text-subtle: #64748b; 
            --accent-primary: #4f46e5; 
            --accent-primary-hover: #4338ca; 
            --accent-amber: #f59e0b; 
            --badge-bg: rgba(79, 70, 229, 0.08); 
            --badge-border: rgba(79, 70, 229, 0.2); 
            --badge-text: #4f46e5; 
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); 
            --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.08); 
            --shadow-lg: 0 20px 25px -5px rgba(15, 23, 42, 0.12); 
            --danger-bg: #fef2f2; 
            --danger-text: #991b1b; 
            --danger-border: #fecaca; 
            --success-bg: #f0fdf4; 
            --success-text: #166534; 
            --success-border: #bbf7d0; 
        }

        [data-theme="dark"], body.dark { 
            --page-bg: #020617; 
            --card-bg: #0f172a; 
            --card-border: rgba(255, 255, 255, 0.08); 
            --sidebar-bg: #0f172a; 
            --sidebar-border: rgba(255, 255, 255, 0.08); 
            --sidebar-hover: #1e293b; 
            --sidebar-active-bg: rgba(99, 102, 241, 0.18); 
            --sidebar-active-border: #6366f1; 
            --text-main: #f8fafc; 
            --text-subtle: #94a3b8; 
            --accent-primary: #6366f1; 
            --accent-primary-hover: #818cf8; 
            --accent-amber: #fbbf24; 
            --badge-bg: rgba(99, 102, 241, 0.15); 
            --badge-border: rgba(99, 102, 241, 0.3); 
            --badge-text: #a5b4fc; 
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.3); 
            --shadow-md: 0 10px 25px -5px rgba(0, 0, 0, 0.4); 
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.6); 
            --danger-bg: rgba(127, 29, 29, 0.3); 
            --danger-text: #fca5a5; 
            --danger-border: rgba(239, 68, 68, 0.3); 
            --success-bg: rgba(20, 83, 45, 0.3); 
            --success-text: #86efac; 
            --success-border: rgba(34, 197, 94, 0.3); 
        }

        *, *::before, *::after { box-sizing: border-box; }

        html, body { margin: 0; padding: 0; width: 100%; min-height: 100vh; background-color: var(--page-bg); color: var(--text-main); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; transition: background-color 0.3s ease, color 0.3s ease; }

        /* Outer CMS Wrapper Layout */
        .cms-wrapper { max-width: 1440px; margin: 0 auto; padding: 1.5rem 1.25rem 2rem; width: 100%; }

        /* Control Panel Header Row */
        .cms-header-row { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid var(--card-border); }
        .cms-header-row h1 { font-size: clamp(1.4rem, 2.5vw, 2.2rem); font-weight: 800; color: var(--text-main); margin: 0 0 0.35rem 0; letter-spacing: -0.02em; line-height: 1.2; }
        .welcome-badge { display: inline-flex; align-items: center; gap: 0.5rem; font-size: clamp(0.8rem, 1.8vw, 0.9rem); color: var(--text-subtle); background-color: var(--badge-bg); border: 1px solid var(--badge-border); padding: 0.35rem 0.85rem; border-radius: 9999px; font-weight: 500; word-break: break-word; }
        .welcome-badge strong { color: var(--badge-text); font-weight: 700; }

        /* Global Flash Messages */
        .flash-alert { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 0.85rem 1rem; border-radius: 12px; border: 1px solid; font-size: 0.9rem; font-weight: 500; margin-bottom: 1.25rem; box-shadow: var(--shadow-sm); animation: containerFadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .flash-close { background: transparent; border: none; font-size: 1.35rem; line-height: 1; cursor: pointer; color: inherit; opacity: 0.7; padding: 0 0.25rem; transition: opacity 0.2s ease; }
        .flash-close:hover { opacity: 1; }

        /* Dashboard Top Navigation Layout Architecture */
        .dashboard-layout { display: flex; flex-direction: column; gap: 1.25rem; }

        /* Top Navigation Menu */
        .navbar-menu { background-color: var(--sidebar-bg); border: 1px solid var(--sidebar-border); border-radius: 16px; padding: 0.5rem; box-shadow: var(--shadow-sm); position: sticky; top: 0.5rem; z-index: 10; transition: z-index 0.2s ease; }
        
        /* Push navbar behind active modals */
        body.modal-open .navbar-menu { z-index: 0 !important; }

        .navbar-menu ul { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: row; flex-wrap: wrap; align-items: center; gap: 0.35rem; }
        .navbar-menu li { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 0.95rem; border-radius: 10px; color: var(--text-subtle); font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: all 0.2s ease; user-select: none; border-bottom: 3px solid transparent; }
        .navbar-menu li:hover { background-color: var(--sidebar-hover); color: var(--text-main); }
        .navbar-menu li.active { background-color: var(--sidebar-active-bg); color: var(--accent-primary); border-bottom-color: var(--sidebar-active-border); }
        .navbar-menu li .material-symbols-outlined { font-size: 1.2rem; transition: color 0.2s ease; }
        .navbar-menu li.active .material-symbols-outlined { color: var(--accent-primary); }

        /* Main Content View Container */
        .dashboard-content { background-color: var(--card-bg); border: 1px solid var(--card-border); border-radius: 20px; padding: 1.5rem; box-shadow: var(--shadow-sm); min-height: 450px; }

        /* Dynamic Section Router */
        .dashboard-section { display: none; opacity: 0; transform: translateY(10px); transition: opacity 0.3s ease, transform 0.3s ease; }
        .dashboard-section.active { display: block; opacity: 1; transform: translateY(0); }

        /* Keyframe Fade Animation */
        @keyframes containerFadeIn { 0% { opacity: 0; transform: translateY(12px); } 100% { opacity: 1; transform: translateY(0); } }

        /* Responsive Breakpoints */
        @media screen and (max-width: 1024px) {
            .cms-wrapper { padding: 1.25rem 1rem 1.5rem; }
            .navbar-menu ul { flex-wrap: nowrap; overflow-x: auto; padding-bottom: 0.25rem; -webkit-overflow-scrolling: touch; }
            .navbar-menu li { flex-shrink: 0; white-space: nowrap; }
        }

        @media screen and (max-width: 768px) {
            .cms-wrapper { padding: 1rem 0.75rem 1.25rem; }
            .dashboard-content { padding: 1rem; border-radius: 14px; min-height: auto; }
            .navbar-menu { border-radius: 12px; padding: 0.4rem; top: 0.25rem; }
        }

        @media screen and (max-width: 480px) {
            .cms-wrapper { padding: 0.75rem 0.5rem 1rem; }
            .cms-header-row { margin-bottom: 0.85rem; padding-bottom: 0.75rem; flex-direction: column; align-items: flex-start; gap: 0.5rem; }
            .welcome-badge { width: 100%; box-sizing: border-box; }
            .dashboard-layout { gap: 0.85rem; }
            .dashboard-content { padding: 0.85rem; border-radius: 12px; }
        }
    </style>
</head>

<body>

    <?php include dirname(__DIR__) . '/header.php'; ?>

    <div class="cms-wrapper">
        <div class="cms-header-row">
            <div>
                <h1>Control Panel Management</h1>
                <div class="welcome-badge">
                    Logged-In: <strong><?= htmlspecialchars(trim(($currentUser['first_name'] ?? '') . ' ' . ($currentUser['last_name'] ?? ''))) ?: 'Administrator Entity' ?></strong> 
                    (<?= htmlspecialchars($currentUser['email'] ?? 'System Context') ?>)
                </div>
            </div>
        </div>

        <?php if (!empty($modalSuccess)): ?>
        <div class="flash-alert" id="flashModalSuccess" style="background-color: var(--success-bg); color: var(--success-text); border-color: var(--success-border);">
            <span><?= htmlspecialchars($modalSuccess) ?></span>
            <button class="flash-close" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
        <?php endif; ?>

        <?php if (!empty($modalError)): ?>
        <div class="flash-alert" id="flashModalError" style="background-color: var(--danger-bg); color: var(--danger-text); border-color: var(--danger-border);">
            <span><?= htmlspecialchars($modalError) ?></span>
            <button class="flash-close" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
        <?php endif; ?>

        <?php if (!empty($messageSuccess)): ?>
        <div class="flash-alert" id="flashMessageSuccess" style="background-color: var(--success-bg); color: var(--success-text); border-color: var(--success-border);">
            <span><?= htmlspecialchars($messageSuccess) ?></span>
            <button class="flash-close" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
        <?php endif; ?>

        <?php if (!empty($messageError)): ?>
        <div class="flash-alert" id="flashMessageError" style="background-color: var(--danger-bg); color: var(--danger-text); border-color: var(--danger-border);">
            <span><?= htmlspecialchars($messageError) ?></span>
            <button class="flash-close" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
        <?php endif; ?>

        <div class="dashboard-layout">
            <nav class="navbar-menu">
                <ul>
                    <li data-target="manage-articles">
                        <span class="material-symbols-outlined">article</span>Articles
                    </li>
                    <li data-target="manage-about">
                        <span class="material-symbols-outlined">info</span>About Us
                    </li>
                    <li data-target="manage-courses">
                        <span class="material-symbols-outlined">topic</span>Course
                    </li>
                    <li data-target="manage-officers">
                        <span class="material-symbols-outlined">people</span>Officers
                    </li>
                    <li data-target="manage-contact">
                        <span class="material-symbols-outlined">contact_page</span>Contact Us
                    </li>
                    <li data-target="manage-administrative">
                        <span class="material-symbols-outlined">policy</span>Administrative Rules
                    </li>
                    <li data-target="manage-footer">
                        <span class="material-symbols-outlined">page_footer</span>Footer
                    </li>
                    <li data-target="system-users">
                        <span class="material-symbols-outlined">group</span>System User
                    </li>
                </ul>
            </nav>

            <main class="dashboard-content">
                
                <section id="manage-articles" class="dashboard-section">
                    <?php include dirname(__DIR__) . '/admin/cms-articles.php'; ?>
                </section>

                <section id="manage-about" class="dashboard-section">
                    <?php include dirname(__DIR__) . '/admin/cms-about.php'; ?>
                </section>

                <section id="manage-courses" class="dashboard-section">
                    <?php include dirname(__DIR__) . '/admin/cms-courses.php'; ?>
                </section>

                <section id="manage-officers" class="dashboard-section">
                    <?php include dirname(__DIR__) . '/admin/cms-officers.php'; ?>
                </section>

                <section id="manage-contact" class="dashboard-section">
                    <?php include dirname(__DIR__) . '/admin/cms-contact.php'; ?>
                </section>

                <section id="manage-administrative" class="dashboard-section">
                    <?php include dirname(__DIR__) . '/admin/cms-administrative-rules.php'; ?>
                </section>

                <section id="system-users" class="dashboard-section">
                    <?php include dirname(__DIR__) . '/admin/cms-users.php'; ?>
                </section>

                <section id="manage-footer" class="dashboard-section">
                    <?php include dirname(__DIR__) . '/admin/cms-footer.php'; ?>
                </section>

            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // Navbar Navigation Logic Elements
            const navItems = document.querySelectorAll('.navbar-menu li');
            const sections = document.querySelectorAll('.dashboard-section');

            // Switcher helper function
            const switchTab = (targetId) => {
                navItems.forEach(nav => {
                    if (nav.getAttribute('data-target') === targetId) {
                        nav.classList.add('active');
                    } else {
                        nav.classList.remove('active');
                    }
                });

                sections.forEach(sec => {
                    if (sec.id === targetId) {
                        sec.classList.add('active');
                    } else {
                        sec.classList.remove('active');
                    }
                });
            };

            // Read URL parameters on load to preserve navigation state across updates
            const urlParams = new URLSearchParams(window.location.search);
            let activeTab = 'manage-articles'; // Default View

            if (urlParams.has('about_updated')) {
                activeTab = 'manage-about';
            } else if (urlParams.has('footer_updated')) {
                activeTab = 'manage-footer';
            } else if (urlParams.has('user_updated') || urlParams.has('user_added')) {
                activeTab = 'system-users';
            } else if (urlParams.has('articles_updated') || urlParams.has('edit_id')) {
                activeTab = 'manage-articles';
            } else if (urlParams.has('courses_updated')) {
                activeTab = 'manage-courses';
            } else if (urlParams.has('officers_updated')) {
                activeTab = 'manage-officers';
            } else if (urlParams.has('contact_updated')) {
                activeTab = 'manage-contact';
            } else if (urlParams.has('rules_updated')) {
                activeTab = 'manage-administrative';
            } else if (urlParams.has('tab')) {
                activeTab = urlParams.get('tab');
            }

            // Execute initial tab view assignment
            switchTab(activeTab);

            // Handle client-side clicks on menu navigation tabs
            navItems.forEach(item => {
                item.addEventListener('click', () => {
                    const targetId = item.getAttribute('data-target');
                    switchTab(targetId);
                });
            });

            // Modal Controls Initialization
            const modalOverlay = document.getElementById('postModalOverlay');
            const openBtn = document.getElementById('modalOpenBtn');
            const closeBtn = document.getElementById('modalCloseBtn');
            const cancelBtn = document.getElementById('modalCancelBtn');

            const openModal = () => {
                if (modalOverlay) {
                    modalOverlay.classList.add('active');
                }
                document.body.classList.add('modal-open');
            };

            const closeModal = () => {
                if (modalOverlay) {
                    modalOverlay.classList.remove('active');
                }
                document.body.classList.remove('modal-open');

                if (window.location.search.includes('edit_id=')) {
                    window.location.href = 'dashboard.php';
                }
            };

            if (modalOverlay) {
                // Check if modal is active on page load
                if (modalOverlay.classList.contains('active')) {
                    document.body.classList.add('modal-open');
                }

                if (openBtn) openBtn.addEventListener('click', openModal);
                if (closeBtn) closeBtn.addEventListener('click', closeModal);
                if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

                modalOverlay.addEventListener('click', (e) => {
                    if (e.target === modalOverlay) closeModal();
                });
            }

            // Flash Messaging Runtime Closes automatically after 4.5 seconds
            const flashAlerts = document.querySelectorAll('.flash-alert');
            flashAlerts.forEach(flash => {
                setTimeout(() => { 
                    flash.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    flash.style.opacity = '0'; 
                    flash.style.transform = 'translateY(-10px)';
                    setTimeout(() => flash.remove(), 400); 
                }, 4500);
            });

            // Tab Component Routing logic inside overlay modals
            const tabButtons = document.querySelectorAll('.upload-tabs .tab-btn');
            const uploadSlots = document.querySelectorAll('.upload-slot');

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');

                    const targetId = button.getAttribute('data-target');
                    uploadSlots.forEach(slot => {
                        slot.classList.remove('active');
                        if (slot.id === targetId) {
                            slot.classList.add('active');
                        }
                    });

                    const postImageFile = document.getElementById('postImageFile');
                    const selectedName = document.getElementById('file-selected-name');
                    const postImageURL = document.getElementById('postImageURL');

                    if (targetId === 'url-mode') {
                        if (postImageFile) postImageFile.value = "";
                        if (selectedName) selectedName.textContent = "";
                    } else {
                        if (postImageURL) postImageURL.value = "";
                    }
                });
            });

            // Tracking and reflecting chosen file uploads cleanly
            const fileInput = document.getElementById('postImageFile');
            const fileNameIndicator = document.getElementById('file-selected-name');

            if (fileInput && fileNameIndicator) {
                fileInput.addEventListener('change', (e) => {
                    if (e.target.files.length > 0) {
                        fileNameIndicator.textContent = `✓ Selected asset file: ${e.target.files[0].name}`;
                    } else {
                        fileNameIndicator.textContent = "";
                    }
                });
            }
        });
    </script>
    
</body>
</html>