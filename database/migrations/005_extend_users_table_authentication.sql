-- =============================================================
-- Blackburn Business Academy
-- Migration: 005 — Extend users table with authentication features
-- 
-- Add columns for:
--   - Remember Me functionality
--   - Failed login tracking & account locking
--   - Last password change tracking
--   - User timezone
--   - Preferred language
--   - Two-factor authentication
--   - Soft deletion
-- 
-- This is a safe migration that uses ALTER TABLE.
-- All new columns have DEFAULT values.
-- Run this in phpMyAdmin or MySQL CLI:
--   mysql -u root blackburn_business_academy < 005_extend_users_table_authentication.sql
-- =============================================================

USE `blackburn_business_academy`;

-- Add remember_token (for Remember Me feature)
ALTER TABLE `users` ADD COLUMN `remember_token` VARCHAR(255) NULL
AFTER `password`;

-- Add failed login tracking (for account locking after 5 failed attempts)
ALTER TABLE `users` ADD COLUMN `failed_login_attempts` INT DEFAULT 0
AFTER `remember_token`;

-- Add last_login_locked_at (tracks when account was locked due to failed attempts)
ALTER TABLE `users` ADD COLUMN `last_login_locked_at` DATETIME NULL
AFTER `failed_login_attempts`;

-- Add last_password_change (for security auditing)
ALTER TABLE `users` ADD COLUMN `last_password_change` TIMESTAMP NULL
AFTER `last_login_locked_at`;

-- Add timezone (for displaying dates in user's local timezone)
ALTER TABLE `users` ADD COLUMN `timezone` VARCHAR(100) DEFAULT 'UTC'
AFTER `last_password_change`;

-- Add preferred_language (for multilingual support)
ALTER TABLE `users` ADD COLUMN `preferred_language` VARCHAR(20) DEFAULT 'en'
AFTER `timezone`;

-- Add two_factor_enabled (for 2FA preparation)
ALTER TABLE `users` ADD COLUMN `two_factor_enabled` TINYINT(1) DEFAULT 0
AFTER `preferred_language`;

-- Add two_factor_secret (store 2FA secret for authenticator apps)
ALTER TABLE `users` ADD COLUMN `two_factor_secret` VARCHAR(255) NULL
AFTER `two_factor_enabled`;

-- Add deleted_at (for soft deletion - preserves user data while hiding from normal queries)
ALTER TABLE `users` ADD COLUMN `deleted_at` DATETIME NULL
AFTER `two_factor_secret`;

-- Add index on deleted_at for efficient soft delete queries
ALTER TABLE `users` ADD INDEX `users_deleted_at_index` (`deleted_at`);

-- Add index on timezone for efficient timezone-based queries
ALTER TABLE `users` ADD INDEX `users_timezone_index` (`timezone`);

-- Add index on preferred_language for efficient language-based queries
ALTER TABLE `users` ADD INDEX `users_language_index` (`preferred_language`);

-- Add index on failed_login_attempts for efficient account lock queries
ALTER TABLE `users` ADD INDEX `users_failed_login_index` (`failed_login_attempts`);

-- Ensure tables exist for the system
SELECT 'Migration 005 completed. New columns added to users table.' AS status;
