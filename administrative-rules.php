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
    <link rel="stylesheet" href="./public/assets/css/tailwind-site.css">
    <script src="./js/effects.js" defer></script>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 font-sans m-0 min-h-screen flex flex-col transition-colors duration-300 ease-in-out">

    <?php include("header.php"); ?>

    <!-- Hero Header Banner -->
    <section class="hero-banner w-full pt-14 px-6 pb-10 bg-linear-to-b from-white to-slate-50 dark:from-slate-900 dark:to-slate-950 border-b border-slate-200/80 dark:border-white/8 text-center box-border max-[768px]:pt-10 max-[768px]:px-4 max-[768px]:pb-6">
        <div class="hero-banner-content max-w-[900px] mx-auto">
            <span class="text-amber-500 dark:text-amber-400 text-[0.85rem] font-extrabold tracking-[0.12em] uppercase block mb-2">// INSTITUTIONAL POLICIES</span>
            <h1 class="text-[clamp(2rem,4vw,3rem)] font-extrabold tracking-[-0.025em] text-slate-900 dark:text-slate-50 mt-0 mb-4 leading-[1.2]">Administration & Governance</h1>
            <p class="text-[1.1rem] text-slate-500 dark:text-slate-400 m-0 leading-[1.6]">Review the core administrative rules, operational policies, and guidelines that govern the EDTEC Academy community.</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="flex-1 max-w-[1200px] w-full mx-auto pt-12 px-6 pb-20 box-border flex flex-col gap-10 max-[768px]:pt-8 max-[768px]:px-4 max-[768px]:pb-12 max-[768px]:gap-7">
        
        <article class="policy-card animate-fade-in bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-white/8 rounded-2xl p-10 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.05),0_2px_4px_-2px_rgba(0,0,0,0.05)] dark:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.3)] transition-[transform,box-shadow,border-color] duration-300 ease-in-out relative overflow-hidden before:content-[''] before:absolute before:top-0 before:left-0 before:w-1 before:h-full before:bg-linear-to-b before:from-indigo-600 before:to-amber-500 dark:before:from-indigo-500 dark:before:to-amber-400 hover:shadow-[0_10px_25px_-5px_rgba(15,23,42,0.08)] dark:hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.4)] hover:border-indigo-500/30 max-[768px]:p-6">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">gavel</span>
            <div class="inline-flex items-center gap-[0.4rem] text-amber-500 dark:text-amber-400 text-[0.8rem] font-extrabold tracking-[0.1em] uppercase mb-2">
                <span class="material-symbols-outlined text-[18px]">gavel</span>
                Official Rules
            </div>
            
            <h1 class="text-[clamp(1.5rem,3vw,2.25rem)] font-extrabold text-slate-900 dark:text-slate-50 tracking-[-0.02em] mt-0 mb-6 leading-[1.25]"><?= htmlspecialchars($policyData['policy_title'] ?? '', ENT_QUOTES, 'UTF-8') ?></h1>
            
            <h2 class="text-indigo-600 dark:text-indigo-300 text-[1.25rem] font-bold mt-8 mb-4 uppercase tracking-[0.05em]">Policy and Guidelines:</h2>
            
            <div class="policy-paragraphs flex flex-col gap-5 [&>p]:text-[1.025rem] [&>p]:leading-[1.7] [&>p]:text-slate-500 dark:[&>p]:text-slate-400 [&>p]:m-0 [&>p]:text-justify [&>p:first-of-type]:text-slate-900 dark:[&>p:first-of-type]:text-slate-50 max-[768px]:[&>p]:text-left max-[768px]:[&>p]:text-[0.95rem]">
                <?php foreach ($policyParagraphs as $desc): ?>
                    <p><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        </article>

    </main>

    <?php include("footer.php"); ?>

</body>
</html>
