<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CourseLesson;
use App\Models\CourseSection;

class CurriculumService
{
    private CourseSection $sectionModel;
    private CourseLesson $lessonModel;

    public function __construct()
    {
        $this->sectionModel = new CourseSection();
        $this->lessonModel  = new CourseLesson();
    }

    public function createModule(int $courseId, string $title, ?string $description = null): ?array
    {
        $data = [
            'course_id'   => $courseId,
            'title'       => $title,
            'description' => $description ?: null,
        ];

        if (!$this->sectionModel->createSection($data)) {
            return null;
        }

        $id = (int)$this->sectionModel->getLastInsertId();
        return $this->sectionModel->findById($id);
    }

    public function createLesson(int $courseId, array $data): ?array
    {
        if (!isset($data['status']) || !in_array($data['status'], ['draft', 'published'], true)) {
            $data['status'] = 'draft';
        }

        if (!isset($data['section_id']) || (int)$data['section_id'] === 0) {
            $data['section_id'] = null;
        }

        if (!$this->lessonModel->createLesson($data)) {
            return null;
        }

        $id = (int)$this->lessonModel->getLastInsertId();
        return $this->lessonModel->findById($id);
    }

    public function deleteModule(int $id): bool
    {
        return $this->sectionModel->deleteSection($id);
    }

    public function deleteLesson(int $id): bool
    {
        return $this->lessonModel->deleteLesson($id);
    }

    public function reorderModules(array $order): bool
    {
        return $this->sectionModel->reorder($order);
    }

    public function reorderLessons(array $sectionOrders): bool
    {
        return $this->lessonModel->reorderForSections($sectionOrders);
    }
}
