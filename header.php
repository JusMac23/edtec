<?php 

    // Authenticate and initialize safe database configurations
    require_once __DIR__ . '/auth/auth.php';

    // State Tracking logic setup
    $isDashboard = (basename($_SERVER['PHP_SELF']) === 'dashboard.php');
    $pathPrefix = $isDashboard ? '../' : '';
    $adminPrefix = $isDashboard ? '' : 'admin/';

    $org_email = "edtec2025@gmail.com";

    try {
        // Query contact profile email safely
        $stmt = $pdo->query("SELECT org_email FROM cms_contact_page ORDER BY org_id ASC LIMIT 1");
        $profile = $stmt ? $stmt->fetch() : false;

        if ($profile && !empty($profile['org_email'])) {
            $org_email = $profile['org_email'];
        }
    } catch (\PDOException $e) {
        // Log query errors safely behind the scenes
        error_log("Contact Page DB Fetch Error: " . $e->getMessage());
    }

    $headerSocialLinks = [
        'facebook'  => 'https://facebook.com/',
        'youtube'   => 'https://youtube.com/',
        'instagram' => 'https://instagram.com/',
        'twitter'   => 'https://twitter.com/',
    ];
    $headerFooterJsonPath = __DIR__ . '/uploads/footer_content.json';
    if (is_file($headerFooterJsonPath)) {
        $headerFooterJson = json_decode((string) file_get_contents($headerFooterJsonPath), true);
        if (is_array($headerFooterJson) && !empty($headerFooterJson['socials']) && is_array($headerFooterJson['socials'])) {
            foreach ($headerSocialLinks as $platform => $defaultSocialUrl) {
                $candidateUrl = trim((string) ($headerFooterJson['socials'][$platform] ?? ''));
                if ($candidateUrl !== '' && $candidateUrl !== '#') {
                    if (!preg_match('#^https?://#i', $candidateUrl)) {
                        $candidateUrl = 'https://' . ltrim($candidateUrl, '/');
                    }
                    if (filter_var($candidateUrl, FILTER_VALIDATE_URL)) {
                        $headerSocialLinks[$platform] = $candidateUrl;
                    }
                }
            }
        }
    }

    if (isset($userId) && $userId && empty($_SESSION['csrf_account_password'])) {
        try {
            $_SESSION['csrf_account_password'] = bin2hex(random_bytes(32));
        } catch (\Throwable $e) {
            $_SESSION['csrf_account_password'] = hash('sha256', uniqid((string) $userId, true));
        }
    }
?>

<div id="edtecPageTransition" class="edtec-page-transition" aria-hidden="true">
    <div class="edtec-transition-layer edtec-transition-accent"></div>
    <div class="edtec-transition-layer edtec-transition-primary">
        <div class="edtec-transition-brand">
            <div class="edtec-transition-mark"><span class="edtec-transition-dot"></span>EDTEC</div>
            <div class="edtec-transition-label">ACADEMY</div>
            <div class="edtec-transition-bar"></div>
        </div>
    </div>
</div>

<style>
    /* Theme Variables (Light & Dark Engine) */
    :root { --theme-accent: #0f172a; --theme-highlight: #f59e0b; --theme-highlight-glow: rgba(245, 158, 11, 0.25); --theme-highlight-subtle: rgba(245, 158, 11, 0.1); --topbar-bg: #ea580c; --topbar-text: #ffffff; --topbar-text-hover: #ffedd5; --topbar-btn-bg-hover: rgba(255, 255, 255, 0.15); --header-bg: rgba(15, 23, 42, 0.95); --header-text: #f8fafc; --header-overlay: rgba(255, 255, 255, 0.05); --dropdown-bg: rgba(15, 23, 42, 0.98); --dropdown-text: #f1f5f9; --dropdown-text-muted: #94a3b8; --dropdown-divider: rgba(255, 255, 255, 0.08); --mobile-dropdown-bg: rgba(255, 255, 255, 0.03); --shadow-primary: rgba(0, 0, 0, 0.1); --shadow-secondary: rgba(0, 0, 0, 0.05); --shadow-hover: rgba(0, 0, 0, 0.15); --glass-border: rgba(255, 255, 255, 0.1); --danger-color: #ef4444; --danger-hover: #dc2626; --danger-bg: rgba(239, 68, 68, 0.1); --radius-sm: 6px; --radius-md: 12px; --radius-lg: 20px; }
    [data-theme="dark"] { --theme-accent: #020617; --theme-highlight: #fbbf24; --theme-highlight-glow: rgba(251, 191, 36, 0.24); --theme-highlight-subtle: rgba(251, 191, 36, 0.12); --topbar-bg: #9a3412; --topbar-text: #f1f5f9; --topbar-text-hover: #ffffff; --topbar-btn-bg-hover: rgba(255, 255, 255, 0.12); --header-bg: rgba(2, 6, 23, 0.95); --header-text: #f8fafc; --header-overlay: rgba(255, 255, 255, 0.06); --dropdown-bg: rgba(2, 6, 23, 0.98); --dropdown-text: #f8fafc; --dropdown-text-muted: #94a3b8; --dropdown-divider: rgba(255, 255, 255, 0.08); --mobile-dropdown-bg: rgba(255, 255, 255, 0.03); --shadow-primary: rgba(0, 0, 0, 0.45); --shadow-secondary: rgba(0, 0, 0, 0.35); --shadow-hover: rgba(0, 0, 0, 0.55); --danger-color: #f87171; --danger-hover: #ef4444; --danger-bg: rgba(239, 68, 68, 0.15); --glass-border: rgba(255, 255, 255, 0.08); }

    /* Base Reset */
    * { box-sizing: border-box; }
    body { margin: 0; padding: 0; overflow-x: hidden; font-family: 'Inter', system-ui, -apple-system, sans-serif; }

    /* Prevent all SVG icons from collapsing inside Flexbox containers */
    svg { flex-shrink: 0; }

    /* Layout Containers */
    .container { max-width: 1280px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; width: 100%; height: 100%; }

    /* ========================================== Header Container ========================================== */
    header { background-color: var(--header-bg); position: sticky; top: 0; z-index: 1000; box-shadow: 0 4px 20px -2px var(--shadow-primary); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); display: flex; flex-direction: column; width: 100%; transition: background-color 0.3s ease, border-color 0.3s ease; border-bottom: 1px solid var(--glass-border); }

    /* ========================================== TOP UTILITY NAVBAR ========================================== */
    .navbar-top { height: 42px; width: 100%; padding: 0 1.5rem; background-color: var(--topbar-bg); border-bottom: 1px solid rgba(0,0,0,0.1); transition: background-color 0.3s ease; }
    .navbar-top .container { min-width: 0; }

    .nav-left { min-width: 0; flex-shrink: 0; display: flex; align-items: center; }

    /* Left Nav / Email Styling */
    .email-link { display: flex; align-items: center; gap: 8px; text-decoration: none; color: var(--topbar-text); font-size: 0.8125rem; font-weight: 500; opacity: 0.9; transition: all 0.25s ease; flex-shrink: 0; }
    .email-link:hover { opacity: 1; color: var(--topbar-text-hover); transform: translateX(2px); }
    .email-icon { width: 16px; height: 16px; min-width: 16px; min-height: 16px; flex-shrink: 0; display: block; }

    /* Right Nav Links Structure */
    .nav-links { display: flex; align-items: center; gap: 0.5rem; height: 100%; min-width: 0; flex-shrink: 0; }
    .social-icons { display: flex; gap: 4px; margin-right: 12px; align-items: center; position: relative; flex-shrink: 0; }
    .social-icons::after { content: ''; position: absolute; right: -8px; top: 20%; height: 60%; width: 1px; background: rgba(255,255,255,0.2); }

    /* Compact Reusable System Action Icons */
    .navbar-top .icon-btn { background: transparent; border: none; color: var(--topbar-text); cursor: pointer; padding: 0; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; width: 30px; height: 30px; transition: all 0.2s ease; opacity: 0.85; flex-shrink: 0; }
    .navbar-top .icon-btn:hover { background-color: var(--topbar-btn-bg-hover); color: var(--topbar-text-hover); opacity: 1; transform: translateY(-1px); }
    .navbar-top .icon-btn svg { width: 16px; height: 16px; min-width: 16px; min-height: 16px; flex-shrink: 0; display: block; }

    /* Theme Toggle Icon Visibility */
    .navbar-top .theme-toggle-btn .sun-icon, .navbar-top .theme-toggle-btn .moon-icon { display: none !important; }
    html:not([data-theme="dark"]) .navbar-top .theme-toggle-btn .moon-icon { display: block !important; }
    html[data-theme="dark"] .navbar-top .theme-toggle-btn .sun-icon { display: block !important; }

    /* Admin & Status utility buttons for Top Bar */
    .admin-link-btn, .status-link-btn { display: inline-flex; align-items: center; gap: 0.4rem; background: rgba(255, 255, 255, 0.16); color: #ffffff; text-decoration: none; padding: 0.35rem 0.85rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; transition: all 0.25s ease; border: 1px solid rgba(255,255,255,0.18); backdrop-filter: blur(4px); flex-shrink: 0; white-space: nowrap; }
    .admin-link-btn:hover, .status-link-btn:hover, .status-link-btn.active { background-color: #ffffff; color: var(--topbar-bg); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
    .admin-link-btn svg, .status-link-btn svg { width: 14px; height: 14px; min-width: 14px; min-height: 14px; flex-shrink: 0; display: block; }
    .status-link-text-short, .status-link-text-compact { display: none; }

    /* Account Management Layout */
    .account-menu { position: relative; display: flex; align-items: center; height: 100%; margin-left: 0.5rem; flex-shrink: 0; }
    .avatar-btn { background: none; border: 2px solid rgba(255,255,255,0.4); cursor: pointer; border-radius: 50%; width: 32px; height: 32px; overflow: hidden; display: flex; align-items: center; justify-content: center; padding: 0; transition: all 0.2s ease; flex-shrink: 0; }
    .avatar-btn:focus, .avatar-btn:hover { border-color: #ffffff; transform: scale(1.05); box-shadow: 0 0 0 4px rgba(255,255,255,0.1); }
    .avatar-img { width: 100%; height: 100%; object-fit: cover; }
    .avatar-fallback { width: 100%; height: 100%; background: linear-gradient(135deg, var(--theme-highlight), #d97706); color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem; letter-spacing: 0.5px; }

    /* Dropdown Window Components */
    .account-dropdown { position: absolute; top: calc(100% + 10px); right: 0; background-color: var(--dropdown-bg); border: 1px solid var(--glass-border); border-radius: var(--radius-md); width: 280px; padding: 1.25rem; box-shadow: 0 20px 40px -10px var(--shadow-primary); display: flex; flex-direction: column; opacity: 0; visibility: hidden; transform: translateY(-10px) scale(0.98); transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); z-index: 200; transform-origin: top right; backdrop-filter: blur(16px); }
    .account-dropdown.active { opacity: 1; visibility: visible; transform: translateY(0) scale(1); }
    .dropdown-header { padding-bottom: 0.5rem; color: var(--dropdown-text); }
    .user-name { font-weight: 700; font-size: 1rem; color: var(--dropdown-text); line-height: 1.2; margin: 0 0 0.25rem 0; }
    .user-email { font-size: 0.8rem; color: var(--dropdown-text-muted); word-break: break-all; margin-bottom: 0.75rem; margin-top: 0; opacity: 0.9; }
    .user-badge { display: inline-flex; align-items: center; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; background: var(--theme-highlight-subtle); color: var(--theme-highlight); padding: 0.3rem 0.7rem; border-radius: 20px; }
    .dropdown-divider { border: 0; border-top: 1px solid var(--dropdown-divider); margin: 1rem 0; }
    .dropdown-item { width: 100%; background: transparent; border: none; font-family: inherit; text-align: left; cursor: pointer; display: flex; align-items: center; gap: 0.75rem; padding: 0.6rem 0.85rem; border-radius: var(--radius-sm); text-decoration: none; font-size: 0.9rem; color: var(--dropdown-text); font-weight: 500; transition: all 0.2s ease; box-sizing: border-box; }
    .dropdown-item svg { width: 18px; height: 18px; min-width: 18px; min-height: 18px; opacity: 0.7; flex-shrink: 0; transition: opacity 0.2s ease; display: block; }
    .dropdown-item:hover { background-color: var(--header-overlay); color: var(--theme-highlight); }
    .dropdown-item:hover svg { opacity: 1; }
    .logout-link { color: var(--danger-color); }
    .logout-link:hover { background-color: var(--danger-bg); color: var(--danger-hover); }

    /* Account Reset Password Modal */
    .account-pwd-modal-overlay { position: fixed; inset: 0; background: rgba(2, 6, 23, 0.68); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; padding: 1.25rem; z-index: 100000; opacity: 0; visibility: hidden; transition: opacity 0.25s ease, visibility 0.25s ease; }
    .account-pwd-modal-overlay.active { opacity: 1; visibility: visible; }
    .account-pwd-modal-card { width: 100%; max-width: 460px; background: #ffffff; color: #0f172a; border: 1px solid #e2e8f0; border-radius: 18px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.28); overflow: hidden; transform: translateY(18px) scale(0.97); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    .account-pwd-modal-overlay.active .account-pwd-modal-card { transform: translateY(0) scale(1); }
    html[data-theme="dark"] .account-pwd-modal-card { background: #0f172a; color: #f8fafc; border-color: rgba(255, 255, 255, 0.1); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.65); }
    .account-pwd-modal-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; padding: 1.25rem 1.5rem; border-bottom: 1px solid #e2e8f0; }
    html[data-theme="dark"] .account-pwd-modal-header { border-bottom-color: rgba(255, 255, 255, 0.08); }
    .account-pwd-title-wrap { display: flex; align-items: center; gap: 0.75rem; }
    .account-pwd-icon { width: 40px; height: 40px; border-radius: 10px; background: rgba(79, 70, 229, 0.1); color: #4f46e5; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    html[data-theme="dark"] .account-pwd-icon { background: rgba(99, 102, 241, 0.18); color: #a5b4fc; }
    .account-pwd-icon svg { width: 20px; height: 20px; }
    .account-pwd-title-wrap h3 { margin: 0; font-size: 1.05rem; font-weight: 700; color: inherit; line-height: 1.25; }
    .account-pwd-title-wrap p { margin: 0.2rem 0 0; font-size: 0.8rem; color: #64748b; word-break: break-all; }
    html[data-theme="dark"] .account-pwd-title-wrap p { color: #94a3b8; }
    .account-pwd-close-btn { background: transparent; border: none; color: #64748b; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s ease; flex-shrink: 0; }
    .account-pwd-close-btn:hover { background: rgba(148, 163, 184, 0.15); color: inherit; }
    .account-pwd-form { padding: 1.35rem 1.5rem 1.5rem; display: flex; flex-direction: column; gap: 1rem; }
    .account-pwd-alert { display: none; padding: 0.75rem 0.9rem; border-radius: 10px; font-size: 0.85rem; font-weight: 500; line-height: 1.45; }
    .account-pwd-alert.is-visible { display: block; }
    .account-pwd-alert.is-error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
    html[data-theme="dark"] .account-pwd-alert.is-error { background: rgba(239, 68, 68, 0.14); color: #fca5a5; border-color: rgba(239, 68, 68, 0.3); }
    .account-pwd-alert.is-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
    html[data-theme="dark"] .account-pwd-alert.is-success { background: rgba(34, 197, 94, 0.14); color: #86efac; border-color: rgba(34, 197, 94, 0.3); }
    .account-pwd-field { display: flex; flex-direction: column; gap: 0.4rem; }
    .account-pwd-field label { font-size: 0.825rem; font-weight: 600; color: inherit; }
    .account-pwd-input-wrap { position: relative; display: flex; align-items: center; }
    .account-pwd-input-wrap input { width: 100%; padding: 0.65rem 2.65rem 0.65rem 0.85rem; border: 1px solid #cbd5e1; border-radius: 10px; background: #ffffff; color: #0f172a; font-family: inherit; font-size: 0.875rem; outline: none; transition: border-color 0.2s ease, box-shadow 0.2s ease; box-sizing: border-box; }
    .account-pwd-input-wrap input:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.18); }
    html[data-theme="dark"] .account-pwd-input-wrap input { background: #020617; color: #f8fafc; border-color: rgba(255, 255, 255, 0.14); }
    html[data-theme="dark"] .account-pwd-input-wrap input:focus { border-color: #818cf8; box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.22); }
    .account-pwd-eye { position: absolute; right: 0.55rem; background: transparent; border: none; color: #64748b; width: 30px; height: 30px; border-radius: 6px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: color 0.2s ease, background-color 0.2s ease; padding: 0; }
    .account-pwd-eye:hover { color: #4f46e5; background: rgba(79, 70, 229, 0.1); }
    html[data-theme="dark"] .account-pwd-eye { color: #94a3b8; }
    html[data-theme="dark"] .account-pwd-eye:hover { color: #a5b4fc; background: rgba(129, 140, 248, 0.16); }
    .account-pwd-eye svg { width: 17px; height: 17px; }
    .account-pwd-eye .eye-hide { display: none; }
    .account-pwd-eye.revealed .eye-show { display: none; }
    .account-pwd-eye.revealed .eye-hide { display: block; }
    .account-pwd-hint { font-size: 0.75rem; color: #64748b; margin-top: 0.1rem; }
    html[data-theme="dark"] .account-pwd-hint { color: #94a3b8; }
    .account-pwd-footer { display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 0.35rem; padding-top: 1rem; border-top: 1px solid #e2e8f0; }
    html[data-theme="dark"] .account-pwd-footer { border-top-color: rgba(255, 255, 255, 0.08); }
    .account-pwd-cancel { padding: 0.6rem 1rem; border: 1px solid #cbd5e1; background: transparent; color: #475569; border-radius: 10px; font-family: inherit; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.2s ease; }
    .account-pwd-cancel:hover { background: #f1f5f9; color: #0f172a; }
    html[data-theme="dark"] .account-pwd-cancel { border-color: rgba(255, 255, 255, 0.14); color: #cbd5e1; }
    html[data-theme="dark"] .account-pwd-cancel:hover { background: #1e293b; color: #f8fafc; }
    .account-pwd-submit { padding: 0.6rem 1.2rem; border: none; background: linear-gradient(135deg, #4f46e5, #6366f1); color: #ffffff; border-radius: 10px; font-family: inherit; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.2s ease; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.28); }
    .account-pwd-submit:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(79, 70, 229, 0.38); }
    .account-pwd-submit:disabled { opacity: 0.65; cursor: not-allowed; }

    /* ========================================== MAIN NAVBAR BELOW ========================================== */
    .navbar-below { min-height: 92px; height: auto; width: 100%; padding: 0.75rem 1.5rem; }
    .navbar-below .container { gap: 1.25rem; }
    .menu-toggle { display: none !important; width: 40px; height: 40px; color: var(--header-text); background: transparent; border: 1px solid var(--glass-border); border-radius: var(--radius-sm); cursor: pointer; transition: all 0.2s ease; align-items: center; justify-content: center; flex-shrink: 0; }
    .menu-toggle:hover { background-color: var(--header-overlay); color: var(--theme-highlight); }
    .menu-toggle svg { width: 24px; height: 24px; min-width: 24px; min-height: 24px; flex-shrink: 0; display: block; }

    /* Locked Left-Logo / Right-Details Horizontal Layout with Vertically Centered Left-Aligned Details */
    .logo { color: var(--header-text); text-decoration: none; display: inline-flex; flex-direction: row; align-items: center; justify-content: flex-start; gap: 0.9rem; min-width: 0; flex: 1 1 auto; max-width: 580px; transition: all 0.3s ease; }
    .logo:hover .logo-company-name { color: var(--theme-highlight); text-shadow: 0 0 20px var(--theme-highlight-glow); }
    .logo-img { order: 1; width: 68px; height: 68px; object-fit: contain; background: #ffffff; border-radius: 12px; padding: 4px; border: 1px solid rgba(255, 255, 255, 0.25); box-shadow: 0 4px 14px rgba(0, 0, 0, 0.24); flex-shrink: 0; transition: transform 0.25s ease, box-shadow 0.25s ease; }
    .logo:hover .logo-img { transform: scale(1.04); box-shadow: 0 6px 18px var(--theme-highlight-glow); }
    .logo-brand-text { order: 2; display: flex; flex-direction: column; align-items: flex-start; justify-content: center; text-align: left; gap: 0.28rem; min-width: 0; flex: 1 1 auto; }
    .logo-company-name { width: 100%; text-align: left; font-size: 1.12rem; font-weight: 800; line-height: 1.25; letter-spacing: -0.015em; color: var(--header-text); transition: color 0.25s ease, text-shadow 0.25s ease; }
    .logo-sec-reg { width: 100%; display: inline-flex; align-items: center; justify-content: flex-start; text-align: left; gap: 0.38rem; font-size: 0.85rem; font-weight: 600; color: var(--theme-highlight); letter-spacing: 0.01em; line-height: 1.25; opacity: 0.95; }
    .logo-sec-reg svg { width: 16px; height: 16px; min-width: 16px; flex-shrink: 0; }

    .nav-menu { display: flex; align-items: center; height: 100%; gap: 0.25rem; flex-shrink: 0; }
    .nav-item { color: var(--header-text); text-decoration: none; font-size: 0.9rem; font-weight: 500; position: relative; padding: 0.55rem 0.85rem; border-radius: var(--radius-md); display: flex; align-items: center; white-space: nowrap; transition: all 0.3s ease; }
    .nav-item:hover, .nav-item.active { color: var(--theme-highlight); background-color: var(--header-overlay); }
    .nav-item::before { content: ''; position: absolute; bottom: 6px; left: 50%; width: 0; height: 3px; background: var(--theme-highlight); border-radius: 4px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); transform: translateX(-50%); opacity: 0; }
    .nav-item.active::before, .nav-item:hover::before { width: calc(100% - 1.7rem); opacity: 1; }

    /* ========================================== COURSES DROPDOWN ENGINE ========================================== */
    .nav-item.dropdown { padding: 0; cursor: pointer; }
    .nav-item.dropdown > span, .nav-item.dropdown > a.nav-dropdown-trigger { display: flex; align-items: center; gap: 6px; padding: 0.55rem 0.85rem; height: 100%; width: 100%; border-radius: var(--radius-md); transition: background-color 0.3s ease; color: inherit; text-decoration: none; white-space: nowrap; }
    .nav-item.dropdown:hover > span, .nav-item.dropdown:hover > a.nav-dropdown-trigger { background-color: var(--header-overlay); color: var(--theme-highlight); }
    .nav-item.dropdown > span::after, .nav-item.dropdown > a.nav-dropdown-trigger::after { content: ''; display: inline-block; width: 6px; height: 6px; border-right: 2px solid currentColor; border-bottom: 2px solid currentColor; transform: rotate(45deg); margin-top: -3px; margin-left: 4px; transition: transform 0.3s ease; }
    .nav-item.dropdown:hover > span::after, .nav-item.dropdown:hover > a.nav-dropdown-trigger::after { transform: rotate(-135deg); margin-top: 3px; }
    .nav-item.dropdown ul { position: absolute; top: calc(100% + 12px); left: 0; background-color: var(--dropdown-bg); border: 1px solid var(--glass-border); border-radius: var(--radius-md); min-width: 260px; list-style: none; padding: 0.75rem; margin: 0; box-shadow: 0 20px 40px -10px var(--shadow-primary); opacity: 0; visibility: hidden; transform: translateY(10px) scale(0.98); transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); z-index: 200; display: flex; flex-direction: column; gap: 6px; backdrop-filter: blur(16px); }
    .nav-item.dropdown:hover ul { opacity: 1; visibility: visible; transform: translateY(0) scale(1); }
    .nav-item.dropdown ul li { width: 100%; }
    .nav-item.dropdown ul li a { display: flex; align-items: center; padding: 0.75rem 1rem; color: var(--dropdown-text); text-decoration: none; font-size: 0.9rem; font-weight: 500; border-radius: var(--radius-sm); transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
    .nav-item.dropdown ul li a:hover { background-color: var(--header-overlay); color: var(--theme-highlight); transform: translateX(4px); }
    .slash { display: inline-block; color: var(--theme-highlight); margin-right: 8px; font-weight: 700; opacity: 0.6; transition: all 0.2s ease; }
    .nav-item.dropdown ul li a:hover .slash { opacity: 1; transform: scale(1.1); }
    .register-index-btn, .back-index-btn { display: inline-flex; align-items: center; margin-left: 0.5rem; background: var(--topbar-bg); color: #ffffff; text-decoration: none; padding: 0.55rem 1.2rem; border-radius: 30px; font-size: 0.875rem; font-weight: 600; white-space: nowrap; box-shadow: 0 4px 14px var(--theme-highlight-glow); transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); flex-shrink: 0; }
    .register-index-btn:hover, .back-index-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px var(--theme-highlight-glow); background: #ffffff; color: var(--topbar-bg); }
    .back-index-btn svg { margin-right: 0.5rem; flex-shrink: 0; width: 18px; height: 18px; min-width: 18px; min-height: 18px; display: block; }

    /* ========================================== RESPONSIVE MEDIA QUERIES ========================================== */
    @media screen and (max-width: 1080px) {
        .navbar-below { padding: 0.65rem 1.25rem; min-height: 82px; }
        .navbar-below .container { justify-content: flex-start; gap: 0.8rem; }
        .menu-toggle { display: flex !important; }
        .logo { flex-direction: row; align-items: center; justify-content: flex-start; margin: 0; padding-right: 0; max-width: none; gap: 0.75rem; }
        .logo-img { order: 1; width: 58px; height: 58px; border-radius: 11px; }
        .logo-brand-text { order: 2; align-items: flex-start; justify-content: center; text-align: left; gap: 0.22rem; }
        .logo-company-name { font-size: clamp(0.92rem, 2.4vw, 1.06rem); }
        .logo-sec-reg { font-size: clamp(0.74rem, 1.8vw, 0.82rem); }
        .logo-sec-reg svg { width: 15px; height: 15px; min-width: 15px; }
        .nav-menu { position: absolute; top: 100%; left: 0; width: 100%; height: auto; background-color: var(--dropdown-bg); border-top: 1px solid var(--glass-border); border-bottom: 1px solid var(--glass-border); flex-direction: column; align-items: stretch; opacity: 0; visibility: hidden; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); z-index: 90; padding: 1rem; box-shadow: 0 20px 40px -10px var(--shadow-primary); gap: 0.5rem; backdrop-filter: blur(16px); }
        .nav-menu.active { opacity: 1; visibility: visible; transform: translateY(0); }
        .nav-item { height: 48px; padding: 0 1.25rem; width: 100%; border-radius: var(--radius-sm); font-size: 1rem; justify-content: flex-start; }
        .nav-item:hover, .nav-item.active { background-color: var(--header-overlay); padding-left: 1.5rem; }
        .nav-item::before { display: none; }
        .nav-item.dropdown { height: auto !important; padding: 0 !important; flex-direction: column; align-items: stretch; }
        .nav-item.dropdown > span, .nav-item.dropdown > a.nav-dropdown-trigger { height: 48px; padding: 0 1.25rem; justify-content: space-between; width: 100%; }
        .nav-item.dropdown:hover > span, .nav-item.dropdown.open > span, .nav-item.dropdown:hover > a.nav-dropdown-trigger, .nav-item.dropdown.open > a.nav-dropdown-trigger { padding-left: 1.5rem; background-color: var(--header-overlay); }
        .nav-item.dropdown ul { position: static; opacity: 1; visibility: visible; transform: none; box-shadow: none; border: none; width: 100%; padding: 0.5rem 0.5rem 0.5rem 1.5rem; background-color: var(--mobile-dropdown-bg); display: none; border-radius: var(--radius-sm); margin-top: 0.25rem; }
        .nav-item.dropdown.open ul { display: flex; }
        .nav-item.dropdown ul li a { padding: 0.6rem 1rem; color: var(--dropdown-text); }
        .nav-item.dropdown ul li a:hover { background-color: transparent; color: var(--theme-highlight); transform: translateX(4px); }
        .slash { color: var(--dropdown-text-muted); opacity: 0.5; }
        .nav-item.dropdown ul li a:hover .slash { color: var(--theme-highlight); opacity: 1; }
        .register-index-btn, .back-index-btn { margin: 0.75rem 0 0 0; justify-content: center; }
    }

    @media screen and (max-width: 768px) {
        .navbar-top { height: 48px; padding-left: max(0.75rem, env(safe-area-inset-left)); padding-right: max(0.75rem, env(safe-area-inset-right)); }
        .navbar-top .container { gap: 0.4rem; flex-wrap: nowrap; }
        .nav-left { min-width: 38px; }
        .email-link { width: 38px; height: 38px; justify-content: center; gap: 0; border-radius: 9px; }
        .email-icon { width: 18px; height: 18px; min-width: 18px; min-height: 18px; }
        .nav-links { gap: 0.2rem; margin-left: auto; }
        .navbar-top .icon-btn { width: 36px; height: 36px; }
        .navbar-top .icon-btn svg { width: 18px; height: 18px; min-width: 18px; min-height: 18px; }
        .social-icons { gap: 0; margin-right: 2px; }
        .social-icons::after { display: none; }
        .email-text, .btn-text { display: none; }
        .status-link-btn { min-height: 36px; padding: 0.3rem 0.6rem; font-size: 0.72rem; gap: 0.32rem; }
        .status-link-text-full { display: none; }
        .status-link-text-short { display: inline; }
        .admin-link-btn { padding: 0; border-radius: 50%; width: 36px; height: 36px; justify-content: center; background: transparent; border-color: transparent; flex-shrink: 0; }
        .admin-link-btn:hover { border-color: var(--glass-border); }
        .admin-link-btn svg { width: 18px; height: 18px; flex-shrink: 0; }
        .account-menu { margin-left: 0.1rem; }
        .avatar-btn { width: 36px; height: 36px; }
        .email-link:focus-visible, .navbar-top .icon-btn:focus-visible, .status-link-btn:focus-visible, .admin-link-btn:focus-visible, .avatar-btn:focus-visible { outline: 2px solid #ffffff; outline-offset: 2px; }
    }

    @media screen and (min-width: 769px) {
        .status-link-text-short, .status-link-text-compact { display: none; }
    }

    @media screen and (max-width: 620px) {
        .social-icons { display: none; }
        .status-link-text-short { display: none; }
        .status-link-text-compact { display: inline; }
    }

    @media screen and (max-width: 480px) {
        .navbar-top { padding-left: max(0.5rem, env(safe-area-inset-left)); padding-right: max(0.5rem, env(safe-area-inset-right)); }
        .navbar-top .container { gap: 0.25rem; }
        .status-link-btn { padding: 0.3rem 0.5rem; font-size: 0.7rem; }
        .navbar-below { padding: 0.6rem 0.85rem; }
        .logo { flex-direction: row; align-items: center; justify-content: flex-start; gap: 0.6rem; }
        .logo-img { order: 1; width: 50px; height: 50px; border-radius: 9px; }
        .logo-brand-text { order: 2; align-items: flex-start; justify-content: center; text-align: left; gap: 0.2rem; }
        .logo-company-name { font-size: 0.86rem; line-height: 1.22; }
        .logo-sec-reg { font-size: 0.7rem; }
        .logo-sec-reg svg { width: 13px; height: 13px; min-width: 13px; }
        .account-dropdown { width: calc(100vw - 2rem); right: -0.5rem; }
    }

    @media screen and (max-width: 420px) {
        .status-link-btn { width: 36px; padding: 0; justify-content: center; }
        .status-link-text-full, .status-link-text-short, .status-link-text-compact { display: none; }
    }
</style>

<header>
    <div class="navbar-top">
        <div class="container">
            <div class="nav-left">
                <a href="mailto:<?= htmlspecialchars($org_email, ENT_QUOTES, 'UTF-8'); ?>" class="email-link" aria-label="Email EDTEC Academy">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="email-icon">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <span class="email-text"><?= htmlspecialchars($org_email, ENT_QUOTES, 'UTF-8'); ?></span>
                </a>
            </div>

            <div class="nav-links">
                <div class="social-icons">
                    <a href="https://www.facebook.com/ExpertDev2025" class="icon-btn" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                        </svg>
                    </a>
                    <a href="<?= htmlspecialchars($headerSocialLinks['youtube'], ENT_QUOTES, 'UTF-8'); ?>" class="icon-btn" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path>
                            <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon>
                        </svg>
                    </a>
                    <a href="<?= htmlspecialchars($headerSocialLinks['instagram'], ENT_QUOTES, 'UTF-8'); ?>" class="icon-btn" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                    <a href="<?= htmlspecialchars($headerSocialLinks['twitter'], ENT_QUOTES, 'UTF-8'); ?>" class="icon-btn" target="_blank" rel="noopener noreferrer" aria-label="Twitter" title="Twitter">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                        </svg>
                    </a>
                </div>

                <button class="icon-btn theme-toggle-btn" id="themeToggle" data-theme-toggle aria-label="Toggle Theme" title="Toggle Light / Dark Mode">
                    <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path></svg>
                    <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path></svg>
                </button>

                <?php if (!isset($isDashboard) || !$isDashboard): ?>
                    <a href="<?= htmlspecialchars($pathPrefix ?? '', ENT_QUOTES, 'UTF-8') ?>enroll-status.php" class="status-link-btn<?php if (basename($_SERVER['PHP_SELF'] ?? '') === 'enroll-status.php') echo ' active'; ?>" title="Check Enrollment Status & Official Receipt" aria-label="Check enrollment status and official receipt">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"></path>
                            <path d="M8 7h8"></path>
                            <path d="M8 11h8"></path>
                            <path d="M8 15h5"></path>
                        </svg>
                        <span class="status-link-text-full">Verify Application Status</span>
                        <span class="status-link-text-short">Application Status</span>
                        <span class="status-link-text-compact">Status</span>
                    </a>
                <?php endif; ?>
                
                <?php if (isset($userId) && $userId && isset($currentUser)): ?>
                    <a href="<?= $adminPrefix ?? '' ?>dashboard.php" class="admin-link-btn" title="Manage CMS">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                        <span class="btn-text">CMS Panel</span>
                    </a>

                    <div class="account-menu">
                        <button class="avatar-btn" id="accountToggle" aria-label="Toggle Account Menu">
                            <?php if (!empty($currentUser['avatar_url'])): ?>
                                <img src="<?= htmlspecialchars($currentUser['avatar_url']) ?>" alt="Avatar" class="avatar-img">
                            <?php else: ?>
                                <div class="avatar-fallback">
                                    <?php 
                                        $fInit = substr(trim($currentUser['first_name'] ?? 'A'), 0, 1);
                                        $lInit = substr(trim($currentUser['last_name'] ?? 'D'), 0, 1);
                                        echo htmlspecialchars(strtoupper($fInit . $lInit));
                                    ?>
                                </div>
                            <?php endif; ?>
                        </button>
                        
                        <div class="account-dropdown" id="accountDropdown">
                            <div class="dropdown-header">
                                <p class="user-name">
                                    <?= htmlspecialchars(trim(($currentUser['first_name'] ?? 'Administrator') . ' ' . ($currentUser['last_name'] ?? 'User'))) ?>
                                </p>
                                <p class="user-email"><?= htmlspecialchars($currentUser['email'] ?? '') ?></p>
                                <span class="user-badge"><?= ucfirst(htmlspecialchars($currentUser['role'] ?? 'Administrator')) ?></span>
                            </div>
                            <hr class="dropdown-divider">
                            <button type="button" class="dropdown-item" id="accountResetPasswordBtn">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                <span>Reset Password</span>
                            </button>
                            <a href="<?= $pathPrefix ?? '' ?>logout.php" class="dropdown-item logout-link">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                <span>Sign-Out</span>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <nav class="navbar-below">
        <div class="container">
            <button class="icon-btn menu-toggle" id="menuToggle" aria-label="Toggle Navigation Menu">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" y1="12" x2="20" y2="12"></line>
                    <line x1="4" y1="6" x2="20" y2="6"></line>
                    <line x1="4" y1="18" x2="20" y2="18"></line>
                </svg>
            </button>

            <a href="<?= $pathPrefix ?? '' ?>index.php" class="logo">
                <img src="<?= htmlspecialchars($pathPrefix ?? '', ENT_QUOTES, 'UTF-8') ?>public/assets/edtec-logo.jpg" alt="EDTEC Academy Logo" class="logo-img">
                <span class="logo-brand-text">
                    <span class="logo-company-name">ExpertDev and TechEd Channels (EDTEC) <br> Academy Inc.</span>
                    <span class="logo-sec-reg">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                        SEC Registration No. : 2025040199006-61
                    </span>
                </span>
            </a>
            
            <div class="nav-menu" id="navMenu">
                <?php if (isset($isDashboard) && $isDashboard): ?>
                    <a href="../index.php" class="back-index-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        Back to Main Site
                    </a>
                <?php else: ?>
                    <a href="index.php" class="nav-item">Home</a>
                    <div class="nav-item dropdown<?php if (basename($_SERVER['PHP_SELF']) === 'courses.php' || basename($_SERVER['PHP_SELF']) === 'course.php') echo ' active'; ?>">
                        <a href="courses.php" class="nav-dropdown-trigger">Courses</a>
                        <ul<?php if (basename($_SERVER['PHP_SELF']) === 'courses.php' || basename($_SERVER['PHP_SELF']) === 'course.php') echo ' class="active"'; ?>>
                            <li><a href="courses.php#2-year-bundled"><span class="slash">//</span> 2-year Bundled Courses</a></li>
                            <li><a href="courses.php#nominal-duration"><span class="slash">//</span> Nominal Duration Courses</a></li>
                            <li><a href="courses.php#special-training"><span class="slash">//</span> Special Training Courses </a></li>
                        </ul>
                    </div>

                    <div class="nav-item dropdown<?php if (basename($_SERVER['PHP_SELF']) === 'about.php' || basename($_SERVER['PHP_SELF']) === 'officers.php') echo ' active'; ?>">
                        <a href="about.php" class="nav-dropdown-trigger">About Us</a>
                        <ul<?php if (basename($_SERVER['PHP_SELF']) === 'about.php' || basename($_SERVER['PHP_SELF']) === 'officers.php') echo ' class="active"'; ?>>
                            <li><a href="about.php#about"><span class="slash">//</span> Facts and History</a></li>
                            <li><a href="about.php#mission-vision"><span class="slash">//</span> Mission and Vision</a></li>
                            <li><a href="about.php#goals"><span class="slash">//</span> Goals</a></li>
                            <li><a href="about.php#tagline"><span class="slash">//</span> Tagline</a></li>
                            <li><a href="officers.php"><span class="slash">//</span> Officers</a></li>
                        </ul>
                    </div>

                    <div class="nav-item dropdown<?php if (basename($_SERVER['PHP_SELF']) === 'administrative-rules.php' || basename($_SERVER['PHP_SELF']) === 'academic-rules.php') echo ' active'; ?>">
                        <span>Policy Guidelines</span>
                        <ul<?php if (basename($_SERVER['PHP_SELF']) === 'administrative-rules.php' || basename($_SERVER['PHP_SELF']) === 'academic-rules.php') echo ' class="active"'; ?>>
                            <li><a href="academic-rules.php"><span class="slash">//</span> Academic Rules</a></li>
                            <li><a href="administrative-rules.php"><span class="slash">//</span> Administrative Rules</a></li>  
                        </ul>
                    </div>
                    <a href="contact.php" class="nav-item">Contact Us</a>
                    <a href="enroll.php" class="register-index-btn">Enroll Now</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

<?php if (isset($userId) && $userId && isset($currentUser)): ?>
<div class="account-pwd-modal-overlay" id="accountResetPasswordModal" aria-modal="true" role="dialog" aria-labelledby="accountPwdModalTitle">
    <div class="account-pwd-modal-card">
        <div class="account-pwd-modal-header">
            <div class="account-pwd-title-wrap">
                <div class="account-pwd-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </div>
                <div>
                    <h3 id="accountPwdModalTitle">Reset Account Password</h3>
                    <p><?= htmlspecialchars($currentUser['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
            <button type="button" class="account-pwd-close-btn" id="accountPwdCloseBtn" aria-label="Close Reset Password Modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form id="accountResetPasswordForm" class="account-pwd-form" action="<?= $pathPrefix ?? '' ?>auth/change-password.php" method="POST">
            <input type="hidden" name="csrf_token" id="accountPwdCsrfToken" value="<?= htmlspecialchars((string) ($_SESSION['csrf_account_password'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

            <div id="accountResetPwdAlert" class="account-pwd-alert" role="alert" aria-live="polite"></div>

            <div class="account-pwd-field">
                <label for="accountCurrentPassword">Current Password</label>
                <div class="account-pwd-input-wrap">
                    <input type="password" id="accountCurrentPassword" name="current_password" required autocomplete="current-password" placeholder="Enter current password" maxlength="72">
                    <button type="button" class="account-pwd-eye" data-pwd-target="accountCurrentPassword" aria-label="Toggle current password visibility">
                        <svg class="eye-show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg class="eye-hide" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path><path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path><line x1="2" y1="2" x2="22" y2="22"></line></svg>
                    </button>
                </div>
            </div>

            <div class="account-pwd-field">
                <label for="accountNewPassword">New Password</label>
                <div class="account-pwd-input-wrap">
                    <input type="password" id="accountNewPassword" name="new_password" required autocomplete="new-password" placeholder="Minimum 8 characters" minlength="8" maxlength="72">
                    <button type="button" class="account-pwd-eye" data-pwd-target="accountNewPassword" aria-label="Toggle new password visibility">
                        <svg class="eye-show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg class="eye-hide" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path><path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path><line x1="2" y1="2" x2="22" y2="22"></line></svg>
                    </button>
                </div>
                <span class="account-pwd-hint">Must be 8–72 characters and different from your current password.</span>
            </div>

            <div class="account-pwd-field">
                <label for="accountConfirmPassword">Confirm New Password</label>
                <div class="account-pwd-input-wrap">
                    <input type="password" id="accountConfirmPassword" name="confirm_password" required autocomplete="new-password" placeholder="Repeat new password" minlength="8" maxlength="72">
                    <button type="button" class="account-pwd-eye" data-pwd-target="accountConfirmPassword" aria-label="Toggle confirm password visibility">
                        <svg class="eye-show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg class="eye-hide" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path><path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path><line x1="2" y1="2" x2="22" y2="22"></line></svg>
                    </button>
                </div>
            </div>

            <div class="account-pwd-footer">
                <button type="button" class="account-pwd-cancel" id="accountPwdCancelBtn">Cancel</button>
                <button type="submit" class="account-pwd-submit" id="accountPwdSubmitBtn">Update Password</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
    // --- Mobile Menu Navigation Toggle Logic ---
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');
    const accountDropdown = document.getElementById('accountDropdown');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            navMenu.classList.toggle('active');
            if (accountDropdown) accountDropdown.classList.remove('active');
        });
    }

    // --- Mobile Sub-menu Toggle Logic ---
    document.querySelectorAll('.nav-item.dropdown > span, .nav-item.dropdown > a.nav-dropdown-trigger').forEach(dropdownTitle => {
        dropdownTitle.addEventListener('click', (e) => {
            if (window.innerWidth <= 1080) {
                e.preventDefault();
                const parent = dropdownTitle.parentElement;
                document.querySelectorAll('.nav-item.dropdown.open').forEach(opened => {
                    if (opened !== parent) opened.classList.remove('open');
                });
                parent.classList.toggle('open');
            }
        });
    });

    // --- Auto-Active Link Engine ---
    const currentPath = window.location.pathname.split('/').pop() || 'index.php';
    const navItems = document.querySelectorAll('.nav-item');
    
    navItems.forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });

    // --- Theme Engine Toggle & Initialization ---
    const themeToggle = document.getElementById('themeToggle');
    const applyThemeState = (theme, animate = false) => {
        if (animate) {
            document.documentElement.classList.add('edtec-theme-switching');
            setTimeout(() => document.documentElement.classList.remove('edtec-theme-switching'), 450);
        }
        document.documentElement.setAttribute('data-theme', theme);
        if (themeToggle) {
            const nextLabel = theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode';
            themeToggle.setAttribute('aria-label', nextLabel);
            themeToggle.setAttribute('title', nextLabel);
            if (animate) {
                themeToggle.classList.remove('is-animating');
                void themeToggle.offsetWidth;
                themeToggle.classList.add('is-animating');
                setTimeout(() => themeToggle.classList.remove('is-animating'), 480);
            }
        }
    };

    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark' || savedTheme === 'light') {
        applyThemeState(savedTheme, false);
    } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        applyThemeState('dark', false);
    } else {
        applyThemeState('light', false);
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('theme', newTheme);
            applyThemeState(newTheme, true);
        });
    }

    if (window.matchMedia) {
        const mq = window.matchMedia('(prefers-color-scheme: dark)');
        const onOsThemeChange = (e) => {
            if (!localStorage.getItem('theme')) {
                applyThemeState(e.matches ? 'dark' : 'light', true);
            }
        };
        if (mq.addEventListener) mq.addEventListener('change', onOsThemeChange);
    }

    // --- Account Dropdown Navigation Logic ---
    const accountToggle = document.getElementById('accountToggle');

    if (accountToggle && accountDropdown) {
        accountToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            accountDropdown.classList.toggle('active');
            if (navMenu) navMenu.classList.remove('active');
        });
    }

    // --- Account Profile Reset Password Modal Logic ---
    const accountResetBtn = document.getElementById('accountResetPasswordBtn');
    const accountPwdModal = document.getElementById('accountResetPasswordModal');
    const accountPwdCloseBtn = document.getElementById('accountPwdCloseBtn');
    const accountPwdCancelBtn = document.getElementById('accountPwdCancelBtn');
    const accountPwdForm = document.getElementById('accountResetPasswordForm');
    const accountPwdAlert = document.getElementById('accountResetPwdAlert');
    const accountPwdSubmitBtn = document.getElementById('accountPwdSubmitBtn');
    const accountPwdCsrfInput = document.getElementById('accountPwdCsrfToken');

    if (accountPwdModal) {
        document.addEventListener('DOMContentLoaded', () => {
            if (accountPwdModal.parentNode !== document.body) {
                document.body.appendChild(accountPwdModal);
            }
        });

        const showPwdAlert = (type, message) => {
            if (!accountPwdAlert) return;
            accountPwdAlert.textContent = message;
            accountPwdAlert.className = `account-pwd-alert is-visible ${type === 'success' ? 'is-success' : 'is-error'}`;
        };

        const clearPwdAlert = () => {
            if (!accountPwdAlert) return;
            accountPwdAlert.textContent = '';
            accountPwdAlert.className = 'account-pwd-alert';
        };

        const openPwdModal = () => {
            if (accountDropdown) accountDropdown.classList.remove('active');
            if (accountPwdForm) accountPwdForm.reset();
            accountPwdModal.querySelectorAll('.account-pwd-eye').forEach((btn) => {
                btn.classList.remove('revealed');
                const target = document.getElementById(btn.getAttribute('data-pwd-target') || '');
                if (target) target.setAttribute('type', 'password');
            });
            clearPwdAlert();
            accountPwdModal.classList.add('active');
            document.body.classList.add('modal-open');
            const firstInput = document.getElementById('accountCurrentPassword');
            if (firstInput) setTimeout(() => firstInput.focus(), 120);
        };

        const closePwdModal = () => {
            accountPwdModal.classList.remove('active');
            if (!document.querySelector('.user-modal-overlay.active, .article-modal-overlay.active, .modal-overlay.active')) {
                document.body.classList.remove('modal-open');
            }
        };

        if (accountResetBtn) accountResetBtn.addEventListener('click', openPwdModal);
        if (accountPwdCloseBtn) accountPwdCloseBtn.addEventListener('click', closePwdModal);
        if (accountPwdCancelBtn) accountPwdCancelBtn.addEventListener('click', closePwdModal);

        accountPwdModal.addEventListener('click', (e) => {
            if (e.target === accountPwdModal) closePwdModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && accountPwdModal.classList.contains('active')) {
                closePwdModal();
            }
        });

        accountPwdModal.querySelectorAll('.account-pwd-eye').forEach((eyeBtn) => {
            eyeBtn.addEventListener('click', () => {
                const targetId = eyeBtn.getAttribute('data-pwd-target');
                const input = targetId ? document.getElementById(targetId) : null;
                if (!input) return;
                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                eyeBtn.classList.toggle('revealed');
            });
        });

        if (accountPwdForm) {
            accountPwdForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                clearPwdAlert();

                const currentPwd = document.getElementById('accountCurrentPassword')?.value || '';
                const newPwd = document.getElementById('accountNewPassword')?.value || '';
                const confirmPwd = document.getElementById('accountConfirmPassword')?.value || '';

                if (newPwd.length < 8) {
                    showPwdAlert('error', 'New password must be at least 8 characters long.');
                    return;
                }
                if (newPwd !== confirmPwd) {
                    showPwdAlert('error', 'New passwords do not match.');
                    return;
                }
                if (currentPwd === newPwd) {
                    showPwdAlert('error', 'New password must be different from your current password.');
                    return;
                }

                if (accountPwdSubmitBtn) {
                    accountPwdSubmitBtn.disabled = true;
                    accountPwdSubmitBtn.textContent = 'Updating...';
                }

                try {
                    const response = await fetch(accountPwdForm.getAttribute('action'), {
                        method: 'POST',
                        body: new FormData(accountPwdForm),
                        credentials: 'same-origin'
                    });
                    const data = await response.json();

                    if (data && data.csrf_token && accountPwdCsrfInput) {
                        accountPwdCsrfInput.value = data.csrf_token;
                    }

                    if (response.ok && data && data.success) {
                        showPwdAlert('success', data.message || 'Your password has been updated successfully.');
                        accountPwdForm.reset();
                    } else {
                        showPwdAlert('error', (data && data.message) ? data.message : 'Could not update password. Please try again.');
                    }
                } catch (err) {
                    showPwdAlert('error', 'Network error while updating password. Please try again.');
                } finally {
                    if (accountPwdSubmitBtn) {
                        accountPwdSubmitBtn.disabled = false;
                        accountPwdSubmitBtn.textContent = 'Update Password';
                    }
                }
            });
        }
    }

    // Global document interaction cleaner
    document.addEventListener('click', (e) => {
        if (accountDropdown && accountToggle && !accountDropdown.contains(e.target) && !accountToggle.contains(e.target)) {
            accountDropdown.classList.remove('active');
        }
        if (navMenu && menuToggle && !navMenu.contains(e.target) && !menuToggle.contains(e.target)) {
            navMenu.classList.remove('active');
            
            document.querySelectorAll('.nav-item.dropdown.open').forEach(opened => {
                opened.classList.remove('open');
            });
        }
    });
</script>
