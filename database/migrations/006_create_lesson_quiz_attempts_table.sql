-- Migration: 006 — Create lesson quiz attempts table
-- Run with: mysql -u root blackburn_business_academy < 006_create_lesson_quiz_attempts_table.sql

USE `blackburn_business_academy`;

CREATE TABLE IF NOT EXISTS `lesson_quiz_attempts` (
    `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `student_id`    BIGINT UNSIGNED NOT NULL,
    `course_id`     BIGINT UNSIGNED NOT NULL,
    `lesson_id`     BIGINT UNSIGNED NOT NULL,
    `score`         TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `passed`        TINYINT(1) NOT NULL DEFAULT 0,
    `answers`       LONGTEXT DEFAULT NULL,
    `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `lesson_quiz_attempts_student_id_index` (`student_id`),
    KEY `lesson_quiz_attempts_course_id_index` (`course_id`),
    KEY `lesson_quiz_attempts_lesson_id_index` (`lesson_id`),
    CONSTRAINT `lesson_quiz_attempts_student_id_foreign`
        FOREIGN KEY (`student_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `lesson_quiz_attempts_course_id_foreign`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `lesson_quiz_attempts_lesson_id_foreign`
        FOREIGN KEY (`lesson_id`) REFERENCES `course_lessons` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
