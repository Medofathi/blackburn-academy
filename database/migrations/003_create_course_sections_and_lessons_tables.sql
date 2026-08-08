-- Migration: 003 — Create course sections and lessons for curriculum builder
-- Run with: mysql -u root blackburn_business_academy < 003_create_course_sections_and_lessons_tables.sql

USE `blackburn_business_academy`;

CREATE TABLE IF NOT EXISTS `course_sections` (
    `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `course_id`   BIGINT UNSIGNED NOT NULL,
    `title`       VARCHAR(255) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `sort_order`  INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `course_sections_course_id_index` (`course_id`),
    CONSTRAINT `course_sections_course_id_foreign`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `course_lessons` (
    `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `course_id`     BIGINT UNSIGNED NOT NULL,
    `section_id`    BIGINT UNSIGNED DEFAULT NULL,
    `title`         VARCHAR(255) NOT NULL,
    `slug`          VARCHAR(255) NOT NULL,
    `description`   TEXT DEFAULT NULL,
    `lesson_type`   ENUM('video','text','pdf','assignment','quiz','resource','link','live') NOT NULL DEFAULT 'text',
    `content`       LONGTEXT DEFAULT NULL,
    `video_type`    ENUM('upload','youtube','vimeo') DEFAULT NULL,
    `video_url`     VARCHAR(255) DEFAULT NULL,
    `video_file`    VARCHAR(255) DEFAULT NULL,
    `thumbnail`     VARCHAR(255) DEFAULT NULL,
    `pdf_file`      VARCHAR(255) DEFAULT NULL,
    `attachment`    VARCHAR(255) DEFAULT NULL,
    `gallery_images` TEXT DEFAULT NULL,
    `duration`      VARCHAR(100) DEFAULT NULL,
    `is_preview`    TINYINT(1) NOT NULL DEFAULT 0,
    `status`        ENUM('draft','published') NOT NULL DEFAULT 'draft',
    `sort_order`    INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `course_lessons_course_id_slug_unique` (`course_id`, `slug`),
    KEY `course_lessons_course_id_index` (`course_id`),
    KEY `course_lessons_section_id_index` (`section_id`)
    ,CONSTRAINT `course_lessons_course_id_foreign`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON DELETE CASCADE
    ,CONSTRAINT `course_lessons_section_id_foreign`
        FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `lesson_progress` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `student_id`     BIGINT UNSIGNED NOT NULL,
    `course_id`      BIGINT UNSIGNED NOT NULL,
    `lesson_id`      BIGINT UNSIGNED NOT NULL,
    `status`         ENUM('started','completed') NOT NULL DEFAULT 'started',
    `watch_percent`  TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `started_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `completed_at`   DATETIME DEFAULT NULL,
    `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `lesson_progress_student_lesson_unique` (`student_id`, `lesson_id`),
    KEY `lesson_progress_course_id_index` (`course_id`),
    KEY `lesson_progress_student_id_index` (`student_id`)
    ,CONSTRAINT `lesson_progress_student_id_foreign`
        FOREIGN KEY (`student_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE
    ,CONSTRAINT `lesson_progress_course_id_foreign`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON DELETE CASCADE
    ,CONSTRAINT `lesson_progress_lesson_id_foreign`
        FOREIGN KEY (`lesson_id`) REFERENCES `course_lessons` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
