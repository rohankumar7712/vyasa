<?php
// ========================================================
// TESTIMONIAL HANDLER (CRUD + PHOTO UPLOAD + STATUS TOGGLE)
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/validator.php';
require_once __DIR__ . '/../includes/auth-guard.php';

$pdo = get_db_connection();
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$returnUrl = sanitize_text($_POST['return_url'] ?? $_GET['return_url'] ?? 'admin/testimonials.php');

function respond_testimonial($success, $message, $fallbackUrl = 'admin/testimonials.php', $data = []) {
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

// 1. Delete Testimonial
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
    require_admin_permission('testimonials', 'delete');
    if (!csrf_validate()) {
        respond_testimonial(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    try {
        // Remove image if exists
        $stmt = $pdo->prepare("SELECT image_path FROM testimonials WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row && !empty($row['image_path'])) {
            $filePath = __DIR__ . '/../../' . ltrim($row['image_path'], '/\\');
            if (file_exists($filePath) && is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $delStmt = $pdo->prepare("DELETE FROM testimonials WHERE id = :id");
        $delStmt->execute([':id' => $id]);
        respond_testimonial(true, 'Testimonial deleted successfully.', $returnUrl);
    } catch (Exception $e) {
        error_log("Testimonial delete error: " . $e->getMessage());
        respond_testimonial(false, 'Failed to delete testimonial.', $returnUrl);
    }
}

// 2. Toggle Status (published <-> draft)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'toggle_status') {
    require_admin_permission('testimonials', 'edit');
    if (!csrf_validate()) {
        respond_testimonial(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT status, author_name FROM testimonials WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();

    if ($item) {
        $newStatus = ($item['status'] === 'published') ? 'draft' : 'published';
        $update = $pdo->prepare("UPDATE testimonials SET status = :status WHERE id = :id");
        $update->execute([':status' => $newStatus, ':id' => $id]);
        respond_testimonial(true, "Testimonial by '{$item['author_name']}' is now {$newStatus}.", $returnUrl, ['new_status' => $newStatus]);
    } else {
        respond_testimonial(false, 'Testimonial not found.', $returnUrl);
    }
}

// 3. Toggle Featured Status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'toggle_featured') {
    require_admin_permission('testimonials', 'edit');
    if (!csrf_validate()) {
        respond_testimonial(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT is_featured, author_name FROM testimonials WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();

    if ($item) {
        $newFeat = ($item['is_featured'] == 1) ? 0 : 1;
        $update = $pdo->prepare("UPDATE testimonials SET is_featured = :feat WHERE id = :id");
        $update->execute([':feat' => $newFeat, ':id' => $id]);
        $statusText = $newFeat ? 'marked as Featured' : 'removed from Featured';
        respond_testimonial(true, "Testimonial by '{$item['author_name']}' is now {$statusText}.", $returnUrl, ['is_featured' => $newFeat]);
    } else {
        respond_testimonial(false, 'Testimonial not found.', $returnUrl);
    }
}

// 4. Create or Update Testimonial
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['save', 'create', 'update'])) {
    if (!csrf_validate()) {
        respond_testimonial(false, 'Security token expired.', $returnUrl);
    }

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    require_admin_permission('testimonials', $id ? 'edit' : 'create');
    $authorName = sanitize_text($_POST['author_name'] ?? '');
    $designation = sanitize_text($_POST['designation'] ?? ($_POST['author_role'] ?? ''));
    $relation = sanitize_text($_POST['relation'] ?? 'Parent');
    $quote = sanitize_text($_POST['quote'] ?? '');
    $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $isFeatured = !empty($_POST['is_featured']) ? 1 : 0;
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $status = in_array($_POST['status'] ?? '', ['draft', 'published']) ? $_POST['status'] : 'published';

    if (empty($authorName) || empty($quote)) {
        respond_testimonial(false, 'Author name and quote are required.', $returnUrl);
    }

    $imagePath = null;
    if (!empty($_FILES['photo']['name'])) {
        $up = handle_file_upload($_FILES['photo'], 'testimonials', ALLOWED_IMG_EXTENSIONS);
        if ($up['success']) {
            $imagePath = $up['path'];
        }
    }

    try {
        if ($id) {
            $sql = "UPDATE testimonials SET 
                    author_name = :name, 
                    designation = :desig, 
                    relation = :rel, 
                    quote = :quote, 
                    rating = :rating, 
                    is_featured = :feat, 
                    sort_order = :sort,
                    status = :status";
            $params = [
                ':name'   => $authorName,
                ':desig'  => $designation,
                ':rel'    => $relation,
                ':quote'  => $quote,
                ':rating' => $rating,
                ':feat'   => $isFeatured,
                ':sort'   => $sortOrder,
                ':status' => $status,
                ':id'     => $id
            ];
            if ($imagePath) {
                $sql .= ", image_path = :img";
                $params[':img'] = $imagePath;
            }
            $sql .= " WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            respond_testimonial(true, "Testimonial by '{$authorName}' updated successfully.", $returnUrl);
        } else {
            $stmt = $pdo->prepare("INSERT INTO testimonials 
                (author_name, designation, relation, quote, rating, image_path, is_featured, sort_order, status, created_at) 
                VALUES (:name, :desig, :rel, :quote, :rating, :img, :feat, :sort, :status, NOW())");
            $stmt->execute([
                ':name'   => $authorName,
                ':desig'  => $designation,
                ':rel'    => $relation,
                ':quote'  => $quote,
                ':rating' => $rating,
                ':img'    => $imagePath,
                ':feat'   => $isFeatured,
                ':sort'   => $sortOrder,
                ':status' => $status
            ]);

            respond_testimonial(true, "New testimonial by '{$authorName}' published successfully.", $returnUrl);
        }
    } catch (Exception $e) {
        error_log("Testimonial save error: " . $e->getMessage());
        respond_testimonial(false, 'Database error: ' . $e->getMessage(), $returnUrl);
    }
}

redirect($returnUrl);
