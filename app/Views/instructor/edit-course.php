<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Instructor: Edit Course
 * ---------------------------------------------------------------
 */

use App\Core\Session;

$course = $course ?? [];
$categories = $categories ?? [];
$sections = $sections ?? [];
$lessons  = $lessons ?? [];

$old = fn(string $k, $default = '') => htmlspecialchars(Session::old($k, $course[$k] ?? $default));

$unassignedLessons = $lessons[0] ?? [];
$lessonCount = array_sum(array_map('count', $lessons));
$sectionCount = count($sections);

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
?>

<div class="d-flex align-items-center justify-content-between mb-4" data-aos="fade-down">
    <div>
        <h2 class="ins-page-title">Edit Course</h2>
        <p class="ins-page-sub">Update your course details, thumbnail, price and lesson information.</p>
    </div>
    <a href="<?= BASE_URL ?>/instructor/courses"
       class="btn btn-sm"
       style="background:rgba(255,255,255,.08);color:#fff;border:1px solid rgba(255,255,255,.15);border-radius:9px;">
        <i class="bi bi-arrow-left me-1"></i> Back to Courses
    </a>
</div>

<form method="POST"
      action="<?= BASE_URL ?>/instructor/courses/edit"
      enctype="multipart/form-data"
      novalidate
      id="editCourseForm">

    <input type="hidden" name="_csrf" value="<?= Session::csrf() ?>">
    <input type="hidden" name="course_id" value="<?= (int)$course['id'] ?>">

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="ins-card mb-4" data-aos="fade-up">
                <div class="ins-card-header">
                    <h5 class="ins-card-title">
                        <i class="bi bi-info-circle-fill" style="color:#10b981;"></i>
                        Course Information
                    </h5>
                </div>
                <div class="ins-card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="ins-label">Course Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="ins-input"
                                   value="<?= $old('title') ?>"
                                   placeholder="Course title"
                                   required>
                        </div>

                        <div class="col-12">
                            <label class="ins-label">Subtitle</label>
                            <input type="text" name="subtitle" class="ins-input"
                                   value="<?= $old('subtitle') ?>"
                                   placeholder="Course subtitle">
                        </div>

                        <div class="col-12">
                            <label class="ins-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="ins-input"
                                      rows="7"
                                      placeholder="Course description"
                                      required
                                      style="resize:vertical;"><?= $old('description') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

                        <div class="ins-card mb-4" data-aos="fade-up" data-aos-delay="40">
                <div class="ins-card-header">
                    <h5 class="ins-card-title">
                        <i class="bi bi-mortarboard-fill" style="color:#3b82f6;"></i>
                        Learning Design
                    </h5>
                </div>
                <div class="ins-card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="ins-label">Estimated Duration</label>
                            <input type="text" name="duration" class="ins-input" value="<?= $old('duration') ?>" placeholder="e.g. 6 hours">
                        </div>
                        <div class="col-md-8">
                            <label class="ins-label">Target Audience</label>
                            <textarea name="target_audience" class="ins-input" rows="2" placeholder="Who should take this course?"><?= $old('target_audience') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="ins-label">Learning Outcomes</label>
                            <textarea name="learning_outcomes" class="ins-input" rows="4" placeholder="Enter one measurable outcome per line."><?= $old('learning_outcomes') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="ins-label">Requirements / Prerequisites</label>
                            <textarea name="requirements" class="ins-input" rows="3" placeholder="What should learners know or prepare?"><?= $old('requirements') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ins-card mb-4" data-aos="fade-up" data-aos-delay="60">
                <div class="ins-card-header">
                    <h5 class="ins-card-title">
                        <i class="bi bi-image-fill" style="color:#f59e0b;"></i>
                        Course Thumbnail
                    </h5>
                </div>
                <div class="ins-card-body">
                    <div class="ins-upload-zone" id="thumbnailZone">
                        <i class="bi bi-cloud-upload-fill ins-upload-icon"></i>
                        <p class="ins-upload-text">Drag & drop or click to upload a new thumbnail</p>
                        <p class="ins-upload-sub">JPG, PNG or WEBP — recommended 1280×720px</p>
                        <input type="file" name="thumbnail" id="thumbnailInput"
                               accept="image/jpeg,image/png,image/webp"
                               style="position:absolute;inset:0;opacity:0;cursor:pointer;">
                        <?php if (!empty($course['thumbnail'])): ?>
                            <img id="thumbnailPreview"
                                 src="<?= BASE_URL ?>/public/assets/uploads/courses/<?= htmlspecialchars($course['thumbnail']) ?>"
                                 style="max-width:100%;max-height:200px;border-radius:10px;margin-top:14px;"
                                 alt="Current thumbnail">
                        <?php else: ?>
                            <img id="thumbnailPreview"
                                 style="display:none;max-width:100%;max-height:200px;border-radius:10px;margin-top:14px;"
                                 alt="Thumbnail preview">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ins-card mb-4" data-aos="fade-up" data-aos-delay="40">
                <div class="ins-card-header">
                    <h5 class="ins-card-title">
                        <i class="bi bi-sliders" style="color:#6366f1;"></i>
                        Course Settings
                    </h5>
                </div>
                <div class="ins-card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="ins-label">Category <span class="text-danger">*</span></label>
                            <select name="category" class="ins-input ins-select" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int)$cat['id'] ?>"
                                        <?= ((int)($course['category_id'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="ins-label">Level</label>
                            <select name="level" class="ins-input ins-select">
                                <?php foreach (['Beginner','Intermediate','Advanced','All Levels'] as $lv): ?>
                                    <option value="<?= $lv ?>" <?= ($course['level'] ?? '') === $lv ? 'selected' : '' ?>>
                                        <?= $lv ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="ins-label">Language</label>
                            <select name="language" class="ins-input ins-select">
                                <?php foreach (['English','Arabic','French','Spanish','Other'] as $lang): ?>
                                    <option value="<?= $lang ?>" <?= ($course['language'] ?? 'English') === $lang ? 'selected' : '' ?>>
                                        <?= $lang ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-6">
                            <label class="ins-label">Price (AUD)</label>
                            <input type="number" name="price" class="ins-input"
                                   value="<?= htmlspecialchars((string)($course['price'] ?? 0)) ?>"
                                   min="0" step="0.01" placeholder="0 = Free">
                        </div>

                        <div class="col-6">
                            <label class="ins-label">Sale Price</label>
                            <input type="number" name="discount_price" class="ins-input"
                                   value="<?= htmlspecialchars((string)($course['discount_price'] ?? '')) ?>"
                                   min="0" step="0.01" placeholder="Optional">
                        </div>

                        <div class="col-6">
                            <label class="ins-label">Lessons</label>
                            <input type="number" name="lessons_count" class="ins-input"
                                   value="<?= htmlspecialchars((string)($course['lessons_count'] ?? '')) ?>"
                                   min="0" step="1" placeholder="Total number of lessons">
                        </div>

                        <div class="col-12">
                            <label class="ins-label">Publication Status</label>
                            <select name="status" class="ins-input ins-select">
                                <option value="draft" <?= ($course['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                                <option value="published" <?= ($course['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                                <option value="archived" <?= ($course['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Archived</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <input type="hidden" name="certificate_enabled" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="certificateEnabled" name="certificate_enabled" value="1" <?= (int)($course['certificate_enabled'] ?? 0) === 1 ? 'checked' : '' ?>>
                                <label class="form-check-label" for="certificateEnabled">Issue certificates after completion</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ins-card mb-4" data-aos="fade-up" data-aos-delay="60">
                <div class="ins-card-header">
                    <h5 class="ins-card-title"><i class="bi bi-list-ul" style="color:#22c55e;"></i> Curriculum Summary</h5>
                </div>
                <div class="ins-card-body">
                    <div class="mb-3">
                        <div class="text-muted small">Modules</div>
                        <div class="fw-bold fs-4"><?= $sectionCount ?></div>
                    </div>
                    <div class="mb-3">
                        <div class="text-muted small">Total Lessons</div>
                        <div class="fw-bold fs-4"><?= $lessonCount ?></div>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="#lesson-management" class="btn btn-sm btn-outline-secondary">Jump to Lessons</a>
                        <a href="<?= BASE_URL ?>/instructor/curriculum?course=<?= (int)$course['id'] ?>" class="btn btn-sm btn-outline-secondary">Open Curriculum Builder</a>
                    </div>
                </div>
            </div>

            <div class="ins-card" data-aos="fade-up" data-aos-delay="80">
                <div class="ins-card-body">
                    <button type="submit" class="btn w-100 mb-2"
                            style="background:#10b981;color:#fff;border-radius:10px;font-weight:700;padding:12px;">
                        <i class="bi bi-save-fill me-2"></i> Save Changes
                    </button>
                    <a href="<?= BASE_URL ?>/instructor/curriculum?course=<?= (int)$course['id'] ?>"
                       class="btn w-100"
                       style="background:rgba(255,255,255,.08);color:#fff;border:1px solid rgba(255,255,255,.15);border-radius:10px;font-weight:600;padding:12px;">
                        <i class="bi bi-list-ul me-2"></i> Manage Curriculum
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

    <div class="ins-card mb-4" id="lesson-management" data-aos="fade-up" data-aos-delay="100">
        <div class="ins-card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h5 class="ins-card-title"><i class="bi bi-journal-bookmark-fill" style="color:#3b82f6;"></i> Lesson Management</h5>
                <p class="text-muted small mb-0">View lessons, sections, and quick edit links for this course.</p>
            </div>
            <a href="<?= BASE_URL ?>/instructor/curriculum?course=<?= (int)$course['id'] ?>" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Lesson
            </a>
        </div>
        <div class="ins-card-body">
            <div class="row g-4">
                <div class="col-xl-6">
                    <div class="mb-3">
                        <h6 class="mb-2">Modules</h6>
                        <?php if (empty($sections)): ?>
                            <p class="text-muted small mb-0">No sections created yet.</p>
                        <?php else: ?>
                            <ul class="ins-list">
                                <?php foreach ($sections as $section): ?>
                                    <li>
                                        <strong><?= htmlspecialchars($section['title']) ?></strong>
                                        <span class="text-muted small">(<?= count($lessons[(int)$section['id']] ?? []) ?> lessons)</span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <div>
                        <h6 class="mb-2">Unassigned Lessons</h6>
                        <?php if (empty($unassignedLessons)): ?>
                            <p class="text-muted small mb-0">No unassigned lessons.</p>
                        <?php else: ?>
                            <ul class="ins-list">
                                <?php foreach ($unassignedLessons as $lesson): ?>
                                    <li>
                                        <?= htmlspecialchars($lesson['title']) ?>
                                        <span class="text-muted small">&middot; <?= lessonTypeLabel($lesson['lesson_type'] ?? 'text') ?></span>
                                        <?php if (($lesson['lesson_type'] ?? '') === 'quiz'): ?>
                                            <a href="<?= BASE_URL ?>/instructor/curriculum/quiz/edit?lesson=<?= (int)$lesson['id'] ?>" class="ins-link">Edit Quiz</a>
                                        <?php else: ?>
                                            <a href="<?= BASE_URL ?>/instructor/curriculum/lesson/edit?lesson=<?= (int)$lesson['id'] ?>" class="ins-link">Edit</a>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-xl-6">
                    <h6 class="mb-2">Lessons by Module</h6>
                    <?php if (empty($sections)): ?>
                        <p class="text-muted small">Create a section to begin organizing lessons.</p>
                    <?php else: ?>
                        <?php foreach ($sections as $section): ?>
                            <?php $sectionLessons = $lessons[(int)$section['id']] ?? []; ?>
                            <div class="mb-3">
                                <div class="fw-semibold mb-2"><?= htmlspecialchars($section['title']) ?></div>
                                <?php if (empty($sectionLessons)): ?>
                                    <p class="text-muted small mb-0">No lessons in this section yet.</p>
                                <?php else: ?>
                                    <ul class="ins-list">
                                        <?php foreach ($sectionLessons as $lesson): ?>
                                            <li>
                                                <?= htmlspecialchars($lesson['title']) ?>
                                                <span class="text-muted small">&middot; <?= lessonTypeLabel($lesson['lesson_type'] ?? 'text') ?></span>
                                                <?php if (($lesson['lesson_type'] ?? '') === 'quiz'): ?>
                                            <a href="<?= BASE_URL ?>/instructor/curriculum/quiz/edit?lesson=<?= (int)$lesson['id'] ?>" class="ins-link">Edit Quiz</a>
                                        <?php else: ?>
                                            <a href="<?= BASE_URL ?>/instructor/curriculum/lesson/edit?lesson=<?= (int)$lesson['id'] ?>" class="ins-link">Edit</a>
                                        <?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<style>
.ins-page-title { font-family:'Poppins',sans-serif; font-size:1.5rem; font-weight:800; color:#f0f6fc; margin:0 0 2px; }
.ins-page-sub   { color:#8b949e; font-size:.85rem; margin:0; }
.ins-label { display:block; font-size:.82rem; font-weight:700; color:#c9d1d9; margin-bottom:7px; }
.ins-input { width:100%; background:#0d1117; border:1.5px solid #30363d; border-radius:10px; color:#f0f6fc; font-size:.9rem; padding:10px 14px; outline:none; transition:.25s; font-family:'Inter',sans-serif; }
.ins-input:focus { border-color:#10b981; box-shadow:0 0 0 3px rgba(16,185,129,.15); }
.ins-input::placeholder { color:#8b949e; }
.ins-select { appearance:none; cursor:pointer; }
.ins-upload-zone { position:relative; border:2px dashed #30363d; border-radius:14px; padding:36px 20px; text-align:center; cursor:pointer; transition:.25s; background:#0d1117; }
.ins-upload-zone:hover { border-color:#10b981; background:rgba(16,185,129,.05); }
.ins-upload-icon { font-size:2.2rem; color:#8b949e; display:block; margin-bottom:10px; }
.ins-upload-text { color:#c9d1d9; font-weight:600; font-size:.9rem; margin:0 0 4px; }
.ins-upload-sub  { color:#8b949e; font-size:.78rem; margin:0; }
</style>

<script>
document.getElementById('thumbnailInput')?.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const img = document.getElementById('thumbnailPreview');
        img.src = e.target.result;
        img.style.display = 'block';
        document.querySelector('.ins-upload-icon')?.style.display = 'none';
        document.querySelector('.ins-upload-text')?.style.display = 'none';
        document.querySelector('.ins-upload-sub')?.style.display = 'none';
    };
    reader.readAsDataURL(file);
});
</script>
