<?php

// ACHIEVEMENT ACTION HANDLER (CRUD + PHOTO UPLOAD + STATUS TOGGLE)


require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/validator.php';
require_once __DIR__ . '/../includes/auth-guard.php';

$pdo = get_db_connection();
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$returnUrl = sanitize_text($_POST['return_url'] ?? $_GET['return_url'] ?? 'admin/achievements.php');

function respond_achievement($success, $message, $fallbackUrl = 'admin/achievements.php', $data = []) {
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

// 1. Delete Achievement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
    require_admin_permission('achievements', 'delete');
    if (!csrf_validate()) {
        respond_achievement(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    try {
        // Find image to delete if exists
        $stmt = $pdo->prepare("SELECT image_path, title FROM achievements WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if ($row && !empty($row['image_path'])) {
            $filePath = ROOT_PATH . DIRECTORY_SEPARATOR . ltrim($row['image_path'], '/\\');
            if (file_exists($filePath) && is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $delStmt = $pdo->prepare("DELETE FROM achievements WHERE id = :id");
        $delStmt->execute([':id' => $id]);

        respond_achievement(true, "Achievement '" . ($row['title'] ?? 'Selected achievement') . "' deleted successfully.", $returnUrl);
    } catch (Exception $e) {
        error_log("Achievement delete error: " . $e->getMessage());
        respond_achievement(false, 'Failed to delete achievement.', $returnUrl);
    }
}

// 2. Toggle Status (published <-> draft)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'toggle_status') {
    require_admin_permission('achievements', 'edit');
    if (!csrf_validate()) {
        respond_achievement(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT status, title FROM achievements WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();

    if ($item) {
        $newStatus = ($item['status'] === 'published') ? 'draft' : 'published';
        $update = $pdo->prepare("UPDATE achievements SET status = :status, updated_at = NOW() WHERE id = :id");
        $update->execute([':status' => $newStatus, ':id' => $id]);
        respond_achievement(true, "Achievement '{$item['title']}' is now {$newStatus}.", $returnUrl, ['new_status' => $newStatus]);
    } else {
        respond_achievement(false, 'Achievement not found.', $returnUrl);
    }
}

// 3. Save or Update Achievement (Create / Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['save', 'create', 'update'])) {
    if (!csrf_validate()) {
        respond_achievement(false, 'Security token expired.', $returnUrl);
    }

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    require_admin_permission('achievements', $id ? 'edit' : 'create');
    $title = sanitize_text($_POST['title'] ?? '');
    $category = sanitize_text($_POST['category'] ?? 'Scholastic Mastery');
    $recipient = sanitize_text($_POST['recipient'] ?? '');
    $awardYear = sanitize_text($_POST['award_year'] ?? date('Y'));
    $badgeText = sanitize_text($_POST['badge_text'] ?? '');
    $description = sanitize_text($_POST['description'] ?? '');
    $priority = (int)($_POST['priority'] ?? 1);
    $status = in_array($_POST['status'] ?? '', ['published', 'draft', 'archived']) ? $_POST['status'] : 'published';

    if (empty($title)) {
        respond_achievement(false, 'Please provide an achievement title.', $returnUrl);
    }

    // Handle Image / Photo Upload
    $imagePath = null;
    if (!empty($_FILES['achievement_image']['name'])) {
        $uploadResult = handle_file_upload($_FILES['achievement_image'], 'achievements', ['jpg', 'jpeg', 'png', 'webp']);
        if (!$uploadResult['success']) {
            respond_achievement(false, $uploadResult['error'], $returnUrl);
        }
        $imagePath = $uploadResult['path'];
    }

    try {
        if ($id) {
            // UPDATE
            $sql = "UPDATE achievements SET 
                    title = :title, 
                    category = :cat, 
                    recipient = :rec, 
                    award_year = :yr, 
                    badge_text = :badge, 
                    description = :desc, 
                    priority = :prio, 
                    status = :status, 
                    updated_at = NOW()";
            $params = [
                ':title' => $title,
                ':cat'   => $category,
                ':rec'   => $recipient,
                ':yr'    => $awardYear,
                ':badge' => $badgeText,
                ':desc'  => $description,
                ':prio'  => $priority,
                ':status'=> $status,
                ':id'    => $id
            ];

            if ($imagePath) {
                $sql .= ", image_path = :img";
                $params[':img'] = $imagePath;
            }

            $sql .= " WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            respond_achievement(true, "Achievement '{$title}' updated successfully.", $returnUrl);
        } else {
            // INSERT
            $sql = "INSERT INTO achievements 
                    (title, category, recipient, award_year, badge_text, description, image_path, priority, status, created_at, updated_at) 
                    VALUES (:title, :cat, :rec, :yr, :badge, :desc, :img, :prio, :status, NOW(), NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':title' => $title,
                ':cat'   => $category,
                ':rec'   => $recipient,
                ':yr'    => $awardYear,
                ':badge' => $badgeText,
                ':desc'  => $description,
                ':img'   => $imagePath,
                ':prio'  => $priority,
                ':status'=> $status
            ]);

            respond_achievement(true, "New achievement '{$title}' added successfully.", $returnUrl);
        }
    } catch (Exception $e) {
        error_log("Achievement save error: " . $e->getMessage());
        respond_achievement(false, 'Database error: ' . $e->getMessage(), $returnUrl);
    }
}

redirect($returnUrl);

