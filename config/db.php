<?php
// ========================================================
// DATABASE CONNECTION (PDO SINGLETON)
// ========================================================

require_once __DIR__ . '/constants.php';

function get_db_connection(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log real error on server, give safe message
            error_log("Database Connection Error: " . $e->getMessage());
            if (APP_ENV === 'development') {
                die("<h3>Database Connection Error:</h3><p>" . htmlspecialchars($e->getMessage()) . "</p><p>Please ensure MySQL is running in XAMPP and the database <code>" . DB_NAME . "</code> has been imported.</p>");
            } else {
                die("Service temporarily unavailable. Please try again later.");
            }
        }
    }

    return $pdo;
}

// Global convenience variable
$pdo = get_db_connection();

