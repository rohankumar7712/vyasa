-- ========================================================
-- VYASA INTERNATIONAL SCHOOL & PU COLLEGE - DATABASE SCHEMA
-- Target: MySQL 5.7+ / MariaDB 10.3+ / MySQL 8.x
-- Character Set: utf8mb4 / Collation: utf8mb4_unicode_ci
-- ========================================================

CREATE DATABASE IF NOT EXISTS `vyasa` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `vyasa`;

SET FOREIGN_KEY_CHECKS = 0;

-- 1. ROLES TABLE
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `role_name` VARCHAR(50) NOT NULL UNIQUE,
    `description` VARCHAR(255) NULL,
    `permissions` JSON NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. ADMIN USERS TABLE
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` VARCHAR(50) DEFAULT 'Super Admin',
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `avatar` VARCHAR(255) NULL,
    `last_login` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. SITE SETTINGS (Key-Value configuration for contact, social, meta)
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` TEXT NULL,
    `setting_group` VARCHAR(50) DEFAULT 'general',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. PAGE SECTIONS (Modular JSON blocks for Home, About Us, etc.)
DROP TABLE IF EXISTS `page_sections`;
CREATE TABLE `page_sections` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `page_slug` VARCHAR(100) NOT NULL,
    `section_key` VARCHAR(100) NOT NULL,
    `content_json` JSON NOT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_page_section` (`page_slug`, `section_key`),
    INDEX `idx_page_slug` (`page_slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. INQUIRIES TABLE (Leads from modals & contact page)
DROP TABLE IF EXISTS `inquiries`;
CREATE TABLE `inquiries` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(50) NOT NULL,
    `subject` VARCHAR(150) DEFAULT 'General Enquiry',
    `message` TEXT NOT NULL,
    `source_page` VARCHAR(100) DEFAULT 'website',
    `status` ENUM('new', 'contacted', 'in_progress', 'enrolled', 'closed') DEFAULT 'new',
    `admin_notes` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_inq_status` (`status`),
    INDEX `idx_inq_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. CAMPUS VISITS (Tour booking requests)
DROP TABLE IF EXISTS `campus_visits`;
CREATE TABLE `campus_visits` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(50) NOT NULL,
    `student_name` VARCHAR(150) NOT NULL,
    `grade` VARCHAR(50) NOT NULL,
    `preferred_date` DATE NOT NULL,
    `preferred_time` VARCHAR(50) NOT NULL,
    `visitors_count` INT DEFAULT 1,
    `special_notes` TEXT NULL,
    `status` ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    `admin_notes` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_visit_status` (`status`),
    INDEX `idx_visit_date` (`preferred_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. ANNOUNCEMENTS & CIRCULARS
DROP TABLE IF EXISTS `announcements`;
CREATE TABLE `announcements` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `category` ENUM('All', 'CBSE', 'Cambridge', 'PU College', 'Events', 'General') DEFAULT 'General',
    `file_path` VARCHAR(255) NULL,
    `button_text` VARCHAR(100) NULL,
    `button_url` VARCHAR(255) NULL,
    `display_type` ENUM('banner', 'floating', 'circular', 'popup') DEFAULT 'circular',
    `position` VARCHAR(50) DEFAULT 'bottom-right',
    `priority` INT DEFAULT 1,
    `start_date` DATE NULL,
    `end_date` DATE NULL,
    `status` ENUM('draft', 'published', 'archived') DEFAULT 'published',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_ann_status` (`status`),
    INDEX `idx_ann_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. TESTIMONIALS
DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE `testimonials` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `author_name` VARCHAR(150) NOT NULL,
    `designation` VARCHAR(150) NULL,
    `relation` VARCHAR(100) DEFAULT 'Parent',
    `quote` TEXT NOT NULL,
    `rating` TINYINT DEFAULT 5,
    `image_path` VARCHAR(255) NULL,
    `is_featured` TINYINT(1) DEFAULT 0,
    `status` ENUM('draft', 'published') DEFAULT 'published',
    `sort_order` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_test_featured` (`is_featured`),
    INDEX `idx_test_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. CAREERS & JOBS
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(200) NOT NULL,
    `department` VARCHAR(100) NOT NULL,
    `job_type` ENUM('Full-time', 'Part-time', 'Contract') DEFAULT 'Full-time',
    `experience` VARCHAR(100) DEFAULT '2-5 Years',
    `location` VARCHAR(100) DEFAULT 'Bengaluru, Karnataka',
    `description` TEXT NOT NULL,
    `requirements` TEXT NULL,
    `deadline` DATE NULL,
    `status` ENUM('active', 'closed') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_job_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. JOB APPLICATIONS
DROP TABLE IF EXISTS `job_applications`;
CREATE TABLE `job_applications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `job_id` INT NULL,
    `desired_role` VARCHAR(150) NULL,
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(50) NOT NULL,
    `resume_path` VARCHAR(255) NOT NULL,
    `cover_letter` TEXT NULL,
    `status` ENUM('new', 'reviewed', 'shortlisted', 'rejected') DEFAULT 'new',
    `applied_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_job_app` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE SET NULL,
    INDEX `idx_app_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. NEWSLETTER SUBSCRIBERS
DROP TABLE IF EXISTS `newsletter_subscribers`;
CREATE TABLE `newsletter_subscribers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `source_page` VARCHAR(100) DEFAULT 'website',
    `status` ENUM('active', 'unsubscribed') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_news_status` (`status`),
    INDEX `idx_news_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

