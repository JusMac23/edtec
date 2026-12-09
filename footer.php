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

<style>
    /* Footer Theme Variables — Matched to Header Palette */
    :root {
        --footer-bg: #0f172a;
        --footer-border: rgba(255, 255, 255, 0.1);
        --footer-text: #f8fafc;
        --footer-text-muted: #cbd5e1;
        --footer-text-subtle: #94a3b8;
        --footer-accent: #f59e0b;
        --footer-shadow: rgba(15, 23, 42, 0.2);
    }

    [data-theme="dark"], body.dark {
        --footer-bg: #020617;
        --footer-border: rgba(255, 255, 255, 0.08);
        --footer-text: #f8fafc;
        --footer-text-muted: #cbd5e1;
        --footer-text-subtle: #94a3b8;
        --footer-accent: #fbbf24;
        --footer-shadow: rgba(0, 0, 0, 0.5);
    }

    /* Footer Root Layout */
    footer.edtec-site-footer {
        background-color: var(--footer-bg);
        border-top: 1px solid var(--footer-border);
        color: var(--footer-text);
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        font-size: 0.9rem;
        width: 100%;
        box-sizing: border-box;
        margin-top: auto;
        box-shadow: 0 -4px 20px var(--footer-shadow);
        text-align: left;
        transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 3.75rem 1.5rem 2.75rem;
        box-sizing: border-box;
    }

    /* Top Multi-Column Directory */
    .footer-columns-grid {
        display: grid;
        grid-template-columns: 1fr 1.15fr 1.05fr 0.85fr 1.35fr;
        gap: 2rem 2.25rem;
        align-items: start;
    }

    .footer-col {
        display: flex;
        flex-direction: column;
    }

    .footer-col-heading {
        margin: 0 0 1.15rem 0;
        font-size: 1.02rem;
        font-weight: 700;
        color: var(--footer-text);
        letter-spacing: -0.01em;
    }

    .footer-link-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 0.62rem;
    }

    .footer-link-list li a {
        display: inline-flex;
        align-items: flex-start;
        gap: 0.55rem;
        color: var(--footer-text-muted);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        line-height: 1.45;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .footer-link-list li a:hover,
    .footer-link-list li a.is-current {
        color: var(--footer-accent);
    }

    .footer-link-list li a:hover {
        transform: translateX(2px);
    }

    /* Inline Icons for Follow Us & Contact Us */
    .footer-inline-icon {
        width: 16px;
        height: 16px;
        min-width: 16px;
        margin-top: 2px;
        color: var(--footer-text);
        fill: currentColor;
        flex-shrink: 0;
        transition: color 0.2s ease;
    }

    .footer-inline-icon--stroke {
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .footer-link-list li a:hover .footer-inline-icon {
        color: var(--footer-accent);
    }

    .footer-contact-row {
        display: flex;
        align-items: flex-start;
        gap: 0.55rem;
        color: var(--footer-text-muted);
        font-size: 0.875rem;
        font-weight: 500;
        line-height: 1.5;
    }

    .footer-contact-row a {
        color: var(--footer-text-muted);
        text-decoration: none;
        word-break: break-word;
        transition: color 0.2s ease;
    }

    .footer-contact-row a:hover {
        color: var(--footer-accent);
    }

    /* Bottom Institutional Emblem & Copyright Bar */
    .footer-bottom-bar {
        margin-top: 3.5rem;
        padding-top: 2rem;
        border-top: 1px solid var(--footer-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1.25rem 2rem;
    }

    .footer-brand-lockup {
        display: inline-flex;
        align-items: center;
        gap: 0.85rem;
        text-decoration: none;
        color: var(--footer-text);
        transition: opacity 0.2s ease;
    }

    .footer-brand-lockup:hover {
        opacity: 0.9;
    }

    .footer-emblem {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: #ffffff;
        padding: 3px;
        box-sizing: border-box;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.22);
    }

    .footer-emblem img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .footer-brand-words {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .footer-brand-title {
        font-size: 1.1rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        color: var(--footer-text);
    }

    .footer-brand-subtitle {
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--footer-text-subtle);
        margin-top: 2px;
    }

    .footer-info {
        margin: 0;
        font-size: 0.84rem;
        font-weight: 500;
        color: var(--footer-text-muted);
        line-height: 1.5;
    }

    /* Responsive Breakpoints */
    @media screen and (max-width: 1024px) {
        .footer-columns-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 2rem;
        }
    }

    @media screen and (max-width: 720px) {
        .footer-columns-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.75rem 1.5rem;
        }
        .footer-bottom-bar {
            flex-direction: column;
            align-items: flex-start;
            margin-top: 2.5rem;
            padding-top: 1.5rem;
        }
    }

    @media screen and (max-width: 480px) {
        .footer-container {
            padding: 2.75rem 1.15rem 2rem;
        }
        .footer-columns-grid {
            grid-template-columns: 1fr;
            gap: 1.65rem;
        }
    }
</style>

<footer class="edtec-site-footer">
    <div class="footer-container">
        <div class="footer-columns-grid">

            <!-- Column 1: About Us -->
            <nav class="footer-col" aria-label="About Us">
                <h3 class="footer-col-heading">About Us</h3>
                <ul class="footer-link-list">
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>about.php#about" class="<?= $footerCurrentPage === 'about.php' ? 'is-current' : '' ?>">Facts and History</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>about.php#mission-vision">Mission and Vision</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>about.php#goals">Goals</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>about.php#tagline">Tagline</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>officers.php" class="<?= $footerCurrentPage === 'officers.php' ? 'is-current' : '' ?>">Officers</a>
                    </li>
                </ul>
            </nav>

            <!-- Column 2: Courses -->
            <nav class="footer-col" aria-label="Courses">
                <h3 class="footer-col-heading">Courses</h3>
                <ul class="footer-link-list">
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>courses.php" class="<?= $footerCurrentPage === 'courses.php' ? 'is-current' : '' ?>">All Programs</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>courses.php#2-year-bundled">2-year Bundled Courses</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>courses.php#nominal-duration">Nominal Duration Courses</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>courses.php#special-training">Special Training Courses</a>
                    </li>
                </ul>
            </nav>

            <!-- Column 3: Navigation & Policy Guidelines -->
            <nav class="footer-col" aria-label="Navigation and Policy Guidelines">
                <h3 class="footer-col-heading">Academics &amp; Links</h3>
                <ul class="footer-link-list">
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>index.php" class="<?= $footerCurrentPage === 'index.php' ? 'is-current' : '' ?>">Home</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>academic-rules.php" class="<?= $footerCurrentPage === 'academic-rules.php' ? 'is-current' : '' ?>">Academic Rules</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>administrative-rules.php" class="<?= $footerCurrentPage === 'administrative-rules.php' ? 'is-current' : '' ?>">Administrative Rules</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>enroll.php" class="<?= $footerCurrentPage === 'enroll.php' ? 'is-current' : '' ?>">Enroll Now</a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>enroll-status.php" class="<?= $footerCurrentPage === 'enroll-status.php' ? 'is-current' : '' ?>">Check Status &amp; Receipt</a>
                    </li>
                    <?php if (isset($userId) && $userId && isset($currentUser)): ?>
                        <li>
                            <a href="<?= htmlspecialchars($footerAdminBase, ENT_QUOTES, 'UTF-8') ?>dashboard.php">CMS Panel</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>

            <!-- Column 4: Follow Us -->
            <div class="footer-col">
                <h3 class="footer-col-heading">Follow Us</h3>
                <ul class="footer-link-list">
                    <li>
                        <a href="<?= htmlspecialchars($footerSocialLinks['facebook'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <svg class="footer-inline-icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M18.77,7.46H14.5v-1.9c0-.9.6-1.1,1-1.1h3V.5h-4.33C10.24.5,9.5,3.44,9.5,5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4Z"/>
                            </svg>
                            <span>Facebook</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerSocialLinks['youtube'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                            <svg class="footer-inline-icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M21.58,6.18A2.71,2.71,0,0,0,19.67,4.3C18,3.85,12,3.85,12,3.85s-6,0-7.67.45A2.71,2.71,0,0,0,2.42,6.18C2,7.82,2,12,2,12s0,4.18.42,5.82a2.71,2.71,0,0,0,1.91,1.88C6,20.15,12,20.15,12,20.15s6,0,7.67-.45a2.71,2.71,0,0,0,1.91-1.88C22,16.18,22,12,22,12s0-4.18-.42-5.82ZM9.6,15.5V8.5l6.5,3.5-6.5,3.5Z"/>
                            </svg>
                            <span>YouTube</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerSocialLinks['instagram'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <svg class="footer-inline-icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12,5.74c-2.14,0-3.86,1.72-3.86,3.86S9.86,13.46,12,13.46s3.86-1.72,3.86-3.86S14.14,5.74,12,5.74Zm0,6.33a2.47,2.47,0,1,1,2.47-2.47A2.47,2.47,0,0,1,12,12.07Z"/>
                                <path d="M16.92,5.43a1.05,1.05,0,1,1-1.05-1.05,1.05,1.05,0,0,1,1.05,1.05Z"/>
                                <path d="M11.96,2h.08c2.68,0,3,0,4.06.05a5.55,5.55,0,0,1,1.86.35,3.34,3.34,0,0,1,1.91,1.91,5.55,5.55,0,0,1,.35,1.86c.05,1.06.05,1.38.05,4.06s0,3-.05,4.06a5.55,5.55,0,0,1-.35,1.86,3.34,3.34,0,0,1-1.91,1.91,5.55,5.55,0,0,1-1.86.35c-1.06.05-1.38.05-4.06.05h-.08c-2.68,0-3,0-4.06-.05a5.55,5.55,0,0,1-1.86-.35,3.34,3.34,0,0,1-1.91-1.91,5.55,5.55,0,0,1-.35-1.86c-.05-1.06-.05-1.38-.05-4.06s0-3,.05-4.06a5.55,5.55,0,0,1,.35-1.86A3.34,3.34,0,0,1,6.04,2.4,5.55,5.55,0,0,1,7.9,2.05C8.96,2,9.28,2,11.96,2ZM12,4c-2.64,0-2.97,0-4,.05a3.52,3.52,0,0,0-1.18.22,1.34,1.34,0,0,0-.77.77A3.52,3.52,0,0,0,5.83,6.22C5.78,7.25,5.77,7.58,5.77,12s0,4.75.05,5.78a3.52,3.52,0,0,0,.22,1.18,1.34,1.34,0,0,0,.77.77,3.52,3.52,0,0,0,1.18.22c1.03.05,1.36.05,4,.05s2.97,0,4-.05a3.52,3.52,0,0,0,1.18-.22,1.34,1.34,0,0,0,.77-.77,3.52,3.52,0,0,0,.22-1.18c.05-1.03.05-1.36.05-4s0-2.97-.05-4a3.52,3.52,0,0,0-.22-1.18,1.34,1.34,0,0,0-.77-.77A3.52,3.52,0,0,0,18,4.05C16.97,4,16.64,4,14,4h-2Z"/>
                            </svg>
                            <span>Instagram</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($footerSocialLinks['twitter'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                            <svg class="footer-inline-icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M23,3a10.9,10.9,0,0,1-3.14,1.53,4.48,4.48,0,0,0-7.86,3v1A10.66,10.66,0,0,1,3,4s-4,9,5,13a11.64,11.64,0,0,1-7,2c9,5,20,0,20-11.5a4.5,4.5,0,0,0-.08-.83A7.72,7.72,0,0,0,23,3Z"/>
                            </svg>
                            <span>Twitter</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 5: Contact Us -->
            <div class="footer-col">
                <h3 class="footer-col-heading">Contact Us</h3>
                <ul class="footer-link-list">
                    <li>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>contact.php" class="<?= $footerCurrentPage === 'contact.php' ? 'is-current' : '' ?>">
                            <svg class="footer-inline-icon footer-inline-icon--stroke" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                            <span>Contact Us</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:<?= htmlspecialchars($footerContact['org_email'], ENT_QUOTES, 'UTF-8') ?>">
                            <svg class="footer-inline-icon footer-inline-icon--stroke" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                            </svg>
                            <span><?= htmlspecialchars($footerContact['org_email'], ENT_QUOTES, 'UTF-8') ?></span>
                        </a>
                    </li>
                    <li class="footer-contact-row">
                        <svg class="footer-inline-icon footer-inline-icon--stroke" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>contact.php">
                            <?= htmlspecialchars($footerContact['org_address'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </li>
                    <?php if (!empty($footerPhones)): ?>
                        <li class="footer-contact-row">
                            <svg class="footer-inline-icon footer-inline-icon--stroke" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            <span>
                                <?php foreach ($footerPhones as $pIdx => $phone): ?>
                                    <?php if ($pIdx > 0) echo '<br>'; ?>
                                    <?= htmlspecialchars($phone['carrier'], ENT_QUOTES, 'UTF-8') ?>:
                                    <?php if ($phone['href'] !== ''): ?>
                                        <a href="<?= htmlspecialchars($phone['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($phone['display'], ENT_QUOTES, 'UTF-8') ?></a>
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
        <div class="footer-bottom-bar">
            <a href="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>index.php" class="footer-brand-lockup">
                <span class="footer-emblem">
                    <img src="<?= htmlspecialchars($footerBase, ENT_QUOTES, 'UTF-8') ?>public/assets/edtec-logo.jpg" alt="EDTEC Academy Logo">
                </span>
                <span class="footer-brand-words">
                    <span class="footer-brand-title"><?= htmlspecialchars($footerData['blog_name'] ?? 'EDTEC', ENT_QUOTES, 'UTF-8') ?> ACADEMY</span>
                    <span class="footer-brand-subtitle">SEC Reg. No. 2025040199006-61</span>
                </span>
            </a>

            <p class="footer-info">
                Copyright &copy; <?= date('Y') ?> <?= htmlspecialchars($footerContact['org_name'], ENT_QUOTES, 'UTF-8') ?>. <?= htmlspecialchars($footerData['footer_text'] ?? 'All rights reserved.', ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>
    </div>
</footer>
