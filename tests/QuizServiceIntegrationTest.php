<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/autoload.php';

use App\Core\Database;
use App\Models\CourseLesson;
use App\Services\QuizService;

$pdo = Database::getInstance()->getConnection();
$failures = [];
$pdo->beginTransaction();

try {
    $questions = [
        [
            'question' => 'Which answer is correct for question one?',
            'options' => ['a' => 'Correct one', 'b' => 'Incorrect one'],
            'correct' => 'a',
            'explanation' => 'Option A is the configured correct answer.',
        ],
        [
            'question' => 'Which answer is correct for question two?',
            'options' => ['a' => 'Incorrect two', 'b' => 'Correct two'],
            'correct' => 'b',
            'explanation' => 'Option B is the configured correct answer.',
        ],
    ];

    $lessonModel = new CourseLesson();
    $created = $lessonModel->createLesson([
        'course_id' => 21,
        'section_id' => null,
        'title' => 'Automated Quiz Integration Test',
        'slug' => 'automated-quiz-integration-test',
        'description' => 'Temporary transaction-isolated test quiz.',
        'lesson_type' => 'quiz',
        'content' => json_encode($questions, JSON_UNESCAPED_SLASHES),
        'duration' => '0m',
        'is_preview' => 0,
        'status' => 'published',
        'sort_order' => 999,
        'completion_type' => 'quiz',
        'quiz_pass_mark' => 80,
        'quiz_max_attempts' => 1,
        'quiz_show_feedback' => 1,
        'quiz_randomize' => 0,
        'is_required' => 1,
    ]);

    if (!$created) {
        throw new RuntimeException('Could not create the temporary quiz lesson.');
    }

    $lessonId = (int)$lessonModel->getLastInsertId();
    $service = new QuizService();
    $result = $service->submit(3, $lessonId, [0 => 'a', 1 => 'b']);

    if ($result['score'] !== 100 || !$result['passed']) {
        $failures[] = 'Expected a 100% passing result.';
    }
    if ($result['correct_answers'] !== 2 || $result['total_questions'] !== 2) {
        $failures[] = 'Correct and total question counts were not stored correctly.';
    }
    if (count($result['results']) !== 2 || empty($result['results'][0]['explanation'])) {
        $failures[] = 'Detailed answer feedback was not generated.';
    }
    if ($result['attempt_count'] !== 1 || $result['remaining_attempts'] !== 0) {
        $failures[] = 'Attempt count or remaining-attempt calculation is incorrect.';
    }

    $blocked = false;
    try {
        $service->submit(3, $lessonId, [0 => 'a', 1 => 'b']);
    } catch (RuntimeException $exception) {
        $blocked = str_contains($exception->getMessage(), 'all available attempts');
    }

    if (!$blocked) {
        $failures[] = 'A second submission was not blocked after the attempt limit.';
    }
} catch (Throwable $exception) {
    $failures[] = $exception::class . ': ' . $exception->getMessage();
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}

if ($failures !== []) {
    fwrite(STDERR, "Quiz integration test failed:\n- " . implode("\n- ", $failures) . "\n");
    exit(1);
}

echo "Quiz integration test passed.\n";
