<?php $courses = $courses ?? []; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" data-aos="fade-down">
    <div>
        <h2 class="adm-page-title">Course Management</h2>
        <p class="adm-page-sub"><?= count($courses) ?> courses in the system</p>
    </div>
    <button class="adm-btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
        <i class="bi bi-plus-lg me-2"></i>Add Course
    </button>
</div>

<!-- Filter bar -->
<div class="adm-card mb-4" data-aos="fade-up">
    <div class="adm-card-body" style="padding:14px 18px;">
        <div class="row g-3">
            <div class="col-md-5">
                <div class="adm-search-wrap">
                    <i class="bi bi-search adm-search-icon"></i>
                    <input type="text" id="courseSearch" class="adm-search-input" placeholder="Search courses…">
                </div>
            </div>
            <div class="col-md-3">
                <select class="adm-select">
                    <option value="">All Categories</option>
                    <option>Accounting</option><option>Marketing</option><option>Finance</option>
                    <option>Leadership</option><option>AI</option><option>Business</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="adm-select">
                    <option value="">All Status</option>
                    <option>Published</option><option>Draft</option><option>Archived</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- Courses table -->
<div class="adm-card" data-aos="fade-up" data-aos-delay="60">
    <div class="adm-card-body p-0">
        <?php if(empty($courses)): ?>
        <div class="text-center py-5" style="color:#8b949e;">
            <i class="bi bi-collection-play fs-1 d-block mb-2 opacity-50"></i>
            <p>No courses added yet.</p>
            <button class="adm-btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                <i class="bi bi-plus-lg me-2"></i>Create First Course
            </button>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="adm-table" id="coursesTable">
                <thead><tr><th>Course</th><th>Category</th><th>Instructor</th><th>Price</th><th>Students</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach($courses as $c): ?>
                <tr>
                    <td style="font-weight:600;color:#f0f6fc;"><?= htmlspecialchars($c['title']??'') ?></td>
                    <td><span class="adm-role-pill" style="background:rgba(59,130,246,.12);color:#93c5fd;"><?= htmlspecialchars($c['category']??'—') ?></span></td>
                    <td style="color:#8b949e;font-size:.83rem;"><?= htmlspecialchars($c['instructor']??'—') ?></td>
                    <td style="color:#34d399;font-weight:700;"><?= $c['price']??0 == 0 ? 'Free' : '$'.number_format($c['price'],0) ?></td>
                    <td style="color:#8b949e;"><?= $c['students']??0 ?></td>
                    <td><span class="adm-badge adm-badge-<?= strtolower($c['status']??'draft') ?>"><?= ucfirst($c['status']??'Draft') ?></span></td>
                    <td><div class="d-flex gap-1">
                        <a href="<?= BASE_URL ?>/instructor/courses/edit?course=<?= (int)($c['id'] ?? 0) ?>" class="adm-icon-btn adm-icon-btn--blue" title="Edit course"><i class="bi bi-pencil-fill"></i></a>
                        <a href="<?= BASE_URL ?>/instructor/curriculum?course=<?= (int)($c['id'] ?? 0) ?>" class="adm-icon-btn" title="Manage curriculum"><i class="bi bi-list-ul"></i></a>
                        <a href="<?= BASE_URL ?>/instructor/course-progress?course=<?= (int)($c['id'] ?? 0) ?>" class="adm-icon-btn" title="Learner progress"><i class="bi bi-graph-up-arrow"></i></a>
                        <a href="<?= BASE_URL ?>/course?slug=<?= urlencode((string)($c['slug'] ?? '')) ?>" class="adm-icon-btn" style="background:rgba(245,158,11,.15);color:#fbbf24;" title="Preview course" target="_blank"><i class="bi bi-eye-fill"></i></a>
                    </div></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Course Modal -->
<div class="modal fade" id="addCourseModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background:#161b22;border:1px solid #30363d;border-radius:18px;">
            <div class="modal-header" style="border-bottom:1px solid #30363d;">
                <h5 class="modal-title" style="color:#f0f6fc;font-weight:700;"><i class="bi bi-collection-play-fill me-2" style="color:#3b82f6;"></i>Add New Course</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASE_URL ?>/admin/courses" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12"><label class="adm-label">Course Title *</label><input type="text" name="title" class="adm-input" required placeholder="e.g. Accounting Fundamentals" value="<?= htmlspecialchars(\App\Core\Session::old('title')) ?>"></div>
                        <div class="col-md-6"><label class="adm-label">Category</label>
                            <select name="category" class="adm-input adm-select-modal" required>
                                <option value="">Select Category</option>
                                <?php foreach($categories as $category): ?>
                                <option value="<?= (int)$category['id'] ?>" <?= \App\Core\Session::old('category') == $category['id'] ? 'selected' : '' ?>><?= htmlspecialchars($category['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="adm-label">Instructor</label>
                            <select name="instructor" class="adm-input adm-select-modal">
                                <option value="">Select Instructor</option>
                                <?php foreach($instructors as $instructor): ?>
                                <option value="<?= (int)$instructor['id'] ?>" <?= \App\Core\Session::old('instructor') == $instructor['id'] ? 'selected' : '' ?>><?= htmlspecialchars($instructor['first_name'] . ' ' . $instructor['last_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="adm-label">Level</label>
                            <select name="level" class="adm-input adm-select-modal">
                                <option value="">Choose Level</option>
                                <option value="Beginner" <?= \App\Core\Session::old('level') === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                                <option value="Intermediate" <?= \App\Core\Session::old('level') === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                                <option value="Advanced" <?= \App\Core\Session::old('level') === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="adm-label">Price (AUD) — 0 = Free</label><input type="number" name="price" class="adm-input" min="0" value="<?= htmlspecialchars(\App\Core\Session::old('price', '0')) ?>"></div>
                        <div class="col-md-6"><label class="adm-label">Status</label>
                            <select name="status" class="adm-input adm-select-modal">
                                <option value="draft" <?= \App\Core\Session::old('status') === 'draft' ? 'selected' : '' ?>>Draft</option>
                                <option value="published" <?= \App\Core\Session::old('status') === 'published' ? 'selected' : '' ?>>Published</option>
                                <option value="archived" <?= \App\Core\Session::old('status') === 'archived' ? 'selected' : '' ?>>Archived</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="adm-label">Short Description</label><textarea name="description" class="adm-input" rows="3" placeholder="Brief course description…" style="resize:vertical;"><?= htmlspecialchars(\App\Core\Session::old('description')) ?></textarea></div>
                        <div class="col-12"><label class="adm-label">Course Thumbnail</label><input type="file" name="thumbnail" class="adm-input" accept="image/*" style="padding:8px 12px;"></div>                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #30363d;">
                    <button type="button" class="btn btn-sm" style="color:#8b949e;background:rgba(255,255,255,.05);border-radius:8px;" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="adm-btn-primary btn-sm">Create Course</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.getElementById('courseSearch')?.addEventListener('input',function(){
    const q=this.value.toLowerCase();
    document.querySelectorAll('#coursesTable tbody tr').forEach(r=>{r.style.display=r.textContent.toLowerCase().includes(q)?'':'none';});
});
</script>
