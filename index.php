<?php

// Authenticate and initialize safe database configurations
require_once __DIR__ . '/auth/auth.php';

// System Context Interface Data Fetching queries
$posts = []; 

try {
    // Fetch logged-in profile context
    $currentUser = null;
    if (isset($userId) && $userId) {
        // Secure binding utilizing strict types
        $userStmt = $pdo->prepare("SELECT first_name, last_name, email, role, avatar_url FROM users WHERE id = :id LIMIT 1");
        $userStmt->execute(['id' => (int)$userId]);
        $currentUser = $userStmt->fetch();
    }

    // Explicitly selecting fields for the public visitor stream payload
    $sql = "SELECT p.title, p.slug, p.excerpt, p.content, p.featured_image, p.published_at, u.first_name, u.last_name 
            FROM cms_articles_page p
            JOIN users u ON p.author_id = u.id
            WHERE p.status = 'published'
            ORDER BY p.published_at DESC
            LIMIT 6";
            
    // Safe because the SQL context is static and does not contain user inputs
    $stmt = $pdo->query($sql);
    if ($stmt) {
        $posts = $stmt->fetchAll() ?: [];
    }
} catch (\PDOException $e) {
    error_log("Fetch Posts Loop Failure: " . $e->getMessage());
    $posts = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - EDTEC Academy</title>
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
<body class="m-0 min-h-screen flex flex-col bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 font-sans transition-colors duration-300 ease-in-out [&.modal-open]:overflow-hidden">

    <?php include("header.php"); ?>

    <?php if (isset($_GET['posted']) && $_GET['posted'] === 'true'): ?>
        <div class="max-w-[1200px] mt-6 mx-auto mb-0 py-4 px-5 rounded-[10px] flex items-center justify-between font-semibold text-[0.95rem] bg-emerald-500/12 border border-emerald-500/30 text-emerald-500 transition-opacity duration-400" id="flashBanner">
            <span>🎉 Blog article created and published live successfully!</span>
            <button class="bg-transparent border-0 text-inherit text-xl cursor-pointer py-0 px-1" onclick="document.getElementById('flashBanner').remove()">×</button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['flash_error'])): ?>
        <div style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); padding: 15px; margin: 20px auto; max-width: 600px; border-radius: 8px; font-weight: 600; text-align: center;">
            <?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <?php
        $carouselPosts = (!empty($posts) && is_array($posts)) ? array_slice($posts, 0, 3) : [];
        $carouselSlides = [];
        foreach ($carouselPosts as $post) {
            $imgPath = trim((string) ($post['featured_image'] ?? ''));
            if (strpos($imgPath, './') === 0) {
                $imgPath = substr($imgPath, 2);
            }
            $isRemoteUrl = (bool) preg_match('#^https?://#i', $imgPath);
            $finalSrc = ($imgPath !== '' && ($isRemoteUrl || file_exists($imgPath)))
                ? htmlspecialchars($imgPath, ENT_QUOTES, 'UTF-8')
                : 'https://picsum.photos/seed/' . urlencode($post['slug'] ?? 'default') . '/1200/500';
            $carouselSlides[] = [
                'post' => $post,
                'src'  => $finalSrc,
            ];
        }
    ?>

    <section class="hero-container relative overflow-hidden w-full p-0 box-border bg-slate-900 dark:bg-slate-950 border-b border-slate-200/80 dark:border-white/8 text-center">
        <?php if (!empty($carouselSlides)): ?>
            <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden" id="heroCarouselBackdrop" aria-hidden="true">
                <?php foreach ($carouselSlides as $index => $slide): ?>
                    <img src="<?= $slide['src'] ?>" alt="" class="hero-backdrop-img absolute inset-0 w-full h-full object-cover scale-105 blur-xs opacity-0 [&.active]:opacity-100 transition-opacity duration-700 ease-in-out <?= $index === 0 ? 'active' : '' ?>">
                <?php endforeach; ?>
                <div class="absolute inset-0 bg-slate-900/12 dark:bg-slate-950/30"></div>
            </div>
        <?php endif; ?>

        <div class="hero relative z-[2] max-w-7xl w-full mx-auto px-6 box-border">
            <div class="carousel-wrapper relative w-full overflow-hidden !shadow-none bg-transparent">
                <?php if (count($carouselSlides) > 1): ?>
                    <button class="absolute top-1/2 -translate-y-1/2 left-2 bg-slate-900/65 text-white border border-white/25 rounded-full w-10 h-10 sm:w-11 sm:h-11 flex items-center justify-center cursor-pointer z-10 backdrop-blur-[4px] transition-all duration-200 ease-in-out hover:bg-indigo-600 dark:hover:bg-indigo-500 hover:border-indigo-600 dark:hover:border-indigo-500 hover:scale-110" id="prevBtn" aria-label="Previous Slide">
                        <span class="material-symbols-outlined">arrow_back_ios_new</span>
                    </button>
                    <button class="absolute top-1/2 -translate-y-1/2 right-2 bg-slate-900/65 text-white border border-white/25 rounded-full w-10 h-10 sm:w-11 sm:h-11 flex items-center justify-center cursor-pointer z-10 backdrop-blur-[4px] transition-all duration-200 ease-in-out hover:bg-indigo-600 dark:hover:bg-indigo-500 hover:border-indigo-600 dark:hover:border-indigo-500 hover:scale-110" id="nextBtn" aria-label="Next Slide">
                        <span class="material-symbols-outlined">arrow_forward_ios</span>
                    </button>
                <?php endif; ?>

                <div class="flex transition-transform duration-500 ease-[cubic-bezier(0.4,0,0.2,1)]" id="carouselTrack">
                    <?php
                    if (!empty($carouselSlides)):
                        foreach ($carouselSlides as $index => $slide):
                            $post = $slide['post'];
                            $finalSrc = $slide['src'];
                    ?>
                            <div class="carousel-slide min-w-full box-border overflow-hidden <?php echo $index === 0 ? 'active' : ''; ?>">
                                <a href="post.php?slug=<?= urlencode($post['slug'] ?? '') ?>" class="group flex items-center justify-center w-full h-[290px] sm:h-[390px] md:h-[470px] lg:h-[520px] overflow-hidden bg-transparent" aria-label="Read <?= htmlspecialchars($post['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <img src="<?= $finalSrc ?>" alt="<?= htmlspecialchars($post['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="pure-carousel-img max-w-full max-h-full h-full w-auto object-contain shadow-[0_12px_36px_rgba(0,0,0,0.38)] transition-transform duration-500 ease-in-out group-hover:scale-[1.02]">
                                </a>
                            </div>
                    <?php 
                        endforeach;
                    else:
                    ?>
                        <div class="col-span-full text-center p-12 bg-white dark:bg-slate-900 border border-dashed border-slate-200/80 dark:border-white/8 rounded-xl text-slate-500 dark:text-slate-400">
                            <h3>No featured images to display.</h3>
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if (count($carouselSlides) > 1): ?>
                    <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-2 z-10" id="carouselIndicators">
                        <?php foreach ($carouselSlides as $index => $slide): ?>
                            <button class="indicator-dot w-2.5 h-2.5 rounded-full bg-white/40 border-0 p-0 cursor-pointer transition-all duration-300 ease-in-out [&.active]:w-7 [&.active]:bg-amber-500 dark:[&.active]:bg-amber-400 <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?= (int)$index ?>"></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>    
        </div>
    </section>

    <main class="flex-1 max-w-7xl w-full mx-auto pt-8 px-6 pb-16 box-border">
        <div class="latest-updates mb-8">
            <span class="text-amber-500 dark:text-amber-400 text-[0.8rem] font-extrabold tracking-[0.1em] uppercase block mb-1">// OUR LATEST SERVICES</span>
            <h2 class="text-[1.75rem] font-extrabold text-slate-900 dark:text-slate-50 m-0">Read Our Latest Services</h2>
        </div>
        
        <div class="grid grid-cols-[repeat(auto-fill,minmax(320px,1fr))] gap-7">
            <?php if (!empty($posts) && is_array($posts)): ?>
                <?php foreach ($posts as $post): ?>
                    <?php 
                        // Resolve Image
                        $postImg = !empty($post['featured_image']) ? htmlspecialchars($post['featured_image'], ENT_QUOTES, 'UTF-8') : 'https://picsum.photos/seed/'.urlencode($post['slug'] ?? 'default').'/600/400';
                        
                        // Resolve Meta Data String
                        $metaData = '';
                        if (isset($_SESSION['user_id'])) {
                            $authorName = htmlspecialchars(trim(($post['first_name'] ?? '') . ' ' . ($post['last_name'] ?? '')), ENT_QUOTES, 'UTF-8') ?: 'Unknown Author';
                            $pubDate = !empty($post['published_at']) ? date('M d, Y', strtotime($post['published_at'])) : date('M d, Y');
                            $metaData = "By <strong>{$authorName}</strong> &bull; {$pubDate}";
                        } else {
                            $pubDate = !empty($post['published_at']) ? date('M d, Y', strtotime($post['published_at'])) : date('M d, Y');
                            $metaData = "Published on {$pubDate}";
                        }
                    ?>
                    <article class="card bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-white/8 rounded-[14px] overflow-hidden shadow-[0_4px_6px_-1px_rgba(0,0,0,0.05),0_2px_4px_-2px_rgba(0,0,0,0.05)] dark:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.3)] transition-[transform,box-shadow,border-color] duration-300 ease-in-out flex flex-col hover:-translate-y-1 hover:shadow-[0_10px_25px_-5px_rgba(15,23,42,0.08)] dark:hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.4)] hover:border-indigo-500/40">
                        <img class="card-img w-full h-[200px] object-cover border-b border-slate-200/80 dark:border-white/8" src="<?= $postImg ?>" alt="<?= htmlspecialchars($post['title'] ?? 'Blog Post', ENT_QUOTES, 'UTF-8') ?>">
                        
                        <div class="p-6 flex flex-col flex-1">
                            <div class="text-[0.825rem] text-slate-500 dark:text-slate-400 mb-3">
                                <?= $metaData ?>
                            </div>
                            
                            <h2 class="text-[1.2rem] font-bold leading-[1.35] mt-0 mb-3">
                                <a class="text-slate-900 dark:text-slate-50 no-underline transition-colors duration-200 ease-in-out hover:text-indigo-600 dark:hover:text-indigo-500" href="post.php?slug=<?= urlencode($post['slug'] ?? '') ?>">
                                    <?= htmlspecialchars($post['title'] ?? 'Untitled Article', ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </h2>
                            
                            <p class="text-[0.925rem] text-slate-500 dark:text-slate-400 leading-[1.55] mt-0 mb-5 flex-1">
                                <?= htmlspecialchars($post['excerpt'] ?? substr(strip_tags($post['content'] ?? ''), 0, 120) . '...', ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            
                            <a href="javascript:void(0);" 
                               class="open-modal-btn self-start text-indigo-600 dark:text-indigo-500 font-bold text-[0.9rem] no-underline inline-flex items-center gap-[0.35rem] transition-[gap,color] duration-200 ease-in-out hover:text-amber-500 dark:hover:text-amber-400 hover:gap-[0.6rem]"
                               data-title="<?= htmlspecialchars($post['title'] ?? 'Untitled Article', ENT_QUOTES, 'UTF-8') ?>"
                               data-image="<?= $postImg ?>"
                               data-meta="<?= htmlspecialchars($metaData, ENT_QUOTES, 'UTF-8') ?>"
                               data-content="<?= htmlspecialchars($post['content'] ?? 'No content available for this post.', ENT_QUOTES, 'UTF-8') ?>">
                                Read Article →
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center p-12 bg-white dark:bg-slate-900 border border-dashed border-slate-200/80 dark:border-white/8 rounded-xl text-slate-500 dark:text-slate-400">
                    <h3>No posts published yet.</h3>
                </div>
            <?php endif; ?>
        </div>
    </main> 

    <?php include("footer.php"); ?>

    <div id="articleModal" class="modal-overlay group fixed inset-0 bg-slate-950/72 flex items-center justify-center z-[9999] opacity-0 invisible transition-all duration-300 ease-[cubic-bezier(0.4,0,0.2,1)] p-6 backdrop-blur-[6px] [&.active]:opacity-100 [&.active]:visible" aria-modal="true" role="dialog">
        <div class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-50 border border-slate-200/80 dark:border-white/8 w-full max-w-[850px] max-h-[90vh] rounded-3xl overflow-y-auto relative shadow-[0_20px_25px_-5px_rgba(15,23,42,0.12)] dark:shadow-[0_20px_25px_-5px_rgba(0,0,0,0.6)] translate-y-[30px] scale-[0.98] transition-all duration-400 ease-[cubic-bezier(0.16,1,0.3,1)] group-[.active]:translate-y-0 group-[.active]:scale-100">
            <button class="absolute top-2.5 right-2.5 md:top-5 md:right-5 bg-slate-900/65 text-white border border-white/18 w-[35px] h-[35px] md:w-10 md:h-10 rounded-full text-2xl cursor-pointer flex items-center justify-center z-10 backdrop-blur-[6px] transition-[background-color,transform] duration-200 ease-in-out hover:bg-indigo-600 dark:hover:bg-indigo-500 hover:border-indigo-600 dark:hover:border-indigo-500 hover:scale-[1.06]" id="modalCloseBtn" aria-label="Close modal">&times;</button>
            <div class="w-full h-[250px] md:h-[400px] overflow-hidden bg-slate-50 dark:bg-slate-950 border-b border-slate-200/80 dark:border-white/8">
                <img class="w-full h-full object-cover" id="modalImg" src="" alt="Article Image">
            </div>
            <div class="py-8 px-6 md:p-12">
                <h2 class="text-[1.75rem] md:text-4xl font-extrabold mt-2 mb-4 text-slate-900 dark:text-slate-50 leading-[1.2] tracking-[-0.03em]" id="modalTitle"></h2>
                <div class="text-[0.95rem] text-slate-500 dark:text-slate-400 mb-8 pb-6 border-b border-slate-200/80 dark:border-white/8" id="modalMeta"></div>
                <div class="text-[1.1rem] leading-[1.8] text-slate-500 dark:text-slate-300 [&_strong]:text-slate-900 dark:[&_strong]:text-slate-50 [&_h1]:text-slate-900 dark:[&_h1]:text-slate-50 [&_h2]:text-slate-900 dark:[&_h2]:text-slate-50 [&_h3]:text-slate-900 dark:[&_h3]:text-slate-50 [&_p]:mb-5" id="modalText"></div>
            </div>
        </div>
    </div>

    <script src="js/index.js?v=<?= @filemtime(__DIR__ . '/js/index.js') ?: '1' ?>"></script>
    
</body>
</html>
