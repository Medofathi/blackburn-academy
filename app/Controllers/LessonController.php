<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\CourseSection;
use App\Models\LessonBlock;
use App\Models\LessonNote;
use App\Models\LessonResource;
use App\Services\CurriculumService;
use App\Services\QuizService;

class LessonController extends Controller
{
    private function guard(): void
    {
        \App\Middleware\InstructorMiddleware::handle();
    }

    private function logLessonDeleteDebug(array $payload): void
    {
        $logDir = BASE_PATH . '/storage/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $logFile = $logDir . '/lesson_delete_debug.log';
        file_put_contents($logFile, '[' . date('c') . '] ' . json_encode($payload) . "\n", FILE_APPEND);
    }

    private function logLessonCreateDebug(array $payload): void
    {
        $logDir = BASE_PATH . '/storage/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $logFile = $logDir . '/lesson_create_debug.log';
        $entry = [
            'timestamp' => date('c'),
            'request_method' => $_SERVER['REQUEST_METHOD'] ?? null,
            'request_uri' => $_SERVER['REQUEST_URI'] ?? null,
            'ajax' => $this->request->ajax(),
            'payload' => $payload,
        ];

        file_put_contents(
            $logFile,
            json_encode($entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR) . PHP_EOL,
            FILE_APPEND
        );
    }

    private function parseQuizUploadContent(?array $file, ?string &$error): ?string
    {
        $error = null;
        if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }

        $tmpName = $file['tmp_name'] ?? null;
        if (empty($tmpName) || !is_file($tmpName)) {
            $error = 'Uploaded quiz file is invalid.';
            return null;
        }

        $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
        $mime = mime_content_type($tmpName) ?: '';
        $content = file_get_contents($tmpName);
        if ($content === false) {
            $error = 'Unable to read uploaded quiz file.';
            return null;
        }

        if ($ext === 'json' || stripos($mime, 'json') !== false) {
            $decoded = json_decode($content, true);
            if (!is_array($decoded)) {
                $error = 'Quiz JSON file was not valid JSON.';
                return null;
            }
            if (isset($decoded['questions']) && is_array($decoded['questions'])) {
                $decoded = $decoded['questions'];
            }
            if (empty($decoded)) {
                $error = 'Quiz JSON file contains no questions.';
                return null;
            }
            return json_encode(array_values($decoded));
        }

        if ($ext === 'csv' || stripos($mime, 'csv') !== false || stripos($mime, 'text/plain') !== false) {
            $rows = [];
            $handle = fopen($tmpName, 'r');
            if ($handle === false) {
                $error = 'Unable to open CSV quiz file.';
                return null;
            }
            $headers = fgetcsv($handle);
            if ($headers === false) {
                fclose($handle);
                $error = 'CSV quiz file is empty.';
                return null;
            }
            $headers = array_map(function ($h) {
                return strtolower(trim((string)$h));
            }, $headers);
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) === 0) {
                    continue;
                }
                $item = [];
                foreach ($headers as $index => $header) {
                    $item[$header] = isset($row[$index]) ? trim((string)$row[$index]) : null;
                }
                $rows[] = $item;
            }
            fclose($handle);
            if (empty($rows)) {
                $error = 'CSV quiz file contains no questions.';
                return null;
            }
            $questions = [];
            foreach ($rows as $row) {
                $questionText = trim((string)($row['question'] ?? $row['text'] ?? ''));
                if ($questionText === '') {
                    continue;
                }
                $options = [];
                foreach (['option_a','option_b','option_c','option_d','a','b','c','d'] as $optionKey) {
                    if (!empty($row[$optionKey])) {
                        $letter = substr($optionKey, -1);
                        $options[$letter] = $row[$optionKey];
                    }
                }
                if (empty($options)) {
                    $error = 'CSV quiz file must include option_a / option_b / option_c / option_d columns.';
                    return null;
                }
                $correct = trim((string)($row['correct'] ?? $row['answer'] ?? ''));
                if ($correct === '') {
                    $error = 'CSV quiz file must include a correct answer column.';
                    return null;
                }
                $questions[] = [
                    'question' => $questionText,
                    'options'  => $options,
                    'correct'  => $correct,
                ];
            }
            if (empty($questions)) {
                $error = 'CSV quiz file contains no valid questions.';
                return null;
            }
            return json_encode(array_values($questions));
        }

        $error = 'Unsupported quiz file format. Use CSV or JSON.';
        return null;
    }

    private function parseModuleQuizPayload(array $post, array $files, ?string &$error): ?string
    {
        $error = null;
        $rawQuiz = trim((string)($post['module_quiz_json'] ?? ''));
        if ($rawQuiz !== '') {
            $decoded = json_decode($rawQuiz, true);
            if (!is_array($decoded)) {
                $error = 'Module quiz JSON is invalid. Please provide valid JSON array.';
                return null;
            }
            if (isset($decoded['questions']) && is_array($decoded['questions'])) {
                $decoded = $decoded['questions'];
            }
            return json_encode($decoded);
        }

        if (!empty($files['module_quiz_file']) && ($files['module_quiz_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            return $this->parseQuizUploadContent($files['module_quiz_file'], $error);
        }

        return null;
    }

    private function saveModuleQuizLesson(int $courseId, int $moduleId, string $quizContent): array
    {
        $lessonModel = new CourseLesson();
        $existingQuiz = $lessonModel->findQuizForSection($moduleId);

        $lessonData = [
            'course_id'   => $courseId,
            'section_id'  => $moduleId,
            'title'       => 'Module Quiz',
            'description' => 'Quiz for this module',
            'lesson_type' => 'quiz',
            'content'     => $quizContent,
            'duration'    => '0m',
            'is_preview'  => 0,
            'status'      => 'published',
        ];

        if ($existingQuiz) {
            $lessonModel->updateLesson((int)$existingQuiz['id'], $lessonData);
            return ['created' => false, 'lesson_id' => (int)$existingQuiz['id']];
        }

        $slugBase = 'module-quiz';
        $slug = $slugBase;
        $i = 1;
        while ($lessonModel->findBySlug($courseId, $slug)) {
            $slug = $slugBase . '-' . $i++;
        }

        $lessonData['slug'] = $slug;
        $lessonModel->createLesson($lessonData);

        return ['created' => true, 'lesson_id' => (int)$lessonModel->getLastInsertId()];
    }

    public function curriculum(): void
    {
        $this->guard();

        $courseId      = (int) $this->request->get('course', 0);
        $courseModel   = new Course();
        $sectionModel  = new CourseSection();
        $lessonModel   = new CourseLesson();

        $course = $courseModel->find($courseId);

        if ($courseId <= 0 || !$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Course not found or access denied.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $sections = $sectionModel->allForCourse($courseId);
        $lessons  = $lessonModel->allForCourse($courseId);

        $groupedLessons = [];
        $moduleQuizMap = [];
        foreach ($lessons as $lesson) {
            $sectionKey = $lesson['section_id'] === null ? 0 : (int)$lesson['section_id'];
            $groupedLessons[$sectionKey][] = $lesson;
            if (($lesson['lesson_type'] ?? '') === 'quiz' && !empty($lesson['section_id'])) {
                $moduleQuizMap[(int)$lesson['section_id']] = $lesson;
            }
        }

        $this->view('instructor/curriculum', [
            'title'         => 'Manage Curriculum',
            'layout'        => 'instructor-layout',
            'page'          => 'courses',
            'course'        => $course,
            'sections'      => $sections,
            'lessons'       => $groupedLessons,
            'moduleQuizMap' => $moduleQuizMap,
        ]);
    }

    public function createSection(): void
    {
        $this->guard();

        $courseId    = (int)($this->request->post('course_id') ?? 0);
        $title       = trim((string)($this->request->post('title') ?? ''));
        $description = trim((string)($this->request->post('description') ?? ''));
        $token       = trim((string)($this->request->post('_csrf') ?? ''));

        if (!Session::verifyCsrf($token)) {
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Invalid CSRF token.'], 400);
                return;
            }
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/instructor/curriculum?course=' . $courseId);
            return;
        }

        if ($courseId === 0 || $title === '') {
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Module title and course are required.'], 400);
                return;
            }
            Session::flash('error', 'Module title and course are required.');
            $this->redirect(BASE_URL . '/instructor/curriculum?course=' . $courseId);
            return;
        }

        $service = new CurriculumService();
        $module = $service->createModule($courseId, $title, $description ?: null);
        $quizError = null;
        $quizContent = null;

        if ($module) {
            $quizContent = $this->parseModuleQuizPayload($_POST, $_FILES, $quizError);
            if ($quizContent !== null && empty($quizError)) {
                try {
                    $this->saveModuleQuizLesson($courseId, (int)$module['id'], $quizContent);
                    if ($quizError === null) {
                        $quizError = '';
                    }
                } catch (\Throwable $e) {
                    $quizError = 'Module created, but quiz lesson could not be created.';
                }
            }
        }

        if ($this->request->ajax()) {
            if (!$module) {
                $this->json(['success' => false, 'message' => 'Unable to create module.'], 500);
                return;
            }
            $response = ['success' => true, 'module' => $module];
            if (!empty($quizError)) {
                $response['warning'] = $quizError;
            }
            $this->json($response);
            return;
        }

        if ($quizError !== null && $quizError !== '') {
            Session::flash('warning', $quizError);
        } else {
            Session::flash('success', 'Module created successfully.');
        }
        $this->redirect(BASE_URL . '/instructor/curriculum?course=' . $courseId);
    }

    public function saveModuleQuiz(): void
    {
        $this->guard();

        $token    = trim((string)($this->request->post('_csrf') ?? ''));
        $moduleId = (int)($this->request->post('module_id') ?? 0);

        if (!Session::verifyCsrf($token)) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        if ($moduleId <= 0) {
            Session::flash('error', 'Invalid module selected.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $sectionModel = new CourseSection();
        $module = $sectionModel->findById($moduleId);
        if (!$module) {
            Session::flash('error', 'Module not found.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find((int)$module['course_id']);
        if (!$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Access denied.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $quizError = null;
        $quizContent = $this->parseModuleQuizPayload($_POST, $_FILES, $quizError);

        if ($quizContent === null && $quizError === null) {
            Session::flash('warning', 'Please provide quiz JSON or upload a quiz file.');
            $this->redirect(BASE_URL . '/instructor/curriculum?course=' . (int)$course['id']);
            return;
        }

        if ($quizContent !== null && empty($quizError)) {
            $this->saveModuleQuizLesson((int)$course['id'], $moduleId, $quizContent);
            Session::flash('success', 'Module quiz saved successfully.');
        } else {
            Session::flash('error', $quizError ?: 'Unable to save the module quiz.');
        }

        $this->redirect(BASE_URL . '/instructor/curriculum?course=' . (int)$course['id']);
    }

        public function editQuiz(): void
    {
        $this->guard();

        $lessonId = (int)$this->request->get('lesson', 0);
        $lesson = (new CourseLesson())->findById($lessonId);
        if (!$lesson || ($lesson['lesson_type'] ?? '') !== 'quiz') {
            Session::flash('error', 'Quiz lesson not found.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $course = (new Course())->find((int)$lesson['course_id']);
        if (!$course || (!Auth::isAdmin() && (int)$course['instructor_id'] !== (int)Auth::id())) {
            Session::flash('error', 'Course not found or access denied.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        try {
            $questions = (new QuizService())->questionsForLesson($lesson);
        } catch (\Throwable $exception) {
            $questions = [];
            Session::flash('warning', $exception->getMessage());
        }

        $this->view('instructor/edit-quiz', [
            'title' => 'Edit Quiz',
            'layout' => 'instructor-layout',
            'page' => 'courses',
            'user' => Auth::user(),
            'course' => $course,
            'lesson' => $lesson,
            'questions' => $questions,
        ]);
    }

    public function updateQuiz(): void
    {
        $this->guard();

        $lessonId = (int)($this->request->post('lesson_id') ?? 0);
        $token = trim((string)($this->request->post('_csrf') ?? ''));

        if (!Session::verifyCsrf($token)) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/instructor/curriculum/quiz/edit?lesson=' . $lessonId);
            return;
        }

        $lesson = (new CourseLesson())->findById($lessonId);
        if (!$lesson || ($lesson['lesson_type'] ?? '') !== 'quiz') {
            Session::flash('error', 'Quiz lesson not found.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $course = (new Course())->find((int)$lesson['course_id']);
        if (!$course || (!Auth::isAdmin() && (int)$course['instructor_id'] !== (int)Auth::id())) {
            Session::flash('error', 'Course not found or access denied.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $rawQuestions = trim((string)($this->request->post('questions_json') ?? ''));
        $questions = json_decode($rawQuestions, true);
        if (!is_array($questions)) {
            Session::flash('error', 'The quiz questions could not be read. Please review the question fields and try again.');
            $this->redirect(BASE_URL . '/instructor/curriculum/quiz/edit?lesson=' . $lessonId);
            return;
        }

        try {
            (new QuizService())->saveQuiz($lessonId, $questions, [
                'quiz_pass_mark' => (int)($this->request->post('quiz_pass_mark') ?? 80),
                'quiz_max_attempts' => (int)($this->request->post('quiz_max_attempts') ?? 0),
                'quiz_show_feedback' => (bool)$this->request->post('quiz_show_feedback'),
                'quiz_randomize' => (bool)$this->request->post('quiz_randomize'),
                'is_required' => (bool)$this->request->post('is_required'),
                'status' => (string)($this->request->post('status') ?? 'published'),
            ]);
            Session::flash('success', 'Quiz questions and settings updated successfully.');
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
            $this->redirect(BASE_URL . '/instructor/curriculum/quiz/edit?lesson=' . $lessonId);
            return;
        }

        $this->redirect(BASE_URL . '/instructor/curriculum?course=' . (int)$course['id']);
    }

    public function renameSection(): void

    {
        $this->guard();

        $id    = (int)($this->request->post('id') ?? 0);
        $title = trim((string)($this->request->post('title') ?? ''));
        $token = trim((string)($this->request->post('_csrf') ?? ''));

        if (!Session::verifyCsrf($token)) {
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Invalid CSRF token.'], 400);
                return;
            }
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        if ($id === 0 || $title === '') {
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Invalid module data.'], 400);
                return;
            }
            Session::flash('error', 'Invalid module data.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $updated = (new CourseSection())->updateSection($id, ['title' => $title]);

        if ($this->request->ajax()) {
            $this->json(['success' => (bool)$updated]);
            return;
        }

        Session::flash('success', 'Module renamed.');
        $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
    }

    public function deleteSection(): void
    {
        $this->guard();

        $id       = (int)($this->request->post('id') ?? 0);
        $courseId = (int)($this->request->post('course_id') ?? 0);
        $token    = trim((string)($this->request->post('_csrf') ?? ''));

        if (!Session::verifyCsrf($token)) {
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Invalid CSRF token.'], 400);
                return;
            }
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        if ($id === 0) {
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Invalid module.'], 400);
                return;
            }
            Session::flash('error', 'Invalid module.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $sectionModel = new CourseSection();
        $lessonModel  = new CourseLesson();
        $sectionModel->deleteSection($id);

        $lessons = $lessonModel->allForSection($id);
        foreach ($lessons as $lesson) {
            $lessonModel->deleteLesson((int)$lesson['id']);
        }

        if ($this->request->ajax()) {
            $this->json(['success' => true]);
            return;
        }

        Session::flash('success', 'Module deleted along with its lessons.');
        $this->redirect($courseId > 0 ? BASE_URL . '/instructor/curriculum?course=' . $courseId : ($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses'));
    }

    public function createLesson(): void
    {
        $this->guard();

        $courseId    = (int)($this->request->post('course_id') ?? 0);
        $sectionId   = (int)($this->request->post('section_id') ?? 0);
        $title       = trim((string)($this->request->post('title') ?? ''));
        $description = trim((string)($this->request->post('description') ?? ''));
        $lessonType  = trim((string)($this->request->post('lesson_type') ?? 'text'));
        $slug        = trim((string)($this->request->post('slug') ?? ''));
        $token       = trim((string)($this->request->post('_csrf') ?? ''));

        if (!Session::verifyCsrf($token)) {
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Invalid CSRF token.'], 400);
                return;
            }
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/instructor/curriculum?course=' . $courseId);
            return;
        }

        if ($courseId === 0 || $title === '' || $lessonType === '') {
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Lesson title and type are required.'], 400);
                return;
            }
            Session::flash('error', 'Lesson title and type are required.');
            $this->redirect(BASE_URL . '/instructor/curriculum?course=' . $courseId);
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find($courseId);
        if (!$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Course not found or access denied.'], 403);
                return;
            }
            Session::flash('error', 'Course not found or access denied.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        if ($slug === '') {
            $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $title));
        }

        $lessonModel = new CourseLesson();
        $slugBase    = $slug;
        $i           = 1;
        while ($lessonModel->findBySlug($courseId, $slug)) {
            $slug = $slugBase . '-' . $i++;
        }

        $content = $this->request->post('content') !== null ? trim((string)$this->request->post('content')) : null;
        if ($lessonType === 'quiz') {
            $quizContent = $this->parseQuizUploadContent($_FILES['quiz_file'] ?? null, $uploadError);
            if ($uploadError !== null) {
                if ($this->request->ajax()) {
                    $this->json(['success' => false, 'message' => $uploadError], 400);
                    return;
                }
                Session::flash('error', $uploadError);
                $this->redirect(BASE_URL . '/instructor/curriculum?course=' . $courseId);
                return;
            }
            if ($quizContent !== null) {
                $content = $quizContent;
            }
        }

        $data = [
            'course_id'    => $courseId,
            'section_id'   => $sectionId ?: null,
            'title'        => $title,
            'slug'         => $slug,
            'description'  => $description ?: null,
            'lesson_type'  => $lessonType,
            'content'      => $content,
            'video_type'   => $this->request->post('video_type'),
            'video_url'    => $this->request->post('video_url'),
            'duration'     => trim((string)($this->request->post('duration') ?? '')),
            'is_preview'   => isset($_POST['is_preview']) ? 1 : 0,
            'status'       => in_array($this->request->post('status') ?? 'draft', ['draft','published'], true) ? $this->request->post('status') : 'draft',
            'ai_enabled'   => isset($_POST['ai_enabled']) ? 1 : 0,
            'ai_prompt'    => trim((string)($this->request->post('ai_prompt') ?? '')) ?: null,
            'ai_context'   => trim((string)($this->request->post('ai_context') ?? '')) ?: null,
        ];

        if (!empty($_FILES['video_file']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
            $uploadFile = $_FILES['video_file'];
            $allowed    = ['video/mp4','video/quicktime','video/x-msvideo'];
            $mime       = mime_content_type($uploadFile['tmp_name']);

            if (in_array($mime, $allowed, true)) {
                $videoName = time() . '_' . bin2hex(random_bytes(6)) . '.' . pathinfo($uploadFile['name'], PATHINFO_EXTENSION);
                $destDir   = BASE_PATH . '/public/assets/uploads/videos';
                if (!is_dir($destDir)) {
                    mkdir($destDir, 0755, true);
                }
                move_uploaded_file($uploadFile['tmp_name'], $destDir . '/' . $videoName);
                $data['video_file'] = $videoName;
                $data['video_type'] = 'upload';
            }
        }

        if (!empty($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $uploadFile = $_FILES['thumbnail'];
            $allowed    = ['image/jpeg','image/png','image/webp'];
            $mime       = mime_content_type($uploadFile['tmp_name']);

            if (in_array($mime, $allowed, true)) {
                $imgName = time() . '_' . bin2hex(random_bytes(6)) . '.' . pathinfo($uploadFile['name'], PATHINFO_EXTENSION);
                $destDir = BASE_PATH . '/public/assets/uploads/images';
                if (!is_dir($destDir)) {
                    mkdir($destDir, 0755, true);
                }
                move_uploaded_file($uploadFile['tmp_name'], $destDir . '/' . $imgName);
                $data['thumbnail'] = $imgName;
            }
        }

        if (!empty($_FILES['gallery_images'])) {
            $saved = [];
            foreach ($_FILES['gallery_images']['tmp_name'] as $idx => $tmp) {
                if (empty($tmp) || $_FILES['gallery_images']['error'][$idx] !== UPLOAD_ERR_OK) continue;
                $mime = mime_content_type($tmp);
                $allowed = ['image/jpeg','image/png','image/webp'];
                if (!in_array($mime, $allowed, true)) continue;
                $origName = $_FILES['gallery_images']['name'][$idx];
                $imgName = time() . '_' . bin2hex(random_bytes(6)) . '.' . pathinfo($origName, PATHINFO_EXTENSION);
                $destDir = BASE_PATH . '/public/assets/uploads/images';
                if (!is_dir($destDir)) mkdir($destDir, 0755, true);
                move_uploaded_file($tmp, $destDir . '/' . $imgName);
                $saved[] = $imgName;
            }
            if (!empty($saved)) {
                $data['gallery_images'] = json_encode($saved);
            }
        }

        $this->logLessonCreateDebug([
            'phase' => 'create_attempt',
            'course_id' => $courseId,
            'section_id' => $sectionId,
            'title' => $title,
            'lesson_type' => $lessonType,
            'data' => $data,
            'files' => [
                'video_file' => !empty($_FILES['video_file']) ? [
                    'name' => $_FILES['video_file']['name'] ?? null,
                    'error' => $_FILES['video_file']['error'] ?? null,
                    'size' => $_FILES['video_file']['size'] ?? null,
                ] : null,
                'thumbnail' => !empty($_FILES['thumbnail']) ? [
                    'name' => $_FILES['thumbnail']['name'] ?? null,
                    'error' => $_FILES['thumbnail']['error'] ?? null,
                    'size' => $_FILES['thumbnail']['size'] ?? null,
                ] : null,
                'gallery_images' => !empty($_FILES['gallery_images']) ? [
                    'count' => is_array($_FILES['gallery_images']['name'] ?? null) ? count($_FILES['gallery_images']['name']) : null,
                    'errors' => $_FILES['gallery_images']['error'] ?? null,
                ] : null,
            ],
        ]);

        try {
            $created = $lessonModel->createLesson($data);
        } catch (\Throwable $e) {
            $this->logLessonCreateDebug([
                'phase' => 'create_exception',
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            if ($this->request->ajax()) {
                $responsePayload = ['success' => false, 'message' => 'Unable to create lesson. Please try again.'];
                $this->logLessonCreateDebug(['phase' => 'ajax_response', 'status_code' => 500, 'response_body' => $responsePayload]);
                $this->json($responsePayload, 500);
                return;
            }

            Session::flash('error', 'Unable to create lesson. Please try again.');
            $this->redirect(BASE_URL . '/instructor/curriculum?course=' . $courseId);
            return;
        }

        if (!$created) {
            $this->logLessonCreateDebug([
                'phase' => 'create_failed',
                'message' => 'Lesson creation returned false.',
                'data' => $data,
            ]);

            if ($this->request->ajax()) {
                $responsePayload = ['success' => false, 'message' => 'Unable to create lesson. Please try again.'];
                $this->logLessonCreateDebug(['phase' => 'ajax_response', 'status_code' => 500, 'response_body' => $responsePayload]);
                $this->json($responsePayload, 500);
                return;
            }
            Session::flash('error', 'Unable to create lesson. Please try again.');
            $this->redirect(BASE_URL . '/instructor/curriculum?course=' . $courseId);
            return;
        }

        $lesson = $lessonModel->findById((int)$lessonModel->getLastInsertId());
        if ($this->request->ajax()) {
            if (!$lesson) {
                $responsePayload = ['success' => false, 'message' => 'Lesson was not found after creation.'];
                $this->logLessonCreateDebug(['phase' => 'ajax_response', 'status_code' => 500, 'response_body' => $responsePayload, 'lesson_id' => $lessonModel->getLastInsertId()]);
                $this->json($responsePayload, 500);
                return;
            }

            $responsePayload = ['success' => true, 'lesson' => $lesson];
            $this->logLessonCreateDebug(['phase' => 'ajax_response', 'status_code' => 200, 'response_body' => $responsePayload]);
            $this->json($responsePayload);
            return;
        }

        Session::flash('success', 'Lesson created successfully.');
        $this->redirect(BASE_URL . '/instructor/curriculum?course=' . $courseId);
    }

    public function updateLesson(): void
    {
        $this->guard();

        $token       = trim((string)($this->request->post('_csrf') ?? ''));
        $id          = (int)($_POST['id'] ?? 0);
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $lessonType  = trim($_POST['lesson_type'] ?? 'text');
        $status      = in_array($_POST['status'] ?? 'draft', ['draft','published'], true) ? $_POST['status'] : 'draft';

        if (!Session::verifyCsrf($token)) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        if ($id === 0 || $title === '') {
            Session::flash('error', 'Invalid lesson data.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $lessonModel = new CourseLesson();
        $lesson      = $lessonModel->findById($id);

        if (!$lesson) {
            Session::flash('error', 'Lesson not found.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find((int)$lesson['course_id']);
        if (!$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Access denied.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $sectionId = isset($_POST['section_id']) ? (int)$_POST['section_id'] : (int)$lesson['section_id'];
        if ($sectionId === 0) {
            $sectionId = null;
        }

        $content = isset($_POST['content']) ? trim((string)$_POST['content']) : null;
        if ($lessonType === 'quiz') {
            $quizContent = $this->parseQuizUploadContent($_FILES['quiz_file'] ?? null, $uploadError);
            if ($uploadError !== null) {
                Session::flash('error', $uploadError);
                $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
                return;
            }
            if ($quizContent !== null) {
                $content = $quizContent;
            }
        }

        $data = [
            'title'        => $title,
            'description'  => $description ?: null,
            'lesson_type'  => $lessonType,
            'content'      => $content,
            'video_type'   => $_POST['video_type'] ?? null,
            'video_url'    => $_POST['video_url'] ?? null,
            'duration'     => trim($_POST['duration'] ?? ''),
            'is_preview'   => isset($_POST['is_preview']) ? 1 : 0,
            'status'       => $status,
            'section_id'   => $sectionId,
            'ai_enabled'   => isset($_POST['ai_enabled']) ? 1 : 0,
            'ai_prompt'    => trim((string)($_POST['ai_prompt'] ?? '')) ?: null,
            'ai_context'   => trim((string)($_POST['ai_context'] ?? '')) ?: null,
        ];

        if (!empty($_FILES['video_file']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
            $uploadFile = $_FILES['video_file'];
            $allowed    = ['video/mp4','video/quicktime','video/x-msvideo'];
            $mime       = mime_content_type($uploadFile['tmp_name']);

            if (in_array($mime, $allowed, true)) {
                $videoName = time() . '_' . bin2hex(random_bytes(6)) . '.' . pathinfo($uploadFile['name'], PATHINFO_EXTENSION);
                $destDir   = BASE_PATH . '/public/assets/uploads/videos';
                if (!is_dir($destDir)) {
                    mkdir($destDir, 0755, true);
                }
                move_uploaded_file($uploadFile['tmp_name'], $destDir . '/' . $videoName);
                $data['video_file'] = $videoName;
                $data['video_type'] = 'upload';
            }
        }

        // Thumbnail upload (update)
        if (!empty($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $uploadFile = $_FILES['thumbnail'];
            $allowed    = ['image/jpeg','image/png','image/webp'];
            $mime       = mime_content_type($uploadFile['tmp_name']);

            if (in_array($mime, $allowed, true)) {
                $imgName = time() . '_' . bin2hex(random_bytes(6)) . '.' . pathinfo($uploadFile['name'], PATHINFO_EXTENSION);
                $destDir = BASE_PATH . '/public/assets/uploads/images';
                if (!is_dir($destDir)) {
                    mkdir($destDir, 0755, true);
                }
                move_uploaded_file($uploadFile['tmp_name'], $destDir . '/' . $imgName);
                $data['thumbnail'] = $imgName;
            }
        }

        // Gallery images (multiple) (update)
        if (!empty($_FILES['gallery_images'])) {
            $existing = [];
            if (!empty($lesson['gallery_images'])) {
                $decoded = json_decode($lesson['gallery_images'], true);
                if (is_array($decoded)) $existing = $decoded;
            }
            $saved = $existing;
            foreach ($_FILES['gallery_images']['tmp_name'] as $idx => $tmp) {
                if (empty($tmp) || $_FILES['gallery_images']['error'][$idx] !== UPLOAD_ERR_OK) continue;
                $mime = mime_content_type($tmp);
                $allowed = ['image/jpeg','image/png','image/webp'];
                if (!in_array($mime, $allowed, true)) continue;
                $origName = $_FILES['gallery_images']['name'][$idx];
                $imgName = time() . '_' . bin2hex(random_bytes(6)) . '.' . pathinfo($origName, PATHINFO_EXTENSION);
                $destDir = BASE_PATH . '/public/assets/uploads/images';
                if (!is_dir($destDir)) mkdir($destDir, 0755, true);
                move_uploaded_file($tmp, $destDir . '/' . $imgName);
                $saved[] = $imgName;
            }
            if (!empty($saved)) {
                $data['gallery_images'] = json_encode(array_values($saved));
            }
        }

        $lessonModel->updateLesson($id, $data);

        Session::flash('success', 'Lesson updated successfully.');
        $this->redirect(BASE_URL . '/instructor/curriculum?course=' . (int)$lesson['course_id']);
    }

    public function editLesson(): void
    {
        $this->guard();

        $lessonId = (int) $this->request->get('lesson', 0);
        if ($lessonId <= 0) {
            Session::flash('error', 'Invalid lesson.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $lessonModel = new CourseLesson();
        $lesson = $lessonModel->findById($lessonId);
        if (!$lesson) {
            Session::flash('error', 'Lesson not found.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find((int)$lesson['course_id']);
        if (!$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Access denied.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        $sections = (new CourseSection())->allForCourse((int)$course['id']);

        $noteModel = new LessonNote();
        $notes = $noteModel->forLesson($lessonId);

        $resourceModel = new LessonResource();
        $resources = $resourceModel->forLesson($lessonId);

        $this->view('instructor/edit-lesson', [
            'title'     => 'Edit Lesson',
            'layout'    => 'instructor-layout',
            'page'      => 'courses',
            'course'    => $course,
            'lesson'    => $lesson,
            'sections'  => $sections,
            'notes'     => $notes,
            'resources' => $resources,
        ]);
    }

    public function deleteLesson(): void
    {
        $this->guard();

        $id    = (int)($this->request->post('id') ?? $this->request->post('lesson_id') ?? 0);
        $token = trim((string)($this->request->post('_csrf') ?? ''));

        $this->logLessonDeleteDebug([
            'method' => $this->request->method(),
            'path' => $this->request->path(),
            'post' => $_POST,
            'id' => $id,
            '_csrf' => $token,
            'ajax' => $this->request->ajax(),
        ]);

        if (!Session::verifyCsrf($token)) {
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Invalid CSRF token.'], 400);
                return;
            }
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        if ($id === 0) {
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Invalid lesson.'], 400);
                return;
            }
            Session::flash('error', 'Invalid lesson.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $lessonModel = new CourseLesson();
        $lesson      = $lessonModel->findById($id);

        if (!$lesson) {
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Lesson not found.'], 404);
                return;
            }
            Session::flash('error', 'Lesson not found.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find((int)$lesson['course_id']);
        if (!$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Access denied.'], 403);
                return;
            }
            Session::flash('error', 'Access denied.');
            $this->redirect(BASE_URL . '/instructor/courses');
            return;
        }

        try {
            $deleted = $lessonModel->deleteLesson($id);
        } catch (\Throwable $e) {
            $this->logLessonDeleteDebug([
                'error' => 'exception',
                'message' => $e->getMessage(),
                'id' => $id,
                'lesson' => $lesson,
            ]);
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Unable to delete lesson.'], 500);
                return;
            }
            Session::flash('error', 'Unable to delete lesson.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        if (!$deleted) {
            $this->logLessonDeleteDebug([
                'error' => 'delete_failed',
                'id' => $id,
                'lesson' => $lesson,
            ]);
            if ($this->request->ajax()) {
                $this->json(['success' => false, 'message' => 'Unable to delete lesson.'], 500);
                return;
            }
            Session::flash('error', 'Unable to delete lesson.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        if ($this->request->ajax()) {
            $this->json(['success' => true]);
            return;
        }

        Session::flash('success', 'Lesson deleted successfully.');
        $this->redirect(BASE_URL . '/instructor/curriculum?course=' . (int)$lesson['course_id']);
    }

    public function reorderSections(): void
    {
        $this->guard();

        $token = trim((string)($this->request->post('_csrf') ?? ''));
        if (!Session::verifyCsrf($token)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token.'], 400);
            return;
        }

        $order = $this->request->post('order', []);
        if (!is_array($order)) {
            $this->json(['success' => false, 'message' => 'Invalid order format.'], 400);
            return;
        }

        $sectionModel = new CourseSection();
        $success      = $sectionModel->reorder($order);

        $this->json(['success' => $success]);
    }

    public function reorderLessons(): void
    {
        $this->guard();

        $token = trim((string)($this->request->post('_csrf') ?? ''));
        if (!Session::verifyCsrf($token)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token.'], 400);
            return;
        }

        $sectionOrders = $this->request->post('section_orders', []);
        if (!is_array($sectionOrders)) {
            $this->json(['success' => false, 'message' => 'Invalid order format.'], 400);
            return;
        }

        $lessonModel = new CourseLesson();
        $success     = $lessonModel->reorderForSections($sectionOrders);

        $this->json(['success' => $success]);
    }

    /* ── Lesson Notes Management ────────────────────────────── */

    public function createNote(): void
    {
        $this->guard();

        // Unconditional debug log for incoming note create requests
        $logDir = BASE_PATH . '/storage/logs';
        if (!is_dir($logDir)) mkdir($logDir, 0755, true);
        $logFile = $logDir . '/debug_note_create.log';
        $raw = @file_get_contents('php://input');
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $data = [
            'time' => date('c'),
            'method' => $this->request->method(),
            'path' => $this->request->path(),
            'route_params' => $this->request->routeParams(),
            'server' => [
                'content_length' => $_SERVER['CONTENT_LENGTH'] ?? null,
                'content_type' => $_SERVER['CONTENT_TYPE'] ?? null,
            ],
            'headers' => $headers,
            'post' => $_POST,
            'files' => array_map(function($f){ return ['name'=>$f['name'] ?? null,'error'=>$f['error'] ?? null,'size'=>$f['size'] ?? null]; }, $_FILES),
            'raw_body' => $raw,
        ];
        file_put_contents($logFile, print_r($data, true) . "\n---\n", FILE_APPEND);

        $lessonId = (int) $this->request->routeParam('lesson_id', 0);
        // Fallbacks for lesson id (some environments may not populate route params correctly)
        if ($lessonId <= 0) {
            $lessonId = (int) ($_POST['lesson_id'] ?? $this->request->get('lesson', 0));
            if ($lessonId <= 0) {
                $path = $this->request->path();
                if (preg_match('#/instructor/lesson/(\d+)#', $path, $m)) {
                    $lessonId = (int)$m[1];
                }
            }
        }

        $title = trim($_POST['note_title'] ?? '');
        $content = trim($_POST['note_content'] ?? '');

        if ($lessonId <= 0 || $title === '' || $content === '') {
            Session::flash('error', 'Note title and content are required.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        // Verify lesson exists and belongs to this instructor
        $lessonModel = new CourseLesson();
        $lesson = $lessonModel->findById($lessonId);
        if (!$lesson) {
            Session::flash('error', 'Lesson not found.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find((int)$lesson['course_id']);
        if (!$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Access denied.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $noteModel = new LessonNote();
        $noteModel->createNote($lessonId, (int)Auth::id(), $title, $content);

        Session::flash('success', 'Note added successfully.');
        $this->redirect(BASE_URL . '/instructor/curriculum/lesson/edit?lesson=' . $lessonId);
    }

    public function deleteNote(): void
    {
        $this->guard();

        $lessonId = (int) $this->request->routeParam('lesson_id', 0);
        $noteId = (int) $this->request->routeParam('note_id', 0);
        // Fallbacks in case route params are not set
        if ($lessonId <= 0) {
            $lessonId = (int) ($_POST['lesson_id'] ?? $this->request->get('lesson', 0));
            if ($lessonId <= 0) {
                $path = $this->request->path();
                if (preg_match('#/instructor/lesson/(\d+)#', $path, $m)) {
                    $lessonId = (int)$m[1];
                }
            }
        }
        if ($noteId <= 0) {
            $noteId = (int) ($_POST['note_id'] ?? 0);
            if ($noteId <= 0) {
                $path = $this->request->path();
                if (preg_match('#/instructor/lesson/\d+/note/(\d+)#', $path, $m)) {
                    $noteId = (int)$m[1];
                }
            }
        }

        if ($lessonId <= 0 || $noteId <= 0) {
            Session::flash('error', 'Invalid note or lesson.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        // Verify ownership
        $lessonModel = new CourseLesson();
        $lesson = $lessonModel->findById($lessonId);
        if (!$lesson) {
            Session::flash('error', 'Lesson not found.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find((int)$lesson['course_id']);
        if (!$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Access denied.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $noteModel = new LessonNote();
        $noteModel->deleteNote($noteId);

        Session::flash('success', 'Note deleted successfully.');
        $this->redirect(BASE_URL . '/instructor/curriculum/lesson/edit?lesson=' . $lessonId);
    }

    public function togglePinNote(): void
    {
        $this->guard();

        $lessonId = (int) $this->request->routeParam('lesson_id', 0);
        $noteId = (int) $this->request->routeParam('note_id', 0);
        // Fallbacks in case route params are not set
        if ($lessonId <= 0) {
            $lessonId = (int) ($_POST['lesson_id'] ?? $this->request->get('lesson', 0));
            if ($lessonId <= 0) {
                $path = $this->request->path();
                if (preg_match('#/instructor/lesson/(\d+)#', $path, $m)) {
                    $lessonId = (int)$m[1];
                }
            }
        }
        if ($noteId <= 0) {
            $noteId = (int) ($_POST['note_id'] ?? 0);
            if ($noteId <= 0) {
                $path = $this->request->path();
                if (preg_match('#/instructor/lesson/\d+/note/(\d+)#', $path, $m)) {
                    $noteId = (int)$m[1];
                }
            }
        }

        if ($lessonId <= 0 || $noteId <= 0) {
            Session::flash('error', 'Invalid note or lesson.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        // Verify ownership
        $lessonModel = new CourseLesson();
        $lesson = $lessonModel->findById($lessonId);
        if (!$lesson) {
            Session::flash('error', 'Lesson not found.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find((int)$lesson['course_id']);
        if (!$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Access denied.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $noteModel = new LessonNote();
        $noteModel->togglePin($noteId);

        Session::flash('success', 'Note pin status updated.');
        $this->redirect(BASE_URL . '/instructor/curriculum/lesson/edit?lesson=' . $lessonId);
    }

    /* ── Lesson Resources Management ────────────────────────── */

    public function addFileResource(): void
    {
        $this->guard();

        // Unconditional debug log for incoming resource upload requests
        $logDir = BASE_PATH . '/storage/logs';
        if (!is_dir($logDir)) mkdir($logDir, 0755, true);
        $logFile = $logDir . '/debug_resource_upload.log';
        $raw = @file_get_contents('php://input');
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $data = [
            'time' => date('c'),
            'method' => $this->request->method(),
            'path' => $this->request->path(),
            'route_params' => $this->request->routeParams(),
            'server' => [
                'content_length' => $_SERVER['CONTENT_LENGTH'] ?? null,
                'content_type' => $_SERVER['CONTENT_TYPE'] ?? null,
            ],
            'headers' => $headers,
            'post' => $_POST,
            'files' => array_map(function($f){ return ['name'=>$f['name'] ?? null,'error'=>$f['error'] ?? null,'size'=>$f['size'] ?? null]; }, $_FILES),
            'raw_body' => $raw,
        ];
        file_put_contents($logFile, print_r($data, true) . "\n---\n", FILE_APPEND);

        $lessonId = (int) $this->request->routeParam('lesson_id', 0);
        // Fallbacks for lesson id when route params aren't populated
        if ($lessonId <= 0) {
            $lessonId = (int) ($_POST['lesson_id'] ?? $this->request->get('lesson', 0));
            if ($lessonId <= 0) {
                $path = $this->request->path();
                if (preg_match('#/instructor/lesson/(\d+)#', $path, $m)) {
                    $lessonId = (int)$m[1];
                }
            }
        }
        $title = trim($_POST['resource_title'] ?? '');
        $description = trim($_POST['resource_description'] ?? '');

        if ($lessonId <= 0 || $title === '') {
            Session::flash('error', 'Resource title is required.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        // Verify lesson exists and belongs to this instructor
        $lessonModel = new CourseLesson();
        $lesson = $lessonModel->findById($lessonId);
        if (!$lesson) {
            Session::flash('error', 'Lesson not found.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find((int)$lesson['course_id']);
        if (!$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Access denied.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        // Handle file upload
        if (empty($_FILES['resource_file']) || $_FILES['resource_file']['error'] !== UPLOAD_ERR_OK) {
            Session::flash('error', 'File upload failed or no file selected.');
            $this->redirect(BASE_URL . '/instructor/curriculum/lesson/edit?lesson=' . $lessonId);
            return;
        }

        $file = $_FILES['resource_file'];
        $maxSize = 52428800; // 50MB

        if ($file['size'] > $maxSize) {
            Session::flash('error', 'File size exceeds 50MB limit.');
            $this->redirect(BASE_URL . '/instructor/curriculum/lesson/edit?lesson=' . $lessonId);
            return;
        }

        $allowedMimes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'text/plain',
            'application/zip',
            'application/x-zip-compressed',
        ];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowedMimes, true)) {
            Session::flash('error', 'File type not allowed. Allowed: PDF, Word, Excel, PowerPoint, Text, ZIP');
            $this->redirect(BASE_URL . '/instructor/curriculum/lesson/edit?lesson=' . $lessonId);
            return;
        }

        // Save file
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $fileName = time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;

        // If the uploaded file is an image, save it into the images folder and set as lesson thumbnail
        $isImage = strpos($mime, 'image/') === 0;

        if ($isImage) {
            $destDir = BASE_PATH . '/public/assets/uploads/images';
        } else {
            $destDir = BASE_PATH . '/public/assets/uploads/resources';
        }

        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $destDir . '/' . $fileName)) {
            Session::flash('error', 'Could not save file to server.');
            $this->redirect(BASE_URL . '/instructor/curriculum/lesson/edit?lesson=' . $lessonId);
            return;
        }

        // Save to database
        $resourceModel = new LessonResource();
        $resourceModel->createFileResource(
            $lessonId,
            (int)Auth::id(),
            $title,
            $isImage ? '/public/assets/uploads/images/' . $fileName : '/public/assets/uploads/resources/' . $fileName,
            $file['name'],
            (int)$file['size'],
            $mime,
            $description ?: null
        );

        // If image, also set as lesson thumbnail
        if ($isImage) {
            $lessonModel = new CourseLesson();
            // Update the lesson thumbnail field with the filename (views use /public/assets/uploads/images/<thumbnail>)
            $lessonModel->updateLesson($lessonId, ['thumbnail' => $fileName]);
        }

        Session::flash('success', 'Resource file uploaded successfully.');
        $this->redirect(BASE_URL . '/instructor/curriculum/lesson/edit?lesson=' . $lessonId);
    }

    public function addUrlResource(): void
    {
        $this->guard();

        $lessonId = (int) $this->request->routeParam('lesson_id', 0);
        // Fallback for lesson id
        if ($lessonId <= 0) {
            $lessonId = (int) ($_POST['lesson_id'] ?? $this->request->get('lesson', 0));
            if ($lessonId <= 0) {
                $path = $this->request->path();
                if (preg_match('#/instructor/lesson/(\d+)#', $path, $m)) {
                    $lessonId = (int)$m[1];
                }
            }
        }
        $title = trim($_POST['url_title'] ?? '');
        $url = trim($_POST['resource_url'] ?? '');
        $description = trim($_POST['url_description'] ?? '');

        if ($lessonId <= 0 || $title === '' || $url === '') {
            Session::flash('error', 'URL title and link are required.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        // Validate URL
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            Session::flash('error', 'Invalid URL format.');
            $this->redirect(BASE_URL . '/instructor/curriculum/lesson/edit?lesson=' . $lessonId);
            return;
        }

        // Verify lesson exists and belongs to this instructor
        $lessonModel = new CourseLesson();
        $lesson = $lessonModel->findById($lessonId);
        if (!$lesson) {
            Session::flash('error', 'Lesson not found.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find((int)$lesson['course_id']);
        if (!$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Access denied.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        // Save to database
        $resourceModel = new LessonResource();
        $resourceModel->createUrlResource(
            $lessonId,
            (int)Auth::id(),
            $title,
            $url,
            $description ?: null
        );

        Session::flash('success', 'URL resource added successfully.');
        $this->redirect(BASE_URL . '/instructor/curriculum/lesson/edit?lesson=' . $lessonId);
    }

    public function deleteResource(): void
    {
        $this->guard();

        $lessonId = (int) $this->request->routeParam('lesson_id', 0);
        $resourceId = (int) $this->request->routeParam('resource_id', 0);
        // Fallbacks in case route params are not available
        if ($lessonId <= 0) {
            $lessonId = (int) ($_POST['lesson_id'] ?? $this->request->get('lesson', 0));
            if ($lessonId <= 0) {
                $path = $this->request->path();
                if (preg_match('#/instructor/lesson/(\d+)#', $path, $m)) {
                    $lessonId = (int)$m[1];
                }
            }
        }
        if ($resourceId <= 0) {
            $resourceId = (int) ($_POST['resource_id'] ?? 0);
            if ($resourceId <= 0) {
                $path = $this->request->path();
                if (preg_match('#/instructor/lesson/\d+/resource/(\d+)#', $path, $m)) {
                    $resourceId = (int)$m[1];
                }
            }
        }

        if ($lessonId <= 0 || $resourceId <= 0) {
            Session::flash('error', 'Invalid resource or lesson.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        // Verify ownership
        $lessonModel = new CourseLesson();
        $lesson = $lessonModel->findById($lessonId);
        if (!$lesson) {
            Session::flash('error', 'Lesson not found.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find((int)$lesson['course_id']);
        if (!$course || ((int)$course['instructor_id'] !== Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Access denied.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/instructor/courses');
            return;
        }

        $resourceModel = new LessonResource();
        $resource = $resourceModel->find($resourceId);

        if ($resource && $resource['resource_type'] === 'file' && !empty($resource['file_path'])) {
            $filePath = BASE_PATH . $resource['file_path'];
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }

        $resourceModel->deleteResource($resourceId);

        Session::flash('success', 'Resource deleted successfully.');
        $this->redirect(BASE_URL . '/instructor/curriculum/lesson/edit?lesson=' . $lessonId);
    }
}
