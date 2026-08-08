<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/autoload.php';

use App\Core\Database;
use App\Services\CertificateService;
use App\Services\ProgressService;

$pdo = Database::getInstance()->getConnection();
$failures = [];
$studentId = 3;
$courseId = 21;
$pdo->beginTransaction();

try {
    $enrollmentStmt = $pdo->prepare('SELECT id FROM enrollments WHERE student_id = ? AND course_id = ? LIMIT 1');
    $enrollmentStmt->execute([$studentId, $courseId]);
    $enrollmentId = (int)$enrollmentStmt->fetchColumn();
    if ($enrollmentId <= 0) {
        throw new RuntimeException('Expected test enrollment was not found.');
    }

    $pdo->prepare('UPDATE courses SET certificate_enabled = 1 WHERE id = ?')->execute([$courseId]);
    $pdo->prepare('DELETE FROM certificates WHERE enrollment_id = ?')->execute([$enrollmentId]);

    $lessonStmt = $pdo->prepare("SELECT id, lesson_type FROM course_lessons WHERE course_id = ? AND status = 'published' AND is_required = 1");
    $lessonStmt->execute([$courseId]);
    $lessons = $lessonStmt->fetchAll(PDO::FETCH_ASSOC);
    if ($lessons === []) {
        throw new RuntimeException('Expected published required lessons were not found.');
    }

    $progressSql = "INSERT INTO lesson_progress (student_id, course_id, lesson_id, status, watch_percent, started_at, completed_at, updated_at)
                    VALUES (?, ?, ?, 'completed', 100, NOW(), NOW(), NOW())
                    ON DUPLICATE KEY UPDATE status = 'completed', watch_percent = 100, completed_at = NOW(), updated_at = NOW()";
    $progressStmt = $pdo->prepare($progressSql);

    foreach ($lessons as $lesson) {
        $progressStmt->execute([$studentId, $courseId, (int)$lesson['id']]);
        if (($lesson['lesson_type'] ?? '') === 'quiz') {
            $pdo->prepare("INSERT INTO lesson_quiz_attempts
                (student_id, course_id, lesson_id, score, passed, correct_answers, total_questions, pass_mark, answers, results, started_at, completed_at, created_at)
                VALUES (?, ?, ?, 100, 1, 1, 1, 80, '{}', '[]', NOW(), NOW(), NOW())")
                ->execute([$studentId, $courseId, (int)$lesson['id']]);
        }
    }

    $state = (new ProgressService())->syncEnrollment($studentId, $courseId);
    if (empty($state['can_issue_certificate'])) {
        throw new RuntimeException('The prepared enrollment was not certificate eligible.');
    }

    $service = new CertificateService();
    $certificate = $service->issueForStudentCourse($studentId, $courseId);
    if (empty($certificate['id']) || empty($certificate['certificate_no']) || strlen((string)$certificate['verification_code']) !== 32) {
        $failures[] = 'Issued certificate identifiers are incomplete.';
    }

    $duplicate = $service->issueForStudentCourse($studentId, $courseId);
    if ((int)$duplicate['id'] !== (int)$certificate['id']) {
        $failures[] = 'Issuance was not idempotent for the same enrollment.';
    }

    $verified = $service->verify((string)$certificate['verification_code']);
    if (!$verified || (int)$verified['id'] !== (int)$certificate['id']) {
        $failures[] = 'Verification lookup did not return the issued certificate.';
    }

    if (!$service->revoke((int)$certificate['id'], 1)) {
        $failures[] = 'Certificate revocation failed.';
    }
    $revoked = $service->verify((string)$certificate['verification_code']);
    if (empty($revoked['revoked_at'])) {
        $failures[] = 'Revoked status was not visible through verification.';
    }

    if (!$service->restore((int)$certificate['id'])) {
        $failures[] = 'Certificate restoration failed.';
    }
    $restored = $service->verify((string)$certificate['verification_code']);
    if (!empty($restored['revoked_at'])) {
        $failures[] = 'Restored certificate remained revoked.';
    }
} catch (Throwable $exception) {
    $failures[] = $exception::class . ': ' . $exception->getMessage();
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}

if ($failures !== []) {
    fwrite(STDERR, "Certificate integration test failed:\n- " . implode("\n- ", $failures) . "\n");
    exit(1);
}

echo "Certificate integration test passed.\n";
