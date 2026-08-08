<?php
$certificate = $certificate ?? [];
$revoked = !empty($certificate['revoked_at']);
$verificationUrl = BASE_URL . '/certificate/verify?code=' . urlencode((string)($certificate['verification_code'] ?? ''));
?>

<main class="certificate-page <?= $revoked ? 'is-revoked' : '' ?>">
    <?php if ($revoked): ?><div class="revoked-watermark">REVOKED</div><?php endif; ?>
    <div class="certificate-border certificate-border-outer"></div>
    <div class="certificate-border certificate-border-inner"></div>

    <header class="certificate-header">
        <div class="academy-mark"><i class="bi bi-mortarboard-fill"></i></div>
        <div class="academy-name">Blackburn Business Academy</div>
        <div class="academy-subtitle">Professional Business Education</div>
    </header>

    <section class="certificate-content">
        <div class="certificate-kicker">Certificate of Completion</div>
        <h1>This certifies that</h1>
        <div class="recipient-name"><?= htmlspecialchars($certificate['student_name'] ?? '') ?></div>
        <p class="completion-copy">has successfully completed all required learning activities and assessments for</p>
        <h2 class="course-title"><?= htmlspecialchars($certificate['course_title'] ?? '') ?></h2>

        <div class="achievement-row">
            <div><span>Completion Date</span><strong><?= !empty($certificate['issued_at']) ? htmlspecialchars(date('d F Y', strtotime($certificate['issued_at']))) : '—' ?></strong></div>
            <?php if ($certificate['final_score'] !== null): ?><div><span>Average Best Quiz Score</span><strong><?= number_format((float)$certificate['final_score'], 1) ?>%</strong></div><?php endif; ?>
            <div><span>Credential Status</span><strong class="<?= $revoked ? 'status-revoked' : 'status-valid' ?>"><?= $revoked ? 'Revoked' : 'Valid' ?></strong></div>
        </div>
    </section>

    <footer class="certificate-footer">
        <div class="signature-block">
            <div class="signature-line">Academic Director</div>
            <div class="signature-label">Blackburn Business Academy</div>
        </div>
        <div class="seal"><i class="bi bi-award-fill"></i><span>BBA</span></div>
        <div class="credential-block">
            <div><strong>Certificate No.</strong> <?= htmlspecialchars($certificate['certificate_no'] ?? '') ?></div>
            <div><strong>Verification Code</strong> <?= htmlspecialchars($certificate['verification_code'] ?? '') ?></div>
            <div class="verification-url"><?= htmlspecialchars($verificationUrl) ?></div>
        </div>
    </footer>
</main>

<style>
.certificate-page{position:relative;max-width:1080px;min-height:690px;margin:0 auto;background:#fff;padding:72px 88px 54px;overflow:hidden;box-shadow:0 18px 55px rgba(15,23,42,.16);display:flex;flex-direction:column}.certificate-border{position:absolute;pointer-events:none}.certificate-border-outer{inset:18px;border:4px solid #173d70}.certificate-border-inner{inset:29px;border:1px solid #d5a62e}.certificate-header{text-align:center}.academy-mark{width:54px;height:54px;margin:0 auto 8px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#173d70;color:#fff;font-size:1.45rem}.academy-name{font:700 27px 'Cormorant Garamond',serif;color:#173d70;letter-spacing:.04em}.academy-subtitle{font-size:10px;letter-spacing:.24em;text-transform:uppercase;color:#8a6b20;margin-top:3px}.certificate-content{text-align:center;flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:25px 0}.certificate-kicker{font:600 19px 'Cormorant Garamond',serif;color:#b28725;text-transform:uppercase;letter-spacing:.17em}.certificate-content h1{font:500 25px 'Cormorant Garamond',serif;margin:14px 0 5px;color:#475569}.recipient-name{font:700 51px 'Cormorant Garamond',serif;color:#122d52;line-height:1.05;border-bottom:1px solid #d5a62e;padding:0 30px 8px;min-width:60%}.completion-copy{color:#64748b;font-size:14px;margin:18px 0 7px}.course-title{font:700 34px 'Cormorant Garamond',serif;color:#173d70;margin:0;max-width:820px}.achievement-row{display:flex;justify-content:center;gap:55px;margin-top:29px}.achievement-row div{min-width:145px}.achievement-row span{display:block;font-size:9px;text-transform:uppercase;letter-spacing:.12em;color:#94a3b8;margin-bottom:4px}.achievement-row strong{font-size:13px;color:#334155}.status-valid{color:#15803d!important}.status-revoked{color:#b91c1c!important}.certificate-footer{display:grid;grid-template-columns:1fr 100px 1.4fr;align-items:end;gap:25px}.signature-line{border-top:1px solid #334155;padding-top:5px;font:600 16px 'Cormorant Garamond',serif;max-width:230px}.signature-label{font-size:9px;text-transform:uppercase;letter-spacing:.1em;color:#94a3b8;margin-top:3px}.seal{justify-self:center;width:78px;height:78px;border:3px double #d5a62e;border-radius:50%;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#b28725;font-weight:700}.seal i{font-size:23px}.seal span{font-size:10px;letter-spacing:.12em}.credential-block{text-align:right;font-size:9px;color:#64748b;line-height:1.65;word-break:break-word}.verification-url{font-size:8px;color:#94a3b8}.revoked-watermark{position:absolute;z-index:5;left:50%;top:48%;transform:translate(-50%,-50%) rotate(-18deg);font:800 110px Inter,sans-serif;color:rgba(185,28,28,.16);letter-spacing:.08em;border:10px solid rgba(185,28,28,.13);padding:0 25px}.is-revoked .certificate-content,.is-revoked .certificate-footer{filter:grayscale(.35)}@media(max-width:800px){.certificate-page{min-height:650px;padding:62px 48px}.recipient-name{font-size:39px}.course-title{font-size:28px}.achievement-row{gap:20px;flex-wrap:wrap}.certificate-footer{grid-template-columns:1fr}.seal{display:none}.credential-block{text-align:left}}@media print{.certificate-page{width:100%;max-width:none;min-height:185mm;height:185mm;box-shadow:none;margin:0;padding:17mm 23mm 12mm}.certificate-border-outer{inset:4mm}.certificate-border-inner{inset:7mm}.recipient-name{font-size:15mm}.course-title{font-size:9mm}.revoked-watermark{font-size:28mm}}
</style>
