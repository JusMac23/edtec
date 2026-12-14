<?php

// This fixes the nested relative path bugs inside auth.php and db.php automatically!
chdir(dirname(__DIR__));

// 1. Authenticate and initialize database connections
require_once './auth/auth.php';

// Strict Security Fence: Block guests AND non-admins
if (!isset($userId) || !$userId || ($currentUser['role'] ?? '') !== 'administrator') {
    
    http_response_code(403); // Forbidden
    
    // Render a clean structural warning screen immediately
    die('
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Access Denied</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../public/assets/css/tailwind-site.css">
        <script>
            (function () {
                var t = localStorage.getItem("theme");
                if (t === "dark" || (!t && window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
                    document.documentElement.setAttribute("data-theme", "dark");
                }
            })();
        </script>
    </head>
    <body class="font-display bg-slate-50 dark:bg-slate-950 flex items-center justify-center min-h-screen m-0">
        <div class="bg-white dark:bg-slate-900 p-10 rounded-2xl shadow-[0_10px_25px_-5px_rgba(0,0,0,0.12),0_8px_10px_-6px_rgba(0,0,0,0.08)] max-w-[400px] w-full text-center border border-slate-200 dark:border-white/10">
            
            <div class="mb-5">
                <span class="material-symbols-outlined text-[64px] text-red-500 bg-red-50 dark:bg-red-500/15 p-4 rounded-full inline-block">
                    gpp_maybe
                </span>
            </div>

            <h1 class="text-slate-900 dark:text-slate-50 text-2xl font-semibold mt-0 mb-2.5">Access Denied</h1>
            <p class="text-slate-500 dark:text-slate-400 text-[15px] leading-[1.6] mt-0 mb-7">
                This is a restricted page. You have no authority to access this page.
            </p>
            
            <a href="../index.php" class="block py-3 px-6 bg-indigo-600 hover:bg-indigo-700 text-white no-underline rounded-lg font-medium text-[15px] transition-colors duration-200 ease-in-out shadow-[0_4px_6px_-1px_rgba(79,70,229,0.28)]">
                Return to Safety
            </a>
        </div>
    </body>
    </html>
    ');
}

// Ensure database connection instance is mapped
$db = $pdo ?? $conn ?? null;

// ==========================================
// CENTRAL CONTROLLER ENGINE BASE STATE
// ==========================================
$messageSuccess = '';
$messageError = '';
$modalSuccess = '';
$modalError = '';
$error = '';
$success = '';

define('EDTEC_ADMIN_CONTROLLER', true);

require_once __DIR__ . '/controllers/helpers.php';
require_once __DIR__ . '/controllers/articles.php';
require_once __DIR__ . '/controllers/about.php';
require_once __DIR__ . '/controllers/courses.php';
require_once __DIR__ . '/controllers/officers.php';
require_once __DIR__ . '/controllers/administrative-rules.php';
require_once __DIR__ . '/controllers/contact.php';
require_once __DIR__ . '/controllers/footer.php';
require_once __DIR__ . '/controllers/users.php';
require_once __DIR__ . '/controllers/enrollments.php';

?>
