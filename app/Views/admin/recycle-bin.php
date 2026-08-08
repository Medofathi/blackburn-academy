<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Admin Recycle Bin
 * ---------------------------------------------------------------
 */

use App\Core\Session;

$users = $users ?? [];
$successMsg = Session::flash('success');
$errorMsg   = Session::flash('error');
?>

<!-- ── Flash Messages ─────────────────────────────────────────– -->
<?php if ($successMsg): ?>
    <div class="alert-custom alert-success-custom mb-4" role="alert">
        <i class="bi bi-check-circle-fill alert-icon"></i>
        <span><?= htmlspecialchars($successMsg) ?></span>
    </div>
<?php endif; ?>
<?php if ($errorMsg): ?>
    <div class="alert-custom alert-error-custom mb-4" role="alert">
        <i class="bi bi-x-circle-fill alert-icon"></i>
        <span><?= htmlspecialchars($errorMsg) ?></span>
    </div>
<?php endif; ?>

<!-- ── Page Header ────────────────────────────────────────────– -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" data-aos="fade-down">
    <div>
        <h2 class="adm-page-title">
            <i class="bi bi-trash3-fill me-2" style="color:#f87171;"></i>Recycle Bin
        </h2>
        <p class="adm-page-sub"><?= count($users) ?> deleted users</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/users" class="adm-btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Users
    </a>
</div>

<!-- ── Info Alert ─────────────────────────────────────────────– -->
<div class="adm-card mb-4" style="background:rgba(168,85,247,.1);border:1px solid #a855f7;border-radius:12px;padding:16px 20px;" data-aos="fade-up">
    <div style="display:flex;align-items:flex-start;gap:12px;color:#f0f6fc;font-size:.88rem;">
        <i class="bi bi-info-circle-fill" style="color:#a855f7;flex-shrink:0;margin-top:2px;"></i>
        <div>
            <strong style="color:#f0f6fc;">Soft Deleted Users</strong><br>
            These users have been moved to the recycle bin. You can restore them or permanently delete them. 
            Permanently deleted users cannot be recovered.
        </div>
    </div>
</div>

<!-- ── Users Table ────────────────────────────────────────────– -->
<div class="adm-card" data-aos="fade-up" data-aos-delay="60">
    <div class="adm-card-body p-0">
        <?php if (empty($users)): ?>
            <div class="text-center py-5" style="color:#8b949e;">
                <i class="bi bi-trash3 fs-1 d-block mb-2 opacity-50"></i>
                <p>Recycle bin is empty</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Deleted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $roleLabels = [1=>'Admin',2=>'Instructor',3=>'Student'];
                        $roleColors = [1=>'#f87171',2=>'#34d399',3=>'#93c5fd'];
                        foreach ($users as $u):
                            $roleId = (int)($u['role_id']??3);
                            $deletedAt = isset($u['deleted_at']) ? date('M d, Y H:i', strtotime($u['deleted_at'])) : 'Unknown';
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="adm-avatar" style="background:<?= $roleColors[$roleId]??'#3b82f6' ?>22;color:<?= $roleColors[$roleId]??'#3b82f6' ?>;">
                                        <?= strtoupper(substr($u['first_name']??'U',0,1)) ?>
                                    </div>
                                    <span style="font-weight:600;color:#f0f6fc;">
                                        <?= htmlspecialchars(($u['first_name']??'').' '.($u['last_name']??'')) ?>
                                    </span>
                                </div>
                            </td>
                            <td style="color:#8b949e;font-size:.83rem;">
                                <?= htmlspecialchars($u['email']??'') ?>
                            </td>
                            <td>
                                <span class="adm-role-pill" style="background:<?= $roleColors[$roleId]??'#3b82f6' ?>18;color:<?= $roleColors[$roleId]??'#3b82f6' ?>;">
                                    <?= $roleLabels[$roleId]??'User' ?>
                                </span>
                            </td>
                            <td style="color:#8b949e;font-size:.82rem;">
                                <?= $deletedAt ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <!-- Restore Button -->
                                    <form method="POST" action="<?= BASE_URL ?>/admin/recycle-bin/restore" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                        <button type="submit" class="adm-icon-btn adm-icon-btn--green" title="Restore user">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                        </button>
                                    </form>

                                    <!-- Delete Button -->
                                    <button type="button" class="adm-icon-btn adm-icon-btn--red" title="Permanently delete user"
                                            data-bs-toggle="modal" data-bs-target="#deletePermanentlyModal"
                                            onclick="setDeleteUserId(<?= (int) $u['id'] ?>, '<?= htmlspecialchars($u['first_name']??'User') ?>')">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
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

<!-- ── Permanent Delete Confirmation Modal ────────────────────– -->
<div class="modal fade" id="deletePermanentlyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#161b22;border:1px solid #30363d;border-radius:18px;">
            <div class="modal-header" style="border-bottom:1px solid #30363d;">
                <h5 class="modal-title" style="color:#f0f6fc;font-weight:700;">
                    <i class="bi bi-exclamation-triangle-fill me-2" style="color:#f87171;"></i>Permanently Delete User?
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= BASE_URL ?>/admin/recycle-bin/permanently-delete" id="deletePermanentlyForm">
                <div class="modal-body" style="color:#8b949e;font-size:.9rem;">
                    <p>You are about to <strong style="color:#f87171;">permanently delete</strong> the user:</p>
                    <p id="userNameDisplay" style="color:#f0f6fc;font-weight:700;margin:16px 0;"></p>
                    <p style="margin-bottom:16px;">This action <strong>cannot be undone</strong>. All associated data will be permanently removed.</p>
                    <label style="display:block;margin-bottom:8px;color:#f0f6fc;font-weight:500;">
                        Type <strong>PERMANENTLY DELETE</strong> to confirm:
                    </label>
                    <input type="text" name="confirm" class="form-control" placeholder="Type to confirm"
                           style="background:#0d1117;border:1px solid #30363d;color:#f0f6fc;border-radius:8px;padding:8px 12px;">
                    <input type="hidden" name="id" id="deleteUserId">
                </div>
                <div class="modal-footer" style="border-top:1px solid #30363d;padding:16px 20px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Permanently Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ── JavaScript ────────────────────────────────────────────– -->
<script>
function setDeleteUserId(userId, userName) {
    document.getElementById('deleteUserId').value = userId;
    document.getElementById('userNameDisplay').textContent = userName;
    document.querySelector('[name="confirm"]').value = '';
}
</script>

<!-- ── Styles ────────────────────────────────────────────────– -->
<style>
.adm-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #21262d;
    color: #f0f6fc;
    border: 1px solid #30363d;
    border-radius: 8px;
    padding: 8px 16px;
    font-size: .9rem;
    font-weight: 500;
    cursor: pointer;
    transition: .22s;
    text-decoration: none;
}
.adm-btn-secondary:hover {
    background: #30363d;
    border-color: #444c56;
    color: #f0f6fc;
}

.adm-icon-btn--green {
    color: #34d399;
}
.adm-icon-btn--green:hover {
    background: rgba(52,211,153,.15);
}
</style>
