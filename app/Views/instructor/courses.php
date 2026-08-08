<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Instructor: My Courses
 * ---------------------------------------------------------------
 */

$courses = $courses ?? [];

/* Category colour/icon map for visual flair on DB rows */
$catMeta = [
    'accounting'            => ['icon'=>'bi-calculator-fill',              'color'=>'#3b82f6'],
    'finance'               => ['icon'=>'bi-cash-stack',                   'color'=>'#10b981'],
    'marketing'             => ['icon'=>'bi-megaphone-fill',               'color'=>'#f59e0b'],
    'business management'   => ['icon'=>'bi-briefcase-fill',               'color'=>'#8b5cf6'],
    'leadership'            => ['icon'=>'bi-people-fill',                  'color'=>'#06b6d4'],
    'artificial intelligence'=>['icon'=>'bi-cpu-fill',                     'color'=>'#ec4899'],
    'microsoft excel'       => ['icon'=>'bi-file-earmark-spreadsheet-fill','color'=>'#22c55e'],
    'entrepreneurship'      => ['icon'=>'bi-rocket-takeoff-fill',          'color'=>'#f97316'],
];

/**
 * Return icon/color for a course row.
 * Prefers the row's own fields (if stored), falls back to category map.
 */
function courseIcon(array $course, array $map): array {
    if (!empty($course['icon']) && !empty($course['color'])) {
        return ['icon' => $course['icon'], 'color' => $course['color']];
    }
    $key = strtolower(trim($course['category'] ?? $course['category_name'] ?? ''));
    return $map[$key] ?? ['icon'=>'bi-book-fill','color'=>'#64748b'];
}
?>

<!-- Page header -->
<div class="d-flex align-items-center justify-content-between mb-4" data-aos="fade-down">
    <div>
        <h2 class="ins-page-title">My Courses</h2>
        <p class="ins-page-sub"><?= count($courses) ?> course<?= count($courses) !== 1 ? 's' : '' ?> published</p>
    </div>
    <div class="d-flex gap-2">
        <button class="ins-view-btn active" id="viewListBtn" title="List view">
            <i class="bi bi-list-ul"></i>
        </button>
        <button class="ins-view-btn" id="viewGridBtn" title="Grid view">
            <i class="bi bi-grid-3x3-gap-fill"></i>
        </button>
        <a href="<?= BASE_URL ?>/instructor/create-course"
           class="btn"
           style="background:#10b981;color:#fff;border-radius:9px;font-weight:700;font-size:.88rem;padding:8px 18px;">
            <i class="bi bi-plus-lg me-1"></i> New Course
        </a>
    </div>
</div>

<?php if (empty($courses)): ?>

    <!-- Empty state -->
    <div class="ins-card" data-aos="fade-up">
        <div class="ins-card-body text-center py-5">
            <i class="bi bi-collection-play" style="font-size:3rem;color:#30363d;display:block;margin-bottom:16px;"></i>
            <h4 style="color:#f0f6fc;font-family:'Poppins',sans-serif;margin-bottom:8px;">No courses yet</h4>
            <p style="color:#8b949e;font-size:.9rem;max-width:360px;margin:0 auto 20px;">
                Create your first course and start teaching thousands of students.
            </p>
            <a href="<?= BASE_URL ?>/instructor/create-course"
               style="background:#10b981;color:#fff;border-radius:9px;padding:11px 24px;font-weight:700;text-decoration:none;font-size:.9rem;">
                <i class="bi bi-plus-lg me-2"></i>Create Course
            </a>
        </div>
    </div>

<?php else: ?>

    <!-- ── LIST VIEW ── -->
    <div id="coursesList" data-aos="fade-up">
        <div class="ins-card">
            <div class="ins-card-body p-0">
                <div class="table-responsive">
                    <table class="ins-table">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Category</th>
                                <th>Level</th>
                                <th>Price</th>
                                <th>Lessons</th>
                                <th>Students</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course):
                                $meta     = courseIcon($course, $catMeta);
                                $price    = (float)($course['price'] ?? 0);
                                $isFree   = $price <= 0;
                                $priceStr = $isFree ? 'Free' : '$'.number_format($price, 0);
                                $status   = $course['status'] ?? 'draft';
                                $level    = $course['level']  ?? '—';
                                $students = (int)($course['total_students'] ?? 0);
                                $lessons  = (int)($course['lessons'] ?? 0);
                                $catName  = $course['category_name'] ?? $course['category'] ?? '—';
                            ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="ins-course-thumb"
                                                 style="background:<?= $meta['color'] ?>18;color:<?= $meta['color'] ?>;">
                                                <?php
                                                    /* Get thumbnail from database or fallback to cover image file */
                                                    $thumbnailUrl = '';
                                                    
                                                    /* Try uploaded thumbnail first */
                                                    if (!empty($course['thumbnail'])) {
                                                        $thumbnailUrl = BASE_URL . '/public/assets/uploads/courses/' . htmlspecialchars($course['thumbnail']);
                                                    } 
                                                    /* Fallback to cover image with course title as filename */
                                                    else if (!empty($course['title'])) {
                                                        $coverFile = BASE_PATH . '/public/assets/images/courses-cover/' . $course['title'] . '.webp';
                                                        if (file_exists($coverFile)) {
                                                            $thumbnailUrl = BASE_URL . '/public/assets/images/courses-cover/' . urlencode($course['title']) . '.webp';
                                                        }
                                                    }
                                                ?>
                                                <?php if (!empty($thumbnailUrl)): ?>
                                                    <img src="<?= $thumbnailUrl ?>"
                                                         alt="" style="width:100%;height:100%;object-fit:cover;border-radius:10px;">
                                                <?php else: ?>
                                                    <i class="bi <?= $meta['icon'] ?>"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <div class="ins-course-title"><?= htmlspecialchars($course['title']) ?></div>
                                                <?php if (!empty($course['subtitle'])): ?>
                                                    <div class="ins-course-sub"><?= htmlspecialchars($course['subtitle']) ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="color:#8b949e;font-size:.85rem;"><?= htmlspecialchars($catName) ?></td>
                                    <td style="color:#8b949e;font-size:.85rem;"><?= htmlspecialchars($level) ?></td>
                                    <td style="font-weight:700;color:<?= $isFree ? '#10b981' : '#f0f6fc' ?>;"><?= $priceStr ?></td>
                                    <td style="color:#8b949e;font-size:.85rem;"><?= $lessons ?></td>
                                    <td style="color:#8b949e;font-size:.85rem;"><?= $students ?></td>
                                    <td>
                                        <span class="ins-status-badge ins-status-<?= $status ?>">
                                            <?= ucfirst($status) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex gap-1 justify-content-end">
                                            <a href="<?= BASE_URL ?>/course?slug=<?= urlencode($course['slug'] ?? '') ?>"
                                               class="ins-action-btn" title="Preview" target="_blank">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?= BASE_URL ?>/instructor/course-progress?course=<?= (int)($course['id'] ?? 0) ?>"
                                               class="ins-action-btn" title="Learner Progress">
                                                <i class="bi bi-graph-up-arrow"></i>
                                            </a>
                                            <a href="<?= BASE_URL ?>/instructor/curriculum?course=<?= (int)($course['id'] ?? 0) ?>"
                                               class="ins-action-btn ins-action-btn--blue" title="Edit Curriculum">
                                                <i class="bi bi-list-ul"></i>
                                            </a>
                                            <a href="<?= BASE_URL ?>/instructor/courses/edit?course=<?= (int)($course['id'] ?? 0) ?>"
                                               class="ins-action-btn ins-action-btn--blue" title="Edit Course">
                                                <i class="bi bi-pencil-fill"></i>
                                            </a>
                                            <form action="<?= BASE_URL ?>/instructor/courses/delete" method="POST" style="display:inline-block;">
                                                <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
                                                <input type="hidden" name="id" value="<?= (int)($course['id'] ?? 0) ?>">
                                                <button type="submit" class="ins-action-btn ins-action-btn--red" title="Delete"
                                                        onclick="return confirm('Delete this course? This cannot be undone.')">
                                                    <i class="bi bi-trash3-fill"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ── GRID VIEW ── -->
    <div id="coursesGrid" style="display:none;" data-aos="fade-up">
        <div class="row g-3">
            <?php foreach ($courses as $course):
                $meta     = courseIcon($course, $catMeta);
                $price    = (float)($course['price'] ?? 0);
                $isFree   = $price <= 0;
                $priceStr = $isFree ? 'Free' : '$'.number_format($price, 0);
                $status   = $course['status'] ?? 'draft';
                $catName  = $course['category_name'] ?? $course['category'] ?? '—';
            ?>
                <div class="col-md-6 col-xl-4">
                    <div class="ins-card h-100" style="transition:.28s;">

                        <!-- Thumbnail -->
                        <div class="ins-grid-thumb" style="background:<?= $meta['color'] ?>18;">
                            <?php
                                /* Get thumbnail from database or fallback to cover image file */
                                $thumbnailUrl = '';
                                
                                /* Try uploaded thumbnail first */
                                if (!empty($course['thumbnail'])) {
                                    $thumbnailUrl = BASE_URL . '/public/assets/uploads/courses/' . htmlspecialchars($course['thumbnail']);
                                } 
                                /* Fallback to cover image with course title as filename */
                                else if (!empty($course['title'])) {
                                    $coverFile = BASE_PATH . '/public/assets/images/courses-cover/' . $course['title'] . '.webp';
                                    if (file_exists($coverFile)) {
                                        $thumbnailUrl = BASE_URL . '/public/assets/images/courses-cover/' . urlencode($course['title']) . '.webp';
                                    }
                                }
                            ?>
                            <?php if (!empty($thumbnailUrl)): ?>
                                <img src="<?= $thumbnailUrl ?>"
                                     alt="" style="width:100%;height:100%;object-fit:cover;">
                            <?php else: ?>
                                <i class="bi <?= $meta['icon'] ?>" style="color:<?= $meta['color'] ?>;font-size:2rem;"></i>
                            <?php endif; ?>
                        </div>

                        <div class="ins-card-body">
                            <span class="ins-status-badge ins-status-<?= $status ?> mb-2 d-inline-block">
                                <?= ucfirst($status) ?>
                            </span>
                            <h5 class="ins-course-title mb-1"><?= htmlspecialchars($course['title']) ?></h5>
                            <p style="color:#8b949e;font-size:.8rem;margin-bottom:14px;"><?= htmlspecialchars($catName) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span style="font-weight:700;color:<?= $isFree ? '#10b981' : '#f0f6fc' ?>;"><?= $priceStr ?></span>
                                <div class="d-flex gap-1">
                                    <a href="<?= BASE_URL ?>/instructor/course-progress?course=<?= (int)($course['id'] ?? 0) ?>" class="ins-action-btn" title="Learner Progress">
                                        <i class="bi bi-graph-up-arrow"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>/instructor/curriculum?course=<?= (int)($course['id'] ?? 0) ?>" class="ins-action-btn" title="Curriculum">
                                        <i class="bi bi-list-ul"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>/instructor/courses/edit?course=<?= (int)($course['id'] ?? 0) ?>" class="ins-action-btn ins-action-btn--blue" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php endif; ?>

<!-- Styles -->
<style>
.ins-page-title { font-family:'Poppins',sans-serif; font-size:1.5rem; font-weight:800; color:#f0f6fc; margin:0 0 2px; }
.ins-page-sub   { color:#8b949e; font-size:.85rem; margin:0; }

.ins-view-btn {
    width:36px; height:36px; border-radius:8px;
    border:1.5px solid #30363d; background:transparent;
    color:#8b949e; cursor:pointer; transition:.2s;
    display:flex; align-items:center; justify-content:center;
}
.ins-view-btn:hover, .ins-view-btn.active { background:rgba(16,185,129,.15); border-color:#10b981; color:#10b981; }

.ins-table { width:100%; border-collapse:collapse; }
.ins-table thead th {
    padding:11px 16px; font-size:.74rem; font-weight:700;
    text-transform:uppercase; letter-spacing:.05em;
    color:#8b949e; border-bottom:1px solid #30363d; background:#0d1117;
}
.ins-table tbody td { padding:12px 16px; font-size:.88rem; color:#c9d1d9; border-bottom:1px solid #21262d; }
.ins-table tbody tr:last-child td { border-bottom:none; }
.ins-table tbody tr:hover td { background:rgba(255,255,255,.02); }

.ins-course-thumb {
    width:48px; height:48px; border-radius:10px;
    display:flex; align-items:center; justify-content:center;
    font-size:1.1rem; flex-shrink:0; overflow:hidden;
}
.ins-course-title { font-size:.9rem; font-weight:700; color:#f0f6fc; }
.ins-course-sub   { font-size:.76rem; color:#8b949e; }

.ins-grid-thumb {
    height:140px; display:flex; align-items:center; justify-content:center; overflow:hidden;
}

.ins-status-badge {
    display:inline-block; padding:3px 10px; border-radius:50px;
    font-size:.72rem; font-weight:700; text-transform:capitalize;
}
.ins-status-published { background:rgba(16,185,129,.15); color:#34d399; }
.ins-status-draft     { background:rgba(245,158,11,.15);  color:#fbbf24; }
.ins-status-archived  { background:rgba(100,116,139,.15); color:#94a3b8; }

.ins-action-btn {
    width:30px; height:30px; border:none; border-radius:7px;
    background:rgba(255,255,255,.06); color:#8b949e;
    cursor:pointer; display:flex; align-items:center; justify-content:center;
    font-size:.8rem; transition:.2s; text-decoration:none;
}
.ins-action-btn:hover        { background:rgba(255,255,255,.1); color:#f0f6fc; }
.ins-action-btn--blue        { background:rgba(59,130,246,.15); color:#93c5fd; }
.ins-action-btn--blue:hover  { background:rgba(59,130,246,.3); }
.ins-action-btn--red         { background:rgba(248,113,113,.15); color:#f87171; }
.ins-action-btn--red:hover   { background:rgba(248,113,113,.3); }
</style>

<!-- List/Grid toggle JS -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const listBtn  = document.getElementById('viewListBtn');
    const gridBtn  = document.getElementById('viewGridBtn');
    const listView = document.getElementById('coursesList');
    const gridView = document.getElementById('coursesGrid');
    if (!listBtn || !gridBtn) return;

    listBtn.addEventListener('click', () => {
        listView.style.display = '';
        gridView.style.display = 'none';
        listBtn.classList.add('active');
        gridBtn.classList.remove('active');
    });
    gridBtn.addEventListener('click', () => {
        listView.style.display = 'none';
        gridView.style.display = '';
        gridBtn.classList.add('active');
        listBtn.classList.remove('active');
    });
});
</script>
