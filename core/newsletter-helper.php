<?php
// ========================================================
// NEWSLETTER & APPLICATION SCHEMA HELPERS
// Ensures required tables/columns exist safely at runtime
// ========================================================

function ensure_newsletter_table(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `email` VARCHAR(150) NOT NULL UNIQUE,
            `source_page` VARCHAR(100) DEFAULT 'website',
            `status` ENUM('active', 'unsubscribed') DEFAULT 'active',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_news_status` (`status`),
            INDEX `idx_news_created` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $done = true;
}

function ensure_job_applications_desired_role(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }

    try {
        $colCheck = $pdo->query("SHOW COLUMNS FROM `job_applications` LIKE 'desired_role'");
        if (!$colCheck || !$colCheck->fetch()) {
            $pdo->exec("ALTER TABLE `job_applications` ADD COLUMN `desired_role` VARCHAR(150) NULL AFTER `job_id`");
        }
    } catch (Exception $e) {
        error_log("ensure_job_applications_desired_role error: " . $e->getMessage());
    }

    $done = true;
}

