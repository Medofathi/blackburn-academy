<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Student Dashboard
 * ---------------------------------------------------------------
 * Variables available from StudentController::dashboard():
 *   $user, $stats, $courses, $activity, $upcoming
 * ---------------------------------------------------------------
 */

use App\Core\Auth;

$user     = $user     ?? Auth::user();
$stats    = $stats    ?? [];
$courses  = $courses  ?? [];
$activity = $activity ?? [];
$upcoming = $upcoming ?? [];

$firstName = htmlspecialchars($user['first_name'] ?? 'Student');

$statColors = [
    'blue'   => ['bg' => '#dbeafe', 'color' => '#2563eb'],
    'green'  => ['bg' => '#d1fae5', 'color' => '#10b981'],
    'orange' => ['bg' => '#ffedd5', 'color' => '#ea580c'],
    'purple' => ['bg' => '#ede9fe', 'color' => '#7c3aed'],
];

$now     = new DateTime();
$hour    = (int) $now->format('G');
$greeting = match(true) {
    $hour < 12 => 'Good morning',
    $hour < 17 => 'Good afternoon',
    default    => 'Good evening',
};
?>

<!-- ═══ WELCOME BANNER ════════════════════════════════════════ -->
<div class="dash-welcome-banner mb-4" data-aos="fade-down">
    <div class="dash-welcome-left">
        <h1 class="dash-welcome-heading">
            <?= $greeting ?>, <?= $firstName ?>! 👋
        </h1>
        <p class="dash-welcome-sub">
            You have <strong><?= count($courses) ?> active courses</strong>.
            Keep up the great work — your next lesson is waiting.
        </p>
    </div>
    <div class="dash-welcome-actions">
        <a href="<?= BASE_URL ?>/student/my-courses" class="btn btn-white">
            <i class="bi bi-collection-play-fill me-2"></i> Continue Learning
        </a>
        <a href="<?= BASE_URL ?>/courses" class="btn btn-outline-light">
            <i class="bi bi-plus-lg me-2"></i> New Course
        </a>
    </div>
</div>

<!-- ═══ STAT CARDS ════════════════════════════════════════════ -->
<div class="row g-3 mb-4">
    <?php foreach ($stats as $i => $stat):
        $clr = $statColors[$stat['color']] ?? $statColors['blue'];
    ?>
        <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
            <div class="dash-stat-card">
                <div class="dash-stat-icon" style="background:<?= $clr['bg'] ?>;color:<?= $clr['color'] ?>;">
                    <i class="bi <?= $stat['icon'] ?>"></i>
                </div>
                <div class="dash-stat-value">
                    <?= number_format((int)$stat['value']) ?>
                    <?php if ($stat['label'] === 'Avg. Progress'): ?>
                        <span style="font-size:1.2rem;">%</span>
                    <?php endif; ?>
                </div>
                <div class="dash-stat-label"><?= $stat['label'] ?></div>
                <div class="dash-stat-change"><?= $stat['change'] ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- ═══ CONTINUE LEARNING + ACTIVITY ════════════════════════ -->
<div class="row g-4 mb-4">

    <!-- Continue Learning -->
    <div class="col-lg-8" data-aos="fade-up">
        <div class="dash-card">

            <div class="dash-card-header">
                <h5 class="dash-card-title">
                    <i class="bi bi-collection-play-fill text-primary me-2"></i>
                    Continue Learning
                </h5>
                <a href="<?= BASE_URL ?>/student/my-courses" class="dash-card-link">
                    View All <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="dash-card-body">
                <?php if (empty($courses)): ?>
                    <div class="empty-state py-4">
                        <div class="empty-state-icon"><i class="bi bi-collection-play"></i></div>
                        <h4>No active courses</h4>
                        <p>Browse our catalogue and enrol in your first course.</p>
                        <a href="<?= BASE_URL ?>/courses" class="btn btn-primary btn-sm">Browse Courses</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($courses as $i => $course): ?>
                        <div class="course-progress-item <?= $i < count($courses) - 1 ? 'mb-4' : '' ?>">

                            <div class="course-progress-thumb" style="background:<?= $course['color'] ?>22;">
                                <i class="bi <?= $course['icon'] ?>" style="color:<?= $course['color'] ?>;font-size:1.4rem;"></i>
                            </div>

                            <div class="course-progress-body">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div>
                                        <div class="course-progress-title"><?= htmlspecialchars($course['title']) ?></div>
                                        <div class="course-progress-cat"><?= htmlspecialchars($course['category']) ?></div>
                                    </div>
                                    <span class="course-progress-pct" style="color:<?= $course['color'] ?>;">
                                        <?= $course['progress'] ?>%
                                    </span>
                                </div>

                                <div class="progress-custom">
                                    <div class="progress-fill"
                                         style="width:<?= $course['progress'] ?>%;background:<?= $course['color'] ?>;"></div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="text-muted" style="font-size:.78rem;">
                                        <?= $course['done'] ?> / <?= $course['lessons'] ?> lessons
                                    </span>
                                    <a href="<?= htmlspecialchars($course['url'] ?? (BASE_URL . '/courses')) ?>" class="btn btn-sm" style="background:<?= $course['color'] ?>15;color:<?= $course['color'] ?>;border-radius:8px;padding:4px 12px;font-size:.78rem;font-weight:700;">
                                        <?= !empty($course['is_complete']) ? 'Review' : 'Continue' ?>
                                    </a>
                                </div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- Upcoming Lessons -->
    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="80">
        <div class="dash-card h-100">

            <div class="dash-card-header">
                <h5 class="dash-card-title">
                    <i class="bi bi-calendar-event-fill text-primary me-2"></i>
                    Upcoming Lessons
                </h5>
            </div>

            <div class="dash-card-body">
                <?php foreach ($upcoming as $lesson): ?>
                    <div class="upcoming-item">
                        <div class="upcoming-icon" style="background:<?= $lesson['color'] ?>18;color:<?= $lesson['color'] ?>;">
                            <i class="bi <?= $lesson['icon'] ?>"></i>
                        </div>
                        <div class="upcoming-body">
                            <div class="upcoming-title"><a class="text-decoration-none" href="<?= htmlspecialchars($lesson['url'] ?? (BASE_URL . '/student/my-courses')) ?>"><?= htmlspecialchars($lesson['title']) ?></a></div>
                            <div class="upcoming-course"><?= htmlspecialchars($lesson['course']) ?></div>
                            <div class="upcoming-time">
                                <i class="bi bi-clock me-1"></i><?= $lesson['time'] ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (empty($upcoming)): ?>
                    <div class="text-center py-4 text-muted" style="font-size:.88rem;">
                        <i class="bi bi-calendar2-x fs-2 d-block mb-2 opacity-50"></i>
                        No upcoming lessons
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

</div>

<!-- ═══ RECENT ACTIVITY + QUICK ACTIONS ══════════════════════ -->
<div class="row g-4">

    <!-- Recent Activity -->
    <div class="col-lg-8" data-aos="fade-up">
        <div class="dash-card">

            <div class="dash-card-header">
                <h5 class="dash-card-title">
                    <i class="bi bi-activity text-primary me-2"></i>
                    Recent Activity
                </h5>
            </div>

            <div class="dash-card-body">
                <?php if (empty($activity)): ?>
                    <div class="text-center py-4 text-muted"><i class="bi bi-activity fs-2 d-block mb-2 opacity-50"></i>Your recent learning activity will appear here.</div>
                <?php endif; ?>
                <?php foreach ($activity as $act): ?>
                    <div class="activity-item">
                        <div class="activity-icon" style="background:<?= $act['color'] ?>18;color:<?= $act['color'] ?>;">
                            <i class="bi <?= $act['icon'] ?>"></i>
                        </div>
                        <div class="activity-body">
                            <div class="activity-text"><?= $act['text'] ?></div>
                            <div class="activity-time"><i class="bi bi-clock me-1"></i><?= $act['time'] ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="80">
        <div class="dash-card">

            <div class="dash-card-header">
                <h5 class="dash-card-title">
                    <i class="bi bi-lightning-fill text-warning me-2"></i>
                    Quick Actions
                </h5>
            </div>

            <div class="dash-card-body">
                <?php
                $actions = [
                    ['icon' => 'bi-collection-play-fill', 'color' => '#2563eb', 'label' => 'Browse Courses',   'url' => BASE_URL . '/courses'],
                ['icon' => 'bi-journal-text',         'color' => '#60a5fa', 'label' => 'My Notes',         'url' => BASE_URL . '/student/notes'],
                ['icon' => 'bi-award-fill',           'color' => '#f59e0b', 'label' => 'My Certificates',  'url' => BASE_URL . '/student/certificates'],
                ['icon' => 'bi-heart-fill',           'color' => '#ef4444', 'label' => 'My Wishlist',      'url' => BASE_URL . '/student/wishlist'],
                ['icon' => 'bi-patch-question-fill',  'color' => '#7c3aed', 'label' => 'Take a Quiz',      'url' => BASE_URL . '/student/quizzes'],
                ['icon' => 'bi-download',             'color' => '#10b981', 'label' => 'Downloads',        'url' => BASE_URL . '/student/downloads'],
                ['icon' => 'bi-person-circle',        'color' => '#06b6d4', 'label' => 'Edit Profile',     'url' => BASE_URL . '/student/profile'],
                ];
                foreach ($actions as $action): ?>
                    <a href="<?= $action['url'] ?>" class="quick-action-btn">
                        <div class="quick-action-icon" style="background:<?= $action['color'] ?>15;color:<?= $action['color'] ?>;">
                            <i class="bi <?= $action['icon'] ?>"></i>
                        </div>
                        <span><?= $action['label'] ?></span>
                        <i class="bi bi-chevron-right ms-auto" style="font-size:.75rem;color:#cbd5e1;"></i>
                    </a>
                <?php endforeach; ?>
            </div>

        </div>
    </div>

</div>

<!-- ═══ DASHBOARD CSS ═════════════════════════════════════════ -->
<style>
/* Welcome banner */
.dash-welcome-banner {
    background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 60%, #4f46e5 100%);
    border-radius: 20px;
    padding: 28px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
}
.dash-welcome-heading { font-size: clamp(1.3rem,2.5vw,1.7rem); font-weight: 800; color: #fff; margin: 0 0 6px; font-family: 'Poppins',sans-serif; }
.dash-welcome-sub     { color: rgba(255,255,255,.75); font-size: .92rem; margin: 0; }
.dash-welcome-sub strong { color: #fff; }
.dash-welcome-actions { display: flex; gap: 10px; flex-wrap: wrap; }
.btn-outline-light    { border: 1.5px solid rgba(255,255,255,.35); color: #fff; border-radius: 50px; padding: 10px 20px; font-weight: 600; transition: .25s; }
.btn-outline-light:hover { background: rgba(255,255,255,.12); border-color: rgba(255,255,255,.6); color: #fff; }
.btn-white            { background: rgba(255,255,255,.95); color: #2563eb; border: none; border-radius: 50px; padding: 10px 22px; font-weight: 700; transition: .25s; }
.btn-white:hover      { background: #fff; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.15); color: #1d4ed8; }

/* Stat cards */
.dash-stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 22px 18px;
    box-shadow: 0 4px 18px rgba(0,0,0,.06);
    transition: .28s;
}
.dash-stat-card:hover { transform: translateY(-5px); box-shadow: 0 12px 35px rgba(0,0,0,.1); }
.dash-stat-icon  { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; margin-bottom: 14px; }
.dash-stat-value { font-size: 1.9rem; font-weight: 800; color: #0f172a; font-family: 'Poppins',sans-serif; line-height: 1; }
.dash-stat-label { font-size: .8rem; font-weight: 600; color: #64748b; margin-top: 6px; }
.dash-stat-change{ font-size: .75rem; color: #10b981; margin-top: 3px; font-weight: 500; }

/* Cards */
.dash-card { background: #fff; border-radius: 18px; box-shadow: 0 4px 18px rgba(0,0,0,.06); overflow: hidden; }
.dash-card-header { display: flex; align-items: center; justify-content: space-between; padding: 18px 22px; border-bottom: 1px solid #f1f5f9; }
.dash-card-title  { font-size: .97rem; font-weight: 700; color: #0f172a; margin: 0; display: flex; align-items: center; }
.dash-card-link   { font-size: .82rem; font-weight: 600; color: #2563eb; text-decoration: none; display: flex; align-items: center; }
.dash-card-link:hover { text-decoration: underline; }
.dash-card-body   { padding: 20px 22px; }

/* Course progress items */
.course-progress-item { display: flex; gap: 14px; align-items: flex-start; }
.course-progress-thumb { width: 52px; height: 52px; min-width: 52px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.course-progress-body  { flex: 1; min-width: 0; }
.course-progress-title { font-size: .92rem; font-weight: 700; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.course-progress-cat   { font-size: .75rem; color: #64748b; margin-bottom: 6px; }
.course-progress-pct   { font-size: .88rem; font-weight: 800; flex-shrink: 0; }

/* Upcoming lessons */
.upcoming-item { display: flex; gap: 12px; align-items: flex-start; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
.upcoming-item:last-child { border-bottom: none; }
.upcoming-icon  { width: 40px; height: 40px; min-width: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
.upcoming-title { font-size: .88rem; font-weight: 700; color: #0f172a; line-height: 1.2; }
.upcoming-course{ font-size: .74rem; color: #64748b; }
.upcoming-time  { font-size: .74rem; color: #94a3b8; margin-top: 3px; }

/* Activity feed */
.activity-item { display: flex; gap: 12px; align-items: flex-start; padding: 11px 0; border-bottom: 1px solid #f8fafc; }
.activity-item:last-child { border-bottom: none; }
.activity-icon  { width: 38px; height: 38px; min-width: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: .95rem; flex-shrink: 0; }
.activity-text  { font-size: .87rem; color: #334155; line-height: 1.45; }
.activity-text strong { color: #0f172a; }
.activity-time  { font-size: .75rem; color: #94a3b8; margin-top: 3px; }

/* Quick actions */
.quick-action-btn { display: flex; align-items: center; gap: 12px; padding: 11px 6px; border-radius: 10px; text-decoration: none; color: #334155; transition: .22s; font-size: .88rem; font-weight: 600; border-bottom: 1px solid #f8fafc; }
.quick-action-btn:last-child { border-bottom: none; }
.quick-action-btn:hover { background: #f8fafc; color: #2563eb; padding-left: 12px; }
.quick-action-icon { width: 36px; height: 36px; min-width: 36px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: .95rem; flex-shrink: 0; }

/* Dark mode */
[data-bs-theme="dark"] .dash-stat-card,
[data-bs-theme="dark"] .dash-card { background: #161b22; }
[data-bs-theme="dark"] .dash-stat-value    { color: #f0f6fc; }
[data-bs-theme="dark"] .dash-card-header   { border-bottom-color: #21262d; }
[data-bs-theme="dark"] .dash-card-title    { color: #f0f6fc; }
[data-bs-theme="dark"] .course-progress-title { color: #f0f6fc; }
[data-bs-theme="dark"] .activity-text      { color: #c9d1d9; }
[data-bs-theme="dark"] .activity-text strong { color: #f0f6fc; }
[data-bs-theme="dark"] .upcoming-title     { color: #f0f6fc; }
[data-bs-theme="dark"] .quick-action-btn   { color: #c9d1d9; border-bottom-color: #21262d; }
[data-bs-theme="dark"] .quick-action-btn:hover { background: #21262d; color: #58a6ff; }
[data-bs-theme="dark"] .upcoming-item      { border-bottom-color: #21262d; }
[data-bs-theme="dark"] .activity-item      { border-bottom-color: #161b22; }
</style>
