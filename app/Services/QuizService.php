<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CourseLesson;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\LessonQuizAttempt;
use InvalidArgumentException;
use RuntimeException;

class QuizService
{
    private CourseLesson $lessons;
    private Enrollment $enrollments;
    private LessonProgress $progress;
    private LessonQuizAttempt $attempts;

    public function __construct()
    {
        $this->lessons = new CourseLesson();
        $this->enrollments = new Enrollment();
        $this->progress = new LessonProgress();
        $this->attempts = new LessonQuizAttempt();
    }

    public function questionsForLesson(array $lesson): array
    {
        $content = trim((string)($lesson['content'] ?? ''));
        if ($content === '') {
            return [];
        }

        $decoded = json_decode($content, true);
        if (!is_array($decoded)) {
            throw new InvalidArgumentException('Quiz content is not valid JSON.');
        }

        if (isset($decoded['questions']) && is_array($decoded['questions'])) {
            $decoded = $decoded['questions'];
        }

        return $this->validateQuestions($decoded);
    }

    public function validateQuestions(array $questions): array
    {
        if ($questions === []) {
            throw new InvalidArgumentException('A quiz must contain at least one question.');
        }

        $normalized = [];
        foreach (array_values($questions) as $index => $question) {
            if (!is_array($question)) {
                throw new InvalidArgumentException('Question ' . ($index + 1) . ' is invalid.');
            }

            $text = trim((string)($question['question'] ?? $question['text'] ?? ''));
            if ($text === '') {
                throw new InvalidArgumentException('Question ' . ($index + 1) . ' has no text.');
            }

            $rawOptions = $question['options'] ?? [];
            if (!is_array($rawOptions)) {
                throw new InvalidArgumentException('Question ' . ($index + 1) . ' has invalid options.');
            }

            $options = [];
            foreach ($rawOptions as $key => $label) {
                $optionKey = strtolower(trim((string)$key));
                $optionLabel = trim((string)$label);
                if ($optionLabel === '') {
                    continue;
                }
                $options[$optionKey] = $optionLabel;
            }

            if (count($options) < 2) {
                throw new InvalidArgumentException('Question ' . ($index + 1) . ' needs at least two answer options.');
            }

            $correct = strtolower(trim((string)($question['correct'] ?? $question['answer'] ?? '')));
            if ($correct === '' || !array_key_exists($correct, $options)) {
                throw new InvalidArgumentException('Question ' . ($index + 1) . ' has a correct answer that does not match an option.');
            }

            $normalized[] = [
                'question' => $text,
                'options' => $options,
                'correct' => $correct,
                'explanation' => trim((string)($question['explanation'] ?? '')),
            ];
        }

        return $normalized;
    }

    public function saveQuiz(int $lessonId, array $questions, array $settings = []): bool
    {
        $lesson = $this->lessons->findById($lessonId);
        if (!$lesson || ($lesson['lesson_type'] ?? '') !== 'quiz') {
            throw new RuntimeException('Quiz lesson not found.');
        }

        $normalized = $this->validateQuestions($questions);
        $passMark = max(1, min(100, (int)($settings['quiz_pass_mark'] ?? 80)));
        $maxAttempts = max(0, min(1000, (int)($settings['quiz_max_attempts'] ?? 0)));

        return $this->lessons->updateLesson($lessonId, [
            'content' => json_encode($normalized, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'completion_type' => 'quiz',
            'quiz_pass_mark' => $passMark,
            'quiz_max_attempts' => $maxAttempts,
            'quiz_show_feedback' => !empty($settings['quiz_show_feedback']) ? 1 : 0,
            'quiz_randomize' => !empty($settings['quiz_randomize']) ? 1 : 0,
            'is_required' => array_key_exists('is_required', $settings) && empty($settings['is_required']) ? 0 : 1,
            'status' => in_array(($settings['status'] ?? $lesson['status']), ['draft', 'published'], true)
                ? ($settings['status'] ?? $lesson['status'])
                : 'published',
        ]);
    }

    public function submit(int $studentId, int $lessonId, array $answers): array
    {
        $lesson = $this->lessons->findById($lessonId);
        if (!$lesson || ($lesson['lesson_type'] ?? '') !== 'quiz' || ($lesson['status'] ?? '') !== 'published') {
            throw new RuntimeException('Quiz not found.');
        }

        $courseId = (int)$lesson['course_id'];
        if (!$this->enrollments->isEnrolled($studentId, $courseId)) {
            throw new RuntimeException('You are not enrolled in this course.');
        }

        if (!$this->moduleIsReady($studentId, $lesson)) {
            throw new RuntimeException('Complete the required module lessons before taking this quiz.');
        }

        $questions = $this->questionsForLesson($lesson);
        if ($questions === []) {
            throw new RuntimeException('This quiz has no questions.');
        }

        $attemptCount = $this->attempts->attemptCount($studentId, $lessonId);
        $maxAttempts = max(0, (int)($lesson['quiz_max_attempts'] ?? 0));
        if ($maxAttempts > 0 && $attemptCount >= $maxAttempts) {
            throw new RuntimeException('You have used all available attempts for this quiz.');
        }

        $correctCount = 0;
        $results = [];
        $submittedAnswers = [];

        foreach ($questions as $index => $question) {
            $submitted = strtolower(trim((string)($answers[$index] ?? '')));
            $expected = (string)$question['correct'];
            $isCorrect = $submitted !== '' && hash_equals($expected, $submitted);

            if ($isCorrect) {
                $correctCount++;
            }

            $submittedAnswers[$index] = $submitted;
            $results[] = [
                'question' => $question['question'],
                'options' => $question['options'],
                'submitted' => $submitted,
                'correct' => $expected,
                'is_correct' => $isCorrect,
                'explanation' => $question['explanation'],
            ];
        }

        $total = count($questions);
        $score = $total > 0 ? (int)round(($correctCount / $total) * 100) : 0;
        $passMark = max(1, min(100, (int)($lesson['quiz_pass_mark'] ?? 80)));
        $passed = $score >= $passMark;
        $completedAt = date('Y-m-d H:i:s');

        $saved = $this->attempts->createAttempt([
            'student_id' => $studentId,
            'course_id' => $courseId,
            'lesson_id' => $lessonId,
            'score' => $score,
            'passed' => $passed ? 1 : 0,
            'correct_answers' => $correctCount,
            'total_questions' => $total,
            'pass_mark' => $passMark,
            'answers' => json_encode($submittedAnswers, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'results' => json_encode($results, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'started_at' => $completedAt,
            'completed_at' => $completedAt,
        ]);

        if (!$saved) {
            throw new RuntimeException('Unable to save your quiz result.');
        }

        if ($passed) {
            $this->progress->upsert([
                'student_id' => $studentId,
                'course_id' => $courseId,
                'lesson_id' => $lessonId,
                'status' => 'completed',
                'watch_percent' => 100,
            ]);
        }

        $courseProgress = (new ProgressService())->syncEnrollment($studentId, $courseId);
        $attempt = $this->attempts->lastAttemptForStudentLesson($studentId, $lessonId);

        return [
            'attempt' => $attempt,
            'score' => $score,
            'passed' => $passed,
            'pass_mark' => $passMark,
            'correct_answers' => $correctCount,
            'total_questions' => $total,
            'results' => $results,
            'attempt_count' => $attemptCount + 1,
            'remaining_attempts' => $maxAttempts > 0 ? max(0, $maxAttempts - ($attemptCount + 1)) : null,
            'course_progress' => $courseProgress,
        ];
    }

    public function attemptSummary(int $studentId, array $lesson): array
    {
        $lessonId = (int)$lesson['id'];
        $count = $this->attempts->attemptCount($studentId, $lessonId);
        $latest = $this->attempts->lastAttemptForStudentLesson($studentId, $lessonId);
        $best = $this->attempts->bestAttemptForStudentLesson($studentId, $lessonId);
        $maxAttempts = max(0, (int)($lesson['quiz_max_attempts'] ?? 0));

        return [
            'attempt_count' => $count,
            'latest' => $latest,
            'best' => $best,
            'passed' => $this->attempts->hasPassed($studentId, $lessonId),
            'pass_mark' => max(1, min(100, (int)($lesson['quiz_pass_mark'] ?? 80))),
            'max_attempts' => $maxAttempts,
            'remaining_attempts' => $maxAttempts > 0 ? max(0, $maxAttempts - $count) : null,
            'can_attempt' => $maxAttempts === 0 || $count < $maxAttempts,
        ];
    }

    public function quizzesForStudent(int $studentId): array
    {
        $items = [];
        foreach ($this->enrollments->coursesForStudentDetailed($studentId) as $course) {
            foreach ($this->lessons->quizzesForCourse((int)$course['id']) as $quiz) {
                $summary = $this->attemptSummary($studentId, $quiz);
                $items[] = array_merge($quiz, $summary, [
                    'course_title' => $course['title'],
                    'course_slug' => $course['slug'],
                    'course_progress' => (float)$course['progress'],
                ]);
            }
        }

        return $items;
    }

    public function gradesForStudent(int $studentId): array
    {
        $grades = [];
        foreach ($this->enrollments->coursesForStudentDetailed($studentId) as $course) {
            $courseId = (int)$course['id'];
            $quizzes = [];
            foreach ($this->lessons->quizzesForCourse($courseId) as $quiz) {
                $quizzes[] = array_merge($quiz, $this->attemptSummary($studentId, $quiz));
            }

            $grades[] = [
                'course' => $course,
                'quizzes' => $quizzes,
                'average_best_score' => $this->attempts->averageBestScoreForStudentCourse($studentId, $courseId),
            ];
        }

        return $grades;
    }

    public function decodeResults(?array $attempt): array
    {
        if (!$attempt || empty($attempt['results'])) {
            return [];
        }

        $results = json_decode((string)$attempt['results'], true);
        return is_array($results) ? $results : [];
    }

    private function moduleIsReady(int $studentId, array $quizLesson): bool
    {
        $sectionId = (int)($quizLesson['section_id'] ?? 0);
        if ($sectionId <= 0) {
            return true;
        }

        $progressRows = $this->progress->allForStudentCourse($studentId, (int)$quizLesson['course_id']);
        $completed = [];
        foreach ($progressRows as $row) {
            if (($row['status'] ?? '') === 'completed') {
                $completed[(int)$row['lesson_id']] = true;
            }
        }

        foreach ($this->lessons->allForSection($sectionId) as $lesson) {
            if ((int)$lesson['id'] === (int)$quizLesson['id']) {
                continue;
            }
            if (($lesson['status'] ?? '') !== 'published' || (int)($lesson['is_required'] ?? 1) !== 1) {
                continue;
            }
            if (($lesson['lesson_type'] ?? '') === 'quiz') {
                continue;
            }
            if (empty($completed[(int)$lesson['id']])) {
                return false;
            }
        }

        return true;
    }
}
