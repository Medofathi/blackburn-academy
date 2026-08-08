<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CourseLesson;
use App\Models\Enrollment;
use App\Models\LessonActivityResponse;
use App\Models\LessonBlock;
use InvalidArgumentException;
use RuntimeException;

class ActivityTableService
{
    public const MAX_COLUMNS = 8;
    public const MAX_ROWS = 30;
    public const MAX_LABEL_LENGTH = 120;
    public const MAX_SHORT_RESPONSE = 500;
    public const MAX_LONG_RESPONSE = 2000;
    public const MAX_REQUEST_BYTES = 65536;

    private const COLUMN_TYPES = ['text', 'textarea', 'checkbox', 'display'];
    private const BUTTON_STYLES = [
        'primary', 'secondary', 'success', 'info', 'warning', 'danger', 'dark',
        'outline-primary', 'outline-secondary', 'outline-success', 'outline-info',
        'outline-warning', 'outline-danger', 'outline-dark',
    ];

    private LessonBlock $blocks;
    private CourseLesson $lessons;
    private Enrollment $enrollments;
    private LessonActivityResponse $responses;

    public function __construct()
    {
        $this->blocks = new LessonBlock();
        $this->lessons = new CourseLesson();
        $this->enrollments = new Enrollment();
        $this->responses = new LessonActivityResponse();
    }

    public function defaultSettings(): array
    {
        return [
            'version' => 1,
            'seed_key' => '',
            'placement_heading' => '',
            'prompt_header' => 'Question',
            'columns' => [
                [
                    'id' => 'answer',
                    'label' => 'Your answer',
                    'type' => 'textarea',
                    'required' => true,
                    'placeholder' => 'Add your response',
                    'width' => 'md',
                ],
            ],
            'rows' => [
                [
                    'id' => 'item_1',
                    'prompt' => 'Add your first question or checklist item',
                    'help' => '',
                ],
            ],
            'save_button' => [
                'label' => 'Save Activity',
                'style' => 'success',
                'icon' => 'bi-check2-circle',
            ],
            'reset_button' => [
                'enabled' => true,
                'label' => 'Clear Answers',
                'style' => 'outline-secondary',
                'icon' => 'bi-arrow-counterclockwise',
            ],
            'show_completion' => true,
            'success_message' => 'Your activity has been saved.',
        ];
    }

    public function normalizeSettings(array $settings, bool $strict = false): array
    {
        $defaults = $this->defaultSettings();
        $columnsInput = is_array($settings['columns'] ?? null) ? $settings['columns'] : [];
        $rowsInput = is_array($settings['rows'] ?? null) ? $settings['rows'] : [];

        if ($strict && (count($columnsInput) < 1 || count($columnsInput) > self::MAX_COLUMNS)) {
            throw new InvalidArgumentException('An activity table requires between 1 and ' . self::MAX_COLUMNS . ' response columns.');
        }
        if ($strict && (count($rowsInput) < 1 || count($rowsInput) > self::MAX_ROWS)) {
            throw new InvalidArgumentException('An activity table requires between 1 and ' . self::MAX_ROWS . ' rows.');
        }

        if ($columnsInput === []) {
            $columnsInput = $defaults['columns'];
        }
        if ($rowsInput === []) {
            $rowsInput = $defaults['rows'];
        }

        $columns = [];
        $usedColumnIds = [];
        foreach (array_slice($columnsInput, 0, self::MAX_COLUMNS) as $index => $column) {
            if (!is_array($column)) {
                continue;
            }
            $label = $this->cleanText((string)($column['label'] ?? ''), self::MAX_LABEL_LENGTH);
            if ($label === '') {
                $label = 'Column ' . ($index + 1);
            }
            $id = $this->uniqueId((string)($column['id'] ?? $label), 'column_' . ($index + 1), $usedColumnIds);
            $type = in_array($column['type'] ?? '', self::COLUMN_TYPES, true) ? (string)$column['type'] : 'text';
            $width = in_array($column['width'] ?? '', ['sm', 'md', 'lg', 'auto'], true) ? (string)$column['width'] : 'md';

            $columns[] = [
                'id' => $id,
                'label' => $label,
                'type' => $type,
                'required' => $type !== 'display' && $this->toBool($column['required'] ?? false),
                'placeholder' => $this->cleanText((string)($column['placeholder'] ?? ''), 160),
                'width' => $width,
            ];
        }

        $rows = [];
        $usedRowIds = [];
        foreach (array_slice($rowsInput, 0, self::MAX_ROWS) as $index => $row) {
            if (!is_array($row)) {
                continue;
            }
            $prompt = $this->cleanText((string)($row['prompt'] ?? ''), self::MAX_LABEL_LENGTH);
            if ($prompt === '') {
                $prompt = 'Item ' . ($index + 1);
            }
            $id = $this->uniqueId((string)($row['id'] ?? $prompt), 'row_' . ($index + 1), $usedRowIds);
            $rows[] = [
                'id' => $id,
                'prompt' => $prompt,
                'help' => $this->cleanText((string)($row['help'] ?? ''), 240),
            ];
        }

        if ($strict && ($columns === [] || $rows === [])) {
            throw new InvalidArgumentException('The activity table requires at least one valid row and response column.');
        }

        if ($columns === []) {
            $columns = $defaults['columns'];
        }
        if ($rows === []) {
            $rows = $defaults['rows'];
        }

        return [
            'version' => 1,
            'seed_key' => $this->cleanIdentifier((string)($settings['seed_key'] ?? '')),
            'placement_heading' => $this->cleanText((string)($settings['placement_heading'] ?? ''), self::MAX_LABEL_LENGTH),
            'prompt_header' => $this->cleanText((string)($settings['prompt_header'] ?? $defaults['prompt_header']), self::MAX_LABEL_LENGTH) ?: 'Question',
            'columns' => $columns,
            'rows' => $rows,
            'save_button' => $this->normalizeButton(
                is_array($settings['save_button'] ?? null) ? $settings['save_button'] : [],
                $defaults['save_button'],
                false
            ),
            'reset_button' => $this->normalizeButton(
                is_array($settings['reset_button'] ?? null) ? $settings['reset_button'] : [],
                $defaults['reset_button'],
                true
            ),
            'show_completion' => $this->toBool($settings['show_completion'] ?? $defaults['show_completion']),
            'success_message' => $this->cleanText((string)($settings['success_message'] ?? $defaults['success_message']), 200) ?: $defaults['success_message'],
        ];
    }

    public function save(int $studentId, int $blockId, array $rawResponses): array
    {
        $access = $this->requireStudentAccess($studentId, $blockId);
        $settings = $this->normalizeSettings($access['block']['settings'] ?? [], true);
        $responses = $this->sanitizeResponses($settings, $rawResponses);
        [$completionPercent, $isComplete] = $this->completion($settings, $responses);

        $record = $this->responses->upsert(
            $studentId,
            (int)$access['lesson']['id'],
            $blockId,
            $responses,
            $completionPercent,
            $isComplete
        );

        return [
            'record' => $record,
            'responses' => $responses,
            'completion_percent' => $completionPercent,
            'is_complete' => $isComplete,
            'message' => $settings['success_message'],
        ];
    }

    public function reset(int $studentId, int $blockId): bool
    {
        $this->requireStudentAccess($studentId, $blockId);
        return $this->responses->deleteForStudentBlock($studentId, $blockId);
    }

    public function responsesForLesson(int $studentId, int $lessonId): array
    {
        return $this->responses->allForStudentLesson($studentId, $lessonId);
    }

    private function requireStudentAccess(int $studentId, int $blockId): array
    {
        $block = $this->blocks->find($blockId);
        if (!$block || ($block['type'] ?? '') !== 'activity_table' || ($block['status'] ?? '') !== 'published') {
            throw new RuntimeException('This activity is not available.');
        }

        $lessonId = (int)($block['lesson_id'] ?? 0);
        $lesson = $lessonId > 0 ? $this->lessons->findById($lessonId) : null;
        if (!$lesson || ($lesson['status'] ?? '') !== 'published') {
            throw new RuntimeException('This lesson is not available.');
        }

        if (!$this->enrollments->isEnrolled($studentId, (int)$lesson['course_id'])) {
            throw new RuntimeException('You must be enrolled in this course to save the activity.');
        }

        return ['block' => $block, 'lesson' => $lesson];
    }

    private function sanitizeResponses(array $settings, array $rawResponses): array
    {
        $responses = [];
        foreach ($settings['rows'] as $row) {
            foreach ($settings['columns'] as $column) {
                if ($column['type'] === 'display') {
                    continue;
                }

                $key = $row['id'] . ':' . $column['id'];
                $raw = $rawResponses[$key] ?? null;
                if ($column['type'] === 'checkbox') {
                    $responses[$key] = $this->toBool($raw);
                    continue;
                }

                $limit = $column['type'] === 'textarea' ? self::MAX_LONG_RESPONSE : self::MAX_SHORT_RESPONSE;
                $responses[$key] = $this->cleanText((string)($raw ?? ''), $limit, true);
            }
        }

        return $responses;
    }

    private function completion(array $settings, array $responses): array
    {
        $required = 0;
        $completed = 0;

        foreach ($settings['rows'] as $row) {
            foreach ($settings['columns'] as $column) {
                if (empty($column['required']) || $column['type'] === 'display') {
                    continue;
                }

                $required++;
                $key = $row['id'] . ':' . $column['id'];
                $value = $responses[$key] ?? null;
                $isFilled = $column['type'] === 'checkbox'
                    ? $value === true
                    : trim((string)$value) !== '';
                if ($isFilled) {
                    $completed++;
                }
            }
        }

        if ($required === 0) {
            return [100, true];
        }

        $percent = (int)round(($completed / $required) * 100);
        return [$percent, $completed === $required];
    }

    private function normalizeButton(array $button, array $defaults, bool $supportsEnabled): array
    {
        $normalized = [
            'label' => $this->cleanText((string)($button['label'] ?? $defaults['label']), 80) ?: $defaults['label'],
            'style' => in_array($button['style'] ?? '', self::BUTTON_STYLES, true) ? (string)$button['style'] : $defaults['style'],
            'icon' => $this->cleanIcon((string)($button['icon'] ?? $defaults['icon'])),
        ];
        if ($supportsEnabled) {
            $normalized['enabled'] = $this->toBool($button['enabled'] ?? $defaults['enabled']);
        }

        return $normalized;
    }

    private function uniqueId(string $candidate, string $fallback, array &$used): string
    {
        $id = strtolower(trim($candidate));
        $id = preg_replace('/[^a-z0-9_-]+/', '_', $id) ?? '';
        $id = trim($id, '_-');
        if ($id === '') {
            $id = $fallback;
        }
        $id = substr($id, 0, 64);
        $base = $id;
        $suffix = 2;
        while (isset($used[$id])) {
            $id = substr($base, 0, 58) . '_' . $suffix++;
        }
        $used[$id] = true;

        return $id;
    }

    private function cleanText(string $value, int $limit, bool $preserveNewlines = false): string
    {
        $value = str_replace("\0", '', $value);
        $value = strip_tags($value);
        if (!$preserveNewlines) {
            $value = preg_replace('/\s+/u', ' ', $value) ?? $value;
        }
        $value = trim($value);

        return function_exists('mb_substr') ? mb_substr($value, 0, $limit) : substr($value, 0, $limit);
    }

    private function cleanIcon(string $icon): string
    {
        $icon = trim($icon);
        return preg_match('/^bi-[a-z0-9-]+$/', $icon) ? $icon : 'bi-check2-circle';
    }

    private function cleanIdentifier(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9_-]+/', '-', $value) ?? '';
        return trim(substr($value, 0, 80), '-_');
    }

    private function toBool(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        if (is_int($value) || is_float($value)) {
            return (int)$value === 1;
        }
        return in_array(strtolower(trim((string)$value)), ['1', 'true', 'yes', 'on'], true);
    }
}
