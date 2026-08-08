<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\LessonQuizAttempt;
use RuntimeException;

class ProgressService
{
    private Course $courses;
    private CourseLesson $lessons;
    private Enrollment $enrollments;
    private LessonProgress $progress;
    private LessonQuizAttempt $attempts;

    public function __construct()
    {
        $this->courses = new Course();
        $this->lessons = new CourseLesson();
        $this->enrollments = new Enrollment();
        $this->progress = new LessonProgress();
        $this->attempts = new LessonQuizAttempt();
    }

    public function markLesson(
        int $studentId,
        int $lessonId,
        string $status = 'completed',
        int $watchPercent = 100
    ): array {
        $lesson = $this->lessons->findById($lessonId);
        if (!$lesson || ($lesson['status'] ?? '') !== 'published') {
            throw new RuntimeException('Lesson not found.');
        }

        $courseId = (int)$lesson['course_id'];
        if (!$this->enrollments->isEnrolled($studentId, $courseId)) {
            throw new RuntimeException('You are not enrolled in this course.');
        }

        if (($lesson['lesson_type'] ?? '') === 'quiz' && $status === 'completed') {
            throw new RuntimeException('A quiz is completed only after a passing submission.');
        }

        $saved = $this->progress->upsert([
            'student_id' => $studentId,
            'course_id' => $courseId,
            'lesson_id' => $lessonId,
            'status' => $status === 'completed' ? 'completed' : 'started',
            'watch_percent' => max(0, min(100, $watchPercent)),
        ]);

        if (!$saved) {
            throw new RuntimeException('Unable to update lesson progress.');
        }

        return $this->syncEnrollment($studentId, $courseId);
    }

    public function syncEnrollment(int $studentId, int $courseId): array
    {
        $state = $this->getCourseProgress($studentId, $courseId);
        if (!$state['enrolled']) {
            throw new RuntimeException('Enrollment not found.');
        }

        $this->enrollments->updateLifecycle(
            $studentId,
            $courseId,
            (float)$state['percentage'],
            (bool)$state['is_complete']
        );

        $state['enrollment'] = $this->enrollments->findForStudentCourse($studentId, $courseId);
        return $state;
    }

    public function getCourseProgress(int $studentId, int $courseId): array
    {
        $course = $this->courses->find($courseId);
        $enrollment = $this->enrollments->findForStudentCourse($studentId, $courseId);

        if (!$course || !$enrollment) {
            return [
                'enrolled' => false,
                'course' => $course ?: null,
                'enrollment' => null,
                'total_lessons' => 0,
                'completed_lessons' => 0,
                'percentage' => 0.0,
                'quiz_total' => 0,
                'quiz_passed' => 0,
                'is_complete' => false,
                'next_lesson' => null,
                'completed_map' => [],
                'can_issue_certificate' => false,
            ];
        }

        $requiredLessons = $this->lessons->requiredPublishedForCourse($courseId);
        $progressRows = $this->progress->allForStudentCourse($studentId, $courseId);
        $completedMap = [];

        foreach ($progressRows as $row) {
            if (($row['status'] ?? '') === 'completed') {
                $completedMap[(int)$row['lesson_id']] = true;
            }
        }

        $quizTotal = 0;
        $quizPassed = 0;

        foreach ($requiredLessons as $lesson) {
            if (($lesson['lesson_type'] ?? '') !== 'quiz') {
                continue;
            }

            $quizTotal++;
            $lessonId = (int)$lesson['id'];
            if ($this->attempts->hasPassed($studentId, $lessonId)) {
                $quizPassed++;
                $completedMap[$lessonId] = true;

                if (!$this->progress->findProgress($studentId, $lessonId)) {
                    $this->progress->upsert([
                        'student_id' => $studentId,
                        'course_id' => $courseId,
                        'lesson_id' => $lessonId,
                        'status' => 'completed',
                        'watch_percent' => 100,
                    ]);
                }
            }
        }

        $total = count($requiredLessons);
        $completed = 0;
        $nextLesson = null;

        foreach ($requiredLessons as $lesson) {
            $lessonId = (int)$lesson['id'];
            if (!empty($completedMap[$lessonId])) {
                $completed++;
                continue;
            }

            if ($nextLesson === null) {
                $nextLesson = $lesson;
            }
        }

        $percentage = $total > 0 ? round(($completed / $total) * 100, 2) : 0.0;
        $isComplete = $total > 0 && $completed === $total && $quizPassed === $quizTotal;

        return [
            'enrolled' => true,
            'course' => $course,
            'enrollment' => $enrollment,
            'total_lessons' => $total,
            'completed_lessons' => $completed,
            'percentage' => $percentage,
            'quiz_total' => $quizTotal,
            'quiz_passed' => $quizPassed,
            'is_complete' => $isComplete,
            'next_lesson' => $nextLesson,
            'completed_map' => $completedMap,
            'can_issue_certificate' => $isComplete && (int)($course['certificate_enabled'] ?? 0) === 1,
        ];
    }

    public function syncAllStudentEnrollments(int $studentId): array
    {
        $states = [];
        foreach ($this->enrollments->coursesForStudentDetailed($studentId) as $course) {
            $courseId = (int)$course['id'];
            $states[$courseId] = $this->syncEnrollment($studentId, $courseId);
        }

        return $states;
    }

    public function canIssueCertificate(int $studentId, int $courseId): bool
    {
        $state = $this->syncEnrollment($studentId, $courseId);
        return (bool)$state['can_issue_certificate'];
    }
}
