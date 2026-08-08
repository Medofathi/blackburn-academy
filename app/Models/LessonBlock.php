<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

class LessonBlock extends Model
{
    protected string $table = 'lesson_blocks';

    public function createBlock(int $lessonId, string $type, ?string $title, ?string $content, array $settings = [], ?string $videoUrl = null, ?string $filePath = null, ?string $image = null, ?string $icon = null, ?string $status = 'draft'): int
    {
        $sortOrder = $this->nextSortOrder($lessonId);
        $sql = "INSERT INTO {$this->table} (lesson_id, type, title, content, video_url, file_path, image, icon, settings, sort_order, status, created_at) VALUES (:lesson_id, :type, :title, :content, :video_url, :file_path, :image, :icon, :settings, :sort_order, :status, NOW())";
        $params = [
            'lesson_id' => $lessonId,
            'type' => $type,
            'title' => $title,
            'content' => $content,
            'video_url' => $videoUrl,
            'file_path' => $filePath,
            'image' => $image,
            'icon' => $icon,
            'settings' => !empty($settings) ? json_encode($settings) : null,
            'sort_order' => $sortOrder,
            'status' => $status ?? 'draft',
        ];

        $this->query($sql, $params);

        return (int)$this->db->lastInsertId();
    }

    public function nextSortOrder(int $lessonId): int
    {
        $sql = "SELECT COALESCE(MAX(sort_order), 0) + 1 FROM {$this->table} WHERE lesson_id = :lesson_id";
        return (int)$this->query($sql, ['lesson_id' => $lessonId])->fetchColumn();
    }

    public function updateBlock(int $id, array $data): bool
    {
        $fields = [];
        $params = [];
        foreach ($data as $k => $v) {
            $fields[] = "{$k} = :{$k}";
            $params[$k] = $v;
        }
        $params['id'] = $id;

        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = :id";
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount() > 0;
    }

    public function deleteBlock(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && !empty($row['settings'])) {
            $row['settings'] = json_decode($row['settings'], true);
        }
        return $row ?: null;
    }

    public function forLesson(int $lessonId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE lesson_id = :lesson_id ORDER BY sort_order ASC, id ASC");
        $stmt->execute(['lesson_id' => $lessonId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$r) {
            $r['settings'] = !empty($r['settings']) ? json_decode($r['settings'], true) : [];
        }
        unset($r);
        return $rows;
    }

    public function publishedForLesson(int $lessonId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table}
             WHERE lesson_id = :lesson_id AND status = 'published' AND deleted_at IS NULL
             ORDER BY sort_order ASC, id ASC"
        );
        $stmt->execute(['lesson_id' => $lessonId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$row) {
            $row['settings'] = !empty($row['settings']) ? json_decode($row['settings'], true) : [];
        }
        unset($row);

        return $rows;
    }

    public function reorder(array $orderedIds): bool
    {
        $normalized = array_values(array_unique(array_filter(array_map('intval', $orderedIds), fn(int $id): bool => $id > 0)));
        if ($normalized === []) {
            return false;
        }

        $i = 1;
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("UPDATE {$this->table} SET sort_order = :sort_order WHERE id = :id");
            foreach ($normalized as $id) {
                $stmt->execute(['sort_order' => $i++, 'id' => $id]);
            }
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function reorderForLesson(int $lessonId, array $orderedIds): bool
    {
        $normalized = array_values(array_unique(array_filter(array_map('intval', $orderedIds), fn(int $id): bool => $id > 0)));
        $existing = $this->query(
            "SELECT id FROM {$this->table} WHERE lesson_id = :lesson_id ORDER BY sort_order ASC, id ASC",
            ['lesson_id' => $lessonId]
        )->fetchAll(PDO::FETCH_COLUMN);
        $existing = array_map('intval', $existing);

        $submittedSorted = $normalized;
        $existingSorted = $existing;
        sort($submittedSorted);
        sort($existingSorted);
        if ($submittedSorted !== $existingSorted) {
            return false;
        }

        $this->db->beginTransaction();
        try {
            $statement = $this->db->prepare(
                "UPDATE {$this->table}
                 SET sort_order = :sort_order, updated_at = NOW()
                 WHERE id = :id AND lesson_id = :lesson_id"
            );
            foreach ($normalized as $index => $id) {
                $statement->execute([
                    'sort_order' => $index + 1,
                    'id' => $id,
                    'lesson_id' => $lessonId,
                ]);
            }
            $this->db->commit();
            return true;
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    public function duplicate(int $id): ?int
    {
        $orig = $this->find($id);
        if (!$orig) return null;

        $this->db->beginTransaction();
        try {
            $shift = $this->db->prepare("UPDATE {$this->table} SET sort_order = sort_order + 1 WHERE lesson_id = :lesson_id AND sort_order > :sort_order");
            $shift->execute([
                'lesson_id' => $orig['lesson_id'],
                'sort_order' => $orig['sort_order'] ?? 0,
            ]);

            $sql = "INSERT INTO {$this->table} (lesson_id, type, title, content, video_url, file_path, image, icon, settings, sort_order, status, created_at) VALUES (:lesson_id, :type, :title, :content, :video_url, :file_path, :image, :icon, :settings, :sort_order, :status, NOW())";
            $params = [
                'lesson_id' => $orig['lesson_id'],
                'type' => $orig['type'],
                'title' => $orig['title'],
                'content' => $orig['content'],
                'video_url' => $orig['video_url'] ?? null,
                'file_path' => $orig['file_path'] ?? null,
                'image' => $orig['image'] ?? null,
                'icon' => $orig['icon'] ?? null,
                'settings' => !empty($orig['settings']) ? json_encode($orig['settings']) : null,
                'sort_order' => ($orig['sort_order'] ?? 0) + 1,
                'status' => $orig['status'] ?? 'draft',
            ];
            $this->query($sql, $params);

            $newId = (int)$this->db->lastInsertId();
            $this->db->commit();
            return $newId;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            return null;
        }
    }
}
