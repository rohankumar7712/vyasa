<?php
// ========================================================
// ARTICLE / BLOG ACTION HANDLER (CRUD + COVER IMAGE + STATUS TOGGLE)
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/validator.php';
require_once __DIR__ . '/../includes/auth-guard.php';

$pdo = get_db_connection();
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$returnUrl = sanitize_text($_POST['return_url'] ?? $_GET['return_url'] ?? 'admin/articles.php');

function respond_article($success, $message, $fallbackUrl = 'admin/articles.php', $data = []) {
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    if ($isAjax || isset($_POST['ajax']) || isset($_GET['ajax'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array_merge([
            'success' => $success,
            'message' => $message
        ], $data));
        exit;
    }
    flash_set($success ? 'success' : 'error', $message);
    redirect($fallbackUrl);
}

// 1. Delete Article
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
    require_admin_permission('articles', 'delete');
    if (!csrf_validate()) {
        respond_article(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    try {
        // Fetch article to remove image if exists
        $stmt = $pdo->prepare("SELECT featured_image, title FROM articles WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if ($row && !empty($row['featured_image'])) {
            $filePath = ROOT_PATH . DIRECTORY_SEPARATOR . ltrim($row['featured_image'], '/\\');
            if (file_exists($filePath) && is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $delStmt = $pdo->prepare("DELETE FROM articles WHERE id = :id");
        $delStmt->execute([':id' => $id]);

        respond_article(true, "Article '" . ($row['title'] ?? 'Selected article') . "' deleted successfully.", $returnUrl);
    } catch (Exception $e) {
        error_log("Article delete error: " . $e->getMessage());
        respond_article(false, 'Failed to delete article.', $returnUrl);
    }
}

// 2. Toggle Status (published <-> draft)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'toggle_status') {
    require_admin_permission('articles', 'edit');
    if (!csrf_validate()) {
        respond_article(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT status, title FROM articles WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();

    if ($item) {
        $newStatus = ($item['status'] === 'published') ? 'draft' : 'published';
        $update = $pdo->prepare("UPDATE articles SET status = :status, updated_at = NOW() WHERE id = :id");
        $update->execute([':status' => $newStatus, ':id' => $id]);
        respond_article(true, "Article '{$item['title']}' is now {$newStatus}.", $returnUrl, ['new_status' => $newStatus]);
    } else {
        respond_article(false, 'Article not found.', $returnUrl);
    }
}

// 3. Toggle Featured Flag
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'toggle_featured') {
    require_admin_permission('articles', 'edit');
    if (!csrf_validate()) {
        respond_article(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT is_featured, title FROM articles WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();

    if ($item) {
        $newFeatured = empty($item['is_featured']) ? 1 : 0;
        $update = $pdo->prepare("UPDATE articles SET is_featured = :feat, updated_at = NOW() WHERE id = :id");
        $update->execute([':feat' => $newFeatured, ':id' => $id]);
        respond_article(true, "Article featured status updated.", $returnUrl, ['is_featured' => $newFeatured]);
    } else {
        respond_article(false, 'Article not found.', $returnUrl);
    }
}

// 4. Save or Update Article (Create / Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['save', 'create', 'update'])) {
    if (!csrf_validate()) {
        respond_article(false, 'Security token expired.', $returnUrl);
    }

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    require_admin_permission('articles', $id ? 'edit' : 'create');
    $title = sanitize_text($_POST['title'] ?? '');
    $slug = sanitize_text($_POST['slug'] ?? '');
    $category = sanitize_text($_POST['category'] ?? 'Campus News');
    $author = sanitize_text($_POST['author'] ?? 'Vyasa Editorial');
    $excerpt = sanitize_text($_POST['excerpt'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $status = in_array($_POST['status'] ?? '', ['published', 'draft', 'archived']) ? $_POST['status'] : 'published';
    $isFeatured = !empty($_POST['is_featured']) ? 1 : 0;
    $publishedAt = !empty($_POST['published_at']) ? sanitize_text($_POST['published_at']) : date('Y-m-d H:i:s');

    if (empty($title)) {
        respond_article(false, 'Please provide an article title.', $returnUrl);
    }

    // Auto generate slug if empty
    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
    }

    // Ensure slug uniqueness
    $slugCheckSql = "SELECT id FROM articles WHERE slug = :slug" . ($id ? " AND id != :id" : "");
    $slugCheckParams = [':slug' => $slug];
    if ($id) $slugCheckParams[':id'] = $id;
    $slugCheckStmt = $pdo->prepare($slugCheckSql);
    $slugCheckStmt->execute($slugCheckParams);
    if ($slugCheckStmt->fetch()) {
        $slug = $slug . '-' . time();
    }

    // Handle Featured Image Upload
    $featuredImage = null;
    if (!empty($_FILES['featured_image']['name'])) {
        $uploadResult = handle_file_upload($_FILES['featured_image'], 'articles', ['jpg', 'jpeg', 'png', 'webp']);
        if (!$uploadResult['success']) {
            respond_article(false, $uploadResult['error'], $returnUrl);
        }
        $featuredImage = $uploadResult['path'];
    }

    try {
        if ($id) {
            // UPDATE
            $sql = "UPDATE articles SET 
                    title = :title, 
                    slug = :slug,
                    category = :cat, 
                    author = :author,
                    excerpt = :excerpt, 
                    content = :content, 
                    status = :status, 
                    is_featured = :feat,
                    published_at = :pub_at,
                    updated_at = NOW()";
            $params = [
                ':title'   => $title,
                ':slug'    => $slug,
                ':cat'     => $category,
                ':author'  => $author,
                ':excerpt' => $excerpt,
                ':content' => $content,
                ':status'  => $status,
                ':feat'    => $isFeatured,
                ':pub_at'  => $publishedAt,
                ':id'      => $id
            ];

            if ($featuredImage) {
                $sql .= ", featured_image = :img";
                $params[':img'] = $featuredImage;
            }

            $sql .= " WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            respond_article(true, "Article '{$title}' updated successfully.", $returnUrl);
        } else {
            // INSERT
            $sql = "INSERT INTO articles 
                    (title, slug, category, author, excerpt, content, featured_image, is_featured, status, published_at, created_at, updated_at) 
                    VALUES (:title, :slug, :cat, :author, :excerpt, :content, :img, :feat, :status, :pub_at, NOW(), NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':title'   => $title,
                ':slug'    => $slug,
                ':cat'     => $category,
                ':author'  => $author,
                ':excerpt' => $excerpt,
                ':content' => $content,
                ':img'     => $featuredImage,
                ':feat'    => $isFeatured,
                ':status'  => $status,
                ':pub_at'  => $publishedAt
            ]);

            respond_article(true, "New article '{$title}' published successfully.", $returnUrl);
        }
    } catch (Exception $e) {
        error_log("Article save error: " . $e->getMessage());
        respond_article(false, 'Database error: ' . $e->getMessage(), $returnUrl);
    }
}

redirect($returnUrl);

