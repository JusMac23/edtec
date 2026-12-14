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
        'dividerClass'  => ' pb-6 border-b border-slate-200 dark:border-white/10',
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
        'dividerClass'  => ' pb-6 border-b border-slate-200 dark:border-white/10',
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

<section id="manage-courses" class="dashboard-section hidden opacity-0 translate-y-2.5 transition-[opacity,transform] duration-300 ease-in-out [&.active]:block [&.active]:opacity-100 [&.active]:translate-none [&.active]:animate-dash-reveal">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-50 m-0">Manage Courses Content</h2>
    </div>
    
    <div class="font-sans bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-[10px] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] overflow-hidden">
        <div class="py-5 px-6 border-b border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-slate-800 text-lg font-semibold text-slate-900 dark:text-slate-50 m-0">Static Structural Component Controls</div>
        
        <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="courses-cms-form p-6 flex flex-col gap-8 max-[768px]:gap-6 max-[768px]:p-4 [&_.form-group]:flex [&_.form-group]:flex-col [&_.form-group]:gap-2 [&_.form-group_label]:text-sm [&_.form-group_label]:font-semibold [&_.form-group_label]:text-slate-900 dark:[&_.form-group_label]:text-slate-50 [&_.form-group_textarea]:w-full [&_.form-group_textarea]:py-[0.625rem] [&_.form-group_textarea]:px-[0.875rem] [&_.form-group_textarea]:border [&_.form-group_textarea]:border-slate-200 dark:[&_.form-group_textarea]:border-white/14 [&_.form-group_textarea]:rounded-md [&_.form-group_textarea]:font-sans [&_.form-group_textarea]:text-sm [&_.form-group_textarea]:text-slate-900 dark:[&_.form-group_textarea]:text-slate-50 [&_.form-group_textarea]:bg-white dark:[&_.form-group_textarea]:bg-slate-950 [&_.form-group_textarea]:box-border [&_.form-group_textarea]:min-h-[100px] [&_.form-group_textarea]:resize-y [&_.form-group_textarea]:transition-all [&_.form-group_textarea]:duration-200 [&_.form-group_textarea:focus]:outline-none [&_.form-group_textarea:focus]:border-blue-600 dark:[&_.form-group_textarea:focus]:border-indigo-500 [&_.form-group_textarea:focus]:shadow-[0_0_0_3px_rgba(37,99,235,0.15)] [&_.courses-field-header]:flex [&_.courses-field-header]:items-center [&_.courses-field-header]:justify-between [&_.courses-field-header]:gap-2 [&_.courses-field-header]:flex-wrap [&_.courses-optional-badge]:text-xs [&_.courses-optional-badge]:font-medium [&_.courses-optional-badge]:text-slate-500 dark:[&_.courses-optional-badge]:text-slate-400 [&_.courses-optional-badge]:ml-1 [&_.courses-remove-field-btn]:inline-flex [&_.courses-remove-field-btn]:items-center [&_.courses-remove-field-btn]:gap-1 [&_.courses-remove-field-btn]:py-1 [&_.courses-remove-field-btn]:px-[0.55rem] [&_.courses-remove-field-btn]:border [&_.courses-remove-field-btn]:border-slate-200 dark:[&_.courses-remove-field-btn]:border-white/12 [&_.courses-remove-field-btn]:bg-white dark:[&_.courses-remove-field-btn]:bg-slate-800 [&_.courses-remove-field-btn]:text-slate-500 dark:[&_.courses-remove-field-btn]:text-slate-300 [&_.courses-remove-field-btn]:font-sans [&_.courses-remove-field-btn]:text-xs [&_.courses-remove-field-btn]:font-semibold [&_.courses-remove-field-btn]:rounded-md [&_.courses-remove-field-btn]:cursor-pointer [&_.courses-remove-field-btn]:transition-all [&_.courses-remove-field-btn]:duration-200 hover:[&_.courses-remove-field-btn]:border-red-500 hover:[&_.courses-remove-field-btn]:text-red-600 hover:[&_.courses-remove-field-btn]:bg-red-50 dark:hover:[&_.courses-remove-field-btn]:bg-red-500/16 dark:hover:[&_.courses-remove-field-btn]:text-red-300 dark:hover:[&_.courses-remove-field-btn]:border-red-500/35">
            <input type="hidden" name="action" value="update_courses_cms">
            
            <?php foreach ($courseSectionsMeta as $section): ?>
                <?php
                    $items = !empty($section['items']) ? array_values($section['items']) : [''];
                    $fieldName = $section['sectionKey'] . '[course_desc][]';
                    $titleId = $section['sectionKey'] . '_course_title';
                ?>
                <div class="flex flex-col gap-5<?= $section['dividerClass'] ?>">
                    <h1 class="text-lg font-semibold text-blue-600 dark:text-indigo-300 mt-0 mb-2 pb-2 border-b border-slate-200 dark:border-white/10"><?= htmlspecialchars($section['heading']) ?></h1>
                    
                    <div class="form-group">
                        <label for="<?= htmlspecialchars($titleId) ?>">Course Title</label>
                        <input type="text" id="<?= htmlspecialchars($titleId) ?>" name="<?= htmlspecialchars($section['sectionKey'] . '[course_title]') ?>" class="w-full py-[0.625rem] px-[0.875rem] border border-slate-200 dark:border-white/14 rounded-md font-sans text-sm text-slate-900 dark:text-slate-50 bg-white dark:bg-slate-950 box-border transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] focus:outline-none focus:border-blue-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.15)]" value="<?= htmlspecialchars($section['titleValue']) ?>" required>
                    </div>

                    <div class="flex flex-col gap-5" id="<?= htmlspecialchars($section['containerId']) ?>" data-field-name="<?= htmlspecialchars($fieldName) ?>" data-label-prefix="Course Description" data-id-prefix="<?= htmlspecialchars($section['idPrefix']) ?>" data-placeholder="Enter optional course description...">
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

                    <div class="flex items-center gap-3 flex-wrap mt-1">
                        <button type="button" class="courses-add-field-btn inline-flex items-center gap-[0.4rem] py-2 px-[0.95rem] border border-dashed border-blue-600 dark:border-indigo-500 bg-blue-50 dark:bg-indigo-500/16 text-blue-600 dark:text-indigo-300 font-sans text-[0.85rem] font-semibold rounded-md cursor-pointer transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] hover:bg-blue-600 dark:hover:bg-indigo-500 hover:text-white hover:border-solid" id="<?= htmlspecialchars($section['addButtonId']) ?>" data-container="<?= htmlspecialchars($section['containerId']) ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                            Add Field
                        </button>
                        <span class="text-[0.8rem] text-slate-500 dark:text-slate-400"><?= htmlspecialchars($section['hint']) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="text-right mt-2 border-t border-slate-200 dark:border-white/10 pt-6">
                <button type="submit" class="inline-flex items-center justify-center py-[0.625rem] px-6 border-0 bg-blue-600 dark:bg-indigo-500 text-white font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] hover:bg-blue-700 dark:hover:bg-indigo-400 hover:-translate-y-px">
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