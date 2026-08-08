<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — All Categories Page
 * ---------------------------------------------------------------
 * Shows all available categories with course counts.
 * Each card links to /courses?category=SLUG to filter by that category.
 * ---------------------------------------------------------------
 */

$categories = $categories ?? [];
?>

<!-- ═══ HERO ══════════════════════════════════════════════════════ -->
<section class="categories-hero-section">
    <div class="categories-hero-bg"></div>
    <div class="container position-relative">
        <div class="row align-items-center justify-content-center" style="min-height:340px;">

            <div class="col-lg-8 py-5 text-center" data-aos="fade-up">

                <nav aria-label="breadcrumb" class="mb-3 d-flex justify-content-center">
                    <ol class="breadcrumb-custom">
                        <li><a href="<?= BASE_URL ?>">Home</a><span class="sep"><i class="bi bi-chevron-right"></i></span></li>
                        <li><span class="current">All Categories</span></li>
                    </ol>
                </nav>

                <h1 class="categories-hero-heading">
                    Browse by <span class="text-primary">Category</span>
                </h1>

                <p class="categories-hero-sub">
                    Discover courses in <?= count($categories) ?> specialised categories designed for today's business world.
                </p>

            </div>

        </div>
    </div>
</section>

<!-- ═══ CATEGORIES GRID ══════════════════════════════════════════ -->
<section class="py-5 bg-white" id="categories-list">
    <div class="container">

        <?php if (empty($categories)): ?>

            <!-- Empty state -->
            <div class="text-center py-5 text-muted" data-aos="fade-up">
                <i class="bi bi-grid fs-1 d-block mb-3 opacity-50"></i>
                <p class="mb-3">No categories available yet. Check back soon!</p>
                <a href="<?= BASE_URL ?>/courses" class="btn btn-primary px-4">
                    Browse All Courses
                </a>
            </div>

        <?php else: ?>

            <div class="row g-4">

                <?php foreach ($categories as $i => $cat):
                    $slug    = $cat['slug'] ?? strtolower(str_replace(' ', '-', $cat['name']));
                    $count   = (int) ($cat['course_count'] ?? 0);
                    $icon    = htmlspecialchars($cat['icon']  ?? 'bi-book-fill');
                    $color   = htmlspecialchars($cat['color'] ?? '#64748b');
                    $bg      = htmlspecialchars($cat['bg']    ?? '#f1f5f9');
                    $url     = BASE_URL . '/courses?category=' . urlencode($slug);
                ?>

                    <div class="col-lg-3 col-md-4 col-sm-6"
                         data-aos="fade-up"
                         data-aos-delay="<?= ($i % 4) * 60 ?>">

                        <div class="category-card-full" onclick="window.location='<?= $url ?>'">

                            <div class="cat-icon-circle-full"
                                 style="background:<?= $bg ?>;color:<?= $color ?>;">
                                <i class="bi <?= $icon ?>"></i>
                            </div>

                            <h4 class="cat-title-full" style="color:#22c55e;text-shadow:0 1px 0 #ffffff,0 2px 3px rgba(255,255,255,0.8);"><?= htmlspecialchars($cat['name']) ?></h4>

                            <p class="cat-count-full">
                                <?= $count > 0
                                    ? $count . ' Course' . ($count !== 1 ? 's' : '')
                                    : 'Coming soon' ?>
                            </p>

                            <?php if (!empty($cat['description'])): ?>
                                <p class="cat-desc-full">
                                    <?= htmlspecialchars($cat['description']) ?>
                                </p>
                            <?php endif; ?>

                            <a href="<?= $url ?>"
                               class="btn btn-sm cat-view-btn"
                               style="background:<?= $color ?>18;color:<?= $color ?>;border:1.5px solid <?= $color ?>30;">
                                View Courses
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</section>

<!-- Styles -->
<style>
/* ── Hero ──────────────────────────────────────────────────── */
.categories-hero-section {
    position: relative;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    overflow: hidden;
}
.categories-hero-bg {
    position: absolute;
    inset: 0;
    background: 
        radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 30%, rgba(16, 185, 129, 0.12) 0%, transparent 50%);
    pointer-events: none;
}
.categories-hero-heading {
    font-family: 'Poppins', sans-serif;
    font-size: 2.8rem;
    font-weight: 900;
    color: #f8fafc;
    margin: 0 0 16px;
    line-height: 1.15;
}
.categories-hero-sub {
    font-size: 1.1rem;
    color: #cbd5e1;
    max-width: 600px;
    margin: 0 auto;
}

/* ── Breadcrumb ────────────────────────────────────────────── */
.breadcrumb-custom {
    display: flex;
    gap: 8px;
    list-style: none;
    padding: 0;
    margin: 0;
    font-size: .88rem;
}
.breadcrumb-custom li a {
    color: #94a3b8;
    text-decoration: none;
    transition: .2s;
}
.breadcrumb-custom li a:hover {
    color: #3b82f6;
}
.breadcrumb-custom .sep {
    color: #475569;
    margin: 0 4px;
}
.breadcrumb-custom .current {
    color: #f1f5f9;
    font-weight: 600;
}

/* ── Category Cards ────────────────────────────────────────── */
.category-card-full {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 32px 24px;
    text-align: center;
    cursor: pointer;
    transition: .3s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.category-card-full:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,.12);
    border-color: #cbd5e1;
}

.cat-icon-circle-full {
    width: 70px;
    height: 70px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    margin-bottom: 18px;
    flex-shrink: 0;
}

.cat-title-full {
    font-family: 'Poppins', sans-serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: #22c55e;
    margin: 0 0 8px;
    text-shadow: 0 1px 0 #ffffff, 0 2px 3px rgba(255, 255, 255, 0.8);
}

.cat-count-full {
    font-size: .85rem;
    font-weight: 600;
    color: #64748b;
    margin: 0 0 12px;
}

.cat-desc-full {
    font-size: .82rem;
    color: #94a3b8;
    line-height: 1.5;
    margin: 0 0 18px;
    flex-grow: 1;
}

.cat-view-btn {
    border-radius: 50px;
    padding: 7px 20px;
    font-weight: 700;
    font-size: .82rem;
    text-decoration: none;
    transition: .2s;
}
.cat-view-btn:hover {
    transform: scale(1.05);
}

/* ── Responsive ────────────────────────────────────────────── */
@media (max-width: 768px) {
    .categories-hero-heading {
        font-size: 2rem;
    }
    .categories-hero-sub {
        font-size: .95rem;
    }
}
</style>
