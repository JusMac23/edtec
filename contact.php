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
    <link rel="stylesheet" href="./public/assets/css/tailwind-site.css">
    <script src="./js/effects.js" defer></script>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 font-sans m-0 min-h-screen flex flex-col transition-colors duration-300 ease-in-out">

    <?php include("header.php"); ?>

    <!-- Hero Banner -->
    <section class="hero-banner w-full pt-14 px-6 pb-10 bg-linear-to-b from-white to-slate-50 dark:from-slate-900 dark:to-slate-950 border-b border-slate-200/80 dark:border-white/8 text-center box-border max-[768px]:pt-10 max-[768px]:px-4 max-[768px]:pb-6">
        <div class="hero-banner-content max-w-[900px] mx-auto">
            <span class="text-amber-500 dark:text-amber-400 text-[0.85rem] font-extrabold tracking-[0.12em] uppercase block mb-2">// GET IN TOUCH</span>
            <h1 class="text-[clamp(2rem,4vw,3rem)] font-extrabold tracking-[-0.025em] text-slate-900 dark:text-slate-50 mt-0 mb-4 leading-[1.2]">Contact Us</h1>
            <p class="text-[1.1rem] text-slate-500 dark:text-slate-400 m-0 leading-[1.6]">Have questions, inquiries, or need administrative assistance? Reach out to our team today.</p>
        </div>
    </section>

    <!-- Embedded Google Map -->
    <div class="w-full h-[420px] border-b border-slate-200/80 dark:border-white/8 bg-white dark:bg-slate-900 overflow-hidden relative max-[1024px]:h-[350px] max-[768px]:h-[280px]">
        <?php if ($org_address !== "No address listed"): ?>
            <iframe 
                class="w-full h-full border-0 contrast-[1.02] opacity-95"
                loading="lazy" 
                allowfullscreen 
                referrerpolicy="no-referrer-when-downgrade" 
                src="https://maps.google.com/maps?q=<?= urlencode($org_address) ?>&t=&z=15&ie=UTF8&iwloc=&output=embed">
            </iframe>
        <?php else: ?>
            <div class="flex items-center justify-center h-full text-slate-500 dark:text-slate-400 font-medium gap-2">
                <span class="material-symbols-outlined">map</span>
                <p>No map location configuration available.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Content Area -->
    <main class="flex-1 max-w-7xl w-full mx-auto pt-14 px-6 pb-20 box-border max-[768px]:pt-8 max-[768px]:px-4 max-[768px]:pb-12">
        <div class="grid grid-cols-[1fr_1.1fr] gap-12 items-start max-[1024px]:grid-cols-1">

            <!-- Left Side: Contact Information Cards -->
            <div class="animate-fade-in">
                <h2 class="text-[clamp(1.75rem,3vw,2.25rem)] font-extrabold mt-0 mb-4 tracking-[-0.02em] text-slate-900 dark:text-slate-50">Contact Details</h2>
                <p class="text-slate-500 dark:text-slate-400 mb-10 leading-[1.65] text-[1.05rem]">
                    Give us a call or drop by anytime. We endeavor to answer all inquiries within 24 hours on business days. We will be happy to assist you.
                </p>
                
                <?php
                    $infoCardClasses = "info-card flex items-start gap-5 p-5 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-white/8 rounded-2xl shadow-[0_4px_6px_-1px_rgba(0,0,0,0.05),0_2px_4px_-2px_rgba(0,0,0,0.05)] dark:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.3)] transition-[transform,box-shadow] duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-[0_10px_25px_-5px_rgba(15,23,42,0.08)] dark:hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.4)]";
                    $infoIconClasses = "info-card-icon bg-indigo-600/8 dark:bg-indigo-500/15 border border-indigo-600/20 dark:border-indigo-500/30 text-indigo-600 dark:text-indigo-500 w-12 h-12 rounded-xl flex items-center justify-center shrink-0 [&>.material-symbols-outlined]:text-2xl";
                    $infoTitleClasses = "mt-0 mb-1 font-bold text-base text-slate-900 dark:text-slate-50";
                    $infoDescClasses = "m-0 text-slate-500 dark:text-slate-400 text-[0.95rem] leading-normal";
                ?>
                <div class="flex flex-col gap-6">
                    
                    <div class="<?= $infoCardClasses ?>">
                        <div class="<?= $infoIconClasses ?>">
                            <span class="material-symbols-outlined">location_on</span>
                        </div>
                        <div>
                            <h4 class="<?= $infoTitleClasses ?>">Address</h4>
                            <p class="<?= $infoDescClasses ?>"><?= htmlspecialchars($org_address ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </div>

                    <div class="<?= $infoCardClasses ?>">
                        <div class="<?= $infoIconClasses ?>">
                            <span class="material-symbols-outlined">mail</span>
                        </div>
                        <div>
                            <h4 class="<?= $infoTitleClasses ?>">Email</h4>
                            <p class="<?= $infoDescClasses ?>"><?= htmlspecialchars($org_email ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </div>

                    <div class="<?= $infoCardClasses ?>">
                        <div class="<?= $infoIconClasses ?>">
                            <span class="material-symbols-outlined">call</span>
                        </div>
                        <div>
                            <h4 class="<?= $infoTitleClasses ?>">Contact Number</h4>
                            <p class="<?= $infoDescClasses ?>"><strong>Globe:</strong> <?= htmlspecialchars($org_contact_number_globe ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                            <p class="<?= $infoDescClasses ?>"><strong>Smart:</strong> <?= htmlspecialchars($org_contact_number_smart ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </div>

                </div>
            </div>
            
            <!-- Right Side: Interactive Inquiry Form -->
            <div class="contact-form-card animate-fade-in bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-white/8 p-10 rounded-[20px] shadow-[0_4px_6px_-1px_rgba(0,0,0,0.05),0_2px_4px_-2px_rgba(0,0,0,0.05)] dark:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.3)] relative overflow-hidden before:content-[''] before:absolute before:top-0 before:left-0 before:right-0 before:h-1 before:bg-linear-to-r before:from-indigo-600 before:to-amber-500 dark:before:from-indigo-500 dark:before:to-amber-400 max-[768px]:py-7 max-[768px]:px-5">
                <h3 class="text-2xl font-extrabold text-slate-900 dark:text-slate-50 mt-0 mb-6 tracking-[-0.01em]">Send Us a Message</h3>
                
                <?php
                    $contactFieldGroup = "mb-6 flex flex-col gap-2";
                    $contactLabel = "text-sm font-semibold text-slate-900 dark:text-slate-50";
                    $contactControl = "font-inherit w-full py-3 px-4 box-border border border-slate-300 dark:border-white/15 bg-white dark:bg-slate-800 rounded-xl text-[0.95rem] text-slate-900 dark:text-slate-50 transition-[border-color,box-shadow,background-color] duration-200 ease-in-out placeholder:text-slate-500 dark:placeholder:text-slate-400 placeholder:opacity-75 focus:outline-none focus:border-indigo-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_4px_rgba(79,70,229,0.25)] dark:focus:shadow-[0_0_0_4px_rgba(99,102,241,0.35)]";
                ?>
                <form action="#" method="POST">
                    
                    <div class="<?= $contactFieldGroup ?>">
                        <label for="contact-name" class="<?= $contactLabel ?>">Your Name</label>
                        <input type="text" id="contact-name" name="name" class="<?= $contactControl ?>" placeholder="Juan A. Dela Cruz" required>
                    </div>

                    <div class="<?= $contactFieldGroup ?>">
                        <label for="contact-email" class="<?= $contactLabel ?>">Your Email</label>
                        <input type="email" id="contact-email" name="email" class="<?= $contactControl ?>" placeholder="sample@gmail.com" required>
                    </div>

                    <div class="<?= $contactFieldGroup ?>">
                        <label for="contact-message" class="<?= $contactLabel ?>">Message</label>
                        <textarea id="contact-message" name="message" class="<?= $contactControl ?> min-h-[140px] resize-y" placeholder="Write your message here..." required></textarea>
                    </div>

                    <button type="submit" class="w-full h-12 bg-indigo-600 dark:bg-indigo-500 text-white border-0 rounded-xl font-inherit font-semibold text-base cursor-pointer inline-flex items-center justify-center gap-2 transition-[background-color,transform,box-shadow] duration-200 ease-in-out shadow-[0_4px_12px_rgba(79,70,229,0.25)] hover:bg-indigo-700 dark:hover:bg-indigo-400 hover:-translate-y-px hover:shadow-[0_6px_16px_rgba(79,70,229,0.35)] active:translate-y-0">
                        <span>Send Message</span>
                        <span class="material-symbols-outlined text-[20px]">send</span>
                    </button>
                    
                </form>
            </div>

        </div>
    </main>

    <?php include("footer.php"); ?>

</body>
</html>
