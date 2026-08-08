-- Migration: 007 — Add AI fields to course_lessons table
-- Run with: mysql -u root blackburn_business_academy < 007_add_ai_fields_to_lessons.sql

USE `blackburn_business_academy`;

ALTER TABLE `course_lessons` ADD COLUMN `ai_enabled` TINYINT(1) NOT NULL DEFAULT 0 AFTER `status`;
ALTER TABLE `course_lessons` ADD COLUMN `ai_prompt` TEXT DEFAULT NULL AFTER `ai_enabled`;
ALTER TABLE `course_lessons` ADD COLUMN `ai_context` TEXT DEFAULT NULL AFTER `ai_prompt`;

-- Add index for ai_enabled to optimize queries filtering by AI status
CREATE INDEX idx_course_lessons_ai_enabled ON `course_lessons` (`ai_enabled`);
