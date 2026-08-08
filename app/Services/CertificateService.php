<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\LessonQuizAttempt;
use RuntimeException;

class CertificateService
{
    private Certificate $certificates;
    private Enrollment $enrollments;
    private LessonQuizAttempt $attempts;
    private ProgressService $progress;

    public function __construct()
    {
        $this->certificates = new Certificate();
        $this->enrollments = new Enrollment();
        $this->attempts = new LessonQuizAttempt();
        $this->progress = new ProgressService();
    }

    public function issueForStudentCourse(int $studentId, int $courseId): array
    {
        $enrollment = $this->enrollments->findForStudentCourse($studentId, $courseId);
        if (!$enrollment) {
            throw new RuntimeException('Enrollment not found.');
        }

        $existing = $this->certificates->findByEnrollment((int)$enrollment['id']);
        if ($existing) {
            return $existing;
        }

        $state = $this->progress->syncEnrollment($studentId, $courseId);
        if (empty($state['can_issue_certificate'])) {
            throw new RuntimeException('Complete all required lessons and pass all required quizzes before requesting a certificate.');
        }

        $details = $this->enrollments->findWithDetails((int)$enrollment['id']);
        if (!$details || (int)($details['certificate_enabled'] ?? 0) !== 1) {
            throw new RuntimeException('Certificates are not enabled for this course.');
        }

        $issuedAt = date('Y-m-d H:i:s');
        $verificationCode = bin2hex(random_bytes(16));
        $certificateNo = sprintf(
            'BBA-%s-C%04d-S%04d-%s',
            date('Y'),
            $courseId,
            $studentId,
            strtoupper(substr($verificationCode, 0, 6))
        );
        $finalScore = $this->attempts->averageBestScoreForStudentCourse($studentId, $courseId);

        $metadata = [
            'course_id' => $courseId,
            'student_id' => $studentId,
            'completed_at' => $state['enrollment']['completed_at'] ?? $issuedAt,
            'required_lessons' => $state['total_lessons'],
            'completed_lessons' => $state['completed_lessons'],
            'required_quizzes' => $state['quiz_total'],
            'passed_quizzes' => $state['quiz_passed'],
            'average_best_quiz_score' => $finalScore,
            'issued_by' => 'automatic_completion_rule',
        ];

        $created = $this->certificates->createCertificate([
            'enrollment_id' => (int)$enrollment['id'],
            'certificate_no' => $certificateNo,
            'verification_code' => $verificationCode,
            'student_name' => trim((string)$details['student_name']),
            'course_title' => (string)$details['course_title'],
            'final_score' => $finalScore,
            'file_path' => null,
            'metadata' => json_encode($metadata, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'issued_at' => $issuedAt,
            'revoked_at' => null,
            'revoked_by' => null,
            'updated_at' => $issuedAt,
        ]);

        if (!$created) {
            $existing = $this->certificates->findByEnrollment((int)$enrollment['id']);
            if ($existing) {
                return $existing;
            }
            throw new RuntimeException('Unable to issue the certificate.');
        }

        $certificate = $this->certificates->findByEnrollment((int)$enrollment['id']);
        if (!$certificate) {
            throw new RuntimeException('Certificate was created but could not be loaded.');
        }

        return $certificate;
    }

    public function synchronizeStudent(int $studentId): array
    {
        try {
            $this->progress->syncAllStudentEnrollments($studentId);
        } catch (\Throwable) {
            // Individual incomplete or legacy enrollments remain visible without blocking the page.
        }

        return [
            'certificates' => $this->certificates->forStudent($studentId),
            'eligible_courses' => $this->enrollments->completedWithoutCertificate($studentId),
        ];
    }

    public function findForAuthorizedViewer(int $certificateId, int $viewerId, bool $isAdmin): ?array
    {
        $certificate = $this->certificates->findDetailed($certificateId);
        if (!$certificate) {
            return null;
        }

        if ($isAdmin || (int)$certificate['student_id'] === $viewerId || (int)$certificate['instructor_id'] === $viewerId) {
            return $certificate;
        }

        return null;
    }

    public function verify(string $code): ?array
    {
        $code = strtolower(trim($code));
        if (!preg_match('/^[a-f0-9]{32}$/', $code)) {
            return null;
        }

        return $this->certificates->findByVerificationCode($code);
    }

    public function revoke(int $certificateId, int $adminId): bool
    {
        if (!$this->certificates->findDetailed($certificateId)) {
            throw new RuntimeException('Certificate not found.');
        }

        return $this->certificates->revoke($certificateId, $adminId);
    }

    public function restore(int $certificateId): bool
    {
        if (!$this->certificates->findDetailed($certificateId)) {
            throw new RuntimeException('Certificate not found.');
        }

        return $this->certificates->restore($certificateId);
    }

    public function allForAdministration(): array
    {
        return $this->certificates->allDetailed();
    }
}
