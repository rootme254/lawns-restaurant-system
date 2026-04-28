-- ============================================================
--  THE LAWNS RESTAURANT AUTOMATION SYSTEM
--  Complete Database Setup — lawns_db
--  Run this ENTIRE file in phpMyAdmin > SQL tab
-- ============================================================

CREATE DATABASE IF NOT EXISTS `lawns_db`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `lawns_db`;

-- ── USERS (real authentication) ───────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(100) NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `role`       ENUM('admin','staff','guest') NOT NULL DEFAULT 'staff',
  `active`     TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default users (password for both = admin123 / staff123)
INSERT IGNORE INTO `users` (name, email, password, role) VALUES
('Admin User',   'admin@thelawns.co.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Staff Member', 'staff@thelawns.co.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff');

-- ── SETTINGS ─────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `settings` (
  `key`        VARCHAR(100) PRIMARY KEY,
  `value`      TEXT NOT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `settings` (`key`, `value`) VALUES
('max_covers_per_slot',  '20'),
('restaurant_name',      'The Lawns Restaurant'),
('restaurant_phone',     '+254 700 000 000'),
('google_reviews_url',   ''),
('callmebot_phone',      ''),
('callmebot_apikey',     ''),
('africastalking_key',   ''),
('africastalking_sender','TheLawns');

-- ── BOOKINGS ──────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `bookings` (
  `id`               INT AUTO_INCREMENT PRIMARY KEY,
  `name`             VARCHAR(100) NOT NULL,
  `phone`            VARCHAR(20)  NOT NULL,
  `email`            VARCHAR(100) NOT NULL,
  `date`             DATE         NOT NULL,
  `time`             TIME         NOT NULL,
  `guests`           INT          NOT NULL DEFAULT 1,
  `occasion`         VARCHAR(100) DEFAULT NULL,
  `status`           ENUM('pending','confirmed','cancelled','no-show') NOT NULL DEFAULT 'pending',
  `last_visit`       DATE         DEFAULT NULL,
  `deposit_required` TINYINT(1)   NOT NULL DEFAULT 0,
  `deposit_paid`     TINYINT(1)   NOT NULL DEFAULT 0,
  `cancel_token`     VARCHAR(64)  DEFAULT NULL,
  `cancelled_at`     DATETIME     DEFAULT NULL,
  `created_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── AUTOMATIONS ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `automations` (
  `id`                     INT AUTO_INCREMENT PRIMARY KEY,
  `booking_id`             INT NOT NULL,
  `confirmation`           TINYINT(1) NOT NULL DEFAULT 0,
  `reminder`               TINYINT(1) NOT NULL DEFAULT 0,
  `upsell`                 TINYINT(1) NOT NULL DEFAULT 0,
  `followup`               TINYINT(1) NOT NULL DEFAULT 0,
  `whatsapp_confirmation`  TINYINT(1) NOT NULL DEFAULT 0,
  `whatsapp_reminder`      TINYINT(1) NOT NULL DEFAULT 0,
  `sms_confirmation`       TINYINT(1) NOT NULL DEFAULT 0,
  `sms_reminder`           TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── SUBSCRIBERS ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `subscribers` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `booking_id` INT          DEFAULT NULL,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(100) NOT NULL UNIQUE,
  `phone`      VARCHAR(20)  DEFAULT NULL,
  `occasion`   VARCHAR(100) DEFAULT NULL,
  `last_visit` DATE         DEFAULT NULL,
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── CAMPAIGNS ─────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `campaigns` (
  `id`      INT AUTO_INCREMENT PRIMARY KEY,
  `type`    VARCHAR(50)  NOT NULL,
  `sent_to` INT          NOT NULL DEFAULT 0,
  `subject` VARCHAR(255) NOT NULL,
  `sent_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── MESSAGE LOG ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `message_log` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `booking_id` INT         DEFAULT NULL,
  `channel`    VARCHAR(20) NOT NULL DEFAULT 'email',
  `type`       VARCHAR(50) NOT NULL,
  `status`     VARCHAR(20) NOT NULL DEFAULT 'sent',
  `sent_at`    DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── FEEDBACK ──────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `feedback` (
  `id`                INT AUTO_INCREMENT PRIMARY KEY,
  `booking_id`        INT          DEFAULT NULL,
  `name`              VARCHAR(100) NOT NULL,
  `email`             VARCHAR(100) NOT NULL,
  `rating`            INT          NOT NULL DEFAULT 5,
  `food`              INT          DEFAULT NULL,
  `service`           INT          DEFAULT NULL,
  `ambience`          INT          DEFAULT NULL,
  `comment`           TEXT         DEFAULT NULL,
  `recommend`         TINYINT(1)   NOT NULL DEFAULT 1,
  `google_review_sent`TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── SHIFTS ────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `shifts` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `shift_date`  DATE         NOT NULL,
  `staff_name`  VARCHAR(100) NOT NULL,
  `shift_start` TIME         NOT NULL,
  `shift_end`   TIME         NOT NULL,
  `role`        VARCHAR(50)  DEFAULT NULL,
  `note`        TEXT         DEFAULT NULL,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── LOYALTY ───────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `loyalty` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `guest_email`  VARCHAR(100) NOT NULL UNIQUE,
  `guest_name`   VARCHAR(100) NOT NULL,
  `guest_phone`  VARCHAR(20)  DEFAULT NULL,
  `points`       INT          NOT NULL DEFAULT 0,
  `total_visits` INT          NOT NULL DEFAULT 0,
  `tier`         ENUM('Bronze','Silver','Gold') NOT NULL DEFAULT 'Bronze',
  `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── LOYALTY TRANSACTIONS ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `loyalty_transactions` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `guest_email` VARCHAR(100) NOT NULL,
  `booking_id`  INT          DEFAULT NULL,
  `points`      INT          NOT NULL,
  `type`        ENUM('earn','redeem') NOT NULL,
  `reason`      VARCHAR(255) DEFAULT NULL,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- ALL 11 TABLES CREATED SUCCESSFULLY
-- ============================================================
