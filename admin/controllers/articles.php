<?php

if (!defined('EDTEC_ADMIN_CONTROLLER')) {
    http_response_code(403);
    exit('Access Denied');
}

// ==========================================
// ARTICLES PAGE CONTROLLER
// ==========================================

$posts = [];
$isEditMode = false;
$editPostData = [];

if ($db instanceof PDO) {
    // Function to generate URL-safe slugs
    $generateSlug = function($string) {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string), '-'));
    };

    // 1. Handle Article POST Actions (Create, Edit, Delete)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
        $action = $_POST['action'];

        // Helper to process uploaded files vs URL inputs
        $processArticleImage = function() {
            if (!empty($_FILES['featured_image_file']['name']) && $_FILES['featured_image_file']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = './uploads/articles/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                $ext = pathinfo($_FILES['featured_image_file']['name'], PATHINFO_EXTENSION);
                $filename = $uploadDir . 'article_' . time() . '_' . uniqid() . '.' . $ext;

                if (move_uploaded_file($_FILES['featured_image_file']['tmp_name'], $filename)) {
                    return $filename;
                }
            }
            // Fallback to URL input if no valid file uploaded
            return $_POST['featured_image'] ?? '';
        };

        if ($action === 'create_post') {
            try {
                $title   = $_POST['title'] ?? '';
                $excerpt = $_POST['excerpt'] ?? '';
                $content = $_POST['content'] ?? '';
                $slug    = $generateSlug($title);
                $image   = $processArticleImage();
                $author  = $userId; // Derived from auth.php

                $stmt = $db->prepare("INSERT INTO cms_articles_page (title, slug, excerpt, content, featured_image, author_id, published_at, status) VALUES (?, ?, ?, ?, ?, ?, NOW(), 'Published')");
                $stmt->execute([$title, $slug, $excerpt, $content, $image, $author]);
                $modalSuccess = "Article created successfully!";
            } catch (PDOException $e) {
                $modalError = "Failed to create article: " . $e->getMessage();
            }
        } elseif ($action === 'edit_post') {
            try {
                $postId  = (int)($_POST['post_id'] ?? 0);
                $title   = $_POST['title'] ?? '';
                $excerpt = $_POST['excerpt'] ?? '';
                $content = $_POST['content'] ?? '';
                $slug    = $generateSlug($title);
                $image   = $processArticleImage();

                // Retain old image if no new input provided
                if (empty($image)) {
                    $stmt = $db->prepare("UPDATE cms_articles_page SET title=?, slug=?, excerpt=?, content=? WHERE id=?");
                    $stmt->execute([$title, $slug, $excerpt, $content, $postId]);
                } else {
                    $stmt = $db->prepare("UPDATE cms_articles_page SET title=?, slug=?, excerpt=?, content=?, featured_image=? WHERE id=?");
                    $stmt->execute([$title, $slug, $excerpt, $content, $image, $postId]);
                    $modalSuccess = "Article updated successfully!";
                }
            } catch (PDOException $e) {
                $modalError = "Failed to update article: " . $e->getMessage();
            }
        } elseif ($action === 'delete_post') {
            try {
                $postId = (int)($_POST['post_id'] ?? 0);
                $stmt = $db->prepare("DELETE FROM cms_articles_page WHERE id=?");
                $stmt->execute([$postId]);
                $modalSuccess = "Article deleted successfully!";
            } catch (PDOException $e) {
                $modalError = "Failed to delete article: " . $e->getMessage();
            }
        }
    }

    // 2. Fetch data for Edit Mode Modal
    if (isset($_GET['edit_id'])) {
        $isEditMode = true;
        try {
            $stmt = $db->prepare("SELECT * FROM cms_articles_page WHERE id = ?");
            $stmt->execute([(int)$_GET['edit_id']]);
            $editPostData = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$editPostData) {
                $isEditMode = false;
                $modalError = "The requested article could not be found.";
            }
        } catch (PDOException $e) {
            $modalError = "Database error: " . $e->getMessage();
        }
    }

    // 3. Fetch all Articles for the Data Table (Joining users table for author names)
    try {
        $stmt = $db->query("
            SELECT p.*, u.first_name, u.last_name 
            FROM cms_articles_page p 
            LEFT JOIN users u ON p.author_id = u.id 
            ORDER BY p.id DESC
        ");
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Fallback in case table names differ slightly or user join fails
        try {
            $stmt = $db->query("SELECT * FROM cms_articles_page ORDER BY id DESC");
            $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            $posts = [];
        }
    }
}
