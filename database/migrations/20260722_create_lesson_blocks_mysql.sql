-- Migration: create lesson_blocks table (MySQL)

CREATE TABLE IF NOT EXISTS `lesson_blocks` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lesson_id` INT UNSIGNED NOT NULL,
  `type` VARCHAR(64) NOT NULL,
  `title` VARCHAR(255) DEFAULT NULL,
  `content` MEDIUMTEXT,
  `video_url` VARCHAR(1000) DEFAULT NULL,
  `file_path` VARCHAR(1000) DEFAULT NULL,
  `image` VARCHAR(500) DEFAULT NULL,
  `icon` VARCHAR(100) DEFAULT NULL,
  `settings` JSON DEFAULT NULL,
  `sort_order` INT DEFAULT 0,
  `status` VARCHAR(32) DEFAULT 'draft',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_lb_lesson_id` (`lesson_id`),
  KEY `idx_lb_sort` (`lesson_id`,`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
