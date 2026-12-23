<?php
// ========================================================
// API: SUBMIT COMPETITION / EVENT REGISTRATION
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/validator.php';
require_once __DIR__ . '/../core/events-helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Invalid request method. Expected POST.'], 405);
}

// 1. Validate CSRF Token
$csrfToken = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($csrfToken) || !csrf_validate($csrfToken)) {
    json_response(['success' => false, 'message' => 'Security token invalid or expired. Please refresh the page.'], 403);
}

// 2. Honeypot Spam Protection
if (!empty($_POST['website_url']) || !empty($_POST['hp_field']) || !empty($_POST['company_url'])) {
    json_response(['success' => true, 'message' => 'Registration confirmed successfully.']);
}

$eventId       = (int)($_POST['event_id'] ?? 0);
$studentName   = sanitize_text($_POST['student_name'] ?? '');
$schoolOrGrade = sanitize_text($_POST['school_or_grade'] ?? '');
$email         = sanitize_email($_POST['email'] ?? '');
$phone         = sanitize_phone($_POST['phone'] ?? '');
$teamOrNotes   = sanitize_text($_POST['team_or_notes'] ?? '');

if ($eventId <= 0) {
    json_response(['success' => false, 'message' => 'Please select a valid event or competition.'], 422);
}
if ($studentName === '') {
    json_response(['success' => false, 'message' => 'Please enter the participant full name.'], 422);
}
if ($schoolOrGrade === '') {
    json_response(['success' => false, 'message' => 'Please enter school name and grade/class.'], 422);
}
if ($email === '' || !is_valid_email($email)) {
    json_response(['success' => false, 'message' => 'Please enter a valid email address.'], 422);
}
if ($phone === '' || strlen(preg_replace('/[^0-9]/', '', $phone)) < 7) {
    json_response(['success' => false, 'message' => 'Please enter a valid contact phone number.'], 422);
}

try {
    $pdo = get_db_connection();
    ensure_events_table($pdo);
    ensure_event_registrations_table($pdo);

    $evStmt = $pdo->prepare("SELECT id, title FROM events WHERE id = :id AND status = 'published' LIMIT 1");
    $evStmt->execute([':id' => $eventId]);
    $event = $evStmt->fetch(PDO::FETCH_ASSOC);

    if (!$event) {
        json_response(['success' => false, 'message' => 'Selected competition or event is not available for registration.'], 404);
    }

    $ins = $pdo->prepare("
        INSERT INTO event_registrations
            (event_id, student_name, school_or_grade, email, phone, team_or_notes, status, created_at)
        VALUES
            (:event_id, :student_name, :school_or_grade, :email, :phone, :team_or_notes, 'pending', NOW())
    ");
    $ins->execute([
        ':event_id'        => $eventId,
        ':student_name'    => $studentName,
        ':school_or_grade' => $schoolOrGrade,
        ':email'           => $email,
        ':phone'           => $phone,
        ':team_or_notes'   => $teamOrNotes ?: null,
    ]);

    $regId = (int)$pdo->lastInsertId();
    json_response([
        'success'         => true,
        'registration_id' => $regId,
        'event_title'     => $event['title'],
        'message'         => 'Registration #' . $regId . ' submitted successfully for ' . $event['title'] . '!',
    ]);
} catch (Exception $e) {
    error_log("Event registration submit error: " . $e->getMessage());
    json_response(['success' => false, 'message' => 'Unable to submit registration right now. Please try again.'], 500);
}

