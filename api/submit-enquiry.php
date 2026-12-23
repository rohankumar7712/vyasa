<?php
// ========================================================
// API: SUBMIT PUBLIC ENQUIRY / LEAD
// Saves directly to MySQL inquiries table and triggers email alert
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/mail.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/validator.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Invalid request method. Expected POST.'], 405);
}

// 1. Validate CSRF Token
$csrfToken = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($csrfToken) || !csrf_validate($csrfToken)) {
    json_response(['success' => false, 'message' => 'Security token invalid or expired. Please refresh the page.'], 403);
}

// 2. Honeypot Spam Protection (Bots fill hidden fields)
if (!empty($_POST['website_url']) || !empty($_POST['hp_field']) || !empty($_POST['company_url'])) {
    json_response(['success' => true, 'message' => 'Thank you for your enquiry. We will contact you soon.']);
}

// 2. Extract and Sanitize Inputs (Supports all public form naming conventions)
$fullName = sanitize_text($_POST['FullName'] ?? $_POST['full_name'] ?? $_POST['fullName'] ?? $_POST['ParentName'] ?? $_POST['studentName'] ?? $_POST['name'] ?? '');
$parentName = sanitize_text($_POST['ParentName'] ?? $_POST['parent_name'] ?? '');
$email = sanitize_email($_POST['EmailAddress'] ?? $_POST['email'] ?? $_POST['emailAddress'] ?? '');
$phone = sanitize_phone($_POST['PhoneNumber'] ?? $_POST['phone'] ?? $_POST['parentContact'] ?? $_POST['ContactNumber'] ?? '');
$subject = sanitize_text($_POST['Subject'] ?? $_POST['subject'] ?? $_POST['GradeInterested'] ?? $_POST['programInterest'] ?? $_POST['department'] ?? 'Admission Enquiry');
$message = sanitize_text($_POST['Message'] ?? $_POST['message'] ?? $_POST['query'] ?? '');
$sourcePage = sanitize_text($_POST['source_page'] ?? $_POST['source'] ?? 'School');

// Clean and normalize source_page
if (stripos($sourcePage, 'pu') !== false || stripos($subject, 'pu') !== false) {
    $sourcePage = 'PU College';
} else {
    $sourcePage = 'School';
}

// Default message if form is a quick callback / program enquiry without message textarea
if (empty($message)) {
    $message = "Online enquiry submitted for: " . ($subject ?: 'General Admissions') . ". Requested phone callback at: " . ($phone ?: 'N/A') . ".";
}

// Preserve Parent/Guardian Name when submitted alongside Student Name (e.g. contact-us.php)
if (!empty($parentName) && strcasecmp($parentName, $fullName) !== 0) {
    $message = "Parent/Guardian: " . $parentName . "\n" . $message;
}

// Default placeholder email if only phone is provided on quick callback forms
if (empty($email) && !empty($phone)) {
    $cleanPhoneDigits = preg_replace('/[^0-9]/', '', $phone);
    $email = "lead_" . $cleanPhoneDigits . "@inquiry.vyasa.edu";
}

// 3. Robust Validation
if (empty($fullName)) {
    json_response(['success' => false, 'message' => 'Please provide your full name.'], 422);
}
if (empty($phone) && empty($email)) {
    json_response(['success' => false, 'message' => 'Please provide a valid contact phone number or email address.'], 422);
}
if (!empty($phone) && strlen(preg_replace('/[^0-9]/', '', $phone)) < 7) {
    json_response(['success' => false, 'message' => 'Please provide a valid phone number with at least 7 digits.'], 422);
}

// 4. Save into Database (Atomic Insertion into inquiries table)
try {
    $pdo = get_db_connection();
    $sql = "INSERT INTO inquiries (full_name, email, phone, subject, message, source_page, status, created_at, updated_at) 
            VALUES (:name, :email, :phone, :subject, :message, :source, 'new', NOW(), NOW())";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name'    => $fullName,
        ':email'   => $email,
        ':phone'   => $phone,
        ':subject' => $subject,
        ':message' => $message,
        ':source'  => $sourcePage
    ]);
    
    $inquiryId = (int)$pdo->lastInsertId();

    // 5. Trigger Admissions Alert Notification (Non-blocking)
    try {
        $adminEmail = get_setting('admissions_email', get_setting('contact_email', 'admissions@vyasainternational.com'));
        $emailSubject = "New Website Lead [#{$inquiryId}]: {$fullName} ({$sourcePage})";
        $emailBody = "
            <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #1e293b; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px;'>
                <h2 style='color: #002b7f; margin-top: 0;'>New Website Inquiry Received</h2>
                <p><strong>Applicant Name:</strong> " . e($fullName) . "</p>
                <p><strong>Contact Email:</strong> " . e($email) . "</p>
                <p><strong>Phone Number:</strong> " . e($phone) . "</p>
                <p><strong>Interested Program:</strong> " . e($subject) . "</p>
                <p><strong>Portal Source:</strong> " . e($sourcePage) . "</p>
                <p><strong>Inquiry Message:</strong></p>
                <div style='background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; margin: 10px 0;'>
                    " . nl2br(e($message)) . "
                </div>
                <p style='font-size: 12px; color: #64748b;'>Submitted via Public Website on " . date('d M Y, h:i A') . "</p>
            </div>
        ";
        @send_email_notification($adminEmail, $emailSubject, $emailBody, $email);
    } catch (Exception $mailEx) {
        // Mail fail is non-fatal; DB record is already safely stored
    }

    json_response([
        'success' => true,
        'message' => 'Thank you! Your enquiry has been received. Our admissions desk will contact you shortly.',
        'id'      => $inquiryId
    ]);

} catch (Exception $e) {
    error_log("Inquiry submission error: " . $e->getMessage());
    json_response(['success' => false, 'message' => 'Unable to save enquiry at this moment. Please try again or contact us directly.'], 500);
}
