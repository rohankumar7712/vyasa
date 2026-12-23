<?php
// ========================================================
// API: NEWSLETTER SUBSCRIPTION
// Saves subscriber email to MySQL newsletter_subscribers table
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/validator.php';
require_once __DIR__ . '/../core/newsletter-helper.php';

$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

function respond_newsletter(array $payload, int $statusCode = 200): void {
    global $isAjax;
    if ($isAjax) {
        json_response($payload, $statusCode);
    }
    if (!empty($payload['success'])) {
        flash_set('success', $payload['message'] ?? 'Subscription saved successfully.');
    } else {
        flash_set('error', $payload['message'] ?? 'Subscription could not be processed.');
    }
    $referer = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/index.php');
    redirect($referer);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond_newsletter(['success' => false, 'message' => 'Invalid request method. Expected POST.'], 405);
}

// 1. Validate CSRF Token
$csrfToken = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($csrfToken) || !csrf_validate($csrfToken)) {
    respond_newsletter(['success' => false, 'message' => 'Security token invalid or expired. Please refresh the page.'], 403);
}

// 2. Honeypot Spam Protection
if (!empty($_POST['website_url']) || !empty($_POST['hp_field']) || !empty($_POST['company_url'])) {
    respond_newsletter(['success' => true, 'message' => 'Thank you for subscribing to our newsletter!']);
}

$email = sanitize_email($_POST['EmailAddress'] ?? $_POST['email'] ?? '');
$sourcePage = sanitize_text($_POST['source_page'] ?? 'website_newsletter');
if ($sourcePage === '') {
    $sourcePage = 'website_newsletter';
}

if (empty($email) || !is_valid_email($email)) {
    respond_newsletter(['success' => false, 'message' => 'Please enter a valid email address.'], 422);
}

try {
    $pdo = get_db_connection();
    ensure_newsletter_table($pdo);

    $checkStmt = $pdo->prepare("SELECT id, status FROM newsletter_subscribers WHERE email = :email LIMIT 1");
    $checkStmt->execute([':email' => $email]);
    $existing = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        if ($existing['status'] === 'active') {
            respond_newsletter([
                'success' => true,
                'already_subscribed' => true,
                'id'      => (int)$existing['id'],
                'message' => 'You are already subscribed to the Vyasa Newsletter!'
            ]);
        }

        $upd = $pdo->prepare("UPDATE newsletter_subscribers SET status = 'active', source_page = :source, updated_at = NOW() WHERE id = :id");
        $upd->execute([':source' => $sourcePage, ':id' => (int)$existing['id']]);
        respond_newsletter([
            'success' => true,
            'id'      => (int)$existing['id'],
            'message' => 'Welcome back! Your Vyasa Newsletter subscription has been reactivated.'
        ]);
    }

    $ins = $pdo->prepare("
        INSERT INTO newsletter_subscribers (email, source_page, status, created_at, updated_at)
        VALUES (:email, :source, 'active', NOW(), NOW())
    ");
    $ins->execute([
        ':email'  => $email,
        ':source' => $sourcePage,
    ]);

    respond_newsletter([
        'success' => true,
        'id'      => (int)$pdo->lastInsertId(),
        'message' => 'Thank you for subscribing to the Vyasa Newsletter!'
    ]);
} catch (Exception $e) {
    error_log("Newsletter subscription error: " . $e->getMessage());
    respond_newsletter(['success' => false, 'message' => 'Unable to process subscription right now. Please try again.'], 500);
}

