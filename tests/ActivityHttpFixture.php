<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
if (getenv('BBA_E2E_ALLOW_MUTATION') !== '1') {
    fwrite(STDERR, "Set BBA_E2E_ALLOW_MUTATION=1 to run this fixture.\n");
    exit(1);
}

$passwordPlain = (string)getenv('BBA_TEST_PASSWORD');
if ($passwordPlain === '') {
    fwrite(STDERR, "BBA_TEST_PASSWORD is required.\n");
    exit(1);
}

define('BASE_PATH', dirname(__DIR__));
$config = require BASE_PATH . '/config/database.php';
$dsn = sprintf(
    '%s:host=%s;port=%s;dbname=%s;charset=%s',
    $config['driver'],
    $config['host'],
    $config['port'],
    $config['database'],
    $config['charset']
);
$pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
$password = password_hash($passwordPlain, PASSWORD_DEFAULT);

$accounts = [
    'admin@blackburnacademy.test',
    'teacher@blackburnacademy.com',
    'student@blackburnacademy.com',
];
$placeholders = implode(',', array_fill(0, count($accounts), '?'));
$statement = $pdo->prepare(
    "UPDATE users
     SET password = ?, failed_login_attempts = 0, last_login_locked_at = NULL, status = 'active'
     WHERE email IN ({$placeholders})"
);
$statement->execute(array_merge([$password], $accounts));
if ($statement->rowCount() !== 3) {
    fwrite(STDERR, "Expected to prepare three role accounts; updated {$statement->rowCount()}.\n");
    exit(1);
}

$studentId = (int)$pdo->query("SELECT id FROM users WHERE email = 'student@blackburnacademy.com' LIMIT 1")->fetchColumn();
$courseId = (int)$pdo->query("SELECT id FROM courses WHERE slug = 'building-better-business-strategy-direction' LIMIT 1")->fetchColumn();
if ($studentId <= 0 || $courseId <= 0) {
    fwrite(STDERR, "Student or seeded course fixture is missing.\n");
    exit(1);
}

$enrollment = $pdo->prepare('SELECT id FROM enrollments WHERE student_id = :student_id AND course_id = :course_id LIMIT 1');
$enrollment->execute(['student_id' => $studentId, 'course_id' => $courseId]);
$enrollmentId = (int)$enrollment->fetchColumn();
if ($enrollmentId > 0) {
    $pdo->prepare('DELETE FROM certificates WHERE enrollment_id = ?')->execute([$enrollmentId]);
}
$pdo->prepare('DELETE FROM lesson_activity_responses WHERE student_id = ?')->execute([$studentId]);
$pdo->prepare('DELETE FROM lesson_quiz_attempts WHERE student_id = ? AND course_id = ?')->execute([$studentId, $courseId]);
$pdo->prepare('DELETE FROM lesson_progress WHERE student_id = ? AND course_id = ?')->execute([$studentId, $courseId]);
$pdo->prepare('DELETE FROM enrollments WHERE student_id = ? AND course_id = ?')->execute([$studentId, $courseId]);
$pdo->exec("DELETE FROM lesson_blocks WHERE title LIKE 'E2E Activity %'");

echo "Prepared isolated activity HTTP role fixture.\n";
