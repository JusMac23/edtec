<?php

// Authenticate and initialize safe database configurations
require_once __DIR__ . '/auth/auth.php';

// Safe programmatic fallback values
$contactData = [
    'org_address'              => 'Cubao, Quezon City, Metro Manila, Philippines',
    'org_email'                => 'sample@gmail.com',
    'org_contact_number_globe' => 'No Contact Number.',
    'org_contact_number_smart' => 'No Contact Number.',
];

// Fetch content from the database table "cms_contact_page"
try {
    // Check if a PDO instance is available (fallback to $conn if that's your variable name)
    $db = $pdo ?? $conn ?? null;

    if ($db instanceof PDO) {
        $stmt = $db->prepare("SELECT * FROM cms_contact_page LIMIT 1");
        $stmt->execute();
        $dbData = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dbData) {
            // Clean out null or empty values from DB so fallback hardcoded arrays remain intact
            $filteredDbData = array_filter($dbData, function($value) {
                return $value !== null && $value !== '';
            });
            $contactData = array_merge($contactData, $filteredDbData);
        }
    }
} catch (PDOException $e) {
    // Fail gracefully: log the error and let fallback text display
    error_log("Database error fetching contact page content: " . $e->getMessage());
}

extract($contactData);

?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - EDTEC Academy</title>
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
        /* Theme System Aligned with Administrative Rules & Courses Design */
        :root { --page-bg: #f8fafc; --card-bg: #ffffff; --card-border: rgba(226, 232, 240, 0.8); --text-main: #0f172a; --text-subtle: #64748b; --accent-primary: #4f46e5; --accent-primary-hover: #4338ca; --accent-amber: #f59e0b; --badge-bg: rgba(79, 70, 229, 0.08); --badge-border: rgba(79, 70, 229, 0.2); --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.08); --input-bg: #ffffff; --input-border: #cbd5e1; --focus-ring: rgba(79, 70, 229, 0.25); }

        [data-theme="dark"], body.dark { --page-bg: #020617; --card-bg: #0f172a; --card-border: rgba(255, 255, 255, 0.08); --text-main: #f8fafc; --text-subtle: #94a3b8; --accent-primary: #6366f1; --accent-primary-hover: #818cf8; --accent-amber: #fbbf24; --badge-bg: rgba(99, 102, 241, 0.15); --badge-border: rgba(99, 102, 241, 0.3); --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.3); --shadow-md: 0 10px 25px -5px rgba(0, 0, 0, 0.4); --input-bg: #1e293b; --input-border: rgba(255, 255, 255, 0.15); --focus-ring: rgba(99, 102, 241, 0.35); }

        body { background-color: var(--page-bg); color: var(--text-main); font-family: 'Inter', 'Poppins', -apple-system, sans-serif; margin: 0; min-height: 100vh; display: flex; flex-direction: column; transition: background-color 0.3s ease, color 0.3s ease; }

        /* Hero Header Banner */
        .hero-banner { width: 100%; padding: 3.5rem 1.5rem 2.5rem; background: linear-gradient(180deg, var(--card-bg) 0%, var(--page-bg) 100%); border-bottom: 1px solid var(--card-border); text-align: center; box-sizing: border-box; }
        .hero-banner-content { max-width: 900px; margin: 0 auto; }
        .hero-banner span { color: var(--accent-amber); font-size: 0.85rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; display: block; margin-bottom: 0.5rem; }
        .hero-banner h1 { font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; letter-spacing: -0.025em; color: var(--text-main); margin: 0 0 1rem 0; line-height: 1.2; }
        .hero-banner p { font-size: 1.1rem; color: var(--text-subtle); margin: 0; line-height: 1.6; }

        /* Map Section */
        .map-section { width: 100%; height: 420px; border-bottom: 1px solid var(--card-border); background-color: var(--card-bg); overflow: hidden; position: relative; }
        .map-section iframe { width: 100%; height: 100%; border: 0; filter: contrast(1.02) opacity(0.95); }
        .map-placeholder { display: flex; align-items: center; justify-content: center; height: 100%; color: var(--text-subtle); font-weight: 500; gap: 0.5rem; }

        /* Main Content Layout */
        main.contact-wrapper { flex: 1; max-width: 1280px; width: 100%; margin: 0 auto; padding: 3.5rem 1.5rem 5rem; box-sizing: border-box; }
        .contact-grid { display: grid; grid-template-columns: 1fr 1.1fr; gap: 3rem; align-items: start; }

        /* Information Side Panel */
        .contact-info-panel h2 { font-size: clamp(1.75rem, 3vw, 2.25rem); font-weight: 800; margin: 0 0 1rem 0; letter-spacing: -0.02em; color: var(--text-main); }
        .contact-info-panel p.intro-desc { color: var(--text-subtle); margin-bottom: 2.5rem; line-height: 1.65; font-size: 1.05rem; }
        .info-cards-list { display: flex; flex-direction: column; gap: 1.5rem; }
        .info-card { display: flex; align-items: flex-start; gap: 1.25rem; padding: 1.25rem; background-color: var(--card-bg); border: 1px solid var(--card-border); border-radius: 16px; box-shadow: var(--shadow-sm); transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .info-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .info-card-icon { background: var(--badge-bg); border: 1px solid var(--badge-border); color: var(--accent-primary); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .info-card-icon .material-symbols-outlined { font-size: 24px; }
        .info-card-content h4 { margin: 0 0 0.25rem 0; font-weight: 700; font-size: 1rem; color: var(--text-main); }
        .info-card-content p { margin: 0; color: var(--text-subtle); font-size: 0.95rem; line-height: 1.5; }

        /* Form Card Styling */
        .contact-form-card { background-color: var(--card-bg); border: 1px solid var(--card-border); padding: 2.5rem; border-radius: 20px; box-shadow: var(--shadow-sm); position: relative; overflow: hidden; }
        .contact-form-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, var(--accent-primary) 0%, var(--accent-amber) 100%); }
        .form-title { font-size: 1.5rem; font-weight: 800; color: var(--text-main); margin: 0 0 1.5rem 0; letter-spacing: -0.01em; }

        /* Accessible Form Controls */
        .form-group { margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem; }
        .form-group label { font-size: 0.875rem; font-weight: 600; color: var(--text-main); }
        .form-group input, .form-group textarea { font-family: inherit; width: 100%; padding: 0.75rem 1rem; box-sizing: border-box; border: 1px solid var(--input-border); background-color: var(--input-bg); border-radius: 12px; font-size: 0.95rem; color: var(--text-main); transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease; }
        .form-group input::placeholder, .form-group textarea::placeholder { color: var(--text-subtle); opacity: 0.75; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: var(--accent-primary); box-shadow: 0 0 0 4px var(--focus-ring); }
        .form-group textarea { min-height: 140px; resize: vertical; }

        /* Action Buttons */
        .btn-submit { width: 100%; height: 48px; background-color: var(--accent-primary); color: #ffffff; border: none; border-radius: 12px; font-family: inherit; font-weight: 600; font-size: 1rem; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25); }
        .btn-submit:hover { background-color: var(--accent-primary-hover); transform: translateY(-1px); box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35); }
        .btn-submit:active { transform: translateY(0); }

        /* Animations */
        @keyframes containerFadeIn { 0% { opacity: 0; transform: translateY(15px); } 100% { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: containerFadeIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        /* Responsive Breakpoints */
        @media screen and (max-width: 1024px) {
            .contact-grid { grid-template-columns: 1fr; gap: 3rem; }
            .map-section { height: 350px; }
        }

        @media screen and (max-width: 768px) {
            .hero-banner { padding: 2.5rem 1rem 1.5rem; }
            main.contact-wrapper { padding: 2rem 1rem 3rem; }
            .contact-form-card { padding: 1.75rem 1.25rem; }
            .map-section { height: 280px; }
        }
    </style>
</head>
<body>

    <?php include("header.php"); ?>

    <!-- Hero Banner -->
    <section class="hero-banner">
        <div class="hero-banner-content">
            <span>// GET IN TOUCH</span>
            <h1>Contact Us</h1>
            <p>Have questions, inquiries, or need administrative assistance? Reach out to our team today.</p>
        </div>
    </section>

    <!-- Embedded Google Map -->
    <div class="map-section">
        <?php if ($org_address !== "No address listed"): ?>
            <iframe 
                loading="lazy" 
                allowfullscreen 
                referrerpolicy="no-referrer-when-downgrade" 
                src="https://maps.google.com/maps?q=<?= urlencode($org_address) ?>&t=&z=15&ie=UTF8&iwloc=&output=embed">
            </iframe>
        <?php else: ?>
            <div class="map-placeholder">
                <span class="material-symbols-outlined">map</span>
                <p>No map location configuration available.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Content Area -->
    <main class="contact-wrapper">
        <div class="contact-grid">

            <!-- Left Side: Contact Information Cards -->
            <div class="contact-info-panel animate-fade-in">
                <h2>Contact Details</h2>
                <p class="intro-desc">
                    Give us a call or drop by anytime. We endeavor to answer all inquiries within 24 hours on business days. We will be happy to assist you.
                </p>
                
                <div class="info-cards-list">
                    
                    <div class="info-card">
                        <div class="info-card-icon">
                            <span class="material-symbols-outlined">location_on</span>
                        </div>
                        <div class="info-card-content">
                            <h4>Address</h4>
                            <p><?= htmlspecialchars($org_address ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-card-icon">
                            <span class="material-symbols-outlined">mail</span>
                        </div>
                        <div class="info-card-content">
                            <h4>Email</h4>
                            <p><?= htmlspecialchars($org_email ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-card-icon">
                            <span class="material-symbols-outlined">call</span>
                        </div>
                        <div class="info-card-content">
                            <h4>Contact Number</h4>
                            <p><strong>Globe:</strong> <?= htmlspecialchars($org_contact_number_globe ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                            <p><strong>Smart:</strong> <?= htmlspecialchars($org_contact_number_smart ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </div>

                </div>
            </div>
            
            <!-- Right Side: Interactive Inquiry Form -->
            <div class="contact-form-card animate-fade-in">
                <h3 class="form-title">Send Us a Message</h3>
                
                <form action="#" method="POST">
                    
                    <div class="form-group">
                        <label for="contact-name">Your Name</label>
                        <input type="text" id="contact-name" name="name" placeholder="Juan A. Dela Cruz" required>
                    </div>

                    <div class="form-group">
                        <label for="contact-email">Your Email</label>
                        <input type="email" id="contact-email" name="email" placeholder="sample@gmail.com" required>
                    </div>

                    <div class="form-group">
                        <label for="contact-message">Message</label>
                        <textarea id="contact-message" name="message" placeholder="Write your message here..." required></textarea>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span>Send Message</span>
                        <span class="material-symbols-outlined" style="font-size: 20px;">send</span>
                    </button>
                    
                </form>
            </div>

        </div>
    </main>

    <?php include("footer.php"); ?>

</body>
</html>