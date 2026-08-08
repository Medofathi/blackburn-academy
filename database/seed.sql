-- Blackburn Business Academy public reference seed
-- This file intentionally contains no user accounts, passwords, enrollments,
-- learner responses, quiz attempts, certificates, or other personal data.

SET NAMES utf8mb4;

INSERT INTO `roles` (`id`, `name`, `label`, `description`) VALUES
    (1, 'Admin', 'Administrator', 'System administrator'),
    (2, 'Instructor', 'Instructor', 'Course instructor'),
    (3, 'Student', 'Student', 'Learner account')
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `label` = VALUES(`label`),
    `description` = VALUES(`description`);

INSERT INTO `categories` (`id`, `name`, `slug`, `description`) VALUES
    (1, 'Accounting', 'accounting', 'Bookkeeping, financial statements, and tax'),
    (2, 'Finance', 'finance', 'Personal and corporate finance'),
    (3, 'Marketing', 'marketing', 'Digital marketing, SEO, and social media'),
    (4, 'Business Management', 'business-management', 'Strategy, operations, and management'),
    (5, 'Leadership', 'leadership', 'Management skills and team leadership'),
    (6, 'Artificial Intelligence', 'artificial-intelligence', 'AI tools for business'),
    (7, 'Microsoft Excel', 'microsoft-excel', 'Spreadsheets, formulas, and data analysis'),
    (8, 'Entrepreneurship', 'entrepreneurship', 'Starting and growing a business')
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `description` = VALUES(`description`);

ALTER TABLE `roles` AUTO_INCREMENT = 4;
ALTER TABLE `categories` AUTO_INCREMENT = 9;
