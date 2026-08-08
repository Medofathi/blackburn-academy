<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/autoload.php';

use App\Models\CourseLesson;
use App\Services\ProgressService;
use App\Services\QuizService;

$failures = [];

try {
    $progress = new ProgressService();
    $state = $progress->syncEnrollment(3, 21);

    if (!$state['enrolled']) {
        $failures[] = 'Expected student 3 to be enrolled in course 21.';
    }
    if ($state['total_lessons'] < 1) {
        $failures[] = 'Expected course 21 to contain required lessons.';
    }
    if ($state['percentage'] < 0 || $state['percentage'] > 100) {
        $failures[] = 'Progress percentage is outside the valid range.';
    }

    $quizLesson = (new CourseLesson())->findById(81);
    if (!$quizLesson || ($quizLesson['lesson_type'] ?? '') !== 'quiz') {
        $failures[] = 'Expected lesson 81 to be an existing quiz lesson.';
    } else {
        $summary = (new QuizService())->attemptSummary(3, $quizLesson);
        if ($summary['attempt_count'] < 1) {
            $failures[] = 'Expected existing quiz attempts for student 3 and lesson 81.';
        }
        if (!$summary['passed']) {
            $failures[] = 'Expected the existing attempt history to include a pass.';
        }
    }
} catch (Throwable $exception) {
    $failures[] = $exception::class . ': ' . $exception->getMessage();
}

if ($failures !== []) {
    fwrite(STDERR, "LMS service smoke test failed:\n- " . implode("\n- ", $failures) . "\n");
    exit(1);
}

echo "LMS service smoke test passed.\n";
