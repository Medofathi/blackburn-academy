<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class CourseSection extends Model
{
    protected string $table = 'course_sections';

    protected string $primaryKey = 'id';

    public function allForCourse(int $courseId): array
    {
        $sql = "
            SELECT *
            FROM {$this->table}
            WHERE course_id = :course_id
            ORDER BY sort_order ASC, id ASC
        ";

        return $this->query($sql, ['course_id' => $courseId])->fetchAll();
    }

    public function findById(int $id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        return $this->query($sql, ['id' => $id])->fetch();
    }

    public function createSection(array $data): bool
    {
        if (!isset($data['sort_order']) && isset($data['course_id'])) {
            $data['sort_order'] = $this->nextSortOrder((int)$data['course_id']);
        }
        return $this->create($data);
    }

    public function nextSortOrder(int $courseId): int
    {
        $sql = "SELECT COALESCE(MAX(sort_order), 0) + 1 FROM {$this->table} WHERE course_id = :course_id";
        return (int)$this->query($sql, ['course_id' => $courseId])->fetchColumn();
    }

    public function updateSection(int $id, array $data): bool
    {
        return $this->update($id, $data);
    }

    public function deleteSection(int $id): bool
    {
        return $this->delete($id);
    }

    public function reorder(array $order): bool
    {
        $db = $this->db;
        $db->beginTransaction();

        try {
            $stmt = $db->prepare("UPDATE {$this->table} SET sort_order = :sort_order WHERE id = :id");
            foreach ($order as $position => $sectionId) {
                $stmt->execute(['sort_order' => (int)$position, 'id' => (int)$sectionId]);
            }
            $db->commit();
            return true;
        } catch (\Throwable $e) {
            $db->rollBack();
            return false;
        }
    }
}
