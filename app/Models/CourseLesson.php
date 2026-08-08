<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

class CourseLesson extends Model
{
    protected string $table = 'course_lessons';
    protected string $primaryKey = 'id';

    public function allForCourse(int $courseId): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE course_id = :course_id
                ORDER BY sort_order ASC, id ASC";
        return $this->query($sql, ['course_id' => $courseId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function publishedForCourse(int $courseId): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE course_id = :course_id AND status = 'published'
                ORDER BY sort_order ASC, id ASC";
        return $this->query($sql, ['course_id' => $courseId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function requiredPublishedForCourse(int $courseId): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE course_id = :course_id
                  AND status = 'published'
                  AND is_required = 1
                ORDER BY sort_order ASC, id ASC";
        return $this->query($sql, ['course_id' => $courseId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countRequiredPublished(int $courseId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}
                WHERE course_id = :course_id
                  AND status = 'published'
                  AND is_required = 1";
        return (int)$this->query($sql, ['course_id' => $courseId])->fetchColumn();
    }

    public function quizzesForCourse(int $courseId): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE course_id = :course_id
                  AND lesson_type = 'quiz'
                  AND status = 'published'
                ORDER BY sort_order ASC, id ASC";
        return $this->query($sql, ['course_id' => $courseId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function allForSection(int $sectionId): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE section_id = :section_id
                ORDER BY sort_order ASC, id ASC";
        return $this->query($sql, ['section_id' => $sectionId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function firstForCourse(int $courseId): ?array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE course_id = :course_id
                ORDER BY sort_order ASC, id ASC LIMIT 1";
        $row = $this->query($sql, ['course_id' => $courseId])->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function firstPublishedForCourse(int $courseId): ?array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE course_id = :course_id AND status = 'published'
                ORDER BY sort_order ASC, id ASC LIMIT 1";
        $row = $this->query($sql, ['course_id' => $courseId])->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function nextIncompleteForStudent(int $studentId, int $courseId): ?array
    {
        $sql = "SELECT cl.*
                FROM {$this->table} cl
                LEFT JOIN lesson_progress lp
                  ON lp.lesson_id = cl.id
                 AND lp.student_id = :student_id
                 AND lp.status = 'completed'
                WHERE cl.course_id = :course_id
                  AND cl.status = 'published'
                  AND cl.is_required = 1
                  AND lp.id IS NULL
                ORDER BY cl.sort_order ASC, cl.id ASC
                LIMIT 1";
        $row = $this->query($sql, [
            'student_id' => $studentId,
            'course_id' => $courseId,
        ])->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $row = $this->query($sql, ['id' => $id])->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findBySlug(int $courseId, string $slug): ?array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE course_id = :course_id AND slug = :slug LIMIT 1";
        $row = $this->query($sql, [
            'course_id' => $courseId,
            'slug' => $slug,
        ])->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findQuizForSection(int $sectionId): ?array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE section_id = :section_id AND lesson_type = 'quiz'
                ORDER BY sort_order ASC, id ASC LIMIT 1";
        $row = $this->query($sql, ['section_id' => $sectionId])->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function createLesson(array $data): bool
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);

        try {
            $result = $stmt->execute($data);
        } catch (\Throwable $exception) {
            $this->logCreateFailure(
                $sql,
                $data,
                null,
                $exception->getMessage(),
                $exception->getFile(),
                $exception->getLine(),
                $exception->getTraceAsString()
            );
            return false;
        }

        if ($result === false) {
            $this->logCreateFailure($sql, $data, $stmt->errorInfo());
        }

        return $result;
    }

    private function logCreateFailure(
        string $sql,
        array $data,
        ?array $errorInfo = null,
        ?string $message = null,
        ?string $file = null,
        ?int $line = null,
        ?string $trace = null
    ): void {
        $logDir = \BASE_PATH . '/storage/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $entry = [
            'timestamp' => date('c'),
            'phase' => 'database_error',
            'sql' => $sql,
            'data' => $data,
            'error_info' => $errorInfo,
            'message' => $message,
            'file' => $file,
            'line' => $line,
            'trace' => $trace,
        ];

        file_put_contents(
            $logDir . '/lesson_create_debug.log',
            json_encode($entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR) . PHP_EOL,
            FILE_APPEND
        );
    }

    public function updateLesson(int $id, array $data): bool
    {
        return $this->update($id, $data);
    }

    public function deleteLesson(int $id): bool
    {
        return $this->delete($id);
    }

    public function reorder(array $order): bool
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare("UPDATE {$this->table} SET sort_order = :sort_order WHERE id = :id");
            foreach ($order as $position => $lessonId) {
                $stmt->execute([
                    'sort_order' => (int)$position,
                    'id' => (int)$lessonId,
                ]);
            }
            $this->db->commit();
            return true;
        } catch (\Throwable) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    public function reorderForSections(array $sectionOrders): bool
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                "UPDATE {$this->table}
                 SET sort_order = :sort_order, section_id = :section_id
                 WHERE id = :id"
            );

            foreach ($sectionOrders as $sectionId => $lessonIds) {
                $normalizedSectionId = null;
                if ($sectionId !== null && $sectionId !== '' && $sectionId !== 'null') {
                    $normalizedSectionId = (int)$sectionId;
                }

                foreach ($lessonIds as $position => $lessonId) {
                    $stmt->execute([
                        'sort_order' => (int)$position + 1,
                        'section_id' => $normalizedSectionId,
                        'id' => (int)$lessonId,
                    ]);
                }
            }

            $this->db->commit();
            return true;
        } catch (\Throwable) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }
}
