<style>
    /* CMS FOOTER DASHBOARD STYLES */
    :root { --primary-color: #2563eb; --primary-hover: #1d4ed8; --primary-light: #eff6ff; --text-dark: #0f172a; --text-medium: #475569; --text-muted: #64748b; --border-color: #e2e8f0; --bg-card: #ffffff; --bg-subtle: #f8fafc; --radius-sm: 6px; --radius-md: 10px; --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05); --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }

    /* Dynamic Section Router */
    .dashboard-section { display: none; opacity: 0; transform: translateY(10px); transition: opacity 0.3s ease, transform 0.3s ease; margin-bottom: 0; }
    .dashboard-section.active { display: block; opacity: 1; transform: translateY(0); }

    /* Section Header & Card */
    .section-header { margin-bottom: 1.5rem; }
    .section-header h2 { font-size: 1.5rem; font-weight: 700; color: var(--text-dark); margin: 0; }
    .cms-table-card { font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); overflow: hidden; }
    .cms-card-heading { padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-color); background-color: var(--bg-subtle); font-size: 1.125rem; font-weight: 600; color: var(--text-dark); margin: 0; }

    /* Form Layouts & Controls */
    .footer-cms-form { padding: 1.5rem; display: flex; flex-direction: column; gap: 2rem; }
    .footer-cms-form h1 { font-size: 1.125rem; font-weight: 600; color: var(--primary-color); margin: 0 0 1rem 0; padding-bottom: 0.5rem; border-bottom: 1px solid var(--border-color); }
    .form-grid { display: flex; flex-direction: column; gap: 1.25rem; }
    .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; align-items: start; }
    .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
    .form-group label { font-size: 0.875rem; font-weight: 600; color: var(--text-dark); }
    .form-group input[type="text"], .form-group input[type="url"], .form-group textarea { width: 100%; padding: 0.625rem 0.875rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.875rem; color: var(--text-dark); background-color: #ffffff; box-sizing: border-box; transition: var(--transition); }
    .form-group textarea { min-height: 90px; resize: vertical; }
    .form-group input[type="text"]:focus, .form-group input[type="url"]:focus, .form-group textarea:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15); }
    .footer-cms-hint { font-size: 0.78rem; color: var(--text-muted); }

    /* Buttons */
    .btn-primary { display: inline-flex; align-items: center; justify-content: center; padding: 0.625rem 1.5rem; border: none; background-color: var(--primary-color); color: #ffffff; font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.875rem; font-weight: 600; border-radius: var(--radius-sm); cursor: pointer; transition: var(--transition); box-shadow: var(--shadow-sm); }
    .btn-primary:hover { background-color: var(--primary-hover); transform: translateY(-1px); }

    /* Mobile Breakpoints */
    @media (max-width: 768px) {
        .form-grid-2 { grid-template-columns: 1fr; }
        .footer-cms-form { gap: 1.5rem; padding: 1rem; }
    }
</style>

<section id="manage-footer" class="dashboard-section">

    <div class="section-header">
        <h2>Manage Footer Content</h2>
    </div>
    
    <div class="cms-table-card">
        <div class="cms-card-heading">Global Footer Component Layout Configurations</div>
        <form action="dashboard.php?tab=manage-footer" method="POST" class="footer-cms-form">
            <input type="hidden" name="action" value="update_footer_cms">
            
            <div class="form-grid">
                <h1>Footer Branding &amp; Context</h1>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="blog_name">Website Branding / Academy Identity Name</label>
                        <input type="text" id="blog_name" name="blog_name" value="<?= htmlspecialchars($footerData['blog_name'] ?? 'EDTEC') ?>" required placeholder="e.g., EDTEC">
                    </div>
                    <div class="form-group">
                        <label for="footer_text">Footer Copyright Notice Text</label>
                        <input type="text" id="footer_text" name="footer_text" value="<?= htmlspecialchars($footerData['footer_text'] ?? 'All rights reserved.') ?>" required placeholder="e.g., All rights reserved.">
                    </div>
                </div>
            </div>

            <div class="form-grid">
                <h1>Social Media Links</h1>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="social_facebook">Facebook URL</label>
                        <input type="text" id="social_facebook" name="socials[facebook]" value="<?= htmlspecialchars($footerData['socials']['facebook'] ?? '') ?>" placeholder="https://facebook.com/yourpage">
                    </div>
                    <div class="form-group">
                        <label for="social_youtube">YouTube URL</label>
                        <input type="text" id="social_youtube" name="socials[youtube]" value="<?= htmlspecialchars($footerData['socials']['youtube'] ?? '') ?>" placeholder="https://youtube.com/@yourchannel">
                    </div>
                    <div class="form-group">
                        <label for="social_instagram">Instagram URL</label>
                        <input type="text" id="social_instagram" name="socials[instagram]" value="<?= htmlspecialchars($footerData['socials']['instagram'] ?? '') ?>" placeholder="https://instagram.com/yourhandle">
                    </div>
                    <div class="form-group">
                        <label for="social_twitter">Twitter / X URL</label>
                        <input type="text" id="social_twitter" name="socials[twitter]" value="<?= htmlspecialchars($footerData['socials']['twitter'] ?? '') ?>" placeholder="https://twitter.com/yourhandle">
                    </div>
                </div>
                <span class="footer-cms-hint">Leave blank to use default platform links. Contact details in the footer synchronize automatically from the Contact Us tab.</span>
            </div>

            <!-- Standardized Action Container -->
            <div style="text-align: right; margin-top: 10px; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
                <button type="submit" class="btn-primary">Update Footer Configuration</button>
            </div>
        </form>
    </div>

</section>
