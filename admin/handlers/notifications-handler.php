<?php
// ========================================================
// ADMIN NOTIFICATIONS HANDLER (POLL + MARK READ / ALL READ)
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/csrf.php';
require_once __DIR__ . '/../includes/auth-guard.php';
require_once __DIR__ . '/../includes/notifications-helper.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = get_db_connection();
$adminId = (int)($currentAdmin['id'] ?? 0);
$action = $_POST['action'] ?? $_GET['action'] ?? 'poll';

if ($adminId <= 0) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'poll') {
    $data = fetch_admin_notifications($pdo, $adminId, 12);
    echo json_encode([
        'success'      => true,
        'can_see'      => $data['can_see'],
        'unread_count' => $data['unread_count'],
        'items'        => $data['items'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

if (!csrf_validate()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Security token expired.']);
    exit;
}

ensure_admin_notification_reads_table($pdo);

if ($action === 'mark_read') {
    $sourceType = trim((string)($_POST['source_type'] ?? ''));
    $sourceId   = (int)($_POST['source_id'] ?? 0);

    if (!in_array($sourceType, ['inquiry', 'visit', 'job_app'], true) || $sourceId <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid notification reference.']);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT IGNORE INTO admin_notification_reads (admin_id, source_type, source_id)
        VALUES (:aid, :stype, :sid)
    ");
    $stmt->execute([
        ':aid'   => $adminId,
        ':stype' => $sourceType,
        ':sid'   => $sourceId,
    ]);

    $data = fetch_admin_notifications($pdo, $adminId, 12);
    echo json_encode([
        'success'      => true,
        'unread_count' => $data['unread_count'],
        'items'        => $data['items'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($action === 'mark_all_read') {
    if (admin_can('inquiries', 'view')) {
        $stmt = $pdo->prepare("
            INSERT IGNORE INTO admin_notification_reads (admin_id, source_type, source_id)
            SELECT :aid, 'inquiry', id FROM inquiries WHERE status = 'new'
        ");
        $stmt->execute([':aid' => $adminId]);
    }

    if (admin_can('campus_visits', 'view')) {
        $stmt = $pdo->prepare("
            INSERT IGNORE INTO admin_notification_reads (admin_id, source_type, source_id)
            SELECT :aid, 'visit', id FROM campus_visits WHERE status = 'pending'
        ");
        $stmt->execute([':aid' => $adminId]);
    }

    if (admin_can('careers', 'view')) {
        $stmt = $pdo->prepare("
            INSERT IGNORE INTO admin_notification_reads (admin_id, source_type, source_id)
            SELECT :aid, 'job_app', id FROM job_applications WHERE status = 'new'
        ");
        $stmt->execute([':aid' => $adminId]);
    }

    $data = fetch_admin_notifications($pdo, $adminId, 12);
    echo json_encode([
        'success'      => true,
        'unread_count' => $data['unread_count'],
        'items'        => $data['items'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Unknown action.']);

