<?php

namespace App\Models;

use App\Core\Model;

class LessonNote extends Model
{
    protected string $table = 'lesson_notes';
    protected string $primaryKey = 'id';
    protected array $fillable = ['lesson_id', 'instructor_id', 'title', 'content', 'sort_order', 'is_pinned'];
    protected array $casts = [
        'lesson_id' => 'int',
        'instructor_id' => 'int',
        'is_pinned' => 'bool',
        'sort_order' => 'int',
    ];

    /**
     * Get all notes for a specific lesson
     */
    public function forLesson(int $lessonId): array
    {
        $stmt = $this->query(
            "SELECT * FROM {$this->table}
             WHERE lesson_id = :lesson_id
             ORDER BY is_pinned DESC, sort_order ASC, created_at DESC",
            ['lesson_id' => $lessonId]
        );

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get pinned notes for a lesson
     */
    public function pinnedForLesson(int $lessonId): array
    {
        $stmt = $this->query(
            "SELECT * FROM {$this->table}
             WHERE lesson_id = :lesson_id AND is_pinned = 1
             ORDER BY sort_order ASC",
            ['lesson_id' => $lessonId]
        );

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Create a new note
     */
    public function createNote(int $lessonId, int $instructorId, string $title, string $content): bool
    {
        return $this->create([
            'lesson_id' => $lessonId,
            'instructor_id' => $instructorId,
            'title' => $title,
            'content' => $content,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Update a note
     */
    public function updateNote(int $id, string $title, string $content): bool
    {
        return $this->update($id, [
            'title' => $title,
            'content' => $content,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Pin/unpin a note
     */
    public function togglePin(int $id): bool
    {
        $note = $this->find($id);
        if (!$note) {
            return false;
        }

        return $this->update($id, [
            'is_pinned' => ($note['is_pinned'] ? 0 : 1),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Delete a note
     */
    public function deleteNote(int $id): bool
    {
        return $this->delete($id);
    }
}
