<?php
// ========================================================
// APPLICATION CONFIGURATION & CONSTANTS
// ========================================================

// Prevent direct access
if (!defined('VYASA_APP')) {
    define('VYASA_APP', true);
}

// 1. Environment: 'development' or 'production'
// Supports environment variable override (e.g. SetEnv APP_ENV production)
$envFromSystem = getenv('APP_ENV');
defined('APP_ENV') or define('APP_ENV', ($envFromSystem ? $envFromSystem : 'development'));

if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

// Global Security Response Headers
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

// 2. Database Credentials (Default XAMPP configuration)
defined('DB_HOST') or define('DB_HOST', '127.0.0.1');
defined('DB_PORT') or define('DB_PORT', '3306');
defined('DB_NAME') or define('DB_NAME', 'vyasa');
defined('DB_USER') or define('DB_USER', 'root');
defined('DB_PASS') or define('DB_PASS', '');

// 3. Dynamic Base URL Detection
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || ($_SERVER['SERVER_PORT'] ?? 80) == 443) ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Compute the subfolder relative to document root
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dirName = str_replace('\\', '/', dirname($scriptName));
    
    // Normalize if running from subdirectories like /admin or /api
    $dirParts = explode('/', trim($dirName, '/'));
    $basePath = '';
    
    // Find project root index
    foreach ($dirParts as $part) {
        $part = trim($part, "/\\.");
        if ($part === '' || $part === '.') {
            continue;
        }
        if ($part === 'admin' || $part === 'api' || $part === 'includes' || $part === 'core') {
            break;
        }
        $basePath .= '/' . $part;
    }
    
    $cleanBase = rtrim(str_replace('\\', '/', $protocol . $host . $basePath), '/\\');
    define('BASE_URL', $cleanBase);
}

// 4. File Paths
defined('ROOT_PATH') or define('ROOT_PATH', realpath(__DIR__ . '/..'));
defined('UPLOAD_PATH') or define('UPLOAD_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads');

// 5. Upload Limits & Allowed Types
defined('MAX_UPLOAD_SIZE') or define('MAX_UPLOAD_SIZE', 10 * 1024 * 1024); // 10MB global fallback
defined('MAX_IMG_UPLOAD_SIZE') or define('MAX_IMG_UPLOAD_SIZE', 2 * 1024 * 1024); // 2MB max for images
defined('MAX_DOC_UPLOAD_SIZE') or define('MAX_DOC_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB max for PDF / documents
defined('ALLOWED_DOC_EXTENSIONS') or define('ALLOWED_DOC_EXTENSIONS', ['pdf', 'doc', 'docx']);
defined('ALLOWED_IMG_EXTENSIONS') or define('ALLOWED_IMG_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']);

// 6. Security Constants
defined('CSRF_TOKEN_KEY') or define('CSRF_TOKEN_KEY', 'vyasa_csrf_token');
defined('SESSION_ADMIN_KEY') or define('SESSION_ADMIN_KEY', 'vyasa_admin_user');

