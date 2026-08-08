<?php

namespace App\Models;

use App\Core\Model;

class LessonResource extends Model
{
    protected string $table = 'lesson_resources';
    protected string $primaryKey = 'id';
    protected array $fillable = ['lesson_id', 'instructor_id', 'title', 'description', 'resource_type', 'file_path', 'file_name', 'file_size', 'mime_type', 'url', 'sort_order'];
    protected array $casts = [
        'lesson_id' => 'int',
        'instructor_id' => 'int',
        'file_size' => 'int',
        'sort_order' => 'int',
    ];

    /**
     * Get all resources for a specific lesson
     */
    public function forLesson(int $lessonId): array
    {
        $stmt = $this->query(
            "SELECT * FROM {$this->table}
             WHERE lesson_id = :lesson_id
             ORDER BY sort_order ASC, created_at DESC",
            ['lesson_id' => $lessonId]
        );

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get file resources for a lesson
     */
    public function filesForLesson(int $lessonId): array
    {
        $stmt = $this->query(
            "SELECT * FROM {$this->table}
             WHERE lesson_id = :lesson_id AND resource_type = 'file'
             ORDER BY sort_order ASC",
            ['lesson_id' => $lessonId]
        );

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get URL resources for a lesson
     */
    public function urlsForLesson(int $lessonId): array
    {
        $stmt = $this->query(
            "SELECT * FROM {$this->table}
             WHERE lesson_id = :lesson_id AND resource_type = 'url'
             ORDER BY sort_order ASC",
            ['lesson_id' => $lessonId]
        );

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Create a new file resource
     */
    public function createFileResource(
        int $lessonId,
        int $instructorId,
        string $title,
        string $filePath,
        string $fileName,
        int $fileSize,
        string $mimeType,
        ?string $description = null
    ): bool {
        return $this->create([
            'lesson_id' => $lessonId,
            'instructor_id' => $instructorId,
            'title' => $title,
            'description' => $description,
            'resource_type' => 'file',
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Create a new URL resource
     */
    public function createUrlResource(
        int $lessonId,
        int $instructorId,
        string $title,
        string $url,
        ?string $description = null
    ): bool {
        return $this->create([
            'lesson_id' => $lessonId,
            'instructor_id' => $instructorId,
            'title' => $title,
            'description' => $description,
            'resource_type' => 'url',
            'url' => $url,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Update a resource
     */
    public function updateResource(int $id, string $title, ?string $description = null): bool
    {
        return $this->update($id, [
            'title' => $title,
            'description' => $description,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Delete a resource
     */
    public function deleteResource(int $id): bool
    {
        return $this->delete($id);
    }

    /**
     * Format file size for display
     */
    public static function formatFileSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Get file icon based on mime type
     */
    public static function getFileIcon(string $mimeType): string
    {
        return match (true) {
            strpos($mimeType, 'pdf') !== false => 'bi-file-pdf-fill',
            strpos($mimeType, 'word') !== false => 'bi-file-word-fill',
            strpos($mimeType, 'spreadsheet') !== false || strpos($mimeType, 'excel') !== false => 'bi-file-earmark-spreadsheet-fill',
            strpos($mimeType, 'powerpoint') !== false || strpos($mimeType, 'presentation') !== false => 'bi-file-ppt-fill',
            strpos($mimeType, 'image') !== false => 'bi-image-fill',
            strpos($mimeType, 'text') !== false => 'bi-file-text-fill',
            strpos($mimeType, 'video') !== false => 'bi-file-earmark-play-fill',
            strpos($mimeType, 'audio') !== false => 'bi-file-earmark-music-fill',
            strpos($mimeType, 'zip') !== false || strpos($mimeType, 'rar') !== false => 'bi-file-earmark-zip-fill',
            default => 'bi-file-earmark-fill',
        };
    }
}
