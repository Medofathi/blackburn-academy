<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = __DIR__;
$config = require $root . '/config/database.php';
$dataFile = $root . '/database/seeds/building_better_business_courses.json';

if (!is_file($dataFile)) {
    fwrite(STDERR, "Course seed bundle not found: {$dataFile}\n");
    exit(1);
}

try {
    $payload = json_decode((string)file_get_contents($dataFile), true, 512, JSON_THROW_ON_ERROR);
} catch (Throwable $exception) {
    fwrite(STDERR, 'Unable to read the course seed bundle: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}

if (($payload['course_count'] ?? 0) !== 4 || ($payload['lesson_count'] ?? 0) !== 24 || ($payload['question_count'] ?? 0) !== 40 || ($payload['activity_block_count'] ?? 0) !== 1) {
    fwrite(STDERR, "Course seed bundle failed its integrity check. Expected 4 courses, 24 lessons, 40 questions, and 1 interactive activity block.\n");
    exit(1);
}

$dsn = sprintf(
    '%s:host=%s;port=%s;dbname=%s;charset=%s',
    $config['driver'],
    $config['host'],
    $config['port'],
    $config['database'],
    $config['charset']
);
$pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);

$options = getopt('', ['instructor::', 'dry-run']);
$instructorId = isset($options['instructor']) ? (int)$options['instructor'] : 0;
$dryRun = array_key_exists('dry-run', $options);

function seedSlug(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? $value;
    return trim($value, '-');
}

function seedInstructor(PDO $pdo, int $requestedId): int
{
    if ($requestedId > 0) {
        $stmt = $pdo->prepare(
            "SELECT u.id
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             WHERE u.id = :id AND LOWER(r.name) IN ('instructor', 'admin')
             LIMIT 1"
        );
        $stmt->execute(['id' => $requestedId]);
        $id = (int)$stmt->fetchColumn();
        if ($id <= 0) {
            throw new RuntimeException('The requested instructor account does not exist or has an incompatible role.');
        }
        return $id;
    }

    $stmt = $pdo->query(
        "SELECT u.id
         FROM users u
         INNER JOIN roles r ON r.id = u.role_id
         WHERE LOWER(r.name) = 'instructor'
         ORDER BY u.id ASC
         LIMIT 1"
    );
    $id = (int)$stmt->fetchColumn();
    if ($id <= 0) {
        throw new RuntimeException('No instructor account exists. Create an instructor or run with --instructor=ID using an administrator account.');
    }
    return $id;
}

function seedCategory(PDO $pdo, string $name): int
{
    $stmt = $pdo->prepare('SELECT id FROM categories WHERE LOWER(name) = LOWER(:name) LIMIT 1');
    $stmt->execute(['name' => $name]);
    $id = (int)$stmt->fetchColumn();
    if ($id > 0) {
        return $id;
    }

    $insert = $pdo->prepare(
        'INSERT INTO categories (name, slug, description, created_at)
         VALUES (:name, :slug, :description, NOW())'
    );
    $insert->execute([
        'name' => $name,
        'slug' => seedSlug($name),
        'description' => $name . ' courses and practical learning resources.',
    ]);
    return (int)$pdo->lastInsertId();
}

function seedCourse(PDO $pdo, array $course, int $categoryId, int $instructorId): array
{
    $find = $pdo->prepare('SELECT id FROM courses WHERE slug = :slug LIMIT 1');
    $find->execute(['slug' => $course['slug']]);
    $courseId = (int)$find->fetchColumn();

    $values = [
        'category_id' => $categoryId,
        'instructor_id' => $instructorId,
        'title' => $course['title'],
        'slug' => $course['slug'],
        'description' => $course['description'],
        'subtitle' => $course['subtitle'],
        'level' => $course['level'],
        'price' => (float)$course['price'],
        'status' => $course['status'],
        'language' => $course['language'],
        'featured' => !empty($course['featured']) ? 1 : 0,
        'duration' => $course['duration'],
        'requirements' => $course['requirements'],
        'learning_outcomes' => implode("\n", $course['learning_outcomes']),
        'target_audience' => $course['target_audience'],
        'certificate_enabled' => !empty($course['certificate_enabled']) ? 1 : 0,
        'lessons_count' => count($course['lessons']) + 1,
        'total_lessons' => count($course['lessons']) + 1,
    ];

    if ($courseId > 0) {
        $values['id'] = $courseId;
        $update = $pdo->prepare(
            'UPDATE courses
             SET category_id = :category_id,
                 instructor_id = :instructor_id,
                 title = :title,
                 slug = :slug,
                 description = :description,
                 subtitle = :subtitle,
                 level = :level,
                 price = :price,
                 status = :status,
                 language = :language,
                 featured = :featured,
                 duration = :duration,
                 requirements = :requirements,
                 learning_outcomes = :learning_outcomes,
                 target_audience = :target_audience,
                 certificate_enabled = :certificate_enabled,
                 lessons_count = :lessons_count,
                 total_lessons = :total_lessons,
                 updated_at = NOW()
             WHERE id = :id'
        );
        $update->execute($values);
        return [$courseId, 'updated'];
    }

    $insert = $pdo->prepare(
        'INSERT INTO courses
         (category_id, instructor_id, title, slug, description, subtitle, level, price, status, language,
          featured, duration, requirements, learning_outcomes, target_audience, certificate_enabled,
          students_count, lessons_count, rating, total_students, total_lessons, created_at, updated_at)
         VALUES
         (:category_id, :instructor_id, :title, :slug, :description, :subtitle, :level, :price, :status, :language,
          :featured, :duration, :requirements, :learning_outcomes, :target_audience, :certificate_enabled,
          0, :lessons_count, 0, 0, :total_lessons, NOW(), NOW())'
    );
    $insert->execute($values);
    return [(int)$pdo->lastInsertId(), 'created'];
}

function seedSection(PDO $pdo, int $courseId, string $title, string $slug, string $description, int $sortOrder, string $icon): int
{
    $find = $pdo->prepare('SELECT id FROM course_sections WHERE course_id = :course_id AND slug = :slug LIMIT 1');
    $find->execute(['course_id' => $courseId, 'slug' => $slug]);
    $sectionId = (int)$find->fetchColumn();

    if ($sectionId > 0) {
        $update = $pdo->prepare(
            'UPDATE course_sections
             SET title = :title, description = :description, icon = :icon, sort_order = :sort_order,
                 status = \'published\', updated_at = NOW()
             WHERE id = :id'
        );
        $update->execute([
            'title' => $title,
            'description' => $description,
            'icon' => $icon,
            'sort_order' => $sortOrder,
            'id' => $sectionId,
        ]);
        return $sectionId;
    }

    $insert = $pdo->prepare(
        'INSERT INTO course_sections
         (course_id, title, slug, description, thumbnail, icon, sort_order, status, created_at, updated_at)
         VALUES (:course_id, :title, :slug, :description, NULL, :icon, :sort_order, \'published\', NOW(), NOW())'
    );
    $insert->execute([
        'course_id' => $courseId,
        'title' => $title,
        'slug' => $slug,
        'description' => $description,
        'icon' => $icon,
        'sort_order' => $sortOrder,
    ]);
    return (int)$pdo->lastInsertId();
}

function seedLesson(PDO $pdo, int $courseId, int $sectionId, array $lesson, int $sortOrder): array
{
    $find = $pdo->prepare('SELECT id FROM course_lessons WHERE course_id = :course_id AND slug = :slug LIMIT 1');
    $find->execute(['course_id' => $courseId, 'slug' => $lesson['slug']]);
    $lessonId = (int)$find->fetchColumn();

    $values = [
        'course_id' => $courseId,
        'section_id' => $sectionId,
        'title' => $lesson['title'],
        'slug' => $lesson['slug'],
        'description' => $lesson['description'],
        'lesson_type' => $lesson['lesson_type'],
        'content' => $lesson['content'],
        'duration' => $lesson['duration'],
        'estimated_duration' => (int)$lesson['estimated_duration'],
        'completion_type' => $lesson['completion_type'],
        'quiz_pass_mark' => (int)($lesson['quiz_pass_mark'] ?? 80),
        'quiz_max_attempts' => (int)($lesson['quiz_max_attempts'] ?? 0),
        'quiz_show_feedback' => !empty($lesson['quiz_show_feedback']) ? 1 : 0,
        'quiz_randomize' => !empty($lesson['quiz_randomize']) ? 1 : 0,
        'is_required' => !empty($lesson['is_required']) ? 1 : 0,
        'sort_order' => $sortOrder,
    ];

    if ($lessonId > 0) {
        $values['id'] = $lessonId;
        $update = $pdo->prepare(
            'UPDATE course_lessons
             SET section_id = :section_id, title = :title, slug = :slug, description = :description,
                 lesson_type = :lesson_type, content = :content, duration = :duration,
                 estimated_duration = :estimated_duration, is_preview = 0, allow_comments = 1,
                 completion_type = :completion_type, quiz_pass_mark = :quiz_pass_mark,
                 quiz_max_attempts = :quiz_max_attempts, quiz_show_feedback = :quiz_show_feedback,
                 quiz_randomize = :quiz_randomize, is_required = :is_required,
                 status = \'published\', sort_order = :sort_order, updated_at = NOW()
             WHERE id = :id AND course_id = :course_id'
        );
        $update->execute($values);
        return [$lessonId, 'updated'];
    }

    $insert = $pdo->prepare(
        'INSERT INTO course_lessons
         (course_id, section_id, title, slug, description, lesson_type, content, video_type, video_url,
          video_file, thumbnail, pdf_file, attachment, gallery_images, duration, estimated_duration,
          is_preview, allow_comments, completion_type, quiz_pass_mark, quiz_max_attempts,
          quiz_show_feedback, quiz_randomize, is_required, status, sort_order, created_at, updated_at)
         VALUES
         (:course_id, :section_id, :title, :slug, :description, :lesson_type, :content, NULL, NULL,
          NULL, NULL, NULL, NULL, NULL, :duration, :estimated_duration,
          0, 1, :completion_type, :quiz_pass_mark, :quiz_max_attempts,
          :quiz_show_feedback, :quiz_randomize, :is_required, \'published\', :sort_order, NOW(), NOW())'
    );
    $insert->execute($values);
    return [(int)$pdo->lastInsertId(), 'created'];
}

function seedActivityBlock(PDO $pdo, int $lessonId, array $block): array
{
    $settings = is_array($block['settings'] ?? null) ? $block['settings'] : [];
    $seedKey = seedSlug((string)($block['seed_key'] ?? $settings['seed_key'] ?? $block['title'] ?? 'activity'));
    $settings['seed_key'] = $seedKey;
    $settingsJson = json_encode($settings, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

    $find = $pdo->prepare(
        "SELECT id
         FROM lesson_blocks
         WHERE lesson_id = :lesson_id
           AND type = 'activity_table'
           AND (JSON_UNQUOTE(JSON_EXTRACT(settings, '$.seed_key')) = :seed_key OR title = :title)
         ORDER BY id ASC
         LIMIT 1"
    );
    $find->execute([
        'lesson_id' => $lessonId,
        'seed_key' => $seedKey,
        'title' => (string)$block['title'],
    ]);
    $blockId = (int)$find->fetchColumn();

    $values = [
        'lesson_id' => $lessonId,
        'type' => 'activity_table',
        'title' => (string)$block['title'],
        'content' => (string)($block['content_html'] ?? ''),
        'icon' => (string)($block['icon'] ?? 'bi-table'),
        'settings' => $settingsJson,
        'sort_order' => (int)($block['sort_order'] ?? 10),
        'status' => in_array($block['status'] ?? 'published', ['draft', 'published'], true) ? $block['status'] : 'published',
    ];

    if ($blockId > 0) {
        $values['id'] = $blockId;
        $update = $pdo->prepare(
            'UPDATE lesson_blocks
             SET type = :type, title = :title, content = :content, icon = :icon, settings = :settings,
                 sort_order = :sort_order, status = :status, deleted_at = NULL, updated_at = NOW()
             WHERE id = :id AND lesson_id = :lesson_id'
        );
        $update->execute($values);
        return [$blockId, 'updated'];
    }

    $insert = $pdo->prepare(
        'INSERT INTO lesson_blocks
         (lesson_id, type, title, content, icon, settings, sort_order, is_required, visibility, status, created_at, updated_at)
         VALUES
         (:lesson_id, :type, :title, :content, :icon, :settings, :sort_order, 1, \'students\', :status, NOW(), NOW())'
    );
    $insert->execute($values);
    return [(int)$pdo->lastInsertId(), 'created'];
}

try {
    $instructorId = seedInstructor($pdo, $instructorId);
    echo "Using instructor account #{$instructorId}.\n";

    if ($dryRun) {
        foreach ($payload['courses'] as $course) {
            echo sprintf(
                "[dry-run] %s: %d lessons + %d-question quiz + %d interactive activities\n",
                $course['title'],
                count($course['lessons']),
                count($course['quiz']['questions']),
                array_sum(array_map(fn(array $lesson): int => count($lesson['activity_blocks'] ?? []), $course['lessons']))
            );
        }
        echo "Dry run completed; no database changes were made.\n";
        exit(0);
    }

    $pdo->beginTransaction();
    $summary = [
        'courses_created' => 0,
        'courses_updated' => 0,
        'lessons_created' => 0,
        'lessons_updated' => 0,
        'activities_created' => 0,
        'activities_updated' => 0,
    ];

    foreach ($payload['courses'] as $course) {
        $categoryId = seedCategory($pdo, (string)$course['category']);
        [$courseId, $courseAction] = seedCourse($pdo, $course, $categoryId, $instructorId);
        $summary['courses_' . $courseAction]++;

        foreach ($course['lessons'] as $lesson) {
            $lessonNo = (int)$lesson['number'];
            $sectionSlug = 'lesson-' . $lessonNo . '-' . $lesson['slug'];
            $sectionId = seedSection(
                $pdo,
                $courseId,
                'Lesson ' . $lessonNo . ': ' . $lesson['title'],
                $sectionSlug,
                $lesson['description'],
                $lessonNo * 10,
                'bi-journal-text'
            );
            [$lessonId, $lessonAction] = seedLesson($pdo, $courseId, $sectionId, [
                'title' => $lesson['title'],
                'slug' => $lesson['slug'],
                'description' => $lesson['description'],
                'lesson_type' => 'text',
                'content' => $lesson['content_html'],
                'duration' => $lesson['duration'],
                'estimated_duration' => $lesson['estimated_duration'],
                'completion_type' => 'manual',
                'quiz_pass_mark' => 80,
                'quiz_max_attempts' => 0,
                'quiz_show_feedback' => 1,
                'quiz_randomize' => 0,
                'is_required' => 1,
            ], $lessonNo * 10);
            $summary['lessons_' . $lessonAction]++;

            foreach (($lesson['activity_blocks'] ?? []) as $activityBlock) {
                [, $activityAction] = seedActivityBlock($pdo, $lessonId, $activityBlock);
                $summary['activities_' . $activityAction]++;
            }
        }

        $quiz = $course['quiz'];
        $quizSectionId = seedSection(
            $pdo,
            $courseId,
            'Final Assessment',
            'final-assessment',
            'Complete the final knowledge assessment after all six lessons.',
            70,
            'bi-patch-question-fill'
        );
        [$quizId, $quizAction] = seedLesson($pdo, $courseId, $quizSectionId, [
            'title' => $quiz['title'],
            'slug' => $quiz['slug'],
            'description' => $quiz['description'],
            'lesson_type' => 'quiz',
            'content' => json_encode($quiz['questions'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'duration' => $quiz['duration'],
            'estimated_duration' => $quiz['estimated_duration'],
            'completion_type' => 'quiz',
            'quiz_pass_mark' => $quiz['pass_mark'],
            'quiz_max_attempts' => $quiz['max_attempts'],
            'quiz_show_feedback' => !empty($quiz['show_feedback']) ? 1 : 0,
            'quiz_randomize' => !empty($quiz['randomize']) ? 1 : 0,
            'is_required' => 1,
        ], 70);
        $summary['lessons_' . $quizAction]++;

        echo sprintf("%s course #%d: %s\n", ucfirst($courseAction), $courseId, $course['title']);
    }

    $pdo->commit();
    echo sprintf(
        "Seed completed: %d courses created, %d courses updated, %d lessons/quizzes created, %d lessons/quizzes updated, %d interactive activities created, %d interactive activities updated.\n",
        $summary['courses_created'],
        $summary['courses_updated'],
        $summary['lessons_created'],
        $summary['lessons_updated'],
        $summary['activities_created'],
        $summary['activities_updated']
    );
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, 'Course seed failed: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
