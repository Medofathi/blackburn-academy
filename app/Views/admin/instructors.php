<?php $instructors = $instructors ?? []; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" data-aos="fade-down">
    <div>
        <h2 class="adm-page-title">Instructors</h2>
        <p class="adm-page-sub"><?= count($instructors) ?> instructors registered</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/users" class="adm-btn-primary"><i class="bi bi-person-plus-fill me-2"></i>Add Instructor</a>
</div>

<div class="row g-4" data-aos="fade-up">
<?php if(empty($instructors)): ?>
    <div class="col-12"><div class="adm-card"><div class="text-center py-5" style="color:#8b949e;"><i class="bi bi-person-video3 fs-1 d-block mb-2 opacity-50"></i>No instructors yet</div></div></div>
<?php else: ?>
    <?php foreach($instructors as $i=>$inst): ?>
    <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="<?= ($i%3)*60 ?>">
        <div class="adm-card">
            <div class="adm-card-body" style="padding:24px;text-align:center;">
                <div class="adm-instructor-avatar mx-auto mb-3"><?= strtoupper(substr($inst['first_name']??'I',0,1)) ?></div>
                <h5 style="color:#f0f6fc;font-weight:700;margin-bottom:3px;"><?= htmlspecialchars(($inst['first_name']??'').' '.($inst['last_name']??'')) ?></h5>
                <p style="color:#8b949e;font-size:.82rem;margin-bottom:12px;"><?= htmlspecialchars($inst['email']??'') ?></p>
                <span class="adm-badge adm-badge-<?= $inst['status']??'active' ?>"><?= ucfirst($inst['status']??'active') ?></span>
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <button type="button" class="adm-icon-btn adm-icon-btn--blue" title="Edit" data-bs-toggle="modal" data-bs-target="#editInstructorModal" onclick="loadInstructorEdit(<?= (int) $inst['id'] ?>, '<?= htmlspecialchars($inst['first_name'] ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars($inst['last_name'] ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars($inst['email'] ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars($inst['status'] ?? 'active', ENT_QUOTES) ?>')"><i class="bi bi-pencil-fill"></i></button>
                    <form method="POST" action="<?= BASE_URL ?>/admin/users/delete" onsubmit="return confirm('Move this instructor to recycle bin?')" style="display:inline;">
                        <input type="hidden" name="id" value="<?= (int) $inst['id'] ?>">
                        <button type="submit" class="adm-icon-btn adm-icon-btn--red" title="Delete"><i class="bi bi-trash3-fill"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>
<style>
.adm-instructor-avatar{width:68px;height:68px;border-radius:50%;background:rgba(52,211,153,.15);color:#34d399;display:flex;align-items:center;justify-content:center;font-size:1.6rem;font-weight:800;}
.adm-card{background:#0d1117;border:1.5px solid #30363d;border-radius:12px;overflow:hidden;transition:.2s;}
.adm-card:hover{border-color:#3b82f6;}
.adm-badge{display:inline-block;padding:4px 10px;border-radius:50px;font-size:.72rem;font-weight:600;}
.adm-badge-active{background:rgba(16,185,129,.15);color:#10b981;}
.adm-badge-inactive{background:rgba(156,163,175,.15);color:#d1d5db;}
.adm-badge-banned{background:rgba(248,113,113,.15);color:#f87171;}
.adm-icon-btn{width:30px;height:30px;border:none;border-radius:7px;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.8rem;transition:.2s;}
.adm-icon-btn--blue{background:rgba(59,130,246,.15);color:#3b82f6;}
.adm-icon-btn--blue:hover{background:rgba(59,130,246,.3);}
.adm-icon-btn--red{background:rgba(248,113,113,.15);color:#f87171;}
.adm-icon-btn--red:hover{background:rgba(248,113,113,.3);}
.adm-page-title{font-family:'Poppins',sans-serif;font-size:1.5rem;font-weight:800;color:#f0f6fc;margin:0 0 2px;}
.adm-page-sub{color:#8b949e;font-size:.85rem;margin:0;}
.adm-btn-primary{background:#3b82f6;color:#fff;border:none;border-radius:9px;padding:9px 20px;font-weight:700;font-size:.88rem;cursor:pointer;transition:.22s;display:inline-flex;align-items:center;}
.adm-btn-primary:hover{background:#2563eb;transform:translateY(-2px);}
.adm-label{display:block;font-size:.8rem;font-weight:600;color:#c9d1d9;margin-bottom:6px;}
.adm-input{width:100%;background:#0d1117;border:1.5px solid #30363d;border-radius:10px;color:#f0f6fc;font-size:.88rem;padding:10px 14px;outline:none;transition:.25s;}
.adm-input:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.15);}
.adm-select-modal{appearance:none;}
</style>

<!-- Edit Instructor Modal -->
<div class="modal fade" id="editInstructorModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#161b22;border:1px solid #30363d;border-radius:18px;">
            <div class="modal-header" style="border-bottom:1px solid #30363d;">
                <h5 class="modal-title" style="color:#f0f6fc;font-weight:700;"><i class="bi bi-pencil-fill me-2" style="color:#3b82f6;"></i>Edit Instructor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASE_URL ?>/admin/users/update" method="POST">
                <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
                <input type="hidden" name="id" id="editInstructorId" value="">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-6"><label class="adm-label">First Name</label><input type="text" id="editInstructorFirstName" name="first_name" class="adm-input" required></div>
                        <div class="col-6"><label class="adm-label">Last Name</label><input type="text" id="editInstructorLastName" name="last_name" class="adm-input" required></div>
                        <div class="col-12"><label class="adm-label">Email Address</label><input type="email" id="editInstructorEmail" name="email" class="adm-input" required></div>
                        <input type="hidden" name="role_id" value="2">
                        <div class="col-12"><label class="adm-label">Status</label>
                            <select id="editInstructorStatus" name="status" class="adm-input adm-select-modal" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="banned">Banned</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #30363d;">
                    <button type="button" class="btn btn-sm" style="color:#8b949e;background:rgba(255,255,255,.05);border-radius:8px;" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="adm-btn-primary btn-sm">Update Instructor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function loadInstructorEdit(userId, firstName, lastName, email, status) {
    document.getElementById('editInstructorId').value = userId;
    document.getElementById('editInstructorFirstName').value = firstName;
    document.getElementById('editInstructorLastName').value = lastName;
    document.getElementById('editInstructorEmail').value = email;
    document.getElementById('editInstructorStatus').value = status;
}
</script>
