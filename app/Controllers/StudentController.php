<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Services\ProgressService;
use App\Services\QuizService;
use App\Services\CertificateService;

class StudentController extends Controller
{
    /**
     * Guard — redirect to login if not authenticated.
     */
    private function guard(): void
    {
        if (!Auth::check()) {
            Session::flash('error', 'Please log in to access your dashboard.');
            $this->redirect(BASE_URL . '/login');
            exit;
        }
    }

    private function courseVisual(array $course): array
    {
        $category = strtolower(trim((string)($course['category_name'] ?? 'business management')));
        $map = [
            'accounting' => ['icon' => 'bi-calculator-fill', 'color' => '#2563eb'],
            'finance' => ['icon' => 'bi-cash-stack', 'color' => '#10b981'],
            'marketing' => ['icon' => 'bi-megaphone-fill', 'color' => '#f59e0b'],
            'business management' => ['icon' => 'bi-briefcase-fill', 'color' => '#7c3aed'],
            'leadership' => ['icon' => 'bi-people-fill', 'color' => '#06b6d4'],
            'entrepreneurship' => ['icon' => 'bi-rocket-takeoff-fill', 'color' => '#f97316'],
        ];

        return $map[$category] ?? ['icon' => 'bi-book-fill', 'color' => '#64748b'];
    }

    private function relativeTime(?string $dateTime): string
    {
        if (!$dateTime) {
            return 'Recently';
        }

        $timestamp = strtotime($dateTime);
        if (!$timestamp) {
            return 'Recently';
        }

        $seconds = max(0, time() - $timestamp);
        if ($seconds < 60) return 'Just now';
        if ($seconds < 3600) return floor($seconds / 60) . ' min ago';
        if ($seconds < 86400) return floor($seconds / 3600) . ' hr ago';
        if ($seconds < 604800) return floor($seconds / 86400) . ' days ago';
        return date('d M Y', $timestamp);
    }

    private function buildCourseCards(int $studentId): array
    {
        $enrollmentModel = new Enrollment();
        $progressService = new ProgressService();
        $cards = [];

        foreach ($enrollmentModel->coursesForStudentDetailed($studentId) as $course) {
            try {
                $state = $progressService->syncEnrollment($studentId, (int)$course['id']);
            } catch (\Throwable) {
                $state = [
                    'percentage' => (float)($course['progress'] ?? 0),
                    'completed_lessons' => (int)($course['completed_required_lessons'] ?? 0),
                    'total_lessons' => (int)($course['total_required_lessons'] ?? 0),
                    'next_lesson' => null,
                    'is_complete' => ($course['enrollment_status'] ?? '') === 'completed',
                ];
            }

            $visual = $this->courseVisual($course);
            $nextLesson = $state['next_lesson'] ?? null;
            $cards[] = array_merge($course, $visual, [
                'category' => $course['category_name'] ?? 'Business',
                'progress' => (float)$state['percentage'],
                'done' => (int)$state['completed_lessons'],
                'lessons' => (int)$state['total_lessons'],
                'is_complete' => (bool)$state['is_complete'],
                'next_lesson' => $nextLesson,
                'url' => $nextLesson
                    ? BASE_URL . '/lesson?lesson_id=' . (int)$nextLesson['id']
                    : BASE_URL . '/course?slug=' . urlencode((string)($course['slug'] ?? '')),
            ]);
        }

        return $cards;
    }

    /* ── Controllers ────────────────────────────────────────── */

    public function dashboard(): void
    {
        $this->guard();

        $studentId = (int)Auth::id();
        $courses = $this->buildCourseCards($studentId);
        $completedCourses = count(array_filter($courses, fn(array $course): bool => !empty($course['is_complete'])));
        $completedLessons = array_sum(array_map(fn(array $course): int => (int)$course['done'], $courses));
        $averageProgress = $courses === []
            ? 0
            : (int)round(array_sum(array_map(fn(array $course): float => (float)$course['progress'], $courses)) / count($courses));

        $stats = [
            ['icon' => 'bi-collection-play-fill', 'color' => 'blue', 'value' => count($courses), 'label' => 'Enrolled Courses', 'change' => 'Your learning library'],
            ['icon' => 'bi-patch-check-fill', 'color' => 'green', 'value' => $completedCourses, 'label' => 'Completed Courses', 'change' => 'Courses at 100%'],
            ['icon' => 'bi-check2-circle', 'color' => 'orange', 'value' => $completedLessons, 'label' => 'Lessons Completed', 'change' => 'Required lessons'],
            ['icon' => 'bi-graph-up-arrow', 'color' => 'purple', 'value' => $averageProgress, 'label' => 'Avg. Progress', 'change' => 'Across all courses'],
        ];

        $activity = [];
        foreach ((new LessonProgress())->recentForStudent($studentId, 6) as $item) {
            $activity[] = [
                'icon' => ($item['status'] ?? '') === 'completed' ? 'bi-check2-circle' : 'bi-play-circle-fill',
                'color' => ($item['status'] ?? '') === 'completed' ? '#10b981' : '#2563eb',
                'text' => (($item['status'] ?? '') === 'completed' ? 'Completed' : 'Started') . ' <strong>' . htmlspecialchars((string)$item['lesson_title']) . '</strong> in ' . htmlspecialchars((string)$item['course_title']),
                'time' => $this->relativeTime($item['updated_at'] ?? null),
            ];
        }

        $upcoming = [];
        foreach ($courses as $course) {
            if (empty($course['next_lesson'])) {
                continue;
            }
            $upcoming[] = [
                'title' => $course['next_lesson']['title'],
                'course' => $course['title'],
                'time' => 'Ready to continue',
                'icon' => $course['icon'],
                'color' => $course['color'],
                'url' => $course['url'],
            ];
        }

        $this->view('student/dashboard', [
            'title' => 'Student Dashboard',
            'layout' => 'student-layout',
            'user' => Auth::user(),
            'stats' => $stats,
            'courses' => array_slice($courses, 0, 4),
            'activity' => $activity,
            'upcoming' => array_slice($upcoming, 0, 4),
            'page' => 'dashboard',
        ]);
    }

    public function myCourses(): void
    {
        $this->guard();

        $this->view('student/my-courses', [
            'title' => 'My Courses',
            'layout' => 'student-layout',
            'user' => Auth::user(),
            'courses' => $this->buildCourseCards((int)Auth::id()),
            'page' => 'my-courses',
        ]);
    }

    public function certificates(): void
    {
        $this->guard();

        $certificateData = (new CertificateService())->synchronizeStudent((int)Auth::id());
        $this->view('student/certificates', [
            'title' => 'My Certificates',
            'layout' => 'student-layout',
            'user' => Auth::user(),
            'certificates' => $certificateData['certificates'],
            'eligible_courses' => $certificateData['eligible_courses'],
            'page' => 'certificates',
        ]);
    }

    public function issueCertificate(): void
    {
        $this->guard();

        if (!Auth::isStudent()) {
            http_response_code(403);
            return;
        }

        $token = trim((string)($this->request->post('_csrf') ?? ''));
        $courseId = (int)($this->request->post('course_id') ?? 0);
        if (!Session::verifyCsrf($token)) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/student/certificates');
            return;
        }

        try {
            $certificate = (new CertificateService())->issueForStudentCourse((int)Auth::id(), $courseId);
            Session::flash('success', 'Your certificate is ready.');
            $this->redirect(BASE_URL . '/certificate?id=' . (int)$certificate['id']);
            return;
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
        }

        $this->redirect(BASE_URL . '/student/certificates');
    }

    public function wishlist(): void
    {
        $this->guard();

        $this->view('student/wishlist', [
            'title'  => 'My Wishlist',
            'layout' => 'student-layout',
            'user'   => Auth::user(),
            'page'   => 'wishlist',
        ]);
    }

    public function quizzes(): void
    {
        $this->guard();

        $this->view('student/quizzes', [
            'title' => 'My Quizzes',
            'layout' => 'student-layout',
            'user' => Auth::user(),
            'quizzes' => (new QuizService())->quizzesForStudent((int)Auth::id()),
            'page' => 'quizzes',
        ]);
    }

    public function grades(): void
    {
        $this->guard();

        $this->view('student/grades', [
            'title' => 'My Grades',
            'layout' => 'student-layout',
            'user' => Auth::user(),
            'grades' => (new QuizService())->gradesForStudent((int)Auth::id()),
            'page' => 'grades',
        ]);
    }

    public function assignments(): void
    {
        $this->guard();

        $this->view('student/assignments', [
            'title'  => 'My Assignments',
            'layout' => 'student-layout',
            'user'   => Auth::user(),
            'page'   => 'assignments',
        ]);
    }

    public function downloads(): void
    {
        $this->guard();

        $this->view('student/downloads', [
            'title'  => 'Downloads',
            'layout' => 'student-layout',
            'user'   => Auth::user(),
            'page'   => 'downloads',
        ]);
    }

    public function notifications(): void
    {
        $this->guard();

        $this->view('student/notifications', [
            'title'  => 'Notifications',
            'layout' => 'student-layout',
            'user'   => Auth::user(),
            'page'   => 'notifications',
        ]);
    }

    public function profile(): void
    {
        $this->guard();

        $this->view('student/profile', [
            'title'  => 'My Profile',
            'layout' => 'student-layout',
            'user'   => Auth::user(),
            'page'   => 'profile',
        ]);
    }

    public function updateProfile(): void
    {
        $this->guard();
        Session::flash('success', 'Profile updated successfully.');
        $this->redirect(BASE_URL . '/student/profile');
    }

    /**
     * My Personal Notes — list all notes for the logged-in student
     */
    public function myNotes(): void
    {
        $this->guard();

        $userId = (int) Auth::id();
        $noteModel = new \App\Models\UserPersonalNote();
        $lessonModel = new \App\Models\CourseLesson();
        $courseModel = new \App\Models\Course();

        $notes = $noteModel->allForUser($userId);

        // Enrich notes with lesson title and course title when available
        foreach ($notes as &$n) {
            $n['lesson_title'] = '';
            $n['course_title'] = '';
            if (!empty($n['lesson_id'])) {
                $lesson = $lessonModel->findById((int)$n['lesson_id']);
                if ($lesson) {
                    $n['lesson_title'] = $lesson['title'] ?? '';
                    if (!empty($lesson['course_id'])) {
                        $course = $courseModel->find((int)$lesson['course_id']);
                        if ($course) {
                            $n['course_title'] = $course['title'] ?? '';
                        }
                    }
                }
            }
        }

        $this->view('student/notes', [
            'title'  => 'My Personal Notes',
            'layout' => 'student-layout',
            'user'   => Auth::user(),
            'notes'  => $notes,
            'page'   => 'notes',
        ]);
    }

    /**
     * Delete a personal note (POST) — only by owner
     */
    public function deleteNote(): void
    {
        $this->guard();

        $id = (int) $this->request->routeParam('id', 0);
        if ($id <= 0) {
            Session::flash('error', 'Invalid note.');
            $this->redirect(BASE_URL . '/student/notes');
            return;
        }

        $noteModel = new \App\Models\UserPersonalNote();
        $note = $noteModel->find($id);
        if (!$note || (int)$note['user_id'] !== (int)Auth::id()) {
            Session::flash('error', 'Note not found or access denied.');
            $this->redirect(BASE_URL . '/student/notes');
            return;
        }

        $ok = $noteModel->delete((int)$id);
        if ($ok) {
            Session::flash('success', 'Note deleted.');
        } else {
            Session::flash('error', 'Unable to delete note.');
        }

        $this->redirect(BASE_URL . '/student/notes');
    }

    public function settings(): void
    {
        $this->guard();

        $this->view('student/settings', [
            'title'  => 'Account Settings',
            'layout' => 'student-layout',
            'user'   => Auth::user(),
            'page'   => 'settings',
        ]);
    }

    public function updateSettings(): void
    {
        $this->guard();
        Session::flash('success', 'Settings saved successfully.');
        $this->redirect(BASE_URL . '/student/settings');
    }
}
