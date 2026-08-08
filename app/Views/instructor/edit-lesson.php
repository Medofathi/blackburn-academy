<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Instructor: Edit Lesson
 * ---------------------------------------------------------------
 */

$course   = $course ?? [];
$lesson   = $lesson ?? [];
$sections = $sections ?? [];
?>

<div class="d-flex align-items-center justify-content-between mb-4" data-aos="fade-down">
    <div>
        <h2 class="ins-page-title">Edit Lesson</h2>
        <p class="ins-page-sub">Change lesson title, section, type and content for this course.</p>
    </div>
    <a href="<?= BASE_URL ?>/instructor/curriculum?course=<?= (int)$course['id'] ?>"
       class="btn btn-sm"
       style="background:rgba(255,255,255,.08);color:#fff;border:1px solid rgba(255,255,255,.15);border-radius:9px;">
        <i class="bi bi-arrow-left me-1"></i> Back to Curriculum
    </a>
</div>

<form action="<?= BASE_URL ?>/instructor/curriculum/lesson/update" method="POST" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="id" value="<?= (int)$lesson['id'] ?>">
    <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">

    <div class="ins-card mb-4" data-aos="fade-up">
        <div class="ins-card-header">
            <h5 class="ins-card-title">
                <i class="bi bi-pencil-square" style="color:#10b981;"></i>
                Lesson Details
            </h5>
        </div>
        <div class="ins-card-body">
            <div class="row g-3">
                <div class="col-12">
                    <label class="ins-label">Lesson Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="ins-input" value="<?= htmlspecialchars($lesson['title'] ?? '') ?>" required>
                </div>

                <div class="col-12">
                    <label class="ins-label">Lesson Description</label>
                    <textarea name="description" class="ins-input" rows="5"><?= htmlspecialchars($lesson['description'] ?? '') ?></textarea>
                </div>

                <div class="col-12" id="lessonContentBlock">
                    <label class="ins-label" id="lessonContentLabel">Lesson Content</label>
                    <textarea name="content" id="lessonContent" class="ins-input" rows="5"><?= htmlspecialchars($lesson['content'] ?? '') ?></textarea>
                    <small class="text-muted" id="lessonContentHelp">For quizzes enter JSON questions and options. Example: [{"question":"...","options":{"a":"...","b":"..."},"correct":"a"}]</small>
                </div>

                <div class="col-12" id="quizFileBlock" style="display:none;">
                    <label class="ins-label">Quiz File Upload</label>
                    <input type="file" name="quiz_file" class="ins-input" accept=".csv,application/json,.json,.txt">
                    <small class="text-muted">Upload a CSV or JSON file for quiz questions. CSV headers: question, option_a, option_b, option_c, option_d, correct. Excel can be exported to CSV.</small>
                </div>

                <div class="col-12">
                    <label class="ins-label">Module</label>
                    <select name="section_id" class="ins-input ins-select">
                        <option value="0">Unassigned</option>
                        <?php foreach ($sections as $section): ?>
                            <option value="<?= (int)$section['id'] ?>" <?= ((int)($lesson['section_id'] ?? 0) === (int)$section['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($section['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-6">
                    <label class="ins-label">Lesson Type</label>
                    <select name="lesson_type" id="lessonType" class="ins-input ins-select">
                        <?php foreach (['text','video','pdf','assignment','quiz','link','live'] as $type): ?>
                            <option value="<?= $type ?>" <?= ($lesson['lesson_type'] ?? 'text') === $type ? 'selected' : '' ?> >
                                <?= ucfirst($type) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-6">
                    <label class="ins-label">Duration</label>
                    <input type="text" name="duration" class="ins-input" value="<?= htmlspecialchars($lesson['duration'] ?? '') ?>" placeholder="e.g. 12m">
                </div>

                <div class="col-12">
                    <label class="ins-label">Video URL</label>
                    <input type="text" name="video_url" class="ins-input" value="<?= htmlspecialchars($lesson['video_url'] ?? '') ?>" placeholder="YouTube, Vimeo, or upload path">
                </div>

                <div class="col-12">
                    <label class="ins-label">Upload Video</label>
                    <input type="file" name="video_file" class="ins-input" accept="video/mp4,video/quicktime,video/x-msvideo">
                </div>

                <div class="col-12">
                    <label class="ins-label">Thumbnail Image</label>
                    <?php if (!empty($lesson['thumbnail'])): ?>
                        <div class="mb-2"><img src="<?= BASE_URL ?>/public/assets/uploads/images/<?= htmlspecialchars($lesson['thumbnail']) ?>" alt="thumbnail" style="max-width:160px;border-radius:8px;border:1px solid rgba(255,255,255,.04);"></div>
                    <?php endif; ?>
                    <input type="file" name="thumbnail" class="ins-input" accept="image/*">
                </div>

                <div class="col-12">
                    <label class="ins-label">Gallery Images</label>
                    <?php if (!empty($lesson['gallery_images'])):
                        $imgs = json_decode($lesson['gallery_images'], true) ?: [];
                        foreach ($imgs as $img): ?>
                            <img src="<?= BASE_URL ?>/public/assets/uploads/images/<?= htmlspecialchars($img) ?>" alt="gallery" style="max-width:96px;margin-right:8px;border-radius:6px;border:1px solid rgba(255,255,255,.04);">
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <input type="file" name="gallery_images[]" class="ins-input" accept="image/*" multiple>
                </div>

                <div class="col-12">
                    <label class="ins-label">Status</label>
                    <select name="status" class="ins-input ins-select">
                        <option value="draft" <?= ($lesson['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= ($lesson['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                </div>

                <div class="col-12 form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="lessonPreview" name="is_preview" <?= !empty($lesson['is_preview']) ? 'checked' : '' ?>>
                    <label class="form-check-label text-muted" for="lessonPreview">Mark as preview lesson</label>
                </div>
            </div>

            <div class="ins-card mt-4" style="border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.03);">
                <div class="ins-card-header px-0 pt-0">
                    <h5 class="ins-card-title">
                        <i class="bi bi-robot" style="color:#8b5cf6;"></i>
                        AI Lesson Coach
                    </h5>
                    <p class="text-muted mb-0" style="font-size:.85rem;">Enable a business-instructor style AI coach for this lesson. Leave it off for lessons that should stay standard.</p>
                </div>
                <div class="ins-card-body px-0 pb-0">
                    <div class="row g-3">
                        <div class="col-12 form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="aiEnabled" name="ai_enabled" <?= !empty($lesson['ai_enabled']) ? 'checked' : '' ?>>
                            <label class="form-check-label text-muted" for="aiEnabled">Enable AI Lesson Coach</label>
                        </div>

                        <div class="col-12">
                            <label class="ins-label">AI System Prompt</label>
                            <textarea name="ai_prompt" class="ins-input" rows="4" placeholder="Optional instructions for the coach. Example: Teach like a business instructor and stay focused on this lesson."><?= htmlspecialchars($lesson['ai_prompt'] ?? '') ?></textarea>
                            <small class="text-muted">Optional. Leave blank to use the default business-instructor style prompt.</small>
                        </div>

                        <div class="col-12">
                            <label class="ins-label">AI Lesson Context</label>
                            <textarea name="ai_context" class="ins-input" rows="5" placeholder="Optional lesson-specific context, examples, or study notes to include when the AI answers."><?= htmlspecialchars($lesson['ai_context'] ?? '') ?></textarea>
                            <small class="text-muted">Optional. This helps tailor the coach to the lesson without exposing it to students.</small>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn w-100 mt-4" style="background:#10b981;color:#fff;border-radius:10px;font-weight:700;padding:12px;">
                <i class="bi bi-save-fill me-2"></i> Save Lesson
            </button>
        </div>
    </div>
</form>
<script>
    (function(){
        const lessonType = document.getElementById('lessonType');
        const contentBlock = document.getElementById('lessonContentBlock');
        const contentLabel = document.getElementById('lessonContentLabel');
        const contentHelp = document.getElementById('lessonContentHelp');

        const updateContentVisibility = () => {
            if (!lessonType || !contentBlock || !contentLabel || !contentHelp) return;

            const value = lessonType.value;
            if (['quiz','text','assignment','link'].includes(value)) {
                contentBlock.style.display = 'block';
            } else {
                contentBlock.style.display = 'none';
            }

            if (value === 'quiz') {
                contentBlock.style.display = 'block';
                document.getElementById('quizFileBlock').style.display = 'block';
                contentLabel.textContent = 'Quiz JSON';
                contentHelp.textContent = 'Enter quiz JSON. Example: [{"question":"...","options":{"a":"...","b":"..."},"correct":"a"}]';
            } else {
                contentBlock.style.display = 'block';
                document.getElementById('quizFileBlock').style.display = 'none';
                contentLabel.textContent = 'Lesson Content';
                contentHelp.textContent = 'Enter lesson content or quiz JSON here for quiz lessons.';
            }
        };

        if (lessonType) {
            lessonType.addEventListener('change', updateContentVisibility);
            updateContentVisibility();
        }
    })();
</script>

<!-- Notes Management -->
<div class="ins-card mb-4" data-aos="fade-up">
    <div class="ins-card-header">
        <h5 class="ins-card-title">
            <i class="bi bi-sticky" style="color:#f59e0b;"></i>
            Lesson Notes
        </h5>
        <p class="text-muted mb-0" style="font-size:.8rem;">Add instructor notes to help students understand the lesson better</p>
    </div>
    <div class="ins-card-body">
        <form action="<?= BASE_URL ?>/instructor/lesson/<?= (int)$lesson['id'] ?>/note/create" method="POST" class="mb-4">
            <div class="row g-3">
                <div class="col-12">
                    <label class="ins-label">Note Title <span class="text-danger">*</span></label>
                    <input type="text" name="note_title" class="ins-input" placeholder="e.g., Key Concepts, Important Definition" required>
                </div>
                <div class="col-12">
                    <label class="ins-label">Note Content <span class="text-danger">*</span></label>
                    <textarea name="note_content" class="ins-input" rows="4" placeholder="Enter your note content..." required></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn" style="background:#f59e0b;color:#000;border-radius:8px;font-weight:600;padding:10px 20px;">
                        <i class="bi bi-plus-lg me-1"></i> Add Note
                    </button>
                </div>
            </div>
        </form>

        <?php
        $notes = $notes ?? [];
        if (!empty($notes)):
        ?>
            <div class="mt-4">
                <h6 style="color:#c9d1d9;font-weight:700;margin-bottom:15px;">Current Notes (<?= count($notes) ?>)</h6>
                <div class="list-group">
                    <?php foreach ($notes as $note): ?>
                        <div class="list-group-item" style="background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.08);border-radius:8px;margin-bottom:10px;padding:15px;">
                            <div class="d-flex justify-content-between align-items-start">
                                <div style="flex:1;">
                                    <h6 style="color:#f0f6fc;margin:0 0 5px;font-weight:600;">
                                        <?= htmlspecialchars($note['title']) ?>
                                        <?php if ($note['is_pinned']): ?>
                                            <span style="color:#f59e0b;margin-left:8px;"><i class="bi bi-pin-fill"></i></span>
                                        <?php endif; ?>
                                    </h6>
                                    <p style="color:#8b949e;margin:0 0 10px;font-size:.9rem;max-height:60px;overflow:hidden;text-overflow:ellipsis;">
                                        <?= htmlspecialchars(substr($note['content'], 0, 150)) . (strlen($note['content']) > 150 ? '...' : '') ?>
                                    </p>
                                    <small style="color:#6e7681;">Added <?= date('M d, Y', strtotime($note['created_at'])) ?></small>
                                </div>
                                <div class="ms-3" style="display:flex;gap:5px;">
                                    <a href="<?= BASE_URL ?>/instructor/lesson/<?= (int)$lesson['id'] ?>/note/<?= (int)$note['id'] ?>/edit" class="btn btn-sm" style="background:rgba(37,99,235,.15);color:#2563eb;border:none;border-radius:6px;padding:5px 10px;"><i class="bi bi-pencil-fill"></i></a>
                                    <form action="<?= BASE_URL ?>/instructor/lesson/<?= (int)$lesson['id'] ?>/note/<?= (int)$note['id'] ?>/delete" method="POST" style="display:inline;" onsubmit="return confirm('Delete this note?');">
                                        <button type="submit" class="btn btn-sm" style="background:rgba(239,68,68,.15);color:#ef4444;border:none;border-radius:6px;padding:5px 10px;"><i class="bi bi-trash-fill"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Resources Management -->
<div class="ins-card mb-4" data-aos="fade-up">
    <div class="ins-card-header">
        <h5 class="ins-card-title">
            <i class="bi bi-folder-open" style="color:#10b981;"></i>
            Lesson Resources
        </h5>
        <p class="text-muted mb-0" style="font-size:.8rem;">Add files (PDF, Word, Excel, etc.) or external URLs for students to access</p>
    </div>
    <div class="ins-card-body">
        <ul class="nav nav-tabs border-bottom" style="border-color:rgba(255,255,255,.1);" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="file-tab" data-bs-toggle="tab" data-bs-target="#file-content" type="button" style="color:#c9d1d9;" aria-selected="true">Upload File</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="url-tab" data-bs-toggle="tab" data-bs-target="#url-content" type="button" style="color:#c9d1d9;" aria-selected="false">Add URL</button>
            </li>
        </ul>

        <div class="tab-content mt-4">
            <!-- Upload File Tab -->
            <div class="tab-pane fade show active" id="file-content" role="tabpanel">
                <form action="<?= BASE_URL ?>/instructor/lesson/<?= (int)$lesson['id'] ?>/resource/file" method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="ins-label">Resource Title <span class="text-danger">*</span></label>
                            <input type="text" name="resource_title" class="ins-input" placeholder="e.g., Lecture Slides, Practice Worksheet" required>
                        </div>
                        <div class="col-12">
                            <label class="ins-label">Description</label>
                            <textarea name="resource_description" class="ins-input" rows="2" placeholder="Optional: describe what this resource contains..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="ins-label">Select File <span class="text-danger">*</span></label>
                            <input type="file" name="resource_file" class="ins-input" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip" required>
                            <small style="color:#8b949e;display:block;margin-top:5px;">Supported: PDF, Word, Excel, PowerPoint, Text, ZIP (Max 50MB)</small>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn" style="background:#10b981;color:#fff;border-radius:8px;font-weight:600;padding:10px 20px;">
                                <i class="bi bi-cloud-upload me-1"></i> Upload File
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Add URL Tab -->
            <div class="tab-pane fade" id="url-content" role="tabpanel">
                <form action="<?= BASE_URL ?>/instructor/lesson/<?= (int)$lesson['id'] ?>/resource/url" method="POST">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="ins-label">Resource Title <span class="text-danger">*</span></label>
                            <input type="text" name="url_title" class="ins-input" placeholder="e.g., Further Reading, External Resource" required>
                        </div>
                        <div class="col-12">
                            <label class="ins-label">Description</label>
                            <textarea name="url_description" class="ins-input" rows="2" placeholder="Optional: describe the resource..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="ins-label">URL <span class="text-danger">*</span></label>
                            <input type="url" name="resource_url" class="ins-input" placeholder="https://example.com" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn" style="background:#10b981;color:#fff;border-radius:8px;font-weight:600;padding:10px 20px;">
                                <i class="bi bi-link-45deg me-1"></i> Add URL
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Current Resources -->
        <?php
        $resources = $resources ?? [];
        if (!empty($resources)):
        ?>
            <div class="mt-5 pt-4" style="border-top:1px solid rgba(255,255,255,.1);">
                <h6 style="color:#c9d1d9;font-weight:700;margin-bottom:15px;">Current Resources (<?= count($resources) ?>)</h6>
                <div class="row g-3">
                    <?php
                    $files = array_filter($resources, fn($r) => $r['resource_type'] === 'file');
                    $urls = array_filter($resources, fn($r) => $r['resource_type'] === 'url');

                    if (!empty($files)):
                    ?>
                        <div class="col-12">
                            <h6 style="color:#f0f6fc;font-size:.9rem;font-weight:600;margin-bottom:10px;">📁 Files</h6>
                            <?php foreach ($files as $file): ?>
                                <div class="d-flex align-items-center p-3 mb-2" style="background:rgba(16,185,129,.08);border:1px solid rgba(16,185,129,.2);border-radius:8px;">
                                    <i class="bi <?= \App\Models\LessonResource::getFileIcon($file['mime_type']) ?>" style="color:#10b981;font-size:1.3rem;margin-right:12px;"></i>
                                    <div style="flex:1;">
                                        <div style="color:#f0f6fc;font-weight:600;font-size:.95rem;">
                                            <?= htmlspecialchars($file['title']) ?>
                                        </div>
                                        <small style="color:#8b949e;">
                                            <?= htmlspecialchars($file['file_name']) ?> • <?= \App\Models\LessonResource::formatFileSize($file['file_size']) ?>
                                        </small>
                                        <?php if ($file['description']): ?>
                                            <div style="color:#8b949e;font-size:.85rem;margin-top:3px;">
                                                <?= htmlspecialchars($file['description']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <form action="<?= BASE_URL ?>/instructor/lesson/<?= (int)$lesson['id'] ?>/resource/<?= (int)$file['id'] ?>/delete" method="POST" style="display:inline;" onsubmit="return confirm('Delete this resource?');">
                                        <button type="submit" class="btn btn-sm" style="background:rgba(239,68,68,.15);color:#ef4444;border:none;border-radius:6px;padding:5px 10px;"><i class="bi bi-trash-fill"></i></button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($urls)): ?>
                        <div class="col-12">
                            <h6 style="color:#f0f6fc;font-size:.9rem;font-weight:600;margin-bottom:10px;">🔗 External URLs</h6>
                            <?php foreach ($urls as $url): ?>
                                <div class="d-flex align-items-center p-3 mb-2" style="background:rgba(37,99,235,.08);border:1px solid rgba(37,99,235,.2);border-radius:8px;">
                                    <i class="bi bi-link-45deg" style="color:#2563eb;font-size:1.3rem;margin-right:12px;"></i>
                                    <div style="flex:1;">
                                        <div style="color:#f0f6fc;font-weight:600;font-size:.95rem;">
                                            <?= htmlspecialchars($url['title']) ?>
                                        </div>
                                        <a href="<?= htmlspecialchars($url['url']) ?>" target="_blank" style="color:#2563eb;text-decoration:none;font-size:.85rem;">
                                            <?= htmlspecialchars($url['url']) ?> <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                        <?php if ($url['description']): ?>
                                            <div style="color:#8b949e;font-size:.85rem;margin-top:3px;">
                                                <?= htmlspecialchars($url['description']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <form action="<?= BASE_URL ?>/instructor/lesson/<?= (int)$lesson['id'] ?>/resource/<?= (int)$url['id'] ?>/delete" method="POST" style="display:inline;" onsubmit="return confirm('Delete this resource?');">
                                        <button type="submit" class="btn btn-sm" style="background:rgba(239,68,68,.15);color:#ef4444;border:none;border-radius:6px;padding:5px 10px;"><i class="bi bi-trash-fill"></i></button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Learning Blocks Builder -->
<div class="ins-card mb-4" data-aos="fade-up">
    <div class="ins-card-header">
        <h5 class="ins-card-title">
            <i class="bi bi-box-seam" style="color:#60a5fa;"></i>
            Learning Blocks Builder
        </h5>
        <p class="text-muted mb-0" style="font-size:.8rem;">Add content blocks (text, video, image, download, takeaways) to this lesson. Drag to reorder.</p>
    </div>
    <div class="ins-card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <button id="addBlockBtn" type="button" class="btn" style="background:#2563eb;color:#fff;border-radius:8px;font-weight:600;padding:8px 14px;"><i class="bi bi-plus-lg me-1"></i> Add Block</button>
                <button id="addActivityTableBtn" type="button" class="btn ms-2" style="background:linear-gradient(135deg,#10b981,#059669);color:#fff;border-radius:8px;font-weight:700;padding:8px 14px;"><i class="bi bi-table me-1"></i> Add Interactive Table</button>
            </div>
            <div>
                <button id="refreshBlocks" class="btn btn-sm" style="background:rgba(255,255,255,.03);color:#c9d1d9;border-radius:8px;padding:6px 10px;"><i class="bi bi-arrow-clockwise"></i> Refresh</button>
            </div>
        </div>

        <div id="blocksList" class="list-group" style="min-height:120px;">
            <div class="text-muted">Loading blocks...</div>
        </div>

        <input type="hidden" id="csrf_token" value="<?= \App\Core\Session::csrf() ?>">
        <input type="hidden" id="lesson_id" value="<?= (int)$lesson['id'] ?>">
    </div>
</div>

<!-- Add Block Modal (simple for Phase 1) -->
<div class="modal fade" id="addBlockModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header">
        <h5 class="modal-title">Add Block</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <input type="hidden" id="block_id">
            <div class="col-md-6">
                <label class="ins-label">Block Type</label>
                <select id="blockType" class="ins-input ins-select">
                    <option value="introduction">Introduction</option>
                    <option value="content">Content</option>
                    <option value="video">Video</option>
                    <option value="image">Image</option>
                    <option value="gallery">Gallery</option>
                    <option value="audio">Audio</option>
                    <option value="pdf">PDF</option>
                    <option value="download">Download</option>
                    <option value="tip">Tip</option>
                    <option value="warning">Warning</option>
                    <option value="quote">Quote</option>
                    <option value="accordion">Accordion</option>
                    <option value="table">Static Table</option>
                    <option value="activity_table">Interactive Activity Table</option>
                    <option value="code">Code</option>
                    <option value="reflection">Reflection</option>
                    <option value="activity">Activity</option>
                    <option value="case_study">Case Study</option>
                    <option value="discussion">Discussion</option>
                    <option value="summary">Summary</option>
                    <option value="next_lesson">Next Lesson</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="ins-label">Status</label>
                <select id="blockStatus" class="ins-input ins-select">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>
            <div class="col-12">
                <label class="ins-label">Title</label>
                <input id="blockTitle" class="ins-input" type="text" placeholder="Block title">
            </div>
            <div class="col-12">
                <label class="ins-label">Content</label>
                <textarea id="blockContent" class="ins-input" rows="8"></textarea>
            </div>
            <div class="col-md-6">
                <label class="ins-label">Video URL</label>
                <input id="blockVideoUrl" class="ins-input" type="url" placeholder="https://">
            </div>
            <div class="col-md-6">
                <label class="ins-label">Image URL</label>
                <input id="blockImage" class="ins-input" type="text" placeholder="https:// or local path">
            </div>
            <div class="col-md-6">
                <label class="ins-label">File Path or URL</label>
                <input id="blockFilePath" class="ins-input" type="text" placeholder="https:// or local path">
            </div>
            <div class="col-md-6">
                <label class="ins-label">Icon</label>
                <input id="blockIcon" class="ins-input" type="text" placeholder="bi bi-star-fill or custom icon">
            </div>
            <div class="col-12" id="genericSettingsField">
                <label class="ins-label">Settings</label>
                <textarea id="blockSettings" class="ins-input" rows="3" placeholder='JSON settings, e.g. {"color":"info"}'></textarea>
                <div class="text-muted mt-2" style="font-size:.85rem;">Use block settings for advanced presentation options such as accordion contents, callouts or code language.</div>
            </div>

            <div class="col-12" id="activityTableDesigner" style="display:none;">
                <div class="activity-builder-shell">
                    <div class="activity-builder-intro">
                        <div class="activity-builder-icon"><i class="bi bi-ui-checks-grid"></i></div>
                        <div>
                            <h6 class="mb-1">Visual Activity Table Builder</h6>
                            <p class="mb-0">Create worksheet-style tables with written answers, checkboxes, and styled save buttons. Student responses are saved automatically to their own account.</p>
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="ins-label">First Column Heading</label>
                            <input id="activityPromptHeader" class="ins-input" type="text" maxlength="120" value="Question" placeholder="Question">
                        </div>
                        <div class="col-md-6">
                            <label class="ins-label">Saved Message</label>
                            <input id="activitySuccessMessage" class="ins-input" type="text" maxlength="200" value="Your activity has been saved." placeholder="Your activity has been saved.">
                        </div>
                    </div>

                    <div class="activity-builder-section">
                        <div class="activity-builder-section-head">
                            <div><strong>Response Columns</strong><span>Choose what students enter in each column.</span></div>
                            <button type="button" id="addActivityColumn" class="btn btn-sm btn-success"><i class="bi bi-plus-lg me-1"></i>Add Column</button>
                        </div>
                        <div id="activityColumnsList" class="activity-builder-list"></div>
                    </div>

                    <div class="activity-builder-section">
                        <div class="activity-builder-section-head">
                            <div><strong>Questions or Checklist Rows</strong><span>Add the prompts students will complete.</span></div>
                            <button type="button" id="addActivityRow" class="btn btn-sm btn-success"><i class="bi bi-plus-lg me-1"></i>Add Row</button>
                        </div>
                        <div id="activityRowsList" class="activity-builder-list"></div>
                    </div>

                    <div class="activity-builder-section">
                        <div class="activity-builder-section-head"><div><strong>Visual Buttons and Progress</strong><span>Control the actions shown below the table.</span></div></div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="ins-label">Save Button Text</label>
                                <input id="activitySaveLabel" class="ins-input" type="text" maxlength="80" value="Save Activity">
                            </div>
                            <div class="col-md-2">
                                <label class="ins-label">Save Colour</label>
                                <select id="activitySaveStyle" class="ins-input ins-select">
                                    <option value="success">Green</option><option value="primary">Blue</option><option value="warning">Gold</option><option value="dark">Dark</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="ins-label">Clear Button Text</label>
                                <input id="activityResetLabel" class="ins-input" type="text" maxlength="80" value="Clear Answers">
                            </div>
                            <div class="col-md-2">
                                <label class="ins-label">Clear Colour</label>
                                <select id="activityResetStyle" class="ins-input ins-select">
                                    <option value="outline-secondary">Outline</option><option value="outline-danger">Red Outline</option><option value="secondary">Grey</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-check form-switch ms-2">
                                <input class="form-check-input" type="checkbox" id="activityResetEnabled" checked>
                                <label class="form-check-label text-muted" for="activityResetEnabled">Show the Clear Answers button</label>
                            </div>
                            <div class="col-md-5 form-check form-switch ms-2">
                                <input class="form-check-input" type="checkbox" id="activityShowCompletion" checked>
                                <label class="form-check-label text-muted" for="activityShowCompletion">Show required-field completion</label>
                            </div>
                        </div>
                    </div>

                    <div class="activity-builder-section">
                        <div class="activity-builder-section-head"><div><strong>Learner Preview</strong><span>This preview updates as you edit the rows and columns.</span></div></div>
                        <div id="activityTablePreview" class="activity-table-preview"></div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div id="blockFormError" class="text-danger" style="display:none;"></div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" id="saveBlock" class="btn" style="background:#2563eb;color:#fff;">Save Block</button>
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
.block-item { cursor:grab; }
.activity-builder-shell { border:1px solid rgba(16,185,129,.28); border-radius:16px; padding:18px; background:linear-gradient(145deg,rgba(16,185,129,.08),rgba(13,17,23,.72)); }
.activity-builder-intro { display:flex; gap:14px; align-items:flex-start; padding:14px; border-radius:12px; background:rgba(16,185,129,.1); border:1px solid rgba(16,185,129,.2); }
.activity-builder-intro h6 { color:#ecfdf5; font-weight:800; }
.activity-builder-intro p { color:#a7f3d0; font-size:.84rem; }
.activity-builder-icon { width:42px; height:42px; flex:0 0 42px; display:grid; place-items:center; border-radius:11px; color:#fff; background:#059669; font-size:1.2rem; }
.activity-builder-section { margin-top:20px; padding-top:18px; border-top:1px solid rgba(255,255,255,.09); }
.activity-builder-section-head { display:flex; align-items:center; justify-content:space-between; gap:14px; margin-bottom:12px; }
.activity-builder-section-head strong { display:block; color:#f0fdf4; font-size:.95rem; }
.activity-builder-section-head span { display:block; color:#8b949e; font-size:.78rem; margin-top:2px; }
.activity-builder-list { display:grid; gap:10px; }
.activity-config-card { display:grid; grid-template-columns:34px minmax(150px,1.5fr) minmax(120px,.8fr) minmax(135px,1fr) auto auto; gap:9px; align-items:center; padding:11px; border-radius:11px; background:#0d1117; border:1px solid #30363d; }
.activity-config-card.activity-row-card { grid-template-columns:34px minmax(190px,1.4fr) minmax(160px,1fr) auto auto; }
.activity-config-number { width:30px; height:30px; display:grid; place-items:center; border-radius:8px; background:rgba(16,185,129,.14); color:#6ee7b7; font-weight:800; font-size:.8rem; }
.activity-mini-input { width:100%; min-width:0; background:#161b22; border:1px solid #30363d; border-radius:8px; color:#f0f6fc; padding:8px 10px; font-size:.82rem; }
.activity-mini-input:focus { outline:none; border-color:#10b981; box-shadow:0 0 0 2px rgba(16,185,129,.12); }
.activity-required { display:flex; align-items:center; gap:6px; color:#c9d1d9; font-size:.78rem; white-space:nowrap; }
.activity-icon-btn { border:0; width:32px; height:32px; border-radius:8px; display:grid; place-items:center; background:rgba(255,255,255,.06); color:#c9d1d9; }
.activity-icon-btn:hover { background:rgba(16,185,129,.16); color:#6ee7b7; }
.activity-icon-btn.danger:hover { background:rgba(239,68,68,.15); color:#f87171; }
.activity-table-preview { overflow:auto; border-radius:12px; border:1px solid #30363d; background:#0d1117; }
.activity-table-preview table { width:100%; min-width:620px; border-collapse:collapse; }
.activity-table-preview th,.activity-table-preview td { border:1px solid #30363d; padding:11px 12px; color:#c9d1d9; vertical-align:middle; }
.activity-table-preview th { color:#f0f6fc; background:#161b22; font-size:.82rem; }
.activity-table-preview td:first-child { font-weight:650; color:#e5e7eb; min-width:210px; }
.activity-table-preview .preview-field { min-height:42px; border:1px dashed #4b5563; border-radius:7px; display:flex; align-items:center; padding:8px; color:#6b7280; font-size:.8rem; }
.activity-table-preview .preview-check { width:22px; height:22px; border:2px solid #6b7280; border-radius:5px; margin:auto; }
@media (max-width: 991.98px) { .activity-config-card,.activity-config-card.activity-row-card { grid-template-columns:30px 1fr 1fr; } .activity-config-card > :nth-last-child(-n+2) { justify-self:end; } }
@media (max-width: 575.98px) { .activity-builder-section-head { align-items:flex-start; flex-direction:column; } .activity-config-card,.activity-config-card.activity-row-card { grid-template-columns:30px 1fr; } .activity-config-card > * { grid-column:auto; } }
</style>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>

<script>
    window.BASE_URL = '<?= BASE_URL ?>';
</script>

<script src="<?= BASE_URL ?>/public/assets/js/lesson-builder.js"></script>
