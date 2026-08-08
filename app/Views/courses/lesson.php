<?php

use App\Core\Session;
use App\Support\SafeHtml;

$lesson = $lesson ?? [];
$course = $course ?? [];
$sections = $sections ?? [];
$lessons_grouped = $lessons_grouped ?? [];
$completed_lessons = $completed_lessons ?? [];
$quiz_attempt = $quiz_attempt ?? null;
$quiz_passed = !empty($quiz_passed);
$quiz_summary = $quiz_summary ?? null;
$quiz_results = $quiz_results ?? [];
$course_progress = $course_progress ?? null;
$can_manage_course = !empty($can_manage_course);
$activity_responses = is_array($activity_responses ?? null) ? $activity_responses : [];
$progressPercent = (float)($course_progress['percentage'] ?? 0);
$certificateEligible = !empty($course_progress['can_issue_certificate']);
$issuedCertificateId = (int)($course_progress['enrollment']['certificate_id'] ?? 0);
$currentCompleted = !empty($completed_lessons[(int)($lesson['id'] ?? 0)]);
$isQuiz = (($lesson['lesson_type'] ?? '') === 'quiz');
$showQuizTab = $isQuiz && (string)($_GET['quiz'] ?? '') === '1';
$quiz_questions = [];
if ($isQuiz) {
    $rawContent = trim((string)($lesson['content'] ?? ''));
    if ($rawContent !== '') {
        $decoded = json_decode($rawContent, true);
        if (is_array($decoded)) {
            if (isset($decoded['questions']) && is_array($decoded['questions'])) {
                $decoded = $decoded['questions'];
            }
            $quiz_questions = array_values($decoded);
        }
    }
}

function lessonVideoSource(string $url): array
{
    $url = trim($url);
    if ($url === '') {
        return ['type' => 'content', 'src' => ''];
    }

    // Normalize missing scheme for common video host URLs
    if (!preg_match('#^https?://#i', $url) && preg_match('#^(?:www\.|m\.)?(youtube\.com|youtu\.be|vimeo\.com)#i', $url)) {
        $url = 'https://' . $url;
    }

    $host = strtolower((string) parse_url($url, PHP_URL_HOST));
    $path = (string) parse_url($url, PHP_URL_PATH);
    $query = (string) parse_url($url, PHP_URL_QUERY);

    if (str_contains($host, 'youtu.be')) {
        $videoId = ltrim($path, '/');
        return ['type' => 'iframe', 'src' => 'https://www.youtube.com/embed/' . $videoId];
    }

    if (str_contains($host, 'youtube.com') || str_contains($host, 'youtube-nocookie.com')) {
        // If already an embed URL, use it as-is
        if (str_contains($path, '/embed/')) {
            return ['type' => 'iframe', 'src' => $url];
        }
        if (str_contains($path, '/shorts/')) {
            $videoId = basename($path);
            return ['type' => 'iframe', 'src' => 'https://www.youtube.com/embed/' . $videoId];
        }
        parse_str($query, $params);
        if (!empty($params['v'])) {
            return ['type' => 'iframe', 'src' => 'https://www.youtube.com/embed/' . $params['v']];
        }

        // Fallback for bare paths like youtube.com/watch?v=...
        if (preg_match('/[?&]v=([A-Za-z0-9_-]+)/', $url, $matches)) {
            return ['type' => 'iframe', 'src' => 'https://www.youtube.com/embed/' . $matches[1]];
        }
    }

    if (str_contains($host, 'vimeo.com')) {
        if (str_contains($path, '/video/')) {
            return ['type' => 'iframe', 'src' => $url];
        }
        $videoId = ltrim($path, '/');
        return ['type' => 'iframe', 'src' => 'https://player.vimeo.com/video/' . $videoId];
    }

    $extension = strtolower(pathinfo($url, PATHINFO_EXTENSION));
    if (in_array($extension, ['mp4','webm','ogg'], true)) {
        return ['type' => 'video', 'src' => $url];
    }

    return ['type' => 'iframe', 'src' => $url];
}

$videoSource = lessonVideoSource((string)($lesson['video_url'] ?? ''));

// Replace a matching empty workbook table with its interactive activity block.
$lessonOverviewHtml = $isQuiz
    ? ''
    : SafeHtml::render($lesson['content'] ?: ($lesson['description'] ?? 'No lesson content.'));
$remainingLessonBlocks = [];
foreach (($blocks ?? []) as $candidateBlock) {
    $placementHeading = trim((string)($candidateBlock['settings']['placement_heading'] ?? ''));
    if (!$isQuiz && ($candidateBlock['type'] ?? '') === 'activity_table' && $placementHeading !== '') {
        $activityBlock = $candidateBlock;
        $activityResponse = $activity_responses[(int)($candidateBlock['id'] ?? 0)] ?? [];
        $activityCanManage = $can_manage_course;
        ob_start();
        require BASE_PATH . '/app/Views/components/courses/activity-table.php';
        $activityMarkup = (string)ob_get_clean();
        unset($activityBlock, $activityResponse, $activityCanManage);

        $headingPattern = '#<h([1-6])[^>]*>\\s*' . preg_quote($placementHeading, '#') . '\\s*</h\\1>\\s*<table\\b[^>]*>.*?</table>#is';
        $replacementCount = 0;
        $lessonOverviewHtml = (string)preg_replace_callback(
            $headingPattern,
            static fn(): string => $activityMarkup,
            $lessonOverviewHtml,
            1,
            $replacementCount
        );
        if ($replacementCount > 0) {
            continue;
        }
    }
    $remainingLessonBlocks[] = $candidateBlock;
}
$blocks = $remainingLessonBlocks;
?>

<link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/lesson-activities.css">

<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <aside class="col-lg-4">
                <div class="card p-3 sticky-card sidebar-player" style="width:320px;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h6 class="mb-0"><?= htmlspecialchars($course['title'] ?? 'Course') ?></h6>
                            <div class="text-muted small">Progress: <span id="courseProgress"><?= number_format($progressPercent, 0) ?>%</span></div>
                            <div class="progress mt-2" style="height:6px;">
                                <div id="courseProgressBar" class="progress-bar <?= $progressPercent >= 100 ? 'bg-success' : '' ?>" style="width:<?= max(0, min(100, $progressPercent)) ?>%"></div>
                            </div>
                        </div>
                        <div>
                            <button id="sidebarSearchToggle" class="btn btn-sm btn-outline-secondary">Search</button>
                        </div>
                    </div>

                    <div id="sidebarSearch" class="mb-3 d-none">
                        <input id="lessonSearch" class="form-control form-control-sm" placeholder="Search lessons...">
                    </div>

                    <div class="accordion" id="courseSectionsAccordion">
                        <?php foreach ($sections as $si => $section):
                            $sLessons = $lessons_grouped[$section['id']] ?? [];
                            $open = false;
                        ?>
                            <div class="accordion-item mb-2">
                                <h2 class="accordion-header">
                                    <button class="accordion-button <?= $si > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#section-<?= (int)$section['id'] ?>">
                                        <?= htmlspecialchars($section['title']) ?>
                                        <span class="ms-auto badge bg-secondary ms-2"><?= count($sLessons) ?></span>
                                    </button>
                                </h2>
                                <div id="section-<?= (int)$section['id'] ?>" class="accordion-collapse collapse <?= ((int)$section['id'] === (int)($lesson['section_id'] ?? 0)) ? 'show' : '' ?>">
                                    <div class="accordion-body p-2">
                                        <ul class="list-unstyled mb-0">
                                            <?php foreach ($sLessons as $l):
                                                $isCurrent = ((int)$l['id'] === (int)($lesson['id'] ?? 0));
                                            ?>
                                                <li class="d-flex align-items-center justify-content-between lesson-item <?= $isCurrent ? 'current' : '' ?>" data-title="<?= htmlspecialchars($l['title']) ?>">
                                                    <a href="<?= BASE_URL ?>/lesson?lesson_id=<?= (int)$l['id'] ?>" class="d-flex gap-2 align-items-center text-decoration-none <?= $isCurrent ? 'fw-bold' : '' ?>">
                                                        <i class="bi <?= !empty($completed_lessons[(int)$l['id']]) ? 'bi-check-circle-fill text-success' : 'bi-play-circle' ?> me-2"></i>
                                                        <span><?= htmlspecialchars($l['title']) ?></span>
                                                    </a>
                                                    <small class="text-muted"><?= htmlspecialchars($l['duration'] ?? '') ?></small>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>

            <!-- Main content -->
            <main class="col-lg-8">
                <?php if (!$can_manage_course): ?>
                    <div id="completionCertificateBanner" class="alert alert-success <?= (!$certificateEligible && $issuedCertificateId <= 0) ? 'd-none' : '' ?> d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <span><i class="bi bi-award-fill me-2"></i><?= $issuedCertificateId > 0 ? 'Your course certificate has been issued.' : 'Course complete. Your certificate is ready to generate.' ?></span>
                        <a class="btn btn-sm btn-success" href="<?= $issuedCertificateId > 0 ? (BASE_URL . '/certificate?id=' . $issuedCertificateId) : (BASE_URL . '/student/certificates') ?>"><?= $issuedCertificateId > 0 ? 'View Certificate' : 'Generate Certificate' ?></a>
                    </div>
                <?php endif; ?>
                <div class="player-card mb-4">
                    <div class="ratio ratio-16x9 bg-dark" style="border-radius:12px;overflow:hidden;">
                        <?php if (!empty($lesson['thumbnail']) && ($videoSource['type'] === 'content')): ?>
                            <img src="<?= BASE_URL ?>/public/assets/uploads/images/<?= htmlspecialchars($lesson['thumbnail']) ?>" alt="Lesson cover" style="width:100%;height:100%;object-fit:cover;">
                        <?php elseif ($videoSource['type'] === 'iframe'): ?>
                            <iframe id="lessonIframe" src="<?= htmlspecialchars($videoSource['src']) ?>" title="Lesson video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="border:0;width:100%;height:100%;"></iframe>
                        <?php elseif ($videoSource['type'] === 'video'): ?>
                            <video id="lessonPlayer" controls style="width:100%;height:100%;object-fit:cover;">
                                <source src="<?= htmlspecialchars($videoSource['src']) ?>" type="video/<?= htmlspecialchars(pathinfo($videoSource['src'], PATHINFO_EXTENSION)) ?>">
                                Your browser does not support the video tag.
                            </video>
                        <?php else: ?>
                            <div class="p-4 text-light d-flex align-items-center justify-content-center text-center">
                                <div><i class="bi bi-journal-richtext fs-1 d-block mb-2"></i>Read the lesson content below.</div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3 d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-0"><?= htmlspecialchars($lesson['title'] ?? '') ?></h3>
                            <div class="text-muted small"><?= htmlspecialchars($course['title'] ?? '') ?> • <?= htmlspecialchars($lesson['duration'] ?? '') ?></div>
                        </div>
                        <div class="d-flex gap-2">
                            <?php if (!$isQuiz && !$can_manage_course): ?>
                                <button id="markCompleteBtn" class="btn btn-sm <?= $currentCompleted ? 'btn-success' : 'btn-outline-success' ?>" <?= $currentCompleted ? 'disabled' : '' ?>><?= $currentCompleted ? 'Completed' : 'Mark Complete' ?></button>
                            <?php endif; ?>
                            <a href="#" id="prevLesson" class="btn btn-sm btn-outline-secondary">Previous</a>
                            <a href="#" id="nextLesson" class="btn btn-sm btn-primary">Next</a>
                        </div>
                    </div>

                    <div class="mt-4">
                        <ul class="nav nav-tabs" id="lessonTabs" role="tablist">
                            <li class="nav-item" role="presentation"><button class="nav-link <?= $showQuizTab ? '' : 'active' ?>" data-bs-toggle="tab" data-bs-target="#tab-overview">Overview</button></li>
                            <?php if ($isQuiz): ?>
                                <li class="nav-item" role="presentation"><button class="nav-link <?= $showQuizTab ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#tab-quiz">Quiz</button></li>
                            <?php endif; ?>
                            <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-resources">Resources</button></li>
                            <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-notes">Notes</button></li>
                            <?php if (!empty($lesson['ai_enabled'])): ?>
                                <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-ai">AI Coach</button></li>
                            <?php endif; ?>
                        </ul>
                        <div class="tab-content p-3 border rounded-bottom border-top-0">
                            <div class="tab-pane fade <?= $showQuizTab ? '' : 'show active' ?>" id="tab-overview">
                                <?php if ($isQuiz): ?>
                                    <div class="alert alert-info">This lesson is a quiz. Use the <strong>Quiz</strong> tab to answer the questions.</div>
                                <?php else: ?>
                                    <div class="lesson-rich-content"><?= $lessonOverviewHtml ?></div>
                                <?php endif; ?>
                                <?php if (!empty($blocks ?? [])): ?>
                                    <div class="mt-4 lesson-blocks-stack">
                                        <?php foreach (($blocks ?? []) as $b): ?>
                                            <?php if (($b['type'] ?? '') === 'activity_table'): ?>
                                                <?php
                                                $activityBlock = $b;
                                                $activityResponse = $activity_responses[(int)($b['id'] ?? 0)] ?? [];
                                                $activityCanManage = $can_manage_course;
                                                require BASE_PATH . '/app/Views/components/courses/activity-table.php';
                                                unset($activityBlock, $activityResponse, $activityCanManage);
                                                ?>
                                            <?php else: ?>
                                                <article class="card border-0 shadow-sm mb-3 lesson-generic-block">
                                                    <div class="card-body">
                                                        <?php if (!empty($b['title'])): ?><h5 class="fw-bold mb-2"><?= htmlspecialchars((string)$b['title']) ?></h5><?php endif; ?>
                                                        <?php if ($can_manage_course): ?><div class="text-muted small mb-2"><?= htmlspecialchars((string)($b['type'] ?? 'content')) ?> · <?= htmlspecialchars((string)($b['status'] ?? 'draft')) ?></div><?php endif; ?>
                                                        <div class="lesson-rich-content"><?= SafeHtml::render((string)($b['content'] ?? '')) ?></div>
                                                    </div>
                                                </article>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php if ($isQuiz): ?>
                                <div class="tab-pane fade <?= $showQuizTab ? 'show active' : '' ?>" id="tab-quiz">
                                    <div class="mb-4">
                                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
                                            <div><h5 class="mb-1">Course Quiz</h5><div class="text-muted small"><?= count($quiz_questions) ?> questions · Pass mark <?= (int)($quiz_summary['pass_mark'] ?? $lesson['quiz_pass_mark'] ?? 80) ?>%</div></div>
                                            <?php if ($quiz_summary): ?><span class="badge bg-secondary-subtle text-secondary"><?= (int)$quiz_summary['attempt_count'] ?> attempt<?= (int)$quiz_summary['attempt_count'] === 1 ? '' : 's' ?></span><?php endif; ?>
                                        </div>

                                        <?php if (empty($quiz_questions)): ?>
                                            <div class="alert alert-warning">This quiz has no questions configured yet.</div>
                                        <?php else: ?>
                                            <?php if ($quiz_attempt): ?>
                                                <div class="alert <?= $quiz_passed ? 'alert-success' : 'alert-danger' ?>">
                                                    <div class="d-flex justify-content-between align-items-center gap-3">
                                                        <span><?= $quiz_passed ? 'You have passed this quiz.' : 'The latest attempt did not reach the pass mark.' ?></span>
                                                        <strong>Score: <?= (int)($quiz_attempt['score'] ?? 0) ?>%</strong>
                                                    </div>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($quiz_attempt && !empty($lesson['quiz_show_feedback']) && !empty($quiz_results)): ?>
                                                <div class="mb-4">
                                                    <h6 class="mb-3">Answer Feedback</h6>
                                                    <?php foreach ($quiz_results as $resultIndex => $result):
                                                        $submittedKey = (string)($result['submitted'] ?? '');
                                                        $correctKey = (string)($result['correct'] ?? '');
                                                        $options = is_array($result['options'] ?? null) ? $result['options'] : [];
                                                        $isCorrect = !empty($result['is_correct']);
                                                    ?>
                                                        <div class="card mb-2 border-<?= $isCorrect ? 'success' : 'danger' ?>">
                                                            <div class="card-body py-3">
                                                                <div class="fw-semibold mb-2"><?= $resultIndex + 1 ?>. <?= htmlspecialchars($result['question'] ?? '') ?></div>
                                                                <div class="small mb-1">Your answer: <strong><?= $submittedKey !== '' ? htmlspecialchars($options[$submittedKey] ?? strtoupper($submittedKey)) : 'No answer' ?></strong></div>
                                                                <?php if (!$isCorrect): ?><div class="small text-success mb-1">Correct answer: <strong><?= htmlspecialchars($options[$correctKey] ?? strtoupper($correctKey)) ?></strong></div><?php endif; ?>
                                                                <?php if (!empty($result['explanation'])): ?><div class="small text-muted mt-2"><?= htmlspecialchars($result['explanation']) ?></div><?php endif; ?>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>

                                            <?php $canTakeQuiz = !$can_manage_course && (bool)($quiz_summary['can_attempt'] ?? true); ?>
                                            <?php if ($canTakeQuiz): ?>
                                                <form method="POST" action="<?= BASE_URL ?>/lesson/quiz/submit">
                                                    <input type="hidden" name="_csrf" value="<?= Session::csrf() ?>">
                                                    <input type="hidden" name="lesson_id" value="<?= (int)($lesson['id'] ?? 0) ?>">
                                                    <?php foreach ($quiz_questions as $index => $question): ?>
                                                        <fieldset class="mb-4">
                                                            <legend class="h6 mb-2">Question <?= $index + 1 ?></legend>
                                                            <p><?= htmlspecialchars($question['question'] ?? 'Untitled question') ?></p>
                                                            <?php foreach (($question['options'] ?? []) as $optionKey => $optionLabel): ?>
                                                                <div class="form-check mb-2">
                                                                    <input class="form-check-input" type="radio" name="answers[<?= $index ?>]" id="q<?= $index ?>_<?= htmlspecialchars((string)$optionKey) ?>" value="<?= htmlspecialchars((string)$optionKey) ?>" required>
                                                                    <label class="form-check-label" for="q<?= $index ?>_<?= htmlspecialchars((string)$optionKey) ?>"><?= htmlspecialchars((string)$optionLabel) ?></label>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        </fieldset>
                                                    <?php endforeach; ?>
                                                    <button type="submit" class="btn btn-primary"><?= $quiz_attempt ? 'Submit Another Attempt' : 'Submit Quiz' ?></button>
                                                    <?php if (($quiz_summary['remaining_attempts'] ?? null) !== null): ?><span class="text-muted small ms-2"><?= (int)$quiz_summary['remaining_attempts'] ?> attempts remaining</span><?php endif; ?>
                                                </form>
                                            <?php elseif ($can_manage_course): ?>
                                                <div class="alert alert-info">Manager preview: learners answer this quiz after completing the module lessons.</div>
                                            <?php else: ?>
                                                <div class="alert alert-warning">You have used all available attempts for this quiz.</div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="tab-pane fade" id="tab-resources">
                                <?php
                                $resources = $resources ?? [];
                                $files = array_filter($resources, fn($r) => $r['resource_type'] === 'file');
                                $urls = array_filter($resources, fn($r) => $r['resource_type'] === 'url');
                                ?>

                                <!-- Gallery Images from Lesson -->
                                <?php if (!empty($lesson['thumbnail']) || !empty($lesson['gallery_images'])): ?>
                                    <div class="mb-4">
                                        <h6 class="mb-3">Lesson Images</h6>
                                        <div class="row g-2">
                                            <?php if (!empty($lesson['thumbnail'])): ?>
                                                <div class="col-auto">
                                                    <img src="<?= BASE_URL ?>/public/assets/uploads/images/<?= htmlspecialchars($lesson['thumbnail']) ?>" style="max-width:160px;border-radius:8px;" alt="thumbnail">
                                                </div>
                                            <?php endif; ?>
                                            <?php if (!empty($lesson['gallery_images'])):
                                                $g = json_decode($lesson['gallery_images'], true) ?: [];
                                                foreach ($g as $img): ?>
                                                    <div class="col-auto">
                                                        <a href="<?= BASE_URL ?>/public/assets/uploads/images/<?= htmlspecialchars($img) ?>" target="_blank">
                                                            <img src="<?= BASE_URL ?>/public/assets/uploads/images/<?= htmlspecialchars($img) ?>" style="max-width:120px;border-radius:6px;border:1px solid rgba(0,0,0,.06);">
                                                        </a>
                                                    </div>
                                                <?php endforeach; endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- File Resources -->
                                <?php if (!empty($files)): ?>
                                    <div class="mb-4">
                                        <h6 class="mb-3">📁 Files</h6>
                                        <div class="list-group">
                                            <?php foreach ($files as $file): ?>
                                                <a href="<?= BASE_URL . htmlspecialchars($file['file_path']) ?>" download class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <i class="bi <?= \App\Models\LessonResource::getFileIcon($file['mime_type']) ?>" style="font-size:1.3rem;margin-right:12px;color:#0d6efd;"></i>
                                                        <div style="flex:1;">
                                                            <div class="fw-bold"><?= htmlspecialchars($file['title']) ?></div>
                                                            <small class="text-muted">
                                                                <?= htmlspecialchars($file['file_name']) ?> • <?= \App\Models\LessonResource::formatFileSize($file['file_size']) ?>
                                                            </small>
                                                            <?php if (!empty($file['description'])): ?>
                                                                <div class="text-muted small mt-1"><?= htmlspecialchars($file['description']) ?></div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <i class="bi bi-download" style="color:#0d6efd;"></i>
                                                    </div>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- URL Resources -->
                                <?php if (!empty($urls)): ?>
                                    <div class="mb-4">
                                        <h6 class="mb-3">🔗 External URLs</h6>
                                        <div class="list-group">
                                            <?php foreach ($urls as $url): ?>
                                                <a href="<?= htmlspecialchars($url['url']) ?>" target="_blank" class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <i class="bi bi-link-45deg" style="font-size:1.3rem;margin-right:12px;color:#28a745;"></i>
                                                        <div style="flex:1;">
                                                            <div class="fw-bold"><?= htmlspecialchars($url['title']) ?></div>
                                                            <small class="text-muted">
                                                                <?= htmlspecialchars(substr($url['url'], 0, 60)) ?><?= strlen($url['url']) > 60 ? '...' : '' ?>
                                                            </small>
                                                            <?php if (!empty($url['description'])): ?>
                                                                <div class="text-muted small mt-1"><?= htmlspecialchars($url['description']) ?></div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <i class="bi bi-box-arrow-up-right" style="color:#28a745;"></i>
                                                    </div>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (empty($resources) && empty($lesson['thumbnail']) && empty($lesson['gallery_images'])): ?>
                                    <div class="alert alert-info">No resources available for this lesson.</div>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($lesson['ai_enabled'])): ?>
                                <div class="tab-pane fade" id="tab-ai">
                                    <div class="card border-0" id="lessonAiPanel" data-lesson-id="<?= (int)($lesson['id'] ?? 0) ?>" style="background:linear-gradient(135deg, rgba(37,99,235,.08), rgba(139,92,246,.08));border:1px solid rgba(255,255,255,.08);">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <h6 class="mb-1">Blackburn Business Academy AI Tutor</h6>
                                                    <div class="text-muted small">Ask for explanations, summaries, examples, or quiz practice.</div>
                                                </div>
                                                <button type="button" id="lessonAiNew" class="btn btn-sm btn-outline-secondary">New Conversation</button>
                                            </div>

                                            <div class="mb-3">
                                                <div class="btn-group flex-wrap gap-2" role="group" aria-label="Suggested prompts">
                                                    <button type="button" class="btn btn-sm btn-outline-primary" data-ai-prompt="Explain this lesson">Explain this lesson</button>
                                                    <button type="button" class="btn btn-sm btn-outline-primary" data-ai-prompt="Summarize this lesson">Summarize</button>
                                                    <button type="button" class="btn btn-sm btn-outline-primary" data-ai-prompt="Quiz me on this lesson">Quiz me</button>
                                                    <button type="button" class="btn btn-sm btn-outline-primary" data-ai-prompt="Give me a business example">Business Example</button>
                                                    <button type="button" class="btn btn-sm btn-outline-primary" data-ai-prompt="Give me a case study">Case Study</button>
                                                </div>
                                            </div>

                                            <div id="lessonAiMessages" class="p-3 rounded-3 mb-3" style="min-height:220px;max-height:320px;overflow:auto;background:rgba(15,23,42,.04);border:1px solid rgba(255,255,255,.06);">
                                                <div class="text-start">
                                                    <div class="d-inline-block px-3 py-2 rounded-3 mb-2" style="background:rgba(37,99,235,.10);color:#e2e8f0;">Hello! I’m your Blackburn Business Academy AI Tutor. Ask me about this lesson, and I’ll guide you like a business instructor.</div>
                                                </div>
                                            </div>

                                            <div id="lessonAiTyping" class="text-muted small mb-2" style="display:none;">Thinking…</div>

                                            <form id="lessonAiForm" class="d-flex gap-2">
                                                <input type="text" id="lessonAiInput" class="form-control" placeholder="Ask a question about this lesson..." autocomplete="off">
                                                <button type="submit" id="lessonAiSend" class="btn btn-primary">Send</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="tab-pane fade" id="tab-notes">
                                <?php
                                $notes = $notes ?? [];
                                if (!empty($notes)):
                                ?>
                                    <div class="mb-4">
                                        <h6 class="mb-3">Instructor Notes</h6>
                                        <div class="list-group">
                                            <?php foreach ($notes as $note): ?>
                                                <div class="list-group-item" style="border-left:3px solid #ffc107;">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div style="flex:1;">
                                                            <h6 class="mb-1">
                                                                <?= htmlspecialchars($note['title']) ?>
                                                                <?php if ($note['is_pinned']): ?>
                                                                    <span style="color:#ffc107;margin-left:8px;" title="Pinned note"><i class="bi bi-pin-fill"></i></span>
                                                                <?php endif; ?>
                                                            </h6>
                                                            <p class="mb-0 text-muted"><?= nl2br(htmlspecialchars($note['content'])) ?></p>
                                                            <small class="text-muted d-block mt-2">Added <?= date('M d, Y', strtotime($note['created_at'])) ?></small>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info">No instructor notes available for this lesson yet.</div>
                                <?php endif; ?>

                                <div class="mt-4 pt-3" style="border-top:1px solid rgba(0,0,0,.1);">
                                    <h6 class="mb-3">Your Personal Notes</h6>
                                                                        <form action="<?= BASE_URL ?>/lesson/<?= (int)($lesson['id'] ?? 0) ?>/personal-note" method="POST">
                                        <input type="hidden" name="_csrf" value="<?= Session::csrf() ?>">
                                        <textarea name="personal_note" class="form-control" rows="6" placeholder="Take personal notes here to help you remember the key concepts..."><?= htmlspecialchars(($personal_note['content'] ?? '')) ?></textarea>
                                        <button type="submit" class="btn btn-primary mt-2">Save Notes</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</section>

<style>
.sidebar-player { position:sticky; top:20px; }
.lesson-item.current a { color: #0b5ed7; }
.player-card { }
.lesson-rich-content { color:#334155; line-height:1.75; }
.lesson-rich-content h2,.lesson-rich-content h3,.lesson-rich-content h4 { color:#0f172a; margin-top:1.5rem; }
.lesson-rich-content table { width:100%; border-collapse:collapse; margin:1rem 0; }
.lesson-rich-content th,.lesson-rich-content td { border:1px solid #e2e8f0; padding:.65rem; vertical-align:top; }
.lesson-rich-content blockquote { border-left:4px solid #2563eb; padding:.75rem 1rem; background:#eff6ff; border-radius:0 8px 8px 0; }
.lesson-rich-content .activity,.lesson-rich-content .key-point { padding:1rem; border-radius:10px; background:#f8fafc; border:1px solid #e2e8f0; margin:1rem 0; }
[data-bs-theme="dark"] .lesson-rich-content { color:#c9d1d9; }
[data-bs-theme="dark"] .lesson-rich-content h2,[data-bs-theme="dark"] .lesson-rich-content h3,[data-bs-theme="dark"] .lesson-rich-content h4 { color:#f0f6fc; }

</style>

<script>
window.BASE_URL = '<?= BASE_URL ?>';
</script>
<script src="<?= BASE_URL ?>/public/assets/js/lesson-activities.js"></script>
<script src="<?= BASE_URL ?>/public/assets/js/lesson-ai.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    // Sidebar search toggle
    const toggle = document.getElementById('sidebarSearchToggle');
    const search = document.getElementById('sidebarSearch');
    if (toggle) toggle.addEventListener('click', () => search.classList.toggle('d-none'));

    // Simple lesson search
    const lessonSearch = document.getElementById('lessonSearch');
    if (lessonSearch){
        lessonSearch.addEventListener('input', function(){
            const q = this.value.toLowerCase();
            document.querySelectorAll('.lesson-item').forEach(li => {
                const title = li.getAttribute('data-title') || '';
                li.style.display = title.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    }
});

// Completion state shared by the update handler and navigation guard.
let currentCompleted = <?= $currentCompleted ? 'true' : 'false' ?>;
const currentIsQuiz = <?= $isQuiz ? 'true' : 'false' ?>;

// Mark complete handler
const markBtn = document.getElementById('markCompleteBtn');
if (markBtn){
    markBtn.addEventListener('click', function(e){
        e.preventDefault();
        const lessonId = <?= (int)($lesson['id'] ?? 0) ?>;
        fetch('<?= BASE_URL ?>/lesson/progress', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: new URLSearchParams({
                lesson_id: String(lessonId),
                status: 'completed',
                watch_percent: '100',
                _csrf: '<?= Session::csrf() ?>'
            }).toString()
        }).then(r => r.json()).then(j => {
            if (j.success) {
                markBtn.classList.remove('btn-outline-success');
                markBtn.classList.add('btn-success');
                markBtn.textContent = 'Completed';
                markBtn.disabled = true;
                currentCompleted = true;
                const progress = Number(j.progress || 0);
                const progressText = document.getElementById('courseProgress');
                const progressBar = document.getElementById('courseProgressBar');
                if (progressText) progressText.textContent = Math.round(progress) + '%';
                if (progressBar) {
                    progressBar.style.width = progress + '%';
                    if (progress >= 100) progressBar.classList.add('bg-success');
                }
                if (j.course_completed) {
                    document.getElementById('completionCertificateBanner')?.classList.remove('d-none');
                }
                // update the lesson item icon
                const li = document.querySelector('.lesson-item.current i');
                if (li) { li.className = 'bi bi-check-circle-fill text-success'; }
            } else {
                alert(j.message || 'Unable to mark complete');
            }
        }).catch(()=> alert('Failed to update progress'));
    });
}

// Previous/Next navigation
(function(){
    const currentId = <?= (int)($lesson['id'] ?? 0) ?>;
    const allLessons = [];

    // Collect all lessons in order from the sidebar
    document.querySelectorAll('.lesson-item a[href*="lesson_id"]').forEach(link => {
        const match = link.href.match(/lesson_id=(\d+)/);
        if (match) allLessons.push(parseInt(match[1]));
    });

    const currentIndex = allLessons.indexOf(currentId);
    const prevBtn = document.getElementById('prevLesson');
    const nextBtn = document.getElementById('nextLesson');

    if (prevBtn) {
        if (currentIndex > 0) {
            const prevId = allLessons[currentIndex - 1];
            prevBtn.href = '<?= BASE_URL ?>/lesson?lesson_id=' + prevId;
            prevBtn.classList.remove('disabled');
        } else {
            prevBtn.classList.add('disabled');
            prevBtn.style.pointerEvents = 'none';
            prevBtn.style.opacity = '0.5';
        }
    }

    if (nextBtn) {
        if (currentIndex >= 0 && currentIndex < allLessons.length - 1) {
            const nextId = allLessons[currentIndex + 1];
            nextBtn.href = '<?= BASE_URL ?>/lesson?lesson_id=' + nextId;
            nextBtn.classList.remove('disabled');
        } else {
            nextBtn.classList.add('disabled');
            nextBtn.style.pointerEvents = 'none';
            nextBtn.style.opacity = '0.5';
        }

        nextBtn.addEventListener('click', function(e) {
            if (!currentCompleted && !<?= $can_manage_course ? 'true' : 'false' ?>) {
                e.preventDefault();
                alert(currentIsQuiz ? 'Pass this quiz before continuing.' : 'Mark this lesson complete before continuing.');
            }
        });
    }
})();
</script>
