<?php
// ========================================================
// INQUIRY ACTION HANDLER (UPDATE STATUS, NOTES, DELETE, EXPORT CSV)
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/csrf.php';
require_once __DIR__ . '/../../core/validator.php';
require_once __DIR__ . '/../includes/auth-guard.php';

$pdo = get_db_connection();
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Helper to determine return URL
function get_inquiry_return_url() {
    $returnUrl = $_POST['return_url'] ?? $_GET['return_url'] ?? '';
    if (!empty($returnUrl) && strpos($returnUrl, 'admin/inquiries.php') !== false) {
        return $returnUrl;
    }
    return 'admin/inquiries.php';
}

// 1. CSV EXPORT (Supports Active Filters)
if ($action === 'export_csv') {
    require_admin_permission('inquiries', 'export');
    $search = trim($_GET['q'] ?? '');
    $status = trim($_GET['status'] ?? '');
    $source = trim($_GET['source'] ?? '');

    $sql = "SELECT id, full_name, email, phone, subject, message, source_page, status, admin_notes, created_at FROM inquiries WHERE 1=1";
    $params = [];

    if (!empty($status)) {
        $sql .= " AND status = :status";
        $params[':status'] = $status;
    }
    if (!empty($source)) {
        $sql .= " AND source_page = :source";
        $params[':source'] = $source;
    }
    if (!empty($search)) {
        $sql .= " AND (full_name LIKE :q OR email LIKE :q OR phone LIKE :q OR subject LIKE :q OR message LIKE :q)";
        $params[':q'] = '%' . $search . '%';
    }

    $sql .= " ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    $filename = 'vyasa_inquiries_' . date('Y-m-d_His') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);

    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Applicant Name', 'Email', 'Phone', 'Subject', 'Message', 'Source Page', 'Lead Status', 'Counselor Notes', 'Submitted At']);

    foreach ($rows as $row) {
        fputcsv($output, [
            $row['id'],
            $row['full_name'],
            $row['email'],
            $row['phone'],
            $row['subject'],
            $row['message'],
            $row['source_page'],
            strtoupper($row['status']),
            $row['admin_notes'] ?? '',
            $row['created_at']
        ]);
    }
    fclose($output);
    exit;
}

// 2. UPDATE STATUS & COUNSELOR NOTES
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update_status') {
    require_admin_permission('inquiries', 'edit');
    if (!csrf_validate()) {
        flash_set('error', 'Security token expired. Please try again.');
        redirect(get_inquiry_return_url());
    }

    $id = (int)($_POST['id'] ?? $_POST['inquiry_id'] ?? 0);
    $status = sanitize_text($_POST['status'] ?? $_POST['new_status'] ?? 'new');
    $hasNotes = isset($_POST['admin_notes']);
    $adminNotes = $hasNotes ? sanitize_text($_POST['admin_notes']) : null;

    $validStatuses = ['new', 'contacted', 'in_progress', 'enrolled', 'closed'];
    if (!in_array($status, $validStatuses, true)) {
        flash_set('error', 'Invalid lead status selected.');
        redirect(get_inquiry_return_url());
    }

    if ($id <= 0) {
        flash_set('error', 'Invalid inquiry identifier.');
        redirect(get_inquiry_return_url());
    }

    if ($hasNotes) {
        $stmt = $pdo->prepare("UPDATE inquiries SET status = :status, admin_notes = :notes, updated_at = NOW() WHERE id = :id");
        $stmt->execute([':status' => $status, ':notes' => $adminNotes, ':id' => $id]);
        flash_set('success', 'Inquiry #' . $id . ' details & notes updated successfully.');
    } else {
        $stmt = $pdo->prepare("UPDATE inquiries SET status = :status, updated_at = NOW() WHERE id = :id");
        $stmt->execute([':status' => $status, ':id' => $id]);
        flash_set('success', 'Lead #' . $id . ' status changed to ' . ucfirst($status) . '.');
    }

    redirect(get_inquiry_return_url());
}

// 3. DELETE INQUIRY
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
    require_admin_permission('inquiries', 'delete');
    if (!csrf_validate()) {
        flash_set('error', 'Security token expired. Please try again.');
        redirect(get_inquiry_return_url());
    }

    $id = (int)($_POST['id'] ?? $_POST['inquiry_id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM inquiries WHERE id = :id");
        $stmt->execute([':id' => $id]);
        flash_set('success', 'Inquiry #' . $id . ' permanently deleted.');
    } else {
        flash_set('error', 'Invalid inquiry identifier.');
    }

    redirect(get_inquiry_return_url());
}

redirect('admin/inquiries.php');
