<?php
$quizzes = $quizzes ?? [];
$passedCount = count(array_filter($quizzes, fn(array $quiz): bool => !empty($quiz['passed'])));
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <h2 class="mb-1">My Quizzes</h2>
        <p class="text-muted mb-0"><?= count($quizzes) ?> quiz<?= count($quizzes) === 1 ? '' : 'zes' ?> · <?= $passedCount ?> passed</p>
    </div>
    <a href="<?= BASE_URL ?>/student/grades" class="btn btn-outline-primary"><i class="bi bi-bar-chart-fill me-1"></i> View Grades</a>
</div>

<?php if (empty($quizzes)): ?>
    <div class="dash-card" data-aos="fade-up">
        <div class="dash-card-body text-center py-5">
            <i class="bi bi-patch-question fs-1 text-muted"></i>
            <h4 class="mt-3">No quizzes available</h4>
            <p class="text-muted">Enroll in a course to access its assessments.</p>
            <a href="<?= BASE_URL ?>/courses" class="btn btn-primary">Browse Courses</a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($quizzes as $quiz):
            $bestScore = isset($quiz['best']['score']) ? (int)$quiz['best']['score'] : null;
            $latestScore = isset($quiz['latest']['score']) ? (int)$quiz['latest']['score'] : null;
            $passed = !empty($quiz['passed']);
            $canAttempt = !empty($quiz['can_attempt']);
            $remaining = $quiz['remaining_attempts'];
        ?>
            <div class="col-lg-6" data-aos="fade-up">
                <article class="dash-card h-100">
                    <div class="dash-card-header align-items-start">
                        <div>
                            <div class="text-primary small fw-semibold mb-1"><?= htmlspecialchars($quiz['course_title'] ?? '') ?></div>
                            <h5 class="dash-card-title mb-0"><?= htmlspecialchars($quiz['title'] ?? 'Course Quiz') ?></h5>
                        </div>
                        <span class="badge <?= $passed ? 'bg-success-subtle text-success' : ($bestScore !== null ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary') ?>">
                            <?= $passed ? 'Passed' : ($bestScore !== null ? 'Not passed' : 'Not attempted') ?>
                        </span>
                    </div>
                    <div class="dash-card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-4">
                                <div class="quiz-metric"><div class="quiz-metric-value"><?= $bestScore !== null ? $bestScore . '%' : '—' ?></div><div class="quiz-metric-label">Best score</div></div>
                            </div>
                            <div class="col-4">
                                <div class="quiz-metric"><div class="quiz-metric-value"><?= (int)($quiz['pass_mark'] ?? 80) ?>%</div><div class="quiz-metric-label">Pass mark</div></div>
                            </div>
                            <div class="col-4">
                                <div class="quiz-metric"><div class="quiz-metric-value"><?= (int)($quiz['attempt_count'] ?? 0) ?></div><div class="quiz-metric-label">Attempts</div></div>
                            </div>
                        </div>

                        <?php if ($latestScore !== null): ?>
                            <div class="small text-muted mb-2">Latest score: <strong><?= $latestScore ?>%</strong></div>
                        <?php endif; ?>
                        <div class="small text-muted mb-3">
                            <?php if ((int)($quiz['max_attempts'] ?? 0) === 0): ?>
                                Unlimited attempts
                            <?php else: ?>
                                <?= (int)$remaining ?> of <?= (int)$quiz['max_attempts'] ?> attempts remaining
                            <?php endif; ?>
                        </div>

                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <div class="text-muted small">Course progress: <?= number_format((float)($quiz['course_progress'] ?? 0), 0) ?>%</div>
                            <?php if ($canAttempt): ?>
                                <a href="<?= BASE_URL ?>/lesson?lesson_id=<?= (int)$quiz['id'] ?>&quiz=1" class="btn btn-sm <?= $passed ? 'btn-outline-primary' : 'btn-primary' ?>">
                                    <?= $passed ? 'Review / Retake' : ($bestScore === null ? 'Take Quiz' : 'Try Again') ?>
                                </a>
                            <?php else: ?>
                                <button type="button" class="btn btn-sm btn-secondary" disabled>No attempts left</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<style>
.quiz-metric { padding:14px 10px; border:1px solid #e2e8f0; border-radius:12px; text-align:center; background:#f8fafc; }
.quiz-metric-value { font-size:1.35rem; font-weight:800; color:#0f172a; }
.quiz-metric-label { color:#64748b; font-size:.75rem; margin-top:2px; }
[data-bs-theme="dark"] .quiz-metric { background:#0d1117;border-color:#30363d; }
[data-bs-theme="dark"] .quiz-metric-value { color:#f0f6fc; }
</style>
