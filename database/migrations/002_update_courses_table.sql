-- Migration: 002 — Expand courses table with LMS fields
-- Run with: mysql -u root blackburn_business_academy < 002_update_courses_table.sql

USE `blackburn_business_academy`;

ALTER TABLE `courses`
    ADD COLUMN IF NOT EXISTS `subtitle` VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `thumbnail` VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `level` VARCHAR(50) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `language` VARCHAR(50) DEFAULT 'English',
    ADD COLUMN IF NOT EXISTS `discount_price` DECIMAL(10,2) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `featured` TINYINT(1) DEFAULT 0,
    ADD COLUMN IF NOT EXISTS `duration` VARCHAR(50) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `requirements` TEXT DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `learning_outcomes` TEXT DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `target_audience` TEXT DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `certificate_enabled` TINYINT(1) DEFAULT 0,
    ADD COLUMN IF NOT EXISTS `students_count` INT UNSIGNED DEFAULT 0,
    ADD COLUMN IF NOT EXISTS `lessons_count` INT UNSIGNED DEFAULT 0,
    ADD COLUMN IF NOT EXISTS `rating` DECIMAL(3,2) DEFAULT 0.00;

-- Indexes
ALTER TABLE `courses`
    ADD INDEX IF NOT EXISTS (`category_id`),
    ADD INDEX IF NOT EXISTS (`instructor_id`);
