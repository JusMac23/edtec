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
        <script>
            (function () {
                var t = localStorage.getItem("theme");
                if (t === "dark" || (!t && window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
                    document.documentElement.setAttribute("data-theme", "dark");
                }
            })();
        </script>
        <style>
            :root { --ad-bg: #f8fafc; --ad-card: #ffffff; --ad-border: #e2e8f0; --ad-title: #0f172a; --ad-text: #64748b; --ad-icon-bg: #fef2f2; }
            html[data-theme="dark"] { color-scheme: dark; --ad-bg: #020617; --ad-card: #0f172a; --ad-border: rgba(255,255,255,0.1); --ad-title: #f8fafc; --ad-text: #94a3b8; --ad-icon-bg: rgba(239,68,68,0.15); }
        </style>
    </head>
    <body style="font-family: \'Poppins\', system-ui, -apple-system, sans-serif; background-color: var(--ad-bg); display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0;">
        <div style="background: var(--ad-card); padding: 40px; border-radius: 16px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.12), 0 8px 10px -6px rgba(0,0,0,0.08); max-width: 400px; width: 100%; text-align: center; border: 1px solid var(--ad-border);">
            
            <div style="margin-bottom: 20px;">
                <span class="material-symbols-outlined" style="font-size: 64px; color: #ef4444; background: var(--ad-icon-bg); padding: 16px; border-radius: 50%; display: inline-block;">
                    gpp_maybe
                </span>
            </div>

            <h1 style="color: var(--ad-title); font-size: 24px; font-weight: 600; margin: 0 0 10px 0;">Access Denied</h1>
            <p style="color: var(--ad-text); font-size: 15px; line-height: 1.6; margin: 0 0 28px 0;">
                This is a restricted page. You have no authority to access this page.
            </p>
            
            <a href="../index.php" style="display: block; padding: 12px 24px; background-color: #4f46e5; color: white; text-decoration: none; border-radius: 8px; font-weight: 500; font-size: 15px; transition: background 0.2s ease; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.28);">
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
