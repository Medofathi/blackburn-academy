<?php

use App\Core\Session;

$certificates = $certificates ?? [];
$eligible_courses = $eligible_courses ?? [];
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <h2 class="mb-1">My Certificates</h2>
        <p class="text-muted mb-0">View, print, and verify your completed-course credentials.</p>
    </div>
    <a href="<?= BASE_URL ?>/certificate/verify" class="btn btn-outline-primary"><i class="bi bi-shield-check me-1"></i> Verify a Certificate</a>
</div>

<?php if (!empty($eligible_courses)): ?>
    <section class="dash-card mb-4" data-aos="fade-up">
        <div class="dash-card-header"><h5 class="dash-card-title"><i class="bi bi-stars text-warning me-2"></i>Certificates Ready to Generate</h5></div>
        <div class="dash-card-body">
            <div class="row g-3">
                <?php foreach ($eligible_courses as $course): ?>
                    <div class="col-lg-6">
                        <div class="border rounded-3 p-3 d-flex align-items-center justify-content-between gap-3 h-100">
                            <div>
                                <div class="fw-bold"><?= htmlspecialchars($course['course_title'] ?? '') ?></div>
                                <div class="text-muted small">Completed <?= !empty($course['completed_at']) ? htmlspecialchars(date('d M Y', strtotime($course['completed_at']))) : 'recently' ?></div>
                            </div>
                            <form action="<?= BASE_URL ?>/student/certificates/issue" method="POST">
                                <input type="hidden" name="_csrf" value="<?= Session::csrf() ?>">
                                <input type="hidden" name="course_id" value="<?= (int)($course['course_id'] ?? 0) ?>">
                                <button type="submit" class="btn btn-warning btn-sm"><i class="bi bi-award-fill me-1"></i> Generate</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (empty($certificates)): ?>
    <div class="dash-card" data-aos="fade-up">
        <div class="dash-card-body">
            <div class="empty-state py-5">
                <div class="empty-state-icon"><i class="bi bi-award"></i></div>
                <h4>No issued certificates yet</h4>
                <p>Complete every required lesson and pass the required quizzes to earn your first certificate.</p>
                <a href="<?= BASE_URL ?>/student/my-courses" class="btn btn-primary">Continue Learning</a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($certificates as $certificate):
            $revoked = !empty($certificate['revoked_at']);
        ?>
            <div class="col-lg-6" data-aos="fade-up">
                <article class="dash-card h-100 certificate-card <?= $revoked ? 'opacity-75' : '' ?>">
                    <div class="dash-card-body p-4">
                        <div class="d-flex align-items-start justify-content-between gap-3 mb-4">
                            <div class="certificate-seal"><i class="bi bi-award-fill"></i></div>
                            <span class="badge <?= $revoked ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' ?>"><?= $revoked ? 'Revoked' : 'Valid' ?></span>
                        </div>
                        <div class="text-muted small text-uppercase fw-semibold mb-1">Certificate of Completion</div>
                        <h4 class="mb-2"><?= htmlspecialchars($certificate['course_title'] ?? '') ?></h4>
                        <div class="text-muted small mb-3">Issued to <strong><?= htmlspecialchars($certificate['student_name'] ?? '') ?></strong></div>

                        <div class="row g-2 small mb-4">
                            <div class="col-7"><span class="text-muted">Certificate No.</span><div class="fw-semibold text-break"><?= htmlspecialchars($certificate['certificate_no'] ?? '') ?></div></div>
                            <div class="col-5"><span class="text-muted">Issued</span><div class="fw-semibold"><?= htmlspecialchars(date('d M Y', strtotime($certificate['issued_at']))) ?></div></div>
                            <?php if ($certificate['final_score'] !== null): ?><div class="col-12 mt-2"><span class="text-muted">Average best quiz score</span><div class="fw-semibold"><?= number_format((float)$certificate['final_score'], 1) ?>%</div></div><?php endif; ?>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= BASE_URL ?>/certificate?id=<?= (int)$certificate['id'] ?>" class="btn btn-primary btn-sm" target="_blank"><i class="bi bi-printer me-1"></i> View & Print</a>
                            <a href="<?= BASE_URL ?>/certificate/verify?code=<?= urlencode((string)$certificate['verification_code']) ?>" class="btn btn-outline-primary btn-sm" target="_blank"><i class="bi bi-shield-check me-1"></i> Verify</a>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<style>
.certificate-card { border-top:4px solid #d4a017; }
.certificate-seal { width:58px;height:58px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#fbbf24,#d97706);color:#fff;font-size:1.7rem;box-shadow:0 8px 24px rgba(217,119,6,.25); }
</style>
