<?php $students = $students ?? []; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" data-aos="fade-down">
    <div>
        <h2 class="adm-page-title">Students</h2>
        <p class="adm-page-sub"><?= count($students) ?> students enrolled</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/users" class="adm-btn-primary"><i class="bi bi-person-plus-fill me-2"></i>Add Student</a>
</div>

<div class="adm-card mb-4" data-aos="fade-up">
    <div class="adm-card-body" style="padding:16px 20px;">
        <div class="adm-search-wrap" style="max-width:400px;">
            <i class="bi bi-search adm-search-icon"></i>
            <input type="text" id="studentSearch" class="adm-search-input" placeholder="Search students…">
        </div>
    </div>
</div>

<div class="adm-card" data-aos="fade-up" data-aos-delay="60">
    <div class="adm-card-body p-0">
        <?php if(empty($students)): ?>
        <div class="text-center py-5" style="color:#8b949e;"><i class="bi bi-mortarboard fs-1 d-block mb-2 opacity-50"></i>No students yet</div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="adm-table" id="studentsTable">
                <thead><tr><th>Student</th><th>Email</th><th>Phone</th><th>Country</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach($students as $s): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="adm-avatar" style="background:rgba(59,130,246,.15);color:#93c5fd;"><?= strtoupper(substr($s['first_name']??'S',0,1)) ?></div>
                            <div>
                                <div style="font-weight:600;color:#f0f6fc;"><?= htmlspecialchars(($s['first_name']??'').' '.($s['last_name']??'')) ?></div>
                                <div style="font-size:.74rem;color:#8b949e;"><?= htmlspecialchars($s['username']??'') ?></div>
                            </div>
                        </div>
                    </td>
                    <td style="color:#8b949e;font-size:.83rem;"><?= htmlspecialchars($s['email']??'') ?></td>
                    <td style="color:#8b949e;font-size:.83rem;"><?= htmlspecialchars($s['phone']??'—') ?></td>
                    <td style="color:#8b949e;font-size:.83rem;"><?= htmlspecialchars($s['country']??'—') ?></td>
                    <td><span class="adm-badge adm-badge-<?= $s['status']??'active' ?>"><?= ucfirst($s['status']??'active') ?></span></td>
                    <td style="color:#8b949e;font-size:.82rem;"><?= date('M d, Y',strtotime($s['created_at']??'now')) ?></td>
                    <td><div class="d-flex gap-1">
                        <button type="button" class="adm-icon-btn adm-icon-btn--blue" title="Edit" data-bs-toggle="modal" data-bs-target="#editStudentModal" onclick="loadStudentEdit(<?= (int) $s['id'] ?>, '<?= htmlspecialchars($s['first_name'] ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars($s['last_name'] ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars($s['email'] ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars($s['status'] ?? 'active', ENT_QUOTES) ?>')"><i class="bi bi-pencil-fill"></i></button>
                        <form method="POST" action="<?= BASE_URL ?>/admin/users/delete" onsubmit="return confirm('Move this student to recycle bin?')" style="display:inline;">
                            <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                            <button type="submit" class="adm-icon-btn adm-icon-btn--red" title="Delete"><i class="bi bi-trash3-fill"></i></button>
                        </form>
                    </div></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
<script>
function loadStudentEdit(userId, firstName, lastName, email, status) {
    document.getElementById('editStudentId').value = userId;
    document.getElementById('editStudentFirstName').value = firstName;
    document.getElementById('editStudentLastName').value = lastName;
    document.getElementById('editStudentEmail').value = email;
    document.getElementById('editStudentStatus').value = status;
}

document.getElementById('studentSearch')?.addEventListener('input',function(){
    const q=this.value.toLowerCase();
    document.querySelectorAll('#studentsTable tbody tr').forEach(r=>{r.style.display=r.textContent.toLowerCase().includes(q)?'':'none';});
});
</script>

<!-- Edit Student Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#161b22;border:1px solid #30363d;border-radius:18px;">
            <div class="modal-header" style="border-bottom:1px solid #30363d;">
                <h5 class="modal-title" style="color:#f0f6fc;font-weight:700;"><i class="bi bi-pencil-fill me-2" style="color:#3b82f6;"></i>Edit Student</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASE_URL ?>/admin/users/update" method="POST">
                <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
                <input type="hidden" name="id" id="editStudentId" value="">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-6"><label class="adm-label">First Name</label><input type="text" id="editStudentFirstName" name="first_name" class="adm-input" required></div>
                        <div class="col-6"><label class="adm-label">Last Name</label><input type="text" id="editStudentLastName" name="last_name" class="adm-input" required></div>
                        <div class="col-12"><label class="adm-label">Email Address</label><input type="email" id="editStudentEmail" name="email" class="adm-input" required></div>
                        <input type="hidden" name="role_id" value="3">
                        <div class="col-12"><label class="adm-label">Status</label>
                            <select id="editStudentStatus" name="status" class="adm-input adm-select-modal" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="banned">Banned</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #30363d;">
                    <button type="button" class="btn btn-sm" style="color:#8b949e;background:rgba(255,255,255,.05);border-radius:8px;" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="adm-btn-primary btn-sm">Update Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.adm-page-title{font-family:'Poppins',sans-serif;font-size:1.5rem;font-weight:800;color:#f0f6fc;margin:0 0 2px;}
.adm-page-sub{color:#8b949e;font-size:.85rem;margin:0;}
.adm-card{background:#0d1117;border:1.5px solid #30363d;border-radius:12px;overflow:hidden;transition:.2s;}
.adm-card:hover{border-color:#3b82f6;}
.adm-card-body{padding:20px;}
.adm-avatar{width:40px;height:40px;border-radius:50%;background:rgba(59,130,246,.15);color:#93c5fd;display:flex;align-items:center;justify-content:center;font-size:.9rem;font-weight:700;flex-shrink:0;}
.adm-badge{display:inline-block;padding:4px 10px;border-radius:50px;font-size:.72rem;font-weight:600;}
.adm-badge-active{background:rgba(16,185,129,.15);color:#10b981;}
.adm-badge-inactive{background:rgba(156,163,175,.15);color:#d1d5db;}
.adm-badge-banned{background:rgba(248,113,113,.15);color:#f87171;}
.adm-search-wrap{position:relative;display:flex;align-items:center;background:#0d1117;border:1.5px solid #30363d;border-radius:10px;overflow:hidden;transition:.25s;}
.adm-search-wrap:focus-within{border-color:#3b82f6;}
.adm-search-icon{padding:0 12px;color:#8b949e;font-size:.9rem;flex-shrink:0;}
.adm-search-input{flex:1;border:none;outline:none;background:transparent;color:#f0f6fc;font-size:.88rem;padding:10px 12px 10px 0;}
.adm-search-input::placeholder{color:#8b949e;}
.adm-table{width:100%;border-collapse:collapse;color:#f0f6fc;font-size:.85rem;}
.adm-table thead{background:#161b22;border-bottom:1.5px solid #30363d;}
.adm-table th{padding:12px 16px;text-align:left;font-weight:600;color:#c9d1d9;}
.adm-table tbody tr{border-bottom:1px solid #30363d;transition:.15s;}
.adm-table tbody tr:hover{background:rgba(59,130,246,.05);}
.adm-table td{padding:12px 16px;}
.adm-icon-btn{width:30px;height:30px;border:none;border-radius:7px;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.8rem;transition:.2s;}
.adm-icon-btn--blue{background:rgba(59,130,246,.15);color:#3b82f6;}
.adm-icon-btn--blue:hover{background:rgba(59,130,246,.3);}
.adm-icon-btn--red{background:rgba(248,113,113,.15);color:#f87171;}
.adm-icon-btn--red:hover{background:rgba(248,113,113,.3);}
.adm-btn-primary{background:#3b82f6;color:#fff;border:none;border-radius:9px;padding:9px 20px;font-weight:700;font-size:.88rem;cursor:pointer;transition:.22s;display:inline-flex;align-items:center;}
.adm-btn-primary:hover{background:#2563eb;transform:translateY(-2px);}
.adm-label{display:block;font-size:.8rem;font-weight:600;color:#c9d1d9;margin-bottom:6px;}
.adm-input{width:100%;background:#0d1117;border:1.5px solid #30363d;border-radius:10px;color:#f0f6fc;font-size:.88rem;padding:10px 14px;outline:none;transition:.25s;}
.adm-input:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.15);}
.adm-select-modal{appearance:none;}
</style>
