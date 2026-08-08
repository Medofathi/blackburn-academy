<?php
$courses = $courses ?? [];
?>

<div class="dash-card" data-aos="fade-up">
    <div class="dash-card-header">
        <div>
            <h5 class="dash-card-title"><i class="bi bi-collection-play-fill text-primary me-2"></i>My Courses</h5>
            <div class="text-muted small mt-1"><?= count($courses) ?> enrolled course<?= count($courses) === 1 ? '' : 's' ?></div>
        </div>
        <a href="<?= BASE_URL ?>/courses" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Enrol in a New Course
        </a>
    </div>
    <div class="dash-card-body">
        <?php if (empty($courses)): ?>
            <div class="empty-state py-5">
                <div class="empty-state-icon"><i class="bi bi-collection-play"></i></div>
                <h4>No courses yet</h4>
                <p>Start learning by enrolling in your first course.</p>
                <a href="<?= BASE_URL ?>/courses" class="btn btn-primary">Browse Courses</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($courses as $course):
                    $progress = max(0, min(100, (float)($course['progress'] ?? 0)));
                    $complete = !empty($course['is_complete']);
                    $certificateIssued = !empty($course['certificate_id']) && empty($course['certificate_revoked_at']);
                ?>
                    <div class="col-md-6 col-xl-4">
                        <article class="course-card h-100 d-flex flex-column">
                            <?php if (!empty($course['thumbnail'])): ?>
                                <div class="course-card-placeholder p-0" style="height:150px;overflow:hidden;">
                                    <img src="<?= BASE_URL ?>/public/assets/uploads/courses/<?= htmlspecialchars($course['thumbnail']) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
                                </div>
                            <?php else: ?>
                                <div class="course-card-placeholder" style="background:<?= htmlspecialchars($course['color']) ?>18;">
                                    <i class="bi <?= htmlspecialchars($course['icon']) ?>" style="color:<?= htmlspecialchars($course['color']) ?>;font-size:2.5rem;"></i>
                                </div>
                            <?php endif; ?>

                            <div class="course-card-body flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                    <span class="course-cat-badge"><?= htmlspecialchars($course['category'] ?? 'Business') ?></span>
                                    <span class="badge <?= $complete ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' ?>">
                                        <?= $complete ? 'Completed' : 'In progress' ?>
                                    </span>
                                </div>
                                <h3 class="course-title"><?= htmlspecialchars($course['title'] ?? '') ?></h3>
                                <?php if (!empty($course['subtitle'])): ?>
                                    <p class="text-muted small mb-3"><?= htmlspecialchars($course['subtitle']) ?></p>
                                <?php endif; ?>

                                <div class="mt-3">
                                    <div class="progress-label">
                                        <span>Progress</span>
                                        <span class="pct"><?= number_format($progress, 0) ?>%</span>
                                    </div>
                                    <div class="progress-custom">
                                        <div class="progress-fill" style="width:<?= $progress ?>%;background:<?= htmlspecialchars($course['color']) ?>;"></div>
                                    </div>
                                    <div class="text-muted mt-2" style="font-size:.8rem;">
                                        <?= (int)($course['done'] ?? 0) ?> / <?= (int)($course['lessons'] ?? 0) ?> required lessons completed
                                    </div>
                                </div>

                                <?php if (!empty($course['next_lesson'])): ?>
                                    <div class="next-lesson mt-3 p-2 rounded-3" style="background:#f8fafc;">
                                        <div class="text-muted" style="font-size:.72rem;text-transform:uppercase;font-weight:700;">Next lesson</div>
                                        <div class="fw-semibold small"><?= htmlspecialchars($course['next_lesson']['title'] ?? '') ?></div>
                                    </div>
                                <?php endif; ?>

                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <?php if ($certificateIssued): ?>
                                        <span class="badge bg-warning-subtle text-warning"><i class="bi bi-award-fill me-1"></i>Certificate issued</span>
                                    <?php elseif ($complete && !empty($course['certificate_enabled'])): ?>
                                        <span class="badge bg-warning-subtle text-warning"><i class="bi bi-award me-1"></i>Certificate available</span>
                                    <?php endif; ?>
                                    <?php if (!empty($course['last_activity_at'])): ?>
                                        <span class="text-muted small"><i class="bi bi-clock me-1"></i><?= htmlspecialchars(date('d M Y', strtotime($course['last_activity_at']))) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <footer class="course-footer">
                                <span class="text-muted small"><?= (int)($course['lessons'] ?? 0) ?> lessons</span>
                                <a href="<?= htmlspecialchars($course['url'] ?? (BASE_URL . '/courses')) ?>" class="btn btn-sm <?= $complete ? 'btn-outline-primary' : 'btn-primary' ?>">
                                    <?= $complete ? 'Review Course' : 'Continue Learning' ?>
                                </a>
                            </footer>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.next-lesson { border:1px solid #e2e8f0; }
[data-bs-theme="dark"] .dash-card { background:#161b22; }
[data-bs-theme="dark"] .dash-card-title { color:#f0f6fc; }
[data-bs-theme="dark"] .dash-card-header { border-bottom-color:#21262d; }
[data-bs-theme="dark"] .next-lesson { background:#0d1117 !important;border-color:#30363d; }
</style>
