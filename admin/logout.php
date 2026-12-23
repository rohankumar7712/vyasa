<?php
// ========================================================
// ADMIN LOGOUT
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/helpers.php';

ensure_session_started();
admin_logout();

ensure_session_started();
flash_set('success', 'You have been logged out successfully.');
header("Location: " . BASE_URL . "/admin/login.php");
exit;

