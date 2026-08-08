<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use JsonException;
use PDO;

class LessonActivityResponse extends Model
{
    protected string $table = 'lesson_activity_responses';

    public function findForStudentBlock(int $studentId, int $blockId): ?array
    {
        $row = $this->query(
            "SELECT * FROM {$this->table}
             WHERE student_id = :student_id AND block_id = :block_id
             LIMIT 1",
            [
                'student_id' => $studentId,
                'block_id' => $blockId,
            ]
        )->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->decodeRow($row) : null;
    }

    public function allForStudentLesson(int $studentId, int $lessonId): array
    {
        $rows = $this->query(
            "SELECT * FROM {$this->table}
             WHERE student_id = :student_id AND lesson_id = :lesson_id
             ORDER BY updated_at DESC, id DESC",
            [
                'student_id' => $studentId,
                'lesson_id' => $lessonId,
            ]
        )->fetchAll(PDO::FETCH_ASSOC);

        $responses = [];
        foreach ($rows as $row) {
            $decoded = $this->decodeRow($row);
            $responses[(int)$decoded['block_id']] = $decoded;
        }

        return $responses;
    }

    /**
     * @throws JsonException
     */
    public function upsert(
        int $studentId,
        int $lessonId,
        int $blockId,
        array $responses,
        int $completionPercent,
        bool $isComplete
    ): array {
        $encoded = json_encode(
            $responses,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );

        $this->query(
            "INSERT INTO {$this->table}
                (block_id, lesson_id, student_id, responses, completion_percent, is_complete, submitted_at, created_at, updated_at)
             VALUES
                (:block_id, :lesson_id, :student_id, :responses, :completion_percent, :is_complete,
                 CASE WHEN :submitted_complete = 1 THEN CURRENT_TIMESTAMP ELSE NULL END,
                 CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
             ON DUPLICATE KEY UPDATE
                lesson_id = VALUES(lesson_id),
                responses = VALUES(responses),
                completion_percent = VALUES(completion_percent),
                is_complete = VALUES(is_complete),
                submitted_at = CASE
                    WHEN submitted_at IS NULL AND VALUES(is_complete) = 1 THEN CURRENT_TIMESTAMP
                    ELSE submitted_at
                END,
                updated_at = CURRENT_TIMESTAMP",
            [
                'block_id' => $blockId,
                'lesson_id' => $lessonId,
                'student_id' => $studentId,
                'responses' => $encoded,
                'completion_percent' => max(0, min(100, $completionPercent)),
                'is_complete' => $isComplete ? 1 : 0,
                'submitted_complete' => $isComplete ? 1 : 0,
            ]
        );

        return $this->findForStudentBlock($studentId, $blockId) ?? [];
    }

    public function deleteForStudentBlock(int $studentId, int $blockId): bool
    {
        $statement = $this->query(
            "DELETE FROM {$this->table}
             WHERE student_id = :student_id AND block_id = :block_id",
            [
                'student_id' => $studentId,
                'block_id' => $blockId,
            ]
        );

        return $statement->rowCount() > 0;
    }

    public function countForBlock(int $blockId): int
    {
        return (int)$this->query(
            "SELECT COUNT(*) FROM {$this->table} WHERE block_id = :block_id",
            ['block_id' => $blockId]
        )->fetchColumn();
    }

    private function decodeRow(array $row): array
    {
        $decoded = json_decode((string)($row['responses'] ?? '{}'), true);
        $row['responses'] = is_array($decoded) ? $decoded : [];
        $row['completion_percent'] = (int)($row['completion_percent'] ?? 0);
        $row['is_complete'] = (bool)($row['is_complete'] ?? false);

        return $row;
    }
}
