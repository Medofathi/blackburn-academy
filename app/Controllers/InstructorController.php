<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Middleware\InstructorMiddleware;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\User;
use App\Services\ProgressService;
use App\Services\QuizService;

class InstructorController extends Controller
{
    /* ── Guard ─────────────────────────────────────────────── */

    private function guard(): void
    {
        InstructorMiddleware::handle();
    }

    /* ── Demo data (used for dashboard stats/activity) ──────── */

    private function demoActivity(): array
    {
        return [
            ['icon'=>'bi-plus-lg',    'color'=>'#2563eb', 'text'=>'Published a new lesson in Accounting Fundamentals', 'time'=>'2h ago'],
            ['icon'=>'bi-person-plus','color'=>'#10b981', 'text'=>'12 students enrolled in Financial Accounting',       'time'=>'1d ago'],
        ];
    }

    private function demoUpcoming(): array
    {
        return [
            ['icon'=>'bi-play-btn-fill','color'=>'#2563eb','title'=>'Live Q&A: Accounting Basics','course'=>'Accounting Fundamentals','time'=>'Tomorrow, 9:00 AM'],
        ];
    }
    private function courseMetaMap(): array
    {
        return [
            'accounting'              => ['icon'=>'bi-calculator-fill','color'=>'#3b82f6'],
            'finance'                 => ['icon'=>'bi-cash-stack','color'=>'#10b981'],
            'marketing'               => ['icon'=>'bi-megaphone-fill','color'=>'#f59e0b'],
            'business management'     => ['icon'=>'bi-briefcase-fill','color'=>'#8b5cf6'],
            'leadership'              => ['icon'=>'bi-people-fill','color'=>'#06b6d4'],
            'artificial intelligence' => ['icon'=>'bi-cpu-fill','color'=>'#ec4899'],
            'microsoft excel'         => ['icon'=>'bi-file-earmark-spreadsheet-fill','color'=>'#22c55e'],
            'entrepreneurship'        => ['icon'=>'bi-rocket-takeoff-fill','color'=>'#f97316'],
        ];
    }

    private function normalizeInstructorCourses(array $courses): array
    {
        $map = $this->courseMetaMap();

        foreach ($courses as &$course) {
            $category = $course['category_name'] ?? $course['category'] ?? '';
            $key      = strtolower(trim($category));
            $meta     = $map[$key] ?? ['icon'=>'bi-book-fill','color'=>'#64748b'];

            $course['category'] = $category ?: 'Uncategorized';
            $course['icon']     = $course['icon']     ?? $meta['icon'];
            $course['color']    = $course['color']    ?? $meta['color'];
            $course['students'] = (int)($course['total_students'] ?? $course['students'] ?? 0);
        }

        unset($course);
        return $courses;
    }
    /* ── Dashboard ──────────────────────────────────────────── */

    public function dashboard(): void
    {
        $this->guard();

        /* Fetch real courses from DB */
        $courses  = [];
        $students = 0;
        $revenue  = 0;

        try {
            $courseModel = new Course();
            $courses     = $this->normalizeInstructorCourses($courseModel->forInstructor((int) Auth::id()));
            $students    = array_sum(array_column($courses, 'students'));
            $revenue     = array_sum(array_column($courses, 'price'));
        } catch (\Throwable) {
            $courses = [];
        }

        $stats = [
            ['label'=>'Courses',      'icon'=>'bi-collection-play-fill','value'=>count($courses), 'color'=>'blue',  'change'=>'Total courses'],
            ['label'=>'Students',     'icon'=>'bi-people-fill',         'value'=>$students,       'color'=>'green', 'change'=>'Enrolled students'],
            ['label'=>'Revenue (AUD)','icon'=>'bi-currency-dollar',     'value'=>'$'.number_format($revenue,0), 'color'=>'orange','change'=>'All time'],
            ['label'=>'Avg. Rating',  'icon'=>'bi-star-fill',           'value'=>'4.8',           'color'=>'purple','change'=>'Out of 5.0'],
        ];

        $this->view('instructor/dashboard', [
            'title'    => 'Instructor Dashboard',
            'layout'   => 'instructor-layout',
            'page'     => 'dashboard',
            'user'     => Auth::user(),
            'stats'    => $stats,
            'courses'  => $courses,
            'activity' => $this->demoActivity(),
            'upcoming' => $this->demoUpcoming(),
        ]);
    }

    /* ── Courses list ───────────────────────────────────────── */

    public function courses(): void
    {
        $this->guard();

        $courses = [];
        try {
            $courseModel = new Course();
            $courses     = $courseModel->forInstructor((int) Auth::id());
        } catch (\Throwable) {
            $courses = [];
        }

        $this->view('instructor/courses', [
            'title'   => 'My Courses',
            'layout'  => 'instructor-layout',
            'page'    => 'courses',
            'user'    => Auth::user(),
            'courses' => $courses,
        ]);
    }

    public function deleteCourse(): void
    {
        $this->guard();

        $token = trim((string)($this->request->post('_csrf') ?? ''));
        if (!Session::verifyCsrf($token)) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $id = (int)($this->request->post('id') ?? 0);
        $courseModel = new Course();
        $course = $id > 0 ? $courseModel->find($id) : null;

        if (!$course || (!Auth::isAdmin() && (int)$course['instructor_id'] !== (int)Auth::id())) {
            Session::flash('error', 'Course not found or access denied.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        if ($courseModel->delete($id)) {
            Session::flash('success', 'Course deleted successfully.');
        } else {
            Session::flash('error', 'Unable to delete the course.');
        }

        $this->redirect(BASE_URL . '/instructor/courses');
    }

    /* ── Create course form ─────────────────────────────────── */

    public function createCourse(): void
    {
        $this->guard();

        /* Load categories for the select dropdown */
        $categories = [];
        try {
            $categories = (new Category())->all();
        } catch (\Throwable) {
            $categories = [
                ['id'=>1,'name'=>'Accounting'],
                ['id'=>2,'name'=>'Finance'],
                ['id'=>3,'name'=>'Marketing'],
                ['id'=>4,'name'=>'Business Management'],
                ['id'=>5,'name'=>'Leadership'],
                ['id'=>6,'name'=>'Artificial Intelligence'],
                ['id'=>7,'name'=>'Microsoft Excel'],
                ['id'=>8,'name'=>'Entrepreneurship'],
            ];
        }

        $this->view('instructor/create-course', [
            'title'      => 'Create Course',
            'layout'     => 'instructor-layout',
            'page'       => 'create-course',
            'user'       => Auth::user(),
            'categories' => $categories,
        ]);
    }

    public function editCourse(): void
    {
        $this->guard();

        $courseId = (int) $this->request->get('course', 0);
        if ($courseId <= 0) {
            Session::flash('error', 'Invalid course.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find($courseId);
        if (!$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Course not found or access denied.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $categories = [];
        try {
            $categories = (new Category())->all();
        } catch (\Throwable) {
            $categories = [
                ['id'=>1,'name'=>'Accounting'],
                ['id'=>2,'name'=>'Finance'],
                ['id'=>3,'name'=>'Marketing'],
                ['id'=>4,'name'=>'Business Management'],
                ['id'=>5,'name'=>'Leadership'],
                ['id'=>6,'name'=>'Artificial Intelligence'],
                ['id'=>7,'name'=>'Microsoft Excel'],
                ['id'=>8,'name'=>'Entrepreneurship'],
            ];
        }

        $sections = [];
        $groupedLessons = [];
        try {
            $sectionModel = new CourseSection();
            $lessonModel  = new CourseLesson();

            $sections = $sectionModel->allForCourse($courseId);
            $allLessons = $lessonModel->allForCourse($courseId);

            foreach ($allLessons as $lesson) {
                $groupedLessons[(int)($lesson['section_id'] ?? 0)][] = $lesson;
            }
        } catch (\Throwable) {
            $sections = [];
            $groupedLessons = [];
        }

        $this->view('instructor/edit-course', [
            'title'      => 'Edit Course',
            'layout'     => 'instructor-layout',
            'page'       => 'courses',
            'user'       => Auth::user(),
            'course'     => $course,
            'categories' => $categories,
            'sections'   => $sections,
            'lessons'    => $groupedLessons,
        ]);
    }

    public function updateCourse(): void
    {
        $this->guard();

        $token = trim((string)($this->request->post('_csrf') ?? ''));
        if (!Session::verifyCsrf($token)) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $courseId      = (int)($_POST['course_id'] ?? 0);
        $title         = trim($_POST['title']         ?? '');
        $description   = trim($_POST['description']   ?? '');
        $subtitle      = trim($_POST['subtitle']      ?? '');
        $level         = trim($_POST['level']         ?? '');
        $language      = trim($_POST['language']      ?? 'English');
        $status        = $_POST['status']             ?? 'draft';
        $price         = isset($_POST['price'])         ? (float)$_POST['price']         : 0.00;
        $discountPrice = (isset($_POST['discount_price']) && $_POST['discount_price'] !== '')
                         ? (float)$_POST['discount_price'] : null;
        $lessonsCount  = isset($_POST['lessons_count']) && $_POST['lessons_count'] !== ''
                         ? max(0, (int)$_POST['lessons_count']) : null;
        $duration       = trim((string)($_POST['duration'] ?? ''));
        $requirements   = trim((string)($_POST['requirements'] ?? ''));
        $learningOutcomes = trim((string)($_POST['learning_outcomes'] ?? ''));
        $targetAudience = trim((string)($_POST['target_audience'] ?? ''));
        $certificateEnabled = !empty($_POST['certificate_enabled']) ? 1 : 0;

        $rawCat     = $_POST['category'] ?? '';
        $categoryId = (is_numeric($rawCat) && (int)$rawCat > 0) ? (int)$rawCat : null;

        $errors = [];
        if ($courseId <= 0)         $errors[] = 'Invalid course.';
        if ($title === '')          $errors[] = 'Course title is required.';
        if ($description === '')    $errors[] = 'Description is required.';
        if ($categoryId === null)   $errors[] = 'Please select a category.';

        $courseModel = new Course();
        $course = $courseModel->find($courseId);
        if (!$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Course not found or access denied.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $thumbnailName = $course['thumbnail'] ?? null;
        if (!empty($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['thumbnail'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'Thumbnail upload failed.';
            } else {
                $allowed = ['image/jpeg','image/png','image/webp'];
                $finfo   = finfo_open(FILEINFO_MIME_TYPE);
                $mime    = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                if (!in_array($mime, $allowed, true)) {
                    $errors[] = 'Thumbnail must be JPG, PNG or WEBP.';
                } else {
                    $ext           = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $thumbnailName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                    $destDir       = BASE_PATH . '/public/assets/uploads/courses';
                    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
                    if (!move_uploaded_file($file['tmp_name'], $destDir . '/' . $thumbnailName)) {
                        $errors[] = 'Could not save thumbnail.';
                        $thumbnailName = $course['thumbnail'] ?? null;
                    }
                }
            }
        }

        if (!empty($errors)) {
            Session::oldInput($_POST);
            Session::flash('error', implode(' ', $errors));
            $this->redirect(BASE_URL . '/instructor/courses/edit?course=' . $courseId);
            return;
        }

        $data = [
            'title'          => $title,
            'description'    => $description ?: null,
            'category_id'    => $categoryId,
            'price'          => $price,
            'status'         => in_array($status, ['draft','published','archived']) ? $status : 'draft',
            'subtitle'       => $subtitle ?: null,
            'thumbnail'      => $thumbnailName,
            'level'          => $level ?: null,
            'language'       => $language ?: 'English',
            'discount_price'    => $discountPrice,
            'lessons_count'     => $lessonsCount,
            'duration'          => $duration ?: null,
            'requirements'      => $requirements ?: null,
            'learning_outcomes' => $learningOutcomes ?: null,
            'target_audience'   => $targetAudience ?: null,
            'certificate_enabled' => $certificateEnabled,
        ];

        $cleanData = array_filter($data, fn($v) => $v !== null || $v === 0 || $v === '');
        $updated = $courseModel->update($courseId, $cleanData);

        if ($updated) {
            Session::flash('success', 'Course updated successfully.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        Session::flash('error', 'Unable to update the course.');
        $this->redirect(BASE_URL . '/instructor/courses/edit?course=' . $courseId);
    }

    /* ── Store course (POST) ────────────────────────────────── */

    public function storeCourse(): void
    {
        $this->guard();

        $token = trim((string)($this->request->post('_csrf') ?? ''));
        if (!Session::verifyCsrf($token)) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/instructor/create-course');
            return;
        }

        /* Collect & sanitise input */
        $title         = trim($_POST['title']         ?? '');
        $description   = trim($_POST['description']   ?? '');
        $subtitle      = trim($_POST['subtitle']      ?? '');
        $level         = trim($_POST['level']         ?? '');
        $language      = trim($_POST['language']      ?? 'English');
        $status        = $_POST['status']             ?? 'draft';
        $price         = isset($_POST['price'])         ? (float)$_POST['price']         : 0.00;
        $discountPrice = (isset($_POST['discount_price']) && $_POST['discount_price'] !== '')
                         ? (float)$_POST['discount_price'] : null;
        $lessonsCount  = isset($_POST['lessons_count']) && $_POST['lessons_count'] !== ''
                         ? max(0, (int)$_POST['lessons_count']) : null;
        $duration       = trim((string)($_POST['duration'] ?? ''));
        $requirements   = trim((string)($_POST['requirements'] ?? ''));
        $learningOutcomes = trim((string)($_POST['learning_outcomes'] ?? ''));
        $targetAudience = trim((string)($_POST['target_audience'] ?? ''));
        $certificateEnabled = !empty($_POST['certificate_enabled']) ? 1 : 0;

        /* category_id MUST be a valid integer > 0 to satisfy FK */
        $rawCat     = $_POST['category'] ?? '';
        $categoryId = (is_numeric($rawCat) && (int)$rawCat > 0) ? (int)$rawCat : null;

        /* Validate */
        $errors = [];
        if ($title === '')        $errors[] = 'Course title is required.';
        if ($description === '')  $errors[] = 'Description is required.';
        if ($categoryId === null) $errors[] = 'Please select a category.';

        /* Thumbnail */
        $thumbnailName = null;
        if (!empty($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['thumbnail'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'Thumbnail upload failed.';
            } else {
                $allowed = ['image/jpeg','image/png','image/webp'];
                $finfo   = finfo_open(FILEINFO_MIME_TYPE);
                $mime    = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                if (!in_array($mime, $allowed, true)) {
                    $errors[] = 'Thumbnail must be JPG, PNG or WEBP.';
                } else {
                    $ext           = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $thumbnailName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                    $destDir       = BASE_PATH . '/public/assets/uploads/courses';
                    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
                    if (!move_uploaded_file($file['tmp_name'], $destDir . '/' . $thumbnailName)) {
                        $errors[] = 'Could not save thumbnail.';
                        $thumbnailName = null;
                    }
                }
            }
        }

        if (!empty($errors)) {
            Session::oldInput($_POST);
            Session::flash('error', implode(' ', $errors));
            $this->redirect(BASE_URL . '/instructor/create-course');
            return;
        }

        /* Unique slug */
        $slug      = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        $baseSlug  = $slug;
        $idx       = 1;
        $courseModel = new Course();
        while ($courseModel->findBySlug($slug)) {
            $slug = $baseSlug . '-' . $idx++;
        }

        /* Core required columns (always present) */
        $data = [
            'title'       => $title,
            'slug'        => $slug,
            'description' => $description ?: null,
            'category_id' => $categoryId,
            'price'       => $price,
            'status'      => in_array($status, ['draft','published','archived']) ? $status : 'draft',
        ];

        /* Optional columns — merged if they exist in the table */
        $extra = array_filter([
            'subtitle'       => $subtitle       ?: null,
            'thumbnail'      => $thumbnailName,
            'instructor_id'  => Auth::id(),
            'level'          => $level          ?: null,
            'language'       => $language       ?: 'English',
            'discount_price'    => $discountPrice,
            'lessons_count'     => $lessonsCount,
            'duration'          => $duration ?: null,
            'requirements'      => $requirements ?: null,
            'learning_outcomes' => $learningOutcomes ?: null,
            'target_audience'   => $targetAudience ?: null,
            'certificate_enabled' => $certificateEnabled,
        ], fn($v) => $v !== null);

        /* Try full insert first; fall back to minimal on schema error */
        try {
            $created = $courseModel->create(array_merge($data, $extra));
        } catch (\Throwable) {
            $created = $courseModel->create($data);
        }

        if ($created) {
            // Find the created course to get its ID
            $savedCourse = $courseModel->findBySlug($slug);
            $courseId = $savedCourse['id'] ?? null;

            // If lessons were submitted along with the course, create them now
            if ($courseId && !empty($_POST['lessons']) && is_array($_POST['lessons'])) {
                $lessonModel = new \App\Models\CourseLesson();
                foreach ($_POST['lessons'] as $l) {
                    $ltitle = trim($l['title'] ?? '');
                    if ($ltitle === '') continue;
                    $ltype  = in_array($l['lesson_type'] ?? 'text', ['video','text','pdf','assignment','quiz','resource','link','live'], true) ? $l['lesson_type'] : 'text';
                    $lslug  = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $ltitle), '-'));
                    $base   = $lslug;
                    $i = 1;
                    while ($lessonModel->findBySlug((int)$courseId, $lslug)) {
                        $lslug = $base . '-' . $i++;
                    }
                    $ldata = [
                        'course_id'   => $courseId,
                        'section_id'  => null,
                        'title'       => $ltitle,
                        'slug'        => $lslug,
                        'description' => trim($l['description'] ?? '') ?: null,
                        'lesson_type' => $ltype,
                        'content'     => null,
                        'video_url'   => trim($l['video_url'] ?? '') ?: null,
                        'duration'    => trim($l['duration'] ?? '') ?: null,
                        'is_preview'  => 0,
                        'status'      => 'draft',
                        'ai_enabled'  => isset($l['ai_enabled']) ? 1 : 0,
                        'ai_prompt'   => trim((string)($l['ai_prompt'] ?? '')) ?: null,
                        'ai_context'  => trim((string)($l['ai_context'] ?? '')) ?: null,
                    ];

                    try {
                        $lessonModel->createLesson($ldata);
                    } catch (\Throwable) {
                        // ignore individual lesson failures
                    }
                }
            }

            Session::flash('success', 'Course "' . htmlspecialchars($title) . '" created successfully!');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        Session::flash('error', 'Failed to save the course. Please try again.');
        $this->redirect(BASE_URL . '/instructor/create-course');
    }

    /* ── Students ───────────────────────────────────────────── */

    public function students(): void
    {
        $this->guard();

        $students = [];
        try {
            $students = (new \App\Models\Enrollment())->studentsForInstructor((int) Auth::id());
        } catch (\Throwable) {
            $students = [];
        }

        $this->view('instructor/students', [
            'title'    => 'My Students',
            'layout'   => 'instructor-layout',
            'page'     => 'students',
            'user'     => Auth::user(),
            'students' => $students,
        ]);
    }

    public function courseProgress(): void
    {
        $this->guard();

        $courseId = (int)$this->request->get('course', 0);
        $course = (new Course())->find($courseId);
        if (!$course || (!Auth::isAdmin() && (int)$course['instructor_id'] !== (int)Auth::id())) {
            Session::flash('error', 'Course not found or access denied.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $enrollmentModel = new Enrollment();
        $progressService = new ProgressService();
        $quizService = new QuizService();
        $quizLessons = (new CourseLesson())->quizzesForCourse($courseId);
        $students = $enrollmentModel->studentsForCourse($courseId);

        foreach ($students as &$student) {
            try {
                $student['progress_state'] = $progressService->syncEnrollment((int)$student['student_id'], $courseId);
            } catch (\Throwable) {
                $student['progress_state'] = null;
            }

            $student['quiz_summaries'] = [];
            foreach ($quizLessons as $quiz) {
                $student['quiz_summaries'][] = [
                    'quiz' => $quiz,
                    'summary' => $quizService->attemptSummary((int)$student['student_id'], $quiz),
                ];
            }
        }
        unset($student);

        $this->view('instructor/course-progress', [
            'title' => 'Course Progress',
            'layout' => 'instructor-layout',
            'page' => 'students',
            'user' => Auth::user(),
            'course' => $course,
            'students' => $students,
            'quiz_lessons' => $quizLessons,
        ]);
    }

    /* ── Profile ────────────────────────────────────────────── */

    public function profile(): void
    {
        $this->guard();

        $user = Auth::user();
        $coursesCount  = 0;
        $studentsCount = 0;

        try {
            $courses = (new Course())->forInstructor((int) $user['id']);
            $coursesCount  = count($courses);
            $studentsCount = array_sum(array_column($courses, 'total_students'));
        } catch (\Throwable) {
            $coursesCount  = 0;
            $studentsCount = 0;
        }

        $this->view('instructor/profile', [
            'title'        => 'My Profile',
            'layout'       => 'instructor-layout',
            'page'         => 'profile',
            'user'         => $user,
            'coursesCount' => $coursesCount,
            'studentsCount'=> $studentsCount,
        ]);
    }

    public function updateProfile(): void
    {
        $this->guard();

        $user = Auth::user();
        if (empty($user['id'])) {
            $this->redirect(BASE_URL . '/instructor/profile');
            return;
        }

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName  = trim($_POST['last_name'] ?? '');
        $email     = strtolower(trim($_POST['email'] ?? ''));
        $phone     = trim($_POST['phone'] ?? '');
        $country   = trim($_POST['country'] ?? '');
        $bio       = trim($_POST['bio'] ?? '');

        $errors = [];
        if ($firstName === '') {
            $errors[] = 'First name is required.';
        }
        if ($lastName === '') {
            $errors[] = 'Last name is required.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        $passwordUpdate = !empty($_POST['current_password']) || !empty($_POST['new_password']) || !empty($_POST['confirm_password']);

        if ($passwordUpdate) {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword     = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
                $errors[] = 'All password fields are required to change your password.';
            } elseif ($newPassword !== $confirmPassword) {
                $errors[] = 'New passwords do not match.';
            } elseif (strlen($newPassword) < 8) {
                $errors[] = 'New password must be at least 8 characters.';
            }
        }

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            $this->redirect(BASE_URL . '/instructor/profile');
            return;
        }

        $userModel = new User();
        $existing  = $userModel->findByEmail($email);
        if ($existing && (int)$existing['id'] !== (int)$user['id']) {
            Session::flash('error', 'That email address is already in use.');
            $this->redirect(BASE_URL . '/instructor/profile');
            return;
        }

        $updateData = [
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'email'      => $email,
            'phone'      => $phone !== '' ? $phone : null,
            'country'    => $country !== '' ? $country : null,
            'bio'        => $bio !== '' ? $bio : null,
        ];

        if ($passwordUpdate) {
            $userRecord = $userModel->find((int)$user['id']);
            if (!$userRecord || !password_verify($_POST['current_password'] ?? '', $userRecord['password'])) {
                Session::flash('error', 'Current password is incorrect.');
                $this->redirect(BASE_URL . '/instructor/profile');
                return;
            }

            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $updated = $userModel->update((int)$user['id'], array_filter($updateData, fn($value) => $value !== null || $value === ''));
        if (!$updated) {
            Session::flash('error', 'Unable to update profile. Please try again.');
            $this->redirect(BASE_URL . '/instructor/profile');
            return;
        }

        $freshUser = $userModel->find((int)$user['id']);
        Auth::login($freshUser);

        Session::flash('success', 'Profile updated successfully.');
        $this->redirect(BASE_URL . '/instructor/profile');
    }

    /* ── Settings ───────────────────────────────────────────── */

    public function settings(): void
    {
        $this->guard();

        $this->view('instructor/settings', [
            'title'  => 'Settings',
            'layout' => 'instructor-layout',
            'page'   => 'settings',
            'user'   => Auth::user(),
        ]);
    }

    public function updateSettings(): void
    {
        $this->guard();
        Session::flash('success', 'Settings saved.');
        $this->redirect(BASE_URL . '/instructor/settings');
    }
}
