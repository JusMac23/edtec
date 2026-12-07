<style>
    /* CMS ARTICLES DASHBOARD & MODAL STYLES */
    :root { --primary-color: #2563eb; --primary-hover: #1d4ed8; --primary-light: #eff6ff; --danger-color: #ef4444; --danger-hover: #dc2626; --danger-light: #fef2f2; --text-dark: #0f172a; --text-medium: #475569; --text-muted: #64748b; --border-color: #e2e8f0; --bg-card: #ffffff; --bg-subtle: #f8fafc; --radius-sm: 6px; --radius-md: 10px; --radius-lg: 16px; --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05); --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: translateY(0); } }

    /* Section Header */
    .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; gap: 1rem; flex-wrap: wrap; }
    .section-header h2 { font-size: 1.5rem; font-weight: 700; color: var(--text-dark); margin: 0; }

    /* Core Buttons */
    .icon-btn.action-accent-btn { display: inline-flex; align-items: center; gap: 0.5rem; background-color: var(--primary-color); color: #ffffff; border: none; border-radius: var(--radius-sm); padding: 0.625rem 1.125rem; font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: var(--transition); box-shadow: var(--shadow-sm); }
    .icon-btn.action-accent-btn:hover { background-color: var(--primary-hover); box-shadow: var(--shadow-md); transform: translateY(-1px); }
    .action-icon { width: 18px; height: 18px; stroke: currentColor; }

    /* CMS Table Container */
    .cms-table-card { font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); overflow: hidden; }
    .table-responsive-wrapper { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }

    /* Table Styling */
    .cms-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem; }
    .cms-table thead tr { background-color: var(--bg-subtle); border-bottom: 1px solid var(--border-color); }
    .cms-table th { padding: 0.875rem 1rem; font-weight: 600; color: var(--text-medium); text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; white-space: nowrap; }
    .cms-table td { padding: 1rem; border-bottom: 1px solid var(--border-color); color: var(--text-medium); vertical-align: middle; }
    .cms-table tbody tr:last-child td { border-bottom: none; }
    .cms-table tbody tr:hover { background-color: var(--bg-subtle); }

    /* Status Pill */
    .status-pill { display: inline-block; padding: 0.25rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; text-transform: capitalize; background-color: var(--bg-subtle); color: var(--text-dark); border: 1px solid var(--border-color); }

    /* Table Action Buttons */
    .action-container { display: flex; align-items: center; gap: 0.5rem; }
    .action-ui-btn { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-medium); cursor: pointer; text-decoration: none; transition: var(--transition); }
    .action-ui-btn .material-symbols-outlined { font-size: 18px; }
    .edit-trigger-btn:hover { border-color: var(--primary-color); color: var(--primary-color); background-color: var(--primary-light); }
    .delete-trigger-btn:hover { border-color: var(--danger-color); color: var(--danger-color); background-color: var(--danger-light); }

    /* CMS Table Pagination Styling */
    .cms-table-pagination { display: flex; align-items: center; justify-content: space-between; padding: 0.875rem 1.25rem; border-top: 1px solid var(--border-color); background-color: var(--bg-card); flex-wrap: wrap; gap: 1rem; font-size: 0.875rem; color: var(--text-medium); }
    .pagination-limit-selector { display: flex; align-items: center; gap: 0.5rem; font-weight: 500; font-size: 0.85rem; }
    .pagination-select { padding: 0.375rem 0.625rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); background-color: var(--bg-subtle); color: var(--text-dark); font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: var(--transition); outline: none; }
    .pagination-select:focus { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15); }
    .pagination-info { color: var(--text-muted); font-size: 0.85rem; font-weight: 500; }
    .pagination-nav { display: flex; align-items: center; gap: 0.375rem; }
    .pagination-btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem; padding: 0.375rem 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); background-color: var(--bg-card); color: var(--text-medium); font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: var(--transition); user-select: none; }
    .pagination-btn:hover:not(:disabled) { border-color: var(--primary-color); color: var(--primary-color); background-color: var(--primary-light); }
    .pagination-btn:disabled { opacity: 0.4; cursor: not-allowed; }
    .pagination-btn .material-symbols-outlined { font-size: 18px; }
    .pagination-numbers { display: flex; align-items: center; gap: 0.25rem; }
    .page-num-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 32px; height: 32px; padding: 0 0.375rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); background-color: var(--bg-card); color: var(--text-medium); font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: var(--transition); }
    .page-num-btn:hover { border-color: var(--primary-color); color: var(--primary-color); background-color: var(--primary-light); }
    .page-num-btn.active { background-color: var(--primary-color); color: #ffffff; border-color: var(--primary-color); }

    /* Global Viewport Modal Component */
    .article-modal-overlay { position: fixed; inset: 0; background-color: rgba(15, 23, 42, 0.5); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; z-index: 99999; opacity: 0; visibility: hidden; transition: var(--transition); padding: 1rem; }
    .article-modal-overlay.active { opacity: 1; visibility: visible; }
    .article-modal-card { background: var(--bg-card); width: 100%; max-width: 650px; max-height: 90vh; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); display: flex; flex-direction: column; overflow: hidden; transform: scale(0.95); transition: var(--transition); }
    .article-modal-overlay.active .article-modal-card { transform: scale(1); }
    .article-modal-header { display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-color); }
    .article-modal-header h3 { margin: 0; font-size: 1.125rem; font-weight: 600; color: var(--text-dark); }
    .article-modal-close-btn { background: transparent; border: none; color: var(--text-muted); cursor: pointer; padding: 0.25rem; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; transition: var(--transition); }
    .article-modal-close-btn:hover { color: var(--text-dark); background-color: var(--bg-subtle); }
    .article-modal-form { padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column; gap: 1.25rem; }

    /* Alert Box */
    .modal-alert-box { padding: 0.875rem 1rem; border-radius: var(--radius-sm); font-size: 0.875rem; font-weight: 500; }
    .modal-alert-box.error-alert { background-color: var(--danger-light); color: var(--danger-hover); border: 1px solid #fca5a5; }

    /* Form Controls */
    .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
    .form-group label { font-size: 0.875rem; font-weight: 600; color: var(--text-dark); }
    .form-group input[type="text"], .form-group textarea { width: 100%; padding: 0.625rem 0.875rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.875rem; color: var(--text-dark); background-color: var(--bg-card); box-sizing: border-box; transition: var(--transition); }
    .form-group input[type="text"]:focus, .form-group textarea:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15); }

    /* Dynamic Asset Upload Tabs */
    .upload-tabs { display: flex; background-color: var(--bg-subtle); padding: 4px; border-radius: var(--radius-sm); gap: 4px; margin-bottom: 0.5rem; }
    .tab-btn { flex: 1; padding: 0.5rem; border: none; background: transparent; font-size: 0.8rem; font-weight: 600; color: var(--text-muted); border-radius: calc(var(--radius-sm) - 2px); cursor: pointer; transition: var(--transition); }
    .tab-btn.active { background-color: var(--bg-card); color: var(--primary-color); box-shadow: var(--shadow-sm); }
    .upload-slot { display: none; }
    .upload-slot.active { display: block; }

    /* Dropzone Styling */
    .dropzone-area { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 1.5rem; border: 2px dashed var(--border-color); border-radius: var(--radius-md); background-color: var(--bg-subtle); cursor: pointer; transition: var(--transition); text-align: center; }
    .dropzone-area:hover, .dropzone-area.drag-over { border-color: var(--primary-color); background-color: var(--primary-light); }
    .dropzone-icon { width: 32px; height: 32px; stroke: var(--text-muted); margin-bottom: 0.5rem; transition: var(--transition); }
    .dropzone-area:hover .dropzone-icon { stroke: var(--primary-color); }
    .dropzone-text { font-size: 0.875rem; font-weight: 600; color: var(--text-dark); }
    .dropzone-hint { font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem; }
    .dropzone-area input[type="file"] { display: none; }
    .file-name-indicator { font-size: 0.8rem; color: var(--primary-color); font-weight: 600; margin-top: 0.5rem; word-break: break-all; }

    /* Modal Footer */
    .article-modal-footer { display: flex; justify-content: flex-end; gap: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--border-color); }
    .modal-cancel-btn { padding: 0.625rem 1rem; border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-medium); font-size: 0.875rem; font-weight: 600; border-radius: var(--radius-sm); cursor: pointer; transition: var(--transition); }
    .modal-cancel-btn:hover { background-color: var(--bg-subtle); }
    .modal-submit-btn { padding: 0.625rem 1.25rem; border: none; background-color: var(--primary-color); color: #ffffff; font-size: 0.875rem; font-weight: 600; border-radius: var(--radius-sm); cursor: pointer; transition: var(--transition); }
    .modal-submit-btn:hover { background-color: var(--primary-hover); }

    /* Mobile Breakpoints */
    @media (max-width: 640px) {
        .section-header { flex-direction: column; align-items: stretch; }
        .icon-btn.action-accent-btn { justify-content: center; }
        .article-modal-card { max-height: 95vh; }
        .article-modal-footer { flex-direction: column-reverse; }
        .modal-cancel-btn, .modal-submit-btn { width: 100%; }
        .text-btn, .modal-submit-btn, .modal-cancel-btn { font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif; }
        .cms-table-pagination { flex-direction: column; align-items: center; text-align: center; justify-content: center; }
        .pagination-nav { width: 100%; justify-content: center; }
    }
</style>

<section id="manage-articles" class="dashboard-section active">

    <div class="section-header">
        <h2>Manage Articles Content</h2>
        <button class="icon-btn action-accent-btn" id="modalOpenBtn" aria-label="Create New Post">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="action-icon">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            <span class="text-btn">Create New Article</span>
        </button>
    </div>
    
    <div class="cms-table-card">
        <?php if (!empty($posts) && is_array($posts)): ?>
            <div class="table-responsive-wrapper">
                <table class="cms-table">
                    <thead>
                        <tr>
                            <th>Article Identifier / Title</th>
                            <th>Author Identity</th>
                            <th>Publication Date & Time</th>
                            <th>Status State</th>
                            <th style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $post): ?>
                            <tr>
                                <td>
                                    <strong style="color: var(--text-dark); font-weight: 600;"><?= htmlspecialchars($post['title'] ?? 'Untitled Link') ?></strong>
                                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 2px;">Slug: <?= htmlspecialchars($post['slug'] ?? '') ?></div>
                                </td>
                                <td><?= htmlspecialchars(trim(($post['first_name'] ?? '') . ' ' . ($post['last_name'] ?? ''))) ?: 'Unknown System Author' ?></td>
                                <td style="color: var(--text-medium);"><?= !empty($post['published_at']) ? date('M d, Y | h:i A', strtotime($post['published_at'])) : 'Pending Timestamp' ?></td>
                                <td><span class="status-pill"><?= htmlspecialchars($post['status'] ?? 'Draft') ?></span></td>
                                <td>
                                    <div class="action-container" style="justify-content: center;">
                                        <a href="dashboard.php?edit_id=<?= (int)$post['id'] ?>" class="action-ui-btn edit-trigger-btn" title="Edit">
                                            <span class="material-symbols-outlined">edit</span>
                                        </a>
                                        <form action="dashboard.php" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to permanently erase this article? This action cannot be undone.');">
                                            <input type="hidden" name="action" value="delete_post">
                                            <input type="hidden" name="post_id" value="<?= (int)($post['id'] ?? 0) ?>">
                                            <button type="submit" class="action-ui-btn delete-trigger-btn" title="Delete">
                                                <span class="material-symbols-outlined">delete</span>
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
            <div class="cms-table-pagination" id="tablePagination">
                <div class="pagination-limit-selector">
                    <label for="rowsPerPageSelect">Show</label>
                    <select id="rowsPerPageSelect" class="pagination-select">
                        <option value="10" selected>10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                    <span>entries</span>
                </div>

                <div class="pagination-info" id="paginationInfo">
                    Showing 1 to 10 of 0 entries
                </div>

                <div class="pagination-nav">
                    <button type="button" class="pagination-btn" id="prevPageBtn" disabled aria-label="Previous Page">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    
                    <div class="pagination-numbers" id="paginationNumbers"></div>

                    <button type="button" class="pagination-btn" id="nextPageBtn" disabled aria-label="Next Page">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                </div>
            </div>

        <?php else: ?>
            <div class="table-responsive-wrapper">
                <div style="padding: 40px; text-align: center; color: var(--text-muted);">
                    <span class="material-symbols-outlined" style="font-size: 48px; color: var(--text-muted); opacity: 0.55; margin-bottom: 8px;">auto_stories</span>
                    <h3 style="margin: 0; font-size: 1rem; color: var(--text-medium);">No entries discovered inside core databases context.</h3>
                    <p style="font-size: 0.85rem; margin: 4px 0 0 0; color: var(--text-muted);">Click the button above to begin inserting data structures layout content lines.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<div class="article-modal-overlay <?= (!empty($modalError) ||$isEditMode) ? 'active' : '' ?>" id="postModalOverlay">
    <div class="article-modal-card">
        <div class="article-modal-header">
            <h3><?= $isEditMode ? 'Modify Technical Article' : 'Create New Article' ?></h3>
            <button type="button" class="article-modal-close-btn" id="modalCloseBtn" aria-label="Close Modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        
        <form action="dashboard.php" method="POST" class="article-modal-form" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?= $isEditMode ? 'edit_post' : 'create_post' ?>">
            <?php if ($isEditMode): ?>
                <input type="hidden" name="post_id" value="<?= (int)$editPostData['id'] ?>">
            <?php endif; ?>

            <?php if (!empty($modalError)): ?>
                <div class="modal-alert-box error-alert">
                    ⚠️ <?= htmlspecialchars($modalError) ?>
                </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="postTitle">Article Title *</label>
                <input type="text" id="postTitle" name="title" required placeholder="e.g., Article Title" value="<?= htmlspecialchars($isEditMode ? ($editPostData['title'] ?? '') : ($_POST['title'] ?? '')) ?>">
            </div>

            <div class="form-group">
                <label>Featured Asset Image Target <?= $isEditMode ? '(Optional — Leave blank to retain existing asset)' : '*' ?></label>
                
                <div class="upload-tabs">
                    <button type="button" class="tab-btn active" data-target="url-mode">Paste Direct Link</button>
                    <button type="button" class="tab-btn" data-target="file-mode">Upload Native File</button>
                </div>

                <div class="upload-slot method-url active" id="url-mode">
                    <input type="text" id="postImageURL" name="featured_image" <?= !$isEditMode ? 'required' : '' ?> placeholder="https://example.com/assets/image.jpg" value="<?= htmlspecialchars($isEditMode ? ($editPostData['featured_image'] ?? '') : ($_POST['featured_image'] ?? '')) ?>">
                </div>

                <div class="upload-slot method-file" id="file-mode">
                    <label for="postImageFile" class="dropzone-area">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dropzone-icon">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="17 8 12 3 7 8"></polyline>
                            <line x1="12" y1="3" x2="12" y2="15"></line>
                        </svg>
                        <span class="dropzone-text">Click to browse storage system assets</span>
                        <span class="dropzone-hint">Supports production ready PNG, JPG, JPEG, or WebP layouts</span>
                        <input type="file" id="postImageFile" name="featured_image_file" accept="image/*">
                    </label>
                    <div id="file-selected-name" class="file-name-indicator"></div>
                </div>
            </div>

            <div class="form-group">
                <label for="postExcerpt">Brief Summary Narrative</label>
                <input type="text" id="postExcerpt" name="excerpt" placeholder="Provide a short baseline overview description of the article." value="<?= htmlspecialchars($isEditMode ? ($editPostData['excerpt'] ?? '') : ($_POST['excerpt'] ?? '')) ?>">
            </div>

            <div class="form-group">
                <label for="postContent">Article Body Content *</label>
                <textarea id="postContent" name="content" rows="6" required placeholder="Provide the full descriptions of the article."><?= htmlspecialchars($isEditMode ? ($editPostData['content'] ?? '') : ($_POST['content'] ?? '')) ?></textarea>
            </div>

            <div class="article-modal-footer">
                <button type="button" class="modal-cancel-btn" id="modalCancelBtn">Cancel</button>
                <button type="submit" class="modal-submit-btn"><?= $isEditMode ? 'Save Changes' : 'Publish Article' ?></button>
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