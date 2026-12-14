<?php
$fallbackPolicyList = function(array $data): array {
    $items = [(string)($data['policy_desc1'] ?? '')];
    for ($i = 2; $i <= 4; $i++) {
        $val = (string)($data['policy_desc' . $i] ?? '');
        if (trim($val) !== '') {
            $items[] = $val;
        }
    }
    return $items;
};

$policyFieldItems = isset($policyDescriptions) && is_array($policyDescriptions)
    ? $policyDescriptions
    : $fallbackPolicyList($policyData ?? []);
if (empty($policyFieldItems)) {
    $policyFieldItems = [''];
}
?>

<section id="manage-administrative" class="dashboard-section hidden opacity-0 translate-y-2.5 transition-[opacity,transform] duration-300 ease-in-out [&.active]:block [&.active]:opacity-100 [&.active]:translate-none [&.active]:animate-dash-reveal">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-50 m-0">Manage Policy and Guidelines Content</h2>
    </div>
    
    <div class="font-sans bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-[10px] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] overflow-hidden">
        <div class="py-5 px-6 border-b border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-slate-800 text-lg font-semibold text-slate-900 dark:text-slate-50 m-0">Static Structural Component Controls</div>
        <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="policy-cms-form p-6 flex flex-col gap-8 max-[768px]:gap-6 max-[768px]:p-4 [&_.form-group]:flex [&_.form-group]:flex-col [&_.form-group]:gap-2 [&_.form-group_label]:text-sm [&_.form-group_label]:font-semibold [&_.form-group_label]:text-slate-900 dark:[&_.form-group_label]:text-slate-50 [&_.form-group_textarea]:w-full [&_.form-group_textarea]:py-[0.625rem] [&_.form-group_textarea]:px-[0.875rem] [&_.form-group_textarea]:border [&_.form-group_textarea]:border-slate-200 dark:[&_.form-group_textarea]:border-white/14 [&_.form-group_textarea]:rounded-md [&_.form-group_textarea]:font-sans [&_.form-group_textarea]:text-sm [&_.form-group_textarea]:text-slate-900 dark:[&_.form-group_textarea]:text-slate-50 [&_.form-group_textarea]:bg-white dark:[&_.form-group_textarea]:bg-slate-950 [&_.form-group_textarea]:box-border [&_.form-group_textarea]:min-h-[120px] [&_.form-group_textarea]:resize-y [&_.form-group_textarea]:transition-all [&_.form-group_textarea]:duration-200 [&_.form-group_textarea:focus]:outline-none [&_.form-group_textarea:focus]:border-blue-600 dark:[&_.form-group_textarea:focus]:border-indigo-500 [&_.form-group_textarea:focus]:shadow-[0_0_0_3px_rgba(37,99,235,0.15)] [&_.policy-field-header]:flex [&_.policy-field-header]:items-center [&_.policy-field-header]:justify-between [&_.policy-field-header]:gap-2 [&_.policy-field-header]:flex-wrap [&_.policy-optional-badge]:text-xs [&_.policy-optional-badge]:font-medium [&_.policy-optional-badge]:text-slate-500 dark:[&_.policy-optional-badge]:text-slate-400 [&_.policy-optional-badge]:ml-1 [&_.policy-remove-field-btn]:inline-flex [&_.policy-remove-field-btn]:items-center [&_.policy-remove-field-btn]:gap-1 [&_.policy-remove-field-btn]:py-1 [&_.policy-remove-field-btn]:px-[0.55rem] [&_.policy-remove-field-btn]:border [&_.policy-remove-field-btn]:border-slate-200 dark:[&_.policy-remove-field-btn]:border-white/12 [&_.policy-remove-field-btn]:bg-white dark:[&_.policy-remove-field-btn]:bg-slate-800 [&_.policy-remove-field-btn]:text-slate-500 dark:[&_.policy-remove-field-btn]:text-slate-300 [&_.policy-remove-field-btn]:font-sans [&_.policy-remove-field-btn]:text-xs [&_.policy-remove-field-btn]:font-semibold [&_.policy-remove-field-btn]:rounded-md [&_.policy-remove-field-btn]:cursor-pointer [&_.policy-remove-field-btn]:transition-all [&_.policy-remove-field-btn]:duration-200 hover:[&_.policy-remove-field-btn]:border-red-500 hover:[&_.policy-remove-field-btn]:text-red-600 hover:[&_.policy-remove-field-btn]:bg-red-50 dark:hover:[&_.policy-remove-field-btn]:bg-red-500/16 dark:hover:[&_.policy-remove-field-btn]:text-red-300 dark:hover:[&_.policy-remove-field-btn]:border-red-500/35">
            <input type="hidden" name="action" value="update_policy_cms">
            
            <div class="flex flex-col gap-5">
                <h1 class="text-lg font-semibold text-blue-600 dark:text-indigo-300 mt-0 mb-4 pb-2 border-b border-slate-200 dark:border-white/10">Administrative Rules</h1>
                
                <div class="form-group">
                    <label for="policy_title">Policy Title</label>
                    <input type="text" id="policy_title" name="policy_title" class="w-full py-[0.625rem] px-[0.875rem] border border-slate-200 dark:border-white/14 rounded-md font-sans text-sm text-slate-900 dark:text-slate-50 bg-white dark:bg-slate-950 box-border transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] focus:outline-none focus:border-blue-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.15)]" value="<?= htmlspecialchars($policyData['policy_title'] ?? '') ?>" required>
                </div>
                
                <div class="flex flex-col gap-5" id="policyDescriptionsContainer" data-field-name="policy_desc[]" data-label-prefix="Policy Description" data-id-prefix="policy_desc" data-placeholder="Enter optional policy description...">
                    <?php foreach (array_values($policyFieldItems) as $index => $value): ?>
                        <?php
                            $num = $index + 1;
                            $isPrimary = ($index === 0);
                            $fieldId = 'policy_desc_' . $num;
                        ?>
                        <div class="form-group policy-dynamic-field">
                            <div class="policy-field-header">
                                <label for="<?= htmlspecialchars($fieldId) ?>">
                                    <?= htmlspecialchars('Policy Description ' . $num) ?>
                                    <?php if (!$isPrimary): ?>
                                        <span class="policy-optional-badge">(Optional)</span>
                                    <?php endif; ?>
                                </label>
                                <?php if (!$isPrimary): ?>
                                    <button type="button" class="policy-remove-field-btn" aria-label="<?= htmlspecialchars('Remove Policy Description ' . $num) ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                        Remove
                                    </button>
                                <?php endif; ?>
                            </div>
                            <textarea id="<?= htmlspecialchars($fieldId) ?>" name="policy_desc[]"<?= $isPrimary ? ' required' : '' ?> placeholder="<?= $isPrimary ? '' : 'Enter optional policy description...' ?>"><?= htmlspecialchars((string)$value) ?></textarea>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex items-center gap-3 flex-wrap mt-1">
                    <button type="button" class="inline-flex items-center gap-[0.4rem] py-2 px-[0.95rem] border border-dashed border-blue-600 dark:border-indigo-500 bg-blue-50 dark:bg-indigo-500/16 text-blue-600 dark:text-indigo-300 font-sans text-[0.85rem] font-semibold rounded-md cursor-pointer transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] hover:bg-blue-600 dark:hover:bg-indigo-500 hover:text-white hover:border-solid" id="addPolicyDescriptionBtn" data-container="policyDescriptionsContainer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        Add Field
                    </button>
                    <span class="text-[0.8rem] text-slate-500 dark:text-slate-400">Optional — add extra policy descriptions if needed</span>
                </div>
            </div>

            <!-- Styled matching the submit button container in the previous pages -->
            <div class="text-right mt-2.5 border-t border-slate-200 dark:border-white/10 pt-6">
                <button type="submit" class="inline-flex items-center justify-center py-[0.625rem] px-6 border-0 bg-blue-600 dark:bg-indigo-500 text-white font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] hover:bg-blue-700 dark:hover:bg-indigo-400 hover:-translate-y-px">Update Policy Fields</button>
            </div>
        </form>
    </div>

</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const reindexPolicyFields = (container) => {
            const labelPrefix = container.dataset.labelPrefix || 'Policy Description';
            const idPrefix = container.dataset.idPrefix || 'policy_desc';
            const fields = container.querySelectorAll('.policy-dynamic-field');

            fields.forEach((fieldEl, index) => {
                const num = index + 1;
                const isPrimary = index === 0;
                const newId = `${idPrefix}_${num}`;
                const labelEl = fieldEl.querySelector('label');
                const textareaEl = fieldEl.querySelector('textarea');
                const removeBtn = fieldEl.querySelector('.policy-remove-field-btn');

                if (labelEl) {
                    labelEl.setAttribute('for', newId);
                    labelEl.textContent = `${labelPrefix} ${num}`;
                    if (!isPrimary) {
                        const badge = document.createElement('span');
                        badge.className = 'policy-optional-badge';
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

        const createPolicyOptionalField = (container) => {
            const fieldName = container.dataset.fieldName || 'policy_desc[]';
            const labelPrefix = container.dataset.labelPrefix || 'Policy Description';
            const idPrefix = container.dataset.idPrefix || 'policy_desc';
            const placeholder = container.dataset.placeholder || '';
            const nextNum = container.querySelectorAll('.policy-dynamic-field').length + 1;
            const fieldId = `${idPrefix}_${nextNum}`;

            const wrapper = document.createElement('div');
            wrapper.className = 'form-group policy-dynamic-field';

            const header = document.createElement('div');
            header.className = 'policy-field-header';

            const label = document.createElement('label');
            label.setAttribute('for', fieldId);
            label.textContent = `${labelPrefix} ${nextNum}`;

            const badge = document.createElement('span');
            badge.className = 'policy-optional-badge';
            badge.textContent = ' (Optional)';
            label.appendChild(badge);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'policy-remove-field-btn';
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

        const addBtn = document.getElementById('addPolicyDescriptionBtn');
        if (addBtn) {
            addBtn.addEventListener('click', () => {
                const containerId = addBtn.getAttribute('data-container');
                const container = containerId ? document.getElementById(containerId) : null;
                if (!container) return;

                const { wrapper, textarea } = createPolicyOptionalField(container);
                container.appendChild(wrapper);
                textarea.focus();
            });
        }

        const policyForm = document.querySelector('#manage-administrative .policy-cms-form');
        if (policyForm) {
            policyForm.addEventListener('click', (e) => {
                const removeBtn = e.target.closest('.policy-remove-field-btn');
                if (!removeBtn) return;

                const fieldEl = removeBtn.closest('.policy-dynamic-field');
                const container = fieldEl ? fieldEl.parentElement : null;
                if (fieldEl && container) {
                    fieldEl.remove();
                    reindexPolicyFields(container);
                }
            });
        }
    });
</script>