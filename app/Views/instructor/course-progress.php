<?php
$course = $course ?? [];
$students = $students ?? [];
$quizLessons = $quiz_lessons ?? [];
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <a class="text-decoration-none small" href="<?= BASE_URL ?>/instructor/courses">
            <i class="bi bi-arrow-left me-1"></i> Back to courses
        </a>
        <h2 class="mt-2 mb-1">Course Progress</h2>
        <p class="text-muted mb-0"><?= htmlspecialchars($course['title'] ?? '') ?></p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/instructor/curriculum?course=<?= (int)($course['id'] ?? 0) ?>">
            <i class="bi bi-list-ul me-1"></i> Curriculum
        </a>
        <a class="btn btn-primary" href="<?= BASE_URL ?>/course?slug=<?= urlencode((string)($course['slug'] ?? '')) ?>">
            <i class="bi bi-box-arrow-up-right me-1"></i> View Course
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="ins-card h-100"><div class="ins-card-body">
            <div class="text-muted small">Enrolled learners</div>
            <div class="display-6 fw-bold"><?= count($students) ?></div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ins-card h-100"><div class="ins-card-body">
            <div class="text-muted small">Completed</div>
            <div class="display-6 fw-bold text-success"><?= count(array_filter($students, fn($student) => ($student['enrollment_status'] ?? '') === 'completed')) ?></div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ins-card h-100"><div class="ins-card-body">
            <div class="text-muted small">Course quizzes</div>
            <div class="display-6 fw-bold text-primary"><?= count($quizLessons) ?></div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ins-card h-100"><div class="ins-card-body">
            <div class="text-muted small">Certificates issued</div>
            <div class="display-6 fw-bold text-warning"><?= count(array_filter($students, fn($student) => !empty($student['certificate_id']))) ?></div>
        </div></div>
    </div>
</div>

<div class="ins-card">
    <div class="ins-card-header">
        <h5 class="ins-card-title mb-0"><i class="bi bi-people-fill me-2"></i>Learner Results</h5>
    </div>
    <div class="ins-card-body p-0">
        <?php if (empty($students)): ?>
            <div class="text-center py-5 px-3">
                <i class="bi bi-person-x fs-1 text-muted"></i>
                <h4 class="mt-3">No learners enrolled</h4>
                <p class="text-muted mb-0">Progress will appear here after learners enroll.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Learner</th>
                            <th style="min-width:210px;">Progress</th>
                            <th>Quiz results</th>
                            <th>Last activity</th>
                            <th class="pe-4">Certificate</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($students as $student):
                        $state = $student['progress_state'] ?? null;
                        $percentage = $state ? (float)$state['percentage'] : (float)($student['progress'] ?? 0);
                        $completed = $state ? (int)$state['completed_lessons'] : 0;
                        $total = $state ? (int)$state['total_lessons'] : 0;
                    ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-semibold"><?= htmlspecialchars(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($student['email'] ?? '') ?></div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span><?= number_format($percentage, 0) ?>%</span>
                                    <span class="text-muted"><?= $completed ?>/<?= $total ?> lessons</span>
                                </div>
                                <div class="progress" style="height:8px;">
                                    <div class="progress-bar <?= $percentage >= 100 ? 'bg-success' : '' ?>" role="progressbar" style="width:<?= max(0, min(100, $percentage)) ?>%"></div>
                                </div>
                                <span class="badge mt-2 <?= ($student['enrollment_status'] ?? '') === 'completed' ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' ?>">
                                    <?= ($student['enrollment_status'] ?? '') === 'completed' ? 'Completed' : 'Active' ?>
                                </span>
                            </td>
                            <td>
                                <?php if (empty($student['quiz_summaries'])): ?>
                                    <span class="text-muted small">No quizzes</span>
                                <?php else: ?>
                                    <div class="d-flex flex-column gap-1">
                                        <?php foreach ($student['quiz_summaries'] as $quizItem):
                                            $summary = $quizItem['summary'];
                                            $bestScore = isset($summary['best']['score']) ? (int)$summary['best']['score'] : null;
                                        ?>
                                            <div class="small">
                                                <span class="fw-semibold"><?= htmlspecialchars($quizItem['quiz']['title'] ?? 'Quiz') ?>:</span>
                                                <?php if ($bestScore === null): ?>
                                                    <span class="badge bg-secondary-subtle text-secondary">Not attempted</span>
                                                <?php else: ?>
                                                    <span class="badge <?= !empty($summary['passed']) ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                                                        <?= $bestScore ?>% · <?= (int)$summary['attempt_count'] ?> attempt<?= (int)$summary['attempt_count'] === 1 ? '' : 's' ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="small">
                                    <?= !empty($student['last_activity_at']) ? htmlspecialchars(date('d M Y, H:i', strtotime($student['last_activity_at']))) : 'No activity yet' ?>
                                </span>
                            </td>
                            <td class="pe-4">
                                <?php if (!empty($student['certificate_id'])): ?>
                                    <span class="badge <?= empty($student['certificate_revoked_at']) ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                                        <?= empty($student['certificate_revoked_at']) ? 'Issued' : 'Revoked' ?>
                                    </span>
                                    <?php if (!empty($student['certificate_no'])): ?>
                                        <div class="text-muted small mt-1"><?= htmlspecialchars($student['certificate_no']) ?></div>
                                    <?php endif; ?>
                                <?php elseif (($student['enrollment_status'] ?? '') === 'completed' && !empty($course['certificate_enabled'])): ?>
                                    <span class="badge bg-warning-subtle text-warning">Eligible</span>
                                <?php else: ?>
                                    <span class="text-muted small">Not yet eligible</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
