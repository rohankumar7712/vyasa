<?php
// ========================================================
// CAMPUS VISIT HANDLER
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/validator.php';
require_once __DIR__ . '/../includes/auth-guard.php';

$pdo = get_db_connection();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update_status') {
    require_admin_permission('campus_visits', 'edit');
    if (!csrf_validate()) {
        flash_set('error', 'Security token expired.');
        redirect('admin/campus-visits.php');
    }

    $id = (int)($_POST['id'] ?? $_POST['visit_id'] ?? 0);
    $status = sanitize_text($_POST['status'] ?? $_POST['new_status'] ?? 'pending');

    $validStatuses = ['pending', 'confirmed', 'completed', 'cancelled'];
    if ($id <= 0 || !in_array($status, $validStatuses, true)) {
        flash_set('error', 'Invalid visit or status.');
        redirect('admin/campus-visits.php');
    }

    if (array_key_exists('admin_notes', $_POST)) {
        $adminNotes = sanitize_text($_POST['admin_notes'] ?? '');
        $stmt = $pdo->prepare("UPDATE campus_visits SET status = :status, admin_notes = :notes, updated_at = NOW() WHERE id = :id");
        $stmt->execute([':status' => $status, ':notes' => $adminNotes, ':id' => $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE campus_visits SET status = :status, updated_at = NOW() WHERE id = :id");
        $stmt->execute([':status' => $status, ':id' => $id]);
    }

    flash_set('success', 'Campus visit #' . $id . ' status updated to ' . ucfirst($status) . '.');
    redirect('admin/campus-visits.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update_booking') {
    require_admin_permission('campus_visits', 'edit');
    if (!csrf_validate()) {
        flash_set('error', 'Security token expired.');
        redirect('admin/campus-visits.php');
    }

    $id            = (int)($_POST['id'] ?? 0);
    $firstName     = sanitize_text($_POST['first_name'] ?? '');
    $lastName      = sanitize_text($_POST['last_name'] ?? '');
    $email         = sanitize_email($_POST['email'] ?? '');
    $phone         = sanitize_phone($_POST['phone'] ?? '');
    $studentName   = sanitize_text($_POST['student_name'] ?? '');
    $grade         = sanitize_text($_POST['grade'] ?? '');
    $preferredDate = sanitize_text($_POST['preferred_date'] ?? '');
    $preferredTime = sanitize_text($_POST['preferred_time'] ?? '');
    $visitorsCount = max(1, (int)($_POST['visitors_count'] ?? 1));
    $specialNotes  = sanitize_text($_POST['special_notes'] ?? '');
    $adminNotes    = sanitize_text($_POST['admin_notes'] ?? '');
    $status        = sanitize_text($_POST['status'] ?? 'pending');

    $validStatuses = ['pending', 'confirmed', 'completed', 'cancelled'];
    if ($id <= 0 || $firstName === '' || $studentName === '' || $preferredDate === '' || !in_array($status, $validStatuses, true)) {
        flash_set('error', 'Please fill in all required booking fields (Parent Name, Student Name, Visit Date, Status).');
        redirect('admin/campus-visits.php');
    }

    $stmt = $pdo->prepare("
        UPDATE campus_visits SET
            first_name = :fn,
            last_name = :ln,
            email = :email,
            phone = :phone,
            student_name = :student,
            grade = :grade,
            preferred_date = :pdate,
            preferred_time = :ptime,
            visitors_count = :visitors,
            special_notes = :snotes,
            admin_notes = :anotes,
            status = :status,
            updated_at = NOW()
        WHERE id = :id
    ");
    $stmt->execute([
        ':fn'       => $firstName,
        ':ln'       => $lastName,
        ':email'    => $email,
        ':phone'    => $phone,
        ':student'  => $studentName,
        ':grade'    => $grade,
        ':pdate'    => $preferredDate,
        ':ptime'    => $preferredTime,
        ':visitors' => $visitorsCount,
        ':snotes'   => $specialNotes,
        ':anotes'   => $adminNotes,
        ':status'   => $status,
        ':id'       => $id,
    ]);

    flash_set('success', 'Campus visit #' . $id . ' details & schedule updated successfully.');
    redirect('admin/campus-visits.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
    require_admin_permission('campus_visits', 'delete');
    if (!csrf_validate()) {
        flash_set('error', 'Security token expired.');
        redirect('admin/campus-visits.php');
    }

    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM campus_visits WHERE id = :id");
    $stmt->execute([':id' => $id]);

    flash_set('success', 'Visit request deleted.');
    redirect('admin/campus-visits.php');
}

redirect('admin/campus-visits.php');
