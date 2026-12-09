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
    <link rel="stylesheet" href="./css/effects.css">
    <script src="./js/effects.js" defer></script>

    <style>
        /* Theme System Aligned with Index */
        :root { --page-bg: #f8fafc; --card-bg: #ffffff; --card-border: rgba(226, 232, 240, 0.8); --text-main: #0f172a; --text-subtle: #64748b; --accent-primary: #4f46e5; --accent-primary-hover: #4338ca; --accent-amber: #f59e0b; --badge-bg: rgba(79, 70, 229, 0.08); --badge-border: rgba(79, 70, 229, 0.2); --badge-text: #4f46e5; --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.08); --shadow-lg: 0 20px 25px -5px rgba(15, 23, 42, 0.12); }
        [data-theme="dark"], body.dark { --page-bg: #020617; --card-bg: #0f172a; --card-border: rgba(255, 255, 255, 0.08); --text-main: #f8fafc; --text-subtle: #94a3b8; --accent-primary: #6366f1; --accent-primary-hover: #818cf8; --accent-amber: #fbbf24; --badge-bg: rgba(99, 102, 241, 0.15); --badge-border: rgba(99, 102, 241, 0.3); --badge-text: #a5b4fc; --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.3); --shadow-md: 0 10px 25px -5px rgba(0, 0, 0, 0.4); --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.6); }

        body { background-color: var(--page-bg); color: var(--text-main); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; margin: 0; min-height: 100vh; display: flex; flex-direction: column; transition: background-color 0.3s ease, color 0.3s ease; }

        /* Hero Container */
        .hero-banner { width: 100%; padding: 3.5rem 1.5rem 2.5rem; background: linear-gradient(180deg, var(--card-bg) 0%, var(--page-bg) 100%); border-bottom: 1px solid var(--card-border); text-align: center; box-sizing: border-box; }
        .hero-banner-content { max-width: 900px; margin: 0 auto; }
        .hero-banner span { color: var(--accent-amber); font-size: 0.85rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; display: block; margin-bottom: 0.5rem; }
        .hero-banner h1 { font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; letter-spacing: -0.025em; color: var(--text-main); margin: 0 0 1rem 0; line-height: 1.2; }
        .hero-banner p { font-size: 1.1rem; color: var(--text-subtle); margin: 0; line-height: 1.6; }

        /* Main Content Container */
        main.courses-wrapper { flex: 1; max-width: 1200px; width: 100%; margin: 0 auto; padding: 3rem 1.5rem 5rem; box-sizing: border-box; display: flex; flex-direction: column; gap: 2.5rem; }

        /* Course Card Section Styling */
        .course-card { background-color: var(--card-bg); border: 1px solid var(--card-border); border-radius: 16px; padding: 2.5rem; box-shadow: var(--shadow-sm); transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease; position: relative; overflow: hidden; }
        .course-card::before { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: linear-gradient(180deg, var(--accent-primary) 0%, var(--accent-amber) 100%); }
        .course-card:hover { box-shadow: var(--shadow-md); border-color: rgba(99, 102, 241, 0.3); }
        .course-header-label { display: inline-flex; align-items: center; gap: 0.4rem; color: var(--accent-amber); font-size: 0.8rem; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 0.5rem; }
        .course-card h1 { font-size: clamp(1.5rem, 3vw, 2.25rem); font-weight: 800; color: var(--text-main); letter-spacing: -0.02em; margin: 0 0 1.25rem 0; line-height: 1.25; }
        .course-desc-badge { display: inline-flex; align-items: center; gap: 0.5rem; background-color: var(--badge-bg); color: var(--badge-text); border: 1px solid var(--badge-border); padding: 0.35rem 1rem; border-radius: 9999px; font-size: 0.825rem; font-weight: 700; letter-spacing: 0.03em; text-transform: uppercase; margin-bottom: 1.5rem; }
        .course-paragraphs { display: flex; flex-direction: column; gap: 1.25rem; }
        .course-paragraphs p { font-size: 1.025rem; line-height: 1.7; color: var(--text-subtle); margin: 0; text-align: justify; }
        .course-paragraphs p::first-line { color: var(--text-main); }
        .course-card-footer { margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid var(--card-border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.85rem; }
        .course-enroll-btn { display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.65rem 1.35rem; border-radius: 9999px; background: linear-gradient(135deg, #ea580c, #f59e0b); color: #ffffff; text-decoration: none; font-size: 0.9rem; font-weight: 700; box-shadow: 0 6px 16px -4px rgba(234, 88, 12, 0.4); transition: transform 0.25s ease, box-shadow 0.25s ease; }
        .course-enroll-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 22px -4px rgba(234, 88, 12, 0.55); }

        /* Animations */
        @keyframes containerFadeIn { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: containerFadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        /* Responsive Queries */
        @media screen and (max-width: 768px) {
            .hero-banner { padding: 2.5rem 1rem 1.5rem; }
            main.courses-wrapper { padding: 2rem 1rem 3rem; gap: 1.75rem; }
            .course-card { padding: 1.5rem; }
            .course-paragraphs p { text-align: left; font-size: 0.95rem; }
        }
    </style>
</head>
<body>

    <?php include("header.php"); ?>

    <!-- Hero Header Banner -->
    <section class="hero-banner">
        <div class="hero-banner-content">
            <span>// ACADEMIC OFFERINGS</span>
            <h1>Explore Our Programs</h1>
            <p>Empowering future tech leaders with comprehensive, industry-aligned training programs built for real-world excellence.</p>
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

    <!-- Main Course Content -->
    <main class="courses-wrapper">

        <!-- 2-Year Bundled Course Section -->
        <article id="2-year-bundled" class="course-card animate-fade-in">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">auto_awesome</span>
            <div class="course-header-label">
                <span class="material-symbols-outlined" style="font-size: 18px;">auto_awesome</span>
                Bundled Academic Program
            </div>
            <h1><?= htmlspecialchars($course2yrbundledData['course_title'] ?? '2-Year Bundled Course', ENT_QUOTES, 'UTF-8') ?></h1>
            
            <div class="course-desc-badge">
                <span class="material-symbols-outlined" style="font-size: 16px;">description</span>
                Course Overview
            </div>

            <div class="course-paragraphs">
                <?php foreach ($bundledDescriptions as $desc): ?>
                    <p><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
            <div class="course-card-footer">
                <span style="font-size:0.86rem;color:var(--text-subtle);">Interested in a 2-year bundled program?</span>
                <a href="enroll.php?program=bundled" class="course-enroll-btn">
                    <span class="material-symbols-outlined" style="font-size:18px;">how_to_reg</span>
                    Enroll Now
                </a>
            </div>
        </article>

        <!-- Nominal Duration Course Section -->
        <article id="nominal-duration" class="course-card animate-fade-in">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">schedule</span>
            <div class="course-header-label">
                <span class="material-symbols-outlined" style="font-size: 18px;">schedule</span>
                Duration Certification
            </div>
            <h1><?= htmlspecialchars($coursenominaldurationData['course_title'] ?? 'Nominal Duration Courses', ENT_QUOTES, 'UTF-8') ?></h1>
            
            <div class="course-desc-badge">
                <span class="material-symbols-outlined" style="font-size: 16px;">description</span>
                Course Overview
            </div>

            <div class="course-paragraphs">
                <?php foreach ($nominalDescriptions as $desc): ?>
                    <p><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
            <div class="course-card-footer">
                <span style="font-size:0.86rem;color:var(--text-subtle);">Apply for National Certification / Nominal Duration courses</span>
                <a href="enroll.php?program=nominal" class="course-enroll-btn">
                    <span class="material-symbols-outlined" style="font-size:18px;">how_to_reg</span>
                    Enroll Now
                </a>
            </div>
        </article>

        <!-- Special Training Section -->
        <article id="special-training" class="course-card animate-fade-in">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">workspace_premium</span>
            <div class="course-header-label">
                <span class="material-symbols-outlined" style="font-size: 18px;">workspace_premium</span>
                Specialized Track
            </div>
            <h1><?= htmlspecialchars($coursespecialtrainingData['course_title'] ?? 'Special Training Programs', ENT_QUOTES, 'UTF-8') ?></h1>
            
            <div class="course-desc-badge">
                <span class="material-symbols-outlined" style="font-size: 16px;">description</span>
                Course Overview
            </div>

            <div class="course-paragraphs">
                <?php foreach ($specialDescriptions as $desc): ?>
                    <p><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
            <div class="course-card-footer">
                <span style="font-size:0.86rem;color:var(--text-subtle);">Enroll in our specialized &amp; cooperative training tracks</span>
                <a href="enroll.php?program=special" class="course-enroll-btn">
                    <span class="material-symbols-outlined" style="font-size:18px;">how_to_reg</span>
                    Enroll Now
                </a>
            </div>
        </article>

    </main>

    <?php include("footer.php"); ?>

</body>
</html>