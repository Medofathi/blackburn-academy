<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Course Details
 * ---------------------------------------------------------------
 */
$course = $course ?? [];

$title       = htmlspecialchars($course['title']       ?? 'Course Details');
$category    = htmlspecialchars($course['category']    ?? 'Business');
$instructor  = htmlspecialchars($course['instructor']  ?? 'BBA Instructor');
$instrBio    = htmlspecialchars($course['instructor_bio'] ?? 'Experienced business professional and educator.');
$level       = htmlspecialchars($course['level']       ?? 'Beginner');
$rating      = number_format((float)($course['rating'] ?? 4.9), 1);
$reviews     = (int)($course['reviews']  ?? 0);
$students    = (int)($course['students'] ?? 0);
$lessons     = (int)($course['lessons']  ?? 0);
$duration    = htmlspecialchars($course['duration']    ?? '');
$language    = htmlspecialchars($course['language']    ?? 'English');
$price       = $course['price'] ?? 0;
$isFree      = ($price == 0);
$priceStr    = $isFree ? 'Free' : '$' . number_format((float)$price, 0);
$description = htmlspecialchars($course['description'] ?? '');
$toList = static function ($value): array {
    if (is_array($value)) {
        return array_values(array_filter(array_map('trim', $value)));
    }
    $lines = preg_split('/\r\n|\r|\n|;/', trim((string)$value)) ?: [];
    return array_values(array_filter(array_map('trim', $lines)));
};
$outcomes = $toList($course['learning_outcomes'] ?? $course['outcomes'] ?? []);
$requirements = $toList($course['requirements'] ?? []);
$curriculum  = $course['curriculum']  ?? [];
$slug        = $course['slug'] ?? '';

$courseImage = '';
if (!empty($course['thumbnail'])) {
    $courseImage = BASE_URL . '/public/assets/uploads/courses/' . htmlspecialchars($course['thumbnail']);
} elseif (!empty($course['title'])) {
    $coverFile = BASE_PATH . '/public/assets/images/courses-cover/' . $course['title'] . '.webp';
    if (file_exists($coverFile)) {
        $courseImage = BASE_URL . '/public/assets/images/courses-cover/' . urlencode($course['title']) . '.webp';
    }
}

$heroBackgroundStyle = 'background: linear-gradient(135deg,#0f172a 0%,#1e3a5f 70%,#0f172a 100%);';
if (!empty($courseImage)) {
    $heroBackgroundStyle = 'background-image: linear-gradient(135deg, rgba(15,23,42,.72) 0%, rgba(30,58,95,.72) 70%, rgba(15,23,42,.72) 100%), url("' . $courseImage . '"); background-size: cover; background-position: center; background-repeat: no-repeat;';
}

$levelClass = match(strtolower($level)) {
    'intermediate' => 'badge-warning',
    'advanced'     => 'badge-danger',
    default        => 'badge-success',
};
?>

<!-- ═══ COURSE HERO ════════════════════════════════════════════ -->
<section class="course-detail-hero">
    <div class="course-detail-hero-bg" style="<?= $heroBackgroundStyle ?>"></div>
    <div class="container position-relative py-5">

        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb-custom breadcrumb-light">
                <li><a href="<?= BASE_URL ?>">Home</a><span class="sep"><i class="bi bi-chevron-right"></i></span></li>
                <li><a href="<?= BASE_URL ?>/courses">Courses</a><span class="sep"><i class="bi bi-chevron-right"></i></span></li>
                <li><span class="current"><?= $title ?></span></li>
            </ol>
        </nav>

        <div class="row align-items-center g-5">

            <!-- Left copy -->
            <div class="col-lg-7" data-aos="fade-right">

                <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
                    <span class="badge-pill <?= $levelClass ?>"><?= $level ?></span>
                    <span class="badge-pill badge-primary"><?= $category ?></span>
                </div>

                <h1 class="course-detail-title"><?= $title ?></h1>

                <p class="course-detail-sub mt-3"><?= $description ?></p>

                <!-- Meta row -->
                <div class="course-detail-meta mt-4">
                    <span><i class="bi bi-star-fill text-warning me-1"></i><strong><?= $rating ?></strong></span>
                    <span class="text-muted small">(<?= number_format($reviews) ?> reviews)</span>
                    <span><i class="bi bi-people-fill me-1"></i><?= number_format($students) ?> students</span>
                    <span><i class="bi bi-collection-play me-1"></i><?= $lessons ?> lessons</span>
                    <span><i class="bi bi-clock me-1"></i><?= $duration ?></span>
                    <span><i class="bi bi-globe2 me-1"></i><?= $language ?></span>
                </div>

                <div class="mt-4 text-muted small">
                    Created by <a href="#instructor" class="fw-semibold text-primary text-decoration-none"><?= $instructor ?></a>
                </div>

            </div>

            <!-- Right — course cover image on large screens -->
            <div class="col-lg-5">
                <div class="course-detail-hero-card" data-aos="fade-left">
                    <?php if (!empty($courseImage)): ?>
                        <img src="<?= $courseImage ?>"
                             alt="<?= htmlspecialchars($title) ?> cover image"
                             class="course-detail-hero-img">
                    <?php else: ?>
                        <div class="course-detail-hero-fallback">
                            <i class="bi bi-collection-play"></i>
                            <div class="fallback-text">Course cover photo</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ═══ MAIN BODY ══════════════════════════════════════════════ -->
<section class="py-5 bg-white">
    <div class="container">
        <?php
        use App\Core\Auth;

        $isOwner = false;
        if (Auth::check()) {
            $isOwner = Auth::isAdmin() || (Auth::isInstructor() && (int)($course['instructor_id'] ?? 0) === Auth::id());
        }
        ?>

        <div class="row g-5 align-items-start">

            <!-- ── LEFT COLUMN ── -->
            <?php if ($isOwner && !empty($course['sections_full'])): ?>
                <div class="col-lg-4">
                    <div class="card sticky-card p-3">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h6 class="mb-0">Curriculum</h6>
                            <div class="d-flex gap-2">
                                <a href="<?= BASE_URL ?>/instructor/curriculum?course=<?= (int)($course['id'] ?? 0) ?>" class="btn btn-sm btn-outline-secondary">Manage</a>
                            </div>
                        </div>

                        <div class="curriculum-sidebar">
                            <?php foreach ($course['sections_full'] as $sidx => $section):
                                $less = $course['lessons_grouped'][$section['id']] ?? [];
                            ?>
                                <div class="mb-3">
                                    <div class="fw-semibold mb-2"><?= htmlspecialchars($section['title']) ?></div>
                                    <ul class="list-unstyled small mb-0">
                                        <?php foreach ($less as $l): ?>
                                            <li class="mb-2">
                                                <a href="#" class="curr-lesson-link d-flex align-items-center gap-2" data-video-file="<?= htmlspecialchars($l['video_file'] ?? '') ?>" data-video-url="<?= htmlspecialchars($l['video_url'] ?? '') ?>" data-title="<?= htmlspecialchars($l['title']) ?>">
                                                    <i class="bi bi-play-circle"></i>
                                                    <span><?= htmlspecialchars($l['title']) ?></span>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="ins-player mb-4">
                        <div id="instructorPlayer" style="background:#000;border-radius:12px;overflow:hidden;min-height:320px;display:flex;align-items:center;justify-content:center;color:#fff;">
                            <div class="text-center p-4">Select a lesson to preview or edit from the left.</div>
                        </div>
                        <div class="mt-3 d-flex justify-content-between align-items-center">
                            <h5 id="instructorPlayerTitle" class="mb-0"></h5>
                            <a href="<?= BASE_URL ?>/instructor/curriculum?course=<?= (int)($course['id'] ?? 0) ?>" class="btn btn-sm btn-primary">Edit Curriculum</a>
                        </div>
                    </div>
            <?php else: ?>
                <div class="col-lg-8">
            <?php endif; ?>

                <!-- Tab nav -->
                <div class="tab-nav mb-5" id="courseTabs" data-aos="fade-up">
                    <button class="tab-btn active" data-tab="overview">Overview</button>
                    <button class="tab-btn" data-tab="curriculum">Curriculum</button>
                    <button class="tab-btn" data-tab="instructor">Instructor</button>
                    <button class="tab-btn" data-tab="reviews">Reviews</button>
                </div>

                <!-- ── OVERVIEW ── -->
                <div class="course-tab-panel" id="tab-overview" data-aos="fade-up">

                    <?php if (!empty($outcomes)): ?>
                        <div class="course-outcomes-box mb-5">
                            <h3 class="fw-bold mb-4"><i class="bi bi-check2-circle text-success me-2"></i>What You Will Learn</h3>
                            <div class="row g-3">
                                <?php foreach ($outcomes as $outcome): ?>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-start gap-2">
                                            <i class="bi bi-check-circle-fill text-success mt-1" style="flex-shrink:0;"></i>
                                            <span style="font-size:.92rem;"><?= htmlspecialchars($outcome) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <h3 class="fw-bold mb-3">About This Course</h3>
                    <p class="text-muted" style="font-size:.97rem;line-height:1.85;"><?= $description ?></p>
                    <p class="text-muted" style="font-size:.97rem;line-height:1.85;">
                        This course is fully online and self-paced. You can study from any device at any time.
                        <?php if (!empty($course['certificate_enabled'])): ?>
                            Complete all required lessons and pass the required quizzes to earn a verifiable Blackburn Business Academy certificate.
                        <?php endif; ?>
                    </p>

                    <?php if (!empty($requirements)): ?>
                        <h3 class="fw-bold mt-5 mb-3">Requirements</h3>
                        <ul class="check-list">
                            <?php foreach ($requirements as $req): ?>
                                <li><?= htmlspecialchars($req) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                </div>

                <!-- ── CURRICULUM ── -->
                <div class="course-tab-panel d-none" id="tab-curriculum">

                    <h3 class="fw-bold mb-4"><i class="bi bi-list-ul text-primary me-2"></i>Course Curriculum</h3>

                    <?php if (!empty($curriculum)): ?>
                        <div class="accordion course-curriculum-accordion" id="curriculumAccordion">
                            <?php foreach ($curriculum as $si => $section): ?>
                                <div class="accordion-item border-0 mb-3">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button <?= $si > 0 ? 'collapsed' : '' ?> fw-semibold"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#section<?= $si ?>">
                                            <i class="bi bi-folder2-open me-2 text-primary"></i>
                                            <?= htmlspecialchars($section['section']) ?>
                                            <span class="ms-auto me-3 badge-pill badge-primary" style="font-size:.72rem;">
                                                <?= count($section['lessons'] ?? []) ?> lessons
                                            </span>
                                        </button>
                                    </h2>
                                    <div id="section<?= $si ?>"
                                         class="accordion-collapse collapse <?= $si === 0 ? 'show' : '' ?>">
                                        <div class="accordion-body p-0">
                                            <?php foreach ($section['lessons'] ?? [] as $li => $lesson): ?>
                                                <?php if (!empty($is_enrolled)): ?>
                                                    <div class="curriculum-lesson">
                                                        <div class="curriculum-lesson-left">
                                                            <i class="bi bi-play-circle text-primary"></i>
                                                            <span><?= htmlspecialchars($lesson) ?></span>
                                                        </div>
                                                        <span class="curriculum-lesson-dur text-muted small">
                                                            <?= rand(4, 18) ?>:<?= str_pad((string)rand(0, 59), 2, '0', STR_PAD_LEFT) ?>
                                                        </span>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="curriculum-lesson">
                                                        <div class="curriculum-lesson-left">
                                                            <i class="bi bi-lock-fill text-muted"></i>
                                                            <span class="text-muted"><?= htmlspecialchars($lesson) ?></span>
                                                        </div>
                                                        <span class="curriculum-lesson-dur text-muted small">Locked</span>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="bi bi-collection-play"></i></div>
                            <h4>Curriculum Coming Soon</h4>
                            <p>Full lesson list will be published shortly.</p>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- ── INSTRUCTOR ── -->
                <div class="course-tab-panel d-none" id="tab-instructor" id="instructor">
                    <h3 class="fw-bold mb-4"><i class="bi bi-person-video3 text-primary me-2"></i>About the Instructor</h3>
                    <div class="instructor-profile-card">
                        <div class="d-flex align-items-center gap-4 mb-4 flex-wrap">
                            <div class="avatar-initials avatar-xl flex-shrink-0"
                                 style="background:#dbeafe;color:#2563eb;font-size:2rem;width:88px;height:88px;">
                                <?= strtoupper(substr($instructor, 0, 1)) ?>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-1" style="color:#0f172a;"><?= $instructor ?></h4>
                                <div class="text-muted mb-2"><?= $category ?> Expert</div>
                                <div class="d-flex gap-3 flex-wrap" style="font-size:.85rem;color:#64748b;">
                                    <span><i class="bi bi-star-fill text-warning me-1"></i><?= $rating ?> rating</span>
                                    <span><i class="bi bi-people-fill me-1"></i><?= number_format($students) ?> students</span>
                                    <span><i class="bi bi-collection-play me-1"></i><?= $lessons ?> lessons</span>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted" style="font-size:.95rem;line-height:1.85;"><?= $instrBio ?></p>
                    </div>
                </div>

                <!-- ── REVIEWS ── -->
                <div class="course-tab-panel d-none" id="tab-reviews">
                    <h3 class="fw-bold mb-4"><i class="bi bi-chat-quote text-primary me-2"></i>Student Reviews</h3>

                    <!-- Rating summary -->
                    <div class="review-summary-box mb-5">
                        <div class="review-big-num"><?= $rating ?></div>
                        <div>
                            <div class="d-flex gap-1 mb-1">
                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                    <i class="bi bi-star<?= $s <= round((float)$rating) ? '-fill' : '' ?> text-warning"></i>
                                <?php endfor; ?>
                            </div>
                            <div class="text-muted small">Based on <?= number_format($reviews) ?: '100+' ?> reviews</div>
                        </div>
                    </div>

                    <!-- Sample reviews -->
                    <?php
                    $sampleReviews = [
                        ['John M.',    'Australia', 5, 'Excellent course! Tim explains everything clearly with real examples. I went from knowing nothing about accounting to feeling confident.'],
                        ['Sarah K.',   'Kenya',     5, 'The lessons are practical and easy to follow. I completed this course over 2 weeks and immediately applied the knowledge at work.'],
                        ['Ahmed R.',   'UAE',       4, 'Very good content. I would have liked more exercises but overall a great course. Highly recommended for beginners.'],
                        ['Emma L.',    'UK',        5, 'Best online course I have taken. Tim is a great instructor and the certificate looks very professional.'],
                    ];
                    foreach ($sampleReviews as $review): ?>
                        <div class="testimonial-card mb-3">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="avatar-initials avatar-md"
                                     style="background:#dbeafe;color:#2563eb;font-size:1rem;">
                                    <?= strtoupper(substr($review[0], 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="fw-bold" style="font-size:.95rem;color:#0f172a;"><?= $review[0] ?></div>
                                    <div class="text-muted small"><?= $review[1] ?></div>
                                </div>
                                <div class="ms-auto">
                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                        <i class="bi bi-star<?= $s <= $review[2] ? '-fill' : '' ?> text-warning" style="font-size:.8rem;"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="testimonial-text mb-0"><?= $review[3] ?></p>
                        </div>
                    <?php endforeach; ?>

                </div>

            <?php if ($isOwner && !empty($course['sections_full'])): ?>
                </div>
            <?php else: ?>
                </div>
            <?php endif; ?>

            <!-- ── RIGHT SIDEBAR ── -->
            <div class="col-lg-4">
                <div class="sticky-card">
                    <div class="enrol-card">

                        <!-- Price -->
                        <div class="enrol-card-price">
                            <span class="enrol-price <?= $isFree ? 'enrol-price-free' : '' ?>">
                                <?= $priceStr ?>
                            </span>
                            <?php if (!$isFree): ?>
                                <span class="enrol-price-was ms-2">$<?= number_format((float)$price * 1.4, 0) ?></span>
                                <span class="ms-2 badge-pill badge-success">Save 30%</span>
                            <?php endif; ?>
                        </div>

                        <!-- CTA -->
                        <?php if (!\App\Core\Auth::check()): ?>
                            <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-lg w-100 mb-3">
                                <i class="bi bi-mortarboard-fill me-2"></i>
                                <?= $isFree ? 'Enrol for Free' : 'Enrol Now' ?>
                            </a>
                        <?php else: ?>
                            <?php if (!empty($is_enrolled)): ?>
                                <a href="<?= BASE_URL ?>/lesson?course=<?= urlencode($slug) ?>" class="btn btn-primary btn-lg w-100 mb-3">
                                    <i class="bi bi-play-fill me-2"></i> Start Course
                                </a>
                            <?php else: ?>
                                                                <form method="POST" action="<?= BASE_URL ?>/course/enroll">
                                    <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
                                    <input type="hidden" name="course_id" value="<?= (int)($course['id'] ?? 0) ?>">
                                    <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                                        <i class="bi bi-mortarboard-fill me-2"></i>
                                        <?= $isFree ? 'Enrol for Free' : 'Enrol Now' ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                        <a href="<?= BASE_URL ?>/register" class="btn btn-outline-primary w-100 mb-4">
                            Try Free Preview
                        </a>

                        <p class="text-center text-muted small mb-4">30-day money-back guarantee</p>

                        <!-- Course includes -->
                        <h6 class="fw-bold mb-3" style="color:#0f172a;">This Course Includes</h6>
                        <ul class="enrol-includes">
                            <li><i class="bi bi-camera-video text-primary"></i> <?= $lessons ?> video lessons</li>
                            <li><i class="bi bi-clock text-primary"></i> <?= $duration ?> of content</li>
                            <li><i class="bi bi-download text-primary"></i> Downloadable resources</li>
                            <li><i class="bi bi-phone text-primary"></i> Mobile &amp; desktop access</li>
                            <li><i class="bi bi-infinity text-primary"></i> Lifetime access</li>
                            <li><i class="bi bi-award-fill text-warning"></i> Certificate of completion</li>
                        </ul>

                        <hr class="my-4">

                        <!-- Share -->
                        <h6 class="fw-bold mb-3" style="color:#0f172a;">Share This Course</h6>
                        <div class="d-flex gap-2">
                            <a href="#" class="contact-social-btn" style="background:#1877f2;width:36px;height:36px;font-size:.95rem;" aria-label="Share on Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="contact-social-btn" style="background:#0077b5;width:36px;height:36px;font-size:.95rem;" aria-label="Share on LinkedIn"><i class="bi bi-linkedin"></i></a>
                            <a href="#" class="contact-social-btn" style="background:#1da1f2;width:36px;height:36px;font-size:.95rem;" aria-label="Share on Twitter"><i class="bi bi-twitter-x"></i></a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ═══ COURSE DETAIL CSS + JS ═══════════════════════════════════ -->
<style>
.course-detail-hero { position: relative; overflow: hidden; }
.course-detail-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at top left, rgba(255,255,255,.08), transparent 32%),
                radial-gradient(circle at bottom right, rgba(255,255,255,.05), transparent 24%);
    pointer-events: none;
    z-index: 1;
}
.course-detail-hero-bg { position: absolute; inset: 0; z-index: 0; background-size: cover; background-position: center; background-repeat: no-repeat; }
.course-detail-hero-card {
    border-radius: 28px;
    overflow: hidden;
    min-height: 420px;
    background: rgba(255,255,255,.08);
    box-shadow: 0 40px 90px rgba(15,23,42,.18);
    border: 1px solid rgba(255,255,255,.12);
}
.course-detail-hero-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.course-detail-hero-fallback {
    min-height: 420px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 16px;
    color: rgba(255,255,255,.9);
    font-size: 1rem;
    text-align: center;
    padding: 32px;
    background: rgba(15,23,42,.55);
}
.course-detail-hero-fallback i {
    font-size: 3rem;
}
.course-detail-hero-fallback .fallback-text {
    color: rgba(255,255,255,.85);
    font-weight: 600;
}
.course-detail-title { font-size: clamp(1.8rem,3.5vw,2.6rem); font-weight: 800; color: #fff; line-height: 1.25; }
.course-detail-sub   { font-size: 1rem; color: #94a3b8; max-width: 560px; line-height: 1.75; }
.course-detail-meta  { display: flex; flex-wrap: wrap; gap: 18px; align-items: center; font-size: .9rem; color: #cbd5e1; }
.course-detail-meta strong { color: #fff; }
.breadcrumb-light .breadcrumb-custom a, .breadcrumb-light .sep { color: rgba(255,255,255,.6) !important; }
.breadcrumb-light .current { color: rgba(255,255,255,.9); }

.course-tab-panel { animation: fadePanel .3s ease; }
@keyframes fadePanel { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

.course-outcomes-box { background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 20px; padding: 28px; }

.course-curriculum-accordion .accordion-item { background: #fff; border: 1.5px solid #e2e8f0 !important; border-radius: 14px !important; overflow: hidden; }
.course-curriculum-accordion .accordion-button { background: #f8fafc; font-size: .92rem; color: #0f172a; border-radius: 14px !important; }
.course-curriculum-accordion .accordion-button:not(.collapsed) { background: #dbeafe; color: #2563eb; box-shadow: none; }
.curriculum-lesson { display: flex; align-items: center; justify-content: space-between; padding: 11px 20px; border-top: 1px solid #f1f5f9; font-size: .88rem; }
.curriculum-lesson:first-child { border-top: none; }
.curriculum-lesson-left { display: flex; align-items: center; gap: 10px; color: #334155; }
.curriculum-lesson-dur { flex-shrink: 0; font-size: .78rem; }

.instructor-profile-card { background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 20px; padding: 28px; }

.review-summary-box { display: flex; align-items: center; gap: 24px; background: #f8fafc; border-radius: 16px; padding: 24px 28px; }
.review-big-num { font-size: 3.5rem; font-weight: 900; color: #2563eb; font-family: 'Poppins',sans-serif; line-height: 1; }

.enrol-card { background: #fff; border: 1.5px solid #e2e8f0; border-radius: 24px; padding: 28px; box-shadow: 0 10px 40px rgba(0,0,0,.1); }
.enrol-card-price { margin-bottom: 20px; }
.enrol-price { font-size: 2.4rem; font-weight: 900; color: #2563eb; font-family: 'Poppins',sans-serif; }
.enrol-price-free { color: #10b981; }
.enrol-price-was { font-size: 1rem; text-decoration: line-through; color: #94a3b8; }
.enrol-includes { list-style: none; padding: 0; margin: 0; }
.enrol-includes li { display: flex; align-items: center; gap: 10px; font-size: .88rem; color: #334155; padding: 7px 0; border-bottom: 1px solid #f1f5f9; }
.enrol-includes li:last-child { border-bottom: none; }
.enrol-includes i { font-size: 1rem; width: 20px; text-align: center; }
</style>

<script>
/* ── Tab switching ─────────────────────────────────────────── */
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.course-tab-panel').forEach(p => p.classList.add('d-none'));
        btn.classList.add('active');
        const panel = document.getElementById('tab-' + btn.dataset.tab);
        if (panel) { panel.classList.remove('d-none'); }
    });
});

/* ── Instructor curriculum player ────────────────────────── */
document.querySelectorAll('.curr-lesson-link').forEach(link => {
    link.addEventListener('click', (e) => {
        e.preventDefault();
        const file = link.dataset.videoFile || '';
        const url  = link.dataset.videoUrl || '';
        const title = link.dataset.title || '';
        const player = document.getElementById('instructorPlayer');
        const titleEl = document.getElementById('instructorPlayerTitle');
        if (!player) return;
        // clear
        player.innerHTML = '';
        // prefer uploaded file
        if (file) {
            const video = document.createElement('video');
            video.controls = true;
            video.style.width = '100%';
            const src = '<?= BASE_URL ?>' + '/assets/uploads/videos/' + file;
            const source = document.createElement('source');
            source.src = src;
            video.appendChild(source);
            player.appendChild(video);
        } else if (url) {
            // youtube -> embed
            let iframeSrc = url;
            if (url.includes('youtube.com/watch?v=')) {
                iframeSrc = url.replace('watch?v=', 'embed/');
            } else if (url.includes('youtu.be/')) {
                iframeSrc = url.replace('youtu.be/', 'www.youtube.com/embed/');
            }
            if (iframeSrc.includes('youtube') || iframeSrc.includes('vimeo')) {
                const iframe = document.createElement('iframe');
                iframe.src = iframeSrc;
                iframe.width = '100%';
                iframe.height = '420';
                iframe.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture';
                iframe.allowFullscreen = true;
                iframe.style.border = '0';
                player.appendChild(iframe);
            } else {
                const video = document.createElement('video');
                video.controls = true;
                video.style.width = '100%';
                const source = document.createElement('source');
                source.src = url;
                video.appendChild(source);
                player.appendChild(video);
            }
        } else {
            player.innerHTML = '<div class="text-center p-4">No media available for this lesson.</div>';
        }
        if (titleEl) titleEl.textContent = title;
    });
});
</script>
