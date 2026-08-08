<?php

use App\Core\Session;

$certificates = $certificates ?? [];
$validCount = count(array_filter($certificates, fn(array $certificate): bool => empty($certificate['revoked_at'])));
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" data-aos="fade-down">
    <div>
        <h2 class="adm-page-title">Certificate Management</h2>
        <p class="adm-page-sub"><?= count($certificates) ?> issued · <?= $validCount ?> valid</p>
    </div>
    <a href="<?= BASE_URL ?>/certificate/verify" class="adm-btn-primary" target="_blank"><i class="bi bi-shield-check me-2"></i>Public Verification</a>
</div>

<div class="adm-card mb-4" data-aos="fade-up">
    <div class="adm-card-body" style="padding:14px 18px;">
        <div class="row g-3">
            <div class="col-md-7"><div class="adm-search-wrap"><i class="bi bi-search adm-search-icon"></i><input type="text" id="certificateSearch" class="adm-search-input" placeholder="Search by student, course, certificate number, or email…"></div></div>
            <div class="col-md-3"><select id="certificateStatus" class="adm-select"><option value="">All statuses</option><option value="valid">Valid</option><option value="revoked">Revoked</option></select></div>
        </div>
    </div>
</div>

<div class="adm-card" data-aos="fade-up" data-aos-delay="60">
    <div class="adm-card-body p-0">
        <?php if (empty($certificates)): ?>
            <div class="text-center py-5" style="color:#8b949e;"><i class="bi bi-award fs-1 d-block mb-2 opacity-50"></i><p>No certificates have been issued.</p></div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="adm-table" id="certificatesTable">
                    <thead><tr><th>Certificate</th><th>Learner</th><th>Course</th><th>Issued</th><th>Score</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($certificates as $certificate):
                        $revoked = !empty($certificate['revoked_at']);
                    ?>
                        <tr data-status="<?= $revoked ? 'revoked' : 'valid' ?>">
                            <td><div style="font-weight:700;color:#f0f6fc;"><?= htmlspecialchars($certificate['certificate_no'] ?? '') ?></div><div style="font-size:.72rem;color:#8b949e;"><?= htmlspecialchars($certificate['verification_code'] ?? '') ?></div></td>
                            <td><div style="font-weight:600;color:#f0f6fc;"><?= htmlspecialchars($certificate['student_name'] ?? '') ?></div><div style="font-size:.75rem;color:#8b949e;"><?= htmlspecialchars($certificate['student_email'] ?? '') ?></div></td>
                            <td style="color:#c9d1d9;"><?= htmlspecialchars($certificate['course_title'] ?? '') ?></td>
                            <td style="color:#8b949e;"><?= !empty($certificate['issued_at']) ? htmlspecialchars(date('d M Y', strtotime($certificate['issued_at']))) : '—' ?></td>
                            <td style="font-weight:700;color:#93c5fd;"><?= $certificate['final_score'] !== null ? number_format((float)$certificate['final_score'], 1) . '%' : '—' ?></td>
                            <td><span class="adm-badge <?= $revoked ? 'adm-badge-suspended' : 'adm-badge-active' ?>"><?= $revoked ? 'Revoked' : 'Valid' ?></span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a class="adm-icon-btn adm-icon-btn--blue" href="<?= BASE_URL ?>/certificate?id=<?= (int)$certificate['id'] ?>" target="_blank" title="View certificate"><i class="bi bi-printer-fill"></i></a>
                                    <a class="adm-icon-btn" href="<?= BASE_URL ?>/certificate/verify?code=<?= urlencode((string)$certificate['verification_code']) ?>" target="_blank" title="Verify"><i class="bi bi-shield-check"></i></a>
                                    <form method="POST" action="<?= BASE_URL ?>/admin/certificates/<?= $revoked ? 'restore' : 'revoke' ?>" class="d-inline">
                                        <input type="hidden" name="_csrf" value="<?= Session::csrf() ?>">
                                        <input type="hidden" name="certificate_id" value="<?= (int)$certificate['id'] ?>">
                                        <button class="adm-icon-btn <?= $revoked ? '' : 'adm-icon-btn--red' ?>" type="submit" title="<?= $revoked ? 'Restore' : 'Revoke' ?>" onclick="return confirm('<?= $revoked ? 'Restore this certificate?' : 'Revoke this certificate? The public verification page will show it as revoked.' ?>')"><i class="bi <?= $revoked ? 'bi-arrow-counterclockwise' : 'bi-slash-circle' ?>"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
(function(){
    const search = document.getElementById('certificateSearch');
    const status = document.getElementById('certificateStatus');
    const rows = Array.from(document.querySelectorAll('#certificatesTable tbody tr'));
    function filterRows(){
        const query = (search?.value || '').toLowerCase();
        const state = status?.value || '';
        rows.forEach(row => {
            const matchesText = row.textContent.toLowerCase().includes(query);
            const matchesState = !state || row.dataset.status === state;
            row.style.display = matchesText && matchesState ? '' : 'none';
        });
    }
    search?.addEventListener('input', filterRows);
    status?.addEventListener('change', filterRows);
})();
</script>
