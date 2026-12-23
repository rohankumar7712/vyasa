<?php
// ========================================================
// ANNOUNCEMENT ACTION HANDLER (CRUD + PDF UPLOAD + STATUS TOGGLE)
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/validator.php';
require_once __DIR__ . '/../includes/auth-guard.php';

$pdo = get_db_connection();
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$returnUrl = sanitize_text($_POST['return_url'] ?? $_GET['return_url'] ?? 'admin/announcements.php');

function respond_announcement($success, $message, $fallbackUrl = 'admin/announcements.php', $data = []) {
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

/**
 * Synchronize database announcements to static JSON files for high performance and offline fallback
 */
function sync_announcements_json($pdo) {
    try {
        $stmt = $pdo->query("SELECT id, title, description, file_path as banner, 
                                    button_text as buttonText, button_url as buttonUrl, 
                                    start_date as startDate, end_date as endDate, 
                                    display_type as displayType, position, status, priority 
                             FROM announcements 
                             ORDER BY priority ASC, created_at DESC");
        $all = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $formatted = array_map(function($a) {
            return [
                'id'          => (int)$a['id'],
                'title'       => $a['title'],
                'description' => $a['description'],
                'banner'      => $a['banner'] ?: '',
                'buttonText'  => $a['buttonText'] ?: 'Learn More',
                'buttonUrl'   => $a['buttonUrl'] ?: '#',
                'startDate'   => $a['startDate'],
                'endDate'     => $a['endDate'],
                'displayType' => $a['displayType'] ?: 'floating',
                'position'    => $a['position'] ?: 'bottom-right',
                'status'      => $a['status'],
                'priority'    => (int)$a['priority']
            ];
        }, $all);

        $json = json_encode($formatted, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $targets = [
            ROOT_PATH . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'announcements.json',
            ROOT_PATH . DIRECTORY_SEPARATOR . 'frontend' . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'announcements.json'
        ];
        foreach ($targets as $tgt) {
            $dir = dirname($tgt);
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            @file_put_contents($tgt, $json);
        }
    } catch (Exception $e) {
        error_log("Failed to sync announcements json: " . $e->getMessage());
    }
}

// 1. Delete Announcement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
    require_admin_permission('announcements', 'delete');
    if (!csrf_validate()) {
        respond_announcement(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    try {
        // Find file to delete if exists
        $stmt = $pdo->prepare("SELECT file_path FROM announcements WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $filePath = $stmt->fetchColumn();

        if ($filePath && file_exists(ROOT_PATH . DIRECTORY_SEPARATOR . $filePath)) {
            @unlink(ROOT_PATH . DIRECTORY_SEPARATOR . $filePath);
        }

        $delStmt = $pdo->prepare("DELETE FROM announcements WHERE id = :id");
        $delStmt->execute([':id' => $id]);

        sync_announcements_json($pdo);

        respond_announcement(true, 'Announcement deleted successfully.', $returnUrl);
    } catch (Exception $e) {
        error_log("Announcement delete error: " . $e->getMessage());
        respond_announcement(false, 'Failed to delete announcement.', $returnUrl);
    }
}

// 2. Toggle Status (published <-> draft)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'toggle_status') {
    require_admin_permission('announcements', 'edit');
    if (!csrf_validate()) {
        respond_announcement(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT status, title FROM announcements WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();

    if ($item) {
        $newStatus = ($item['status'] === 'published') ? 'draft' : 'published';
        $update = $pdo->prepare("UPDATE announcements SET status = :status, updated_at = NOW() WHERE id = :id");
        $update->execute([':status' => $newStatus, ':id' => $id]);
        
        sync_announcements_json($pdo);

        respond_announcement(true, "Announcement '{$item['title']}' is now {$newStatus}.", $returnUrl, ['new_status' => $newStatus]);
    } else {
        respond_announcement(false, 'Announcement not found.', $returnUrl);
    }
}

// 3. Save or Update Announcement (Create / Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['save', 'create', 'update'])) {
    if (!csrf_validate()) {
        respond_announcement(false, 'Security token expired.', $returnUrl);
    }

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    require_admin_permission('announcements', $id ? 'edit' : 'create');
    $title = sanitize_text($_POST['title'] ?? '');
    $description = sanitize_text($_POST['description'] ?? ($_POST['content'] ?? ''));
    $fullDetails = sanitize_text($_POST['full_details'] ?? '');
    $category = sanitize_text($_POST['category'] ?? 'General');
    $buttonText = sanitize_text($_POST['button_text'] ?? '');
    $buttonUrl = sanitize_text($_POST['button_url'] ?? '');
    $displayType = in_array($_POST['display_type'] ?? '', ['floating', 'circular', 'banner', 'popup']) ? $_POST['display_type'] : 'circular';
    $position = in_array($_POST['position'] ?? '', ['bottom-right', 'bottom-left', 'top-right', 'top-left']) ? $_POST['position'] : 'bottom-right';
    $startDate = !empty($_POST['start_date']) ? sanitize_text($_POST['start_date']) : null;
    $endDate = !empty($_POST['end_date']) ? sanitize_text($_POST['end_date']) : null;
    $priority = (int)($_POST['priority'] ?? 1);
    $status = in_array($_POST['status'] ?? '', ['published', 'draft', 'archived']) ? $_POST['status'] : 'published';

    if (empty($title)) {
        respond_announcement(false, 'Please provide an announcement title.', $returnUrl);
    }

    // Handle PDF / Doc attachment upload
    $filePath = null;
    if (!empty($_FILES['circular_file']['name'])) {
        $uploadResult = handle_file_upload($_FILES['circular_file'], 'circulars', ['pdf', 'doc', 'docx']);
        if (!$uploadResult['success']) {
            respond_announcement(false, $uploadResult['error'], $returnUrl);
        }
        $filePath = $uploadResult['path'];
    }

    try {
        if ($id) {
            // UPDATE
            $sql = "UPDATE announcements SET 
                    title = :title, 
                    description = :desc, 
                    full_details = :full_details,
                    category = :cat, 
                    button_text = :bt, 
                    button_url = :bu, 
                    display_type = :dt, 
                    position = :pos,
                    start_date = :sd,
                    end_date = :ed,
                    priority = :prio, 
                    status = :status, 
                    updated_at = NOW()";
            $params = [
                ':title'        => $title,
                ':desc'         => $description,
                ':full_details' => $fullDetails,
                ':cat'          => $category,
                ':bt'           => $buttonText,
                ':bu'           => $buttonUrl,
                ':dt'           => $displayType,
                ':pos'          => $position,
                ':sd'           => $startDate,
                ':ed'           => $endDate,
                ':prio'         => $priority,
                ':status'       => $status,
                ':id'           => $id
            ];

            if ($filePath) {
                $sql .= ", file_path = :fp";
                $params[':fp'] = $filePath;
            }

            $sql .= " WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            sync_announcements_json($pdo);

            respond_announcement(true, "Announcement '{$title}' updated successfully.", $returnUrl);
        } else {
            // INSERT
            $sql = "INSERT INTO announcements 
                    (title, description, full_details, category, file_path, button_text, button_url, display_type, position, start_date, end_date, priority, status, created_at, updated_at) 
                    VALUES (:title, :desc, :full_details, :cat, :fp, :bt, :bu, :dt, :pos, :sd, :ed, :prio, :status, NOW(), NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':title'        => $title,
                ':desc'         => $description,
                ':full_details' => $fullDetails,
                ':cat'          => $category,
                ':fp'           => $filePath,
                ':bt'           => $buttonText,
                ':bu'           => $buttonUrl,
                ':dt'           => $displayType,
                ':pos'          => $position,
                ':sd'           => $startDate,
                ':ed'           => $endDate,
                ':prio'         => $priority,
                ':status'       => $status
            ]);

            sync_announcements_json($pdo);

            respond_announcement(true, "New circular '{$title}' published successfully.", $returnUrl);
        }
    } catch (Exception $e) {
        error_log("Announcement save error: " . $e->getMessage());
        respond_announcement(false, 'Database error: ' . $e->getMessage(), $returnUrl);
    }
}

redirect($returnUrl);
