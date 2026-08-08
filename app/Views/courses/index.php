<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Courses Listing
 * ---------------------------------------------------------------
 */
$courses       = $courses       ?? [];
$q             = $q             ?? '';
$category      = $category      ?? '';
$categoryLabel = $categoryLabel ?? '';
$level         = $level         ?? '';

$categoryList = ['Accounting','Finance','Marketing','Business','Leadership','Artificial Intelligence','Excel','Entrepreneurship'];
$levelList    = ['Beginner','Intermediate','Advanced'];

$priceIcons = [
    'Accounting'          => 'bi-calculator-fill',
    'Finance'             => 'bi-cash-stack',
    'Marketing'           => 'bi-megaphone-fill',
    'Business'            => 'bi-briefcase-fill',
    'Leadership'          => 'bi-people-fill',
    'Artificial Intelligence' => 'bi-cpu-fill',
    'Excel'               => 'bi-file-earmark-spreadsheet-fill',
    'Entrepreneurship'    => 'bi-rocket-takeoff-fill',
];
?>

<!-- ═══ HERO ══════════════════════════════════════════════════════ -->
<section class="courses-hero-section">
    <div class="courses-hero-bg"></div>
    <div class="container position-relative">
        <div class="row align-items-center" style="min-height:340px;">

            <div class="col-lg-7 py-5" data-aos="fade-right">

                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb-custom">
                        <li><a href="<?= BASE_URL ?>">Home</a><span class="sep"><i class="bi bi-chevron-right"></i></span></li>
                        <li><span class="current">All Courses</span></li>
                    </ol>
                </nav>

                <h1 class="courses-hero-heading">
                    <?php if ($q): ?>
                        Results for "<span class="text-primary"><?= htmlspecialchars($q) ?></span>"
                    <?php elseif ($categoryLabel): ?>
                        <span class="text-primary"><?= htmlspecialchars($categoryLabel) ?></span> Courses
                    <?php elseif ($category): ?>
                        <span class="text-primary"><?= htmlspecialchars(ucwords(str_replace('-', ' ', $category))) ?></span> Courses
                    <?php else: ?>
                        Discover Your Next <span class="text-primary">Business Course</span>
                    <?php endif; ?>
                </h1>

                <p class="courses-hero-sub mt-3">
                    Learn Accounting, Finance, Marketing, Leadership and AI from industry experts.
                    Study online, earn certificates, advance your career.
                </p>

            </div>

            <!-- Inline search -->
            <div class="col-lg-5 py-5" data-aos="fade-left">
                <form class="courses-hero-search" action="<?= BASE_URL ?>/courses" method="GET">
                    <i class="bi bi-search"></i>
                    <input type="text" name="q" placeholder="Search courses…"
                           value="<?= htmlspecialchars($q) ?>">
                    <button type="submit">Search</button>
                </form>
            </div>

        </div>
    </div>
</section>

<!-- ═══ CATEGORY TABS ════════════════════════════════════════════ -->
<div class="courses-cat-bar">
    <div class="container">
        <div class="courses-cat-tabs" data-aos="fade-up">
            <a href="<?= BASE_URL ?>/courses"
               class="courses-cat-tab <?= $category === '' ? 'active' : '' ?>">
                <i class="bi bi-grid-3x3-gap-fill me-1"></i> All
            </a>
            <?php foreach ($categoryList as $cat):
                $catSlug  = strtolower(str_replace([' ','/'], '-', $cat));
                $isActive = strtolower($category) === strtolower($cat)
                         || $category === $catSlug;
                $icon     = $priceIcons[$cat] ?? 'bi-book-fill';
            ?>
                <a href="<?= BASE_URL ?>/courses?category=<?= urlencode($catSlug) ?>"
                   class="courses-cat-tab <?= $isActive ? 'active' : '' ?>">
                    <i class="bi <?= $icon ?> me-1"></i> <?= $cat ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ═══ MAIN CONTENT ═════════════════════════════════════════════ -->
<section class="py-5 bg-white" id="course-list">
    <div class="container">
        <div class="row g-4 align-items-start">

            <!-- ── SIDEBAR ── -->
            <div class="col-lg-3 d-none d-lg-block">
                <div class="courses-sidebar">

                    <div class="courses-sidebar-section">
                        <h6 class="courses-sidebar-title">Filter by Level</h6>
                        <?php foreach ($levelList as $lv): ?>
                            <a href="<?= BASE_URL ?>/courses?level=<?= urlencode(strtolower($lv)) ?><?= $category ? '&category='.urlencode($category) : '' ?>"
                               class="courses-filter-chip <?= strtolower($level) === strtolower($lv) ? 'active' : '' ?>">
                                <?= $lv ?>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <div class="courses-sidebar-section">
                        <h6 class="courses-sidebar-title">Filter by Price</h6>
                        <a href="<?= BASE_URL ?>/courses?price=free"  class="courses-filter-chip">Free Only</a>
                        <a href="<?= BASE_URL ?>/courses?price=paid"  class="courses-filter-chip">Paid Courses</a>
                    </div>

                    <div class="courses-sidebar-section">
                        <h6 class="courses-sidebar-title">Category</h6>
                        <?php foreach ($categoryList as $cat):
                            $catSlug  = strtolower(str_replace([' ','/'], '-', $cat));
                            $isActive = strtolower($category) === strtolower($cat)
                                     || $category === $catSlug;
                        ?>
                            <a href="<?= BASE_URL ?>/courses?category=<?= urlencode($catSlug) ?>"
                               class="courses-filter-chip <?= $isActive ? 'active' : '' ?>">
                                <?= $cat ?>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <a href="<?= BASE_URL ?>/courses" class="btn btn-outline-primary w-100 mt-3">
                        <i class="bi bi-x-circle me-1"></i> Clear Filters
                    </a>

                </div>
            </div>

            <!-- ── COURSE GRID ── -->
            <div class="col-lg-9">

                <!-- Toolbar -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <p class="mb-0 text-muted small">
                        Showing <strong><?= count($courses) ?></strong> course<?= count($courses) !== 1 ? 's' : '' ?>
                        <?= $q ? ' for "<strong>' . htmlspecialchars($q) . '</strong>"' : '' ?>
                    </p>
                    <select class="form-select w-auto" style="min-width:180px;">
                        <option>Most Popular</option>
                        <option>Newest First</option>
                        <option>Highest Rated</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                    </select>
                </div>

                <?php if (empty($courses)): ?>
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="bi bi-search"></i></div>
                        <h4>No courses found</h4>
                        <p>Try a different search term or browse all categories.</p>
                        <a href="<?= BASE_URL ?>/courses" class="btn btn-primary">View All Courses</a>
                    </div>

                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($courses as $i => $course): ?>
                            <div class="col-md-6 col-xl-4"
                                 data-aos="fade-up"
                                 data-aos-delay="<?= ($i % 3) * 60 ?>">

                                <?php
                                $price    = $course['price'] ?? 0;
                                $isFree   = ($price == 0);
                                $priceStr = $isFree ? 'Free' : '$' . number_format((float)$price, 0);
                                $cat      = $course['category'] ?? 'Course';
                                $icon     = $priceIcons[$cat] ?? 'bi-book-fill';
                                $slug     = $course['slug'] ?? '';
                                $detailUrl = BASE_URL . '/course?slug=' . urlencode($slug);
                                ?>

                                <div class="course-card h-100">

                                    <!-- Thumbnail -->
                                    <div class="course-thumb-wrap position-relative">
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
                                                 alt="<?= htmlspecialchars($course['title']) ?>"
                                                 class="course-card-img">
                                        <?php else: ?>
                                            <div class="course-card-placeholder">
                                                <i class="bi <?= $icon ?>"></i>
                                            </div>
                                        <?php endif; ?>

                                        <!-- Level badge -->
                                        <?php if (!empty($course['level'])): ?>
                                            <span class="course-level-badge course-level-<?= strtolower($course['level']) ?>">
                                                <?= htmlspecialchars($course['level']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="course-card-body">
                                        <span class="course-cat-badge"><?= htmlspecialchars($cat) ?></span>
                                        <h3 class="course-title">
                                            <a href="<?= $detailUrl ?>" class="stretched-link text-decoration-none">
                                                <?= htmlspecialchars($course['title']) ?>
                                            </a>
                                        </h3>
                                        <p class="course-instructor">
                                            By <strong><?= htmlspecialchars($course['instructor'] ?? 'BBA Instructor') ?></strong>
                                        </p>
                                        <div class="course-meta">
                                            <span class="course-rating">
                                                <i class="bi bi-star-fill"></i>
                                                <span><?= number_format((float)($course['rating'] ?? 4.5), 1) ?></span>
                                            </span>
                                            <span><i class="bi bi-people-fill"></i> <?= number_format((int)($course['students'] ?? 0)) ?></span>
                                            <span><i class="bi bi-collection-play"></i> <?= (int)($course['lessons'] ?? 0) ?> lessons</span>
                                        </div>
                                    </div>

                                    <div class="course-footer">
                                        <span class="course-price <?= $isFree ? 'course-price-free' : '' ?>">
                                            <?= $priceStr ?>
                                        </span>
                                        <a href="<?= $detailUrl ?>" class="btn btn-sm btn-primary">
                                            View Course
                                        </a>
                                    </div>

                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination (static for now) -->
                    <div class="d-flex justify-content-center mt-5">
                        <div class="pagination-custom">
                            <a href="#" class="page-btn active">1</a>
                            <a href="#" class="page-btn">2</a>
                            <a href="#" class="page-btn">3</a>
                            <a href="#" class="page-btn"><i class="bi bi-chevron-right"></i></a>
                        </div>
                    </div>

                <?php endif; ?>

            </div>

        </div>
    </div>
</section>

<!-- ═══ COURSES PAGE CSS ════════════════════════════════════════ -->
<style>
.courses-hero-section { position: relative; }
.courses-hero-bg { position: absolute; inset: 0; background: linear-gradient(135deg,#0f172a 0%,#1e3a5f 60%,#0f172a 100%); z-index: 0; }
.courses-hero-heading { font-size: clamp(1.8rem,3.5vw,2.6rem); font-weight: 800; color: #fff; line-height: 1.25; }
.courses-hero-sub { font-size: .98rem; color: #94a3b8; max-width: 500px; line-height: 1.75; }
.courses-hero-search { display: flex; align-items: center; background: rgba(255,255,255,.08); border: 1.5px solid rgba(255,255,255,.2); border-radius: 60px; padding: 6px 6px 6px 20px; backdrop-filter: blur(10px); transition: .3s; }
.courses-hero-search:focus-within { background: rgba(255,255,255,.14); border-color: rgba(255,255,255,.4); }
.courses-hero-search i { color: rgba(255,255,255,.6); flex-shrink: 0; }
.courses-hero-search input { flex: 1; background: transparent; border: none; outline: none; color: #fff; font-size: .95rem; padding: 8px 14px; }
.courses-hero-search input::placeholder { color: rgba(255,255,255,.5); }
.courses-hero-search button { background: #2563eb; color: #fff; border: none; border-radius: 50px; padding: 10px 22px; font-weight: 700; font-size: .88rem; cursor: pointer; font-family: 'Poppins',sans-serif; white-space: nowrap; transition: .28s; }
.courses-hero-search button:hover { background: #1d4ed8; }

.courses-cat-bar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: 0; position: sticky; top: 76px; z-index: 100; box-shadow: 0 2px 12px rgba(0,0,0,.06); }
.courses-cat-tabs { display: flex; gap: 4px; padding: 10px 0; overflow-x: auto; }
.courses-cat-tabs::-webkit-scrollbar { display: none; }
.courses-cat-tab { flex-shrink: 0; padding: 8px 16px; border-radius: 50px; font-size: .84rem; font-weight: 600; color: #64748b; text-decoration: none; transition: .25s; white-space: nowrap; border: 1.5px solid transparent; }
.courses-cat-tab:hover { background: #dbeafe; color: #2563eb; }
.courses-cat-tab.active { background: #2563eb; color: #fff; border-color: #2563eb; }

.courses-sidebar { position: sticky; top: 140px; }
.courses-sidebar-section { margin-bottom: 24px; }
.courses-sidebar-title { font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #64748b; margin-bottom: 12px; }
.courses-filter-chip { display: inline-block; background: #f8fafc; border: 1.5px solid #e2e8f0; color: #334155; border-radius: 50px; padding: 5px 14px; font-size: .82rem; font-weight: 600; margin: 0 4px 8px 0; text-decoration: none; transition: .24s; }
.courses-filter-chip:hover, .courses-filter-chip.active { background: #2563eb; border-color: #2563eb; color: #fff; }

.course-thumb-wrap { position: relative; overflow: hidden; }
.course-card-placeholder { height: 195px; background: linear-gradient(135deg,#dbeafe,#ede9fe); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #2563eb; }
.course-level-badge { position: absolute; top: 12px; right: 12px; padding: 4px 12px; border-radius: 50px; font-size: .72rem; font-weight: 700; text-transform: uppercase; }
.course-level-beginner     { background: #d1fae5; color: #065f46; }
.course-level-intermediate { background: #fef3c7; color: #92400e; }
.course-level-advanced     { background: #fee2e2; color: #991b1b; }
</style>
