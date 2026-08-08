-- Migration: 004 — Create lesson notes and resources tables
-- Run with: mysql -u root blackburn_business_academy < 004_create_lesson_notes_and_resources.sql

USE `blackburn_business_academy`;

SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE IF NOT EXISTS `lesson_notes` (
    `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lesson_id`   BIGINT UNSIGNED NOT NULL,
    `instructor_id` BIGINT UNSIGNED NOT NULL,
    `title`       VARCHAR(255) NOT NULL,
    `content`     LONGTEXT NOT NULL,
    `sort_order`  INT UNSIGNED NOT NULL DEFAULT 0,
    `is_pinned`   TINYINT(1) NOT NULL DEFAULT 0,
    `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `lesson_notes_lesson_id_index` (`lesson_id`),
    KEY `lesson_notes_instructor_id_index` (`instructor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `lesson_resources` (
    `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lesson_id`     BIGINT UNSIGNED NOT NULL,
    `instructor_id` BIGINT UNSIGNED NOT NULL,
    `title`         VARCHAR(255) NOT NULL,
    `description`   TEXT DEFAULT NULL,
    `resource_type` ENUM('file','url') NOT NULL DEFAULT 'file',
    `file_path`     VARCHAR(255) DEFAULT NULL,
    `file_name`     VARCHAR(255) DEFAULT NULL,
    `file_size`     BIGINT UNSIGNED DEFAULT NULL,
    `mime_type`     VARCHAR(100) DEFAULT NULL,
    `url`           VARCHAR(500) DEFAULT NULL,
    `sort_order`    INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `lesson_resources_lesson_id_index` (`lesson_id`),
    KEY `lesson_resources_instructor_id_index` (`instructor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS=1;