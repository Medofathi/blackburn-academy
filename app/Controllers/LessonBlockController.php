<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Middleware\InstructorMiddleware;
use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\LessonBlock;
use App\Services\ActivityTableService;
use InvalidArgumentException;

class LessonBlockController extends Controller
{
    private const BLOCK_TYPES = [
        'introduction', 'content', 'video', 'image', 'gallery', 'audio', 'pdf', 'download',
        'tip', 'warning', 'quote', 'accordion', 'table', 'code', 'reflection', 'activity',
        'activity_table', 'case_study', 'discussion', 'summary', 'next_lesson',
    ];

    protected LessonBlock $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new LessonBlock();
    }

    public function list(): void
    {
        $lessonId = (int)$this->request->routeParam('lesson_id');
        $lesson = $this->authorizeLesson($lessonId);
        if (!$lesson) {
            return;
        }

        $blocks = $this->model->forLesson($lessonId);
        $this->json(['success' => true, 'blocks' => $blocks]);
    }

    public function create(): void
    {
        $lessonId = (int)$this->request->routeParam('lesson_id');
        if (!$this->authorizeLesson($lessonId) || !$this->verifyCsrf()) {
            return;
        }

        $post = $this->request->all();
        $type = trim((string)($post['type'] ?? 'content'));
        if (!in_array($type, self::BLOCK_TYPES, true)) {
            $this->json(['success' => false, 'message' => 'Unsupported block type.'], 422);
            return;
        }

        try {
            $settings = $this->settingsFromRequest($post['settings'] ?? [], $type);
        } catch (InvalidArgumentException $exception) {
            $this->json(['success' => false, 'message' => $exception->getMessage()], 422);
            return;
        }

        $title = trim((string)($post['title'] ?? ''));
        $content = trim((string)($post['content'] ?? ''));
        if ($title === '' && $content === '') {
            $this->json(['success' => false, 'message' => 'Title or content is required.'], 422);
            return;
        }

        $status = in_array($post['status'] ?? 'draft', ['draft', 'published'], true)
            ? (string)$post['status']
            : 'draft';

        $id = $this->model->createBlock(
            $lessonId,
            $type,
            $title !== '' ? $title : null,
            $content !== '' ? $content : null,
            $settings,
            $this->nullableString($post['video_url'] ?? null),
            $this->nullableString($post['file_path'] ?? null),
            $this->nullableString($post['image'] ?? null),
            $this->nullableString($post['icon'] ?? null),
            $status
        );

        $this->json(['success' => true, 'block' => $this->model->find($id)]);
    }

    public function show(): void
    {
        $id = (int)$this->request->routeParam('id');
        $block = $this->authorizeBlock($id);
        if (!$block) {
            return;
        }

        $this->json(['success' => true, 'block' => $block]);
    }

    public function update(): void
    {
        $id = (int)$this->request->routeParam('id');
        $block = $this->authorizeBlock($id);
        if (!$block || !$this->verifyCsrf()) {
            return;
        }

        $post = $this->request->all();
        $type = isset($post['type']) ? trim((string)$post['type']) : (string)$block['type'];
        if (!in_array($type, self::BLOCK_TYPES, true)) {
            $this->json(['success' => false, 'message' => 'Unsupported block type.'], 422);
            return;
        }

        try {
            $settings = $this->settingsFromRequest($post['settings'] ?? ($block['settings'] ?? []), $type);
        } catch (InvalidArgumentException $exception) {
            $this->json(['success' => false, 'message' => $exception->getMessage()], 422);
            return;
        }

        $data = ['type' => $type, 'settings' => json_encode($settings, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)];
        if (array_key_exists('title', $post)) {
            $data['title'] = trim((string)$post['title']) ?: null;
        }
        if (array_key_exists('content', $post)) {
            $data['content'] = trim((string)$post['content']) ?: null;
        }
        if (array_key_exists('status', $post)) {
            $data['status'] = in_array($post['status'], ['draft', 'published'], true) ? $post['status'] : 'draft';
        }
        foreach (['video_url', 'file_path', 'image', 'icon'] as $field) {
            if (array_key_exists($field, $post)) {
                $data[$field] = $this->nullableString($post[$field]);
            }
        }

        $this->model->updateBlock($id, $data);
        $this->json(['success' => true, 'block' => $this->model->find($id)]);
    }

    public function delete(): void
    {
        $id = (int)$this->request->routeParam('id');
        if (!$this->authorizeBlock($id) || !$this->verifyCsrf()) {
            return;
        }

        $this->json(['success' => $this->model->deleteBlock($id)]);
    }

    public function reorder(): void
    {
        $lessonId = (int)$this->request->routeParam('lesson_id');
        if (!$this->authorizeLesson($lessonId) || !$this->verifyCsrf()) {
            return;
        }

        $ordered = $this->request->post('ordered') ?? [];
        if (!is_array($ordered)) {
            $this->json(['success' => false, 'message' => 'Invalid block order.'], 422);
            return;
        }

        $this->json(['success' => $this->model->reorderForLesson($lessonId, $ordered)]);
    }

    public function duplicate(): void
    {
        $id = (int)$this->request->routeParam('id');
        if (!$this->authorizeBlock($id) || !$this->verifyCsrf()) {
            return;
        }

        $newId = $this->model->duplicate($id);
        if (!$newId) {
            $this->json(['success' => false, 'message' => 'Unable to duplicate the block.'], 500);
            return;
        }

        $this->json(['success' => true, 'block' => $this->model->find($newId)]);
    }

    private function authorizeLesson(int $lessonId): ?array
    {
        InstructorMiddleware::handle();

        $lesson = $lessonId > 0 ? (new CourseLesson())->findById($lessonId) : null;
        if (!$lesson) {
            $this->json(['success' => false, 'message' => 'Lesson not found.'], 404);
            return null;
        }

        $course = (new Course())->find((int)$lesson['course_id']);
        if (!$course || (!Auth::isAdmin() && (int)$course['instructor_id'] !== (int)Auth::id())) {
            $this->json(['success' => false, 'message' => 'Access denied.'], 403);
            return null;
        }

        return $lesson;
    }

    private function authorizeBlock(int $blockId): ?array
    {
        InstructorMiddleware::handle();

        $block = $blockId > 0 ? $this->model->find($blockId) : null;
        if (!$block) {
            $this->json(['success' => false, 'message' => 'Block not found.'], 404);
            return null;
        }

        if (!$this->authorizeLesson((int)$block['lesson_id'])) {
            return null;
        }

        return $block;
    }

    private function verifyCsrf(): bool
    {
        $token = trim((string)($this->request->post('_csrf') ?? ''));
        if (!Session::verifyCsrf($token)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token.'], 400);
            return false;
        }

        return true;
    }

    private function settingsFromRequest(mixed $settings, string $type): array
    {
        if (is_string($settings) && trim($settings) !== '') {
            $decoded = json_decode($settings, true);
            if (!is_array($decoded)) {
                throw new InvalidArgumentException('Settings must be valid JSON.');
            }
            $settings = $decoded;
        }
        if (!is_array($settings)) {
            $settings = [];
        }

        return $type === 'activity_table'
            ? (new ActivityTableService())->normalizeSettings($settings, true)
            : $settings;
    }

    private function nullableString(mixed $value): ?string
    {
        $value = trim((string)($value ?? ''));
        return $value !== '' ? $value : null;
    }
}
