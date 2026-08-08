<?php
$grades = $grades ?? [];
$courseCount = count($grades);
$gradedCourses = array_filter($grades, fn(array $item): bool => !empty($item['quizzes']));
$overallAverage = $gradedCourses
    ? array_sum(array_map(fn(array $item): float => (float)$item['average_best_score'], $gradedCourses)) / count($gradedCourses)
    : 0;
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <h2 class="mb-1">My Grades</h2>
        <p class="text-muted mb-0">Best quiz results across your enrolled courses</p>
    </div>
    <a href="<?= BASE_URL ?>/student/quizzes" class="btn btn-primary"><i class="bi bi-patch-question-fill me-1"></i> My Quizzes</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-4"><div class="dash-card h-100"><div class="dash-card-body"><div class="text-muted small">Enrolled courses</div><div class="display-6 fw-bold"><?= $courseCount ?></div></div></div></div>
    <div class="col-sm-6 col-lg-4"><div class="dash-card h-100"><div class="dash-card-body"><div class="text-muted small">Courses with quizzes</div><div class="display-6 fw-bold text-primary"><?= count($gradedCourses) ?></div></div></div></div>
    <div class="col-sm-6 col-lg-4"><div class="dash-card h-100"><div class="dash-card-body"><div class="text-muted small">Average best score</div><div class="display-6 fw-bold text-success"><?= number_format($overallAverage, 0) ?>%</div></div></div></div>
</div>

<?php if (empty($grades)): ?>
    <div class="dash-card"><div class="dash-card-body text-center py-5"><i class="bi bi-bar-chart fs-1 text-muted"></i><h4 class="mt-3">No grades yet</h4><p class="text-muted">Enroll in a course and take a quiz to start building your grade history.</p><a href="<?= BASE_URL ?>/courses" class="btn btn-primary">Browse Courses</a></div></div>
<?php else: ?>
    <div class="d-flex flex-column gap-4">
        <?php foreach ($grades as $item):
            $course = $item['course'];
            $quizzes = $item['quizzes'];
            $average = (float)$item['average_best_score'];
        ?>
            <section class="dash-card" data-aos="fade-up">
                <div class="dash-card-header align-items-start">
                    <div><h5 class="dash-card-title mb-1"><?= htmlspecialchars($course['title'] ?? '') ?></h5><div class="text-muted small">Course progress: <?= number_format((float)($course['progress'] ?? 0), 0) ?>%</div></div>
                    <div class="text-end"><div class="fw-bold fs-4 <?= $average >= 80 ? 'text-success' : 'text-primary' ?>"><?= number_format($average, 0) ?>%</div><div class="text-muted small">Average best</div></div>
                </div>
                <div class="dash-card-body p-0">
                    <?php if (empty($quizzes)): ?>
                        <div class="text-center text-muted py-4">This course has no published quizzes.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead><tr><th class="ps-4">Quiz</th><th>Best</th><th>Latest</th><th>Attempts</th><th>Status</th><th class="pe-4 text-end">Action</th></tr></thead>
                                <tbody>
                                <?php foreach ($quizzes as $quiz):
                                    $best = isset($quiz['best']['score']) ? (int)$quiz['best']['score'] : null;
                                    $latest = isset($quiz['latest']['score']) ? (int)$quiz['latest']['score'] : null;
                                    $passed = !empty($quiz['passed']);
                                ?>
                                    <tr>
                                        <td class="ps-4"><div class="fw-semibold"><?= htmlspecialchars($quiz['title'] ?? 'Course Quiz') ?></div><div class="text-muted small">Pass mark: <?= (int)($quiz['pass_mark'] ?? 80) ?>%</div></td>
                                        <td><?= $best !== null ? $best . '%' : '—' ?></td>
                                        <td><?= $latest !== null ? $latest . '%' : '—' ?></td>
                                        <td><?= (int)($quiz['attempt_count'] ?? 0) ?></td>
                                        <td><span class="badge <?= $passed ? 'bg-success-subtle text-success' : ($best !== null ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary') ?>"><?= $passed ? 'Passed' : ($best !== null ? 'Not passed' : 'Not attempted') ?></span></td>
                                        <td class="pe-4 text-end"><a href="<?= BASE_URL ?>/lesson?lesson_id=<?= (int)$quiz['id'] ?>&quiz=1" class="btn btn-sm btn-outline-primary"><?= $best !== null ? 'Review' : 'Take Quiz' ?></a></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
