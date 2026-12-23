<?php
// ========================================================
// API: JOB APPLICATION HANDLER (CAREERS)
// Handles candidate details and resume PDF upload
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/mail.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/validator.php';
require_once __DIR__ . '/../core/newsletter-helper.php';

$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
          || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

function respond_apply($success, $message, $code = 200, $data = []) {
    global $isAjax;
    if ($isAjax || isset($_POST['ajax'])) {
        json_response(array_merge(['success' => $success, 'message' => $message], $data), $code);
    }
    flash_set($success ? 'success' : 'error', $message);
    redirect('careers.php#inquiry');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond_apply(false, 'Invalid request method. Expected POST.', 405);
}

// 1. Validate CSRF Token
$csrfToken = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($csrfToken) || !csrf_validate($csrfToken)) {
    respond_apply(false, 'Security token invalid or expired. Please refresh the page.', 403);
}

// 2. Honeypot Spam Protection
if (!empty($_POST['website_url']) || !empty($_POST['hp_field']) || !empty($_POST['company_url'])) {
    respond_apply(true, 'Your application has been received successfully.');
}

// 2. Sanitize Inputs
$jobId = !empty($_POST['job_id']) ? (int)$_POST['job_id'] : null;
$desiredRole = sanitize_text($_POST['department'] ?? $_POST['target_role'] ?? '');
$fullName = sanitize_text($_POST['full_name'] ?? $_POST['fullName'] ?? '');
$email = sanitize_email($_POST['email'] ?? $_POST['emailAddress'] ?? '');
$phone = sanitize_phone($_POST['phone'] ?? $_POST['phoneNumber'] ?? '');
$coverLetter = sanitize_text($_POST['cover_letter'] ?? $_POST['message'] ?? '');

// 3. Validation
if (empty($fullName)) {
    respond_apply(false, 'Please provide your full name.', 422);
}
if (!is_valid_email($email)) {
    respond_apply(false, 'Please provide a valid email address.', 422);
}
if (empty($phone) || strlen(preg_replace('/[^0-9]/', '', $phone)) < 7) {
    respond_apply(false, 'Please provide a valid phone number with at least 7 digits.', 422);
}

// 4. Handle Resume File Upload (optional if submitting a preliminary inquiry, but processed if attached)
$resumePath = '';
if (!empty($_FILES['resume']['name'])) {
    $uploadResult = handle_file_upload($_FILES['resume'], 'resumes', ALLOWED_DOC_EXTENSIONS);
    if (!$uploadResult['success']) {
        respond_apply(false, $uploadResult['error'], 422);
    }
    $resumePath = $uploadResult['path'];
}

// 5. Save to Database
try {
    $pdo = get_db_connection();
    ensure_job_applications_desired_role($pdo);
    $stmt = $pdo->prepare("INSERT INTO job_applications (job_id, desired_role, full_name, email, phone, resume_path, cover_letter, status, applied_at) 
                           VALUES (:jid, :drole, :name, :email, :phone, :resume, :cover, 'new', NOW())");
    $stmt->execute([
        ':jid'    => $jobId,
        ':drole'  => $desiredRole !== '' ? $desiredRole : null,
        ':name'   => $fullName,
        ':email'  => $email,
        ':phone'  => $phone,
        ':resume' => $resumePath,
        ':cover'  => $coverLetter
    ]);

    $appId = (int)$pdo->lastInsertId();

    // 6. Notify HR
    try {
        $hrEmail = get_setting('contact_email', 'hr@vyasainternational.com');
        $emailSubject = "New Job Application [#{$appId}]: {$fullName}";
        $resumeDownload = $resumePath ? "<p><strong>Resume File:</strong> <a href='" . BASE_URL . '/' . e($resumePath) . "'>Download Resume</a></p>" : "<p><em>No resume document uploaded.</em></p>";
        $emailBody = "
            <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #1e293b; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px;'>
                <h2 style='color: #002b7f; margin-top: 0;'>New Career Application Received</h2>
                <p><strong>Candidate Name:</strong> " . e($fullName) . "</p>
                <p><strong>Email Address:</strong> " . e($email) . "</p>
                <p><strong>Contact Phone:</strong> " . e($phone) . "</p>
                {$resumeDownload}
                <div style='background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; margin: 10px 0;'>
                    <strong>Candidate Note / Cover Letter:</strong><br>
                    " . nl2br(e($coverLetter ?: 'None provided')) . "
                </div>
            </div>
        ";
        @send_email_notification($hrEmail, $emailSubject, $emailBody, $email);
    } catch (Exception $mailEx) {
        // Mail send is non-fatal
    }

    respond_apply(true, 'Your job application has been submitted successfully! Our HR team will review your qualifications.', 200, ['id' => $appId]);

} catch (Exception $e) {
    error_log("Job application error: " . $e->getMessage());
    respond_apply(false, 'Failed to submit application. Please try again.', 500);
}
