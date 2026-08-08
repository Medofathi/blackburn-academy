<?php
$course = $course ?? [];
$categories = $categories ?? [];
$instructors = $instructors ?? [];
$old = function(string $key, $default = '') {
    return \App\Core\Session::old($key, $default);
};
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" data-aos="fade-down">
    <div>
        <h2 class="adm-page-title">Edit Course</h2>
        <p class="adm-page-sub">Update course details for "<?= htmlspecialchars($course['title'] ?? 'Course') ?>"</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/courses" class="adm-btn-primary"><i class="bi bi-arrow-left-short me-2"></i>Back to Courses</a>
</div>

<div class="adm-card" data-aos="fade-up">
    <div class="adm-card-body">
        <form action="<?= BASE_URL ?>/admin/courses/update" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
            <input type="hidden" name="course_id" value="<?= (int)($course['id'] ?? 0) ?>">
            <div class="row g-4">
                <div class="col-lg-6">
                    <label class="adm-label">Course Title *</label>
                    <input type="text" name="title" class="adm-input" required value="<?= htmlspecialchars($old('title', $course['title'] ?? '')) ?>">
                </div>
                <div class="col-lg-6">
                    <label class="adm-label">Category *</label>
                    <select name="category" class="adm-input adm-select-modal" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                        <option value="<?= (int)$category['id'] ?>" <?= ((string)$old('category', (string)($course['category_id'] ?? '')) === (string)$category['id']) ? 'selected' : '' ?>><?= htmlspecialchars($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-6">
                    <label class="adm-label">Instructor *</label>
                    <select name="instructor" class="adm-input adm-select-modal" required>
                        <option value="">Select Instructor</option>
                        <?php foreach ($instructors as $instructor): ?>
                        <option value="<?= (int)$instructor['id'] ?>" <?= ((string)$old('instructor', (string)($course['instructor_id'] ?? '')) === (string)$instructor['id']) ? 'selected' : '' ?>><?= htmlspecialchars($instructor['first_name'] . ' ' . $instructor['last_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-6">
                    <label class="adm-label">Level</label>
                    <select name="level" class="adm-input adm-select-modal">
                        <option value="">Choose Level</option>
                        <option value="Beginner" <?= $old('level', $course['level'] ?? '') === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                        <option value="Intermediate" <?= $old('level', $course['level'] ?? '') === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                        <option value="Advanced" <?= $old('level', $course['level'] ?? '') === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                    </select>
                </div>
                <div class="col-lg-6">
                    <label class="adm-label">Status</label>
                    <select name="status" class="adm-input adm-select-modal">
                        <option value="draft" <?= $old('status', $course['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= $old('status', $course['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="archived" <?= $old('status', $course['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Archived</option>
                    </select>
                </div>
                <div class="col-lg-6">
                    <label class="adm-label">Price (AUD) — 0 = Free</label>
                    <input type="number" name="price" class="adm-input" min="0" value="<?= htmlspecialchars($old('price', (string)($course['price'] ?? '0'))) ?>">
                </div>
                <div class="col-lg-6">
                    <label class="adm-label">Discount Price</label>
                    <input type="number" name="discount_price" class="adm-input" min="0" step="0.01" value="<?= htmlspecialchars($old('discount_price', (string)($course['discount_price'] ?? ''))) ?>">
                </div>
                <div class="col-12">
                    <label class="adm-label">Short Description</label>
                    <textarea name="description" class="adm-input" rows="4" style="resize:vertical;"><?= htmlspecialchars($old('description', $course['description'] ?? '')) ?></textarea>
                </div>
                <div class="col-12">
                    <label class="adm-label">Course Thumbnail</label>
                    <?php if (!empty($course['thumbnail'])): ?>
                    <div class="mb-3">
                        <img src="<?= BASE_URL ?>/public/assets/uploads/courses/<?= htmlspecialchars($course['thumbnail']) ?>" alt="Course Thumbnail" style="max-width:180px;border-radius:12px;display:block;">
                    </div>
                    <?php endif; ?>
                    <input type="file" name="thumbnail" class="adm-input" accept="image/*" style="padding:8px 12px;">
                </div>
            </div>
            <div class="mt-4 d-flex justify-content-end gap-2">
                <a href="<?= BASE_URL ?>/admin/courses" class="btn btn-sm" style="color:#8b949e;background:rgba(255,255,255,.05);border-radius:8px;">Cancel</a>
                <button type="submit" class="adm-btn-primary btn-sm">Save Changes</button>
            </div>
        </form>
    </div>
</div>
