<?php

// Authenticate and initialize safe database configurations
require_once __DIR__ . '/auth/auth.php';

// Safe programmatic fallback values
$policyData = [
    'policy_title' => 'Administrative Rules',
    'policy_desc1' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
    'policy_desc2' => 'Additional description for the policy section.',
    'policy_desc3' => 'Yet another description for the policy section.',
    'policy_desc4' => 'One more description for the policy section.',
];

// Fetch content from the database table "cms_policy_page" and optional overflow fields
$extraPolicyDescriptions = [];
$policyRepeatingKeys = ['policy_desc1', 'policy_desc2', 'policy_desc3', 'policy_desc4'];

try {
    // Check if a PDO instance is available (fallback to $conn if that's your variable name)
    $db = $pdo ?? $conn ?? null;

    if ($db instanceof PDO) {
        $stmt = $db->prepare("SELECT * FROM cms_policy_page LIMIT 1");
        $stmt->execute();
        $dbData = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dbData) {
            foreach ($dbData as $key => $value) {
                if ($value === null) {
                    continue;
                }
                if (in_array($key, $policyRepeatingKeys, true)) {
                    // Respect intentionally empty optional fields from DB instead of falling back to sample text
                    $policyData[$key] = $value;
                } elseif ($value !== '') {
                    $policyData[$key] = $value;
                }
            }
        }

        try {
            $extraStmt = $db->query("SELECT content FROM cms_policy_extra_fields WHERE section_key = 'policy_desc' ORDER BY sort_order ASC, id ASC");
            while ($extraRow = $extraStmt->fetch(PDO::FETCH_ASSOC)) {
                if (trim((string)($extraRow['content'] ?? '')) !== '') {
                    $extraPolicyDescriptions[] = (string)$extraRow['content'];
                }
            }
        } catch (PDOException $extraEx) {
            // Companion table may not exist yet before first save with extra fields
        }
    }
} catch (PDOException $e) {
    // Fail gracefully: log the error and let fallback text display
    error_log("Database error fetching policy page content: " . $e->getMessage());
}

$policyParagraphs = [];
for ($i = 1; $i <= 4; $i++) {
    $val = (string)($policyData['policy_desc' . $i] ?? '');
    if (trim($val) !== '') {
        $policyParagraphs[] = $val;
    }
}
foreach ($extraPolicyDescriptions as $extraVal) {
    $policyParagraphs[] = $extraVal;
}

?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrative Rules - EDTEC Academy</title>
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
        /* Theme System Aligned with Courses & Academic Rules Design */
        :root { --page-bg: #f8fafc; --card-bg: #ffffff; --card-border: rgba(226, 232, 240, 0.8); --text-main: #0f172a; --text-subtle: #64748b; --accent-primary: #4f46e5; --accent-primary-hover: #4338ca; --accent-amber: #f59e0b; --badge-bg: rgba(79, 70, 229, 0.08); --badge-border: rgba(79, 70, 229, 0.2); --badge-text: #4f46e5; --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.08); }

        [data-theme="dark"], body.dark { --page-bg: #020617; --card-bg: #0f172a; --card-border: rgba(255, 255, 255, 0.08); --text-main: #f8fafc; --text-subtle: #94a3b8; --accent-primary: #6366f1; --accent-primary-hover: #818cf8; --accent-amber: #fbbf24; --badge-bg: rgba(99, 102, 241, 0.15); --badge-border: rgba(99, 102, 241, 0.3); --badge-text: #a5b4fc; --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.3); --shadow-md: 0 10px 25px -5px rgba(0, 0, 0, 0.4); }

        body { background-color: var(--page-bg); color: var(--text-main); font-family: 'Inter', 'Poppins', -apple-system, sans-serif; margin: 0; min-height: 100vh; display: flex; flex-direction: column; transition: background-color 0.3s ease, color 0.3s ease; }

        /* Hero Container */
        .hero-banner { width: 100%; padding: 3.5rem 1.5rem 2.5rem; background: linear-gradient(180deg, var(--card-bg) 0%, var(--page-bg) 100%); border-bottom: 1px solid var(--card-border); text-align: center; box-sizing: border-box; }
        .hero-banner-content { max-width: 900px; margin: 0 auto; }
        .hero-banner span { color: var(--accent-amber); font-size: 0.85rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; display: block; margin-bottom: 0.5rem; }
        .hero-banner h1 { font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; letter-spacing: -0.025em; color: var(--text-main); margin: 0 0 1rem 0; line-height: 1.2; }
        .hero-banner p { font-size: 1.1rem; color: var(--text-subtle); margin: 0; line-height: 1.6; }

        /* Main Content Container */
        main.policy-wrapper { flex: 1; max-width: 1200px; width: 100%; margin: 0 auto; padding: 3rem 1.5rem 5rem; box-sizing: border-box; display: flex; flex-direction: column; gap: 2.5rem; }

        /* Policy Card Styling */
        .policy-card { background-color: var(--card-bg); border: 1px solid var(--card-border); border-radius: 16px; padding: 2.5rem; box-shadow: var(--shadow-sm); transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease; position: relative; overflow: hidden; }
        .policy-card::before { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: linear-gradient(180deg, var(--accent-primary) 0%, var(--accent-amber) 100%); }
        .policy-card:hover { box-shadow: var(--shadow-md); border-color: rgba(99, 102, 241, 0.3); }

        /* Typography Inside Cards */
        .section-title { font-size: clamp(1.5rem, 3vw, 2.25rem); font-weight: 800; color: var(--text-main); letter-spacing: -0.02em; margin: 0 0 1.5rem 0; line-height: 1.25; }
        .policy-card h2 { color: var(--badge-text); font-size: 1.25rem; font-weight: 700; margin: 2rem 0 1rem; text-transform: uppercase; letter-spacing: 0.05em; }

        /* Badges & Paragraphs */
        .policy-header-label { display: inline-flex; align-items: center; gap: 0.4rem; color: var(--accent-amber); font-size: 0.8rem; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 0.5rem; }
        .policy-paragraphs { display: flex; flex-direction: column; gap: 1.25rem; }
        .policy-paragraphs p { font-size: 1.025rem; line-height: 1.7; color: var(--text-subtle); margin: 0; text-align: justify; }
        .policy-paragraphs p:first-of-type { color: var(--text-main); }

        /* Animations */
        @keyframes containerFadeIn { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: containerFadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        /* Responsive */
        @media screen and (max-width: 768px) {
            .hero-banner { padding: 2.5rem 1rem 1.5rem; }
            main.policy-wrapper { padding: 2rem 1rem 3rem; gap: 1.75rem; }
            .policy-card { padding: 1.5rem; }
            .policy-paragraphs p { text-align: left; font-size: 0.95rem; }
        }
    </style>
</head>
<body>

    <?php include("header.php"); ?>

    <!-- Hero Header Banner -->
    <section class="hero-banner">
        <div class="hero-banner-content">
            <span>// INSTITUTIONAL POLICIES</span>
            <h1>Administration & Governance</h1>
            <p>Review the core administrative rules, operational policies, and guidelines that govern the EDTEC Academy community.</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="policy-wrapper">
        
        <article class="policy-card animate-fade-in">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">gavel</span>
            <div class="policy-header-label">
                <span class="material-symbols-outlined" style="font-size: 18px;">gavel</span>
                Official Rules
            </div>
            
            <h1 class="section-title"><?= htmlspecialchars($policyData['policy_title'] ?? '', ENT_QUOTES, 'UTF-8') ?></h1>
            
            <h2>Policy and Guidelines:</h2>
            
            <div class="policy-paragraphs">
                <?php foreach ($policyParagraphs as $desc): ?>
                    <p><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        </article>

    </main>

    <?php include("footer.php"); ?>

</body>
</html>