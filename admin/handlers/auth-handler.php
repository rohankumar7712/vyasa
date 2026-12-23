<?php
// ========================================================
// AUTH HANDLER (LOGIN PROCESSOR)
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../core/auth.php';
require_once __DIR__ . '/../../core/csrf.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/validator.php';

ensure_session_started();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . BASE_URL . "/admin/login.php");
    exit;
}

// 1. Verify CSRF
if (!csrf_validate()) {
    flash_set('error', 'Security token expired. Please try again.');
    header("Location: " . BASE_URL . "/admin/login.php");
    exit;
}

// 2. Brute Force & Rate Limiting Check (Max 5 failed attempts per 15 mins)
$loginAttemptsKey = 'admin_login_attempts';
$loginLockoutKey = 'admin_login_lockout';
$now = time();

if (!empty($_SESSION[$loginLockoutKey])) {
    if ($now < $_SESSION[$loginLockoutKey]) {
        $remaining = max(1, (int)ceil(($_SESSION[$loginLockoutKey] - $now) / 60));
        flash_set('error', "Too many failed login attempts. Please wait {$remaining} minute(s) before trying again.");
        header("Location: " . BASE_URL . "/admin/login.php");
        exit;
    } else {
        unset($_SESSION[$loginLockoutKey]);
        $_SESSION[$loginAttemptsKey] = 0;
    }
}

$email = sanitize_email($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    flash_set('error', 'Please enter both your email address and password.');
    header("Location: " . BASE_URL . "/admin/login.php");
    exit;
}

$result = admin_login($email, $password);

if ($result['success']) {
    // Reset login attempt counter upon success
    unset($_SESSION[$loginAttemptsKey]);
    unset($_SESSION[$loginLockoutKey]);

    get_admin_access_context(true);
    $homeUrl = get_admin_home_url();
    $redirectUrl = $homeUrl;

    if (!empty($_SESSION['admin_intended_url'])) {
        $intendedPath = parse_url($_SESSION['admin_intended_url'], PHP_URL_PATH) ?: '';
        $intendedScript = basename($intendedPath);
        $moduleMap = get_admin_page_module_map();
        if (isset($moduleMap[$intendedScript])) {
            if (admin_can($moduleMap[$intendedScript], 'view')) {
                $redirectUrl = $_SESSION['admin_intended_url'];
            }
        } elseif (in_array($intendedScript, ['profile.php'], true)) {
            $redirectUrl = $_SESSION['admin_intended_url'];
        }
    }

    unset($_SESSION['admin_intended_url']);
    flash_set('success', 'Welcome back, ' . $result['admin']['name'] . '!');
    header("Location: " . $redirectUrl);
    exit;
} else {
    $_SESSION[$loginAttemptsKey] = ($_SESSION[$loginAttemptsKey] ?? 0) + 1;
    if ($_SESSION[$loginAttemptsKey] >= 5) {
        $_SESSION[$loginLockoutKey] = $now + (15 * 60);
        flash_set('error', 'Too many failed login attempts. Access is temporarily locked for 15 minutes.');
    } else {
        $remainingTries = 5 - $_SESSION[$loginAttemptsKey];
        flash_set('error', $result['message'] . ($remainingTries <= 2 ? " ({$remainingTries} attempts remaining before lockout)" : ''));
    }
    header("Location: " . BASE_URL . "/admin/login.php");
    exit;
}

