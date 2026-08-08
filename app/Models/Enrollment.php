<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

class Enrollment extends Model
{
    protected string $table = 'enrollments';

    public function findForStudentCourse(int $studentId, int $courseId): ?array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE student_id = :student_id AND course_id = :course_id
                LIMIT 1";

        $row = $this->query($sql, [
            'student_id' => $studentId,
            'course_id' => $courseId,
        ])->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function findWithDetails(int $enrollmentId): ?array
    {
        $sql = "SELECT e.*, c.title AS course_title, c.slug AS course_slug,
                       c.certificate_enabled, c.instructor_id,
                       CONCAT_WS(' ', u.first_name, u.last_name) AS student_name,
                       u.email AS student_email
                FROM {$this->table} e
                INNER JOIN courses c ON c.id = e.course_id
                INNER JOIN users u ON u.id = e.student_id
                WHERE e.id = :id
                LIMIT 1";

        $row = $this->query($sql, ['id' => $enrollmentId])->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function isEnrolled(int $userId, int $courseId): bool
    {
        return $this->findForStudentCourse($userId, $courseId) !== null;
    }

    public function enroll(int $userId, int $courseId): bool
    {
        if ($this->isEnrolled($userId, $courseId)) {
            return true;
        }

        try {
            return $this->create([
                'student_id' => $userId,
                'course_id' => $courseId,
                'progress' => 0,
                'status' => 'active',
            ]);
        } catch (\Throwable) {
            return false;
        }
    }

    public function updateLifecycle(int $studentId, int $courseId, float $progress, bool $completed): bool
    {
        $enrollment = $this->findForStudentCourse($studentId, $courseId);
        if (!$enrollment) {
            return false;
        }

        $now = date('Y-m-d H:i:s');
        $startedAt = $enrollment['started_at'] ?: $now;
        $completedAt = $completed ? ($enrollment['completed_at'] ?: $now) : null;

        $sql = "UPDATE {$this->table}
                SET progress = :progress,
                    status = :status,
                    started_at = :started_at,
                    completed_at = :completed_at,
                    last_activity_at = :last_activity_at,
                    updated_at = :updated_at
                WHERE id = :id";

        return $this->query($sql, [
            'progress' => number_format(max(0, min(100, $progress)), 2, '.', ''),
            'status' => $completed ? 'completed' : 'active',
            'started_at' => $startedAt,
            'completed_at' => $completedAt,
            'last_activity_at' => $now,
            'updated_at' => $now,
            'id' => (int)$enrollment['id'],
        ])->rowCount() >= 0;
    }

    public function countForCourse(int $courseId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE course_id = :course_id";
        return (int)$this->query($sql, ['course_id' => $courseId])->fetchColumn();
    }

    public function countForStudent(int $studentId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE student_id = :student_id";
        return (int)$this->query($sql, ['student_id' => $studentId])->fetchColumn();
    }

    public function countCompletedForStudent(int $studentId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}
                WHERE student_id = :student_id AND status = 'completed'";
        return (int)$this->query($sql, ['student_id' => $studentId])->fetchColumn();
    }

    public function averageProgressForStudent(int $studentId): int
    {
        $sql = "SELECT COALESCE(ROUND(AVG(progress)), 0) FROM {$this->table}
                WHERE student_id = :student_id";
        return (int)$this->query($sql, ['student_id' => $studentId])->fetchColumn();
    }

    /**
     * Backwards-compatible course list with enrollment and calculated lesson counts.
     */
    public function coursesForStudent(int $userId): array
    {
        return $this->coursesForStudentDetailed($userId);
    }

    public function coursesForStudentDetailed(int $studentId): array
    {
        $sql = "SELECT c.*,
                       e.id AS enrollment_id,
                       e.progress,
                       e.status AS enrollment_status,
                       e.enrolled_at,
                       e.started_at,
                       e.completed_at,
                       e.last_activity_at,
                       cat.name AS category_name,
                       CONCAT_WS(' ', i.first_name, i.last_name) AS instructor_name,
                       (
                           SELECT COUNT(*)
                           FROM course_lessons cl
                           WHERE cl.course_id = c.id
                             AND cl.status = 'published'
                             AND cl.is_required = 1
                       ) AS total_required_lessons,
                       (
                           SELECT COUNT(*)
                           FROM lesson_progress lp
                           INNER JOIN course_lessons clp ON clp.id = lp.lesson_id
                           WHERE lp.student_id = e.student_id
                             AND clp.course_id = c.id
                             AND clp.status = 'published'
                             AND clp.is_required = 1
                             AND lp.status = 'completed'
                       ) AS completed_required_lessons,
                       cert.id AS certificate_id,
                       cert.verification_code,
                       cert.revoked_at AS certificate_revoked_at
                FROM {$this->table} e
                INNER JOIN courses c ON c.id = e.course_id
                LEFT JOIN categories cat ON cat.id = c.category_id
                LEFT JOIN users i ON i.id = c.instructor_id
                LEFT JOIN certificates cert ON cert.enrollment_id = e.id
                WHERE e.student_id = :student_id
                ORDER BY COALESCE(e.last_activity_at, e.enrolled_at) DESC";

        return $this->query($sql, ['student_id' => $studentId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function completedWithoutCertificate(int $studentId): array
    {
        $sql = "SELECT e.*, c.title AS course_title, c.slug AS course_slug
                FROM {$this->table} e
                INNER JOIN courses c ON c.id = e.course_id
                LEFT JOIN certificates cert ON cert.enrollment_id = e.id
                WHERE e.student_id = :student_id
                  AND e.status = 'completed'
                  AND c.certificate_enabled = 1
                  AND cert.id IS NULL
                ORDER BY e.completed_at DESC";

        return $this->query($sql, ['student_id' => $studentId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function latest(int $limit = 5): array
    {
        $limit = max(1, min(100, $limit));

        $sql = "SELECT e.*, u.first_name AS student_first_name, u.last_name AS student_last_name,
                       c.title AS course_title, c.slug AS course_slug
                FROM {$this->table} e
                LEFT JOIN users u ON u.id = e.student_id
                LEFT JOIN courses c ON c.id = e.course_id
                ORDER BY e.enrolled_at DESC
                LIMIT {$limit}";

        return $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function studentsForInstructor(int $instructorId): array
    {
        $sql = "SELECT u.id, u.first_name, u.last_name, u.email, u.avatar,
                       c.id AS course_id, c.title AS course_title, c.slug AS course_slug,
                       e.id AS enrollment_id, e.progress,
                       e.status AS enrollment_status, e.enrolled_at,
                       e.last_activity_at, e.completed_at,
                       cert.id AS certificate_id,
                       (
                           SELECT COALESCE(MAX(a.score), 0)
                           FROM lesson_quiz_attempts a
                           INNER JOIN course_lessons q ON q.id = a.lesson_id
                           WHERE a.student_id = u.id AND q.course_id = c.id
                       ) AS best_quiz_score
                FROM users u
                INNER JOIN {$this->table} e ON e.student_id = u.id
                INNER JOIN courses c ON c.id = e.course_id
                LEFT JOIN certificates cert ON cert.enrollment_id = e.id
                WHERE c.instructor_id = :instructor_id
                ORDER BY c.title ASC, u.first_name ASC, u.last_name ASC";

        return $this->query($sql, ['instructor_id' => $instructorId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function studentsForCourse(int $courseId): array
    {
        $sql = "SELECT e.*, u.first_name, u.last_name, u.email,
                       cert.id AS certificate_id,
                       cert.certificate_no,
                       cert.revoked_at AS certificate_revoked_at,
                       (
                           SELECT COALESCE(MAX(a.score), 0)
                           FROM lesson_quiz_attempts a
                           INNER JOIN course_lessons q ON q.id = a.lesson_id
                           WHERE a.student_id = e.student_id AND q.course_id = e.course_id
                       ) AS best_quiz_score
                FROM {$this->table} e
                INNER JOIN users u ON u.id = e.student_id
                LEFT JOIN certificates cert ON cert.enrollment_id = e.id
                WHERE e.course_id = :course_id
                ORDER BY u.first_name ASC, u.last_name ASC";

        return $this->query($sql, ['course_id' => $courseId])->fetchAll(PDO::FETCH_ASSOC);
    }
}
