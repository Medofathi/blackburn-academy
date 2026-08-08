-- Blackburn Business Academy LMS upgrade
-- Target: MariaDB 10.4+ / MySQL 8+
-- Apply once to an existing database after taking a backup.

ALTER TABLE `enrollments`
    ADD COLUMN `status` ENUM('active','completed') NOT NULL DEFAULT 'active' AFTER `progress`,
    ADD COLUMN `started_at` DATETIME NULL AFTER `enrolled_at`,
    ADD COLUMN `completed_at` DATETIME NULL AFTER `started_at`,
    ADD COLUMN `last_activity_at` DATETIME NULL AFTER `completed_at`,
    ADD COLUMN `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `last_activity_at`;

ALTER TABLE `course_lessons`
    ADD COLUMN `quiz_pass_mark` TINYINT UNSIGNED NOT NULL DEFAULT 80 AFTER `completion_type`,
    ADD COLUMN `quiz_max_attempts` SMALLINT UNSIGNED NOT NULL DEFAULT 0 AFTER `quiz_pass_mark`,
    ADD COLUMN `quiz_show_feedback` TINYINT(1) NOT NULL DEFAULT 1 AFTER `quiz_max_attempts`,
    ADD COLUMN `quiz_randomize` TINYINT(1) NOT NULL DEFAULT 0 AFTER `quiz_show_feedback`,
    ADD COLUMN `is_required` TINYINT(1) NOT NULL DEFAULT 1 AFTER `quiz_randomize`;

UPDATE `course_lessons`
SET `completion_type` = 'quiz'
WHERE `lesson_type` = 'quiz';

ALTER TABLE `lesson_quiz_attempts`
    ADD COLUMN `correct_answers` SMALLINT UNSIGNED NOT NULL DEFAULT 0 AFTER `passed`,
    ADD COLUMN `total_questions` SMALLINT UNSIGNED NOT NULL DEFAULT 0 AFTER `correct_answers`,
    ADD COLUMN `pass_mark` TINYINT UNSIGNED NOT NULL DEFAULT 80 AFTER `total_questions`,
    ADD COLUMN `results` LONGTEXT NULL AFTER `answers`,
    ADD COLUMN `started_at` DATETIME NULL AFTER `results`,
    ADD COLUMN `completed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `started_at`;

ALTER TABLE `lesson_quiz_attempts`
    ADD INDEX `lesson_quiz_attempts_student_lesson_created_index` (`student_id`, `lesson_id`, `created_at`);

ALTER TABLE `certificates`
    ADD COLUMN `verification_code` VARCHAR(64) NULL AFTER `certificate_no`,
    ADD COLUMN `student_name` VARCHAR(255) NULL AFTER `verification_code`,
    ADD COLUMN `course_title` VARCHAR(255) NULL AFTER `student_name`,
    ADD COLUMN `final_score` DECIMAL(5,2) NULL AFTER `course_title`,
    ADD COLUMN `file_path` VARCHAR(500) NULL AFTER `final_score`,
    ADD COLUMN `metadata` LONGTEXT NULL AFTER `file_path`,
    ADD COLUMN `revoked_at` DATETIME NULL AFTER `issued_at`,
    ADD COLUMN `revoked_by` INT(11) NULL AFTER `revoked_at`,
    ADD COLUMN `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `revoked_by`;

UPDATE `certificates` c
INNER JOIN `enrollments` e ON e.id = c.enrollment_id
INNER JOIN `users` u ON u.id = e.student_id
INNER JOIN `courses` crs ON crs.id = e.course_id
SET c.student_name = COALESCE(NULLIF(c.student_name, ''), CONCAT_WS(' ', u.first_name, u.last_name)),
    c.course_title = COALESCE(NULLIF(c.course_title, ''), crs.title),
    c.verification_code = COALESCE(NULLIF(c.verification_code, ''), LOWER(HEX(RANDOM_BYTES(16)))),
    c.certificate_no = COALESCE(NULLIF(c.certificate_no, ''), CONCAT('BBA-', YEAR(c.issued_at), '-', LPAD(c.id, 6, '0')));

ALTER TABLE `certificates`
    MODIFY COLUMN `verification_code` VARCHAR(64) NOT NULL,
    ADD UNIQUE KEY `certificates_enrollment_unique` (`enrollment_id`),
    ADD UNIQUE KEY `certificates_verification_unique` (`verification_code`),
    ADD KEY `certificates_revoked_by_index` (`revoked_by`);

UPDATE `enrollments`
SET `status` = CASE WHEN `progress` >= 100 THEN 'completed' ELSE 'active' END,
    `completed_at` = CASE WHEN `progress` >= 100 AND `completed_at` IS NULL THEN CURRENT_TIMESTAMP ELSE `completed_at` END;
