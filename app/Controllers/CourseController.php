<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Models\Enrollment;
use App\Models\Course;
use App\Services\GeminiService;
use App\Services\ProgressService;
use App\Services\QuizService;
use App\Services\ActivityTableService;

class CourseController extends Controller
{
    /**
     * Courses listing page
     */
    public function index(): void
    {
        $courseModel = new Course();

        /* Query string params */
        $q        = trim($this->request->get('q',        ''));
        $category = trim($this->request->get('category', ''));
        $level    = trim($this->request->get('level',    ''));

        /* Resolve the active category label for the page heading */
        $categoryLabel = '';

        try {
            if ($q !== '') {
                /* ── Keyword search ─────────────────────────── */
                $courses = $courseModel->search($q);

            } elseif ($category !== '') {
                /* ── Category filter ────────────────────────── */
                /*
                 * The category param can be either:
                 *   (a) a slug string   e.g. "accounting"   (from homepage cards)
                 *   (b) a numeric ID    e.g. "1"            (from admin links)
                 */
                if (is_numeric($category) && (int)$category > 0) {
                    $categoryId = (int)$category;
                    /* Resolve label from ID */
                    $catRow = (new \App\Models\Category())->find($categoryId);
                    $categoryLabel = $catRow['name'] ?? ucfirst($category);
                } else {
                    /* Slug — look up the integer ID */
                    $catRow = (new \App\Models\Category())->findBySlug($category);
                    $categoryId    = $catRow ? (int)$catRow['id'] : 0;
                    $categoryLabel = $catRow ? $catRow['name'] : ucwords(str_replace('-', ' ', $category));
                }

                $courses = $categoryId > 0
                    ? $courseModel->byCategory($categoryId)
                    : [];

            } else {
                /* ── All courses ────────────────────────────── */
                $courses = $courseModel->latest(12);
            }

        } catch (\Throwable) {
            $courses = [];
        }

        /* Only fall back to demo data if NOTHING came from DB */
        if (empty($courses) && $q === '' && $category === '') {
            $courses = $this->demoCoursesIndex();
        }

        $this->view('courses/index', [
            'title'         => $categoryLabel ? $categoryLabel . ' Courses' : 'All Courses',
            'courses'       => $courses,
            'q'             => $q,
            'category'      => $category,
            'categoryLabel' => $categoryLabel,
            'level'         => $level,
            'page'          => 'courses',
        ]);
    }

    /**
     * AJAX: Mark lesson progress (started/completed)
     */
    public function markProgress(): void
    {
        Auth::requireStudent();

        $token = trim((string)($this->request->post('_csrf') ?? ''));
        if (!Session::verifyCsrf($token)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token.'], 419);
            return;
        }

        $lessonId = (int)($this->request->post('lesson_id') ?? 0);
        $status = trim((string)($this->request->post('status') ?? 'started'));
        $watchPercent = (int)($this->request->post('watch_percent') ?? ($status === 'completed' ? 100 : 0));

        if ($lessonId <= 0 || !in_array($status, ['started', 'completed'], true)) {
            $this->json(['success' => false, 'message' => 'Invalid progress request.'], 400);
            return;
        }

        try {
            $state = (new ProgressService())->markLesson(
                (int)Auth::id(),
                $lessonId,
                $status,
                $watchPercent
            );
            $this->json([
                'success' => true,
                'progress' => $state['percentage'],
                'completed_lessons' => $state['completed_lessons'],
                'total_lessons' => $state['total_lessons'],
                'course_completed' => $state['is_complete'],
                'next_lesson_id' => $state['next_lesson']['id'] ?? null,
            ]);
        } catch (\RuntimeException $exception) {
            $this->json(['success' => false, 'message' => $exception->getMessage()], 422);
        } catch (\Throwable) {
            $this->json(['success' => false, 'message' => 'Unable to update progress.'], 500);
        }
    }

    public function lessonAi(): void
    {
        Auth::requireLogin();

        $lessonId = (int)($this->request->post('lesson_id') ?? 0);
        $message = trim((string)($this->request->post('message') ?? ''));

        if ($lessonId <= 0 || $message === '') {
            $this->json(['success' => false, 'message' => 'Invalid request.'], 400);
            return;
        }

        $lessonModel = new \App\Models\CourseLesson();
        $lesson = $lessonModel->findById($lessonId);
        if (!$lesson || empty($lesson['ai_enabled'])) {
            $this->json(['success' => false, 'message' => 'AI coach is not enabled for this lesson.'], 403);
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find((int)$lesson['course_id']);
        if (!$course) {
            $this->json(['success' => false, 'message' => 'Course not found.'], 404);
            return;
        }

        $enrollment = new Enrollment();
        if (!$enrollment->isEnrolled((int)Auth::id(), (int)$course['id'])) {
            $this->json(['success' => false, 'message' => 'Access denied.'], 403);
            return;
        }

        $safeMessage = strip_tags($message);
        $safeMessage = preg_replace('/\s+/', ' ', $safeMessage) ?? $safeMessage;
        $safeMessage = trim($safeMessage);

        if ($safeMessage === '') {
            $this->json(['success' => false, 'message' => 'Please enter a valid question.'], 400);
            return;
        }

        $normalizedMessage = strtolower($safeMessage);
        if (preg_match('/\b(translate|joke|weather|news|politics|stock|movie|song|adult|sexual|violence|hack|exploit|malware|bomb|kill)\b/i', $normalizedMessage)) {
            $this->json(['success' => true, 'answer' => "Let's stay focused on the current lesson." ]);
            return;
        }

        $service = new GeminiService();
        $systemPrompt = trim((string)($lesson['ai_prompt'] ?? '')) ?: "You are Blackburn Business Academy AI Tutor. Teach professionally, stay focused on the current lesson, and answer business education questions clearly and concisely.";
        $lessonContext = trim((string)($lesson['ai_context'] ?? ''));
        $contextBlock = "Current Course: " . ($course['title'] ?? 'Unknown') . "\nCurrent Module: " . (($lesson['section_id'] ?? 0) ? 'Module ' . $lesson['section_id'] : 'Unassigned') . "\nCurrent Lesson: " . ($lesson['title'] ?? 'Unknown') . "\nLesson Objectives: " . ($lesson['description'] ?? '') . "\nLesson Transcript: " . ($lesson['content'] ?? '') . "\nLesson Context: " . ($lessonContext !== '' ? $lessonContext : 'No additional context provided.') . "\nImportant Rule: If the question is unrelated to this lesson, reply politely: Let's stay focused on the current lesson.";

        $response = $service->generateResponse($safeMessage, $systemPrompt . "\n\n" . $contextBlock);
        if ($response['success']) {
            $this->json(['success' => true, 'answer' => $response['answer']]);
            return;
        }

        $this->json(['success' => false, 'message' => $response['message'] ?? 'Unable to generate AI response.'], 500);
    }

    /**
     * Single course detail page
     */
    public function show(): void
    {
        $slug = trim($this->request->get('slug', ''));

        $courseModel = new Course();
        $course      = null;

        try {
            if ($slug !== '') {
                $course = $courseModel->findBySlug($slug);
            }
        } catch (\Throwable) {
            $course = null;
        }

        /* Fall back to demo data */
        if (!$course) {
            $course = $this->demoCourseDetail();
        }

        if (!empty($course)) {
            if (!empty($course['category_name']) && empty($course['category'])) {
                $course['category'] = $course['category_name'];
            }
            if (!empty($course['instructor_name']) && empty($course['instructor'])) {
                $course['instructor'] = $course['instructor_name'];
            }

            if (!empty($course['id'])) {
                try {
                    $sectionModel = new \App\Models\CourseSection();
                    $lessonModel  = new \App\Models\CourseLesson();
                    $sections = $sectionModel->allForCourse((int)$course['id']);
                    $lessons = $lessonModel->publishedForCourse((int)$course['id']);

                    $grouped = [];
                    foreach ($lessons as $lesson) {
                        $sectionId = $lesson['section_id'] ?? 0;
                        $grouped[$sectionId][] = $lesson;
                    }

                    $course['curriculum'] = [];
                    foreach ($sections as $section) {
                        $course['curriculum'][] = [
                            'section' => $section['title'],
                            'lessons' => array_map(fn($lesson) => $lesson['title'], $grouped[$section['id']] ?? []),
                        ];
                    }
                        // If the current user is the instructor (or admin), include full sections and lessons data
                        if (Auth::check() && (Auth::isAdmin() || (Auth::isInstructor() && (int)($course['instructor_id'] ?? 0) === Auth::id()))) {
                            $courseSections = $sections;
                            $courseLessons = $lessonModel->allForCourse((int)$course['id']);
                            // group lessons by section id
                            $groupedFull = [];
                            foreach ($courseLessons as $l) {
                                $groupedFull[$l['section_id'] ?? 0][] = $l;
                            }
                            // attach to course for view convenience
                            $course['sections_full'] = $courseSections;
                            $course['lessons_grouped'] = $groupedFull;
                        }
                } catch (\Throwable) {
                    $course['curriculum'] = $course['curriculum'] ?? [];
                }
            }
        }

        $this->view('courses/details', [
            'title'  => $course['title'] ?? 'Course Details',
            'course' => $course,
            'page'   => 'courses',
            'is_enrolled' => Auth::check() ? (new Enrollment())->isEnrolled((int)Auth::id(), (int)($course['id'] ?? 0)) : false,
        ]);
    }

    /**
     * Enrol current user into a course (POST)
     */
    public function enroll(): void
    {
        Auth::requireStudent();

        $token = trim((string)($this->request->post('_csrf') ?? ''));
        if (!Session::verifyCsrf($token)) {
            Session::flash('error', 'Invalid CSRF token. Please try again.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/courses');
            return;
        }

        $courseId = (int)($this->request->post('course_id', 0));
        if ($courseId <= 0) {
            Session::flash('error', 'Invalid course.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/courses');
            return;
        }

        // Load course to check price / existence
        $courseModel = new \App\Models\Course();
        $course = $courseModel->find((int)$courseId);
        if (empty($course)) {
            Session::flash('error', 'Course not found.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/courses');
            return;
        }

        $price = (float)($course['price'] ?? 0);

        // If course is paid, do not auto-enrol — redirect to payment/checkout (placeholder)
        if ($price > 0) {
            Session::flash('info', 'This course requires payment. Please complete checkout to enrol.');
            $slug = $course['slug'] ?? '';
            $this->redirect($slug ? BASE_URL . '/course?slug=' . urlencode($slug) : ($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/courses'));
            return;
        }

        $enrollment = new Enrollment();
        $userId = (int)Auth::id();

        if ($enrollment->isEnrolled($userId, $courseId)) {
            Session::flash('info', 'You are already enrolled in this course.');
            $slug = $course['slug'] ?? '';
            $this->redirect($slug ? BASE_URL . '/course?slug=' . urlencode($slug) : ($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/courses'));
            return;
        }

        $ok = $enrollment->enroll($userId, $courseId);
        if ($ok) {
            Session::flash('success', 'You have been enrolled in the course.');
            // Redirect to first lesson if available
            $lessonModel = new \App\Models\CourseLesson();
            $first = $lessonModel->firstPublishedForCourse($courseId);
            if (!empty($first) && !empty($first['id'])) {
                $this->redirect(BASE_URL . '/lesson?lesson_id=' . (int)$first['id']);
                return;
            }
        } else {
            Session::flash('error', 'Unable to enrol. Please try again.');
        }

        // Fallback redirect to course details
        $slug = $course['slug'] ?? '';
        $this->redirect($slug ? BASE_URL . '/course?slug=' . urlencode($slug) : ($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/courses'));
    }

    /**
     * Show student's enrolled courses
     */
    public function myCourses(): void
    {
        Auth::requireLogin();
        $userId = (int)Auth::id();

        $enrollment = new Enrollment();
        $courses = $enrollment->coursesForStudent($userId);

        $this->view('courses/my-courses', [
            'title' => 'My Courses',
            'courses' => $courses,
            'page' => 'my-courses',
        ]);
    }

    /**
     * Lesson playback page — minimal implementation
     */
    public function lesson(): void
    {
        Auth::requireLogin();

        $lessonId = (int)$this->request->get('lesson_id', 0);
        $courseSlug = trim($this->request->get('course', ''));

        $lessonModel = new \App\Models\CourseLesson();
        $courseModel = new \App\Models\Course();

        $lesson = null;
        $course = null;

        if ($lessonId > 0) {
            $lesson = $lessonModel->findById($lessonId);
            if (!empty($lesson)) {
                $course = $courseModel->find((int)$lesson['course_id']);
            }
        } elseif ($courseSlug !== '') {
            $course = $courseModel->findBySlug($courseSlug);
            if (!empty($course) && !empty($course['id'])) {
                $lesson = $lessonModel->firstPublishedForCourse((int)$course['id']);
            }
        }

        if (empty($lesson) || empty($course)) {
            Session::flash('error', 'Lesson not found.');
            $this->redirect(BASE_URL . '/courses');
            return;
        }

        $userId = (int)Auth::id();
        $canManageCourse = Auth::isAdmin()
            || (Auth::isInstructor() && (int)($course['instructor_id'] ?? 0) === $userId);

        if (($lesson['status'] ?? '') !== 'published' && !$canManageCourse) {
            Session::flash('error', 'This lesson is not available.');
            $this->redirect(BASE_URL . '/course?slug=' . urlencode($course['slug'] ?? ''));
            return;
        }

        // Learners must be enrolled; authorized managers may preview without enrollment.
        $enrollment = new Enrollment();
        if (!$canManageCourse && !$enrollment->isEnrolled($userId, (int)$course['id'])) {
            Session::flash('error', 'You must be enrolled to view this lesson.');
            $this->redirect(BASE_URL . '/course?slug=' . urlencode($course['slug'] ?? ''));
            return;
        }

        // Load curriculum for the sidebar. Learners never receive draft lessons.
        $sectionModel = new \App\Models\CourseSection();
        $lessonModelFull = new \App\Models\CourseLesson();
        $sections = $sectionModel->allForCourse((int)$course['id']);
        $lessonsAll = $canManageCourse
            ? $lessonModelFull->allForCourse((int)$course['id'])
            : $lessonModelFull->publishedForCourse((int)$course['id']);

        $grouped = [];
        foreach ($lessonsAll as $l) {
            $grouped[$l['section_id'] ?? 0][] = $l;
        }

        // Load lesson progress for current user to mark completed lessons
        $progressModel = new \App\Models\LessonProgress();
        $completed = [];
        $quizAttempt = null;
        $quizPassed = false;
        try {
            $rows = $canManageCourse ? [] : $progressModel->allForStudentCourse($userId, (int)$course['id']);
            foreach ($rows as $r) {
                if (($r['status'] ?? '') === 'completed') {
                    $completed[(int)$r['lesson_id']] = true;
                }
            }
        } catch (\Throwable) {
            // ignore
        }

        $sectionOrder = array_map(fn($section) => (int)$section['id'], $sections);
        $currentSectionId = (int)($lesson['section_id'] ?? 0);
        $currentSectionIndex = array_search($currentSectionId, $sectionOrder, true);
        $previousSectionId = null;
        if ($currentSectionId !== 0 && $currentSectionIndex !== false && $currentSectionIndex > 0) {
            $previousSectionId = $sectionOrder[$currentSectionIndex - 1];
        }

        $courseProgress = null;
        $quizSummary = null;
        $quizResults = [];

        if (!$canManageCourse) {
            if ($previousSectionId !== null) {
                $previousQuiz = $this->findQuizLesson($lessonsAll, $previousSectionId);
                if ($previousQuiz && !$this->hasPassedSectionQuiz($userId, $previousSectionId, $lessonsAll)) {
                    Session::flash('error', 'Please complete the module quiz before moving to the next module.');
                    $this->redirect(BASE_URL . '/lesson?lesson_id=' . (int)$previousQuiz['id']);
                    return;
                }

                if (!$previousQuiz && !$this->allSectionLessonsCompleted($previousSectionId, $lessonsAll, $completed)) {
                    $firstIncomplete = $this->firstIncompleteLessonInSection($previousSectionId, $lessonsAll, $completed, true);
                    if ($firstIncomplete) {
                        Session::flash('error', 'Please finish the previous module before moving forward.');
                        $this->redirect(BASE_URL . '/lesson?lesson_id=' . (int)$firstIncomplete['id']);
                        return;
                    }
                }
            }

            if (($lesson['lesson_type'] ?? '') === 'quiz') {
                $firstIncomplete = $this->firstIncompleteLessonInSection($currentSectionId, $lessonsAll, $completed, true);
                if ($firstIncomplete) {
                    Session::flash('error', 'Complete all module lessons before taking the quiz.');
                    $this->redirect(BASE_URL . '/lesson?lesson_id=' . (int)$firstIncomplete['id']);
                    return;
                }

                $quizService = new QuizService();
                $quizSummary = $quizService->attemptSummary($userId, $lesson);
                $quizAttempt = $quizSummary['latest'];
                $quizPassed = (bool)$quizSummary['passed'];
                $quizResults = $quizService->decodeResults($quizAttempt);
            }

            try {
                $progressService = new ProgressService();
                $courseProgress = ($lesson['lesson_type'] ?? '') === 'quiz'
                    ? $progressService->syncEnrollment($userId, (int)$course['id'])
                    : $progressService->markLesson($userId, $lessonId, 'started', 0);
                $completed = $courseProgress['completed_map'];
            } catch (\Throwable) {
                $courseProgress = null;
            }
        }

        // Load lesson notes, resources, published blocks, and the current learner's activity responses.
        $notes = [];
        $resources = [];
        $blocks = [];
        $activityResponses = [];
        try {
            $noteModel = new \App\Models\LessonNote();
            $notes = $noteModel->forLesson($lessonId);

            $resourceModel = new \App\Models\LessonResource();
            $resources = $resourceModel->forLesson($lessonId);

            $blockModel = new \App\Models\LessonBlock();
            $blocks = $canManageCourse
                ? $blockModel->forLesson($lessonId)
                : $blockModel->publishedForLesson($lessonId);

            $activityService = new ActivityTableService();
            foreach ($blocks as &$block) {
                if (($block['type'] ?? '') === 'activity_table') {
                    $block['settings'] = $activityService->normalizeSettings(
                        is_array($block['settings'] ?? null) ? $block['settings'] : []
                    );
                }
            }
            unset($block);

            if (!$canManageCourse && Auth::isStudent()) {
                $activityResponses = $activityService->responsesForLesson($userId, $lessonId);
            }
        } catch (\Throwable) {
            $activityResponses = [];
        }

        $this->view('courses/lesson', [
            // load user's personal note for this lesson (if any)
            'personal_note' => (Auth::check() ? (new \App\Models\UserPersonalNote())->findByUserLesson((int)Auth::id(), $lessonId) : null),
            'title' => $lesson['title'] ?? 'Lesson',
            'lesson' => $lesson,
            'course' => $course,
            'sections' => $sections,
            'lessons_grouped' => $grouped,
            'completed_lessons' => $completed,
            'quiz_attempt' => $quizAttempt,
            'quiz_passed' => $quizPassed,
            'quiz_summary' => $quizSummary,
            'quiz_results' => $quizResults,
            'course_progress' => $courseProgress,
            'can_manage_course' => $canManageCourse,
            'notes' => $notes,
            'resources' => $resources,
            'blocks' => $blocks,
            'activity_responses' => $activityResponses,
        ]);
    }

    /**
     * Save a personal note for a lesson (student)
     */
    public function submitQuiz(): void
    {
        Auth::requireStudent();

        $lessonId = (int)($this->request->post('lesson_id') ?? 0);
        $token = trim((string)($this->request->post('_csrf') ?? ''));
        $answers = $this->request->post('answers') ?? [];

        if (!Session::verifyCsrf($token)) {
            Session::flash('error', 'Invalid CSRF token. Please submit the quiz again.');
            $this->redirect($lessonId > 0 ? BASE_URL . '/lesson?lesson_id=' . $lessonId . '&quiz=1' : BASE_URL . '/student/quizzes');
            return;
        }

        if ($lessonId <= 0 || !is_array($answers)) {
            Session::flash('error', 'Invalid quiz request.');
            $this->redirect(BASE_URL . '/student/quizzes');
            return;
        }

        try {
            $result = (new QuizService())->submit((int)Auth::id(), $lessonId, $answers);
            if ($result['passed']) {
                Session::flash(
                    'success',
                    'Quiz passed with ' . (int)$result['score'] . '%. Your course progress has been updated.'
                );
            } else {
                $message = 'You scored ' . (int)$result['score'] . '%. The pass mark is ' . (int)$result['pass_mark'] . '%. Review the feedback and try again.';
                if ($result['remaining_attempts'] !== null) {
                    $message .= ' Remaining attempts: ' . (int)$result['remaining_attempts'] . '.';
                }
                Session::flash('error', $message);
            }
        } catch (\RuntimeException|\InvalidArgumentException $exception) {
            Session::flash('error', $exception->getMessage());
        } catch (\Throwable) {
            Session::flash('error', 'Unable to record your quiz attempt. Please try again.');
        }

        $this->redirect(BASE_URL . '/lesson?lesson_id=' . $lessonId . '&quiz=1');
    }

    private function findQuizLesson(array $lessons, int $sectionId): ?array
    {
        foreach ($lessons as $lesson) {
            if ((int)($lesson['section_id'] ?? 0) === $sectionId && ($lesson['lesson_type'] ?? '') === 'quiz') {
                return $lesson;
            }
        }
        return null;
    }

    private function hasPassedSectionQuiz(int $studentId, int $sectionId, array $lessons): bool
    {
        $quiz = $this->findQuizLesson($lessons, $sectionId);
        if (!$quiz) {
            return true;
        }

        return (new \App\Models\LessonQuizAttempt())->hasPassed($studentId, (int)$quiz['id']);
    }

    private function allSectionLessonsCompleted(int $sectionId, array $lessons, array $completed): bool
    {
        foreach ($lessons as $lesson) {
            if ((int)($lesson['section_id'] ?? 0) !== $sectionId) {
                continue;
            }
            if (($lesson['lesson_type'] ?? '') === 'quiz') {
                continue;
            }
            if (!isset($completed[(int)$lesson['id']])) {
                return false;
            }
        }
        return true;
    }

    private function firstIncompleteLessonInSection(int $sectionId, array $lessons, array $completed, bool $excludeQuiz = false): ?array
    {
        foreach ($lessons as $lesson) {
            if ((int)($lesson['section_id'] ?? 0) !== $sectionId) {
                continue;
            }
            if ($excludeQuiz && ($lesson['lesson_type'] ?? '') === 'quiz') {
                continue;
            }
            if (!isset($completed[(int)$lesson['id']])) {
                return $lesson;
            }
        }
        return null;
    }

    public function savePersonalNote(): void
    {
        Auth::requireStudent();

        $token = trim((string)($this->request->post('_csrf') ?? ''));
        if (!Session::verifyCsrf($token)) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/student/my-courses');
            return;
        }

        $lessonId = (int) $this->request->routeParam('lesson_id', 0);
        // fallback to POST/GET
        if ($lessonId <= 0) {
            $lessonId = (int) ($_POST['lesson_id'] ?? $this->request->get('lesson_id', 0));
        }

        $content = trim($_POST['personal_note'] ?? '');

        if ($lessonId <= 0) {
            Session::flash('error', 'Invalid lesson.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/courses');
            return;
        }

        if ($content === '') {
            Session::flash('error', 'Note content cannot be empty.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/lesson?lesson_id=' . $lessonId);
            return;
        }

        $lesson = (new \App\Models\CourseLesson())->findById($lessonId);
        if (!$lesson || !(new Enrollment())->isEnrolled((int)Auth::id(), (int)$lesson['course_id'])) {
            Session::flash('error', 'Lesson not found or access denied.');
            $this->redirect(BASE_URL . '/student/my-courses');
            return;
        }

        try {
            $model = new \App\Models\UserPersonalNote();
            $userId = (int)Auth::id();

            // Check if user already has a note for this lesson — update latest if exists
            $existing = $model->findByUserLesson($userId, $lessonId);
            if ($existing && !empty($existing['id'])) {
                $model->updateNote((int)$existing['id'], $content);
            } else {
                $model->createNote($userId, $lessonId, $content);
            }

            Session::flash('success', 'Personal note saved.');
        } catch (\Throwable $e) {
            Session::flash('error', 'Unable to save note.');
        }

        $this->redirect(BASE_URL . '/lesson?lesson_id=' . $lessonId);
    }

    /**
     * Categories listing page — shows all categories as cards with course counts.
     */
    public function categoriesIndex(): void
    {
        $categories = [];

        try {
            $catModel   = new \App\Models\Category();
            $dbCats     = $catModel->withCourseCounts();

            /* Resolve icon/color for each */
            $catMeta = $this->categoryMetaMap();
            foreach ($dbCats as $cat) {
                $meta         = $this->resolveCatMeta($cat, $catMeta);
                $categories[] = array_merge($cat, [
                    'icon'  => $meta['icon'],
                    'color' => $meta['color'],
                    'bg'    => $meta['bg'],
                ]);
            }
        } catch (\Throwable) {
            $categories = [];
        }

        $this->view('categories/index', [
            'title'      => 'All Categories',
            'categories' => $categories,
            'page'       => 'categories',
        ]);
    }

    /**
     * Category metadata map (icon/color/bg) keyed by lowercase category name.
     */
    private function categoryMetaMap(): array
    {
        return [
            'accounting'              => ['icon' => 'bi-calculator-fill',               'color' => '#2563eb', 'bg' => '#dbeafe'],
            'finance'                 => ['icon' => 'bi-cash-stack',                    'color' => '#10b981', 'bg' => '#d1fae5'],
            'marketing'               => ['icon' => 'bi-megaphone-fill',                'color' => '#f59e0b', 'bg' => '#fef3c7'],
            'business management'     => ['icon' => 'bi-briefcase-fill',                'color' => '#8b5cf6', 'bg' => '#ede9fe'],
            'leadership'              => ['icon' => 'bi-people-fill',                   'color' => '#06b6d4', 'bg' => '#cffafe'],
            'artificial intelligence' => ['icon' => 'bi-cpu-fill',                      'color' => '#ec4899', 'bg' => '#fce7f3'],
            'microsoft excel'         => ['icon' => 'bi-file-earmark-spreadsheet-fill', 'color' => '#22c55e', 'bg' => '#dcfce7'],
            'entrepreneurship'        => ['icon' => 'bi-rocket-takeoff-fill',           'color' => '#f97316', 'bg' => '#ffedd5'],
            'drawing'                 => ['icon' => 'bi-brush-fill',                    'color' => '#a855f7', 'bg' => '#f3e8ff'],
        ];
    }

    /**
     * Resolve icon/color/bg for a category from the map, falling back to default.
     */
    private function resolveCatMeta(array $cat, array $map): array
    {
        $key = strtolower(trim($cat['name'] ?? ''));
        return $map[$key] ?? ['icon' => 'bi-book-fill', 'color' => '#64748b', 'bg' => '#f1f5f9'];
    }

    /* ── Demo data ─────────────────────────────────────────── */

    private function demoCoursesIndex(): array
    {
        return [
            ['id'=>1,'slug'=>'accounting-fundamentals','title'=>'Accounting Fundamentals','category'=>'Accounting','instructor'=>'Tim Blackburn','level'=>'Beginner','rating'=>4.9,'students'=>540,'lessons'=>45,'duration'=>'8h','price'=>0,'image'=>''],
            ['id'=>2,'slug'=>'financial-accounting','title'=>'Financial Accounting','category'=>'Accounting','instructor'=>'Tim Blackburn','level'=>'Intermediate','rating'=>4.8,'students'=>430,'lessons'=>38,'duration'=>'10h','price'=>49,'image'=>''],
            ['id'=>3,'slug'=>'digital-marketing','title'=>'Digital Marketing Masterclass','category'=>'Marketing','instructor'=>'Sarah Johnson','level'=>'Beginner','rating'=>5.0,'students'=>620,'lessons'=>52,'duration'=>'12h','price'=>59,'image'=>''],
            ['id'=>4,'slug'=>'business-management','title'=>'Business Management','category'=>'Business','instructor'=>'Michael Osei','level'=>'Intermediate','rating'=>4.7,'students'=>390,'lessons'=>40,'duration'=>'9h','price'=>69,'image'=>''],
            ['id'=>5,'slug'=>'leadership-skills','title'=>'Leadership Skills','category'=>'Leadership','instructor'=>'Emma Clarke','level'=>'Advanced','rating'=>4.9,'students'=>280,'lessons'=>30,'duration'=>'7h','price'=>39,'image'=>''],
            ['id'=>6,'slug'=>'ai-for-business','title'=>'AI for Business','category'=>'Artificial Intelligence','instructor'=>'David Chen','level'=>'Beginner','rating'=>5.0,'students'=>750,'lessons'=>60,'duration'=>'14h','price'=>79,'image'=>''],
            ['id'=>7,'slug'=>'excel-mastery','title'=>'Microsoft Excel Mastery','category'=>'Excel','instructor'=>'Tim Blackburn','level'=>'Beginner','rating'=>4.8,'students'=>890,'lessons'=>55,'duration'=>'11h','price'=>0,'image'=>''],
            ['id'=>8,'slug'=>'financial-planning','title'=>'Personal Financial Planning','category'=>'Finance','instructor'=>'Jessica Park','level'=>'Beginner','rating'=>4.6,'students'=>310,'lessons'=>28,'duration'=>'6h','price'=>49,'image'=>''],
            ['id'=>9,'slug'=>'entrepreneurship','title'=>'Entrepreneurship Essentials','category'=>'Business','instructor'=>'Ahmed Rashid','level'=>'Intermediate','rating'=>4.7,'students'=>460,'lessons'=>42,'duration'=>'10h','price'=>59,'image'=>''],
        ];
    }

    private function demoCourseDetail(): array
    {
        return [
            'id'          => 1,
            'slug'        => 'accounting-fundamentals',
            'title'       => 'Accounting Fundamentals',
            'category'    => 'Accounting',
            'instructor'  => 'Tim Blackburn',
            'instructor_bio' => 'Tim is a certified accountant with 20+ years of experience in public practice, corporate finance and business education.',
            'level'       => 'Beginner',
            'rating'      => 4.9,
            'reviews'     => 248,
            'students'    => 540,
            'lessons'     => 45,
            'duration'    => '8 Hours',
            'language'    => 'English',
            'price'       => 0,
            'description' => 'Master the fundamentals of accounting from scratch. This course covers bookkeeping, financial statements, journal entries and reporting — all explained with practical real-world examples.',
            'outcomes'    => ['Understand double-entry bookkeeping','Prepare profit & loss statements','Build balance sheets','Manage cash flow reports','Use accounting software basics'],
            'requirements'=> ['No prior experience required','A computer or tablet','Internet connection'],
            'curriculum'  => [
                ['section'=>'Introduction','lessons'=>['Welcome to the Course','How to Study Effectively','Course Resources']],
                ['section'=>'Accounting Basics','lessons'=>['What is Accounting?','Types of Accounts','Debits and Credits','The Accounting Equation']],
                ['section'=>'Financial Statements','lessons'=>['Income Statement','Balance Sheet','Cash Flow Statement','Interpreting Financial Data']],
                ['section'=>'Practical Exercises','lessons'=>['Exercise 1 — Journal Entries','Exercise 2 — Trial Balance','Exercise 3 — Financial Reports','Final Assessment']],
            ],
        ];
    }
}
