<style>
    /* CMS COURSES DASHBOARD STYLES */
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
    .courses-cms-form { padding: 1.5rem; display: flex; flex-direction: column; gap: 2rem; }
    .courses-section-divider { padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); }
    .form-grid { display: flex; flex-direction: column; gap: 1.25rem; }
    .form-grid h1 { font-size: 1.125rem; font-weight: 600; color: var(--primary-color); margin: 0 0 0.5rem 0; padding-bottom: 0.5rem; border-bottom: 1px solid var(--border-color); }
    .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
    .form-group label { font-size: 0.875rem; font-weight: 600; color: var(--text-dark); }
    .form-group input[type="text"], .form-group textarea { width: 100%; padding: 0.625rem 0.875rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.875rem; color: var(--text-dark); background-color: #ffffff; box-sizing: border-box; transition: var(--transition); }
    .form-group input[type="text"]:focus, .form-group textarea:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15); }
    .form-group textarea { min-height: 100px; resize: vertical; }

    /* Buttons & Form Actions */
    .form-actions { text-align: right; margin-top: 0.5rem; border-top: 1px solid var(--border-color); padding-top: 1.5rem; }
    .btn-primary { display: inline-flex; align-items: center; justify-content: center; padding: 0.625rem 1.5rem; border: none; background-color: var(--primary-color); color: #ffffff; font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.875rem; font-weight: 600; border-radius: var(--radius-sm); cursor: pointer; transition: var(--transition); box-shadow: var(--shadow-sm); }
    .btn-primary:hover { background-color: var(--primary-hover); transform: translateY(-1px); }

    /* Dynamic Optional Field Controls */
    .courses-field-header { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap; }
    .courses-optional-badge { font-size: 0.75rem; font-weight: 500; color: var(--text-muted); margin-left: 0.25rem; }
    .courses-remove-field-btn { display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.55rem; border: 1px solid var(--border-color); background-color: #ffffff; color: var(--text-muted); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.75rem; font-weight: 600; border-radius: var(--radius-sm); cursor: pointer; transition: var(--transition); }
    .courses-remove-field-btn:hover { border-color: #ef4444; color: #dc2626; background-color: #fef2f2; }
    .courses-fields-actions { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; margin-top: 0.25rem; }
    .courses-add-field-btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 0.95rem; border: 1px dashed var(--primary-color); background-color: var(--primary-light); color: var(--primary-color); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.85rem; font-weight: 600; border-radius: var(--radius-sm); cursor: pointer; transition: var(--transition); }
    .courses-add-field-btn:hover { background-color: var(--primary-color); color: #ffffff; border-style: solid; }
    .courses-optional-hint { font-size: 0.8rem; color: var(--text-muted); }

    /* Mobile Breakpoints */
    @media (max-width: 768px) {
        .courses-cms-form { gap: 1.5rem; padding: 1rem; }
    }
</style>

<?php
$fallbackCourseList = function(array $data, int $count): array {
    $items = [(string)($data['course_desc1'] ?? '')];
    for ($i = 2; $i <= $count; $i++) {
        $val = (string)($data['course_desc' . $i] ?? '');
        if (trim($val) !== '') {
            $items[] = $val;
        }
    }
    return $items;
};

$bundledFields = isset($courseBundledDescriptions) && is_array($courseBundledDescriptions)
    ? $courseBundledDescriptions
    : $fallbackCourseList($course2yrbundledData ?? [], 5);
$nominalFields = isset($courseNominalDescriptions) && is_array($courseNominalDescriptions)
    ? $courseNominalDescriptions
    : $fallbackCourseList($coursenominaldurationData ?? [], 7);
$specialFields = isset($courseSpecialDescriptions) && is_array($courseSpecialDescriptions)
    ? $courseSpecialDescriptions
    : $fallbackCourseList($coursespecialtrainingData ?? [], 8);

$courseSectionsMeta = [
    [
        'heading'       => '2-Year Bundled Courses Section',
        'sectionKey'    => 'bundled',
        'titleValue'    => $course2yrbundledData['course_title'] ?? '',
        'items'         => $bundledFields,
        'containerId'   => 'courseBundledContainer',
        'addButtonId'   => 'addCourseBundledBtn',
        'idPrefix'      => 'bundled_desc',
        'dividerClass'  => ' courses-section-divider',
        'hint'          => 'Optional — add extra 2-Year Bundled course descriptions if needed',
    ],
    [
        'heading'       => 'Nominal Duration Courses Section',
        'sectionKey'    => 'nominal',
        'titleValue'    => $coursenominaldurationData['course_title'] ?? '',
        'items'         => $nominalFields,
        'containerId'   => 'courseNominalContainer',
        'addButtonId'   => 'addCourseNominalBtn',
        'idPrefix'      => 'nominal_desc',
        'dividerClass'  => ' courses-section-divider',
        'hint'          => 'Optional — add extra Nominal Duration course descriptions if needed',
    ],
    [
        'heading'       => 'Special Training Courses Section',
        'sectionKey'    => 'special',
        'titleValue'    => $coursespecialtrainingData['course_title'] ?? '',
        'items'         => $specialFields,
        'containerId'   => 'courseSpecialContainer',
        'addButtonId'   => 'addCourseSpecialBtn',
        'idPrefix'      => 'special_desc',
        'dividerClass'  => '',
        'hint'          => 'Optional — add extra Special Training course descriptions if needed',
    ],
];
?>

<section id="manage-courses" class="dashboard-section active">

    <div class="section-header">
        <h2>Manage Courses Content</h2>
    </div>
    
    <div class="cms-table-card">
        <div class="cms-card-heading">Static Structural Component Controls</div>
        
        <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="courses-cms-form">
            <input type="hidden" name="action" value="update_courses_cms">
            
            <?php foreach ($courseSectionsMeta as $section): ?>
                <?php
                    $items = !empty($section['items']) ? array_values($section['items']) : [''];
                    $fieldName = $section['sectionKey'] . '[course_desc][]';
                    $titleId = $section['sectionKey'] . '_course_title';
                ?>
                <div class="form-grid<?= $section['dividerClass'] ?>">
                    <h1><?= htmlspecialchars($section['heading']) ?></h1>
                    
                    <div class="form-group">
                        <label for="<?= htmlspecialchars($titleId) ?>">Course Title</label>
                        <input type="text" id="<?= htmlspecialchars($titleId) ?>" name="<?= htmlspecialchars($section['sectionKey'] . '[course_title]') ?>" value="<?= htmlspecialchars($section['titleValue']) ?>" required>
                    </div>

                    <div class="form-grid" id="<?= htmlspecialchars($section['containerId']) ?>" data-field-name="<?= htmlspecialchars($fieldName) ?>" data-label-prefix="Course Description" data-id-prefix="<?= htmlspecialchars($section['idPrefix']) ?>" data-placeholder="Enter optional course description...">
                        <?php foreach ($items as $index => $value): ?>
                            <?php
                                $num = $index + 1;
                                $isPrimary = ($index === 0);
                                $fieldId = $section['idPrefix'] . '_' . $num;
                            ?>
                            <div class="form-group courses-dynamic-field">
                                <div class="courses-field-header">
                                    <label for="<?= htmlspecialchars($fieldId) ?>">
                                        <?= htmlspecialchars('Course Description ' . $num) ?>
                                        <?php if (!$isPrimary): ?>
                                            <span class="courses-optional-badge">(Optional)</span>
                                        <?php endif; ?>
                                    </label>
                                    <?php if (!$isPrimary): ?>
                                        <button type="button" class="courses-remove-field-btn" aria-label="<?= htmlspecialchars('Remove Course Description ' . $num) ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                            Remove
                                        </button>
                                    <?php endif; ?>
                                </div>
                                <textarea id="<?= htmlspecialchars($fieldId) ?>" name="<?= htmlspecialchars($fieldName) ?>"<?= $isPrimary ? ' required' : '' ?> placeholder="<?= $isPrimary ? '' : 'Enter optional course description...' ?>"><?= htmlspecialchars((string)$value) ?></textarea>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="courses-fields-actions">
                        <button type="button" class="courses-add-field-btn" id="<?= htmlspecialchars($section['addButtonId']) ?>" data-container="<?= htmlspecialchars($section['containerId']) ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                            Add Field
                        </button>
                        <span class="courses-optional-hint"><?= htmlspecialchars($section['hint']) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    Update All Course Content
                </button>
            </div>
        </form>
    </div>

</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const reindexCourseFields = (container) => {
            const labelPrefix = container.dataset.labelPrefix || 'Course Description';
            const idPrefix = container.dataset.idPrefix || 'course_desc';
            const fields = container.querySelectorAll('.courses-dynamic-field');

            fields.forEach((fieldEl, index) => {
                const num = index + 1;
                const isPrimary = index === 0;
                const newId = `${idPrefix}_${num}`;
                const labelEl = fieldEl.querySelector('label');
                const textareaEl = fieldEl.querySelector('textarea');
                const removeBtn = fieldEl.querySelector('.courses-remove-field-btn');

                if (labelEl) {
                    labelEl.setAttribute('for', newId);
                    labelEl.textContent = `${labelPrefix} ${num}`;
                    if (!isPrimary) {
                        const badge = document.createElement('span');
                        badge.className = 'courses-optional-badge';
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

        const createCourseOptionalField = (container) => {
            const fieldName = container.dataset.fieldName;
            const labelPrefix = container.dataset.labelPrefix || 'Course Description';
            const idPrefix = container.dataset.idPrefix || 'course_desc';
            const placeholder = container.dataset.placeholder || '';
            const nextNum = container.querySelectorAll('.courses-dynamic-field').length + 1;
            const fieldId = `${idPrefix}_${nextNum}`;

            const wrapper = document.createElement('div');
            wrapper.className = 'form-group courses-dynamic-field';

            const header = document.createElement('div');
            header.className = 'courses-field-header';

            const label = document.createElement('label');
            label.setAttribute('for', fieldId);
            label.textContent = `${labelPrefix} ${nextNum}`;

            const badge = document.createElement('span');
            badge.className = 'courses-optional-badge';
            badge.textContent = ' (Optional)';
            label.appendChild(badge);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'courses-remove-field-btn';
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

        document.querySelectorAll('#manage-courses .courses-add-field-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const containerId = btn.getAttribute('data-container');
                const container = containerId ? document.getElementById(containerId) : null;
                if (!container) return;

                const { wrapper, textarea } = createCourseOptionalField(container);
                container.appendChild(wrapper);
                textarea.focus();
            });
        });

        const coursesForm = document.querySelector('#manage-courses .courses-cms-form');
        if (coursesForm) {
            coursesForm.addEventListener('click', (e) => {
                const removeBtn = e.target.closest('.courses-remove-field-btn');
                if (!removeBtn) return;

                const fieldEl = removeBtn.closest('.courses-dynamic-field');
                const container = fieldEl ? fieldEl.parentElement : null;
                if (fieldEl && container) {
                    fieldEl.remove();
                    reindexCourseFields(container);
                }
            });
        }
    });
</script>