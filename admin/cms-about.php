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

$aboutInputClasses = "w-full py-[0.625rem] px-[0.875rem] border border-slate-200 dark:border-white/14 rounded-md font-sans text-sm text-slate-900 dark:text-slate-50 bg-white dark:bg-slate-950 box-border transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] focus:outline-none focus:border-blue-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.15)]";
$aboutLabelClasses = "text-sm font-semibold text-slate-900 dark:text-slate-50";
$aboutAddBtnClasses = "inline-flex items-center gap-[0.4rem] py-2 px-[0.95rem] border border-dashed border-blue-600 dark:border-indigo-500 bg-blue-50 dark:bg-indigo-500/16 text-blue-600 dark:text-indigo-300 font-sans text-[0.85rem] font-semibold rounded-md cursor-pointer transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] hover:bg-blue-600 dark:hover:bg-indigo-500 hover:text-white hover:border-solid";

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

<section id="manage-about" class="dashboard-section hidden opacity-0 translate-y-2.5 transition-[opacity,transform] duration-300 ease-in-out [&.active]:block [&.active]:opacity-100 [&.active]:translate-none [&.active]:animate-dash-reveal">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-50 m-0">Manage About Us Content</h2>
    </div>
    
    <div class="font-sans bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-[10px] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] overflow-hidden">
        <div class="py-5 px-6 border-b border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-slate-800 text-lg font-semibold text-slate-900 dark:text-slate-50 m-0">Static Structural Component Controls</div>
        <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="about-cms-form p-6 flex flex-col gap-8 max-[768px]:gap-6 max-[768px]:p-4 [&_.form-group]:flex [&_.form-group]:flex-col [&_.form-group]:gap-2 [&_.form-group_label]:text-sm [&_.form-group_label]:font-semibold [&_.form-group_label]:text-slate-900 dark:[&_.form-group_label]:text-slate-50 [&_.form-group_textarea]:w-full [&_.form-group_textarea]:py-[0.625rem] [&_.form-group_textarea]:px-[0.875rem] [&_.form-group_textarea]:border [&_.form-group_textarea]:border-slate-200 dark:[&_.form-group_textarea]:border-white/14 [&_.form-group_textarea]:rounded-md [&_.form-group_textarea]:font-sans [&_.form-group_textarea]:text-sm [&_.form-group_textarea]:text-slate-900 dark:[&_.form-group_textarea]:text-slate-50 [&_.form-group_textarea]:bg-white dark:[&_.form-group_textarea]:bg-slate-950 [&_.form-group_textarea]:box-border [&_.form-group_textarea]:min-h-[120px] [&_.form-group_textarea]:resize-y [&_.form-group_textarea]:transition-all [&_.form-group_textarea]:duration-200 [&_.form-group_textarea:focus]:outline-none [&_.form-group_textarea:focus]:border-blue-600 dark:[&_.form-group_textarea:focus]:border-indigo-500 [&_.form-group_textarea:focus]:shadow-[0_0_0_3px_rgba(37,99,235,0.15)] [&_.about-field-header]:flex [&_.about-field-header]:items-center [&_.about-field-header]:justify-between [&_.about-field-header]:gap-2 [&_.about-field-header]:flex-wrap [&_.about-optional-badge]:text-xs [&_.about-optional-badge]:font-medium [&_.about-optional-badge]:text-slate-500 dark:[&_.about-optional-badge]:text-slate-400 [&_.about-optional-badge]:ml-1 [&_.about-remove-field-btn]:inline-flex [&_.about-remove-field-btn]:items-center [&_.about-remove-field-btn]:gap-1 [&_.about-remove-field-btn]:py-1 [&_.about-remove-field-btn]:px-[0.55rem] [&_.about-remove-field-btn]:border [&_.about-remove-field-btn]:border-slate-200 dark:[&_.about-remove-field-btn]:border-white/12 [&_.about-remove-field-btn]:bg-white dark:[&_.about-remove-field-btn]:bg-slate-800 [&_.about-remove-field-btn]:text-slate-500 dark:[&_.about-remove-field-btn]:text-slate-300 [&_.about-remove-field-btn]:font-sans [&_.about-remove-field-btn]:text-xs [&_.about-remove-field-btn]:font-semibold [&_.about-remove-field-btn]:rounded-md [&_.about-remove-field-btn]:cursor-pointer [&_.about-remove-field-btn]:transition-all [&_.about-remove-field-btn]:duration-200 hover:[&_.about-remove-field-btn]:border-red-500 hover:[&_.about-remove-field-btn]:text-red-600 hover:[&_.about-remove-field-btn]:bg-red-50 dark:hover:[&_.about-remove-field-btn]:bg-red-500/16 dark:hover:[&_.about-remove-field-btn]:text-red-300 dark:hover:[&_.about-remove-field-btn]:border-red-500/35">
            <input type="hidden" name="action" value="update_about_cms">
            
            <div class="flex flex-col gap-5">
                <h1 class="text-lg font-semibold text-blue-600 dark:text-indigo-300 mt-0 mb-4 pb-2 border-b border-slate-200 dark:border-white/10">Facts and History Section</h1>
                <div class="flex flex-col gap-2">
                    <label for="hero_title" class="<?= $aboutLabelClasses ?>">About Us Title</label>
                    <input type="text" id="hero_title" name="hero_title" class="<?= $aboutInputClasses ?>" value="<?= htmlspecialchars($aboutData['hero_title'] ?? '') ?>" required>
                </div>
                <div class="flex flex-col gap-5" id="aboutParagraphsContainer" data-field-name="hero_desc[]" data-label-prefix="About Us Paragraph" data-id-prefix="hero_desc" data-placeholder="Enter optional About Us paragraph...">
                    <?php $renderAboutFields($paragraphFields, 'hero_desc[]', 'About Us Paragraph', 'hero_desc', 'Enter optional About Us paragraph...'); ?>
                </div>
                <div class="flex items-center gap-3 flex-wrap mt-1">
                    <button type="button" class="about-add-field-btn <?= $aboutAddBtnClasses ?>" id="addAboutParagraphBtn" data-container="aboutParagraphsContainer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        Add Field
                    </button>
                    <span class="text-[0.8rem] text-slate-500 dark:text-slate-400">Optional — add extra About Us paragraphs if needed</span>
                </div>
            </div>

            <div class="flex flex-col gap-5">
                <h1 class="text-lg font-semibold text-blue-600 dark:text-indigo-300 mt-0 mb-4 pb-2 border-b border-slate-200 dark:border-white/10">Mission Vision Section</h1>
                <div class="grid grid-cols-2 gap-6 items-start max-[768px]:grid-cols-1">
                    <div class="flex flex-col gap-2">
                        <label for="mission_title" class="<?= $aboutLabelClasses ?>">Mission Section Heading</label>
                        <input type="text" id="mission_title" name="mission_title" class="<?= $aboutInputClasses ?>" value="<?= htmlspecialchars($aboutData['mission_title'] ?? '') ?>" required>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="vision_title" class="<?= $aboutLabelClasses ?>">Vision Section Heading</label>
                        <input type="text" id="vision_title" name="vision_title" class="<?= $aboutInputClasses ?>" value="<?= htmlspecialchars($aboutData['vision_title'] ?? '') ?>" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6 items-start max-[768px]:grid-cols-1">
                    <div>
                        <div class="form-group mb-[15px]">
                            <label for="mission_p">Mission Content</label>
                            <textarea id="mission_p" name="mission_p" required><?= htmlspecialchars($aboutData['mission_p'] ?? '') ?></textarea>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="mission_img_file" class="<?= $aboutLabelClasses ?>">Mission Component Image File</label>
                            <input type="file" id="mission_img_file" name="mission_img_file" class="text-sm text-slate-600 dark:text-slate-300 py-1 px-0" accept="image/*">
                            <?php if (!empty($aboutData['mission_img']) && file_exists($aboutData['mission_img'])): ?>
                                <div class="mt-2 p-3 border border-slate-200 dark:border-white/10 rounded-md bg-slate-50 dark:bg-slate-800 flex items-center gap-4 text-[0.8rem] text-slate-600 dark:text-slate-300">
                                    <img class="max-w-[60px] max-h-[60px] rounded object-cover border border-slate-200 dark:border-white/10" src="<?= htmlspecialchars($aboutData['mission_img']) ?>" alt="Mission Asset">
                                    <span>Active image stored: <br><strong><?= htmlspecialchars(basename($aboutData['mission_img'])) ?></strong></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <div class="form-group mb-[15px]">
                            <label for="vision_p">Vision Content</label>
                            <textarea id="vision_p" name="vision_p" required><?= htmlspecialchars($aboutData['vision_p'] ?? '') ?></textarea>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="vision_img_file" class="<?= $aboutLabelClasses ?>">Vision Component Image File</label>
                            <input type="file" id="vision_img_file" name="vision_img_file" class="text-sm text-slate-600 dark:text-slate-300 py-1 px-0" accept="image/*">
                            <?php if (!empty($aboutData['vision_img']) && file_exists($aboutData['vision_img'])): ?>
                                <div class="mt-2 p-3 border border-slate-200 dark:border-white/10 rounded-md bg-slate-50 dark:bg-slate-800 flex items-center gap-4 text-[0.8rem] text-slate-600 dark:text-slate-300">
                                    <img class="max-w-[60px] max-h-[60px] rounded object-cover border border-slate-200 dark:border-white/10" src="<?= htmlspecialchars($aboutData['vision_img']) ?>" alt="Vision Asset">
                                    <span>Active image stored: <br><strong><?= htmlspecialchars(basename($aboutData['vision_img'])) ?></strong></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-5">
                <h1 class="text-lg font-semibold text-blue-600 dark:text-indigo-300 mt-0 mb-4 pb-2 border-b border-slate-200 dark:border-white/10">Goals Section</h1>
                <div class="flex flex-col gap-2">
                    <label for="goals_title" class="<?= $aboutLabelClasses ?>">Goals Title</label>
                    <input type="text" id="goals_title" name="goals_title" class="<?= $aboutInputClasses ?>" value="<?= htmlspecialchars($aboutData['goals_title'] ?? '') ?>" required>
                </div>
                
                <div class="grid grid-cols-2 gap-6 items-start max-[768px]:grid-cols-1" id="aboutGoalsContainer" data-field-name="goals_p[]" data-label-prefix="Goal" data-id-prefix="goals_p" data-placeholder="Enter optional goal...">
                    <?php $renderAboutFields($goalFields, 'goals_p[]', 'Goal', 'goals_p', 'Enter optional goal...'); ?>
                </div>
                <div class="flex items-center gap-3 flex-wrap mt-1">
                    <button type="button" class="about-add-field-btn <?= $aboutAddBtnClasses ?>" id="addAboutGoalBtn" data-container="aboutGoalsContainer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        Add Field
                    </button>
                    <span class="text-[0.8rem] text-slate-500 dark:text-slate-400">Optional — add extra goals if needed</span>
                </div>
            </div>

            <div class="flex flex-col gap-5">
                <h1 class="text-lg font-semibold text-blue-600 dark:text-indigo-300 mt-0 mb-4 pb-2 border-b border-slate-200 dark:border-white/10">Tagline Section</h1>
                <div class="flex flex-col gap-2">
                    <label for="tagline_title" class="<?= $aboutLabelClasses ?>">Tagline Title</label>
                    <input type="text" id="tagline_title" name="tagline_title" class="<?= $aboutInputClasses ?>" value="<?= htmlspecialchars($aboutData['tagline_title'] ?? '') ?>" required>
                </div>
                
                <div class="grid grid-cols-2 gap-6 items-start max-[768px]:grid-cols-1" id="aboutTaglinesContainer" data-field-name="tagline_p[]" data-label-prefix="Tagline" data-id-prefix="tagline_p" data-placeholder="Enter optional tagline...">
                    <?php $renderAboutFields($taglineFields, 'tagline_p[]', 'Tagline', 'tagline_p', 'Enter optional tagline...'); ?>
                </div>
                <div class="flex items-center gap-3 flex-wrap mt-1">
                    <button type="button" class="about-add-field-btn <?= $aboutAddBtnClasses ?>" id="addAboutTaglineBtn" data-container="aboutTaglinesContainer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        Add Field
                    </button>
                    <span class="text-[0.8rem] text-slate-500 dark:text-slate-400">Optional — add extra taglines if needed</span>
                </div>
            </div>

            <div class="text-right mt-2.5 border-t border-slate-200 dark:border-white/10 pt-6">
                <button type="submit" class="inline-flex items-center justify-center py-[0.625rem] px-6 border-0 bg-blue-600 dark:bg-indigo-500 text-white font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] hover:bg-blue-700 dark:hover:bg-indigo-400 hover:-translate-y-px">Update About Fields</button>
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