<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Homepage: Featured Courses Section
 * ---------------------------------------------------------------
 * $courses is passed from HomeController::index().
 * Each row is a DB row merged with cat_icon, cat_color, cat_bg.
 * Falls back to empty state if no published courses yet.
 * ---------------------------------------------------------------
 */

$courses = $courses ?? [];
?>

<section class="py-5" style="background:var(--clr-white);">

    <div class="container">

        <!-- Section header -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-aos="fade-up">

                <span class="section-tag" style="background:#d1fae5;color:#065f46;">
                    <i class="bi bi-collection-play-fill me-2"></i>
                    Featured Courses
                </span>

                <h2 class="section-heading mt-3">
                    Most Popular Courses
                </h2>

                <p class="section-subtext">
                    Start learning from our best-selling business courses.
                </p>

            </div>
        </div>

        <!-- Courses grid -->
        <?php if (empty($courses)): ?>

            <div class="text-center py-5 text-muted" data-aos="fade-up">
                <i class="bi bi-collection-play fs-1 d-block mb-3 opacity-50"></i>
                <p class="mb-3">Published courses will appear here once added by instructors.</p>
                <a href="<?= BASE_URL ?>/courses" class="btn btn-primary px-4">
                    Browse All Courses
                </a>
            </div>

        <?php else: ?>

            <div class="row g-4">

                <?php foreach ($courses as $i => $course):

                    $price     = (float) ($course['price'] ?? 0);
                    $isFree    = $price <= 0;
                    $priceStr  = $isFree ? 'Free' : '$' . number_format($price, 0);
                    $rating    = number_format((float)($course['rating'] ?? 0), 1);
                    $students  = (int) ($course['total_students'] ?? $course['students'] ?? 0);
                    $lessons   = (int) ($course['total_lessons']  ?? $course['lessons']  ?? 0);
                    $level     = htmlspecialchars($course['level']    ?? 'Beginner');
                    $catName   = htmlspecialchars($course['category_name'] ?? $course['category'] ?? '');
                    $instructor= htmlspecialchars($course['instructor_name'] ?? $course['instructor'] ?? 'BBA Instructor');
                    $slug      = $course['slug'] ?? '';
                    $detailUrl = BASE_URL . '/course?slug=' . urlencode($slug);
                    $catColor  = $course['cat_color'] ?? '#2563eb';
                    $catBg     = $course['cat_bg']    ?? '#dbeafe';
                    $catIcon   = $course['cat_icon']  ?? 'bi-book-fill';

                    $levelClass = match(strtolower($level)) {
                        'intermediate' => 'course-level-intermediate',
                        'advanced'     => 'course-level-advanced',
                        default        => 'course-level-beginner',
                    };
                ?>

                    <div class="col-lg-4 col-md-6"
                         data-aos="fade-up"
                         data-aos-delay="<?= ($i % 3) * 80 ?>">

                        <div class="course-card h-100">

                            <!-- Thumbnail or placeholder -->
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
                                    <div class="course-card-placeholder"
                                         style="background:linear-gradient(135deg,<?= $catBg ?>,<?= $catColor ?>22);">
                                        <i class="bi <?= $catIcon ?>"
                                           style="color:<?= $catColor ?>;font-size:2.5rem;"></i>
                                    </div>
                                <?php endif; ?>

                                <!-- Level badge -->
                                <span class="course-level-badge <?= $levelClass ?>">
                                    <?= $level ?>
                                </span>

                            </div>

                            <div class="course-card-body">

                                <!-- Category -->
                                <span class="course-cat-badge"
                                      style="background:<?= $catBg ?>;color:<?= $catColor ?>;">
                                    <?= $catName ?>
                                </span>

                                <!-- Title -->
                                <h3 class="course-title mt-2">
                                    <a href="<?= $detailUrl ?>"
                                       class="text-decoration-none stretched-link"
                                       style="color:inherit;">
                                        <?= htmlspecialchars($course['title']) ?>
                                    </a>
                                </h3>

                                <!-- Instructor -->
                                <p class="course-instructor">
                                    By <strong><?= $instructor ?></strong>
                                </p>

                                <!-- Meta row -->
                                <div class="course-meta">
                                    <?php if ($rating > 0): ?>
                                        <span class="course-rating">
                                            <i class="bi bi-star-fill"></i>
                                            <span><?= $rating ?></span>
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($students > 0): ?>
                                        <span>
                                            <i class="bi bi-people-fill"></i>
                                            <?= number_format($students) ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($lessons > 0): ?>
                                        <span>
                                            <i class="bi bi-collection-play"></i>
                                            <?= $lessons ?> lessons
                                        </span>
                                    <?php endif; ?>
                                </div>

                            </div>

                            <!-- Footer -->
                            <div class="course-footer">
                                <span class="course-price <?= $isFree ? 'course-price-free' : '' ?>">
                                    <?= $priceStr ?>
                                </span>
                                <a href="<?= $detailUrl ?>"
                                   class="btn btn-sm btn-primary">
                                    View Course
                                </a>
                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- View all button -->
            <div class="text-center mt-5" data-aos="fade-up">
                <a href="<?= BASE_URL ?>/courses"
                   class="btn btn-outline-primary btn-lg px-5">
                    <i class="bi bi-collection-play-fill me-2"></i>
                    Browse All Courses
                </a>
            </div>

        <?php endif; ?>

    </div>

</section>
