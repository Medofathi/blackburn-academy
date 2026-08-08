-- =============================================================
-- Blackburn Business Academy
-- Migration: 001 — Create users table + seed default users
-- Run this in phpMyAdmin or MySQL CLI:
--   mysql -u root blackburn_business_academy < 001_create_users_table.sql
-- =============================================================

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `blackburn_business_academy`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `blackburn_business_academy`;

-- =============================================================
-- roles table
-- =============================================================
CREATE TABLE IF NOT EXISTS `roles` (
    `id`         TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(50)      NOT NULL,
    `label`      VARCHAR(100)     NOT NULL,
    `created_at` TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed roles (safe to re-run)
INSERT IGNORE INTO `roles` (`id`, `name`, `label`) VALUES
    (1, 'admin',      'Administrator'),
    (2, 'instructor', 'Instructor / Teacher'),
    (3, 'student',    'Student');

-- =============================================================
-- users table
-- =============================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id`                BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `first_name`        VARCHAR(100)     NOT NULL,
    `last_name`         VARCHAR(100)     NOT NULL DEFAULT '',
    `username`          VARCHAR(100)     NOT NULL DEFAULT '',
    `email`             VARCHAR(255)     NOT NULL,
    `password`          VARCHAR(255)     NOT NULL,
    `role_id`           TINYINT UNSIGNED NOT NULL DEFAULT 3,
    `status`            ENUM('active','inactive','banned') NOT NULL DEFAULT 'active',
    `avatar`            VARCHAR(255)             DEFAULT NULL,
    `phone`             VARCHAR(30)              DEFAULT NULL,
    `country`           VARCHAR(100)             DEFAULT NULL,
    `bio`               TEXT                     DEFAULT NULL,
    `email_verified_at` DATETIME                 DEFAULT NULL,
    `last_login_at`     DATETIME                 DEFAULT NULL,
    `created_at`        DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE  KEY `users_email_unique`    (`email`),
    UNIQUE  KEY `users_username_unique` (`username`),
    KEY     `users_role_id_index`       (`role_id`),
    KEY     `users_status_index`        (`status`),
    CONSTRAINT `fk_users_role`
        FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- Default users  (passwords hashed with PHP password_hash())
--
--  admin    → admin2434
--  teacher  → teacher2434
--  student  → student2434
--
-- Hashes generated on 2026-07-15 using PHP 8.3 / bcrypt cost 10
-- =============================================================
INSERT IGNORE INTO `users`
    (`id`, `first_name`, `last_name`, `username`, `email`, `password`, `role_id`, `status`, `email_verified_at`, `created_at`)
VALUES
    -- Administrator
    (
        1,
        'Admin',
        'User',
        'admin',
        'admin@blackburnacademy.com',
        '$2y$10$5Ml9EqwL0bKBlIQ.NZRS5utTxjfYTy9S9xt1BFfpE3sQDtp6YkH3G',
        1,
        'active',
        NOW(),
        NOW()
    ),
    -- Teacher / Instructor
    (
        2,
        'Teacher',
        'User',
        'teacher',
        'teacher@blackburnacademy.com',
        '$2y$10$qwRa76.RhTjUtUfHETuiEeplg89HoXV1WAFocr4.MmdkeTJYovH3m',
        2,
        'active',
        NOW(),
        NOW()
    ),
    -- Student
    (
        3,
        'Student',
        'User',
        'student',
        'student@blackburnacademy.com',
        '$2y$10$zs5Xn9HIrK7M6MecYWF3geiD3pK5fFbzFE77JYV/zxjKi.qq8LUJe',
        3,
        'active',
        NOW(),
        NOW()
    );

-- =============================================================
-- courses table (stub — expand when CourseController is built)
-- =============================================================
CREATE TABLE IF NOT EXISTS `courses` (
    `id`          BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `title`       VARCHAR(255)     NOT NULL,
    `slug`        VARCHAR(255)     NOT NULL,
    `description` TEXT                     DEFAULT NULL,
    `category_id` INT UNSIGNED             DEFAULT NULL,
    `instructor_id` BIGINT UNSIGNED        DEFAULT NULL,
    `price`       DECIMAL(10,2)    NOT NULL DEFAULT 0.00,
    `status`      ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
    `created_at`  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `courses_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- enrollments table (stub)
-- =============================================================
CREATE TABLE IF NOT EXISTS `enrollments` (
    `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `student_id`  BIGINT UNSIGNED NOT NULL,
    `course_id`   BIGINT UNSIGNED NOT NULL,
    `progress`    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `enrolled_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `completed_at` DATETIME               DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `enrollments_student_course` (`student_id`, `course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
