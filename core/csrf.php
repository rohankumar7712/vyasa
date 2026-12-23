<?php
// ========================================================
// CSRF PROTECTION HELPER
// ========================================================

require_once __DIR__ . '/../config/constants.php';

if (!function_exists('ensure_session_started')) {
    function ensure_session_started(): void {
        if (session_status() === PHP_SESSION_NONE) {
            if (!headers_sent()) {
                $cookieParams = [
                    'lifetime' => 0,
                    'path'     => '/',
                    'domain'   => '',
                    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
                    'httponly' => true,
                    'samesite' => 'Lax'
                ];
                session_set_cookie_params($cookieParams);
                @session_start();
            } else {
                @session_start();
            }
        }
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string {
        ensure_session_started();
        if (empty($_SESSION[CSRF_TOKEN_KEY])) {
            $_SESSION[CSRF_TOKEN_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_KEY];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string {
        $token = csrf_token();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }
}

if (!function_exists('csrf_validate')) {
    function csrf_validate(?string $submittedToken = null): bool {
        ensure_session_started();
        
        if ($submittedToken === null) {
            $submittedToken = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        }

        $sessionToken = $_SESSION[CSRF_TOKEN_KEY] ?? '';
        if (empty($sessionToken) || empty($submittedToken)) {
            return false;
        }

        return hash_equals($sessionToken, $submittedToken);
    }
}

