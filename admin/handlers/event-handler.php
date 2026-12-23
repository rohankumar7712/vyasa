<?php
// ========================================================
// EVENT & PROGRAM CRUD HANDLER
// Supports Create, Update, Delete, Status Toggle, Image & PDF Uploads
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/csrf.php';
require_once __DIR__ . '/../../core/validator.php';
require_once __DIR__ . '/../../core/events-helper.php';
require_once __DIR__ . '/../includes/auth-guard.php';

$pdo = get_db_connection();
ensure_events_table($pdo);
ensure_event_registrations_table($pdo);

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$returnUrl = $_POST['return_url'] ?? 'admin/events.php';

function respond_event(bool $success, string $message, string $fallbackUrl, array $data = []): void {
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
        exit;
    }
    flash_set($success ? 'success' : 'error', $message);
    redirect($fallbackUrl);
}

// 1. Delete Event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
    require_admin_permission('events', 'delete');
    if (!csrf_validate()) {
        respond_event(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    try {
        $stmt = $pdo->prepare("SELECT title, image_path, attachment_pdf FROM events WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            foreach (['image_path', 'attachment_pdf'] as $col) {
                if (!empty($row[$col]) && str_starts_with($row[$col], 'uploads/')) {
                    $filePath = ROOT_PATH . DIRECTORY_SEPARATOR . ltrim($row[$col], '/\\');
                    if (file_exists($filePath) && is_file($filePath)) {
                        @unlink($filePath);
                    }
                }
            }
        }

        $delStmt = $pdo->prepare("DELETE FROM events WHERE id = :id");
        $delStmt->execute([':id' => $id]);

        respond_event(true, "Event '" . ($row['title'] ?? 'Selected event') . "' deleted successfully.", $returnUrl);
    } catch (Exception $e) {
        error_log("Event delete error: " . $e->getMessage());
        respond_event(false, 'Failed to delete event.', $returnUrl);
    }
}

// 2. Toggle Status (published <-> draft)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'toggle_status') {
    require_admin_permission('events', 'edit');
    if (!csrf_validate()) {
        respond_event(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT status, title FROM events WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($item) {
        $newStatus = ($item['status'] === 'published') ? 'draft' : 'published';
        $update = $pdo->prepare("UPDATE events SET status = :status, updated_at = NOW() WHERE id = :id");
        $update->execute([':status' => $newStatus, ':id' => $id]);
        respond_event(true, "Event '{$item['title']}' is now {$newStatus}.", $returnUrl, ['new_status' => $newStatus]);
    } else {
        respond_event(false, 'Event not found.', $returnUrl);
    }
}

// 3. Save or Update Event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['save', 'create', 'update'], true)) {
    if (!csrf_validate()) {
        respond_event(false, 'Security token expired.', $returnUrl);
    }

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    require_admin_permission('events', $id ? 'edit' : 'create');

    $validTypes = ['flagship', 'seminar', 'sports', 'fest', 'workshop', 'webinar', 'competition'];
    $title         = sanitize_text($_POST['title'] ?? '');
    $eventType     = in_array($_POST['event_type'] ?? '', $validTypes, true) ? $_POST['event_type'] : 'seminar';
    $badgeText     = sanitize_text($_POST['badge_text'] ?? '');
    $eventDate     = !empty($_POST['event_date']) ? sanitize_text($_POST['event_date']) : null;
    $dateLabel     = sanitize_text($_POST['date_label'] ?? '');
    $timeText      = sanitize_text($_POST['time_text'] ?? '');
    $venue         = sanitize_text($_POST['venue'] ?? '');
    $speakerOrHost = sanitize_text($_POST['speaker_or_host'] ?? '');
    $shortDesc     = sanitize_text($_POST['short_desc'] ?? '');
    $fullDetails   = trim($_POST['full_details'] ?? '');
    $actionLabel   = sanitize_text($_POST['action_label'] ?? '');
    $actionUrl     = trim(sanitize_text($_POST['action_url'] ?? ''));
    $isFeatured    = !empty($_POST['is_featured']) ? 1 : 0;
    $status        = in_array($_POST['status'] ?? '', ['published', 'draft', 'archived'], true) ? $_POST['status'] : 'published';

    if (empty($title)) {
        respond_event(false, 'Please provide an event title.', $returnUrl);
    }

    if ($dateLabel === '' && $eventDate) {
        $dateLabel = strtoupper(date('F d', strtotime($eventDate)));
    }

    if ($actionLabel === '') {
        $actionLabel = match ($eventType) {
            'seminar'     => 'Event Agenda →',
            'sports'      => 'View Fixtures →',
            'fest'        => 'Explore Gallery →',
            'workshop'    => 'REGISTER',
            'webinar'     => 'JOIN LIVE',
            'competition' => 'Submit Registration →',
            default       => 'View Schedule',
        };
    }

    // Handle optional Cover Image upload
    $imagePath = null;
    if (!empty($_FILES['event_image']['name'])) {
        $uploadResult = handle_file_upload($_FILES['event_image'], 'events', ALLOWED_IMG_EXTENSIONS);
        if (!$uploadResult['success']) {
            respond_event(false, $uploadResult['error'], $returnUrl);
        }
        $imagePath = $uploadResult['path'];
    }

    // Handle optional Agenda / Fixtures PDF upload
    $pdfPath = null;
    if (!empty($_FILES['attachment_pdf']['name'])) {
        $pdfResult = handle_file_upload($_FILES['attachment_pdf'], 'events/docs', ['pdf', 'doc', 'docx']);
        if (!$pdfResult['success']) {
            respond_event(false, $pdfResult['error'], $returnUrl);
        }
        $pdfPath = $pdfResult['path'];
    }

    try {
        if ($id) {
            $oldStmt = $pdo->prepare("SELECT image_path, attachment_pdf FROM events WHERE id = :id");
            $oldStmt->execute([':id' => $id]);
            $oldRow = $oldStmt->fetch(PDO::FETCH_ASSOC) ?: [];

            $finalImg = $imagePath ?: ($oldRow['image_path'] ?? null);
            $finalPdf = $pdfPath ?: ($oldRow['attachment_pdf'] ?? null);

            if ($imagePath && !empty($oldRow['image_path']) && str_starts_with($oldRow['image_path'], 'uploads/')) {
                $oldImgFile = ROOT_PATH . DIRECTORY_SEPARATOR . ltrim($oldRow['image_path'], '/\\');
                if (file_exists($oldImgFile) && is_file($oldImgFile)) {
                    @unlink($oldImgFile);
                }
            }
            if ($pdfPath && !empty($oldRow['attachment_pdf']) && str_starts_with($oldRow['attachment_pdf'], 'uploads/')) {
                $oldPdfFile = ROOT_PATH . DIRECTORY_SEPARATOR . ltrim($oldRow['attachment_pdf'], '/\\');
                if (file_exists($oldPdfFile) && is_file($oldPdfFile)) {
                    @unlink($oldPdfFile);
                }
            }

            $stmt = $pdo->prepare("
                UPDATE events SET
                    title = :title,
                    event_type = :event_type,
                    badge_text = :badge_text,
                    event_date = :event_date,
                    date_label = :date_label,
                    time_text = :time_text,
                    venue = :venue,
                    speaker_or_host = :speaker_or_host,
                    short_desc = :short_desc,
                    full_details = :full_details,
                    image_path = :image_path,
                    attachment_pdf = :attachment_pdf,
                    action_label = :action_label,
                    action_url = :action_url,
                    is_featured = :is_featured,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id
            ");
            $stmt->execute([
                ':title'           => $title,
                ':event_type'      => $eventType,
                ':badge_text'      => $badgeText ?: null,
                ':event_date'      => $eventDate,
                ':date_label'      => $dateLabel ?: null,
                ':time_text'       => $timeText ?: null,
                ':venue'           => $venue ?: null,
                ':speaker_or_host' => $speakerOrHost ?: null,
                ':short_desc'      => $shortDesc ?: null,
                ':full_details'    => $fullDetails ?: null,
                ':image_path'      => $finalImg,
                ':attachment_pdf'  => $finalPdf,
                ':action_label'    => $actionLabel,
                ':action_url'      => $actionUrl ?: null,
                ':is_featured'     => $isFeatured,
                ':status'          => $status,
                ':id'              => $id,
            ]);
            respond_event(true, "Event '{$title}' updated successfully.", $returnUrl);
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO events
                    (title, event_type, badge_text, event_date, date_label, time_text, venue, speaker_or_host, short_desc, full_details, image_path, attachment_pdf, action_label, action_url, is_featured, status, created_at, updated_at)
                VALUES
                    (:title, :event_type, :badge_text, :event_date, :date_label, :time_text, :venue, :speaker_or_host, :short_desc, :full_details, :image_path, :attachment_pdf, :action_label, :action_url, :is_featured, :status, NOW(), NOW())
            ");
            $stmt->execute([
                ':title'           => $title,
                ':event_type'      => $eventType,
                ':badge_text'      => $badgeText ?: null,
                ':event_date'      => $eventDate,
                ':date_label'      => $dateLabel ?: null,
                ':time_text'       => $timeText ?: null,
                ':venue'           => $venue ?: null,
                ':speaker_or_host' => $speakerOrHost ?: null,
                ':short_desc'      => $shortDesc ?: null,
                ':full_details'    => $fullDetails ?: null,
                ':image_path'      => $imagePath,
                ':attachment_pdf'  => $pdfPath,
                ':action_label'    => $actionLabel,
                ':action_url'      => $actionUrl ?: null,
                ':is_featured'     => $isFeatured,
                ':status'          => $status,
            ]);
            respond_event(true, "New event '{$title}' created successfully.", $returnUrl);
        }
    } catch (Exception $e) {
        error_log("Event save error: " . $e->getMessage());
        respond_event(false, 'Failed to save event.', $returnUrl);
    }
}

// 4. Update Event Registration Status & Admin Notes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update_registration_status') {
    require_admin_permission('events', 'edit');
    $regReturn = $_POST['return_url'] ?? 'admin/event-registrations.php';
    if (!csrf_validate()) {
        respond_event(false, 'Security token expired.', $regReturn);
    }

    $regId      = (int)($_POST['id'] ?? 0);
    $regStatus  = in_array($_POST['status'] ?? '', ['pending', 'confirmed', 'cancelled'], true) ? $_POST['status'] : 'pending';
    $adminNotes = trim((string)($_POST['admin_notes'] ?? ''));

    try {
        $stmt = $pdo->prepare("UPDATE event_registrations SET status = :status, admin_notes = :notes WHERE id = :id");
        $stmt->execute([
            ':status' => $regStatus,
            ':notes'  => $adminNotes !== '' ? $adminNotes : null,
            ':id'     => $regId,
        ]);
        respond_event(true, 'Registration #' . $regId . ' updated to ' . ucfirst($regStatus) . '.', $regReturn);
    } catch (Exception $e) {
        error_log("Registration update error: " . $e->getMessage());
        respond_event(false, 'Failed to update registration.', $regReturn);
    }
}

// 5. Delete Event Registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete_registration') {
    require_admin_permission('events', 'delete');
    $regReturn = $_POST['return_url'] ?? 'admin/event-registrations.php';
    if (!csrf_validate()) {
        respond_event(false, 'Security token expired.', $regReturn);
    }

    $regId = (int)($_POST['id'] ?? 0);
    try {
        $stmt = $pdo->prepare("DELETE FROM event_registrations WHERE id = :id");
        $stmt->execute([':id' => $regId]);
        respond_event(true, 'Registration #' . $regId . ' deleted successfully.', $regReturn);
    } catch (Exception $e) {
        error_log("Registration delete error: " . $e->getMessage());
        respond_event(false, 'Failed to delete registration.', $regReturn);
    }
}

redirect('admin/events.php');

