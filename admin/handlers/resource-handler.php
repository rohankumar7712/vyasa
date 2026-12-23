<?php
// ========================================================
// RESOURCE / DOWNLOADABLE NEWSLETTER ACTION HANDLER
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/validator.php';
require_once __DIR__ . '/../includes/auth-guard.php';

$pdo = get_db_connection();
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$returnUrl = sanitize_text($_POST['return_url'] ?? $_GET['return_url'] ?? 'admin/resources.php');

function respond_resource($success, $message, $fallbackUrl = 'admin/resources.php', $data = []) {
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

// 1. Delete Resource
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
    require_admin_permission('resources', 'delete');
    if (!csrf_validate()) {
        respond_resource(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    try {
        $stmt = $pdo->prepare("SELECT file_path, thumbnail_path, title FROM resources WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if ($row) {
            if (!empty($row['file_path'])) {
                $f = ROOT_PATH . DIRECTORY_SEPARATOR . ltrim($row['file_path'], '/\\');
                if (file_exists($f) && is_file($f)) @unlink($f);
            }
            if (!empty($row['thumbnail_path']) && strpos($row['thumbnail_path'], 'uploads/') !== false) {
                $t = ROOT_PATH . DIRECTORY_SEPARATOR . ltrim($row['thumbnail_path'], '/\\');
                if (file_exists($t) && is_file($t)) @unlink($t);
            }
        }

        $delStmt = $pdo->prepare("DELETE FROM resources WHERE id = :id");
        $delStmt->execute([':id' => $id]);

        respond_resource(true, "Resource '" . ($row['title'] ?? 'Selected file') . "' deleted successfully.", $returnUrl);
    } catch (Exception $e) {
        error_log("Resource delete error: " . $e->getMessage());
        respond_resource(false, 'Failed to delete resource.', $returnUrl);
    }
}

// 2. Toggle Status (published <-> draft)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'toggle_status') {
    require_admin_permission('resources', 'edit');
    if (!csrf_validate()) {
        respond_resource(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT status, title FROM resources WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();

    if ($item) {
        $newStatus = ($item['status'] === 'published') ? 'draft' : 'published';
        $update = $pdo->prepare("UPDATE resources SET status = :status, updated_at = NOW() WHERE id = :id");
        $update->execute([':status' => $newStatus, ':id' => $id]);
        respond_resource(true, "Resource '{$item['title']}' is now {$newStatus}.", $returnUrl, ['new_status' => $newStatus]);
    } else {
        respond_resource(false, 'Resource not found.', $returnUrl);
    }
}

// 3. Save or Update Resource (Create / Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['save', 'create', 'update'])) {
    if (!csrf_validate()) {
        respond_resource(false, 'Security token expired.', $returnUrl);
    }

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    require_admin_permission('resources', $id ? 'edit' : 'create');
    $title = sanitize_text($_POST['title'] ?? '');
    $gradeLevel = sanitize_text($_POST['grade_level'] ?? 'All Grades');
    $publishDate = sanitize_text($_POST['publish_date'] ?? date('F Y'));
    $description = sanitize_text($_POST['description'] ?? '');
    $status = in_array($_POST['status'] ?? '', ['published', 'draft', 'archived']) ? $_POST['status'] : 'published';

    if (empty($title)) {
        respond_resource(false, 'Please provide a title for the resource.', $returnUrl);
    }

    // Handle PDF / Document Upload or External / Drive URL
    $filePath = null;
    $fileSize = null;
    $externalFileUrl = trim((string)($_POST['file_url'] ?? ''));
    if (!empty($_FILES['resource_file']['name'])) {
        $uploadResult = handle_file_upload($_FILES['resource_file'], 'resources', ALLOWED_DOC_EXTENSIONS, MAX_DOC_UPLOAD_SIZE);
        if (!$uploadResult['success']) {
            respond_resource(false, $uploadResult['error'], $returnUrl);
        }
        $filePath = $uploadResult['path'];
        $actualFile = ROOT_PATH . DIRECTORY_SEPARATOR . ltrim($filePath, '/\\');
        if (file_exists($actualFile)) {
            $bytes = filesize($actualFile);
            $fileSize = $bytes > 1048576 ? round($bytes / 1048576, 1) . ' MB' : round($bytes / 1024, 1) . ' KB';
        }
    } elseif ($externalFileUrl !== '' && preg_match('#^https?://#i', $externalFileUrl)) {
        $filePath = $externalFileUrl;
        $fileSize = 'External Link';
    }

    // Handle Cover Image / Thumbnail Upload
    $thumbnailPath = null;
    if (!empty($_FILES['thumbnail_file']['name'])) {
        $thumbResult = handle_file_upload($_FILES['thumbnail_file'], 'resources', ['jpg', 'jpeg', 'png', 'webp']);
        if ($thumbResult['success']) {
            $thumbnailPath = $thumbResult['path'];
        }
    }

    try {
        if ($id) {
            // UPDATE
            $sql = "UPDATE resources SET 
                    title = :title, 
                    grade_level = :grade, 
                    publish_date = :pdate, 
                    description = :desc, 
                    status = :status, 
                    updated_at = NOW()";
            $params = [
                ':title' => $title,
                ':grade' => $gradeLevel,
                ':pdate' => $publishDate,
                ':desc'  => $description,
                ':status'=> $status,
                ':id'    => $id
            ];

            if ($filePath) {
                $sql .= ", file_path = :fp, file_size = :fs";
                $params[':fp'] = $filePath;
                $params[':fs'] = $fileSize;
            }

            if ($thumbnailPath) {
                $sql .= ", thumbnail_path = :tp";
                $params[':tp'] = $thumbnailPath;
            }

            $sql .= " WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            respond_resource(true, "Resource '{$title}' updated successfully.", $returnUrl);
        } else {
            // INSERT
            if (empty($filePath)) {
                // If no file uploaded on new creation, use default sample PDF
                $filePath = 'uploads/resources/the-pragnya-bulletin.pdf';
                $fileSize = '2.4 MB';
            }
            if (empty($thumbnailPath)) {
                $thumbnailPath = 'Images/The Pragnya Bulletin.webp';
            }

            $sql = "INSERT INTO resources 
                    (title, grade_level, publish_date, description, thumbnail_path, file_path, file_size, status, created_at, updated_at) 
                    VALUES (:title, :grade, :pdate, :desc, :tp, :fp, :fs, :status, NOW(), NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':title' => $title,
                ':grade' => $gradeLevel,
                ':pdate' => $publishDate,
                ':desc'  => $description,
                ':tp'    => $thumbnailPath,
                ':fp'    => $filePath,
                ':fs'    => $fileSize,
                ':status'=> $status
            ]);

            respond_resource(true, "New downloadable resource '{$title}' published successfully.", $returnUrl);
        }
    } catch (Exception $e) {
        error_log("Resource save error: " . $e->getMessage());
        respond_resource(false, 'Database error: ' . $e->getMessage(), $returnUrl);
    }
}

redirect($returnUrl);

