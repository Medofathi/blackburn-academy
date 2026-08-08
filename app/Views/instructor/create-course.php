<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Instructor: Create Course
 * ---------------------------------------------------------------
 */

use App\Core\Session;

/* Load categories from DB */
$categories = [];
try {
    $catModel   = new \App\Models\Category();
    $categories = $catModel->all();
} catch (\Throwable) {
    /* Fallback static list if DB not yet seeded */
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

/* Old input for re-fill after validation error */
$old = fn(string $k, string $default = '') =>
    htmlspecialchars(Session::old($k, $default));
?>

<!-- Page header -->
<div class="d-flex align-items-center justify-content-between mb-4" data-aos="fade-down">
    <div>
        <h2 class="ins-page-title">Create New Course</h2>
        <p class="ins-page-sub">Fill in the details below to publish your course.</p>
    </div>
    <a href="<?= BASE_URL ?>/instructor/courses"
       class="btn btn-sm"
       style="background:rgba(255,255,255,.08);color:#fff;border:1px solid rgba(255,255,255,.15);border-radius:9px;">
        <i class="bi bi-arrow-left me-1"></i> Back to Courses
    </a>
</div>

<form method="POST"
      action="<?= BASE_URL ?>/instructor/create-course"
      enctype="multipart/form-data"
      novalidate
      id="createCourseForm">

    <input type="hidden" name="_csrf" value="<?= Session::csrf() ?>">

    <div class="row g-4">

        <!-- ── Left column — main details ── -->
        <div class="col-lg-8">

            <!-- Basic info card -->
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
                                   placeholder="e.g. Accounting Fundamentals for Beginners"
                                   required>
                        </div>

                        <div class="col-12">
                            <label class="ins-label">Subtitle</label>
                            <input type="text" name="subtitle" class="ins-input"
                                   value="<?= $old('subtitle') ?>"
                                   placeholder="A short, catchy subtitle for your course">
                        </div>

                        <div class="col-12">
                            <label class="ins-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="ins-input"
                                      rows="7"
                                      placeholder="Describe what students will learn, who it's for, and what makes your course unique…"
                                      required
                                      style="resize:vertical;"><?= $old('description') ?></textarea>
                        </div>

                    </div>

                </div>
            </div>

            <div class="ins-card mb-4" data-aos="fade-up" data-aos-delay="40">
                <div class="ins-card-header">
                    <h5 class="ins-card-title"><i class="bi bi-mortarboard-fill" style="color:#3b82f6;"></i> Learning Design</h5>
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

            <!-- Media card -->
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
                        <p class="ins-upload-text">Drag &amp; drop or click to upload</p>
                        <p class="ins-upload-sub">JPG, PNG or WEBP — recommended 1280×720px</p>
                        <input type="file" name="thumbnail" id="thumbnailInput"
                               accept="image/jpeg,image/png,image/webp"
                               style="position:absolute;inset:0;opacity:0;cursor:pointer;">
                        <img id="thumbnailPreview"
                             style="display:none;max-width:100%;max-height:200px;border-radius:10px;margin-top:14px;"
                             alt="Thumbnail preview">
                    </div>
                </div>
            </div>

            <!-- Lessons card -->
            <div class="ins-card mb-4" data-aos="fade-up" data-aos-delay="80">
                <div class="ins-card-header">
                    <h5 class="ins-card-title"><i class="bi bi-collection-play-fill" style="color:#2563eb;"></i> Add Lessons</h5>
                </div>
                <div class="ins-card-body">
                    <p class="text-muted small">You can add lessons now — they will be attached to the course after it is saved. If you haven't saved the course yet, lessons will still be stored once the course is created.</p>

                    <div id="lessonsList"></div>

                    <button type="button" id="addLessonBtn" class="btn btn-sm" style="background:#6366f1;color:#fff;border-radius:8px;padding:8px 12px;">
                        <i class="bi bi-plus-lg me-1"></i> Add Lesson
                    </button>
                </div>
            </div>

        </div>

        <!-- ── Right column — settings ── -->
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

                        <!-- Category — integer ID -->
                        <div class="col-12">
                            <label class="ins-label">Category <span class="text-danger">*</span></label>
                            <select name="category" class="ins-input ins-select" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int) $cat['id'] ?>"
                                        <?= (int)Session::old('category',0) === (int)$cat['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Level -->
                        <div class="col-12">
                            <label class="ins-label">Level</label>
                            <select name="level" class="ins-input ins-select">
                                <option value="">Select level</option>
                                <?php foreach (['Beginner','Intermediate','Advanced','All Levels'] as $lv): ?>
                                    <option value="<?= $lv ?>" <?= $old('level') === $lv ? 'selected' : '' ?>>
                                        <?= $lv ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Language -->
                        <div class="col-12">
                            <label class="ins-label">Language</label>
                            <select name="language" class="ins-input ins-select">
                                <?php foreach (['English','Arabic','French','Spanish','Other'] as $lang): ?>
                                    <option value="<?= $lang ?>" <?= ($old('language','English') === $lang) ? 'selected' : '' ?>>
                                        <?= $lang ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Price -->
                        <div class="col-6">
                            <label class="ins-label">Price (AUD)</label>
                            <input type="number" name="price" class="ins-input"
                                   value="<?= $old('price','0') ?>"
                                   min="0" step="0.01" placeholder="0 = Free">
                        </div>

                        <!-- Discount price -->
                        <div class="col-6">
                            <label class="ins-label">Sale Price</label>
                            <input type="number" name="discount_price" class="ins-input"
                                   value="<?= $old('discount_price') ?>"
                                   min="0" step="0.01" placeholder="Optional">
                        </div>

                        <!-- Lessons count -->
                        <div class="col-6">
                            <label class="ins-label">Lessons</label>
                            <input type="number" name="lessons_count" class="ins-input"
                                   value="<?= $old('lessons_count') ?>"
                                   min="0" step="1" placeholder="Total number of lessons">
                        </div>

                        <!-- Status -->
                        <div class="col-12">
                            <label class="ins-label">Publication Status</label>
                            <select name="status" class="ins-input ins-select">
                                <option value="draft"     <?= $old('status','draft') === 'draft'     ? 'selected' : '' ?>>Draft</option>
                                <option value="published" <?= $old('status','draft') === 'published' ? 'selected' : '' ?>>Published</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <input type="hidden" name="certificate_enabled" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="certificateEnabled" name="certificate_enabled" value="1" <?= Session::old('certificate_enabled', '1') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="certificateEnabled">Issue certificates after completion</label>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Submit card -->
            <div class="ins-card" data-aos="fade-up" data-aos-delay="80">
                <div class="ins-card-body">
                    <button type="submit" name="status_action" value="published"
                            class="btn w-100 mb-2"
                            style="background:#10b981;color:#fff;border-radius:10px;font-weight:700;padding:12px;">
                        <i class="bi bi-send-fill me-2"></i> Publish Course
                    </button>
                    <button type="submit" name="status_action" value="draft"
                            class="btn w-100"
                            style="background:rgba(255,255,255,.08);color:#fff;border:1px solid rgba(255,255,255,.15);border-radius:10px;font-weight:600;padding:12px;">
                        <i class="bi bi-floppy-fill me-2"></i> Save as Draft
                    </button>
                </div>
            </div>

        </div>

    </div>

</form>

<!-- Page styles -->
<style>
.ins-page-title { font-family:'Poppins',sans-serif; font-size:1.5rem; font-weight:800; color:#f0f6fc; margin:0 0 2px; }
.ins-page-sub   { color:#8b949e; font-size:.85rem; margin:0; }

.ins-label {
    display:block; font-size:.82rem; font-weight:700;
    color:#c9d1d9; margin-bottom:7px;
}
.ins-input {
    width:100%; background:#0d1117;
    border:1.5px solid #30363d; border-radius:10px;
    color:#f0f6fc; font-size:.9rem; padding:10px 14px;
    outline:none; transition:.25s;
    font-family:'Inter',sans-serif;
}
.ins-input:focus { border-color:#10b981; box-shadow:0 0 0 3px rgba(16,185,129,.15); }
.ins-input::placeholder { color:#8b949e; }
textarea.ins-input { resize:vertical; }
.ins-select { appearance:none; cursor:pointer; }

.ins-upload-zone {
    position:relative; border:2px dashed #30363d; border-radius:14px;
    padding:36px 20px; text-align:center; cursor:pointer;
    transition:.25s; background:#0d1117;
}
.ins-upload-zone:hover { border-color:#10b981; background:rgba(16,185,129,.05); }
.ins-upload-icon { font-size:2.2rem; color:#8b949e; display:block; margin-bottom:10px; }
.ins-upload-text { color:#c9d1d9; font-weight:600; font-size:.9rem; margin:0 0 4px; }
.ins-upload-sub  { color:#8b949e; font-size:.78rem; margin:0; }
</style>

<!-- Thumbnail preview JS -->
<script>
document.getElementById('thumbnailInput')?.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const img = document.getElementById('thumbnailPreview');
        img.src     = e.target.result;
        img.style.display = 'block';
        document.querySelector('.ins-upload-icon').style.display = 'none';
        document.querySelector('.ins-upload-text').style.display = 'none';
        document.querySelector('.ins-upload-sub').style.display  = 'none';
    };
    reader.readAsDataURL(file);
});

/* Submit button sets the status field */
document.querySelectorAll('[name="status_action"]').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelector('[name="status"]').value = btn.value;
    });
});

// Lessons repeater
let lessonIndex = 0;
const lessonsList = document.getElementById('lessonsList');
document.getElementById('addLessonBtn')?.addEventListener('click', () => {
    const idx = lessonIndex++;
    const wrap = document.createElement('div');
    wrap.className = 'mb-3 p-3';
    wrap.style.border = '1px solid rgba(255,255,255,.04); border-radius:10px;';
    wrap.innerHTML = `
        <div class="row g-2 align-items-center">
            <div class="col-8">
                <input type="text" name="lessons[${idx}][title]" class="ins-input" placeholder="Lesson title" required>
            </div>
            <div class="col-4">
                <select name="lessons[${idx}][lesson_type]" class="ins-input">
                    <option value="video">Video</option>
                    <option value="text">Text</option>
                    <option value="pdf">PDF</option>
                    <option value="link">Link</option>
                </select>
            </div>
            <div class="col-12 mt-2">
                <input type="text" name="lessons[${idx}][video_url]" class="ins-input" placeholder="Video URL or file path (optional)">
            </div>
            <div class="col-6 mt-2">
                <input type="text" name="lessons[${idx}][duration]" class="ins-input" placeholder="Duration (e.g. 10m)">
            </div>
            <div class="col-6 mt-2 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger remove-lesson">Remove</button>
            </div>
            <div class="col-12 mt-2">
                <textarea name="lessons[${idx}][description]" class="ins-input" rows="3" placeholder="Lesson description (optional)"></textarea>
            </div>
            <div class="col-12 mt-2 form-check form-switch">
                <input class="form-check-input" type="checkbox" id="lessonAiEnabled_${idx}" name="lessons[${idx}][ai_enabled]">
                <label class="form-check-label text-muted" for="lessonAiEnabled_${idx}">Enable AI Lesson Coach</label>
            </div>
            <div class="col-12 mt-2">
                <label class="ins-label" style="margin-bottom:8px;">AI System Prompt</label>
                <textarea name="lessons[${idx}][ai_prompt]" class="ins-input" rows="3" placeholder="Optional instructions for the AI coach."></textarea>
            </div>
            <div class="col-12 mt-2">
                <label class="ins-label" style="margin-bottom:8px;">AI Lesson Context</label>
                <textarea name="lessons[${idx}][ai_context]" class="ins-input" rows="3" placeholder="Optional lesson-specific context to include in AI responses."></textarea>
            </div>
        </div>
    `;

    wrap.querySelector('.remove-lesson').addEventListener('click', () => wrap.remove());
    lessonsList.appendChild(wrap);
});
</script>
