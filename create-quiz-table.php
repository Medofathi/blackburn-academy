<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$configPath = __DIR__ . '/config/database.php';
if (!file_exists($configPath)) {
    echo "Error: Database config not found at {$configPath}.\n";
    exit(1);
}

/** @var array $config */
$config = require $configPath;
if (!is_array($config)) {
    echo "Error: Invalid database config structure.\n";
    exit(1);
}

$host = $config['host'] ?? 'localhost';
$port = $config['port'] ?? 3306;
$dbName = $config['database'] ?? '';
$user = $config['username'] ?? 'root';
$pass = $config['password'] ?? '';
$options = $config['options'] ?? [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

if ($dbName === '') {
    echo "Error: Database name is not configured.\n";
    exit(1);
}

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $host, $port, $dbName, $config['charset'] ?? 'utf8mb4');

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo "Error: Could not connect to the database - " . $e->getMessage() . "\n";
    exit(1);
}

$tableName = 'lesson_quiz_attempts';
$stmt = $pdo->query("SHOW TABLES LIKE '{$tableName}'");
$exists = $stmt->fetchColumn();

if ($exists) {
    echo "Table '{$tableName}' already exists. No action required.\n";
    exit(0);
}

$sql = <<<'SQL'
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
SQL;

try {
    $pdo->exec($sql);
    echo "Success: Table '{$tableName}' has been created.\n";
    exit(0);
} catch (PDOException $e) {
    $message = $e->getMessage();
    echo "Warning: Failed to create table '{$tableName}' with foreign keys - " . $message . "\n";
    if (strpos($message, 'errno: 150') !== false || stripos($message, 'foreign key constraint') !== false) {
        echo "Attempting fallback creation without foreign keys...\n";
        $fallback = <<<'SQL'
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
    KEY `lesson_quiz_attempts_lesson_id_index` (`lesson_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;
        try {
            $pdo->exec($fallback);
            echo "Success: Table '{$tableName}' has been created without foreign key constraints.\n";
            echo "Note: Foreign key constraints were skipped because the referenced schema is not compatible.\n";
            exit(0);
        } catch (PDOException $fallbackException) {
            echo "Error: Fallback creation also failed - " . $fallbackException->getMessage() . "\n";
            exit(1);
        }
    }
    exit(1);
}
