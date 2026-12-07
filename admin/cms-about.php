<style>
    /* CMS ABOUT US DASHBOARD STYLES */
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
    .about-cms-form { padding: 1.5rem; display: flex; flex-direction: column; gap: 2rem; }
    .about-cms-form h1 { font-size: 1.125rem; font-weight: 600; color: var(--primary-color); margin: 0 0 1rem 0; padding-bottom: 0.5rem; border-bottom: 1px solid var(--border-color); }
    .form-grid { display: flex; flex-direction: column; gap: 1.25rem; }
    .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; align-items: start; }
    .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
    .form-group label { font-size: 0.875rem; font-weight: 600; color: var(--text-dark); }
    .form-group input[type="text"], .form-group textarea { width: 100%; padding: 0.625rem 0.875rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.875rem; color: var(--text-dark); background-color: #ffffff; box-sizing: border-box; transition: var(--transition); }
    .form-group input[type="text"]:focus, .form-group textarea:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15); }
    .form-group textarea { min-height: 120px; resize: vertical; }
    .form-group input[type="file"] { font-size: 0.875rem; color: var(--text-medium); padding: 0.25rem 0; }

    /* Inline Image Preview & Buttons */
    .inline-preview-box { margin-top: 0.5rem; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); background-color: var(--bg-subtle); display: flex; align-items: center; gap: 1rem; font-size: 0.8rem; color: var(--text-medium); }
    .inline-preview-box img { max-width: 60px; max-height: 60px; border-radius: 4px; object-fit: cover; border: 1px solid var(--border-color); }
    .btn-primary { display: inline-flex; align-items: center; justify-content: center; padding: 0.625rem 1.5rem; border: none; background-color: var(--primary-color); color: #ffffff; font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.875rem; font-weight: 600; border-radius: var(--radius-sm); cursor: pointer; transition: var(--transition); box-shadow: var(--shadow-sm); }
    .btn-primary:hover { background-color: var(--primary-hover); transform: translateY(-1px); }

    /* Dynamic Optional Field Controls */
    .about-field-header { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap; }
    .about-optional-badge { font-size: 0.75rem; font-weight: 500; color: var(--text-muted); margin-left: 0.25rem; }
    .about-remove-field-btn { display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.55rem; border: 1px solid var(--border-color); background-color: #ffffff; color: var(--text-muted); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.75rem; font-weight: 600; border-radius: var(--radius-sm); cursor: pointer; transition: var(--transition); }
    .about-remove-field-btn:hover { border-color: #ef4444; color: #dc2626; background-color: #fef2f2; }
    .about-fields-actions { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; margin-top: 0.25rem; }
    .about-add-field-btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 0.95rem; border: 1px dashed var(--primary-color); background-color: var(--primary-light); color: var(--primary-color); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.85rem; font-weight: 600; border-radius: var(--radius-sm); cursor: pointer; transition: var(--transition); }
    .about-add-field-btn:hover { background-color: var(--primary-color); color: #ffffff; border-style: solid; }
    .about-optional-hint { font-size: 0.8rem; color: var(--text-muted); }

    /* Mobile Breakpoints */
    @media (max-width: 768px) {
        .form-grid-2 { grid-template-columns: 1fr; }
        .about-cms-form { gap: 1.5rem; padding: 1rem; }
    }
</style>

<?php
$fallbackAboutList = function(array $data, string $prefix, int $count): array {
    $items = [(string)($data[$prefix . '1'] ?? '')];
    for ($i = 2; $i <= $count; $i++) {
        $val = (string)($data[$prefix . $i] ?? '');
        if (trim($val) !== '') {
            $items[] = $val;
        }
    }
    return $items;
};

$paragraphFields = isset($aboutParagraphs) && is_array($aboutParagraphs)
    ? $aboutParagraphs
    : $fallbackAboutList($aboutData ?? [], 'hero_desc', 5);
$goalFields = isset($aboutGoals) && is_array($aboutGoals)
    ? $aboutGoals
    : $fallbackAboutList($aboutData ?? [], 'goals_p', 8);
$taglineFields = isset($aboutTaglines) && is_array($aboutTaglines)
    ? $aboutTaglines
    : $fallbackAboutList($aboutData ?? [], 'tagline_p', 5);

$renderAboutFields = function(array $items, string $fieldName, string $labelPrefix, string $idPrefix, string $placeholder): void {
    if (empty($items)) {
        $items = [''];
    }
    foreach (array_values($items) as $index => $value):
        $num = $index + 1;
        $isPrimary = ($index === 0);
        $fieldId = $idPrefix . '_' . $num;
?>
        <div class="form-group about-dynamic-field">
            <div class="about-field-header">
                <label for="<?= htmlspecialchars($fieldId) ?>">
                    <?= htmlspecialchars($labelPrefix . ' ' . $num) ?>
                    <?php if (!$isPrimary): ?>
                        <span class="about-optional-badge">(Optional)</span>
                    <?php endif; ?>
                </label>
                <?php if (!$isPrimary): ?>
                    <button type="button" class="about-remove-field-btn" aria-label="<?= htmlspecialchars('Remove ' . $labelPrefix . ' ' . $num) ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        Remove
                    </button>
                <?php endif; ?>
            </div>
            <textarea id="<?= htmlspecialchars($fieldId) ?>" name="<?= htmlspecialchars($fieldName) ?>"<?= $isPrimary ? ' required' : '' ?> placeholder="<?= htmlspecialchars($isPrimary ? '' : $placeholder) ?>"><?= htmlspecialchars((string)$value) ?></textarea>
        </div>
<?php
    endforeach;
};
?>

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
                <div class="form-grid" id="aboutParagraphsContainer" data-field-name="hero_desc[]" data-label-prefix="About Us Paragraph" data-id-prefix="hero_desc" data-placeholder="Enter optional About Us paragraph...">
                    <?php $renderAboutFields($paragraphFields, 'hero_desc[]', 'About Us Paragraph', 'hero_desc', 'Enter optional About Us paragraph...'); ?>
                </div>
                <div class="about-fields-actions">
                    <button type="button" class="about-add-field-btn" id="addAboutParagraphBtn" data-container="aboutParagraphsContainer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        Add Field
                    </button>
                    <span class="about-optional-hint">Optional — add extra About Us paragraphs if needed</span>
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
                
                <div class="form-grid-2" id="aboutGoalsContainer" data-field-name="goals_p[]" data-label-prefix="Goal" data-id-prefix="goals_p" data-placeholder="Enter optional goal...">
                    <?php $renderAboutFields($goalFields, 'goals_p[]', 'Goal', 'goals_p', 'Enter optional goal...'); ?>
                </div>
                <div class="about-fields-actions">
                    <button type="button" class="about-add-field-btn" id="addAboutGoalBtn" data-container="aboutGoalsContainer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        Add Field
                    </button>
                    <span class="about-optional-hint">Optional — add extra goals if needed</span>
                </div>
            </div>

            <div class="form-grid">
                <h1>Tagline Section</h1>
                <div class="form-group">
                    <label for="tagline_title">Tagline Title</label>
                    <input type="text" id="tagline_title" name="tagline_title" value="<?= htmlspecialchars($aboutData['tagline_title'] ?? '') ?>" required>
                </div>
                
                <div class="form-grid-2" id="aboutTaglinesContainer" data-field-name="tagline_p[]" data-label-prefix="Tagline" data-id-prefix="tagline_p" data-placeholder="Enter optional tagline...">
                    <?php $renderAboutFields($taglineFields, 'tagline_p[]', 'Tagline', 'tagline_p', 'Enter optional tagline...'); ?>
                </div>
                <div class="about-fields-actions">
                    <button type="button" class="about-add-field-btn" id="addAboutTaglineBtn" data-container="aboutTaglinesContainer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        Add Field
                    </button>
                    <span class="about-optional-hint">Optional — add extra taglines if needed</span>
                </div>
            </div>

            <div style="text-align: right; margin-top: 10px; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
                <button type="submit" class="btn-primary">Update About Fields</button>
            </div>
        </form>
    </div>

</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const reindexContainerFields = (container) => {
            const labelPrefix = container.dataset.labelPrefix || 'Field';
            const idPrefix = container.dataset.idPrefix || 'field';
            const fields = container.querySelectorAll('.about-dynamic-field');

            fields.forEach((fieldEl, index) => {
                const num = index + 1;
                const isPrimary = index === 0;
                const newId = `${idPrefix}_${num}`;
                const labelEl = fieldEl.querySelector('label');
                const textareaEl = fieldEl.querySelector('textarea');
                const removeBtn = fieldEl.querySelector('.about-remove-field-btn');

                if (labelEl) {
                    labelEl.setAttribute('for', newId);
                    labelEl.textContent = `${labelPrefix} ${num}`;
                    if (!isPrimary) {
                        const badge = document.createElement('span');
                        badge.className = 'about-optional-badge';
                        badge.textContent = ' (Optional)';
                        labelEl.appendChild(badge);
                    }
                }

                if (textareaEl) {
                    textareaEl.id = newId;
                }

                if (removeBtn) {
                    removeBtn.setAttribute('aria-label', `Remove ${labelPrefix} ${num}`);
                }
            });
        };

        const createOptionalFieldElement = (container) => {
            const fieldName = container.dataset.fieldName;
            const labelPrefix = container.dataset.labelPrefix || 'Field';
            const idPrefix = container.dataset.idPrefix || 'field';
            const placeholder = container.dataset.placeholder || '';
            const nextNum = container.querySelectorAll('.about-dynamic-field').length + 1;
            const fieldId = `${idPrefix}_${nextNum}`;

            const wrapper = document.createElement('div');
            wrapper.className = 'form-group about-dynamic-field';

            const header = document.createElement('div');
            header.className = 'about-field-header';

            const label = document.createElement('label');
            label.setAttribute('for', fieldId);
            label.textContent = `${labelPrefix} ${nextNum}`;

            const badge = document.createElement('span');
            badge.className = 'about-optional-badge';
            badge.textContent = ' (Optional)';
            label.appendChild(badge);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'about-remove-field-btn';
            removeBtn.setAttribute('aria-label', `Remove ${labelPrefix} ${nextNum}`);
            removeBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg> Remove';

            header.appendChild(label);
            header.appendChild(removeBtn);

            const textarea = document.createElement('textarea');
            textarea.id = fieldId;
            textarea.name = fieldName;
            textarea.placeholder = placeholder;

            wrapper.appendChild(header);
            wrapper.appendChild(textarea);

            return { wrapper, textarea };
        };

        document.querySelectorAll('#manage-about .about-add-field-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const containerId = btn.getAttribute('data-container');
                const container = containerId ? document.getElementById(containerId) : null;
                if (!container) return;

                const { wrapper, textarea } = createOptionalFieldElement(container);
                container.appendChild(wrapper);
                textarea.focus();
            });
        });

        const aboutForm = document.querySelector('#manage-about .about-cms-form');
        if (aboutForm) {
            aboutForm.addEventListener('click', (e) => {
                const removeBtn = e.target.closest('.about-remove-field-btn');
                if (!removeBtn) return;

                const fieldEl = removeBtn.closest('.about-dynamic-field');
                const container = fieldEl ? fieldEl.parentElement : null;
                if (fieldEl && container) {
                    fieldEl.remove();
                    reindexContainerFields(container);
                }
            });
        }
    });
</script>