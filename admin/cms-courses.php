<style>
    /* CMS COURSES DASHBOARD STYLES */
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
    .courses-cms-form {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .courses-section-divider {
        padding-bottom: 1.5rem;
        border-bottom: 1px solid var(--border-color);
    }

    .form-grid {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .form-grid h1 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--primary-color);
        margin: 0 0 0.5rem 0;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid var(--border-color);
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
    
    /* Textarea Specific Rules */
    .form-group textarea {
        min-height: 100px; 
        resize: vertical; 
    }

    /* Buttons & Form Actions */
    .form-actions {
        text-align: right;
        margin-top: 0.5rem;
        border-top: 1px solid var(--border-color);
        padding-top: 1.5rem;
    }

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
        .courses-cms-form { gap: 1.5rem; padding: 1rem; }
    }
</style>

<section id="manage-courses" class="dashboard-section active">

    <div class="section-header">
        <h2>Manage Courses Content</h2>
    </div>
    
    <div class="cms-table-card">
        <div class="cms-card-heading">Static Structural Component Controls</div>
        
        <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="courses-cms-form">
            <input type="hidden" name="action" value="update_courses_cms">
            
            <div class="form-grid courses-section-divider">
                <h1>2-Year Bundled Courses Section</h1>
                
                <div class="form-group">
                    <label>Course Title</label>
                    <input type="text" name="bundled[course_title]" value="<?= htmlspecialchars($course2yrbundledData['course_title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Course Description 1</label>
                    <textarea name="bundled[course_desc1]" required><?= htmlspecialchars($course2yrbundledData['course_desc1'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 2</label>
                    <textarea name="bundled[course_desc2]" required><?= htmlspecialchars($course2yrbundledData['course_desc2'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 3</label>
                    <textarea name="bundled[course_desc3]" required><?= htmlspecialchars($course2yrbundledData['course_desc3'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 4</label>
                    <textarea name="bundled[course_desc4]" required><?= htmlspecialchars($course2yrbundledData['course_desc4'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 5</label>
                    <textarea name="bundled[course_desc5]" required><?= htmlspecialchars($course2yrbundledData['course_desc5'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-grid courses-section-divider">
                <h1>Nominal Duration Courses Section</h1>
                
                <div class="form-group">
                    <label>Course Title</label>
                    <input type="text" name="nominal[course_title]" value="<?= htmlspecialchars($coursenominaldurationData['course_title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Course Description 1</label>
                    <textarea name="nominal[course_desc1]" required><?= htmlspecialchars($coursenominaldurationData['course_desc1'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 2</label>
                    <textarea name="nominal[course_desc2]" required><?= htmlspecialchars($coursenominaldurationData['course_desc2'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 3</label>
                    <textarea name="nominal[course_desc3]" required><?= htmlspecialchars($coursenominaldurationData['course_desc3'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 4</label>
                    <textarea name="nominal[course_desc4]" required><?= htmlspecialchars($coursenominaldurationData['course_desc4'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 5</label>
                    <textarea name="nominal[course_desc5]" required><?= htmlspecialchars($coursenominaldurationData['course_desc5'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 6</label>
                    <textarea name="nominal[course_desc6]" required><?= htmlspecialchars($coursenominaldurationData['course_desc6'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 7</label>
                    <textarea name="nominal[course_desc7]" required><?= htmlspecialchars($coursenominaldurationData['course_desc7'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-grid">
                <h1>Special Training Courses Section</h1>
                
                <div class="form-group">
                    <label>Course Title</label>
                    <input type="text" name="special[course_title]" value="<?= htmlspecialchars($coursespecialtrainingData['course_title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Course Description 1</label>
                    <textarea name="special[course_desc1]" required><?= htmlspecialchars($coursespecialtrainingData['course_desc1'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 2</label>
                    <textarea name="special[course_desc2]" required><?= htmlspecialchars($coursespecialtrainingData['course_desc2'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 3</label>
                    <textarea name="special[course_desc3]" required><?= htmlspecialchars($coursespecialtrainingData['course_desc3'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 4</label>
                    <textarea name="special[course_desc4]" required><?= htmlspecialchars($coursespecialtrainingData['course_desc4'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 5</label>
                    <textarea name="special[course_desc5]" required><?= htmlspecialchars($coursespecialtrainingData['course_desc5'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 6</label>
                    <textarea name="special[course_desc6]" required><?= htmlspecialchars($coursespecialtrainingData['course_desc6'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 7</label>
                    <textarea name="special[course_desc7]" required><?= htmlspecialchars($coursespecialtrainingData['course_desc7'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Course Description 8</label>
                    <textarea name="special[course_desc8]" required><?= htmlspecialchars($coursespecialtrainingData['course_desc8'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    Update All Course Content
                </button>
            </div>
        </form>
    </div>

</section>