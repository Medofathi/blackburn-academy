<?php
$certificate = $certificate ?? null;
$code = trim((string)($code ?? ''));
$searched = !empty($searched);
$revoked = $certificate && !empty($certificate['revoked_at']);
?>

<section class="verify-hero py-5">
    <div class="container py-4">
        <div class="mx-auto text-center" style="max-width:760px;">
            <div class="verify-icon mx-auto mb-3"><i class="bi bi-shield-check"></i></div>
            <h1 class="fw-bold mb-3">Verify a Certificate</h1>
            <p class="text-muted mb-4">Enter the 32-character verification code printed on a Blackburn Business Academy certificate.</p>
            <form method="GET" action="<?= BASE_URL ?>/certificate/verify" class="verify-form d-flex gap-2 mx-auto">
                <input type="text" name="code" value="<?= htmlspecialchars($code) ?>" class="form-control form-control-lg" maxlength="32" pattern="[A-Fa-f0-9]{32}" placeholder="Enter verification code" required>
                <button class="btn btn-primary px-4" type="submit">Verify</button>
            </form>
        </div>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <div class="mx-auto" style="max-width:800px;">
            <?php if ($searched && !$certificate): ?>
                <div class="verification-result invalid-result text-center p-5">
                    <i class="bi bi-x-circle-fill"></i>
                    <h3 class="mt-3">Certificate Not Found</h3>
                    <p class="text-muted mb-0">The code is invalid or does not match a certificate in our records. Check the characters and try again.</p>
                </div>
            <?php elseif ($certificate): ?>
                <div class="verification-result <?= $revoked ? 'revoked-result' : 'valid-result' ?> p-4 p-md-5">
                    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
                        <div>
                            <div class="status-icon"><i class="bi <?= $revoked ? 'bi-exclamation-octagon-fill' : 'bi-patch-check-fill' ?>"></i></div>
                            <h2 class="mt-3 mb-1"><?= $revoked ? 'Certificate Revoked' : 'Certificate Valid' ?></h2>
                            <p class="text-muted mb-0"><?= $revoked ? 'This credential was issued but is no longer valid.' : 'This credential is authentic and active.' ?></p>
                        </div>
                        <span class="badge fs-6 <?= $revoked ? 'bg-danger' : 'bg-success' ?>"><?= $revoked ? 'REVOKED' : 'VERIFIED' ?></span>
                    </div>

                    <div class="row g-4 credential-details">
                        <div class="col-md-6"><span>Student</span><strong><?= htmlspecialchars($certificate['student_name'] ?? '') ?></strong></div>
                        <div class="col-md-6"><span>Course</span><strong><?= htmlspecialchars($certificate['course_title'] ?? '') ?></strong></div>
                        <div class="col-md-6"><span>Certificate Number</span><strong><?= htmlspecialchars($certificate['certificate_no'] ?? '') ?></strong></div>
                        <div class="col-md-6"><span>Issue Date</span><strong><?= !empty($certificate['issued_at']) ? htmlspecialchars(date('d F Y', strtotime($certificate['issued_at']))) : '—' ?></strong></div>
                        <?php if ($certificate['final_score'] !== null): ?><div class="col-md-6"><span>Average Best Quiz Score</span><strong><?= number_format((float)$certificate['final_score'], 1) ?>%</strong></div><?php endif; ?>
                        <?php if (!empty($certificate['instructor_name'])): ?><div class="col-md-6"><span>Instructor</span><strong><?= htmlspecialchars($certificate['instructor_name']) ?></strong></div><?php endif; ?>
                        <?php if ($revoked): ?><div class="col-12"><span>Revoked On</span><strong class="text-danger"><?= htmlspecialchars(date('d F Y', strtotime($certificate['revoked_at']))) ?></strong></div><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
.verify-hero{background:linear-gradient(180deg,#eff6ff 0%,#fff 100%)}.verify-icon{width:72px;height:72px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#dbeafe;color:#1d4ed8;font-size:2rem}.verify-form{max-width:650px}.verification-result{border-radius:18px;background:#fff;box-shadow:0 14px 45px rgba(15,23,42,.08);border:1px solid #e2e8f0}.invalid-result i{font-size:3.2rem;color:#dc2626}.valid-result{border-top:5px solid #16a34a}.revoked-result{border-top:5px solid #dc2626}.status-icon{font-size:3rem;color:#16a34a;line-height:1}.revoked-result .status-icon{color:#dc2626}.credential-details span{display:block;color:#64748b;font-size:.75rem;text-transform:uppercase;letter-spacing:.07em;margin-bottom:4px}.credential-details strong{display:block;color:#1e293b;word-break:break-word}
</style>
