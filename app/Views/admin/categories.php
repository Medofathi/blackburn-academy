<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Admin: Categories Management
 * ---------------------------------------------------------------
 * $categories is passed from AdminController::categories().
 * Visual metadata (icon/color) is mapped by category name.
 * ---------------------------------------------------------------
 */

$categories = $categories ?? [];

/* Icon/color map keyed by lowercase category name */
$catMeta = [
    'accounting'              => ['icon' => 'bi-calculator-fill',               'color' => '#3b82f6'],
    'finance'                 => ['icon' => 'bi-cash-stack',                    'color' => '#10b981'],
    'marketing'               => ['icon' => 'bi-megaphone-fill',                'color' => '#f59e0b'],
    'business management'     => ['icon' => 'bi-briefcase-fill',                'color' => '#a78bfa'],
    'leadership'              => ['icon' => 'bi-people-fill',                   'color' => '#34d399'],
    'artificial intelligence' => ['icon' => 'bi-cpu-fill',                      'color' => '#f87171'],
    'microsoft excel'         => ['icon' => 'bi-file-earmark-spreadsheet-fill', 'color' => '#fbbf24'],
    'entrepreneurship'        => ['icon' => 'bi-rocket-takeoff-fill',           'color' => '#38bdf8'],
    'drawing'                 => ['icon' => 'bi-brush-fill',                    'color' => '#ec4899'],
];

$defaultMeta = ['icon' => 'bi-book-fill', 'color' => '#64748b'];

/* Resolve icon/color for each category */
foreach ($categories as &$cat) {
    $key   = strtolower(trim($cat['name'] ?? ''));
    $meta  = $catMeta[$key] ?? $defaultMeta;
    $cat['icon']  = $meta['icon'];
    $cat['color'] = $meta['color'];
}
unset($cat);
?>

<!-- Page header -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" data-aos="fade-down">
    <div>
        <h2 class="adm-page-title">Categories</h2>
        <p class="adm-page-sub">Manage course categories</p>
    </div>
    <button class="adm-btn-primary" data-bs-toggle="modal" data-bs-target="#addCatModal">
        <i class="bi bi-plus-lg me-2"></i>Add Category
    </button>
</div>

<!-- Categories grid -->
<?php if (empty($categories)): ?>

    <div class="text-center py-5 text-muted" data-aos="fade-up">
        <i class="bi bi-grid fs-1 d-block mb-3 opacity-50"></i>
        <p>No categories yet. Create your first category above.</p>
    </div>

<?php else: ?>

    <div class="row g-4" data-aos="fade-up">
        <?php foreach ($categories as $i => $cat):
            $courseCount = (int) ($cat['course_count'] ?? 0);
        ?>
            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 60 ?>">

                <div class="adm-card adm-cat-card">

                    <!-- Icon -->
                    <div class="adm-cat-icon"
                         style="background:<?= $cat['color'] ?>18;color:<?= $cat['color'] ?>;">
                        <i class="bi <?= $cat['icon'] ?>"></i>
                    </div>

                    <!-- Name -->
                    <h5 class="adm-cat-name">
                        <?= htmlspecialchars($cat['name']) ?>
                    </h5>

                    <!-- Course count -->
                    <p class="adm-cat-count">
                        <?= $courseCount ?> Course<?= $courseCount !== 1 ? 's' : '' ?>
                    </p>

                    <!-- Actions -->
                    <div class="d-flex gap-2 justify-content-center mt-3">
                        <button class="adm-icon-btn adm-icon-btn--blue"
                                title="Edit"
                                onclick="alert('Edit modal coming soon')">
                            <i class="bi bi-pencil-fill"></i>
                        </button>

                        <form method="POST"
                              action="<?= BASE_URL ?>/admin/categories/delete"
                              style="display:inline;"
                              onsubmit="return confirm('Delete this category? Courses in this category will become uncategorized.')">
                            <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
                            <button type="submit"
                                    class="adm-icon-btn adm-icon-btn--red"
                                    title="Delete">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>
                    </div>

                </div>

            </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>

<!-- ═══ ADD CATEGORY MODAL ════════════════════════════════════ -->
<div class="modal fade" id="addCatModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content"
             style="background:#161b22;border:1px solid #30363d;border-radius:18px;">

            <div class="modal-header" style="border-bottom:1px solid #30363d;">
                <h5 class="modal-title" style="color:#f0f6fc;font-weight:700;">
                    <i class="bi bi-grid-fill me-2" style="color:#3b82f6;"></i>
                    Add Category
                </h5>
                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <form action="<?= BASE_URL ?>/admin/categories" method="POST">

                <div class="modal-body p-4">
                    <div class="row g-3">

                        <div class="col-12">
                            <label class="adm-label">Category Name <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="name"
                                   class="adm-input"
                                   required
                                   placeholder="e.g. Digital Marketing">
                        </div>

                        <div class="col-12">
                            <label class="adm-label">Description</label>
                            <textarea name="description"
                                      class="adm-input"
                                      rows="2"
                                      style="resize:vertical;"
                                      placeholder="Brief description of what courses belong in this category…"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer" style="border-top:1px solid #30363d;">
                    <button type="button"
                            class="btn btn-sm"
                            style="color:#8b949e;background:rgba(255,255,255,.05);border-radius:8px;"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="adm-btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-2"></i>Create Category
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- Styles -->
<style>
.adm-cat-card {
    padding: 26px 20px;
    text-align: center;
    transition: .28s;
}
.adm-cat-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 35px rgba(0,0,0,.4);
}
.adm-cat-icon {
    width: 60px;
    height: 60px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin: 0 auto 14px;
}
.adm-cat-name {
    font-family: 'Poppins', sans-serif;
    font-size: .95rem;
    font-weight: 700;
    color: #f0f6fc;
    margin-bottom: 3px;
}
.adm-cat-count {
    font-size: .8rem;
    color: #8b949e;
    margin: 0;
}
</style>
