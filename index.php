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
    <link class="styles" rel="stylesheet" href="./css/modal.css">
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
        /* Theme Alignment System (Matches Header & Footer Palette) */
        :root { --page-bg: #f8fafc; --card-bg: #ffffff; --card-border: rgba(226, 232, 240, 0.8); --text-main: #0f172a; --text-subtle: #64748b; --accent-primary: #4f46e5; --accent-primary-hover: #4338ca; --accent-amber: #f59e0b; --badge-bg: rgba(79, 70, 229, 0.08); --badge-border: rgba(79, 70, 229, 0.2); --badge-text: #4f46e5; --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.08); --shadow-lg: 0 20px 25px -5px rgba(15, 23, 42, 0.12); }
        [data-theme="dark"] { --page-bg: #020617; --card-bg: #0f172a; --card-border: rgba(255, 255, 255, 0.08); --text-main: #f8fafc; --text-subtle: #94a3b8; --accent-primary: #6366f1; --accent-primary-hover: #818cf8; --accent-amber: #fbbf24; --badge-bg: rgba(99, 102, 241, 0.15); --badge-border: rgba(99, 102, 241, 0.3); --badge-text: #a5b4fc; --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.3); --shadow-md: 0 10px 25px -5px rgba(0, 0, 0, 0.4); --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.6); }

        body { background-color: var(--page-bg); color: var(--text-main); font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; margin: 0; min-height: 100vh; display: flex; flex-direction: column; transition: background-color 0.3s ease, color 0.3s ease; }
        main { flex: 1; max-width: 1280px; width: 100%; margin: 0 auto; padding: 2rem 1.5rem 4rem; box-sizing: border-box; }

        /* Hero Section Styling */
        .hero-container { width: 100%; padding: 3rem 1.5rem; box-sizing: border-box; background: linear-gradient(180deg, var(--card-bg) 0%, var(--page-bg) 100%); border-bottom: 1px solid var(--card-border); text-align: center; }
        .hero { max-width: 1200px; margin: 0 auto; }
        .hero h1 { font-size: clamp(1.75rem, 4vw, 2.75rem); font-weight: 800; letter-spacing: -0.025em; color: var(--text-main); margin: 0 0 1rem 0; line-height: 1.25; }
        .sec-badge { display: inline-flex; align-items: center; gap: 0.5rem; background-color: var(--badge-bg); color: var(--badge-text); border: 1px solid var(--badge-border); padding: 0.4rem 1.25rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 600; letter-spacing: 0.01em; margin-bottom: 2rem; backdrop-filter: blur(8px); }

        /* Carousel Enhancements */
        .carousel-wrapper { position: relative; max-width: 1150px; margin: 0 auto; border-radius: 16px; overflow: hidden; box-shadow: var(--shadow-lg); border: 1px solid var(--card-border); background-color: var(--card-bg); }
        .carousel-track { display: flex; transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
        .carousel-slide { min-width: 100%; box-sizing: border-box; }
        .carousel-image-link { display: block; width: 100%; aspect-ratio: 16 / 7; overflow: hidden; background-color: var(--card-bg); }
        .pure-carousel-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .carousel-image-link:hover .pure-carousel-img { transform: scale(1.03); }
        .carousel-arrow { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(15, 23, 42, 0.6); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 10; backdrop-filter: blur(4px); transition: all 0.2s ease; }
        .carousel-arrow:hover { background: var(--accent-primary); border-color: var(--accent-primary); transform: translateY(-50%) scale(1.1); }
        .prev-btn { left: 1rem; }
        .next-btn { right: 1rem; }
        .carousel-indicators { position: absolute; bottom: 1rem; left: 50%; transform: translateX(-50%); display: flex; gap: 0.5rem; z-index: 10; }
        .indicator-dot { width: 10px; height: 10px; border-radius: 9999px; background: rgba(255, 255, 255, 0.4); border: none; padding: 0; cursor: pointer; transition: all 0.3s ease; }
        .indicator-dot.active { width: 28px; background: var(--accent-amber); }

        /* Section Header */
        .latest-updates { margin-bottom: 2rem; }
        .latest-updates span { color: var(--accent-amber); font-size: 0.8rem; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; display: block; margin-bottom: 0.25rem; }
        .latest-updates h2 { font-size: 1.75rem; font-weight: 800; color: var(--text-main); margin: 0; }

        /* Card Grid Layout */
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.75rem; }
        .card { background-color: var(--card-bg); border: 1px solid var(--card-border); border-radius: 14px; overflow: hidden; box-shadow: var(--shadow-sm); transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease; display: flex; flex-direction: column; }
        .card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); border-color: rgba(99, 102, 241, 0.4); }
        .card-img { width: 100%; height: 200px; object-fit: cover; border-bottom: 1px solid var(--card-border); }
        .card-content { padding: 1.5rem; display: flex; flex-direction: column; flex: 1; }
        .card-meta { font-size: 0.825rem; color: var(--text-subtle); margin-bottom: 0.75rem; }
        .card-title { font-size: 1.2rem; font-weight: 700; line-height: 1.35; margin: 0 0 0.75rem 0; }
        .card-title a { color: var(--text-main); text-decoration: none; transition: color 0.2s ease; }
        .card-title a:hover { color: var(--accent-primary); }
        .card-excerpt { font-size: 0.925rem; color: var(--text-subtle); line-height: 1.55; margin: 0 0 1.25rem 0; flex: 1; }
        .read-more { align-self: flex-start; color: var(--accent-primary); font-weight: 700; font-size: 0.9rem; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem; transition: gap 0.2s ease, color 0.2s ease; }
        .read-more:hover { color: var(--accent-amber); gap: 0.6rem; }

        /* Flash Alerts */
        .flash-alert { max-width: 1200px; margin: 1.5rem auto 0; padding: 1rem 1.25rem; border-radius: 10px; display: flex; align-items: center; justify-content: space-between; font-weight: 600; font-size: 0.95rem; }
        .flash-success { background-color: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3); color: #10b981; }
        .flash-close { background: none; border: none; color: inherit; font-size: 1.25rem; cursor: pointer; padding: 0 0.25rem; }
        .no-posts { grid-column: 1 / -1; text-align: center; padding: 3rem; background: var(--card-bg); border: 1px dashed var(--card-border); border-radius: 12px; color: var(--text-subtle); }

        /* ARTICLE MODAL SYSTEM STYLES */
        .modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(2, 6, 23, 0.72); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; visibility: hidden; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); padding: 1.5rem; backdrop-filter: blur(6px); }
        .modal-overlay.active { opacity: 1; visibility: visible; }
        .modal-content { background: var(--card-bg); color: var(--text-main); border: 1px solid var(--card-border); width: 100%; max-width: 850px; max-height: 90vh; border-radius: 24px; overflow-y: auto; position: relative; box-shadow: var(--shadow-lg); transform: translateY(30px) scale(0.98); transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
        .modal-overlay.active .modal-content { transform: translateY(0) scale(1); }
        .modal-close { position: absolute; top: 20px; right: 20px; background: rgba(15, 23, 42, 0.65); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.18); width: 40px; height: 40px; border-radius: 50%; font-size: 1.5rem; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; backdrop-filter: blur(6px); transition: background 0.2s ease, transform 0.2s ease; }
        .modal-close:hover { background: var(--accent-primary); border-color: var(--accent-primary); transform: scale(1.06); }
        .modal-img-wrapper { width: 100%; height: 400px; overflow: hidden; background-color: var(--page-bg); border-bottom: 1px solid var(--card-border); }
        .modal-img-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .modal-body { padding: 3rem; }
        .modal-title { font-size: 2.25rem; font-weight: 800; margin: 0.5rem 0 1rem 0; color: var(--text-main); line-height: 1.2; letter-spacing: -0.03em; }
        .modal-meta { font-size: 0.95rem; color: var(--text-subtle); margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--card-border); }
        .modal-text { font-size: 1.1rem; line-height: 1.8; color: var(--text-subtle); }
        .modal-text strong, .modal-text h1, .modal-text h2, .modal-text h3 { color: var(--text-main); }
        .modal-text p { margin-bottom: 1.25rem; }

        /* Prevents body from scrolling when modal is open */
        body.modal-open { overflow: hidden; }

        /* Dark Mode Considerations for Modal */
        body.dark .modal-content, [data-theme="dark"] .modal-content { background: var(--card-bg); border-color: var(--card-border); }
        body.dark .modal-title, [data-theme="dark"] .modal-title { color: var(--text-main); }
        body.dark .modal-text, [data-theme="dark"] .modal-text { color: #cbd5e1; }
        body.dark .modal-meta, [data-theme="dark"] .modal-meta { border-color: var(--card-border); color: var(--text-subtle); }

        /* Responsive Modal adjustments */
        @media screen and (max-width: 768px) {
            .modal-img-wrapper { height: 250px; }
            .modal-body { padding: 2rem 1.5rem; }
            .modal-title { font-size: 1.75rem; }
            .modal-close { top: 10px; right: 10px; width: 35px; height: 35px; }
        }
</style>
</head>
<body>

    <?php include("header.php"); ?>

    <?php if (isset($_GET['posted']) && $_GET['posted'] === 'true'): ?>
        <div class="flash-alert flash-success" id="flashBanner">
            <span>🎉 Blog article created and published live successfully!</span>
            <button class="flash-close" onclick="document.getElementById('flashBanner').remove()">×</button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['flash_error'])): ?>
        <div style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); padding: 15px; margin: 20px auto; max-width: 600px; border-radius: 8px; font-weight: 600; text-align: center;">
            <?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <section class="hero-container">
        <div class="hero">
            <h1>ExpertDev and TechEd Channels (EDTEC) Academy Inc.</h1>
            <div class="sec-badge">
                <span class="material-symbols-outlined" style="font-size: 18px;">verified</span>
                SEC Registration No. : 2025040199006-61
            </div>
        
            <div class="carousel-wrapper">
                <?php if (!empty($posts) && is_array($posts) && count(array_slice($posts, 0, 3)) > 1): ?>
                    <button class="carousel-arrow prev-btn" id="prevBtn" aria-label="Previous Slide">
                        <span class="material-symbols-outlined">arrow_back_ios_new</span>
                    </button>
                    <button class="carousel-arrow next-btn" id="nextBtn" aria-label="Next Slide">
                        <span class="material-symbols-outlined">arrow_forward_ios</span>
                    </button>
                <?php endif; ?>

                <div class="carousel-track" id="carouselTrack">
                    <?php
                    $carouselPosts = (!empty($posts) && is_array($posts)) ? array_slice($posts, 0, 3) : [];
                    if (!empty($carouselPosts)):
                        foreach ($carouselPosts as $index => $post):
                            $imgPath = $post['featured_image'] ?? '';
                            if (!empty($imgPath) && strpos($imgPath, './') === 0) {
                                $imgPath = substr($imgPath, 2);
                            }
                            
                            $finalSrc = !empty($imgPath) && file_exists($imgPath) 
                                ? htmlspecialchars($imgPath, ENT_QUOTES, 'UTF-8') 
                                : 'https://picsum.photos/seed/' . urlencode($post['slug'] ?? 'default') . '/1200/500';
                    ?>
                            <div class="carousel-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                                <a href="post.php?slug=<?= urlencode($post['slug'] ?? '') ?>" class="carousel-image-link" aria-label="Read <?= htmlspecialchars($post['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <img src="<?= $finalSrc ?>" alt="<?= htmlspecialchars($post['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="pure-carousel-img">
                                </a>
                            </div>
                    <?php 
                        endforeach;
                    else:
                    ?>
                        <div class="no-posts">
                            <h3>No featured images to display.</h3>
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if (count($carouselPosts) > 1): ?>
                    <div class="carousel-indicators" id="carouselIndicators">
                        <?php foreach ($carouselPosts as $index => $post): ?>
                            <button class="indicator-dot <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?= (int)$index ?>"></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>    
        </div>
    </section>

    <main>
        <div class="latest-updates">
            <span>// OUR LATEST SERVICES</span>
            <h2>Read Our Latest Services</h2>
        </div>
        
        <div class="grid">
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
                    <article class="card">
                        <img class="card-img" src="<?= $postImg ?>" alt="<?= htmlspecialchars($post['title'] ?? 'Blog Post', ENT_QUOTES, 'UTF-8') ?>">
                        
                        <div class="card-content">
                            <div class="card-meta">
                                <?= $metaData ?>
                            </div>
                            
                            <h2 class="card-title">
                                <a href="post.php?slug=<?= urlencode($post['slug'] ?? '') ?>">
                                    <?= htmlspecialchars($post['title'] ?? 'Untitled Article', ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </h2>
                            
                            <p class="card-excerpt">
                                <?= htmlspecialchars($post['excerpt'] ?? substr(strip_tags($post['content'] ?? ''), 0, 120) . '...', ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            
                            <a href="javascript:void(0);" 
                               class="read-more open-modal-btn"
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
                <div class="no-posts">
                    <h3>No posts published yet.</h3>
                </div>
            <?php endif; ?>
        </div>
    </main> 

    <?php include("footer.php"); ?>

    <div id="articleModal" class="modal-overlay" aria-modal="true" role="dialog">
        <div class="modal-content">
            <button class="modal-close" id="modalCloseBtn" aria-label="Close modal">&times;</button>
            <div class="modal-img-wrapper">
                <img id="modalImg" src="" alt="Article Image">
            </div>
            <div class="modal-body">
                <h2 class="modal-title" id="modalTitle"></h2>
                <div class="modal-meta" id="modalMeta"></div>
                <div class="modal-text" id="modalText"></div>
            </div>
        </div>
    </div>

    <script src="js/index.js"></script>
    
</body>
</html>