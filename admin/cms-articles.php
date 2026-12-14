<?php
$articleInputClasses = "w-full py-[0.625rem] px-[0.875rem] border border-slate-200 dark:border-white/14 rounded-md font-sans text-sm text-slate-900 dark:text-slate-50 bg-white dark:bg-slate-950 box-border transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] focus:outline-none focus:border-blue-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.15)]";
$articleLabelClasses = "text-sm font-semibold text-slate-900 dark:text-slate-50";
?>

<section id="manage-articles" class="dashboard-section active hidden opacity-0 translate-y-2.5 transition-[opacity,transform] duration-300 ease-in-out [&.active]:block [&.active]:opacity-100 [&.active]:translate-none [&.active]:animate-dash-reveal">

    <div class="flex justify-between items-center mb-6 gap-4 flex-wrap max-[640px]:flex-col max-[640px]:items-stretch">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-50 m-0">Manage Articles Content</h2>
        <button class="inline-flex items-center gap-2 bg-blue-600 dark:bg-indigo-500 text-white border-0 rounded-md py-[0.625rem] px-[1.125rem] text-sm font-semibold cursor-pointer transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] hover:bg-blue-700 dark:hover:bg-indigo-400 hover:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06)] hover:-translate-y-px max-[640px]:justify-center" id="modalOpenBtn" aria-label="Create New Post">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-[18px] h-[18px] stroke-current">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            <span class="font-sans">Create New Article</span>
        </button>
    </div>
    
    <div class="font-sans bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-[10px] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] overflow-hidden">
        <?php if (!empty($posts) && is_array($posts)): ?>
            <div class="w-full overflow-x-auto [-webkit-overflow-scrolling:touch]">
                <table class="cms-table w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-white/10">
                            <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Article Identifier / Title</th>
                            <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Author Identity</th>
                            <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Publication Date &amp; Time</th>
                            <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap">Status State</th>
                            <th class="py-[0.875rem] px-4 font-semibold text-slate-600 dark:text-slate-300 uppercase text-xs tracking-[0.05em] whitespace-nowrap text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $post): ?>
                            <tr class="group transition-colors duration-150 hover:bg-slate-50 dark:hover:bg-slate-800/60 [&:not(:last-child)>td]:border-b [&:not(:last-child)>td]:border-slate-200 dark:[&:not(:last-child)>td]:border-white/10">
                                <td class="p-4 text-slate-600 dark:text-slate-300 align-middle">
                                    <strong class="text-slate-900 dark:text-slate-50 font-semibold"><?= htmlspecialchars($post['title'] ?? 'Untitled Link') ?></strong>
                                    <div class="text-[0.8rem] text-slate-500 dark:text-slate-400 mt-0.5">Slug: <?= htmlspecialchars($post['slug'] ?? '') ?></div>
                                </td>
                                <td class="p-4 text-slate-600 dark:text-slate-300 align-middle"><?= htmlspecialchars(trim(($post['first_name'] ?? '') . ' ' . ($post['last_name'] ?? ''))) ?: 'Unknown System Author' ?></td>
                                <td class="p-4 text-slate-600 dark:text-slate-300 align-middle"><?= !empty($post['published_at']) ? date('M d, Y | h:i A', strtotime($post['published_at'])) : 'Pending Timestamp' ?></td>
                                <td class="p-4 text-slate-600 dark:text-slate-300 align-middle"><span class="inline-block py-1 px-[0.625rem] rounded-full text-xs font-semibold capitalize bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-white/12"><?= htmlspecialchars($post['status'] ?? 'Draft') ?></span></td>
                                <td class="p-4 text-slate-600 dark:text-slate-300 align-middle">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="dashboard.php?edit_id=<?= (int)$post['id'] ?>" class="inline-flex items-center justify-center w-[34px] h-[34px] rounded-md border border-slate-200 dark:border-white/12 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 cursor-pointer no-underline transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] hover:border-blue-600 dark:hover:border-indigo-400 hover:text-blue-600 dark:hover:text-indigo-300 hover:bg-blue-50 dark:hover:bg-indigo-500/16" title="Edit">
                                            <span class="material-symbols-outlined !text-[18px]">edit</span>
                                        </a>
                                        <form action="dashboard.php" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to permanently erase this article? This action cannot be undone.');">
                                            <input type="hidden" name="action" value="delete_post">
                                            <input type="hidden" name="post_id" value="<?= (int)($post['id'] ?? 0) ?>">
                                            <button type="submit" class="inline-flex items-center justify-center w-[34px] h-[34px] rounded-md border border-slate-200 dark:border-white/12 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 cursor-pointer no-underline transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] hover:border-red-500 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-500/16 dark:hover:text-red-300 dark:hover:border-red-500/35" title="Delete">
                                                <span class="material-symbols-outlined !text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- CMS Table Pagination Bar -->
            <div class="flex items-center justify-between py-[0.875rem] px-5 border-t border-slate-200 dark:border-white/10 bg-white dark:bg-slate-900 flex-wrap gap-4 text-sm text-slate-600 dark:text-slate-300 max-[640px]:flex-col max-[640px]:items-center max-[640px]:text-center max-[640px]:justify-center" id="tablePagination">
                <div class="flex items-center gap-2 font-medium text-[0.85rem]">
                    <label for="rowsPerPageSelect">Show</label>
                    <select id="rowsPerPageSelect" class="py-1.5 px-[0.625rem] border border-slate-200 dark:border-white/12 rounded-md bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-50 text-[0.85rem] font-semibold cursor-pointer transition-all duration-200 outline-none focus:border-blue-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.15)]">
                        <option value="10" selected>10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                    <span>entries</span>
                </div>

                <div class="text-slate-500 dark:text-slate-400 text-[0.85rem] font-medium" id="paginationInfo">
                    Showing 1 to 10 of 0 entries
                </div>

                <div class="flex items-center gap-1.5 max-[640px]:w-full max-[640px]:justify-center">
                    <button type="button" class="inline-flex items-center justify-center gap-1 py-1.5 px-3 border border-slate-200 dark:border-white/12 rounded-md bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[0.85rem] font-semibold cursor-pointer transition-all duration-200 select-none hover:not-disabled:border-blue-600 dark:hover:not-disabled:border-indigo-400 hover:not-disabled:text-blue-600 dark:hover:not-disabled:text-indigo-300 hover:not-disabled:bg-blue-50 dark:hover:not-disabled:bg-indigo-500/16 disabled:opacity-40 disabled:cursor-not-allowed" id="prevPageBtn" disabled aria-label="Previous Page">
                        <span class="material-symbols-outlined !text-[18px]">chevron_left</span>
                    </button>
                    
                    <div class="flex items-center gap-1 [&_.page-num-btn]:inline-flex [&_.page-num-btn]:items-center [&_.page-num-btn]:justify-center [&_.page-num-btn]:min-w-[32px] [&_.page-num-btn]:h-8 [&_.page-num-btn]:px-1.5 [&_.page-num-btn]:border [&_.page-num-btn]:border-slate-200 dark:[&_.page-num-btn]:border-white/12 [&_.page-num-btn]:rounded-md [&_.page-num-btn]:bg-white dark:[&_.page-num-btn]:bg-slate-800 [&_.page-num-btn]:text-slate-600 dark:[&_.page-num-btn]:text-slate-300 [&_.page-num-btn]:text-[0.85rem] [&_.page-num-btn]:font-semibold [&_.page-num-btn]:cursor-pointer [&_.page-num-btn]:transition-all [&_.page-num-btn]:duration-200 hover:[&_.page-num-btn]:border-blue-600 dark:hover:[&_.page-num-btn]:border-indigo-400 hover:[&_.page-num-btn]:text-blue-600 dark:hover:[&_.page-num-btn]:text-indigo-300 hover:[&_.page-num-btn]:bg-blue-50 dark:hover:[&_.page-num-btn]:bg-indigo-500/16 [&_.page-num-btn.active]:!bg-blue-600 dark:[&_.page-num-btn.active]:!bg-indigo-500 [&_.page-num-btn.active]:!text-white [&_.page-num-btn.active]:!border-blue-600 dark:[&_.page-num-btn.active]:!border-indigo-500" id="paginationNumbers"></div>

                    <button type="button" class="inline-flex items-center justify-center gap-1 py-1.5 px-3 border border-slate-200 dark:border-white/12 rounded-md bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[0.85rem] font-semibold cursor-pointer transition-all duration-200 select-none hover:not-disabled:border-blue-600 dark:hover:not-disabled:border-indigo-400 hover:not-disabled:text-blue-600 dark:hover:not-disabled:text-indigo-300 hover:not-disabled:bg-blue-50 dark:hover:not-disabled:bg-indigo-500/16 disabled:opacity-40 disabled:cursor-not-allowed" id="nextPageBtn" disabled aria-label="Next Page">
                        <span class="material-symbols-outlined !text-[18px]">chevron_right</span>
                    </button>
                </div>
            </div>

        <?php else: ?>
            <div class="w-full overflow-x-auto [-webkit-overflow-scrolling:touch]">
                <div class="p-10 text-center text-slate-500 dark:text-slate-400">
                    <span class="material-symbols-outlined !text-[48px] text-slate-400 dark:text-slate-500 opacity-55 mb-2">auto_stories</span>
                    <h3 class="m-0 text-base text-slate-600 dark:text-slate-300 font-semibold">No entries discovered inside core databases context.</h3>
                    <p class="text-[0.85rem] mt-1 mb-0 text-slate-500 dark:text-slate-400">Click the button above to begin inserting data structures layout content lines.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<div class="article-modal-overlay group/artmodal fixed inset-0 bg-slate-900/50 dark:bg-slate-950/75 backdrop-blur-xs flex items-center justify-center z-[99999] opacity-0 invisible [&.active]:opacity-100 [&.active]:visible transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] p-4 <?= (!empty($modalError) || $isEditMode) ? 'active' : '' ?>" id="postModalOverlay">
    <div class="bg-white dark:bg-slate-900 border border-transparent dark:border-white/10 w-full max-w-[650px] max-h-[90vh] max-[640px]:max-h-[95vh] rounded-2xl shadow-[0_10px_25px_-5px_rgba(0,0,0,0.1),0_8px_10px_-6px_rgba(0,0,0,0.1)] flex flex-col overflow-hidden scale-95 group-[.active]/artmodal:scale-100 transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)]">
        <div class="flex items-center justify-between py-5 px-6 border-b border-slate-200 dark:border-white/10">
            <h3 class="m-0 text-lg font-semibold text-slate-900 dark:text-slate-50"><?= $isEditMode ? 'Modify Technical Article' : 'Create New Article' ?></h3>
            <button type="button" class="bg-transparent border-0 text-slate-500 dark:text-slate-400 cursor-pointer p-1 rounded-md flex items-center justify-center transition-all duration-200 hover:text-slate-900 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800" id="modalCloseBtn" aria-label="Close Modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        
        <form action="dashboard.php" method="POST" class="p-6 overflow-y-auto flex flex-col gap-5" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?= $isEditMode ? 'edit_post' : 'create_post' ?>">
            <?php if ($isEditMode): ?>
                <input type="hidden" name="post_id" value="<?= (int)$editPostData['id'] ?>">
            <?php endif; ?>

            <?php if (!empty($modalError)): ?>
                <div class="py-[0.875rem] px-4 rounded-md text-sm font-medium bg-red-50 dark:bg-red-500/15 text-red-600 dark:text-red-300 border border-red-300 dark:border-red-500/35">
                    ⚠️ <?= htmlspecialchars($modalError) ?>
                </div>
            <?php endif; ?>
            
            <div class="flex flex-col gap-2">
                <label for="postTitle" class="<?= $articleLabelClasses ?>">Article Title *</label>
                <input type="text" id="postTitle" name="title" class="<?= $articleInputClasses ?>" required placeholder="e.g., Article Title" value="<?= htmlspecialchars($isEditMode ? ($editPostData['title'] ?? '') : ($_POST['title'] ?? '')) ?>">
            </div>

            <div class="flex flex-col gap-2">
                <label class="<?= $articleLabelClasses ?>">Featured Asset Image Target <?= $isEditMode ? '(Optional — Leave blank to retain existing asset)' : '*' ?></label>
                
                <div class="upload-tabs flex bg-slate-100 dark:bg-slate-800 p-1 rounded-md gap-1 mb-2">
                    <button type="button" class="tab-btn active flex-1 py-2 px-2 border-0 bg-transparent text-[0.8rem] font-semibold text-slate-500 dark:text-slate-400 rounded cursor-pointer transition-all duration-200 [&.active]:bg-white dark:[&.active]:bg-slate-900 [&.active]:text-blue-600 dark:[&.active]:text-indigo-300 [&.active]:shadow-[0_1px_2px_0_rgba(0,0,0,0.05)]" data-target="url-mode">Paste Direct Link</button>
                    <button type="button" class="tab-btn flex-1 py-2 px-2 border-0 bg-transparent text-[0.8rem] font-semibold text-slate-500 dark:text-slate-400 rounded cursor-pointer transition-all duration-200 [&.active]:bg-white dark:[&.active]:bg-slate-900 [&.active]:text-blue-600 dark:[&.active]:text-indigo-300 [&.active]:shadow-[0_1px_2px_0_rgba(0,0,0,0.05)]" data-target="file-mode">Upload Native File</button>
                </div>

                <div class="upload-slot method-url active hidden [&.active]:block" id="url-mode">
                    <input type="text" id="postImageURL" name="featured_image" class="<?= $articleInputClasses ?>" <?= !$isEditMode ? 'required' : '' ?> placeholder="https://example.com/assets/image.jpg" value="<?= htmlspecialchars($isEditMode ? ($editPostData['featured_image'] ?? '') : ($_POST['featured_image'] ?? '')) ?>">
                </div>

                <div class="upload-slot method-file hidden [&.active]:block" id="file-mode">
                    <label for="postImageFile" class="dropzone-area group/dz flex flex-col items-center justify-center p-6 border-2 border-dashed border-slate-200 dark:border-white/14 rounded-[10px] bg-slate-50 dark:bg-slate-800/70 cursor-pointer transition-all duration-200 text-center hover:border-blue-600 dark:hover:border-indigo-400 hover:bg-blue-50 dark:hover:bg-indigo-500/15 [&.drag-over]:border-blue-600 dark:[&.drag-over]:border-indigo-400 [&.drag-over]:bg-blue-50 dark:[&.drag-over]:bg-indigo-500/15">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8 stroke-slate-500 dark:stroke-slate-400 mb-2 transition-all duration-200 group-hover/dz:stroke-blue-600 dark:group-hover/dz:stroke-indigo-400">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="17 8 12 3 7 8"></polyline>
                            <line x1="12" y1="3" x2="12" y2="15"></line>
                        </svg>
                        <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">Click to browse storage system assets</span>
                        <span class="text-xs text-slate-500 dark:text-slate-400 mt-1">Supports production ready PNG, JPG, JPEG, or WebP layouts</span>
                        <input type="file" id="postImageFile" name="featured_image_file" accept="image/*" class="hidden">
                    </label>
                    <div id="file-selected-name" class="text-[0.8rem] text-blue-600 dark:text-indigo-400 font-semibold mt-2 break-all"></div>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label for="postExcerpt" class="<?= $articleLabelClasses ?>">Brief Summary Narrative</label>
                <input type="text" id="postExcerpt" name="excerpt" class="<?= $articleInputClasses ?>" placeholder="Provide a short baseline overview description of the article." value="<?= htmlspecialchars($isEditMode ? ($editPostData['excerpt'] ?? '') : ($_POST['excerpt'] ?? '')) ?>">
            </div>

            <div class="flex flex-col gap-2">
                <label for="postContent" class="<?= $articleLabelClasses ?>">Article Body Content *</label>
                <textarea id="postContent" name="content" rows="6" class="<?= $articleInputClasses ?>" required placeholder="Provide the full descriptions of the article."><?= htmlspecialchars($isEditMode ? ($editPostData['content'] ?? '') : ($_POST['content'] ?? '')) ?></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-200 dark:border-white/10 max-[640px]:flex-col-reverse">
                <button type="button" class="py-[0.625rem] px-4 border border-slate-200 dark:border-white/12 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 hover:bg-slate-100 dark:hover:bg-slate-700 max-[640px]:w-full" id="modalCancelBtn">Cancel</button>
                <button type="submit" class="py-[0.625rem] px-5 border-0 bg-blue-600 dark:bg-indigo-500 text-white font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 hover:bg-blue-700 dark:hover:bg-indigo-400 max-[640px]:w-full"><?= $isEditMode ? 'Save Changes' : 'Publish Article' ?></button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Elements
        const modalOverlay = document.getElementById('postModalOverlay');

        // Detach modal from .dashboard-section (which uses CSS transform) so the overlay covers and blurs the full viewport
        if (modalOverlay && modalOverlay.parentNode !== document.body) {
            document.body.appendChild(modalOverlay);
        }

        const modalOpenBtn = document.getElementById('modalOpenBtn');
        const modalCloseBtn = document.getElementById('modalCloseBtn');
        const modalCancelBtn = document.getElementById('modalCancelBtn');
        const tabBtns = document.querySelectorAll('.upload-tabs .tab-btn');
        const uploadSlots = document.querySelectorAll('.upload-slot');
        const imageURLInput = document.getElementById('postImageURL');
        const imageFileInput = document.getElementById('postImageFile');
        const dropzoneArea = document.querySelector('.dropzone-area');
        const fileNameIndicator = document.getElementById('file-selected-name');

        // Modal Controllers
        const openModal = () => {
            if (modalOverlay) {
                modalOverlay.classList.add('active');
                document.body.style.overflow = 'hidden'; // Lock background scroll
                document.body.classList.add('modal-open');
            }
        };

        const closeModal = () => {
            if (modalOverlay) {
                modalOverlay.classList.remove('active');
                document.body.style.overflow = '';
                document.body.classList.remove('modal-open');
                
                // If closing resets edit mode from URL state, clean up query params cleanly
                const url = new URL(window.location.href);
                if (url.searchParams.has('edit_id')) {
                    url.searchParams.delete('edit_id');
                    window.history.replaceState({}, document.title, url.pathname);
                }
            }
        };

        if (modalOverlay && modalOverlay.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
            document.body.classList.add('modal-open');
        }

        if (modalOpenBtn) modalOpenBtn.addEventListener('click', openModal);
        if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeModal);
        if (modalCancelBtn) modalCancelBtn.addEventListener('click', closeModal);

        // Close modal when clicking outside content box
        if (modalOverlay) {
            modalOverlay.addEventListener('click', (e) => {
                if (e.target === modalOverlay) {
                    closeModal();
                }
            });
        }

        // Close on Escape key press
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalOverlay && modalOverlay.classList.contains('active')) {
                closeModal();
            }
        });

        // Tab Switcher for Image Source
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-target');

                tabBtns.forEach(b => b.classList.remove('active'));
                uploadSlots.forEach(s => s.classList.remove('active'));

                btn.classList.add('active');
                const targetSlot = document.getElementById(targetId);
                if (targetSlot) targetSlot.classList.add('active');

                // Adjust HTML5 validation attribute on hidden inputs to avoid blocking form submission
                if (targetId === 'file-mode') {
                    imageURLInput?.removeAttribute('required');
                } else if (targetId === 'url-mode') {
                    // Only set required if creating a new post (not editing)
                    const isEditMode = modalOverlay?.dataset.isEdit === 'true';
                    if (!isEditMode && imageURLInput) {
                        imageURLInput.setAttribute('required', 'required');
                    }
                }
            });
        });

        // File Dropzone & Selection Handling
        if (imageFileInput) {
            imageFileInput.addEventListener('change', (e) => {
                if (e.target.files && e.target.files[0]) {
                    showSelectedFile(e.target.files[0].name);
                }
            });
        }

        if (dropzoneArea) {
            ['dragenter', 'dragover'].forEach(eventName => {
                dropzoneArea.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzoneArea.classList.add('drag-over');
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropzoneArea.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzoneArea.classList.remove('drag-over');
                }, false);
            });

            dropzoneArea.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                const files = dt.files;

                if (files && files.length > 0) {
                    imageFileInput.files = files;
                    showSelectedFile(files[0].name);
                }
            });
        }

        function showSelectedFile(name) {
            if (fileNameIndicator) {
                fileNameIndicator.innerHTML = `📄 Selected file: <strong>${escapeHtml(name)}</strong>`;
            }
        }

        function escapeHtml(str) {
            return str.replace(/[&<>"']/g, (m) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[m]);
        }

        // Table Pagination Controller
        const tableBody = document.querySelector('.cms-table tbody');
        const paginationWrapper = document.getElementById('tablePagination');

        if (tableBody && paginationWrapper) {
            const rows = Array.from(tableBody.querySelectorAll('tr'));
            const rowsPerPageSelect = document.getElementById('rowsPerPageSelect');
            const prevPageBtn = document.getElementById('prevPageBtn');
            const nextPageBtn = document.getElementById('nextPageBtn');
            const paginationInfo = document.getElementById('paginationInfo');
            const paginationNumbers = document.getElementById('paginationNumbers');

            let currentPage = 1;
            let rowsPerPage = parseInt(rowsPerPageSelect.value, 10) || 10;

            function renderPagination() {
                const totalRows = rows.length;
                if (totalRows === 0) {
                    paginationWrapper.style.display = 'none';
                    return;
                }

                paginationWrapper.style.display = 'flex';
                const totalPages = Math.ceil(totalRows / rowsPerPage);

                if (currentPage > totalPages) currentPage = totalPages;
                if (currentPage < 1) currentPage = 1;

                const startIdx = (currentPage - 1) * rowsPerPage;
                const endIdx = Math.min(startIdx + rowsPerPage, totalRows);

                // Show/Hide rows
                rows.forEach((row, index) => {
                    if (index >= startIdx && index < endIdx) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Update Info Text
                if (paginationInfo) {
                    paginationInfo.textContent = `Showing ${startIdx + 1} to ${endIdx} of ${totalRows} entries`;
                }

                // Enable / Disable buttons
                if (prevPageBtn) prevPageBtn.disabled = currentPage === 1;
                if (nextPageBtn) nextPageBtn.disabled = currentPage === totalPages || totalPages === 0;

                // Render page buttons
                renderPageNumbers(totalPages);
            }

            function renderPageNumbers(totalPages) {
                if (!paginationNumbers) return;
                paginationNumbers.innerHTML = '';

                const maxVisibleButtons = 5;
                let startPage = Math.max(1, currentPage - Math.floor(maxVisibleButtons / 2));
                let endPage = Math.min(totalPages, startPage + maxVisibleButtons - 1);

                if (endPage - startPage + 1 < maxVisibleButtons) {
                    startPage = Math.max(1, endPage - maxVisibleButtons + 1);
                }

                for (let i = startPage; i <= endPage; i++) {
                    const pageBtn = document.createElement('button');
                    pageBtn.type = 'button';
                    pageBtn.className = `page-num-btn ${i === currentPage ? 'active' : ''}`;
                    pageBtn.textContent = i;
                    pageBtn.addEventListener('click', () => {
                        currentPage = i;
                        renderPagination();
                    });
                    paginationNumbers.appendChild(pageBtn);
                }
            }

            if (rowsPerPageSelect) {
                rowsPerPageSelect.addEventListener('change', (e) => {
                    rowsPerPage = parseInt(e.target.value, 10);
                    currentPage = 1;
                    renderPagination();
                });
            }

            if (prevPageBtn) {
                prevPageBtn.addEventListener('click', () => {
                    if (currentPage > 1) {
                        currentPage--;
                        renderPagination();
                    }
                });
            }

            if (nextPageBtn) {
                nextPageBtn.addEventListener('click', () => {
                    const totalPages = Math.ceil(rows.length / rowsPerPage);
                    if (currentPage < totalPages) {
                        currentPage++;
                        renderPagination();
                    }
                });
            }

            // Initial trigger
            renderPagination();
        }
    });
</script>