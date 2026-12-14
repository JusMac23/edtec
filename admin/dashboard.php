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
    <link rel="stylesheet" href="../public/assets/css/tailwind-site.css">
    <script src="../js/effects.js" defer></script>
</head>

<body class="m-0 p-0 w-full min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 font-sans transition-colors duration-300 ease-in-out [&.modal-open]:overflow-hidden">

    <?php include dirname(__DIR__) . '/header.php'; ?>

    <div class="max-w-[1440px] mx-auto pt-6 px-5 pb-8 w-full max-[1024px]:pt-5 max-[1024px]:px-4 max-[1024px]:pb-6 max-[768px]:pt-4 max-[768px]:px-3 max-[768px]:pb-5 max-[480px]:pt-3 max-[480px]:px-2 max-[480px]:pb-4">
        <div class="flex items-center justify-between flex-wrap gap-4 mb-5 pb-4 border-b border-slate-200/90 dark:border-white/8 max-[480px]:mb-[0.85rem] max-[480px]:pb-3 max-[480px]:flex-col max-[480px]:items-start max-[480px]:gap-2">
            <div>
                <h1 class="text-[clamp(1.4rem,2.5vw,2.2rem)] font-extrabold text-slate-900 dark:text-slate-50 mt-0 mb-[0.35rem] tracking-[-0.02em] leading-[1.2]">Control Panel Management</h1>
                <div class="inline-flex items-center gap-2 text-[clamp(0.8rem,1.8vw,0.9rem)] text-slate-500 dark:text-slate-400 bg-indigo-600/8 dark:bg-indigo-500/15 border border-indigo-600/20 dark:border-indigo-500/30 py-[0.35rem] px-[0.85rem] rounded-full font-medium break-words max-[480px]:w-full max-[480px]:box-border">
                    Logged-In: <strong class="text-indigo-600 dark:text-indigo-300 font-bold"><?= htmlspecialchars(trim(($currentUser['first_name'] ?? '') . ' ' . ($currentUser['last_name'] ?? ''))) ?: 'Administrator Entity' ?></strong> 
                    (<?= htmlspecialchars($currentUser['email'] ?? 'System Context') ?>)
                </div>
            </div>
        </div>

        <?php
            $dashFlashSuccess = "flash-alert flex items-center justify-between gap-4 py-[0.85rem] px-4 rounded-xl border text-[0.9rem] font-medium mb-5 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.05),0_2px_4px_-2px_rgba(0,0,0,0.05)] dark:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.3)] animate-flash-in bg-green-50 dark:bg-green-900/30 text-green-800 dark:text-green-300 border-green-200 dark:border-green-500/30";
            $dashFlashError = "flash-alert flex items-center justify-between gap-4 py-[0.85rem] px-4 rounded-xl border text-[0.9rem] font-medium mb-5 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.05),0_2px_4px_-2px_rgba(0,0,0,0.05)] dark:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.3)] animate-flash-in bg-red-50 dark:bg-red-900/30 text-red-800 dark:text-red-300 border-red-200 dark:border-red-500/30";
            $dashFlashClose = "bg-transparent border-0 text-[1.35rem] leading-none cursor-pointer text-inherit opacity-70 py-0 px-1 transition-opacity duration-200 ease-in-out hover:opacity-100";
            $dashTabItemClasses = "inline-flex items-center gap-2 py-[0.6rem] px-[0.95rem] rounded-[10px] text-slate-500 dark:text-slate-400 text-sm font-semibold cursor-pointer transition-all duration-200 ease-in-out select-none border-b-[3px] border-transparent hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-50 [&.active]:bg-indigo-600/8 dark:[&.active]:bg-indigo-500/18 [&.active]:text-indigo-600 dark:[&.active]:text-indigo-500 [&.active]:border-b-indigo-600 dark:[&.active]:border-b-indigo-500 [&>.material-symbols-outlined]:text-[1.2rem] [&>.material-symbols-outlined]:transition-colors [&>.material-symbols-outlined]:duration-200 [&.active>.material-symbols-outlined]:text-indigo-600 dark:[&.active>.material-symbols-outlined]:text-indigo-500 max-[1024px]:shrink-0 max-[1024px]:whitespace-nowrap";
            $dashSectionClasses = "dashboard-section hidden opacity-0 translate-y-2.5 transition-[opacity,transform] duration-300 ease-in-out [&.active]:block [&.active]:opacity-100 [&.active]:translate-none [&.active]:animate-dash-reveal";
        ?>

        <?php if (!empty($modalSuccess)): ?>
        <div class="<?= $dashFlashSuccess ?>" id="flashModalSuccess">
            <span><?= htmlspecialchars($modalSuccess) ?></span>
            <button class="<?= $dashFlashClose ?>" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
        <?php endif; ?>

        <?php if (!empty($modalError)): ?>
        <div class="<?= $dashFlashError ?>" id="flashModalError">
            <span><?= htmlspecialchars($modalError) ?></span>
            <button class="<?= $dashFlashClose ?>" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
        <?php endif; ?>

        <?php if (!empty($messageSuccess)): ?>
        <div class="<?= $dashFlashSuccess ?>" id="flashMessageSuccess">
            <span><?= htmlspecialchars($messageSuccess) ?></span>
            <button class="<?= $dashFlashClose ?>" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
        <?php endif; ?>

        <?php if (!empty($messageError)): ?>
        <div class="<?= $dashFlashError ?>" id="flashMessageError">
            <span><?= htmlspecialchars($messageError) ?></span>
            <button class="<?= $dashFlashClose ?>" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
        <?php endif; ?>

        <div class="flex flex-col gap-5 max-[480px]:gap-[0.85rem]">
            <nav class="navbar-menu bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-white/8 rounded-2xl p-2 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.05),0_2px_4px_-2px_rgba(0,0,0,0.05)] dark:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.3)] sticky top-2 z-10 transition-[z-index] duration-200 ease-in-out in-[body.modal-open]:!z-0 max-[768px]:rounded-xl max-[768px]:p-[0.4rem] max-[768px]:top-1">
                <ul class="list-none m-0 p-0 flex flex-row flex-wrap items-center gap-[0.35rem] max-[1024px]:flex-nowrap max-[1024px]:overflow-x-auto max-[1024px]:pb-1">
                    <li data-target="manage-articles" class="<?= $dashTabItemClasses ?>">
                        <span class="material-symbols-outlined">article</span>Articles
                    </li>
                    <li data-target="manage-about" class="<?= $dashTabItemClasses ?>">
                        <span class="material-symbols-outlined">info</span>About Us
                    </li>
                    <li data-target="manage-courses" class="<?= $dashTabItemClasses ?>">
                        <span class="material-symbols-outlined">topic</span>Course
                    </li>
                    <li data-target="manage-officers" class="<?= $dashTabItemClasses ?>">
                        <span class="material-symbols-outlined">people</span>Officers
                    </li>
                    <li data-target="manage-contact" class="<?= $dashTabItemClasses ?>">
                        <span class="material-symbols-outlined">contact_page</span>Contact Us
                    </li>
                    <li data-target="manage-administrative" class="<?= $dashTabItemClasses ?>">
                        <span class="material-symbols-outlined">policy</span>Administrative Rules
                    </li>
                    <li data-target="manage-footer" class="<?= $dashTabItemClasses ?>">
                        <span class="material-symbols-outlined">page_footer</span>Footer
                    </li>
                    <li data-target="system-users" class="<?= $dashTabItemClasses ?>">
                        <span class="material-symbols-outlined">group</span>System User
                    </li>
                    <li data-target="manage-enrollments" class="<?= $dashTabItemClasses ?>">
                        <span class="material-symbols-outlined">how_to_reg</span>Enrollees
                        <?php if (!empty($enrollmentCounts['pending'])): ?>
                            <span class="bg-indigo-600 dark:bg-indigo-500 text-white text-[0.7rem] py-[0.12rem] px-[0.45rem] rounded-full font-bold"><?= (int) $enrollmentCounts['pending'] ?></span>
                        <?php endif; ?>
                    </li>
                </ul>
            </nav>

            <main class="dashboard-content bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-white/8 rounded-[20px] p-6 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.05),0_2px_4px_-2px_rgba(0,0,0,0.05)] dark:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.3)] min-h-[450px] max-[768px]:p-4 max-[768px]:rounded-[14px] max-[768px]:min-h-0 max-[480px]:p-[0.85rem] max-[480px]:rounded-xl">
                
                <section id="manage-articles" class="<?= $dashSectionClasses ?>">
                    <?php include dirname(__DIR__) . '/admin/cms-articles.php'; ?>
                </section>

                <section id="manage-about" class="<?= $dashSectionClasses ?>">
                    <?php include dirname(__DIR__) . '/admin/cms-about.php'; ?>
                </section>

                <section id="manage-courses" class="<?= $dashSectionClasses ?>">
                    <?php include dirname(__DIR__) . '/admin/cms-courses.php'; ?>
                </section>

                <section id="manage-officers" class="<?= $dashSectionClasses ?>">
                    <?php include dirname(__DIR__) . '/admin/cms-officers.php'; ?>
                </section>

                <section id="manage-contact" class="<?= $dashSectionClasses ?>">
                    <?php include dirname(__DIR__) . '/admin/cms-contact.php'; ?>
                </section>

                <section id="manage-administrative" class="<?= $dashSectionClasses ?>">
                    <?php include dirname(__DIR__) . '/admin/cms-administrative-rules.php'; ?>
                </section>

                <section id="system-users" class="<?= $dashSectionClasses ?>">
                    <?php include dirname(__DIR__) . '/admin/cms-users.php'; ?>
                </section>

                <section id="manage-footer" class="<?= $dashSectionClasses ?>">
                    <?php include dirname(__DIR__) . '/admin/cms-footer.php'; ?>
                </section>

                <?php include dirname(__DIR__) . '/admin/cms-enrollments.php'; ?>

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
