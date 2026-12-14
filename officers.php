<?php

// Authenticate and initialize safe database configurations
require_once __DIR__ . '/auth/auth.php';

// Safe programmatic fallback values
$officersData = [
    'officer_firstname' => 'John',
    'officer_middleinitial' => 'D.',
    'officer_lastname' => 'Doe',
    'officer_position' => 'Position Title',
    'officer_photo' => '', // Set to empty to trigger the fallback span instead of a broken image
];

$fallbackData = $officersData ?? [];

// Initialize distinct arrays to hold data for each independent section
$botOfficers  = [];
$ofadOfficers = [];
$titOfficers  = [];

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
if ($pdo_conn) {
    try {
        // 1. Fetch all Board of Trustees
        $stmt = $pdo_conn->prepare("SELECT * FROM cms_officers_bot_page ORDER BY officer_id ASC");
        $stmt->execute();
        $botOfficers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 2. Fetch all Officers for Administration
        $stmt = $pdo_conn->prepare("SELECT * FROM cms_officers_ofad_page ORDER BY officer_id ASC");
        $stmt->execute();
        $ofadOfficers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 3. Fetch all Training and Instructions Team members
        $stmt = $pdo_conn->prepare("SELECT * FROM cms_officers_tit_page ORDER BY officer_id ASC");
        $stmt->execute();
        $titOfficers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Log the error silently if queries fail
        error_log("Database Fetch Error: " . $e->getMessage());
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academy Officers - EDTEC Academy</title>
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

    <style>
        /* Modern Design System Variables */
        :root { --page-bg: #f8fafc; --card-bg: #ffffff; --card-border: rgba(226, 232, 240, 0.8); --text-main: #0f172a; --text-subtle: #64748b; --accent-primary: #4f46e5; --accent-primary-hover: #4338ca; --accent-amber: #f59e0b; --badge-bg: rgba(79, 70, 229, 0.08); --badge-border: rgba(79, 70, 229, 0.2); --badge-text: #4f46e5; --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.08); --shadow-lg: 0 20px 25px -5px rgba(15, 23, 42, 0.12); }
        [data-theme="dark"], body.dark { --page-bg: #020617; --card-bg: #0f172a; --card-border: rgba(255, 255, 255, 0.08); --text-main: #f8fafc; --text-subtle: #94a3b8; --accent-primary: #6366f1; --accent-primary-hover: #818cf8; --accent-amber: #fbbf24; --badge-bg: rgba(99, 102, 241, 0.15); --badge-border: rgba(99, 102, 241, 0.3); --badge-text: #a5b4fc; --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.3); --shadow-md: 0 10px 25px -5px rgba(0, 0, 0, 0.4); --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.6); }

        html, body { margin: 0; padding: 0; width: 100%; height: auto; overflow-x: hidden; overflow-y: auto; }
        body { background-color: var(--page-bg); color: var(--text-main); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; min-height: 100vh; display: flex; flex-direction: column; transition: background-color 0.3s ease, color 0.3s ease; }

        /* Hero Banner */
        .hero-banner { position: relative; z-index: 1; width: 100%; padding: 4.5rem 1.5rem 3rem; background: linear-gradient(180deg, var(--card-bg) 0%, var(--page-bg) 100%); border-bottom: 1px solid var(--card-border); text-align: center; box-sizing: border-box; }
        .hero-banner-content { max-width: 900px; margin: 0 auto; }
        .hero-banner span.section-tag { color: var(--accent-amber); font-size: 0.85rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; display: block; margin-bottom: 0.5rem; }
        .hero-banner h1 { font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; letter-spacing: -0.025em; color: var(--text-main); margin: 0 0 1rem 0; line-height: 1.2; }
        .hero-banner p { font-size: 1.1rem; color: var(--text-subtle); margin: 0; line-height: 1.6; }

        /* Main Container */
        main.officers-wrapper { position: relative; z-index: 2; flex: 1; max-width: 1250px; width: 100%; margin: 0 auto; padding: 3.5rem 1.5rem 5rem; box-sizing: border-box; display: flex; flex-direction: column; gap: 4.5rem; }

        /* Group Sections */
        .officer-group { display: flex; flex-direction: column; align-items: center; gap: 2.5rem; width: 100%; }
        .category-header { text-align: center; position: relative; }
        .category-header h2 { font-size: clamp(1.65rem, 3.5vw, 2.25rem); font-weight: 800; color: var(--text-main); margin: 0; letter-spacing: -0.02em; position: relative; padding-bottom: 0.75rem; }
        .category-header h2::after { content: ''; position: absolute; left: 50%; bottom: 0; transform: translateX(-50%); height: 4px; width: 50px; background: linear-gradient(90deg, var(--accent-primary), var(--accent-amber)); border-radius: 9999px; }

        /* Officers Grid */
        .officers-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 320px)); justify-content: center; gap: 2rem; width: 100%; }

        /* Officer Card */
        .officer-card { background-color: var(--card-bg); border: 1px solid var(--card-border); border-radius: 20px; padding: 2.5rem 1.75rem; box-shadow: var(--shadow-sm); transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease; display: flex; flex-direction: column; align-items: center; text-align: center; box-sizing: border-box; position: relative; overflow: hidden; }
        .officer-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-md); border-color: rgba(99, 102, 241, 0.4); }

        /* Avatar Styling */
        .officer-photo-ring { width: 130px; height: 130px; border-radius: 50%; background: linear-gradient(135deg, var(--accent-primary), var(--accent-amber)); padding: 3.5px; box-shadow: var(--shadow-sm); margin-bottom: 1.5rem; transition: transform 0.3s ease; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .officer-card:hover .officer-photo-ring { transform: scale(1.04); }
        .officer-photo-ring img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; background-color: var(--page-bg); }
        .officer-photo-placeholder-icon { width: 100%; height: 100%; border-radius: 50%; background-color: var(--page-bg); display: flex; align-items: center; justify-content: center; color: var(--text-subtle); }
        .officer-photo-placeholder-icon span { font-size: 3.5rem; }

        /* Card Details */
        .officer-card h3 { font-size: 1.25rem; font-weight: 700; margin: 0 0 0.65rem 0; color: var(--text-main); letter-spacing: -0.01em; line-height: 1.35; }
        .position-badge { font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--badge-text); background-color: var(--badge-bg); border: 1px solid var(--badge-border); padding: 0.4rem 1rem; border-radius: 9999px; display: inline-block; line-height: 1.2; }
        .empty-group-msg { color: var(--text-subtle); font-size: 0.975rem; margin: 1rem 0; }

        /* Non-blocking Keyframe Animation */
        @keyframes containerFadeIn { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: none; } }
        .animate-fade-in { animation: containerFadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        /* Responsive Breakpoints */
        @media screen and (max-width: 768px) {
            .hero-banner { padding: 3.5rem 1rem 2rem; }
            main.officers-wrapper { padding: 2.5rem 1rem 4rem; gap: 3rem; }
            .officers-grid { grid-template-columns: 1fr; gap: 1.5rem; }
            .officer-card { padding: 2rem 1.25rem; }
        }
    </style>
</head>
<body>

    <?php include("header.php"); ?>

    <!-- Hero Header Banner -->
    <section class="hero-banner animate-fade-in">
        <div class="hero-banner-content">
            <span class="section-tag">// LEADERSHIP & FACULTY</span>
            <h1>Academy Officers</h1>
            <p>Meet the visionary leaders, administrative officers, and dedicated instructors guiding EDTEC Academy toward academic and technological excellence.</p>
        </div>
    </section>

    <!-- Main Content Container -->
    <main id="officers" class="officers-wrapper">

        <!-- Board of Trustees Section -->
        <section class="officer-group animate-fade-in">
            <div class="category-header">
                <h2>Board of Trustees</h2>
            </div>
            <div class="officers-grid">
                <?php if (!empty($botOfficers)): ?>
                    <?php foreach ($botOfficers as $dbData): 
                        $filteredDbData = array_filter($dbData, function($value) {
                            return $value !== null && $value !== '';
                        });
                        $currentOfficer = array_merge($fallbackData, $filteredDbData);
                        $photoUrl = $currentOfficer['officer_photo'] ?? $currentOfficer['officers_photo'] ?? '';
                    ?>
                        <article class="officer-card">
                            <div class="officer-photo-ring">
                                <?php if (!empty($photoUrl)): ?>
                                    <img src="<?= htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="Officer Photo">
                                <?php else: ?>
                                    <div class="officer-photo-placeholder-icon">
                                        <span class="material-symbols-outlined">person</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <h3><?= htmlspecialchars(trim(($currentOfficer['officer_firstname'] ?? '') . ' ' . ($currentOfficer['officer_middleinitial'] ?? '') . ' ' . ($currentOfficer['officer_lastname'] ?? '')), ENT_QUOTES, 'UTF-8') ?></h3>
                            <span class="position-badge"><?= htmlspecialchars($currentOfficer['officer_position'] ?? 'Trustee', ENT_QUOTES, 'UTF-8') ?></span>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-group-msg">No Board of Trustees profiles active at this time.</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Officers for Administration Section -->
        <section class="officer-group animate-fade-in">
            <div class="category-header">
                <h2>Officers for Administration</h2>
            </div>
            <div class="officers-grid">
                <?php if (!empty($ofadOfficers)): ?>
                    <?php foreach ($ofadOfficers as $dbData): 
                        $filteredDbData = array_filter($dbData, function($value) {
                            return $value !== null && $value !== '';
                        });
                        $currentOfficer = array_merge($fallbackData, $filteredDbData);
                        $photoUrl = $currentOfficer['officer_photo'] ?? $currentOfficer['officers_photo'] ?? '';
                    ?>
                        <article class="officer-card">
                            <div class="officer-photo-ring">
                                <?php if (!empty($photoUrl)): ?>
                                    <img src="<?= htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="Officer Photo">
                                <?php else: ?>
                                    <div class="officer-photo-placeholder-icon">
                                        <span class="material-symbols-outlined">person</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <h3><?= htmlspecialchars(trim(($currentOfficer['officer_firstname'] ?? '') . ' ' . ($currentOfficer['officer_middleinitial'] ?? '') . ' ' . ($currentOfficer['officer_lastname'] ?? '')), ENT_QUOTES, 'UTF-8') ?></h3>
                            <span class="position-badge"><?= htmlspecialchars($currentOfficer['officer_position'] ?? 'Administrator', ENT_QUOTES, 'UTF-8') ?></span>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-group-msg">No Administration profiles active at this time.</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Training and Instruction Team Section -->
        <section class="officer-group animate-fade-in">
            <div class="category-header">
                <h2>Training and Instruction Team</h2>
            </div>
            <div class="officers-grid">
                <?php if (!empty($titOfficers)): ?>
                    <?php foreach ($titOfficers as $dbData): 
                        $filteredDbData = array_filter($dbData, function($value) {
                            return $value !== null && $value !== '';
                        });
                        $currentOfficer = array_merge($fallbackData, $filteredDbData);
                        $photoUrl = $currentOfficer['officer_photo'] ?? $currentOfficer['officers_photo'] ?? '';
                    ?>
                        <article class="officer-card">
                            <div class="officer-photo-ring">
                                <?php if (!empty($photoUrl)): ?>
                                    <img src="<?= htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="Officer Photo">
                                <?php else: ?>
                                    <div class="officer-photo-placeholder-icon">
                                        <span class="material-symbols-outlined">person</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <h3><?= htmlspecialchars(trim(($currentOfficer['officer_firstname'] ?? '') . ' ' . ($currentOfficer['officer_middleinitial'] ?? '') . ' ' . ($currentOfficer['officer_lastname'] ?? '')), ENT_QUOTES, 'UTF-8') ?></h3>
                            <span class="position-badge"><?= htmlspecialchars($currentOfficer['officer_position'] ?? 'Instructor', ENT_QUOTES, 'UTF-8') ?></span>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-group-msg">No Training Team profiles active at this time.</p>
                <?php endif; ?>
            </div>
        </section>

    </main>

    <?php include("footer.php"); ?>

</body>
</html>
