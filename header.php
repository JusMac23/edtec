<?php 

    // Authenticate and initialize safe database configurations
    require_once __DIR__ . '/auth/auth.php';

    // State Tracking logic setup
    $isDashboard = (basename($_SERVER['PHP_SELF']) === 'dashboard.php');
    $pathPrefix = $isDashboard ? '../' : '';
    $adminPrefix = $isDashboard ? '' : 'admin/';

    $org_email = "edtec2025@gmail.com";

    try {
        // Query contact profile email safely
        $stmt = $pdo->query("SELECT org_email FROM cms_contact_page ORDER BY org_id ASC LIMIT 1");
        $profile = $stmt ? $stmt->fetch() : false;

        if ($profile && !empty($profile['org_email'])) {
            $org_email = $profile['org_email'];
        }
    } catch (\PDOException $e) {
        // Log query errors safely behind the scenes
        error_log("Contact Page DB Fetch Error: " . $e->getMessage());
    }

    $headerSocialLinks = [
        'facebook'  => 'https://facebook.com/',
        'youtube'   => 'https://youtube.com/',
        'instagram' => 'https://instagram.com/',
        'twitter'   => 'https://twitter.com/',
    ];
    $headerFooterJsonPath = __DIR__ . '/uploads/footer_content.json';
    if (is_file($headerFooterJsonPath)) {
        $headerFooterJson = json_decode((string) file_get_contents($headerFooterJsonPath), true);
        if (is_array($headerFooterJson) && !empty($headerFooterJson['socials']) && is_array($headerFooterJson['socials'])) {
            foreach ($headerSocialLinks as $platform => $defaultSocialUrl) {
                $candidateUrl = trim((string) ($headerFooterJson['socials'][$platform] ?? ''));
                if ($candidateUrl !== '' && $candidateUrl !== '#') {
                    if (!preg_match('#^https?://#i', $candidateUrl)) {
                        $candidateUrl = 'https://' . ltrim($candidateUrl, '/');
                    }
                    if (filter_var($candidateUrl, FILTER_VALIDATE_URL)) {
                        $headerSocialLinks[$platform] = $candidateUrl;
                    }
                }
            }
        }
    }

    if (isset($userId) && $userId && empty($_SESSION['csrf_account_password'])) {
        try {
            $_SESSION['csrf_account_password'] = bin2hex(random_bytes(32));
        } catch (\Throwable $e) {
            $_SESSION['csrf_account_password'] = hash('sha256', uniqid((string) $userId, true));
        }
    }
?>

<div id="edtecPageTransition" class="edtec-page-transition" aria-hidden="true">
    <div class="edtec-transition-layer edtec-transition-accent"></div>
    <div class="edtec-transition-layer edtec-transition-primary">
        <div class="edtec-transition-brand">
            <div class="edtec-transition-mark"><span class="edtec-transition-dot"></span>EDTEC</div>
            <div class="edtec-transition-label">ACADEMY</div>
            <div class="edtec-transition-bar"></div>
        </div>
    </div>
</div>

<header class="bg-slate-900/95 dark:bg-slate-950/95 sticky top-0 z-[1000] shadow-[0_4px_20px_-2px_rgba(0,0,0,0.1)] dark:shadow-[0_4px_20px_-2px_rgba(0,0,0,0.45)] backdrop-blur-md flex flex-col w-full transition-[background-color,border-color] duration-300 ease-in-out border-b border-white/10 dark:border-white/8">
    <div class="navbar-top h-[42px] w-full px-6 bg-orange-600 dark:bg-orange-800 border-b border-black/10 transition-colors duration-300 ease-in-out max-[768px]:h-12 max-[768px]:pl-[max(0.75rem,env(safe-area-inset-left))] max-[768px]:pr-[max(0.75rem,env(safe-area-inset-right))] max-[480px]:pl-[max(0.5rem,env(safe-area-inset-left))] max-[480px]:pr-[max(0.5rem,env(safe-area-inset-right))]">
        <div class="max-w-7xl mx-auto flex items-center justify-between w-full h-full min-w-0 max-[768px]:gap-[0.4rem] max-[768px]:flex-nowrap max-[480px]:gap-1">
            <div class="min-w-0 shrink-0 flex items-center max-[768px]:min-w-[38px]">
                <a href="mailto:<?= htmlspecialchars($org_email, ENT_QUOTES, 'UTF-8'); ?>" class="group/email flex items-center gap-2 no-underline text-white dark:text-slate-100 text-[0.8125rem] font-medium opacity-90 transition-all duration-250 ease-in-out shrink-0 hover:opacity-100 hover:text-orange-100 dark:hover:text-white hover:translate-x-0.5 max-[768px]:w-[38px] max-[768px]:h-[38px] max-[768px]:justify-center max-[768px]:gap-0 max-[768px]:rounded-[9px] focus-visible:outline-2 focus-visible:outline-white focus-visible:outline-offset-2" aria-label="Email EDTEC Academy">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 min-w-4 min-h-4 shrink-0 block max-[768px]:w-[18px] max-[768px]:h-[18px] max-[768px]:min-w-[18px] max-[768px]:min-h-[18px]">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <span class="max-[768px]:hidden"><?= htmlspecialchars($org_email, ENT_QUOTES, 'UTF-8'); ?></span>
                </a>
            </div>

            <div class="flex items-center gap-2 h-full min-w-0 shrink-0 max-[768px]:gap-[0.2rem] max-[768px]:ml-auto">
                <div class="flex gap-1 mr-3 items-center relative shrink-0 after:content-[''] after:absolute after:-right-2 after:top-[20%] after:h-[60%] after:w-px after:bg-white/20 max-[768px]:gap-0 max-[768px]:mr-0.5 max-[768px]:after:hidden max-[620px]:hidden">
                    <a href="https://www.facebook.com/ExpertDev2025" class="bg-transparent border-0 text-white dark:text-slate-100 cursor-pointer p-0 rounded-md flex items-center justify-center w-[30px] h-[30px] transition-all duration-200 ease-in-out opacity-85 shrink-0 hover:bg-white/15 dark:hover:bg-white/12 hover:text-orange-100 dark:hover:text-white hover:opacity-100 hover:-translate-y-px max-[768px]:w-9 max-[768px]:h-9 [&>svg]:w-4 [&>svg]:h-4 [&>svg]:min-w-4 [&>svg]:min-h-4 [&>svg]:shrink-0 [&>svg]:block max-[768px]:[&>svg]:w-[18px] max-[768px]:[&>svg]:h-[18px] max-[768px]:[&>svg]:min-w-[18px] max-[768px]:[&>svg]:min-h-[18px] focus-visible:outline-2 focus-visible:outline-white focus-visible:outline-offset-2" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                        </svg>
                    </a>
                    <a href="<?= htmlspecialchars($headerSocialLinks['youtube'], ENT_QUOTES, 'UTF-8'); ?>" class="bg-transparent border-0 text-white dark:text-slate-100 cursor-pointer p-0 rounded-md flex items-center justify-center w-[30px] h-[30px] transition-all duration-200 ease-in-out opacity-85 shrink-0 hover:bg-white/15 dark:hover:bg-white/12 hover:text-orange-100 dark:hover:text-white hover:opacity-100 hover:-translate-y-px max-[768px]:w-9 max-[768px]:h-9 [&>svg]:w-4 [&>svg]:h-4 [&>svg]:min-w-4 [&>svg]:min-h-4 [&>svg]:shrink-0 [&>svg]:block max-[768px]:[&>svg]:w-[18px] max-[768px]:[&>svg]:h-[18px] max-[768px]:[&>svg]:min-w-[18px] max-[768px]:[&>svg]:min-h-[18px] focus-visible:outline-2 focus-visible:outline-white focus-visible:outline-offset-2" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path>
                            <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon>
                        </svg>
                    </a>
                    <a href="<?= htmlspecialchars($headerSocialLinks['instagram'], ENT_QUOTES, 'UTF-8'); ?>" class="bg-transparent border-0 text-white dark:text-slate-100 cursor-pointer p-0 rounded-md flex items-center justify-center w-[30px] h-[30px] transition-all duration-200 ease-in-out opacity-85 shrink-0 hover:bg-white/15 dark:hover:bg-white/12 hover:text-orange-100 dark:hover:text-white hover:opacity-100 hover:-translate-y-px max-[768px]:w-9 max-[768px]:h-9 [&>svg]:w-4 [&>svg]:h-4 [&>svg]:min-w-4 [&>svg]:min-h-4 [&>svg]:shrink-0 [&>svg]:block max-[768px]:[&>svg]:w-[18px] max-[768px]:[&>svg]:h-[18px] max-[768px]:[&>svg]:min-w-[18px] max-[768px]:[&>svg]:min-h-[18px] focus-visible:outline-2 focus-visible:outline-white focus-visible:outline-offset-2" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                    <a href="<?= htmlspecialchars($headerSocialLinks['twitter'], ENT_QUOTES, 'UTF-8'); ?>" class="bg-transparent border-0 text-white dark:text-slate-100 cursor-pointer p-0 rounded-md flex items-center justify-center w-[30px] h-[30px] transition-all duration-200 ease-in-out opacity-85 shrink-0 hover:bg-white/15 dark:hover:bg-white/12 hover:text-orange-100 dark:hover:text-white hover:opacity-100 hover:-translate-y-px max-[768px]:w-9 max-[768px]:h-9 [&>svg]:w-4 [&>svg]:h-4 [&>svg]:min-w-4 [&>svg]:min-h-4 [&>svg]:shrink-0 [&>svg]:block max-[768px]:[&>svg]:w-[18px] max-[768px]:[&>svg]:h-[18px] max-[768px]:[&>svg]:min-w-[18px] max-[768px]:[&>svg]:min-h-[18px] focus-visible:outline-2 focus-visible:outline-white focus-visible:outline-offset-2" target="_blank" rel="noopener noreferrer" aria-label="Twitter" title="Twitter">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                        </svg>
                    </a>
                </div>

                <button class="theme-toggle-btn bg-transparent border-0 text-white dark:text-slate-100 cursor-pointer p-0 rounded-md flex items-center justify-center w-[30px] h-[30px] transition-all duration-200 ease-in-out opacity-85 shrink-0 hover:bg-white/15 dark:hover:bg-white/12 hover:text-orange-100 dark:hover:text-white hover:opacity-100 hover:-translate-y-px max-[768px]:w-9 max-[768px]:h-9 [&>svg]:w-4 [&>svg]:h-4 [&>svg]:min-w-4 [&>svg]:min-h-4 [&>svg]:shrink-0 max-[768px]:[&>svg]:w-[18px] max-[768px]:[&>svg]:h-[18px] max-[768px]:[&>svg]:min-w-[18px] max-[768px]:[&>svg]:min-h-[18px] focus-visible:outline-2 focus-visible:outline-white focus-visible:outline-offset-2" id="themeToggle" data-theme-toggle aria-label="Toggle Theme" title="Toggle Light / Dark Mode">
                    <svg class="hidden dark:block" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path></svg>
                    <svg class="block dark:hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path></svg>
                </button>

                <?php if (!isset($isDashboard) || !$isDashboard): ?>
                    <a href="<?= htmlspecialchars($pathPrefix ?? '', ENT_QUOTES, 'UTF-8') ?>enroll-status.php" class="inline-flex items-center gap-[0.4rem] bg-white/16 text-white no-underline py-[0.35rem] px-[0.85rem] rounded-[20px] text-xs font-semibold transition-all duration-250 ease-in-out border border-white/18 backdrop-blur-[4px] shrink-0 whitespace-nowrap hover:bg-white hover:text-orange-600 dark:hover:text-orange-800 hover:shadow-[0_4px_12px_rgba(0,0,0,0.15)] [&.active]:bg-white [&.active]:text-orange-600 dark:[&.active]:text-orange-800 [&.active]:shadow-[0_4px_12px_rgba(0,0,0,0.15)] [&>svg]:w-[14px] [&>svg]:h-[14px] [&>svg]:min-w-[14px] [&>svg]:min-h-[14px] [&>svg]:shrink-0 [&>svg]:block max-[768px]:min-h-9 max-[768px]:py-[0.3rem] max-[768px]:px-[0.6rem] max-[768px]:text-[0.72rem] max-[768px]:gap-[0.32rem] max-[480px]:py-[0.3rem] max-[480px]:px-2 max-[480px]:text-[0.7rem] max-[420px]:w-9 max-[420px]:p-0 max-[420px]:justify-center focus-visible:outline-2 focus-visible:outline-white focus-visible:outline-offset-2<?php if (basename($_SERVER['PHP_SELF'] ?? '') === 'enroll-status.php') echo ' active'; ?>" title="Check Enrollment Status & Official Receipt" aria-label="Check enrollment status and official receipt">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"></path>
                            <path d="M8 7h8"></path>
                            <path d="M8 11h8"></path>
                            <path d="M8 15h5"></path>
                        </svg>
                        <span class="max-[768px]:hidden max-[420px]:hidden">Verify Application Status</span>
                        <span class="hidden max-[768px]:inline max-[620px]:hidden max-[420px]:hidden">Application Status</span>
                        <span class="hidden max-[620px]:inline max-[420px]:hidden">Status</span>
                    </a>
                <?php endif; ?>
                
                <?php if (isset($userId) && $userId && isset($currentUser)): ?>
                    <a href="<?= $adminPrefix ?? '' ?>dashboard.php" class="inline-flex items-center gap-[0.4rem] bg-white/16 text-white no-underline py-[0.35rem] px-[0.85rem] rounded-[20px] text-xs font-semibold transition-all duration-250 ease-in-out border border-white/18 backdrop-blur-[4px] shrink-0 whitespace-nowrap hover:bg-white hover:text-orange-600 dark:hover:text-orange-800 hover:shadow-[0_4px_12px_rgba(0,0,0,0.15)] [&>svg]:w-[14px] [&>svg]:h-[14px] [&>svg]:min-w-[14px] [&>svg]:min-h-[14px] [&>svg]:shrink-0 [&>svg]:block max-[768px]:p-0 max-[768px]:rounded-full max-[768px]:w-9 max-[768px]:h-9 max-[768px]:justify-center max-[768px]:bg-transparent max-[768px]:border-transparent max-[768px]:hover:border-white/10 dark:max-[768px]:hover:border-white/8 max-[768px]:[&>svg]:w-[18px] max-[768px]:[&>svg]:h-[18px] focus-visible:outline-2 focus-visible:outline-white focus-visible:outline-offset-2" title="Manage CMS">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                        <span class="max-[768px]:hidden">CMS Panel</span>
                    </a>

                    <div class="relative flex items-center h-full ml-2 shrink-0 max-[768px]:ml-[0.1rem]">
                        <button class="bg-transparent border-2 border-white/40 cursor-pointer rounded-full w-8 h-8 overflow-hidden flex items-center justify-center p-0 transition-all duration-200 ease-in-out shrink-0 hover:border-white hover:scale-105 hover:shadow-[0_0_0_4px_rgba(255,255,255,0.1)] focus:border-white focus:scale-105 focus:shadow-[0_0_0_4px_rgba(255,255,255,0.1)] max-[768px]:w-9 max-[768px]:h-9 focus-visible:outline-2 focus-visible:outline-white focus-visible:outline-offset-2" id="accountToggle" aria-label="Toggle Account Menu">
                            <?php if (!empty($currentUser['avatar_url'])): ?>
                                <img src="<?= htmlspecialchars($currentUser['avatar_url']) ?>" alt="Avatar" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full bg-linear-to-br from-amber-500 dark:from-amber-400 to-amber-600 text-white flex items-center justify-center font-bold text-[0.8rem] tracking-[0.5px]">
                                    <?php 
                                        $fInit = substr(trim($currentUser['first_name'] ?? 'A'), 0, 1);
                                        $lInit = substr(trim($currentUser['last_name'] ?? 'D'), 0, 1);
                                        echo htmlspecialchars(strtoupper($fInit . $lInit));
                                    ?>
                                </div>
                            <?php endif; ?>
                        </button>
                        
                        <div class="absolute top-[calc(100%+10px)] right-0 bg-slate-900/98 dark:bg-slate-950/98 border border-white/10 dark:border-white/8 rounded-xl w-[280px] p-5 shadow-[0_20px_40px_-10px_rgba(0,0,0,0.1)] dark:shadow-[0_20px_40px_-10px_rgba(0,0,0,0.45)] flex flex-col opacity-0 invisible -translate-y-2.5 scale-[0.98] transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] z-[200] origin-top-right backdrop-blur-[16px] [&.active]:opacity-100 [&.active]:visible [&.active]:translate-y-0 [&.active]:scale-100 max-[480px]:w-[calc(100vw-2rem)] max-[480px]:-right-2" id="accountDropdown">
                            <div class="pb-2 text-slate-100 dark:text-slate-50">
                                <p class="font-bold text-base text-slate-100 dark:text-slate-50 leading-[1.2] mt-0 mb-1">
                                    <?= htmlspecialchars(trim(($currentUser['first_name'] ?? 'Administrator') . ' ' . ($currentUser['last_name'] ?? 'User'))) ?>
                                </p>
                                <p class="text-[0.8rem] text-slate-400 break-all mb-3 mt-0 opacity-90"><?= htmlspecialchars($currentUser['email'] ?? '') ?></p>
                                <span class="inline-flex items-center text-[0.7rem] font-bold tracking-[0.5px] uppercase bg-amber-500/10 dark:bg-amber-400/12 text-amber-500 dark:text-amber-400 py-[0.3rem] px-[0.7rem] rounded-[20px]"><?= ucfirst(htmlspecialchars($currentUser['role'] ?? 'Administrator')) ?></span>
                            </div>
                            <hr class="border-0 border-t border-white/8 my-4">
                            <button type="button" class="w-full bg-transparent border-0 font-inherit text-left cursor-pointer flex items-center gap-3 py-[0.6rem] px-[0.85rem] rounded-md no-underline text-[0.9rem] text-slate-100 dark:text-slate-50 font-medium transition-all duration-200 ease-in-out box-border hover:bg-white/5 dark:hover:bg-white/6 hover:text-amber-500 dark:hover:text-amber-400 [&>svg]:w-[18px] [&>svg]:h-[18px] [&>svg]:min-w-[18px] [&>svg]:min-h-[18px] [&>svg]:opacity-70 [&>svg]:shrink-0 [&>svg]:transition-opacity [&>svg]:duration-200 [&>svg]:block hover:[&>svg]:opacity-100" id="accountResetPasswordBtn">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                <span>Reset Password</span>
                            </button>
                            <a href="<?= $pathPrefix ?? '' ?>logout.php" class="w-full bg-transparent border-0 font-inherit text-left cursor-pointer flex items-center gap-3 py-[0.6rem] px-[0.85rem] rounded-md no-underline text-[0.9rem] text-red-500 dark:text-red-400 font-medium transition-all duration-200 ease-in-out box-border hover:bg-red-500/10 dark:hover:bg-red-500/15 hover:text-red-600 dark:hover:text-red-500 [&>svg]:w-[18px] [&>svg]:h-[18px] [&>svg]:min-w-[18px] [&>svg]:min-h-[18px] [&>svg]:opacity-70 [&>svg]:shrink-0 [&>svg]:transition-opacity [&>svg]:duration-200 [&>svg]:block hover:[&>svg]:opacity-100">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                <span>Sign-Out</span>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <nav class="min-h-[92px] h-auto w-full py-3 px-6 max-[1080px]:py-[0.65rem] max-[1080px]:px-5 max-[1080px]:min-h-[82px] max-[480px]:py-[0.6rem] max-[480px]:px-[0.85rem]">
        <div class="max-w-7xl mx-auto flex items-center justify-between w-full h-full gap-5 max-[1080px]:justify-start max-[1080px]:gap-[0.8rem]">
            <button class="hidden max-[1080px]:flex w-10 h-10 text-slate-50 bg-transparent border border-white/10 dark:border-white/8 rounded-md cursor-pointer transition-all duration-200 ease-in-out items-center justify-center shrink-0 hover:bg-white/5 dark:hover:bg-white/6 hover:text-amber-500 dark:hover:text-amber-400 [&>svg]:w-6 [&>svg]:h-6 [&>svg]:min-w-6 [&>svg]:min-h-6 [&>svg]:shrink-0 [&>svg]:block" id="menuToggle" aria-label="Toggle Navigation Menu">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" y1="12" x2="20" y2="12"></line>
                    <line x1="4" y1="6" x2="20" y2="6"></line>
                    <line x1="4" y1="18" x2="20" y2="18"></line>
                </svg>
            </button>

            <a href="<?= $pathPrefix ?? '' ?>index.php" class="group/logo text-slate-50 no-underline inline-flex flex-row items-center justify-start gap-[0.9rem] min-w-0 flex-auto max-w-[580px] transition-all duration-300 ease-in-out max-[1080px]:m-0 max-[1080px]:pr-0 max-[1080px]:max-w-none max-[1080px]:gap-3 max-[480px]:gap-[0.6rem]">
                <img src="<?= htmlspecialchars($pathPrefix ?? '', ENT_QUOTES, 'UTF-8') ?>public/assets/edtec-logo.jpg" alt="EDTEC Academy Logo" class="order-1 w-[68px] h-[68px] object-contain bg-white rounded-xl p-1 border border-white/25 shadow-[0_4px_14px_rgba(0,0,0,0.24)] shrink-0 transition-[transform,box-shadow] duration-250 ease-in-out group-hover/logo:scale-[1.04] group-hover/logo:shadow-[0_6px_18px_rgba(245,158,11,0.25)] dark:group-hover/logo:shadow-[0_6px_18px_rgba(251,191,36,0.24)] max-[1080px]:w-[58px] max-[1080px]:h-[58px] max-[1080px]:rounded-[11px] max-[480px]:w-[50px] max-[480px]:h-[50px] max-[480px]:rounded-[9px]">
                <span class="order-2 flex flex-col items-start justify-center text-left gap-[0.28rem] min-w-0 flex-auto max-[1080px]:gap-[0.22rem] max-[480px]:gap-[0.2rem]">
                    <span class="w-full text-left text-[1.12rem] font-extrabold leading-[1.25] tracking-[-0.015em] text-slate-50 transition-[color,text-shadow] duration-250 ease-in-out group-hover/logo:text-amber-500 dark:group-hover/logo:text-amber-400 group-hover/logo:drop-shadow-[0_0_20px_rgba(245,158,11,0.25)] max-[1080px]:text-[clamp(0.92rem,2.4vw,1.06rem)] max-[480px]:text-[0.86rem] max-[480px]:leading-[1.22]">ExpertDev and TechEd Channels (EDTEC) <br> Academy Inc.</span>
                    <span class="w-full inline-flex items-center justify-start text-left gap-[0.38rem] text-[0.85rem] font-semibold text-amber-500 dark:text-amber-400 tracking-[0.01em] leading-[1.25] opacity-95 max-[1080px]:text-[clamp(0.74rem,1.8vw,0.82rem)] max-[480px]:text-[0.7rem]">
                        <svg class="w-4 h-4 min-w-4 shrink-0 max-[1080px]:w-[15px] max-[1080px]:h-[15px] max-[1080px]:min-w-[15px] max-[480px]:w-[13px] max-[480px]:h-[13px] max-[480px]:min-w-[13px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                        SEC Registration No. : 2025040199006-61
                    </span>
                </span>
            </a>
            
            <div class="flex items-center h-full gap-1 shrink-0 max-[1080px]:absolute max-[1080px]:top-full max-[1080px]:left-0 max-[1080px]:w-full max-[1080px]:h-auto max-[1080px]:bg-slate-900/98 dark:max-[1080px]:bg-slate-950/98 max-[1080px]:border-t max-[1080px]:border-b max-[1080px]:border-white/10 dark:max-[1080px]:border-white/8 max-[1080px]:flex-col max-[1080px]:items-stretch max-[1080px]:opacity-0 max-[1080px]:invisible max-[1080px]:-translate-y-2.5 max-[1080px]:transition-all max-[1080px]:duration-300 max-[1080px]:ease-[cubic-bezier(0.16,1,0.3,1)] max-[1080px]:z-[90] max-[1080px]:p-4 max-[1080px]:shadow-[0_20px_40px_-10px_rgba(0,0,0,0.1)] dark:max-[1080px]:shadow-[0_20px_40px_-10px_rgba(0,0,0,0.45)] max-[1080px]:gap-2 max-[1080px]:backdrop-blur-[16px] max-[1080px]:[&.active]:opacity-100 max-[1080px]:[&.active]:visible max-[1080px]:[&.active]:translate-y-0" id="navMenu">
                <?php if (isset($isDashboard) && $isDashboard): ?>
                    <a href="../index.php" class="inline-flex items-center ml-2 bg-orange-600 dark:bg-orange-800 text-white no-underline py-[0.55rem] px-[1.2rem] rounded-[30px] text-sm font-semibold whitespace-nowrap shadow-[0_4px_14px_rgba(245,158,11,0.25)] dark:shadow-[0_4px_14px_rgba(251,191,36,0.24)] transition-all duration-300 ease-[cubic-bezier(0.175,0.885,0.32,1.275)] shrink-0 hover:-translate-y-0.5 hover:shadow-[0_8px_24px_rgba(245,158,11,0.25)] dark:hover:shadow-[0_8px_24px_rgba(251,191,36,0.24)] hover:bg-white hover:text-orange-600 dark:hover:text-orange-800 [&>svg]:mr-2 [&>svg]:shrink-0 [&>svg]:w-[18px] [&>svg]:h-[18px] [&>svg]:min-w-[18px] [&>svg]:min-h-[18px] [&>svg]:block max-[1080px]:mt-3 max-[1080px]:mx-0 max-[1080px]:mb-0 max-[1080px]:justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        Back to Main Site
                    </a>
                <?php else: ?>
                    <?php
                        $navLinkClasses = "nav-item text-slate-50 no-underline text-[0.9rem] font-medium relative py-[0.55rem] px-[0.85rem] rounded-xl flex items-center whitespace-nowrap transition-all duration-300 ease-in-out hover:text-amber-500 dark:hover:text-amber-400 hover:bg-white/5 dark:hover:bg-white/6 [&.active]:text-amber-500 dark:[&.active]:text-amber-400 [&.active]:bg-white/5 dark:[&.active]:bg-white/6 before:content-[''] before:absolute before:bottom-1.5 before:left-1/2 before:w-0 before:h-[3px] before:bg-amber-500 dark:before:bg-amber-400 before:rounded before:transition-all before:duration-300 before:ease-[cubic-bezier(0.4,0,0.2,1)] before:-translate-x-1/2 before:opacity-0 hover:before:w-[calc(100%-1.7rem)] hover:before:opacity-100 [&.active]:before:w-[calc(100%-1.7rem)] [&.active]:before:opacity-100 max-[1080px]:h-12 max-[1080px]:py-0 max-[1080px]:px-5 max-[1080px]:w-full max-[1080px]:rounded-md max-[1080px]:text-base max-[1080px]:justify-start max-[1080px]:hover:pl-6 max-[1080px]:[&.active]:pl-6 max-[1080px]:before:hidden";
                        $dropdownWrapperClasses = "nav-item dropdown group/dd text-slate-50 no-underline text-[0.9rem] font-medium relative p-0 cursor-pointer rounded-xl flex items-center whitespace-nowrap transition-all duration-300 ease-in-out hover:text-amber-500 dark:hover:text-amber-400 hover:bg-white/5 dark:hover:bg-white/6 [&.active]:text-amber-500 dark:[&.active]:text-amber-400 [&.active]:bg-white/5 dark:[&.active]:bg-white/6 before:content-[''] before:absolute before:bottom-1.5 before:left-1/2 before:w-0 before:h-[3px] before:bg-amber-500 dark:before:bg-amber-400 before:rounded before:transition-all before:duration-300 before:ease-[cubic-bezier(0.4,0,0.2,1)] before:-translate-x-1/2 before:opacity-0 hover:before:w-[calc(100%-1.7rem)] hover:before:opacity-100 [&.active]:before:w-[calc(100%-1.7rem)] [&.active]:before:opacity-100 max-[1080px]:!h-auto max-[1080px]:!p-0 max-[1080px]:flex-col max-[1080px]:items-stretch max-[1080px]:w-full max-[1080px]:rounded-md max-[1080px]:text-base max-[1080px]:before:hidden";
                        $dropdownTriggerClasses = "flex items-center gap-1.5 py-[0.55rem] px-[0.85rem] h-full w-full rounded-xl transition-colors duration-300 ease-in-out text-inherit no-underline whitespace-nowrap group-hover/dd:bg-white/5 dark:group-hover/dd:bg-white/6 group-hover/dd:text-amber-500 dark:group-hover/dd:text-amber-400 after:content-[''] after:inline-block after:w-1.5 after:h-1.5 after:border-r-2 after:border-b-2 after:border-current after:rotate-45 after:-mt-[3px] after:ml-1 after:transition-transform after:duration-300 group-hover/dd:after:-rotate-135 group-hover/dd:after:mt-[3px] max-[1080px]:h-12 max-[1080px]:py-0 max-[1080px]:px-5 max-[1080px]:justify-between max-[1080px]:w-full max-[1080px]:group-hover/dd:pl-6 max-[1080px]:group-[.open]/dd:pl-6 max-[1080px]:group-[.open]/dd:bg-white/5 dark:max-[1080px]:group-[.open]/dd:bg-white/6";
                        $dropdownMenuClasses = "absolute top-[calc(100%+12px)] left-0 bg-slate-900/98 dark:bg-slate-950/98 border border-white/10 dark:border-white/8 rounded-xl min-w-[260px] list-none p-3 m-0 shadow-[0_20px_40px_-10px_rgba(0,0,0,0.1)] dark:shadow-[0_20px_40px_-10px_rgba(0,0,0,0.45)] opacity-0 invisible translate-y-2.5 scale-[0.98] transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] z-[200] flex flex-col gap-1.5 backdrop-blur-[16px] group-hover/dd:opacity-100 group-hover/dd:visible group-hover/dd:translate-y-0 group-hover/dd:scale-100 max-[1080px]:static max-[1080px]:opacity-100 max-[1080px]:visible max-[1080px]:transform-none max-[1080px]:shadow-none max-[1080px]:border-0 max-[1080px]:w-full max-[1080px]:py-2 max-[1080px]:pr-2 max-[1080px]:pl-6 max-[1080px]:bg-white/3 max-[1080px]:hidden max-[1080px]:rounded-md max-[1080px]:mt-1 max-[1080px]:group-[.open]/dd:flex";
                        $dropdownItemClasses = "group/subitem flex items-center py-3 px-4 text-slate-100 dark:text-slate-50 no-underline text-[0.9rem] font-medium rounded-md transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] hover:bg-white/5 dark:hover:bg-white/6 hover:text-amber-500 dark:hover:text-amber-400 hover:translate-x-1 max-[1080px]:py-[0.6rem] max-[1080px]:px-4 max-[1080px]:hover:bg-transparent";
                        $slashClasses = "inline-block text-amber-500 dark:text-amber-400 mr-2 font-bold opacity-60 transition-all duration-200 ease-in-out group-hover/subitem:opacity-100 group-hover/subitem:scale-110 max-[1080px]:text-slate-400 max-[1080px]:opacity-50 max-[1080px]:group-hover/subitem:text-amber-500 dark:max-[1080px]:group-hover/subitem:text-amber-400";
                    ?>
                    <a href="index.php" class="<?= $navLinkClasses ?>">Home</a>
                    <div class="<?= $dropdownWrapperClasses ?><?php if (basename($_SERVER['PHP_SELF']) === 'courses.php' || basename($_SERVER['PHP_SELF']) === 'course.php') echo ' active'; ?>">
                        <a href="courses.php" class="nav-dropdown-trigger <?= $dropdownTriggerClasses ?>">Courses</a>
                        <ul class="<?= $dropdownMenuClasses ?><?php if (basename($_SERVER['PHP_SELF']) === 'courses.php' || basename($_SERVER['PHP_SELF']) === 'course.php') echo ' active'; ?>">
                            <li class="w-full"><a href="courses.php#2-year-bundled" class="<?= $dropdownItemClasses ?>"><span class="<?= $slashClasses ?>">//</span> 2-year Bundled Courses</a></li>
                            <li class="w-full"><a href="courses.php#nominal-duration" class="<?= $dropdownItemClasses ?>"><span class="<?= $slashClasses ?>">//</span> Nominal Duration Courses</a></li>
                            <li class="w-full"><a href="courses.php#special-training" class="<?= $dropdownItemClasses ?>"><span class="<?= $slashClasses ?>">//</span> Special Training Courses </a></li>
                        </ul>
                    </div>

                    <div class="<?= $dropdownWrapperClasses ?><?php if (basename($_SERVER['PHP_SELF']) === 'about.php' || basename($_SERVER['PHP_SELF']) === 'officers.php') echo ' active'; ?>">
                        <a href="about.php" class="nav-dropdown-trigger <?= $dropdownTriggerClasses ?>">About Us</a>
                        <ul class="<?= $dropdownMenuClasses ?><?php if (basename($_SERVER['PHP_SELF']) === 'about.php' || basename($_SERVER['PHP_SELF']) === 'officers.php') echo ' active'; ?>">
                            <li class="w-full"><a href="about.php#about" class="<?= $dropdownItemClasses ?>"><span class="<?= $slashClasses ?>">//</span> Facts and History</a></li>
                            <li class="w-full"><a href="about.php#mission-vision" class="<?= $dropdownItemClasses ?>"><span class="<?= $slashClasses ?>">//</span> Mission and Vision</a></li>
                            <li class="w-full"><a href="about.php#goals" class="<?= $dropdownItemClasses ?>"><span class="<?= $slashClasses ?>">//</span> Goals</a></li>
                            <li class="w-full"><a href="about.php#tagline" class="<?= $dropdownItemClasses ?>"><span class="<?= $slashClasses ?>">//</span> Tagline</a></li>
                            <li class="w-full"><a href="officers.php" class="<?= $dropdownItemClasses ?>"><span class="<?= $slashClasses ?>">//</span> Officers</a></li>
                        </ul>
                    </div>

                    <div class="<?= $dropdownWrapperClasses ?><?php if (basename($_SERVER['PHP_SELF']) === 'administrative-rules.php' || basename($_SERVER['PHP_SELF']) === 'academic-rules.php') echo ' active'; ?>">
                        <span class="<?= $dropdownTriggerClasses ?>">Policy Guidelines</span>
                        <ul class="<?= $dropdownMenuClasses ?><?php if (basename($_SERVER['PHP_SELF']) === 'administrative-rules.php' || basename($_SERVER['PHP_SELF']) === 'academic-rules.php') echo ' active'; ?>">
                            <li class="w-full"><a href="academic-rules.php" class="<?= $dropdownItemClasses ?>"><span class="<?= $slashClasses ?>">//</span> Academic Rules</a></li>
                            <li class="w-full"><a href="administrative-rules.php" class="<?= $dropdownItemClasses ?>"><span class="<?= $slashClasses ?>">//</span> Administrative Rules</a></li>  
                        </ul>
                    </div>
                    <a href="contact.php" class="<?= $navLinkClasses ?>">Contact Us</a>
                    <a href="enroll.php" class="inline-flex items-center ml-2 bg-orange-600 dark:bg-orange-800 text-white no-underline py-[0.55rem] px-[1.2rem] rounded-[30px] text-sm font-semibold whitespace-nowrap shadow-[0_4px_14px_rgba(245,158,11,0.25)] dark:shadow-[0_4px_14px_rgba(251,191,36,0.24)] transition-all duration-300 ease-[cubic-bezier(0.175,0.885,0.32,1.275)] shrink-0 hover:-translate-y-0.5 hover:shadow-[0_8px_24px_rgba(245,158,11,0.25)] dark:hover:shadow-[0_8px_24px_rgba(251,191,36,0.24)] hover:bg-white hover:text-orange-600 dark:hover:text-orange-800 max-[1080px]:mt-3 max-[1080px]:mx-0 max-[1080px]:mb-0 max-[1080px]:justify-center">Enroll Now</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

<?php if (isset($userId) && $userId && isset($currentUser)): ?>
<div class="group/pwdmodal fixed inset-0 bg-slate-950/68 backdrop-blur-[6px] flex items-center justify-center p-5 z-[100000] opacity-0 invisible transition-[opacity,visibility] duration-250 ease-in-out [&.active]:opacity-100 [&.active]:visible" id="accountResetPasswordModal" aria-modal="true" role="dialog" aria-labelledby="accountPwdModalTitle">
    <div class="w-full max-w-[460px] bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-50 border border-slate-200 dark:border-white/10 rounded-[18px] shadow-[0_25px_50px_-12px_rgba(0,0,0,0.28)] dark:shadow-[0_25px_50px_-12px_rgba(0,0,0,0.65)] overflow-hidden translate-y-[18px] scale-[0.97] transition-transform duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] font-sans group-[.active]/pwdmodal:translate-y-0 group-[.active]/pwdmodal:scale-100">
        <div class="flex items-start justify-between gap-4 py-5 px-6 border-b border-slate-200 dark:border-white/8">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-[10px] bg-indigo-600/10 dark:bg-indigo-500/18 text-indigo-600 dark:text-indigo-300 flex items-center justify-center shrink-0 [&>svg]:w-5 [&>svg]:h-5" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </div>
                <div>
                    <h3 id="accountPwdModalTitle" class="m-0 text-[1.05rem] font-bold text-inherit leading-[1.25]">Reset Account Password</h3>
                    <p class="mt-[0.2rem] mb-0 text-[0.8rem] text-slate-500 dark:text-slate-400 break-all"><?= htmlspecialchars($currentUser['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
            <button type="button" class="bg-transparent border-0 text-slate-500 w-8 h-8 rounded-lg flex items-center justify-center cursor-pointer transition-all duration-200 ease-in-out shrink-0 hover:bg-slate-400/15 hover:text-inherit" id="accountPwdCloseBtn" aria-label="Close Reset Password Modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form id="accountResetPasswordForm" class="pt-[1.35rem] px-6 pb-6 flex flex-col gap-4" action="<?= $pathPrefix ?? '' ?>auth/change-password.php" method="POST">
            <input type="hidden" name="csrf_token" id="accountPwdCsrfToken" value="<?= htmlspecialchars((string) ($_SESSION['csrf_account_password'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

            <div id="accountResetPwdAlert" class="hidden [&.is-visible]:block py-3 px-[0.9rem] rounded-[10px] text-[0.85rem] font-medium leading-[1.45] [&.is-error]:bg-red-50 [&.is-error]:text-red-700 [&.is-error]:border [&.is-error]:border-red-200 dark:[&.is-error]:bg-red-500/14 dark:[&.is-error]:text-red-300 dark:[&.is-error]:border-red-500/30 [&.is-success]:bg-green-50 [&.is-success]:text-green-700 [&.is-success]:border [&.is-success]:border-green-200 dark:[&.is-success]:bg-green-500/14 dark:[&.is-success]:text-green-300 dark:[&.is-success]:border-green-500/30" role="alert" aria-live="polite"></div>

            <?php
                $pwdInputClasses = "w-full py-[0.65rem] pr-[2.65rem] pl-[0.85rem] border border-slate-300 dark:border-white/14 rounded-[10px] bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-50 font-inherit text-sm outline-none transition-[border-color,box-shadow] duration-200 ease-in-out box-border focus:border-indigo-600 focus:shadow-[0_0_0_3px_rgba(79,70,229,0.18)] dark:focus:border-indigo-400 dark:focus:shadow-[0_0_0_3px_rgba(129,140,248,0.22)]";
                $pwdEyeBtnClasses = "account-pwd-eye group/eye absolute right-[0.55rem] bg-transparent border-0 text-slate-500 dark:text-slate-400 w-[30px] h-[30px] rounded-md flex items-center justify-center cursor-pointer transition-[color,background-color] duration-200 ease-in-out p-0 hover:text-indigo-600 hover:bg-indigo-600/10 dark:hover:text-indigo-300 dark:hover:bg-indigo-400/16 [&>svg]:w-[17px] [&>svg]:h-[17px]";
            ?>

            <div class="flex flex-col gap-[0.4rem]">
                <label for="accountCurrentPassword" class="text-[0.825rem] font-semibold text-inherit">Current Password</label>
                <div class="relative flex items-center">
                    <input type="password" id="accountCurrentPassword" name="current_password" class="<?= $pwdInputClasses ?>" required autocomplete="current-password" placeholder="Enter current password" maxlength="72">
                    <button type="button" class="<?= $pwdEyeBtnClasses ?>" data-pwd-target="accountCurrentPassword" aria-label="Toggle current password visibility">
                        <svg class="block group-[.revealed]/eye:hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg class="hidden group-[.revealed]/eye:block" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path><path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path><line x1="2" y1="2" x2="22" y2="22"></line></svg>
                    </button>
                </div>
            </div>

            <div class="flex flex-col gap-[0.4rem]">
                <label for="accountNewPassword" class="text-[0.825rem] font-semibold text-inherit">New Password</label>
                <div class="relative flex items-center">
                    <input type="password" id="accountNewPassword" name="new_password" class="<?= $pwdInputClasses ?>" required autocomplete="new-password" placeholder="Minimum 8 characters" minlength="8" maxlength="72">
                    <button type="button" class="<?= $pwdEyeBtnClasses ?>" data-pwd-target="accountNewPassword" aria-label="Toggle new password visibility">
                        <svg class="block group-[.revealed]/eye:hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg class="hidden group-[.revealed]/eye:block" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path><path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path><line x1="2" y1="2" x2="22" y2="22"></line></svg>
                    </button>
                </div>
                <span class="text-xs text-slate-500 dark:text-slate-400 mt-[0.1rem]">Must be 8–72 characters and different from your current password.</span>
            </div>

            <div class="flex flex-col gap-[0.4rem]">
                <label for="accountConfirmPassword" class="text-[0.825rem] font-semibold text-inherit">Confirm New Password</label>
                <div class="relative flex items-center">
                    <input type="password" id="accountConfirmPassword" name="confirm_password" class="<?= $pwdInputClasses ?>" required autocomplete="new-password" placeholder="Repeat new password" minlength="8" maxlength="72">
                    <button type="button" class="<?= $pwdEyeBtnClasses ?>" data-pwd-target="accountConfirmPassword" aria-label="Toggle confirm password visibility">
                        <svg class="block group-[.revealed]/eye:hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg class="hidden group-[.revealed]/eye:block" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path><path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path><line x1="2" y1="2" x2="22" y2="22"></line></svg>
                    </button>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-[0.35rem] pt-4 border-t border-slate-200 dark:border-white/8">
                <button type="button" class="py-[0.6rem] px-4 border border-slate-300 dark:border-white/14 bg-transparent text-slate-600 dark:text-slate-300 rounded-[10px] font-inherit text-[0.85rem] font-semibold cursor-pointer transition-all duration-200 ease-in-out hover:bg-slate-100 hover:text-slate-900 dark:hover:bg-slate-800 dark:hover:text-slate-50" id="accountPwdCancelBtn">Cancel</button>
                <button type="submit" class="py-[0.6rem] px-[1.2rem] border-0 bg-linear-to-br from-indigo-600 to-indigo-500 text-white rounded-[10px] font-inherit text-[0.85rem] font-semibold cursor-pointer transition-all duration-200 ease-in-out shadow-[0_4px_12px_rgba(79,70,229,0.28)] hover:enabled:-translate-y-px hover:enabled:shadow-[0_6px_18px_rgba(79,70,229,0.38)] disabled:opacity-65 disabled:cursor-not-allowed" id="accountPwdSubmitBtn">Update Password</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
    // --- Mobile Menu Navigation Toggle Logic ---
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');
    const accountDropdown = document.getElementById('accountDropdown');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            navMenu.classList.toggle('active');
            if (accountDropdown) accountDropdown.classList.remove('active');
        });
    }

    // --- Mobile Sub-menu Toggle Logic ---
    document.querySelectorAll('.nav-item.dropdown > span, .nav-item.dropdown > a.nav-dropdown-trigger').forEach(dropdownTitle => {
        dropdownTitle.addEventListener('click', (e) => {
            if (window.innerWidth <= 1080) {
                e.preventDefault();
                const parent = dropdownTitle.parentElement;
                document.querySelectorAll('.nav-item.dropdown.open').forEach(opened => {
                    if (opened !== parent) opened.classList.remove('open');
                });
                parent.classList.toggle('open');
            }
        });
    });

    // --- Auto-Active Link Engine ---
    const currentPath = window.location.pathname.split('/').pop() || 'index.php';
    const navItems = document.querySelectorAll('.nav-item');
    
    navItems.forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });

    // --- Theme Engine Toggle & Initialization ---
    const themeToggle = document.getElementById('themeToggle');
    const applyThemeState = (theme, animate = false) => {
        if (animate) {
            document.documentElement.classList.add('edtec-theme-switching');
            setTimeout(() => document.documentElement.classList.remove('edtec-theme-switching'), 450);
        }
        document.documentElement.setAttribute('data-theme', theme);
        if (themeToggle) {
            const nextLabel = theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode';
            themeToggle.setAttribute('aria-label', nextLabel);
            themeToggle.setAttribute('title', nextLabel);
            if (animate) {
                themeToggle.classList.remove('is-animating');
                void themeToggle.offsetWidth;
                themeToggle.classList.add('is-animating');
                setTimeout(() => themeToggle.classList.remove('is-animating'), 480);
            }
        }
    };

    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark' || savedTheme === 'light') {
        applyThemeState(savedTheme, false);
    } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        applyThemeState('dark', false);
    } else {
        applyThemeState('light', false);
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('theme', newTheme);
            applyThemeState(newTheme, true);
        });
    }

    if (window.matchMedia) {
        const mq = window.matchMedia('(prefers-color-scheme: dark)');
        const onOsThemeChange = (e) => {
            if (!localStorage.getItem('theme')) {
                applyThemeState(e.matches ? 'dark' : 'light', true);
            }
        };
        if (mq.addEventListener) mq.addEventListener('change', onOsThemeChange);
    }

    // --- Account Dropdown Navigation Logic ---
    const accountToggle = document.getElementById('accountToggle');

    if (accountToggle && accountDropdown) {
        accountToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            accountDropdown.classList.toggle('active');
            if (navMenu) navMenu.classList.remove('active');
        });
    }

    // --- Account Profile Reset Password Modal Logic ---
    const accountResetBtn = document.getElementById('accountResetPasswordBtn');
    const accountPwdModal = document.getElementById('accountResetPasswordModal');
    const accountPwdCloseBtn = document.getElementById('accountPwdCloseBtn');
    const accountPwdCancelBtn = document.getElementById('accountPwdCancelBtn');
    const accountPwdForm = document.getElementById('accountResetPasswordForm');
    const accountPwdAlert = document.getElementById('accountResetPwdAlert');
    const accountPwdSubmitBtn = document.getElementById('accountPwdSubmitBtn');
    const accountPwdCsrfInput = document.getElementById('accountPwdCsrfToken');

    if (accountPwdModal) {
        document.addEventListener('DOMContentLoaded', () => {
            if (accountPwdModal.parentNode !== document.body) {
                document.body.appendChild(accountPwdModal);
            }
        });

        const showPwdAlert = (type, message) => {
            if (!accountPwdAlert) return;
            accountPwdAlert.textContent = message;
            accountPwdAlert.classList.remove('is-error', 'is-success');
            accountPwdAlert.classList.add('is-visible', type === 'success' ? 'is-success' : 'is-error');
        };

        const clearPwdAlert = () => {
            if (!accountPwdAlert) return;
            accountPwdAlert.textContent = '';
            accountPwdAlert.classList.remove('is-visible', 'is-success', 'is-error');
        };

        const openPwdModal = () => {
            if (accountDropdown) accountDropdown.classList.remove('active');
            if (accountPwdForm) accountPwdForm.reset();
            accountPwdModal.querySelectorAll('.account-pwd-eye').forEach((btn) => {
                btn.classList.remove('revealed');
                const target = document.getElementById(btn.getAttribute('data-pwd-target') || '');
                if (target) target.setAttribute('type', 'password');
            });
            clearPwdAlert();
            accountPwdModal.classList.add('active');
            document.body.classList.add('modal-open');
            const firstInput = document.getElementById('accountCurrentPassword');
            if (firstInput) setTimeout(() => firstInput.focus(), 120);
        };

        const closePwdModal = () => {
            accountPwdModal.classList.remove('active');
            if (!document.querySelector('.user-modal-overlay.active, .article-modal-overlay.active, .modal-overlay.active')) {
                document.body.classList.remove('modal-open');
            }
        };

        if (accountResetBtn) accountResetBtn.addEventListener('click', openPwdModal);
        if (accountPwdCloseBtn) accountPwdCloseBtn.addEventListener('click', closePwdModal);
        if (accountPwdCancelBtn) accountPwdCancelBtn.addEventListener('click', closePwdModal);

        accountPwdModal.addEventListener('click', (e) => {
            if (e.target === accountPwdModal) closePwdModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && accountPwdModal.classList.contains('active')) {
                closePwdModal();
            }
        });

        accountPwdModal.querySelectorAll('.account-pwd-eye').forEach((eyeBtn) => {
            eyeBtn.addEventListener('click', () => {
                const targetId = eyeBtn.getAttribute('data-pwd-target');
                const input = targetId ? document.getElementById(targetId) : null;
                if (!input) return;
                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                eyeBtn.classList.toggle('revealed');
            });
        });

        if (accountPwdForm) {
            accountPwdForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                clearPwdAlert();

                const currentPwd = document.getElementById('accountCurrentPassword')?.value || '';
                const newPwd = document.getElementById('accountNewPassword')?.value || '';
                const confirmPwd = document.getElementById('accountConfirmPassword')?.value || '';

                if (newPwd.length < 8) {
                    showPwdAlert('error', 'New password must be at least 8 characters long.');
                    return;
                }
                if (newPwd !== confirmPwd) {
                    showPwdAlert('error', 'New passwords do not match.');
                    return;
                }
                if (currentPwd === newPwd) {
                    showPwdAlert('error', 'New password must be different from your current password.');
                    return;
                }

                if (accountPwdSubmitBtn) {
                    accountPwdSubmitBtn.disabled = true;
                    accountPwdSubmitBtn.textContent = 'Updating...';
                }

                try {
                    const response = await fetch(accountPwdForm.getAttribute('action'), {
                        method: 'POST',
                        body: new FormData(accountPwdForm),
                        credentials: 'same-origin'
                    });
                    const data = await response.json();

                    if (data && data.csrf_token && accountPwdCsrfInput) {
                        accountPwdCsrfInput.value = data.csrf_token;
                    }

                    if (response.ok && data && data.success) {
                        showPwdAlert('success', data.message || 'Your password has been updated successfully.');
                        accountPwdForm.reset();
                    } else {
                        showPwdAlert('error', (data && data.message) ? data.message : 'Could not update password. Please try again.');
                    }
                } catch (err) {
                    showPwdAlert('error', 'Network error while updating password. Please try again.');
                } finally {
                    if (accountPwdSubmitBtn) {
                        accountPwdSubmitBtn.disabled = false;
                        accountPwdSubmitBtn.textContent = 'Update Password';
                    }
                }
            });
        }
    }

    // Global document interaction cleaner
    document.addEventListener('click', (e) => {
        if (accountDropdown && accountToggle && !accountDropdown.contains(e.target) && !accountToggle.contains(e.target)) {
            accountDropdown.classList.remove('active');
        }
        if (navMenu && menuToggle && !navMenu.contains(e.target) && !menuToggle.contains(e.target)) {
            navMenu.classList.remove('active');
            
            document.querySelectorAll('.nav-item.dropdown.open').forEach(opened => {
                opened.classList.remove('open');
            });
        }
    });
</script>
