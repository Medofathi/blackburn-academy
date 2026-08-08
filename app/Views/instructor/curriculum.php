<?php
/**
 * Blackburn Business Academy — Instructor Curriculum Builder
 */

$course    = $course ?? [];
$sections  = $sections ?? [];
$lessons   = $lessons ?? [];

$courseTitle = htmlspecialchars($course['title'] ?? 'Course Curriculum');
$courseSlug  = htmlspecialchars($course['slug'] ?? '');
$courseStatus= htmlspecialchars($course['status'] ?? 'draft');
$courseLevel = htmlspecialchars($course['level'] ?? '—');
$coursePrice = (float)($course['price'] ?? 0);
$coursePriceLabel = $coursePrice <= 0 ? 'Free' : '$'.number_format($coursePrice, 0);
$sectionCount = count($sections);
$lessonCount   = array_sum(array_map(fn($list) => count($list), $lessons));

function lessonTypeLabel(string $type): string
{
    return match ($type) {
        'video'      => 'Video',
        'text'       => 'Text',
        'pdf'        => 'PDF',
        'assignment' => 'Assignment',
        'quiz'       => 'Quiz',
        'link'       => 'Link',
        'live'       => 'Live',
        default      => 'Text',
    };
}

function moduleQuizBadge(?array $moduleQuiz): string
{
    return !empty($moduleQuiz) ? 'Quiz ready' : 'No quiz yet';
}

function moduleQuizButtonLabel(?array $moduleQuiz): string
{
    return !empty($moduleQuiz) ? 'Edit Quiz' : 'Add Quiz';
}
?>

<link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/curriculum.css">
<div class="d-flex align-items-center justify-content-between mb-4" data-aos="fade-down">
    <div>
        <h2 class="ins-page-title">Curriculum Builder</h2>
        <p class="ins-page-sub">Organise modules, lessons, and learning blocks for this course.</p>
    </div>
    <a href="<?= BASE_URL ?>/instructor/courses"
       class="btn btn-sm"
       style="background:rgba(255,255,255,.08);color:#fff;border:1px solid rgba(255,255,255,.15);border-radius:9px;">
        <i class="bi bi-arrow-left me-1"></i> Back to Courses
    </a>
</div>

<div class="row g-4">
    <div class="col-xl-4">
        <div class="ins-card mb-4" data-aos="fade-up">
            <div class="ins-card-header">
                <h5 class="ins-card-title"><i class="bi bi-journal-bookmark-fill" style="color:#6366f1;"></i> Course Overview</h5>
            </div>
            <div class="ins-card-body">
                <div class="mb-3">
                    <h4 class="mb-1" style="font-size:1.1rem;"><?= $courseTitle ?></h4>
                    <div class="text-muted" style="font-size:.85rem;">Status: <strong><?= ucfirst($courseStatus) ?></strong></div>
                </div>
                <div class="row g-2 text-muted small">
                    <div class="col-6">Level</div>
                    <div class="col-6 text-end"><?= $courseLevel ?></div>
                    <div class="col-6">Price</div>
                    <div class="col-6 text-end"><?= $coursePriceLabel ?></div>
                    <div class="col-6">Modules</div>
                    <div class="col-6 text-end"><?= $sectionCount ?></div>
                    <div class="col-6">Lessons</div>
                    <div class="col-6 text-end"><?= $lessonCount ?></div>
                </div>
            </div>
        </div>

        <div class="ins-card mb-4" id="add-module" data-aos="fade-up" data-aos-delay="40">
            <div class="ins-card-header">
                <h5 class="ins-card-title"><i class="bi bi-folder-plus" style="color:#10b981;"></i> Add Module</h5>
            </div>
            <div class="ins-card-body">
                <form id="createModuleForm" method="POST" action="<?= BASE_URL ?>/instructor/curriculum/section/create" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
                    <input type="hidden" name="course_id" value="<?= (int)$course['id'] ?>">
                    <div class="mb-3">
                        <label class="ins-label">Module Title</label>
                        <input type="text" name="title" id="moduleTitle" class="ins-input" placeholder="e.g. Module 1" required>
                    </div>
                    <div class="mb-3">
                        <label class="ins-label">Description</label>
                        <textarea name="description" id="moduleDescription" class="ins-input" rows="4" placeholder="Optional description"></textarea>
                    </div>
                    <div class="mb-3" style="border-top:1px solid rgba(255,255,255,.08);padding-top:16px;">
                        <h6 class="mb-2" style="font-weight:700;color:#f8fafc;">Optional Module Quiz</h6>
                        <label class="ins-label">Quiz JSON</label>
                        <textarea name="module_quiz_json" class="ins-input" rows="5" placeholder='[{"question":"...","options":{"a":"...","b":"..."},"correct":"a"}]'></textarea>
                        <small class="text-muted">Add a quiz now or come back later from each module card to add or edit it.</small>
                    </div>
                    <div class="mb-3">
                        <label class="ins-label">Or Upload Quiz File</label>
                        <input type="file" name="module_quiz_file" class="ins-input" accept=".csv,application/json,.json,.txt">
                        <small class="text-muted">Upload CSV or JSON quiz files. CSV should include question, option_a, option_b, option_c, option_d, correct.</small>
                    </div>
                    <button type="submit" class="btn w-100" style="background:#10b981;color:#fff;border-radius:10px;font-weight:700;padding:12px;">
                        <i class="bi bi-plus-lg me-1"></i> Create Module
                    </button>
                </form>
            </div>
        </div>

        <div class="ins-card mb-4" data-aos="fade-up" data-aos-delay="60">
            <div class="ins-card-header">
                <h5 class="ins-card-title"><i class="bi bi-file-earmark-plus" style="color:#f59e0b;"></i> Add Lesson</h5>
            </div>
            <div class="ins-card-body">
                <form id="createLessonForm" method="POST" action="<?= BASE_URL ?>/instructor/curriculum/lesson/create" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
                    <input type="hidden" name="course_id" value="<?= (int)$course['id'] ?>">
                    <div class="mb-3">
                        <label class="ins-label">Lesson Title</label>
                        <input type="text" name="title" id="lessonTitle" class="ins-input" placeholder="e.g. What is Accounting?" required>
                    </div>
                    <div class="mb-3">
                        <label class="ins-label">Assign to Module</label>
                        <select name="section_id" id="lessonModule" class="ins-input ins-select">
                            <option value="0">Unassigned</option>
                            <?php foreach ($sections as $section): ?>
                                <option value="<?= (int)$section['id'] ?>"><?= htmlspecialchars($section['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Select the module for this lesson or quiz. Quiz lessons are assigned the same way as standard lessons.</small>
                    </div>
                    <div class="mb-3">
                        <label class="ins-label">Type</label>
                        <select name="lesson_type" id="lessonType" class="ins-input ins-select" required>
                            <?php foreach (['text','video','pdf','assignment','quiz','link','live'] as $type): ?>
                                <option value="<?= $type ?>"><?= lessonTypeLabel($type) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3" id="lessonContentBlock" style="display:none;">
                        <label class="ins-label" id="lessonContentLabel">Lesson Content</label>
                        <textarea name="content" id="lessonContent" class="ins-input" rows="5" placeholder="Enter lesson content or quiz JSON here..."></textarea>
                        <small class="text-muted" id="lessonContentHelp">For quiz lessons enter JSON questions and options. Example: [{"question":"...","options":{"a":"...","b":"..."},"correct":"a"}]</small>
                    </div>
                    <div class="mb-3" id="quizFileBlock" style="display:none;">
                        <label class="ins-label">Quiz File Upload</label>
                        <input type="file" name="quiz_file" class="ins-input" accept=".csv,application/json,.json,.txt">
                        <small class="text-muted">Upload a CSV or JSON file for quiz questions. CSV headers: question, option_a, option_b, option_c, option_d, correct. Excel can be exported to CSV.</small>
                    </div>
                    <div class="mb-3">
                        <label class="ins-label">Duration</label>
                        <input type="text" name="duration" id="lessonDuration" class="ins-input" placeholder="e.g. 10m">
                    </div>
                    <div class="mb-3">
                        <label class="ins-label">Video URL</label>
                        <input type="text" name="video_url" id="lessonVideoUrl" class="ins-input" placeholder="YouTube or Vimeo URL">
                    </div>
                    <div class="mb-3 form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="lessonAiEnabled" name="ai_enabled">
                        <label class="form-check-label text-muted" for="lessonAiEnabled">Enable AI Lesson Coach</label>
                    </div>
                    <div class="mb-3">
                        <label class="ins-label">AI System Prompt</label>
                        <textarea name="ai_prompt" class="ins-input" rows="3" placeholder="Optional instructions for the coach. Example: Teach like a business instructor and stay focused on this lesson."></textarea>
                        <small class="text-muted">Optional. Leave blank to use the default AI assistant prompt.</small>
                    </div>
                    <div class="mb-3">
                        <label class="ins-label">AI Lesson Context</label>
                        <textarea name="ai_context" class="ins-input" rows="3" placeholder="Optional lesson-specific context, examples, or study notes to include when the AI answers."></textarea>
                        <small class="text-muted">Optional. This helps tailor the AI to this lesson without exposing it publicly.</small>
                    </div>
                    <div class="mb-3">
                        <label class="ins-label">Status</label>
                        <select name="status" id="lessonStatus" class="ins-input ins-select">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                    <button type="submit" class="btn w-100" style="background:#6366f1;color:#fff;border-radius:10px;font-weight:700;padding:12px;">
                        <i class="bi bi-plus-lg me-1"></i> Create Lesson
                    </button>
                </form>
                <script>
                    (function(){
                        const lessonType = document.getElementById('lessonType');
                        const contentBlock = document.getElementById('lessonContentBlock');
                        const quizFileBlock = document.getElementById('quizFileBlock');
                        const contentLabel = document.getElementById('lessonContentLabel');
                        const contentHelp = document.getElementById('lessonContentHelp');

                        const updateContentVisibility = () => {
                            const value = lessonType.value;
                            if (value === 'quiz' || value === 'text' || value === 'assignment' || value === 'link') {
                                contentBlock.style.display = 'block';
                            } else {
                                contentBlock.style.display = 'none';
                            }
                            if (value === 'quiz') {
                                quizFileBlock.style.display = 'block';
                                contentLabel.textContent = 'Quiz JSON';
                                contentHelp.textContent = 'Enter quiz JSON. Example: [{"question":"...","options":{"a":"...","b":"..."},"correct":"a"}]';
                            } else {
                                quizFileBlock.style.display = 'none';
                                contentLabel.textContent = 'Lesson Content';
                                contentHelp.textContent = 'Enter lesson content or quiz JSON here for quiz lessons.';
                            }
                        };

                        if (lessonType && contentBlock && quizFileBlock) {
                            lessonType.addEventListener('change', updateContentVisibility);
                            updateContentVisibility();
                        }
                    })();
                </script>
            </div>
        </div>
    </div>

    <div class="col-xl-8" data-aos="fade-up" data-aos-delay="20">
        <div class="ins-card mb-4">
            <div class="ins-card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h5 class="ins-card-title"><i class="bi bi-tree-fill" style="color:#2563eb;"></i> Course Curriculum</h5>
                    <p class="text-muted small mb-0">Drag modules and lessons to reorder them. Click a lesson to open the Lesson Builder.</p>
                </div>
                <div class="d-flex gap-2">
                    <button id="expandAll" type="button" class="btn btn-sm btn-outline-secondary">Expand All</button>
                    <button id="collapseAll" type="button" class="btn btn-sm btn-outline-secondary">Collapse All</button>
                </div>
            </div>
            <div class="ins-card-body">
                <input type="hidden" id="csrf_token" value="<?= \App\Core\Session::csrf() ?>">

                <?php if (empty($sections) && empty($lessons[0])): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-folder2-open" style="font-size:3rem;color:#10b981;display:block;margin-bottom:16px;"></i>
                        <h4 style="color:#0f172a;margin-bottom:8px;">No modules yet</h4>
                        <p style="color:#64748b;font-size:.95rem;max-width:420px;margin:0 auto 20px;">
                            Add your first module and lesson to structure the curriculum in a modern tree view.
                        </p>
                        <button id="scrollToAddModule" class="btn btn-primary">Create Your First Module</button>
                    </div>
                <?php endif; ?>

                <div id="modulesList" class="accordion" data-module-list>
                    <?php foreach ($sections as $section):
                        $sectionLessons = $lessons[$section['id']] ?? [];
                        $moduleQuiz = $moduleQuizMap[(int)$section['id']] ?? null;
                        $moduleQuizContent = $moduleQuiz['content'] ?? '';
                        $moduleQuizBadgeLabel = moduleQuizBadge($moduleQuiz);
                        $moduleQuizButtonText = moduleQuizButtonLabel($moduleQuiz);
                    ?>
                        <div class="accordion-item module-card mb-3" data-module-id="<?= (int)$section['id'] ?>">
                            <h2 class="accordion-header" id="moduleHeading<?= (int)$section['id'] ?>">
                                <button class="accordion-button collapsed d-flex align-items-center justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#moduleCollapse<?= (int)$section['id'] ?>" aria-expanded="false" aria-controls="moduleCollapse<?= (int)$section['id'] ?>">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="module-drag-handle text-muted"><i class="bi bi-arrows-move"></i></span>
                                        <div>
                                            <div class="fw-semibold" style="color:#0f172a;"><?= htmlspecialchars($section['title']) ?></div>
                                            <?php if (!empty($section['description'])): ?>
                                                <div class="text-muted small"><?= htmlspecialchars($section['description']) ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-secondary"><?= count($sectionLessons) ?> lessons</span>
                                        <button type="button" class="btn btn-sm btn-outline-primary rename-module" data-module-id="<?= (int)$section['id'] ?>">Rename</button>
                                        <button type="button" class="btn btn-sm btn-outline-danger delete-module" data-module-id="<?= (int)$section['id'] ?>">Delete</button>
                                    </div>
                                </button>
                            </h2>
                            <div id="moduleCollapse<?= (int)$section['id'] ?>" class="accordion-collapse collapse" aria-labelledby="moduleHeading<?= (int)$section['id'] ?>" data-bs-parent="#modulesList">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                                        <div>
                                            <div class="text-muted small">Drag lessons within a module or between modules.</div>
                                            <div class="small mt-1" style="color:#64748b;">Module quiz: <strong><?= htmlspecialchars($moduleQuizBadgeLabel) ?></strong></div>
                                        </div>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <button type="button" class="btn btn-sm btn-outline-secondary toggle-module-quiz-form" data-module-id="<?= (int)$section['id'] ?>"><?= htmlspecialchars($moduleQuizButtonText) ?></button>
                                            <button type="button" class="btn btn-sm btn-primary add-lesson-module" data-module-id="<?= (int)$section['id'] ?>">Add Lesson</button>
                                        </div>
                                    </div>
                                    <div class="card border-0 mb-3 p-3" id="moduleQuizForm<?= (int)$section['id'] ?>" style="display:none;background:rgba(15,23,42,.03);">
                                        <form method="POST" action="<?= BASE_URL ?>/instructor/curriculum/module/quiz/save" enctype="multipart/form-data">
                                            <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
                                            <input type="hidden" name="module_id" value="<?= (int)$section['id'] ?>">
                                            <div class="mb-3">
                                                <label class="ins-label">Module Quiz JSON</label>
                                                <textarea name="module_quiz_json" class="ins-input" rows="5" placeholder='[{"question":"...","options":{"a":"...","b":"..."},"correct":"a"}]'><?= htmlspecialchars($moduleQuizContent) ?></textarea>
                                                <small class="text-muted">Paste quiz JSON or upload a CSV/JSON file to create or update the module quiz.</small>
                                            </div>
                                            <div class="mb-3">
                                                <label class="ins-label">Or Upload Quiz File</label>
                                                <input type="file" name="module_quiz_file" class="ins-input" accept=".csv,application/json,.json,.txt">
                                            </div>
                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-sm btn-primary">Save Quiz</button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary cancel-module-quiz-form">Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="list-group lesson-list" data-module-id="<?= (int)$section['id'] ?>">
                                        <?php if (empty($sectionLessons)): ?>
                                            <div class="list-group-item text-muted">No lessons in this module yet.</div>
                                        <?php endif; ?>
                                        <?php foreach ($sectionLessons as $lesson): ?>
                                            <div class="list-group-item lesson-card d-flex align-items-center justify-content-between mb-2" data-lesson-id="<?= (int)$lesson['id'] ?>" data-module-id="<?= (int)$section['id'] ?>">
                                                <div>
                                                    <div class="fw-semibold mb-1"><?= htmlspecialchars($lesson['title']) ?></div>
                                                    <div class="text-muted small">
                                                        <?= htmlspecialchars(lessonTypeLabel($lesson['lesson_type'] ?? 'text')) ?> • <?= ucfirst(htmlspecialchars($lesson['status'] ?? 'draft')) ?> • <?= htmlspecialchars($lesson['duration'] ?? '—') ?>
                                                    </div>
                                                </div>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <?php if (($lesson['lesson_type'] ?? '') === 'quiz'): ?>
                                                        <a href="<?= BASE_URL ?>/instructor/curriculum/quiz/edit?lesson=<?= (int)$lesson['id'] ?>" class="btn btn-outline-primary">Edit Quiz</a>
                                                    <?php else: ?>
                                                        <a href="<?= BASE_URL ?>/instructor/curriculum/lesson/edit?lesson=<?= (int)$lesson['id'] ?>" class="btn btn-outline-primary">Edit</a>
                                                    <?php endif; ?>
                                                    <form method="POST" action="<?= BASE_URL ?>/instructor/curriculum/lesson/delete" class="d-inline delete-lesson-form">
                                                        <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
                                                        <input type="hidden" name="id" value="<?= (int)$lesson['id'] ?>">
                                                        <button type="submit" class="btn btn-outline-danger delete-lesson" data-lesson-id="<?= (int)$lesson['id'] ?>">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if (!empty($lessons[0]) || !empty($lessons[''])): ?>
                        <div class="accordion-item module-card mb-3" data-module-id="0">
                            <h2 class="accordion-header" id="moduleHeadingUnassigned">
                                <button class="accordion-button collapsed d-flex align-items-center justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#moduleCollapseUnassigned" aria-expanded="false" aria-controls="moduleCollapseUnassigned">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="module-drag-handle text-muted"><i class="bi bi-arrows-move"></i></span>
                                        <div>
                                            <div class="fw-semibold" style="color:#0f172a;">Unassigned Lessons</div>
                                            <div class="text-muted small">Lessons without a module.</div>
                                        </div>
                                    </div>
                                    <span class="badge bg-secondary"><?= count($lessons[0]) ?> lessons</span>
                                </button>
                            </h2>
                            <div id="moduleCollapseUnassigned" class="accordion-collapse collapse" aria-labelledby="moduleHeadingUnassigned" data-bs-parent="#modulesList">
                                <div class="accordion-body">
                                    <div class="list-group lesson-list" data-module-id="0">
                                        <?php foreach ($lessons[0] as $lesson): ?>
                                            <div class="list-group-item lesson-card d-flex align-items-center justify-content-between mb-2" data-lesson-id="<?= (int)$lesson['id'] ?>" data-module-id="0">
                                                <div>
                                                    <div class="fw-semibold mb-1"><?= htmlspecialchars($lesson['title']) ?></div>
                                                    <div class="text-muted small">
                                                        <?= htmlspecialchars(lessonTypeLabel($lesson['lesson_type'] ?? 'text')) ?> • <?= ucfirst(htmlspecialchars($lesson['status'] ?? 'draft')) ?> • <?= htmlspecialchars($lesson['duration'] ?? '—') ?>
                                                    </div>
                                                </div>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <?php if (($lesson['lesson_type'] ?? '') === 'quiz'): ?>
                                                        <a href="<?= BASE_URL ?>/instructor/curriculum/quiz/edit?lesson=<?= (int)$lesson['id'] ?>" class="btn btn-outline-primary">Edit Quiz</a>
                                                    <?php else: ?>
                                                        <a href="<?= BASE_URL ?>/instructor/curriculum/lesson/edit?lesson=<?= (int)$lesson['id'] ?>" class="btn btn-outline-primary">Edit</a>
                                                    <?php endif; ?>
                                                    <form method="POST" action="<?= BASE_URL ?>/instructor/curriculum/lesson/delete" class="d-inline delete-lesson-form">
                                                        <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
                                                        <input type="hidden" name="id" value="<?= (int)$lesson['id'] ?>">
                                                        <button type="submit" class="btn btn-outline-danger delete-lesson" data-lesson-id="<?= (int)$lesson['id'] ?>">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
<script src="<?= BASE_URL ?>/public/assets/js/curriculum.js?v=<?= time() ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.toggle-module-quiz-form').forEach(function (button) {
            button.addEventListener('click', function () {
                const moduleId = this.getAttribute('data-module-id');
                const form = document.getElementById('moduleQuizForm' + moduleId);
                if (form) {
                    form.style.display = form.style.display === 'block' ? 'none' : 'block';
                }
            });
        });

        document.querySelectorAll('.cancel-module-quiz-form').forEach(function (button) {
            button.addEventListener('click', function () {
                const formPanel = this.closest('.card');
                if (formPanel) {
                    formPanel.style.display = 'none';
                }
            });
        });
    });
</script>
