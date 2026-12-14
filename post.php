<?php

require_once __DIR__ . '/auth/auth.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$post = null;

if ($slug !== '' && isset($pdo) && $pdo instanceof PDO) {
    try {
        $stmt = $pdo->prepare("
            SELECT p.title, p.slug, p.excerpt, p.content, p.featured_image, p.published_at, u.first_name, u.last_name
            FROM cms_articles_page p
            JOIN users u ON p.author_id = u.id
            WHERE p.slug = :slug AND p.status = 'published'
            LIMIT 1
        ");
        $stmt->execute(['slug' => $slug]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (\PDOException $e) {
        error_log("Fetch Single Post Failure: " . $e->getMessage());
        $post = null;
    }
}

$pageTitle = $post ? ($post['title'] ?? 'Article') . ' - EDTEC Academy' : 'Article Not Found - EDTEC Academy';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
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
    <link rel="stylesheet" href="./public/assets/css/tailwind-site.css?v=<?= @filemtime(__DIR__ . '/public/assets/css/tailwind-site.css') ?: '1' ?>">
    <script src="./js/effects.js" defer></script>
</head>
<body class="m-0 min-h-screen flex flex-col bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 font-sans transition-colors duration-300 ease-in-out">

    <?php include("header.php"); ?>

    <main class="flex-1 max-w-7xl w-full mx-auto py-10 px-6 pb-16 box-border">
        <div class="mb-6">
            <a href="index.php" class="inline-flex items-center gap-2 py-2 px-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-white/10 text-slate-700 dark:text-slate-200 text-sm font-semibold no-underline shadow-[0_2px_8px_rgba(15,23,42,0.05)] transition-all duration-200 hover:-translate-x-0.5 hover:border-indigo-500/40 hover:text-indigo-600 dark:hover:text-indigo-400">
                <span class="material-symbols-outlined !text-[18px]">arrow_back</span>
                Back to Home
            </a>
        </div>

        <?php if ($post): ?>
            <?php
                $imgPath = trim((string) ($post['featured_image'] ?? ''));
                if (strpos($imgPath, './') === 0) {
                    $imgPath = substr($imgPath, 2);
                }
                $isRemoteUrl = (bool) preg_match('#^https?://#i', $imgPath);
                $postImg = ($imgPath !== '' && ($isRemoteUrl || file_exists($imgPath)))
                    ? htmlspecialchars($imgPath, ENT_QUOTES, 'UTF-8')
                    : 'https://picsum.photos/seed/' . urlencode($post['slug'] ?? 'default') . '/1200/500';

                $pubDate = !empty($post['published_at']) ? date('F d, Y | h:i A', strtotime((string) $post['published_at'])) : date('F d, Y');
                $metaData = "Published on {$pubDate}";
                if (isset($_SESSION['user_id'])) {
                    $authorName = htmlspecialchars(trim(($post['first_name'] ?? '') . ' ' . ($post['last_name'] ?? '')), ENT_QUOTES, 'UTF-8') ?: 'Unknown Author';
                    $metaData = "By <strong>{$authorName}</strong> &bull; {$pubDate}";
                }
            ?>

            <article class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-white/10 rounded-3xl overflow-hidden shadow-[0_18px_40px_-12px_rgba(15,23,42,0.12)] dark:shadow-[0_18px_40px_-12px_rgba(0,0,0,0.65)]">
                <div class="relative w-full h-[290px] sm:h-[390px] md:h-[470px] lg:h-[520px] overflow-hidden bg-slate-900 dark:bg-slate-950 border-b border-slate-200/80 dark:border-white/10 flex items-center justify-center">
                    <img src="<?= $postImg ?>" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover scale-105 blur-xs opacity-90">
                    <div class="absolute inset-0 bg-slate-900/15 dark:bg-slate-950/30"></div>
                    <img src="<?= $postImg ?>" alt="<?= htmlspecialchars($post['title'] ?? 'Article Image', ENT_QUOTES, 'UTF-8') ?>" class="relative z-[1] max-w-full max-h-full h-full w-auto object-contain shadow-[0_12px_36px_rgba(0,0,0,0.35)]">
                </div>

                <div class="p-6 sm:p-10 md:p-12">
                    <div class="text-sm text-slate-500 dark:text-slate-400 mb-3 [&_strong]:text-slate-900 dark:[&_strong]:text-slate-100">
                        <?= $metaData ?>
                    </div>

                    <h1 class="text-[1.75rem] sm:text-4xl font-extrabold mt-0 mb-5 text-slate-900 dark:text-slate-50 leading-[1.2] tracking-[-0.03em]">
                        <?= htmlspecialchars($post['title'] ?? 'Untitled Article', ENT_QUOTES, 'UTF-8') ?>
                    </h1>

                    <?php if (!empty(trim((string) ($post['excerpt'] ?? '')))): ?>
                        <p class="text-[1.02rem] leading-[1.65] font-medium text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800/70 border-l-4 border-indigo-600 dark:border-indigo-400 rounded-r-xl py-3.5 px-4 mb-7">
                            <?= htmlspecialchars((string) $post['excerpt'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>

                    <div class="pt-6 border-t border-slate-200/80 dark:border-white/10 text-[1.06rem] leading-[1.85] text-slate-700 dark:text-slate-300 break-words">
                        <?= nl2br(htmlspecialchars((string) ($post['content'] ?? 'No content available for this post.'), ENT_QUOTES, 'UTF-8')) ?>
                    </div>
                </div>
            </article>
        <?php else: ?>
            <section class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-white/10 rounded-3xl p-10 text-center shadow-[0_12px_30px_-8px_rgba(15,23,42,0.08)]">
                <span class="material-symbols-outlined !text-[48px] text-slate-400 dark:text-slate-500 mb-3">article</span>
                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-slate-50 mt-0 mb-2">Article Not Found</h1>
                <p class="text-slate-500 dark:text-slate-400 text-sm max-w-md mx-auto mb-6">The requested post could not be found or is no longer published.</p>
                <a href="index.php" class="inline-flex items-center gap-2 py-2.5 px-5 rounded-xl bg-indigo-600 dark:bg-indigo-500 text-white text-sm font-semibold no-underline hover:bg-indigo-700 dark:hover:bg-indigo-400 transition-colors">
                    Return to Home
                </a>
            </section>
        <?php endif; ?>
    </main>

    <?php include("footer.php"); ?>

</body>
</html>
