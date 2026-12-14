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
    <link rel="stylesheet" href="./public/assets/css/tailwind-site.css">
    <script src="./js/effects.js" defer></script>
</head>
<body class="m-0 p-0 w-full h-auto overflow-x-hidden overflow-y-auto bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 font-sans min-h-screen flex flex-col transition-colors duration-300 ease-in-out">

    <?php include("header.php"); ?>

    <!-- Hero Section -->
    <header id="about" class="about-hero animate-fade-in relative z-[1] w-full pt-16 px-6 pb-12 bg-linear-to-b from-white to-slate-50 dark:from-slate-900 dark:to-slate-950 border-b border-slate-200/80 dark:border-white/8 text-center box-border block max-[768px]:pt-12 max-[768px]:px-4 max-[768px]:pb-8">
        <div class="about-hero-content max-w-[950px] mx-auto">
            <span class="section-tag text-amber-500 dark:text-amber-400 text-[0.85rem] font-extrabold tracking-[0.12em] uppercase block mb-2">// WHO WE ARE</span>
            <h1 class="text-[clamp(2rem,4.5vw,3.25rem)] font-extrabold tracking-[-0.03em] text-slate-900 dark:text-slate-50 mt-0 mb-6 leading-[1.2]"><?= htmlspecialchars($aboutData['hero_title'] ?? 'About EDTEC Academy', ENT_QUOTES, 'UTF-8') ?></h1>
            <div class="about-hero-desc flex flex-col gap-5 [&>p]:text-[1.05rem] [&>p]:leading-[1.7] [&>p]:text-slate-500 dark:[&>p]:text-slate-400 [&>p]:m-0 [&>p]:text-justify max-[768px]:[&>p]:text-left max-[768px]:[&>p]:text-[0.95rem]">
                <?php foreach ($heroParagraphs as $paragraph): ?>
                    <p><?= htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </header>

    <!-- Mission & Vision Container -->
    <main id="mission-vision" class="relative z-[2] w-full py-16 px-6 box-border max-[768px]:py-10 max-[768px]:px-4">
        <div class="max-w-[1200px] mx-auto flex flex-col gap-14">

            <?php
                $storySectionClasses = "story-section group/story animate-fade-in grid grid-cols-2 gap-14 items-center bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-white/8 rounded-[20px] p-10 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.05),0_2px_4px_-2px_rgba(0,0,0,0.05)] dark:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.3)] transition-[transform,box-shadow,border-color] duration-300 ease-in-out hover:-translate-y-1 hover:shadow-[0_10px_25px_-5px_rgba(15,23,42,0.08)] dark:hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.4)] hover:border-indigo-500/30 max-[992px]:grid-cols-1 max-[992px]:gap-8 max-[992px]:p-8";
                $storyBadgeClasses = "story-badge inline-flex items-center gap-[0.4rem] text-indigo-600 dark:text-indigo-300 bg-indigo-600/8 dark:bg-indigo-500/15 border border-indigo-600/20 dark:border-indigo-500/30 py-[0.35rem] px-[0.85rem] rounded-full text-[0.8rem] font-bold tracking-[0.05em] uppercase w-fit mb-4";
                $storyImgClasses = "story-image-placeholder bg-linear-to-br from-slate-50 to-white dark:from-slate-950 dark:to-slate-900 border border-slate-200/80 dark:border-white/8 rounded-2xl h-[340px] flex items-center justify-center text-slate-500 dark:text-slate-400 font-semibold overflow-hidden relative max-[992px]:h-[260px] [&>img]:w-full [&>img]:h-full [&>img]:object-cover [&>img]:transition-transform [&>img]:duration-500 [&>img]:ease-in-out group-hover/story:[&>img]:scale-[1.04]";
            ?>

            <!-- Mission Section -->
            <section class="<?= $storySectionClasses ?>">
                <div class="flex flex-col max-[992px]:order-1">
                    <div class="<?= $storyBadgeClasses ?>">
                        <span class="material-symbols-outlined text-[16px]">rocket_launch</span>
                        Our Mission
                    </div>
                    <h2 class="text-[clamp(1.6rem,3vw,2.25rem)] font-extrabold text-slate-900 dark:text-slate-50 mt-0 mb-4 leading-[1.25] tracking-[-0.02em]"><?= htmlspecialchars($aboutData['mission_title'] ?? 'Our Mission', ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="text-base leading-[1.75] text-slate-500 dark:text-slate-400 m-0"><?= htmlspecialchars($aboutData['mission_p'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="<?= $storyImgClasses ?> max-[992px]:order-2">
                    <?php if (!empty($aboutData['mission_img']) && file_exists($aboutData['mission_img'])): ?>
                        <img src="<?= htmlspecialchars($aboutData['mission_img'], ENT_QUOTES, 'UTF-8') ?>" alt="Our Mission">
                    <?php else: ?>
                        <span>No Mission Image Assigned</span>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Vision Section -->
            <section class="<?= $storySectionClasses ?>">
                <div class="<?= $storyImgClasses ?> max-[992px]:order-2">
                    <?php if (!empty($aboutData['vision_img']) && file_exists($aboutData['vision_img'])): ?>
                        <img src="<?= htmlspecialchars($aboutData['vision_img'], ENT_QUOTES, 'UTF-8') ?>" alt="Our Vision">
                    <?php else: ?>
                        <span>No Vision Image Assigned</span>
                    <?php endif; ?>
                </div>
                <div class="flex flex-col max-[992px]:order-1">
                    <div class="<?= $storyBadgeClasses ?>">
                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                        Our Vision
                    </div>
                    <h2 class="text-[clamp(1.6rem,3vw,2.25rem)] font-extrabold text-slate-900 dark:text-slate-50 mt-0 mb-4 leading-[1.25] tracking-[-0.02em]"><?= htmlspecialchars($aboutData['vision_title'] ?? 'Our Vision', ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="text-base leading-[1.75] text-slate-500 dark:text-slate-400 m-0"><?= htmlspecialchars($aboutData['vision_p'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </section>

        </div>
    </main>

    <!-- Institutional Goals Section -->
    <section id="goals" class="relative z-[2] w-full pt-4 px-6 pb-16 box-border max-[768px]:py-10 max-[768px]:px-4">
        <article class="goals-card animate-fade-in max-w-[1200px] mx-auto bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-white/8 rounded-[20px] p-12 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.05),0_2px_4px_-2px_rgba(0,0,0,0.05)] dark:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.3)] relative overflow-hidden transition-[border-color,box-shadow] duration-300 ease-in-out hover:shadow-[0_10px_25px_-5px_rgba(15,23,42,0.08)] dark:hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.4)] before:content-[''] before:absolute before:top-0 before:left-0 before:w-full before:h-1 before:bg-linear-to-r before:from-indigo-600 before:to-amber-500 dark:before:from-indigo-500 dark:before:to-amber-400 max-[768px]:p-7">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">flag</span>
            <div class="text-center mb-8">
                <span class="section-tag text-amber-500 dark:text-amber-400 text-[0.8rem] font-extrabold tracking-[0.1em] uppercase">// STRATEGIC OBJECTIVES</span>
                <h2 class="text-[clamp(1.75rem,3.5vw,2.5rem)] font-extrabold text-slate-900 dark:text-slate-50 mt-2 mb-0 tracking-[-0.02em]"><?= htmlspecialchars($aboutData['goals_title'] ?? 'Institutional Goals', ENT_QUOTES, 'UTF-8') ?></h2>
            </div>
            <div class="goals-body flex flex-col gap-5 [&>p]:text-[1.025rem] [&>p]:leading-[1.7] [&>p]:text-slate-500 dark:[&>p]:text-slate-400 [&>p]:m-0 [&>p]:text-justify max-[768px]:[&>p]:text-left max-[768px]:[&>p]:text-[0.95rem]">
                <?php foreach ($goalsList as $goal): ?>
                    <p><?= htmlspecialchars($goal, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        </article>
    </section>

    <!-- Tagline Section -->
    <section id="tagline" class="tagline-banner relative z-[2] w-full bg-linear-135 from-slate-900 via-indigo-950 to-[#311b92] border-t border-white/10 text-white py-20 px-6 box-border text-center max-[768px]:py-14 max-[768px]:px-4">
        <div class="animate-fade-in max-w-[950px] mx-auto">
            <h2 class="text-[clamp(1.85rem,4vw,2.75rem)] font-extrabold text-white mt-0 mb-6 tracking-[-0.02em] leading-[1.25]"><?= htmlspecialchars($aboutData['tagline_title'] ?? 'Our Commitment to Excellence', ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="flex flex-col gap-4 [&>p]:text-[1.1rem] [&>p]:leading-[1.7] [&>p]:text-slate-50/90 [&>p]:m-0">
                <?php foreach ($taglinesList as $tagline): ?>
                    <p><?= htmlspecialchars($tagline, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include("footer.php"); ?>

</body>
</html>
