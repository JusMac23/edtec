<?php
// Establish base paths so this footer works cleanly from both root and nested folders
$footerBase = $pathPrefix ?? '';
$footerAdminBase = $adminPrefix ?? 'admin/';
$footerCurrentPage = basename($_SERVER['PHP_SELF'] ?? '');
$footerJsonPath = __DIR__ . '/uploads/footer_content.json';

// Default fallback footer configuration
$footerData = [
    'blog_name'          => 'EDTEC',
    'footer_text'        => 'All rights reserved.',
    'footer_description' => 'Empowering learners with accessible, competency-based technical and specialized education.',
    'socials'            => [
        'facebook'  => '',
        'youtube'   => '',
        'instagram' => '',
        'twitter'   => '',
    ],
];

// Load and merge CMS footer settings if available
if (is_file($footerJsonPath)) {
    $existingFooter = json_decode((string) file_get_contents($footerJsonPath), true);
    if (is_array($existingFooter)) {
        $footerData = array_replace_recursive($footerData, $existingFooter);
    }
}

$resolveFooterSocialUrl = static function ($rawUrl, string $fallbackUrl): string {
    $url = trim((string) ($rawUrl ?? ''));
    if ($url === '' || $url === '#') {
        return $fallbackUrl;
    }
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . ltrim($url, '/');
    }
    return filter_var($url, FILTER_VALIDATE_URL) ? $url : $fallbackUrl;
};

$footerSocialLinks = [
    'facebook'  => $resolveFooterSocialUrl($footerData['socials']['facebook'] ?? '', 'https://www.facebook.com/ExpertDev2025'),
    'youtube'   => $resolveFooterSocialUrl($footerData['socials']['youtube'] ?? '', 'https://youtube.com/'),
    'instagram' => $resolveFooterSocialUrl($footerData['socials']['instagram'] ?? '', 'https://instagram.com/'),
    'twitter'   => $resolveFooterSocialUrl($footerData['socials']['twitter'] ?? '', 'https://twitter.com/'),
];

// Load academy contact details from database with safe institutional fallbacks
$footerContact = [
    'org_name'                 => 'ExpertDev and TechEd Channels (EDTEC) Academy Inc.',
    'org_address'              => 'RVM Farmview, Sitio Caburas, Zone 1, Mambulo Nuevo, Libmanan, Camarines Sur, Region 5, Philippines, 4407',
    'org_email'                => !empty($org_email) ? (string) $org_email : 'edtec2025@gmail.com',
    'org_contact_number_globe' => '09175183081',
    'org_contact_number_smart' => '09985531732',
];

try {
    $footerDb = $pdo ?? $conn ?? $db ?? null;
    if ($footerDb instanceof PDO) {
        $footerContactStmt = $footerDb->query("SELECT org_name, org_address, org_email, org_contact_number_globe, org_contact_number_smart FROM cms_contact_page ORDER BY org_id ASC LIMIT 1");
        $footerContactRow = $footerContactStmt ? $footerContactStmt->fetch(PDO::FETCH_ASSOC) : false;
        if (is_array($footerContactRow)) {
            foreach ($footerContact as $k => $fallbackVal) {
                $val = trim((string) ($footerContactRow[$k] ?? ''));
                if ($val !== '') {
                    $footerContact[$k] = $val;
                }
            }
        }
    }
} catch (\Throwable $e) {
    error_log("Footer Contact DB Fetch Error: " . $e->getMessage());
}

$footerPhones = [];
foreach (['Globe' => $footerContact['org_contact_number_globe'], 'Smart' => $footerContact['org_contact_number_smart']] as $carrier => $rawPhone) {
    $cleanDisplay = trim((string) $rawPhone);
    if ($cleanDisplay !== '' && stripos($cleanDisplay, 'no contact') === false) {
        $telHref = preg_replace('/[^0-9+]/', '', $cleanDisplay);
        $footerPhones[] = [
            'carrier' => $carrier,
            'display' => $cleanDisplay,
            'href'    => $telHref !== '' ? 'tel:' . $telHref : '',
        ];
    }
}
?>

<?php
    $footerColClasses = 'flex flex-col';
    $footerHeadingClasses = 'mt-0 mb-[1.15rem] text-[1.02rem] font-bold text-slate-50 tracking-[-0.01em]';
    $footerListClasses = 'list-none m-0 p-0 flex flex-col gap-[0.62rem]';
    $footerLinkClasses = 'group/flink inline-flex items-start gap-[0.55rem] text-slate-300 no-underline text-sm font-medium leading-[1.45] transition-[color,transform] duration-200 ease-in-out hover:text-amber-500 dark:hover:text-amber-400 hover:translate-x-0.5 [&.is-current]:text-amber-500 dark:[&.is-current]:text-amber-400';
    $footerIconClasses = 'w-4 h-4 min-w-4 mt-0.5 text-slate-50 fill-current shrink-0 transition-colors duration-200 ease-in-out group-hover/flink:text-amber-500 dark:group-hover/flink:text-amber-400';
    $footerStrokeIconClasses = 'w-4 h-4 min-w-4 mt-0.5 text-slate-50 fill-none stroke-current stroke-2 [stroke-linecap:round] [stroke-linejoin:round] shrink-0 transition-colors duration-200 ease-in-out group-hover/flink:text-amber-500 dark:group-hover/flink:text-amber-400';
    $footerContactRowClasses = 'flex items-start gap-[0.55rem] text-slate-300 text-sm font-medium leading-normal';
    $footerContactLinkClasses = 'text-slate-300 no-underline break-words transition-colors duration-200 ease-in-out hover:text-amber-500 dark:hover:text-amber-400';
?>
<footer class="edtec-site-footer bg-slate-900 dark:bg-slate-950 border-t border-white/10 dark:border-white/8 text-slate-50 font-sans text-[0.9rem] w-full box-border mt-auto shadow-[0_-4px_20px_rgba(15,23,42,0.2)] dark:shadow-[0_-4px_20px_rgba(0,0,0,0.5)] text-left transition-[background-color,color,border-color] duration-300 ease-in-out">
    <div class="max-w-[1200px] mx-auto pt-15 px-6 pb-11 box-border max-[480px]:pt-11 max-[480px]:px-[1.15rem] max-[480px]:pb-8">
        <div class="grid grid-cols-[1fr_1.15fr_1.05fr_0.85fr_1.35fr] gap-y-8 gap-x-9 items-start max-[1024px]:grid-cols-3 max-[1024px]:gap-8 max-[720px]:grid-cols-2 max-[720px]:gap-y-7 max-[720px]:gap-x-6 max-[480px]:grid-cols-1 max-[480px]:gap-[1.65rem]">

            <!-- Column 1: About Us -->
            <nav class="<?= $footerColClasses ?>" aria-label="About Us">
                <h3 class="<?= $footerHeadingClasses ?>">About Us</h3>
                <ul class="<?= $footerListClasses ?>">
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>about.php#about" class="<?= $footerLinkClasses ?><?= $footerCurrentPage === 'about.php' ? ' is-current' : '' ?>">Facts and History</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>about.php#mission-vision" class="<?= $footerLinkClasses ?>">Mission and Vision</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>about.php#goals" class="<?= $footerLinkClasses ?>">Goals</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>about.php#tagline" class="<?= $footerLinkClasses ?>">Tagline</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>officers.php" class="<?= $footerLinkClasses ?><?= $footerCurrentPage === 'officers.php' ? ' is-current' : '' ?>">Officers</a>
                    </li>
                </ul>
            </nav>

            <!-- Column 2: Courses -->
            <nav class="<?= $footerColClasses ?>" aria-label="Courses">
                <h3 class="<?= $footerHeadingClasses ?>">Courses</h3>
                <ul class="<?= $footerListClasses ?>">
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>courses.php" class="<?= $footerLinkClasses ?><?= $footerCurrentPage === 'courses.php' ? ' is-current' : '' ?>">All Programs</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>courses.php#2-year-bundled" class="<?= $footerLinkClasses ?>">2-year Bundled Courses</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>courses.php#nominal-duration" class="<?= $footerLinkClasses ?>">Nominal Duration Courses</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>courses.php#special-training" class="<?= $footerLinkClasses ?>">Special Training Courses</a>
                    </li>
                </ul>
            </nav>

            <!-- Column 3: Navigation & Policy Guidelines -->
            <nav class="<?= $footerColClasses ?>" aria-label="Navigation and Policy Guidelines">
                <h3 class="<?= $footerHeadingClasses ?>">Academics &amp; Links</h3>
                <ul class="<?= $footerListClasses ?>">
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>index.php" class="<?= $footerLinkClasses ?><?= $footerCurrentPage === 'index.php' ? ' is-current' : '' ?>">Home</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>academic-rules.php" class="<?= $footerLinkClasses ?><?= $footerCurrentPage === 'academic-rules.php' ? ' is-current' : '' ?>">Academic Rules</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>administrative-rules.php" class="<?= $footerLinkClasses ?><?= $footerCurrentPage === 'administrative-rules.php' ? ' is-current' : '' ?>">Administrative Rules</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>enroll.php" class="<?= $footerLinkClasses ?><?= $footerCurrentPage === 'enroll.php' ? ' is-current' : '' ?>">Enroll Now</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>enroll-status.php" class="<?= $footerLinkClasses ?><?= $footerCurrentPage === 'enroll-status.php' ? ' is-current' : '' ?>">Check Status &amp; Receipt</a>
                    </li>
                    <?php if (isset($userId) && $userId && isset($currentUser)): ?>
                        <li>
                            <a href="<?= htmlspecialchars($footerAdminBase, ENT_QUOTES, 'UTF-8') ?>dashboard.php" class="<?= $footerLinkClasses ?>">CMS Panel</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>

            <!-- Column 4: Follow Us -->
            <div class="<?= $footerColClasses ?>">
                <h3 class="<?= $footerHeadingClasses ?>">Follow Us</h3>
                <ul class="<?= $footerListClasses ?>">
                    <li>
                        <a href="<?= htmlspecialchars($footerSocialLinks['facebook'], ENT_QUOTES, 'UTF-8') ?>" class="<?= $footerLinkClasses ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <svg class="<?= $footerIconClasses ?>" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M18.77,7.46H14.5v-1.9c0-.9.6-1.1,1-1.1h3V.5h-4.33C10.24.5,9.5,3.44,9.5,5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4Z"/>
                            </svg>
                            <span>Facebook</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerSocialLinks['youtube'], ENT_QUOTES, 'UTF-8') ?>" class="<?= $footerLinkClasses ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                            <svg class="<?= $footerIconClasses ?>" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M21.58,6.18A2.71,2.71,0,0,0,19.67,4.3C18,3.85,12,3.85,12,3.85s-6,0-7.67.45A2.71,2.71,0,0,0,2.42,6.18C2,7.82,2,12,2,12s0,4.18.42,5.82a2.71,2.71,0,0,0,1.91,1.88C6,20.15,12,20.15,12,20.15s6,0,7.67-.45a2.71,2.71,0,0,0,1.91-1.88C22,16.18,22,12,22,12s0-4.18-.42-5.82ZM9.6,15.5V8.5l6.5,3.5-6.5,3.5Z"/>
                            </svg>
                            <span>YouTube</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerSocialLinks['instagram'], ENT_QUOTES, 'UTF-8') ?>" class="<?= $footerLinkClasses ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <svg class="<?= $footerIconClasses ?>" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12,5.74c-2.14,0-3.86,1.72-3.86,3.86S9.86,13.46,12,13.46s3.86-1.72,3.86-3.86S14.14,5.74,12,5.74Zm0,6.33a2.47,2.47,0,1,1,2.47-2.47A2.47,2.47,0,0,1,12,12.07Z"/>
                                <path d="M16.92,5.43a1.05,1.05,0,1,1-1.05-1.05,1.05,1.05,0,0,1,1.05,1.05Z"/>
                                <path d="M11.96,2h.08c2.68,0,3,0,4.06.05a5.55,5.55,0,0,1,1.86.35,3.34,3.34,0,0,1,1.91,1.91,5.55,5.55,0,0,1,.35,1.86c.05,1.06.05,1.38.05,4.06s0,3-.05,4.06a5.55,5.55,0,0,1-.35,1.86,3.34,3.34,0,0,1-1.91,1.91,5.55,5.55,0,0,1-1.86.35c-1.06.05-1.38.05-4.06.05h-.08c-2.68,0-3,0-4.06-.05a5.55,5.55,0,0,1-1.86-.35,3.34,3.34,0,0,1-1.91-1.91,5.55,5.55,0,0,1-.35-1.86c-.05-1.06-.05-1.38-.05-4.06s0-3,.05-4.06a5.55,5.55,0,0,1,.35-1.86A3.34,3.34,0,0,1,6.04,2.4,5.55,5.55,0,0,1,7.9,2.05C8.96,2,9.28,2,11.96,2ZM12,4c-2.64,0-2.97,0-4,.05a3.52,3.52,0,0,0-1.18.22,1.34,1.34,0,0,0-.77.77A3.52,3.52,0,0,0,5.83,6.22C5.78,7.25,5.77,7.58,5.77,12s0,4.75.05,5.78a3.52,3.52,0,0,0,.22,1.18,1.34,1.34,0,0,0,.77.77,3.52,3.52,0,0,0,1.18.22c1.03.05,1.36.05,4,.05s2.97,0,4-.05a3.52,3.52,0,0,0,1.18-.22,1.34,1.34,0,0,0,.77-.77,3.52,3.52,0,0,0,.22-1.18c.05-1.03.05-1.36.05-4s0-2.97-.05-4a3.52,3.52,0,0,0-.22-1.18,1.34,1.34,0,0,0-.77-.77A3.52,3.52,0,0,0,18,4.05C16.97,4,16.64,4,14,4h-2Z"/>
                            </svg>
                            <span>Instagram</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerSocialLinks['twitter'], ENT_QUOTES, 'UTF-8') ?>" class="<?= $footerLinkClasses ?>" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                            <svg class="<?= $footerIconClasses ?>" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M23,3a10.9,10.9,0,0,1-3.14,1.53,4.48,4.48,0,0,0-7.86,3v1A10.66,10.66,0,0,1,3,4s-4,9,5,13a11.64,11.64,0,0,1-7,2c9,5,20,0,20-11.5a4.5,4.5,0,0,0-.08-.83A7.72,7.72,0,0,0,23,3Z"/>
                            </svg>
                            <span>Twitter</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 5: Contact Us -->
            <div class="<?= $footerColClasses ?>">
                <h3 class="<?= $footerHeadingClasses ?>">Contact Us</h3>
                <ul class="<?= $footerListClasses ?>">
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>contact.php" class="<?= $footerLinkClasses ?><?= $footerCurrentPage === 'contact.php' ? ' is-current' : '' ?>">
                            <svg class="<?= $footerStrokeIconClasses ?>" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                            <span>Contact Us</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:<?= htmlspecialchars($footerContact['org_email'], ENT_QUOTES, 'UTF-8') ?>" class="<?= $footerLinkClasses ?>">
                            <svg class="<?= $footerStrokeIconClasses ?>" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                            </svg>
                            <span><?= htmlspecialchars($footerContact['org_email'], ENT_QUOTES, 'UTF-8') ?></span>
                        </a>
                    </li>
                    <li class="<?= $footerContactRowClasses ?>">
                        <svg class="<?= $footerStrokeIconClasses ?>" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>contact.php" class="<?= $footerContactLinkClasses ?>">
                            <?= htmlspecialchars($footerContact['org_address'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </li>
                    <?php if (!empty($footerPhones)): ?>
                        <li class="<?= $footerContactRowClasses ?>">
                            <svg class="<?= $footerStrokeIconClasses ?>" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            <span>
                                <?php foreach ($footerPhones as $pIdx => $phone): ?>
                                    <?php if ($pIdx > 0) echo '<br>'; ?>
                                    <?= htmlspecialchars($phone['carrier'], ENT_QUOTES, 'UTF-8') ?>:
                                    <?php if ($phone['href'] !== ''): ?>
                                        <a href="<?= htmlspecialchars($phone['href'], ENT_QUOTES, 'UTF-8') ?>" class="<?= $footerContactLinkClasses ?>"><?= htmlspecialchars($phone['display'], ENT_QUOTES, 'UTF-8') ?></a>
                                    <?php else: ?>
                                        <?= htmlspecialchars($phone['display'], ENT_QUOTES, 'UTF-8') ?>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </span>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

        </div>

        <!-- Bottom Bar -->
        <div class="mt-14 pt-8 border-t border-white/10 dark:border-white/8 flex items-center justify-between flex-wrap gap-y-5 gap-x-8 max-[720px]:flex-col max-[720px]:items-start max-[720px]:mt-10 max-[720px]:pt-6">
            <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>index.php" class="inline-flex items-center gap-[0.85rem] no-underline text-slate-50 transition-opacity duration-200 ease-in-out hover:opacity-90">
                <span class="w-[46px] h-[46px] rounded-[10px] border border-white/25 bg-white p-[3px] box-border inline-flex items-center justify-center overflow-hidden shrink-0 shadow-[0_4px_12px_rgba(0,0,0,0.22)]">
                    <img class="w-full h-full object-contain block" src="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>public/assets/edtec-logo.jpg" alt="EDTEC Academy Logo">
                </span>
                <span class="flex flex-col leading-[1.2]">
                    <span class="text-[1.1rem] font-extrabold tracking-[0.04em] text-slate-50"><?= htmlspecialchars($footerData['blog_name'] ?? 'EDTEC', ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="text-[0.72rem] font-semibold tracking-[0.08em] uppercase text-slate-400 mt-0.5">SEC Reg. No. 2025040199006-61</span>
                </span>
            </a>

            <p class="m-0 text-[0.84rem] font-medium text-slate-300 leading-normal">
                Copyright &copy; <?= date('Y') ?> EDTEC Academy Inc. <?= htmlspecialchars($footerData['footer_text'] ?? 'All rights reserved.', ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>
    </div>
</footer>

<?php if (empty($_SESSION['user_id']) && empty($userId) && !isset($_COOKIE['edtec_cookie_consent'])): ?>
    <div id="edtecCookieBanner" class="hidden fixed bottom-0 inset-x-0 w-full z-[9998] bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-t border-slate-200 dark:border-white/12 py-6 px-6 shadow-[0_-12px_35px_-8px_rgba(15,23,42,0.22)] dark:shadow-[0_-12px_35px_-8px_rgba(0,0,0,0.75)] transition-all duration-300 print:hidden" role="dialog" aria-live="polite" aria-labelledby="cookieConsentTitle">
        <div class="max-w-5xl mx-auto flex flex-col items-center text-center">
            <div class="inline-flex items-center justify-center gap-2.5">
                <span class="w-10 h-10 rounded-xl bg-amber-500/12 dark:bg-amber-400/15 text-amber-600 dark:text-amber-400 inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined !text-[24px]">cookie</span>
                </span>
                <h3 id="cookieConsentTitle" class="m-0 text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-slate-50 leading-snug">We Value Your Privacy</h3>
            </div>
            <p class="mt-2.5 mb-0 text-[0.95rem] sm:text-base leading-[1.6] text-slate-600 dark:text-slate-300 max-w-3xl">
                This website uses cookies to enhance your browsing experience, analyze website traffic, and improve our services. You may accept all cookies or manage your preferences.
            </p>
            <div class="mt-5 flex items-center justify-center gap-3 flex-wrap w-full">
                <button type="button" id="cookieAcceptAllBtn" class="min-w-[150px] py-2.5 px-7 rounded-xl border-0 bg-indigo-600 dark:bg-indigo-500 text-white font-sans text-sm font-bold cursor-pointer transition-all duration-200 hover:bg-indigo-700 dark:hover:bg-indigo-400 hover:-translate-y-px shadow-[0_4px_12px_rgba(79,70,229,0.28)]">
                    Accept All
                </button>
                <button type="button" id="cookieRejectAllBtn" class="min-w-[150px] py-2.5 px-7 rounded-xl border border-slate-300 dark:border-white/15 bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 font-sans text-sm font-bold cursor-pointer transition-all duration-200 hover:bg-slate-200 dark:hover:bg-slate-700">
                    Reject All
                </button>
            </div>
        </div>
    </div>
    <script>
        (function () {
            var banner = document.getElementById('edtecCookieBanner');
            if (!banner) return;

            var stored = null;
            try {
                stored = localStorage.getItem('edtec_cookie_consent');
            } catch (e) {}

            if (!stored && document.cookie.indexOf('edtec_cookie_consent=') === -1) {
                banner.classList.remove('hidden');
                banner.classList.add('animate-flash-in');
            } else {
                banner.remove();
                return;
            }

            var saveConsent = function (choice) {
                try {
                    localStorage.setItem('edtec_cookie_consent', choice);
                } catch (e) {}
                document.cookie = 'edtec_cookie_consent=' + encodeURIComponent(choice) + '; max-age=15552000; path=/; SameSite=Lax';
                banner.classList.add('opacity-0', 'translate-y-2');
                window.setTimeout(function () {
                    banner.remove();
                }, 260);
            };

            document.getElementById('cookieAcceptAllBtn')?.addEventListener('click', function () {
                saveConsent('accepted');
            });
            document.getElementById('cookieRejectAllBtn')?.addEventListener('click', function () {
                saveConsent('rejected');
            });
        })();
    </script>
<?php endif; ?>
