<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Homepage: Categories Section
 * ---------------------------------------------------------------
 * $categories is passed from HomeController::index().
 * Each item has: id, name, slug, course_count, icon, color, bg
 * ---------------------------------------------------------------
 */

$categories = $categories ?? [];
?>

<section class="categories-section" id="categories">

    <div class="container">

        <!-- Section header -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-aos="fade-up">

                <span class="section-tag">
                    <i class="bi bi-grid-3x3-gap-fill me-2"></i>
                    Categories
                </span>

                <h2 class="section-heading mt-3">
                    Browse Popular Categories
                </h2>

                <p class="section-subtext">
                    Discover professional courses designed for today's business world.
                </p>

            </div>
        </div>

        <!-- Categories grid -->
        <?php if (empty($categories)): ?>

            <!-- Nothing in DB yet — show placeholder message -->
            <div class="text-center py-5 text-muted" data-aos="fade-up">
                <i class="bi bi-grid fs-1 d-block mb-3 opacity-50"></i>
                <p>Categories will appear here once added by the administrator.</p>
                <a href="<?= BASE_URL ?>/courses" class="btn btn-outline-primary mt-2">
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

                    <div class="col-lg-4 col-md-6"
                         data-aos="fade-up"
                         data-aos-delay="<?= ($i % 3) * 80 ?>">

                        <div class="category-card" onclick="window.location='<?= $url ?>'">

                            <div class="cat-icon-circle"
                                 style="background:<?= $bg ?>;color:<?= $color ?>;">
                                <i class="bi <?= $icon ?>"></i>
                            </div>

                            <h4 class="cat-title" style="color:#22c55e;text-shadow:0 1px 0 #ffffff,0 2px 3px rgba(255,255,255,0.8);"><?= htmlspecialchars($cat['name']) ?></h4>

                            <p class="cat-count">
                                <?= $count > 0
                                    ? $count . ' Course' . ($count !== 1 ? 's' : '')
                                    : 'Coming soon' ?>
                            </p>

                            <a href="<?= $url ?>"
                               class="btn btn-sm"
                               style="background:<?= $color ?>18;color:<?= $color ?>;border:1.5px solid <?= $color ?>30;border-radius:50px;padding:6px 20px;font-weight:700;font-size:.82rem;">
                                View Courses
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- View all -->
            <div class="text-center mt-5" data-aos="fade-up">
                <a href="<?= BASE_URL ?>/categories"
                   class="btn btn-outline-primary px-5">
                    <i class="bi bi-grid-3x3-gap-fill me-2"></i>
                    View All Categories
                </a>
            </div>

        <?php endif; ?>

    </div>

</section>
