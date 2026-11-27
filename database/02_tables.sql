-- ============================================================
-- Student Learning Hub
-- 02 - Create all tables, indexes and foreign keys
-- Import this file SECOND in phpMyAdmin.
-- Target: MariaDB 10.11 (the database bundled with XAMPP)
--
-- This file only creates missing tables. It never drops data.
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

USE `student_learning_hub`;

-- ------------------------------------------------------------
-- Administrators and teachers
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(120) NOT NULL,
    `email` VARCHAR(190) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('super_admin', 'teacher') NOT NULL DEFAULT 'super_admin',
    `status` ENUM('active', 'disabled') NOT NULL DEFAULT 'active',
    `must_change_password` TINYINT(1) NOT NULL DEFAULT 1,
    `last_login_at` DATETIME NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_admins_email` (`email`),
    CONSTRAINT `chk_admins_must_change` CHECK (`must_change_password` IN (0, 1))
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- Safe for databases created by an older version of the project.
ALTER TABLE `admins`
    MODIFY COLUMN `role` ENUM('super_admin', 'teacher') NOT NULL DEFAULT 'super_admin';

-- ------------------------------------------------------------
-- Teacher invitations
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `teacher_invitations` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(190) NOT NULL,
    `subject` VARCHAR(120) NOT NULL,
    `grade_label` VARCHAR(120) NOT NULL,
    `token_hash` CHAR(64) NOT NULL,
    `expires_at` DATETIME NOT NULL,
    `accepted_at` DATETIME NULL,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_teacher_invites_token` (`token_hash`),
    KEY `idx_teacher_invites_email` (`email`),
    KEY `idx_teacher_invites_expiry` (`expires_at`),
    CONSTRAINT `fk_teacher_invites_creator`
        FOREIGN KEY (`created_by`) REFERENCES `admins` (`id`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Learning categories
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name_ar` VARCHAR(120) NOT NULL,
    `name_en` VARCHAR(120) NOT NULL,
    `slug` VARCHAR(140) NOT NULL,
    `description_ar` VARCHAR(500) NULL,
    `description_en` VARCHAR(500) NULL,
    `accent` ENUM('gold', 'teal', 'sage') NOT NULL DEFAULT 'gold',
    `status` ENUM('active', 'hidden') NOT NULL DEFAULT 'active',
    `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_categories_slug` (`slug`),
    KEY `idx_categories_status_sort` (`status`, `sort_order`),
    CONSTRAINT `chk_categories_sort` CHECK (`sort_order` <= 999)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Articles (posts)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `posts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` BIGINT UNSIGNED NOT NULL,
    `title_ar` VARCHAR(200) NOT NULL,
    `title_en` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(180) NOT NULL,
    `excerpt_ar` VARCHAR(500) NOT NULL,
    `excerpt_en` VARCHAR(500) NOT NULL,
    `body_ar` MEDIUMTEXT NOT NULL,
    `body_en` MEDIUMTEXT NOT NULL,
    `cover_key` VARCHAR(40) NOT NULL DEFAULT 'books',
    `cover_image` VARCHAR(2048) NULL,
    `reading_minutes` TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `status` ENUM('published', 'draft') NOT NULL DEFAULT 'draft',
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `published_at` DATETIME NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_posts_slug` (`slug`),
    KEY `idx_posts_public` (`status`, `published_at`),
    KEY `idx_posts_category` (`category_id`, `status`, `published_at`),
    KEY `idx_posts_featured` (`is_featured`, `status`, `published_at`),
    CONSTRAINT `fk_posts_category`
        FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT `chk_posts_reading` CHECK (`reading_minutes` BETWEEN 1 AND 60),
    CONSTRAINT `chk_posts_featured` CHECK (`is_featured` IN (0, 1)),
    CONSTRAINT `chk_posts_published` CHECK (
        (`status` = 'published' AND `published_at` IS NOT NULL)
        OR (`status` = 'draft' AND `published_at` IS NULL)
    )
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- Safe for databases created before cover uploads were added.
ALTER TABLE `posts`
    ADD COLUMN IF NOT EXISTS `cover_image` VARCHAR(2048) NULL AFTER `cover_key`;

-- ------------------------------------------------------------
-- Audit trail
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `admin_id` BIGINT UNSIGNED NULL,
    `action` VARCHAR(60) NOT NULL,
    `subject` VARCHAR(200) NULL,
    `ip_hash` CHAR(64) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_activity_created` (`created_at`),
    KEY `idx_activity_admin` (`admin_id`),
    CONSTRAINT `fk_activity_admin`
        FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Sign-in throttling
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `login_attempts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(190) NOT NULL,
    `ip_hash` CHAR(64) NOT NULL,
    `succeeded` TINYINT(1) NOT NULL DEFAULT 0,
    `attempted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_login_email_time` (`email`, `attempted_at`),
    KEY `idx_login_ip_time` (`ip_hash`, `attempted_at`),
    CONSTRAINT `chk_login_succeeded` CHECK (`succeeded` IN (0, 1))
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;
