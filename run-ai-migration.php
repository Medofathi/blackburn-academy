<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

// Quick migration runner for adding AI fields to course_lessons

define('BASE_PATH', __DIR__);

$config = require BASE_PATH . '/config/database.php';

try {
    $pdo = new PDO(
        "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']}",
        $config['username'],
        $config['password'],
        $config['options']
    );
    
    $statements = [
        "ALTER TABLE `course_lessons` ADD COLUMN `ai_enabled` TINYINT(1) NOT NULL DEFAULT 0 AFTER `status`",
        "ALTER TABLE `course_lessons` ADD COLUMN `ai_prompt` TEXT DEFAULT NULL AFTER `ai_enabled`",
        "ALTER TABLE `course_lessons` ADD COLUMN `ai_context` TEXT DEFAULT NULL AFTER `ai_prompt`",
        "CREATE INDEX idx_course_lessons_ai_enabled ON `course_lessons` (`ai_enabled`)"
    ];
    
    foreach ($statements as $sql) {
        try {
            $pdo->exec($sql);
            echo "✓ Executed: " . substr($sql, 0, 60) . "...\n";
        } catch (PDOException $e) {
            // Column might already exist - that's okay
            if (strpos($e->getMessage(), 'Duplicate column') !== false || 
                strpos($e->getMessage(), 'Duplicate key') !== false) {
                echo "⊙ Already exists: " . substr($sql, 0, 60) . "...\n";
            } else {
                echo "✗ Error: " . $e->getMessage() . "\n";
                throw $e;
            }
        }
    }
    
    echo "\n✓ Migration completed successfully!\n";
} catch (Exception $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}
?>
