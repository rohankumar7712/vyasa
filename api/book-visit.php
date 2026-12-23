<?php
// ========================================================
// API: BOOK CAMPUS VISIT
// Saves visit booking to database and sends notifications
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/mail.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/validator.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Invalid request method.'], 405);
}

// 1. Validate CSRF Token
$csrfToken = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($csrfToken) || !csrf_validate($csrfToken)) {
    json_response(['success' => false, 'message' => 'Security token invalid or expired. Please refresh the page.'], 403);
}

// 2. Honeypot Spam Protection
if (!empty($_POST['website_url']) || !empty($_POST['hp_field']) || !empty($_POST['company_url'])) {
    json_response(['success' => true, 'message' => 'Your campus visit request has been recorded.']);
}

// 2. Extract & Sanitize
$firstName = sanitize_text($_POST['firstName'] ?? $_POST['first_name'] ?? '');
$lastName = sanitize_text($_POST['lastName'] ?? $_POST['last_name'] ?? '');
$email = sanitize_email($_POST['EmailAddress'] ?? $_POST['email'] ?? '');
$phone = sanitize_phone($_POST['PhoneNumber'] ?? $_POST['phone'] ?? '');
$studentName = sanitize_text($_POST['studentName'] ?? $_POST['student_name'] ?? '');
$grade = sanitize_text($_POST['grade'] ?? '');
$preferredDate = sanitize_text($_POST['preferredDate'] ?? $_POST['preferred_date'] ?? date('Y-m-d'));
$preferredTime = sanitize_text($_POST['preferredTime'] ?? $_POST['preferred_time'] ?? 'Morning');
$visitorsCount = (int)($_POST['visitorsCount'] ?? $_POST['visitors_count'] ?? 2);
$specialNotes = sanitize_text($_POST['specialNotes'] ?? $_POST['special_notes'] ?? '');

// 3. Validation
if (empty($firstName) || empty($lastName)) {
    json_response(['success' => false, 'message' => 'Please provide your full first and last name.'], 422);
}
if (!is_valid_email($email)) {
    json_response(['success' => false, 'message' => 'Please provide a valid email address.'], 422);
}
if (empty($phone) || strlen($phone) < 7) {
    json_response(['success' => false, 'message' => 'Please provide a valid phone number.'], 422);
}
if (empty($studentName)) {
    json_response(['success' => false, 'message' => "Please provide the student's name."], 422);
}

// 4. Save to Database
try {
    $pdo = get_db_connection();
    $sql = "INSERT INTO campus_visits (first_name, last_name, email, phone, student_name, grade, preferred_date, preferred_time, visitors_count, special_notes, status) 
            VALUES (:fn, :ln, :email, :phone, :student, :grade, :pdate, :ptime, :visitors, :notes, 'pending')";
    
    $stmt = $pdo->prepare($sql);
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
        ':notes'    => $specialNotes
    ]);

    $visitId = (int)$pdo->lastInsertId();

    // 5. Send Email Alert
    $adminEmail = get_setting('admissions_email', 'admissions@vyasainternational.com');
    $emailSubject = "New Campus Visit Request [#{$visitId}]: {$studentName} ({$grade})";
    $emailBody = "
        <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <h2 style='color: #002b7f;'>New Campus Visit Request</h2>
            <p><strong>Parent Name:</strong> " . e($firstName . ' ' . $lastName) . "</p>
            <p><strong>Student Name:</strong> " . e($studentName) . " (" . e($grade) . ")</p>
            <p><strong>Preferred Date:</strong> " . e($preferredDate) . " (" . e($preferredTime) . ")</p>
            <p><strong>Visitors Count:</strong> " . e((string)$visitorsCount) . "</p>
            <p><strong>Phone:</strong> " . e($phone) . "</p>
            <p><strong>Email:</strong> " . e($email) . "</p>
            " . (!empty($specialNotes) ? "<p><strong>Notes:</strong> " . e($specialNotes) . "</p>" : "") . "
        </div>
    ";

    @send_email_notification($adminEmail, $emailSubject, $emailBody, $email);

    json_response([
        'success' => true,
        'message' => 'Your campus visit request has been scheduled! Our admissions desk will call you to confirm your slot.',
        'id'      => $visitId
    ]);

} catch (Exception $e) {
    error_log("Visit booking error: " . $e->getMessage());
    json_response(['success' => false, 'message' => 'Unable to schedule visit. Please try again or call admissions directly.'], 500);
}

