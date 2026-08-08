<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

class LessonProgress extends Model
{
    protected string $table = 'lesson_progress';
    protected string $primaryKey = 'id';

    public function findProgress(int $studentId, int $lessonId): ?array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE student_id = :student_id AND lesson_id = :lesson_id
                LIMIT 1";
        $row = $this->query($sql, [
            'student_id' => $studentId,
            'lesson_id' => $lessonId,
        ])->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function upsert(array $data): bool
    {
        $studentId = (int)($data['student_id'] ?? 0);
        $lessonId = (int)($data['lesson_id'] ?? 0);
        $courseId = (int)($data['course_id'] ?? 0);
        $status = ($data['status'] ?? 'started') === 'completed' ? 'completed' : 'started';
        $watchPercent = max(0, min(100, (int)($data['watch_percent'] ?? 0)));

        if ($studentId <= 0 || $lessonId <= 0 || $courseId <= 0) {
            return false;
        }

        $existing = $this->findProgress($studentId, $lessonId);
        $now = date('Y-m-d H:i:s');

        if ($existing) {
            if (($existing['status'] ?? '') === 'completed') {
                $status = 'completed';
                $watchPercent = max($watchPercent, (int)($existing['watch_percent'] ?? 100));
            }

            $payload = [
                'course_id' => $courseId,
                'status' => $status,
                'watch_percent' => $watchPercent,
                'completed_at' => $status === 'completed' ? ($existing['completed_at'] ?: $now) : null,
                'updated_at' => $now,
            ];

            return $this->update((int)$existing['id'], $payload);
        }

        return $this->create([
            'student_id' => $studentId,
            'course_id' => $courseId,
            'lesson_id' => $lessonId,
            'status' => $status,
            'watch_percent' => $watchPercent,
            'started_at' => $now,
            'completed_at' => $status === 'completed' ? $now : null,
            'updated_at' => $now,
        ]);
    }

    public function allForStudentCourse(int $studentId, int $courseId): array
    {
        $sql = "SELECT lp.*
                FROM {$this->table} lp
                INNER JOIN course_lessons cl ON cl.id = lp.lesson_id
                WHERE lp.student_id = :student_id
                  AND cl.course_id = :course_id";

        return $this->query($sql, [
            'student_id' => $studentId,
            'course_id' => $courseId,
        ])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countCompletedRequiredForCourse(int $studentId, int $courseId): int
    {
        $sql = "SELECT COUNT(*)
                FROM {$this->table} lp
                INNER JOIN course_lessons cl ON cl.id = lp.lesson_id
                WHERE lp.student_id = :student_id
                  AND cl.course_id = :course_id
                  AND cl.status = 'published'
                  AND cl.is_required = 1
                  AND lp.status = 'completed'";

        return (int)$this->query($sql, [
            'student_id' => $studentId,
            'course_id' => $courseId,
        ])->fetchColumn();
    }

    public function recentForStudent(int $studentId, int $limit = 8): array
    {
        $limit = max(1, min(50, $limit));
        $sql = "SELECT lp.*, cl.title AS lesson_title, cl.lesson_type,
                       c.title AS course_title, c.slug AS course_slug
                FROM {$this->table} lp
                INNER JOIN course_lessons cl ON cl.id = lp.lesson_id
                INNER JOIN courses c ON c.id = cl.course_id
                WHERE lp.student_id = :student_id
                ORDER BY lp.updated_at DESC
                LIMIT {$limit}";

        return $this->query($sql, ['student_id' => $studentId])->fetchAll(PDO::FETCH_ASSOC);
    }
}
