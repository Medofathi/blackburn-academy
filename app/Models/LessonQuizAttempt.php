<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

class LessonQuizAttempt extends Model
{
    protected string $table = 'lesson_quiz_attempts';
    protected string $primaryKey = 'id';

    public function createAttempt(array $data): bool
    {
        $data['completed_at'] = $data['completed_at'] ?? date('Y-m-d H:i:s');
        return $this->create($data);
    }

    public function lastAttemptForStudentLesson(int $studentId, int $lessonId): ?array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE student_id = :student_id AND lesson_id = :lesson_id
                ORDER BY created_at DESC, id DESC
                LIMIT 1";
        $row = $this->query($sql, [
            'student_id' => $studentId,
            'lesson_id' => $lessonId,
        ])->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function bestAttemptForStudentLesson(int $studentId, int $lessonId): ?array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE student_id = :student_id AND lesson_id = :lesson_id
                ORDER BY score DESC, created_at ASC, id ASC
                LIMIT 1";
        $row = $this->query($sql, [
            'student_id' => $studentId,
            'lesson_id' => $lessonId,
        ])->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function attemptCount(int $studentId, int $lessonId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}
                WHERE student_id = :student_id AND lesson_id = :lesson_id";
        return (int)$this->query($sql, [
            'student_id' => $studentId,
            'lesson_id' => $lessonId,
        ])->fetchColumn();
    }

    public function hasPassed(int $studentId, int $lessonId): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}
                WHERE student_id = :student_id
                  AND lesson_id = :lesson_id
                  AND passed = 1";
        return (int)$this->query($sql, [
            'student_id' => $studentId,
            'lesson_id' => $lessonId,
        ])->fetchColumn() > 0;
    }

    public function attemptsForStudentLesson(int $studentId, int $lessonId): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE student_id = :student_id AND lesson_id = :lesson_id
                ORDER BY created_at DESC, id DESC";
        return $this->query($sql, [
            'student_id' => $studentId,
            'lesson_id' => $lessonId,
        ])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function averageBestScoreForStudentCourse(int $studentId, int $courseId): float
    {
        $sql = "SELECT COALESCE(AVG(best_score), 0)
                FROM (
                    SELECT MAX(a.score) AS best_score
                    FROM {$this->table} a
                    INNER JOIN course_lessons q ON q.id = a.lesson_id
                    WHERE a.student_id = :student_id
                      AND q.course_id = :course_id
                      AND q.lesson_type = 'quiz'
                    GROUP BY a.lesson_id
                ) best_attempts";

        return round((float)$this->query($sql, [
            'student_id' => $studentId,
            'course_id' => $courseId,
        ])->fetchColumn(), 2);
    }

    public function recentForStudent(int $studentId, int $limit = 8): array
    {
        $limit = max(1, min(50, $limit));
        $sql = "SELECT a.*, q.title AS quiz_title,
                       c.title AS course_title, c.slug AS course_slug
                FROM {$this->table} a
                INNER JOIN course_lessons q ON q.id = a.lesson_id
                INNER JOIN courses c ON c.id = a.course_id
                WHERE a.student_id = :student_id
                ORDER BY a.created_at DESC, a.id DESC
                LIMIT {$limit}";

        return $this->query($sql, ['student_id' => $studentId])->fetchAll(PDO::FETCH_ASSOC);
    }
}
