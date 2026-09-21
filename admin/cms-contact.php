<style>
    /* CMS CONTACT US DASHBOARD STYLES */
    :root { 
        --primary-color: #2563eb; 
        --primary-hover: #1d4ed8; 
        --primary-light: #eff6ff; 
        --text-dark: #0f172a; 
        --text-medium: #475569; 
        --text-muted: #64748b; 
        --border-color: #e2e8f0; 
        --bg-card: #ffffff; 
        --bg-subtle: #f8fafc; 
        --radius-sm: 6px; 
        --radius-md: 10px; 
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05); 
        --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); 
    }

    /* Dynamic Section Router */
    .dashboard-section { 
        display: none; 
        opacity: 0; 
        transform: translateY(10px); 
        transition: opacity 0.3s ease, transform 0.3s ease; 
        margin-bottom: 0; 
    }
    .dashboard-section.active { 
        display: block; 
        opacity: 1; 
        transform: translateY(0); 
    }

    /* Section Header */
    .section-header { margin-bottom: 1.5rem; }
    .section-header h2 { font-size: 1.5rem; font-weight: 700; color: var(--text-dark); margin: 0; }

    /* CMS Table Card */
    .cms-table-card { 
        font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; 
        background: var(--bg-card); 
        border: 1px solid var(--border-color); 
        border-radius: var(--radius-md); 
        box-shadow: var(--shadow-sm); 
        overflow: hidden; 
    }

    .cms-card-heading {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
        background-color: var(--bg-subtle);
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0;
    }

    /* Form Layouts */
    .contact-cms-form {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .contact-cms-form h1 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--primary-color);
        margin: 0 0 1rem 0;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid var(--border-color);
    }

    .form-grid {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        align-items: start;
    }

    /* Form Controls */
    .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
    .form-group label { font-size: 0.875rem; font-weight: 600; color: var(--text-dark); }
    
    /* Added input[type="email"] to inherit the same styles as text */
    .form-group input[type="text"], 
    .form-group input[type="email"], 
    .form-group textarea { 
        width: 100%; 
        padding: 0.625rem 0.875rem; 
        border: 1px solid var(--border-color); 
        border-radius: var(--radius-sm); 
        font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; 
        font-size: 0.875rem; 
        color: var(--text-dark); 
        background-color: #ffffff; 
        box-sizing: border-box; 
        transition: var(--transition); 
    }
    
    .form-group input[type="text"]:focus, 
    .form-group input[type="email"]:focus, 
    .form-group textarea:focus { 
        outline: none; 
        border-color: var(--primary-color); 
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15); 
    }

    /* Buttons */
    .btn-primary { 
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.625rem 1.5rem; 
        border: none; 
        background-color: var(--primary-color); 
        color: #ffffff; 
        font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
        font-size: 0.875rem; 
        font-weight: 600; 
        border-radius: var(--radius-sm); 
        cursor: pointer; 
        transition: var(--transition); 
        box-shadow: var(--shadow-sm);
    }
    .btn-primary:hover { 
        background-color: var(--primary-hover); 
        transform: translateY(-1px);
    }

    /* Mobile Breakpoints */
    @media (max-width: 768px) {
        .form-grid-2 { grid-template-columns: 1fr; }
        .contact-cms-form { gap: 1.5rem; padding: 1rem; }
    }
</style>

<section id="manage-contact" class="dashboard-section">

    <div class="section-header">
        <h2>Manage Contact Information</h2>
    </div>
    
    <div class="cms-table-card">
        <div class="cms-card-heading">Static Structural Component Controls</div>

        <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="contact-cms-form">
            <input type="hidden" name="action" value="update_contact_cms">
            
            <div class="form-grid">
                <h1>Contact Information Section</h1>

                <div class="form-group">
                    <label for="org_name">Organization Name</label>
                    <input type="text" id="org_name" name="org_name" required value="<?= htmlspecialchars($contactData['org_name'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="org_address">Address</label>
                    <input type="text" id="org_address" name="org_address" required value="<?= htmlspecialchars($contactData['org_address'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="org_email">Email</label>
                    <input type="email" id="org_email" name="org_email" required value="<?= htmlspecialchars($contactData['org_email'] ?? '') ?>">
                </div>

                <!-- Grouping the contact numbers in a 2-column grid for better desktop layout -->
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="org_contact_number_globe">Contact Number Globe</label>
                        <input type="text" id="org_contact_number_globe" name="org_contact_number_globe" required value="<?= htmlspecialchars($contactData['org_contact_number_globe'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="org_contact_number_smart">Contact Number Smart</label>
                        <input type="text" id="org_contact_number_smart" name="org_contact_number_smart" required value="<?= htmlspecialchars($contactData['org_contact_number_smart'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- Styled matching the submit button container in cms-about.php -->
            <div style="text-align: right; margin-top: 10px; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
                <button type="submit" class="btn-primary">Update Contact Fields</button>
            </div>
        </form>
    </div>

</section>