<style>
    /* CMS ABOUT US DASHBOARD STYLES */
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
        margin-bottom: 0; /* Minimizes spacing below */
    }
    .dashboard-section.active { 
        display: block; 
        opacity: 1; 
        transform: translateY(0); 
    }

    /* Section Header */
    .section-header { margin-bottom: 1.5rem; }
    .section-header h2 { font-size: 1.5rem; font-weight: 700; color: var(--text-dark); margin: 0; }

    /* CMS Table Card (Reused as Form Container) */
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
    .about-cms-form {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .about-cms-form h1 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--primary-color );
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
    .form-group input[type="text"], .form-group textarea { 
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
    .form-group input[type="text"]:focus, .form-group textarea:focus { 
        outline: none; 
        border-color: var(--primary-color); 
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15); 
    }
    
    /* Textarea Specific Rules (Height increased and vertical resize only) */
    .form-group textarea {
        min-height: 120px; 
        resize: vertical; 
    }

    .form-group input[type="file"] {
        font-size: 0.875rem;
        color: var(--text-medium);
        padding: 0.25rem 0;
    }

    /* Inline Image Preview */
    .inline-preview-box {
        margin-top: 0.5rem;
        padding: 0.75rem;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        background-color: var(--bg-subtle);
        display: flex;
        align-items: center;
        gap: 1rem;
        font-size: 0.8rem;
        color: var(--text-medium);
    }
    .inline-preview-box img {
        max-width: 60px;
        max-height: 60px;
        border-radius: 4px;
        object-fit: cover;
        border: 1px solid var(--border-color);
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
        .about-cms-form { gap: 1.5rem; padding: 1rem; }
    }
</style>

<section id="manage-about" class="dashboard-section active">

    <div class="section-header">
        <h2>Manage About Us Content</h2>
    </div>
    
    <div class="cms-table-card">
        <div class="cms-card-heading">Static Structural Component Controls</div>
        <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="about-cms-form">
            <input type="hidden" name="action" value="update_about_cms">
            
            <div class="form-grid">
                <h1>Facts and History Section</h1>
                <div class="form-group">
                    <label for="hero_title">About Us Title</label>
                    <input type="text" id="hero_title" name="hero_title" value="<?= htmlspecialchars($aboutData['hero_title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="hero_desc1">About Us Paragraph 1</label>
                    <textarea id="hero_desc1" name="hero_desc1" required><?= htmlspecialchars($aboutData['hero_desc1'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="hero_desc2">About Us Paragraph 2</label>
                    <textarea id="hero_desc2" name="hero_desc2" required><?= htmlspecialchars($aboutData['hero_desc2'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="hero_desc3">About Us Paragraph 3</label>
                    <textarea id="hero_desc3" name="hero_desc3" required><?= htmlspecialchars($aboutData['hero_desc3'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="hero_desc4">About Us Paragraph 4</label>
                    <textarea id="hero_desc4" name="hero_desc4" required><?= htmlspecialchars($aboutData['hero_desc4'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="hero_desc5">About Us Paragraph 5</label>
                    <textarea id="hero_desc5" name="hero_desc5" required><?= htmlspecialchars($aboutData['hero_desc5'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-grid">
                <h1>Mission Vision Section</h1>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="mission_title">Mission Section Heading</label>
                        <input type="text" id="mission_title" name="mission_title" value="<?= htmlspecialchars($aboutData['mission_title'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="vision_title">Vision Section Heading</label>
                        <input type="text" id="vision_title" name="vision_title" value="<?= htmlspecialchars($aboutData['vision_title'] ?? '') ?>" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div>
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label for="mission_p">Mission Content</label>
                            <textarea id="mission_p" name="mission_p" required><?= htmlspecialchars($aboutData['mission_p'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="mission_img_file">Mission Component Image File</label>
                            <input type="file" id="mission_img_file" name="mission_img_file" accept="image/*">
                            <?php if (!empty($aboutData['mission_img']) && file_exists($aboutData['mission_img'])): ?>
                                <div class="inline-preview-box">
                                    <img src="<?= htmlspecialchars($aboutData['mission_img']) ?>" alt="Mission Asset">
                                    <span>Active image stored: <br><strong><?= htmlspecialchars(basename($aboutData['mission_img'])) ?></strong></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label for="vision_p">Vision Content</label>
                            <textarea id="vision_p" name="vision_p" required><?= htmlspecialchars($aboutData['vision_p'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="vision_img_file">Vision Component Image File</label>
                            <input type="file" id="vision_img_file" name="vision_img_file" accept="image/*">
                            <?php if (!empty($aboutData['vision_img']) && file_exists($aboutData['vision_img'])): ?>
                                <div class="inline-preview-box">
                                    <img src="<?= htmlspecialchars($aboutData['vision_img']) ?>" alt="Vision Asset">
                                    <span>Active image stored: <br><strong><?= htmlspecialchars(basename($aboutData['vision_img'])) ?></strong></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-grid">
                <h1>Goals Section</h1>
                <div class="form-group">
                    <label for="goals_title">Goals Title</label>
                    <input type="text" id="goals_title" name="goals_title" value="<?= htmlspecialchars($aboutData['goals_title'] ?? '') ?>" required>
                </div>
                
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="goals_p1">Goal 1</label>
                        <textarea id="goals_p1" name="goals_p1" required><?= htmlspecialchars($aboutData['goals_p1'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="goals_p2">Goal 2</label>
                        <textarea id="goals_p2" name="goals_p2" required><?= htmlspecialchars($aboutData['goals_p2'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="goals_p3">Goal 3</label>
                        <textarea id="goals_p3" name="goals_p3" required><?= htmlspecialchars($aboutData['goals_p3'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="goals_p4">Goal 4</label>
                        <textarea id="goals_p4" name="goals_p4" required><?= htmlspecialchars($aboutData['goals_p4'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="goals_p5">Goal 5</label>
                        <textarea id="goals_p5" name="goals_p5" required><?= htmlspecialchars($aboutData['goals_p5'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="goals_p6">Goal 6</label>
                        <textarea id="goals_p6" name="goals_p6" required><?= htmlspecialchars($aboutData['goals_p6'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="goals_p7">Goal 7</label>
                        <textarea id="goals_p7" name="goals_p7" required><?= htmlspecialchars($aboutData['goals_p7'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="goals_p8">Goal 8</label>
                        <textarea id="goals_p8" name="goals_p8" required><?= htmlspecialchars($aboutData['goals_p8'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <div class="form-grid">
                <h1>Tagline Section</h1>
                <div class="form-group">
                    <label for="tagline_title">Tagline Title</label>
                    <input type="text" id="tagline_title" name="tagline_title" value="<?= htmlspecialchars($aboutData['tagline_title'] ?? '') ?>" required>
                </div>
                
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="tagline_p1">Tagline 1</label>
                        <textarea id="tagline_p1" name="tagline_p1" required><?= htmlspecialchars($aboutData['tagline_p1'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="tagline_p2">Tagline 2</label>
                        <textarea id="tagline_p2" name="tagline_p2" required><?= htmlspecialchars($aboutData['tagline_p2'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="tagline_p3">Tagline 3</label>
                        <textarea id="tagline_p3" name="tagline_p3" required><?= htmlspecialchars($aboutData['tagline_p3'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="tagline_p4">Tagline 4</label>
                        <textarea id="tagline_p4" name="tagline_p4" required><?= htmlspecialchars($aboutData['tagline_p4'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="tagline_p5">Tagline 5</label>
                        <textarea id="tagline_p5" name="tagline_p5" required><?= htmlspecialchars($aboutData['tagline_p5'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <div style="text-align: right; margin-top: 10px; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
                <button type="submit" class="btn-primary">Update About Fields</button>
            </div>
        </form>
    </div>

</section>