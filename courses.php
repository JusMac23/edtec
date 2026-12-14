<?php

// Authenticate and initialize safe database configurations
require_once __DIR__ . '/auth/auth.php';

// Safe programmatic fallback values (used if the database is empty)
$course2yrbundledData = [
    'course_title' => 'Course Title',
    'course_desc1' => 'Course Description 1',
    'course_desc2' => 'Course Description 2',
    'course_desc3' => 'Course Description 3',
    'course_desc4' => 'Course Description 4', 
    'course_desc5' => 'Course Description 5', 
];

$coursenominaldurationData = [
    'course_title' => 'Course Title',
    'course_desc1' => 'Course Description 1',
    'course_desc2' => 'Course Description 2',
    'course_desc3' => 'Course Description 3',
    'course_desc4' => 'Course Description 4', 
    'course_desc5' => 'Course Description 5', 
    'course_desc6' => 'Course Description 6', 
    'course_desc7' => 'Course Description 7', 
];

$coursespecialtrainingData = [
    'course_title' => 'Course Title',
    'course_desc1' => 'Course Description 1',
    'course_desc2' => 'Course Description 2',
    'course_desc3' => 'Course Description 3',
    'course_desc4' => 'Course Description 4', 
    'course_desc5' => 'Course Description 5', 
    'course_desc6' => 'Course Description 6', 
    'course_desc7' => 'Course Description 7', 
    'course_desc8' => 'Course Description 8', 
];

// Smart PDO Connection Detector (Handles common variable names: $db, $conn, $pdo)
$pdo_conn = null;
if (isset($db) && $db instanceof PDO) {
    $pdo_conn = $db;
} elseif (isset($conn) && $conn instanceof PDO) {
    $pdo_conn = $conn;
} elseif (isset($pdo) && $pdo instanceof PDO) {
    $pdo_conn = $pdo;
}

// Fetch data for all categories if the database connection is available
$extraCourseFields = ['bundled' => [], 'nominal' => [], 'special' => []];

if ($pdo_conn) {
    try {
        // 1. Fetch 2-Year Bundled (Get the first record and overwrite fallback data)
        $stmt = $pdo_conn->prepare("SELECT * FROM cms_course_2yr_bundled ORDER BY course_id ASC LIMIT 1");
        $stmt->execute();
        $fetchedBundled = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($fetchedBundled) {
            $course2yrbundledData = $fetchedBundled;
        }

        // 2. Fetch Nominal Duration (Get the first record and overwrite fallback data)
        $stmt = $pdo_conn->prepare("SELECT * FROM cms_course_nominal_duration ORDER BY course_id ASC LIMIT 1");
        $stmt->execute();
        $fetchedNominal = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($fetchedNominal) {
            $coursenominaldurationData = $fetchedNominal;
        }

        // 3. Fetch Special Training (Get the first record and overwrite fallback data)
        $stmt = $pdo_conn->prepare("SELECT * FROM cms_course_special_training ORDER BY course_id ASC LIMIT 1");
        $stmt->execute();
        $fetchedSpecial = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($fetchedSpecial) {
            $coursespecialtrainingData = $fetchedSpecial;
        }

        try {
            $extraStmt = $pdo_conn->query("SELECT section_key, content FROM cms_course_extra_fields ORDER BY sort_order ASC, id ASC");
            while ($extraRow = $extraStmt->fetch(PDO::FETCH_ASSOC)) {
                $secKey = $extraRow['section_key'] ?? '';
                if (isset($extraCourseFields[$secKey]) && trim((string)($extraRow['content'] ?? '')) !== '') {
                    $extraCourseFields[$secKey][] = (string)$extraRow['content'];
                }
            }
        } catch (PDOException $extraEx) {
            // Companion table may not exist yet before first save with extra fields
        }
    } catch (PDOException $e) {
        // Log the error silently if queries fail
        error_log("Database Fetch Error: " . $e->getMessage());
    }
}

$collectCourseDescriptions = function(array $data, array $extraList, int $baseCount): array {
    $items = [];
    for ($i = 1; $i <= $baseCount; $i++) {
        $val = (string)($data['course_desc' . $i] ?? '');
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

$bundledDescriptions = $collectCourseDescriptions($course2yrbundledData, $extraCourseFields['bundled'], 5);
$nominalDescriptions = $collectCourseDescriptions($coursenominaldurationData, $extraCourseFields['nominal'], 7);
$specialDescriptions = $collectCourseDescriptions($coursespecialtrainingData, $extraCourseFields['special'], 8);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - EDTEC Academy</title>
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
    <link rel="stylesheet" href="./public/assets/css/tailwind-site.css">
    <script src="./js/effects.js" defer></script>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 font-sans m-0 min-h-screen flex flex-col transition-colors duration-300 ease-in-out">

    <?php include("header.php"); ?>

    <!-- Hero Header Banner -->
    <section class="hero-banner w-full pt-14 px-6 pb-10 bg-linear-to-b from-white to-slate-50 dark:from-slate-900 dark:to-slate-950 border-b border-slate-200/80 dark:border-white/8 text-center box-border max-[768px]:pt-10 max-[768px]:px-4 max-[768px]:pb-6">
        <div class="hero-banner-content max-w-[900px] mx-auto">
            <span class="text-amber-500 dark:text-amber-400 text-[0.85rem] font-extrabold tracking-[0.12em] uppercase block mb-2">// ACADEMIC OFFERINGS</span>
            <h1 class="text-[clamp(2rem,4vw,3rem)] font-extrabold tracking-[-0.025em] text-slate-900 dark:text-slate-50 mt-0 mb-4 leading-[1.2]">Explore Our Programs</h1>
            <p class="text-[1.1rem] text-slate-500 dark:text-slate-400 m-0 leading-[1.6]">Empowering future tech leaders with comprehensive, industry-aligned training programs built for real-world excellence.</p>
            <nav class="edtec-quick-pills" aria-label="Course Tracks">
                <a href="#2-year-bundled" class="edtec-quick-pill">
                    <span class="material-symbols-outlined">auto_awesome</span>
                    2-Year Bundled
                </a>
                <a href="#nominal-duration" class="edtec-quick-pill">
                    <span class="material-symbols-outlined">schedule</span>
                    Nominal Duration
                </a>
                <a href="#special-training" class="edtec-quick-pill">
                    <span class="material-symbols-outlined">workspace_premium</span>
                    Special Training
                </a>
            </nav>
        </div>
    </section>

    <?php
        $courseCardClasses = "course-card animate-fade-in bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-white/8 rounded-2xl p-10 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.05),0_2px_4px_-2px_rgba(0,0,0,0.05)] dark:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.3)] transition-[transform,box-shadow,border-color] duration-300 ease-in-out relative overflow-hidden before:content-[''] before:absolute before:top-0 before:left-0 before:w-1 before:h-full before:bg-linear-to-b before:from-indigo-600 before:to-amber-500 dark:before:from-indigo-500 dark:before:to-amber-400 hover:shadow-[0_10px_25px_-5px_rgba(15,23,42,0.08)] dark:hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.4)] hover:border-indigo-500/30 max-[768px]:p-6";
        $courseLabelClasses = "inline-flex items-center gap-[0.4rem] text-amber-500 dark:text-amber-400 text-[0.8rem] font-extrabold tracking-[0.1em] uppercase mb-2";
        $courseTitleClasses = "text-[clamp(1.5rem,3vw,2.25rem)] font-extrabold text-slate-900 dark:text-slate-50 tracking-[-0.02em] mt-0 mb-5 leading-[1.25]";
        $courseBadgeClasses = "inline-flex items-center gap-2 bg-indigo-600/8 dark:bg-indigo-500/15 text-indigo-600 dark:text-indigo-300 border border-indigo-600/20 dark:border-indigo-500/30 py-[0.35rem] px-4 rounded-full text-[0.825rem] font-bold tracking-[0.03em] uppercase mb-6";
        $courseParagraphsClasses = "course-paragraphs flex flex-col gap-5 [&>p]:text-[1.025rem] [&>p]:leading-[1.7] [&>p]:text-slate-500 dark:[&>p]:text-slate-400 [&>p]:m-0 [&>p]:text-justify [&>p]:first-line:text-slate-900 dark:[&>p]:first-line:text-slate-50 max-[768px]:[&>p]:text-left max-[768px]:[&>p]:text-[0.95rem]";
        $courseFooterClasses = "mt-7 pt-5 border-t border-slate-200/80 dark:border-white/8 flex items-center justify-between flex-wrap gap-[0.85rem]";
        $courseEnrollBtnClasses = "inline-flex items-center gap-[0.45rem] py-[0.65rem] px-[1.35rem] rounded-full bg-linear-135 from-orange-600 to-amber-500 text-white no-underline text-[0.9rem] font-bold shadow-[0_6px_16px_-4px_rgba(234,88,12,0.4)] transition-[transform,box-shadow] duration-250 ease-in-out hover:-translate-y-0.5 hover:shadow-[0_10px_22px_-4px_rgba(234,88,12,0.55)]";
    ?>

    <!-- Main Course Content -->
    <main class="flex-1 max-w-[1200px] w-full mx-auto pt-12 px-6 pb-20 box-border flex flex-col gap-10 max-[768px]:pt-8 max-[768px]:px-4 max-[768px]:pb-12 max-[768px]:gap-7">

        <!-- 2-Year Bundled Course Section -->
        <article id="2-year-bundled" class="<?= $courseCardClasses ?>">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">auto_awesome</span>
            <div class="<?= $courseLabelClasses ?>">
                <span class="material-symbols-outlined text-[18px]">auto_awesome</span>
                Bundled Academic Program
            </div>
            <h1 class="<?= $courseTitleClasses ?>"><?= htmlspecialchars($course2yrbundledData['course_title'] ?? '2-Year Bundled Course', ENT_QUOTES, 'UTF-8') ?></h1>
            
            <div class="<?= $courseBadgeClasses ?>">
                <span class="material-symbols-outlined text-[16px]">description</span>
                Course Overview
            </div>

            <div class="<?= $courseParagraphsClasses ?>">
                <?php foreach ($bundledDescriptions as $desc): ?>
                    <p><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
            <div class="<?= $courseFooterClasses ?>">
                <span class="text-[0.86rem] text-slate-500 dark:text-slate-400">Interested in a 2-year bundled program?</span>
                <a href="enroll.php?program=bundled" class="<?= $courseEnrollBtnClasses ?>">
                    <span class="material-symbols-outlined text-[18px]">how_to_reg</span>
                    Enroll Now
                </a>
            </div>
        </article>

        <!-- Nominal Duration Course Section -->
        <article id="nominal-duration" class="<?= $courseCardClasses ?>">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">schedule</span>
            <div class="<?= $courseLabelClasses ?>">
                <span class="material-symbols-outlined text-[18px]">schedule</span>
                Duration Certification
            </div>
            <h1 class="<?= $courseTitleClasses ?>"><?= htmlspecialchars($coursenominaldurationData['course_title'] ?? 'Nominal Duration Courses', ENT_QUOTES, 'UTF-8') ?></h1>
            
            <div class="<?= $courseBadgeClasses ?>">
                <span class="material-symbols-outlined text-[16px]">description</span>
                Course Overview
            </div>

            <div class="<?= $courseParagraphsClasses ?>">
                <?php foreach ($nominalDescriptions as $desc): ?>
                    <p><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
            <div class="<?= $courseFooterClasses ?>">
                <span class="text-[0.86rem] text-slate-500 dark:text-slate-400">Apply for National Certification / Nominal Duration courses</span>
                <a href="enroll.php?program=nominal" class="<?= $courseEnrollBtnClasses ?>">
                    <span class="material-symbols-outlined text-[18px]">how_to_reg</span>
                    Enroll Now
                </a>
            </div>
        </article>

        <!-- Special Training Section -->
        <article id="special-training" class="<?= $courseCardClasses ?>">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">workspace_premium</span>
            <div class="<?= $courseLabelClasses ?>">
                <span class="material-symbols-outlined text-[18px]">workspace_premium</span>
                Specialized Track
            </div>
            <h1 class="<?= $courseTitleClasses ?>"><?= htmlspecialchars($coursespecialtrainingData['course_title'] ?? 'Special Training Programs', ENT_QUOTES, 'UTF-8') ?></h1>
            
            <div class="<?= $courseBadgeClasses ?>">
                <span class="material-symbols-outlined text-[16px]">description</span>
                Course Overview
            </div>

            <div class="<?= $courseParagraphsClasses ?>">
                <?php foreach ($specialDescriptions as $desc): ?>
                    <p><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
            <div class="<?= $courseFooterClasses ?>">
                <span class="text-[0.86rem] text-slate-500 dark:text-slate-400">Enroll in our specialized &amp; cooperative training tracks</span>
                <a href="enroll.php?program=special" class="<?= $courseEnrollBtnClasses ?>">
                    <span class="material-symbols-outlined text-[18px]">how_to_reg</span>
                    Enroll Now
                </a>
            </div>
        </article>

    </main>

    <?php include("footer.php"); ?>

</body>
</html>
