<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$config = require __DIR__ . '/config/database.php';

$dsn = sprintf(
    '%s:host=%s;port=%s;dbname=%s;charset=%s',
    $config['driver'],
    $config['host'],
    $config['port'],
    $config['database'],
    $config['charset']
);

$pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);

function columnExists(PDO $pdo, string $table, string $column): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table_name AND COLUMN_NAME = :column_name'
    );
    $stmt->execute(['table_name' => $table, 'column_name' => $column]);

    return (int)$stmt->fetchColumn() > 0;
}

function indexExists(PDO $pdo, string $table, string $index): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table_name AND INDEX_NAME = :index_name'
    );
    $stmt->execute(['table_name' => $table, 'index_name' => $index]);

    return (int)$stmt->fetchColumn() > 0;
}

function tableExists(PDO $pdo, string $table): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table_name'
    );
    $stmt->execute(['table_name' => $table]);

    return (int)$stmt->fetchColumn() > 0;
}

function addColumn(PDO $pdo, string $table, string $column, string $definition): void
{
    if (columnExists($pdo, $table, $column)) {
        echo "- {$table}.{$column} already exists\n";
        return;
    }

    $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
    echo "+ Added {$table}.{$column}\n";
}

function addIndex(PDO $pdo, string $table, string $index, string $definition): void
{
    if (indexExists($pdo, $table, $index)) {
        echo "- {$table}.{$index} already exists\n";
        return;
    }

    $pdo->exec("ALTER TABLE `{$table}` ADD {$definition}");
    echo "+ Added index {$table}.{$index}\n";
}

try {
    echo "Applying Blackburn Business Academy LMS upgrade...\n";

    if (!tableExists($pdo, 'lesson_activity_responses')) {
        $activityMigration = file_get_contents(__DIR__ . '/database/migrations/009_lesson_activity_responses.sql');
        if ($activityMigration === false) {
            throw new RuntimeException('Unable to read the lesson activity response migration.');
        }
        $pdo->exec($activityMigration);
        echo "+ Added lesson_activity_responses table\n";
    } else {
        echo "- lesson_activity_responses table already exists\n";
    }

    addColumn($pdo, 'enrollments', 'status', "ENUM('active','completed') NOT NULL DEFAULT 'active' AFTER `progress`");
    addColumn($pdo, 'enrollments', 'started_at', 'DATETIME NULL AFTER `enrolled_at`');
    addColumn($pdo, 'enrollments', 'completed_at', 'DATETIME NULL AFTER `started_at`');
    addColumn($pdo, 'enrollments', 'last_activity_at', 'DATETIME NULL AFTER `completed_at`');
    addColumn($pdo, 'enrollments', 'updated_at', 'DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `last_activity_at`');

    addColumn($pdo, 'course_lessons', 'quiz_pass_mark', 'TINYINT UNSIGNED NOT NULL DEFAULT 80 AFTER `completion_type`');
    addColumn($pdo, 'course_lessons', 'quiz_max_attempts', 'SMALLINT UNSIGNED NOT NULL DEFAULT 0 AFTER `quiz_pass_mark`');
    addColumn($pdo, 'course_lessons', 'quiz_show_feedback', 'TINYINT(1) NOT NULL DEFAULT 1 AFTER `quiz_max_attempts`');
    addColumn($pdo, 'course_lessons', 'quiz_randomize', 'TINYINT(1) NOT NULL DEFAULT 0 AFTER `quiz_show_feedback`');
    addColumn($pdo, 'course_lessons', 'is_required', 'TINYINT(1) NOT NULL DEFAULT 1 AFTER `quiz_randomize`');

    addColumn($pdo, 'lesson_quiz_attempts', 'correct_answers', 'SMALLINT UNSIGNED NOT NULL DEFAULT 0 AFTER `passed`');
    addColumn($pdo, 'lesson_quiz_attempts', 'total_questions', 'SMALLINT UNSIGNED NOT NULL DEFAULT 0 AFTER `correct_answers`');
    addColumn($pdo, 'lesson_quiz_attempts', 'pass_mark', 'TINYINT UNSIGNED NOT NULL DEFAULT 80 AFTER `total_questions`');
    addColumn($pdo, 'lesson_quiz_attempts', 'results', 'LONGTEXT NULL AFTER `answers`');
    addColumn($pdo, 'lesson_quiz_attempts', 'started_at', 'DATETIME NULL AFTER `results`');
    addColumn($pdo, 'lesson_quiz_attempts', 'completed_at', 'DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `started_at`');

    addColumn($pdo, 'certificates', 'verification_code', 'VARCHAR(64) NULL AFTER `certificate_no`');
    addColumn($pdo, 'certificates', 'student_name', 'VARCHAR(255) NULL AFTER `verification_code`');
    addColumn($pdo, 'certificates', 'course_title', 'VARCHAR(255) NULL AFTER `student_name`');
    addColumn($pdo, 'certificates', 'final_score', 'DECIMAL(5,2) NULL AFTER `course_title`');
    addColumn($pdo, 'certificates', 'file_path', 'VARCHAR(500) NULL AFTER `final_score`');
    addColumn($pdo, 'certificates', 'metadata', 'LONGTEXT NULL AFTER `file_path`');
    addColumn($pdo, 'certificates', 'revoked_at', 'DATETIME NULL AFTER `issued_at`');
    addColumn($pdo, 'certificates', 'revoked_by', 'INT(11) NULL AFTER `revoked_at`');
    addColumn($pdo, 'certificates', 'updated_at', 'DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `revoked_by`');

    addIndex(
        $pdo,
        'lesson_quiz_attempts',
        'lesson_quiz_attempts_student_lesson_created_index',
        'INDEX `lesson_quiz_attempts_student_lesson_created_index` (`student_id`, `lesson_id`, `created_at`)'
    );
    addIndex(
        $pdo,
        'certificates',
        'certificates_enrollment_unique',
        'UNIQUE KEY `certificates_enrollment_unique` (`enrollment_id`)'
    );
    addIndex(
        $pdo,
        'certificates',
        'certificates_verification_unique',
        'UNIQUE KEY `certificates_verification_unique` (`verification_code`)'
    );
    addIndex(
        $pdo,
        'certificates',
        'certificates_revoked_by_index',
        'INDEX `certificates_revoked_by_index` (`revoked_by`)'
    );

    $pdo->exec("UPDATE `course_lessons` SET `completion_type` = 'quiz' WHERE `lesson_type` = 'quiz'");
    $pdo->exec(
        "UPDATE `enrollments`
         SET `status` = CASE WHEN `progress` >= 100 THEN 'completed' ELSE 'active' END,
             `completed_at` = CASE
                 WHEN `progress` >= 100 AND `completed_at` IS NULL THEN CURRENT_TIMESTAMP
                 ELSE `completed_at`
             END"
    );

    $certificates = $pdo->query(
        "SELECT c.id, c.certificate_no, c.verification_code, c.issued_at,
                CONCAT_WS(' ', u.first_name, u.last_name) AS student_name,
                crs.title AS course_title
         FROM certificates c
         INNER JOIN enrollments e ON e.id = c.enrollment_id
         INNER JOIN users u ON u.id = e.student_id
         INNER JOIN courses crs ON crs.id = e.course_id"
    )->fetchAll(PDO::FETCH_ASSOC);

    $updateCertificate = $pdo->prepare(
        'UPDATE certificates
         SET certificate_no = :certificate_no,
             verification_code = :verification_code,
             student_name = :student_name,
             course_title = :course_title
         WHERE id = :id'
    );

    foreach ($certificates as $certificate) {
        $issuedYear = date('Y', strtotime((string)$certificate['issued_at']));
        $updateCertificate->execute([
            'certificate_no' => $certificate['certificate_no'] ?: sprintf('BBA-%s-%06d', $issuedYear, (int)$certificate['id']),
            'verification_code' => $certificate['verification_code'] ?: bin2hex(random_bytes(16)),
            'student_name' => $certificate['student_name'],
            'course_title' => $certificate['course_title'],
            'id' => (int)$certificate['id'],
        ]);
    }

    $nullCodes = (int)$pdo->query(
        "SELECT COUNT(*) FROM certificates WHERE verification_code IS NULL OR verification_code = ''"
    )->fetchColumn();

    if ($nullCodes === 0) {
        $pdo->exec('ALTER TABLE `certificates` MODIFY COLUMN `verification_code` VARCHAR(64) NOT NULL');
    }

    echo "LMS upgrade applied successfully.\n";
} catch (Throwable $exception) {
    fwrite(STDERR, 'LMS upgrade failed: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
