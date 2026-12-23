<?php
// ========================================================
// ADMIN ACCESS GATEKEEPER (AUTH GUARD)
// Checks session validity before serving any admin page
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../core/auth.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/csrf.php';

ensure_session_started();

if (!is_admin_logged_in()) {
    // Save intended URL
    $_SESSION['admin_intended_url'] = $_SERVER['REQUEST_URI'] ?? '';
    flash_set('error', 'Please sign in to access the administrative portal.');
    header("Location: " . BASE_URL . "/admin/login.php");
    exit;
}

if (!is_admin_account_active()) {
    admin_logout();
    ensure_session_started();
    flash_set('error', 'Your administrator account is inactive or no longer exists.');
    header("Location: " . BASE_URL . "/admin/login.php");
    exit;
}

$currentAdmin = get_logged_in_admin();

// Enforce page-level RBAC view permission automatically for every admin page
$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
$pageModuleMap = get_admin_page_module_map();
if (isset($pageModuleMap[$currentScript])) {
    require_admin_permission($pageModuleMap[$currentScript], 'view');
}

