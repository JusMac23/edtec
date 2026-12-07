<?php

// Authenticate and initialize safe database configurations
require_once __DIR__ . '/auth/auth.php';

// Safe programmatic fallback values (including new image track variables)
$aboutData = [
    'hero_title'    => 'About our organization.',
    'hero_desc1'     => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
    'hero_desc2'     => 'Additional description for the hero banner.',
    'hero_desc3'     => 'Yet another description for the hero banner.',
    'hero_desc4'     => 'One more description for the hero banner.',
    'hero_desc5'     => 'Final description for the hero banner.',

    'mission_title' => 'Our Mission',
    'mission_p'    => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
    'mission_img'   => '',
    'vision_title'  => 'Our Vision',
    'vision_p'      => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
    'vision_img'    => '',

    'goals_title'   => 'Our Goals',
    'goals_p1'       => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
    'goals_p2'       => 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
    'goals_p3'       => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
    'goals_p4'       => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
    'goals_p5'       => 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
    'goals_p6'       => 'Additional goal description 6.',
    'goals_p7'       => 'Additional goal description 7.',
    'goals_p8'       => 'Additional goal description 8.',

    'tagline_title' => 'Our Tagline',
    'tagline_p1'     => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
    'tagline_p2'     => 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
    'tagline_p3'     => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
    'tagline_p4'     => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
    'tagline_p5'     => 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
];

// Fetch content from the database table "cms_about_page" and optional overflow fields
$extraAboutFields = ['hero_desc' => [], 'goals_p' => [], 'tagline_p' => []];
$repeatingKeys = [
    'hero_desc1', 'hero_desc2', 'hero_desc3', 'hero_desc4', 'hero_desc5',
    'goals_p1', 'goals_p2', 'goals_p3', 'goals_p4', 'goals_p5', 'goals_p6', 'goals_p7', 'goals_p8',
    'tagline_p1', 'tagline_p2', 'tagline_p3', 'tagline_p4', 'tagline_p5',
];

try {
    // Check if a PDO instance is available (fallback to $conn if that's your variable name)
    $db = $pdo ?? $conn ?? null;

    if ($db instanceof PDO) {
        $stmt = $db->prepare("SELECT * FROM cms_about_page LIMIT 1");
        $stmt->execute();
        $dbData = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dbData) {
            foreach ($dbData as $key => $value) {
                if ($value === null) {
                    continue;
                }
                if (in_array($key, $repeatingKeys, true)) {
                    // Respect intentionally empty optional fields from DB instead of falling back to Lorem Ipsum
                    $aboutData[$key] = $value;
                } elseif ($value !== '') {
                    $aboutData[$key] = $value;
                }
            }
        }

        try {
            $extraStmt = $db->query("SELECT section_key, content FROM cms_about_extra_fields ORDER BY sort_order ASC, id ASC");
            while ($extraRow = $extraStmt->fetch(PDO::FETCH_ASSOC)) {
                $secKey = $extraRow['section_key'] ?? '';
                if (isset($extraAboutFields[$secKey]) && trim((string)($extraRow['content'] ?? '')) !== '') {
                    $extraAboutFields[$secKey][] = (string)$extraRow['content'];
                }
            }
        } catch (PDOException $extraEx) {
            // Companion table may not exist yet before first save with extra fields
        }
    }
} catch (PDOException $e) {
    // Fail gracefully: log the error and let fallback text display
    error_log("Database error fetching about page content: " . $e->getMessage());
}

$collectSectionParagraphs = function(array $data, array $extraList, string $prefix, int $baseCount): array {
    $items = [];
    for ($i = 1; $i <= $baseCount; $i++) {
        $val = (string)($data[$prefix . $i] ?? '');
        if (trim($val) !== '') {
            $items[] = $val;
        }
    }
    foreach ($extraList as $extraVal) {
        if (trim((string)$extraVal) !== '') {
            $items[] = (string)$extraVal;
        }
    }
    return $items;
};

$heroParagraphs = $collectSectionParagraphs($aboutData, $extraAboutFields['hero_desc'], 'hero_desc', 5);
$goalsList      = $collectSectionParagraphs($aboutData, $extraAboutFields['goals_p'], 'goals_p', 8);
$taglinesList   = $collectSectionParagraphs($aboutData, $extraAboutFields['tagline_p'], 'tagline_p', 5);

// Global sanitization check for image file-paths to prevent Directory Traversal manipulations
foreach (['mission_img', 'vision_img'] as $imgKey) {
    if (!empty($aboutData[$imgKey])) {
        // Enforce basic cleanup checks to eliminate potential path injections (e.g., ../../../etc/passwd)
        $aboutData[$imgKey] = str_replace(['../', '..\\'], '', $aboutData[$imgKey]);
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - EDTEC Academy</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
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
    <link rel="stylesheet" href="./css/effects.css">
    <script src="./js/effects.js" defer></script>

    <style>
        /* Theme Alignment System (Matches Header & Footer Palette) */
        :root { --page-bg: #f8fafc; --card-bg: #ffffff; --card-border: rgba(226, 232, 240, 0.8); --text-main: #0f172a; --text-subtle: #64748b; --accent-primary: #4f46e5; --accent-primary-hover: #4338ca; --accent-amber: #f59e0b; --badge-bg: rgba(79, 70, 229, 0.08); --badge-border: rgba(79, 70, 229, 0.2); --badge-text: #4f46e5; --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.08); --shadow-lg: 0 20px 25px -5px rgba(15, 23, 42, 0.12); }
        [data-theme="dark"], body.dark { --page-bg: #020617; --card-bg: #0f172a; --card-border: rgba(255, 255, 255, 0.08); --text-main: #f8fafc; --text-subtle: #94a3b8; --accent-primary: #6366f1; --accent-primary-hover: #818cf8; --accent-amber: #fbbf24; --badge-bg: rgba(99, 102, 241, 0.15); --badge-border: rgba(99, 102, 241, 0.3); --badge-text: #a5b4fc; --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.3); --shadow-md: 0 10px 25px -5px rgba(0, 0, 0, 0.4); --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.6); }

        html, body { margin: 0; padding: 0; width: 100%; height: auto; overflow-x: hidden; overflow-y: auto; }
        body { background-color: var(--page-bg); color: var(--text-main); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; min-height: 100vh; display: flex; flex-direction: column; transition: background-color 0.3s ease, color 0.3s ease; }

        /* Hero / Header Banner */
        .about-hero { position: relative; z-index: 1; width: 100%; padding: 4rem 1.5rem 3rem; background: linear-gradient(180deg, var(--card-bg) 0%, var(--page-bg) 100%); border-bottom: 1px solid var(--card-border); text-align: center; box-sizing: border-box; display: block; }
        .about-hero-content { max-width: 950px; margin: 0 auto; }
        .about-hero span.section-tag { color: var(--accent-amber); font-size: 0.85rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; display: block; margin-bottom: 0.5rem; }
        .about-hero h1 { font-size: clamp(2rem, 4.5vw, 3.25rem); font-weight: 800; letter-spacing: -0.03em; color: var(--text-main); margin: 0 0 1.5rem 0; line-height: 1.2; }
        .about-hero-desc { display: flex; flex-direction: column; gap: 1.25rem; }
        .about-hero-desc p { font-size: 1.05rem; line-height: 1.7; color: var(--text-subtle); margin: 0; text-align: justify; }

        /* Mission & Vision Section */
        .mission-vision-wrapper { position: relative; z-index: 2; width: 100%; padding: 4rem 1.5rem; box-sizing: border-box; }
        .mission-vision-grid { max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 3.5rem; }
        .story-section { display: grid; grid-template-columns: 1fr 1fr; gap: 3.5rem; align-items: center; background-color: var(--card-bg); border: 1px solid var(--card-border); border-radius: 20px; padding: 2.5rem; box-shadow: var(--shadow-sm); transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease; }
        .story-section:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); border-color: rgba(99, 102, 241, 0.3); }
        .story-content { display: flex; flex-direction: column; }
        .story-badge { display: inline-flex; align-items: center; gap: 0.4rem; color: var(--badge-text); background-color: var(--badge-bg); border: 1px solid var(--badge-border); padding: 0.35rem 0.85rem; border-radius: 9999px; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; width: fit-content; margin-bottom: 1rem; }
        .story-content h2 { font-size: clamp(1.6rem, 3vw, 2.25rem); font-weight: 800; color: var(--text-main); margin: 0 0 1rem 0; line-height: 1.25; letter-spacing: -0.02em; }
        .story-content p { font-size: 1rem; line-height: 1.75; color: var(--text-subtle); margin: 0; }
        .story-image-placeholder { background: linear-gradient(135deg, var(--page-bg) 0%, var(--card-bg) 100%); border: 1px solid var(--card-border); border-radius: 16px; height: 340px; display: flex; align-items: center; justify-content: center; color: var(--text-subtle); font-weight: 600; overflow: hidden; position: relative; }
        .story-image-placeholder img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .story-section:hover .story-image-placeholder img { transform: scale(1.04); }

        /* Institutional Goals Section */
        .goals-wrapper { position: relative; z-index: 2; width: 100%; padding: 1rem 1.5rem 4rem; box-sizing: border-box; }
        .goals-card { max-width: 1200px; margin: 0 auto; background-color: var(--card-bg); border: 1px solid var(--card-border); border-radius: 20px; padding: 3rem; box-shadow: var(--shadow-sm); position: relative; overflow: hidden; transition: border-color 0.3s ease, box-shadow 0.3s ease; }
        .goals-card:hover { box-shadow: var(--shadow-md); }
        .goals-card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: linear-gradient(90deg, var(--accent-primary) 0%, var(--accent-amber) 100%); }
        .goals-header { text-align: center; margin-bottom: 2rem; }
        .goals-header h2 { font-size: clamp(1.75rem, 3.5vw, 2.5rem); font-weight: 800; color: var(--text-main); margin: 0.5rem 0 0 0; letter-spacing: -0.02em; }
        .goals-body { display: flex; flex-direction: column; gap: 1.25rem; }
        .goals-body p { font-size: 1.025rem; line-height: 1.7; color: var(--text-subtle); margin: 0; text-align: justify; }

        /* Tagline Banner */
        .tagline-banner { position: relative; z-index: 2; width: 100%; background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #311b92 100%); border-top: 1px solid rgba(255, 255, 255, 0.1); color: #ffffff; padding: 5rem 1.5rem; box-sizing: border-box; text-align: center; }
        .tagline-content { max-width: 950px; margin: 0 auto; }
        .tagline-content h2 { font-size: clamp(1.85rem, 4vw, 2.75rem); font-weight: 800; color: #ffffff; margin: 0 0 1.5rem 0; letter-spacing: -0.02em; line-height: 1.25; }
        .tagline-body { display: flex; flex-direction: column; gap: 1rem; }
        .tagline-body p { font-size: 1.1rem; line-height: 1.7; color: rgba(248, 250, 252, 0.9); margin: 0; }

        /* Keyframe Animation */
        @keyframes containerFadeIn { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: containerFadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        /* Responsive Breakpoints */
        @media screen and (max-width: 992px) {
            .story-section { grid-template-columns: 1fr; gap: 2rem; padding: 2rem; }
            .story-section:nth-child(even) .story-image-placeholder { order: 2; }
            .story-section:nth-child(even) .story-content { order: 1; }
            .story-image-placeholder { height: 260px; }
        }

        @media screen and (max-width: 768px) {
            .about-hero { padding: 3rem 1rem 2rem; }
            .mission-vision-wrapper, .goals-wrapper { padding: 2.5rem 1rem; }
            .goals-card { padding: 1.75rem; }
            .tagline-banner { padding: 3.5rem 1rem; }
            .about-hero-desc p, .goals-body p { text-align: left; font-size: 0.95rem; }
        }
    </style>
</head>
<body>

    <?php include("header.php"); ?>

    <!-- Hero Section -->
    <header id="about" class="about-hero animate-fade-in">
        <div class="about-hero-content">
            <span class="section-tag">// WHO WE ARE</span>
            <h1><?= htmlspecialchars($aboutData['hero_title'] ?? 'About EDTEC Academy', ENT_QUOTES, 'UTF-8') ?></h1>
            <div class="about-hero-desc">
                <?php foreach ($heroParagraphs as $paragraph): ?>
                    <p><?= htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </header>

    <!-- Mission & Vision Container -->
    <main id="mission-vision" class="mission-vision-wrapper">
        <div class="mission-vision-grid">

            <!-- Mission Section -->
            <section class="story-section animate-fade-in">
                <div class="story-content">
                    <div class="story-badge">
                        <span class="material-symbols-outlined" style="font-size: 16px;">rocket_launch</span>
                        Our Mission
                    </div>
                    <h2><?= htmlspecialchars($aboutData['mission_title'] ?? 'Our Mission', ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= htmlspecialchars($aboutData['mission_p'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="story-image-placeholder">
                    <?php if (!empty($aboutData['mission_img']) && file_exists($aboutData['mission_img'])): ?>
                        <img src="<?= htmlspecialchars($aboutData['mission_img'], ENT_QUOTES, 'UTF-8') ?>" alt="Our Mission">
                    <?php else: ?>
                        <span>No Mission Image Assigned</span>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Vision Section -->
            <section class="story-section animate-fade-in">
                <div class="story-image-placeholder">
                    <?php if (!empty($aboutData['vision_img']) && file_exists($aboutData['vision_img'])): ?>
                        <img src="<?= htmlspecialchars($aboutData['vision_img'], ENT_QUOTES, 'UTF-8') ?>" alt="Our Vision">
                    <?php else: ?>
                        <span>No Vision Image Assigned</span>
                    <?php endif; ?>
                </div>
                <div class="story-content">
                    <div class="story-badge">
                        <span class="material-symbols-outlined" style="font-size: 16px;">visibility</span>
                        Our Vision
                    </div>
                    <h2><?= htmlspecialchars($aboutData['vision_title'] ?? 'Our Vision', ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= htmlspecialchars($aboutData['vision_p'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </section>

        </div>
    </main>

    <!-- Institutional Goals Section -->
    <section id="goals" class="goals-wrapper">
        <article class="goals-card animate-fade-in">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">flag</span>
            <div class="goals-header">
                <span class="section-tag" style="color: var(--accent-amber); font-size: 0.8rem; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase;">// STRATEGIC OBJECTIVES</span>
                <h2><?= htmlspecialchars($aboutData['goals_title'] ?? 'Institutional Goals', ENT_QUOTES, 'UTF-8') ?></h2>
            </div>
            <div class="goals-body">
                <?php foreach ($goalsList as $goal): ?>
                    <p><?= htmlspecialchars($goal, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        </article>
    </section>

    <!-- Tagline Section -->
    <section id="tagline" class="tagline-banner">
        <div class="tagline-content animate-fade-in">
            <h2><?= htmlspecialchars($aboutData['tagline_title'] ?? 'Our Commitment to Excellence', ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="tagline-body">
                <?php foreach ($taglinesList as $tagline): ?>
                    <p><?= htmlspecialchars($tagline, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include("footer.php"); ?>

</body>
</html>