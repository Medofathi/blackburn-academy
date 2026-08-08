-- Blackburn Business Academy
-- Interactive lesson activity tables and persistent learner responses

CREATE TABLE IF NOT EXISTS `lesson_activity_responses` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `block_id` INT(10) UNSIGNED NOT NULL,
    `lesson_id` BIGINT(20) UNSIGNED NOT NULL,
    `student_id` INT(11) NOT NULL,
    `responses` LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (JSON_VALID(`responses`)),
    `completion_percent` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `is_complete` TINYINT(1) NOT NULL DEFAULT 0,
    `submitted_at` DATETIME NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `lesson_activity_responses_block_student_unique` (`block_id`, `student_id`),
    KEY `lesson_activity_responses_student_lesson_index` (`student_id`, `lesson_id`),
    KEY `lesson_activity_responses_lesson_index` (`lesson_id`),
    CONSTRAINT `lesson_activity_responses_block_foreign`
        FOREIGN KEY (`block_id`) REFERENCES `lesson_blocks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `lesson_activity_responses_lesson_foreign`
        FOREIGN KEY (`lesson_id`) REFERENCES `course_lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `lesson_activity_responses_student_foreign`
        FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
