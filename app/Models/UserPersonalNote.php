<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class UserPersonalNote extends Model
{
    protected string $table = 'user_personal_notes';

    public function createNote(int $userId, ?int $lessonId, string $content): int
    {
        // Use MySQL NOW() for timestamp; bind lesson_id as null when absent
        $sql = "INSERT INTO {$this->table} (user_id, lesson_id, content, created_at) VALUES (:user_id, :lesson_id, :content, NOW())";
        $this->query($sql, [
            'user_id' => $userId,
            'lesson_id' => $lessonId !== null ? $lessonId : null,
            'content' => $content,
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function updateNote(int $id, string $content): bool
    {
        $sql = "UPDATE {$this->table} SET content = :content, updated_at = NOW() WHERE id = :id";
        $stmt = $this->query($sql, ['content' => $content, 'id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function findByUserLesson(int $userId, ?int $lessonId): ?array
    {
        // Use MySQL null-safe comparison operator (<=>) so we can bind :lesson_id once
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id AND lesson_id <=> :lesson_id ORDER BY created_at DESC LIMIT 1";
        $stmt = $this->query($sql, ['user_id' => $userId, 'lesson_id' => $lessonId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function allForUser(int $userId): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->query($sql, ['user_id' => $userId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
