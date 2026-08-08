<?php $users = $users ?? []; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" data-aos="fade-down">
    <div>
        <h2 class="adm-page-title">All Users</h2>
        <p class="adm-page-sub"><?= count($users) ?> total users registered</p>
    </div>
    <button class="adm-btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="bi bi-person-plus-fill me-2"></i>Add User
    </button>
</div>

<!-- Search + Filter bar -->
<div class="adm-card mb-4" data-aos="fade-up">
    <div class="adm-card-body" style="padding:16px 20px;">
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <div class="adm-search-wrap">
                    <i class="bi bi-search adm-search-icon"></i>
                    <input type="text" id="userSearch" class="adm-search-input" placeholder="Search by name, email or username…">
                </div>
            </div>
            <div class="col-md-2">
                <select id="roleFilter" class="adm-select">
                    <option value="">All Roles</option>
                    <option value="1">Administrators</option>
                    <option value="2">Instructors</option>
                    <option value="3">Students</option>
                </select>
            </div>
            <div class="col-md-2">
                <select id="statusFilter" class="adm-select">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="blocked">Blocked</option>
                </select>
            </div>
            <div class="col-md-2">
                <select id="2faFilter" class="adm-select">
                    <option value="">All 2FA</option>
                    <option value="1">Enabled</option>
                    <option value="0">Disabled</option>
                </select>
            </div>
            <div class="col-md-2">
                <a href="<?= BASE_URL ?>/admin/recycle-bin" class="btn btn-sm btn-outline-secondary w-100">
                    <i class="bi bi-trash3 me-1"></i> Recycle Bin
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="adm-card" data-aos="fade-up" data-aos-delay="60">
    <div class="adm-card-body p-0">
        <?php if(empty($users)): ?>
        <div class="text-center py-5" style="color:#8b949e;">
            <i class="bi bi-people fs-1 d-block mb-2 opacity-50"></i>No users found
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="adm-table" id="usersTable">
                <thead><tr><th>User</th><th>Email</th><th>Role</th><th>Status</th><th>Timezone</th><th>Language</th><th>2FA</th><th>Failed Attempts</th><th>Actions</th></tr></thead>
                <tbody>
                <?php
                $roleLabels = [1=>'Admin',2=>'Instructor',3=>'Student'];
                $roleColors = [1=>'#f87171',2=>'#34d399',3=>'#93c5fd'];
                $languageLabels = ['en'=>'English','ar'=>'العربية','sw'=>'Kiswahili'];
                foreach($users as $u):
                    $roleId = (int)($u['role_id']??3);
                    $twoFa = (int)($u['two_factor_enabled']??0);
                    $failedAttempts = (int)($u['failed_login_attempts']??0);
                    $timezone = $u['timezone']??'UTC';
                    $language = $u['preferred_language']??'en';
                ?>
                <tr data-role="<?= $roleId ?>" data-status="<?= htmlspecialchars($u['status']??'') ?>" data-2fa="<?= $twoFa ?>">
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="adm-avatar" style="background:<?= $roleColors[$roleId]??'#3b82f6' ?>22;color:<?= $roleColors[$roleId]??'#3b82f6' ?>;">
                                <?= strtoupper(substr($u['first_name']??'U',0,1)) ?>
                            </div>
                            <span style="font-weight:600;color:#f0f6fc;"><?= htmlspecialchars(($u['first_name']??'').' '.($u['last_name']??'')) ?></span>
                        </div>
                    </td>
                    <td style="color:#8b949e;font-size:.83rem;"><?= htmlspecialchars($u['email']??'') ?></td>
                    <td><span class="adm-role-pill" style="background:<?= $roleColors[$roleId]??'#3b82f6' ?>18;color:<?= $roleColors[$roleId]??'#3b82f6' ?>;"><?= $roleLabels[$roleId]??'User' ?></span></td>
                    <td><span class="adm-badge adm-badge-<?= $u['status']??'active' ?>"><?= ucfirst($u['status']??'active') ?></span></td>
                    <td style="color:#8b949e;font-size:.82rem;" title="<?= htmlspecialchars($timezone) ?>">
                        <?= strlen($timezone) > 15 ? substr($timezone, 0, 12) . '…' : $timezone ?>
                    </td>
                    <td style="color:#8b949e;font-size:.82rem;">
                        <span style="background:rgba(59,130,246,.15);color:#3b82f6;padding:3px 8px;border-radius:4px;display:inline-block;">
                            <?= $languageLabels[$language]??$language ?>
                        </span>
                    </td>
                    <td>
                        <span style="color:<?= $twoFa ? '#10b981' : '#f59e0b' ?>;font-weight:600;font-size:.82rem;">
                            <?= $twoFa ? '✓' : '○' ?>
                        </span>
                    </td>
                    <td style="color:<?= $failedAttempts >= 3 ? '#f59e0b' : '#8b949e' ?>;font-size:.82rem;font-weight:600;">
                        <?= $failedAttempts ?>/5
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <button type="button" class="adm-icon-btn adm-icon-btn--blue" title="Edit" data-bs-toggle="modal" data-bs-target="#editUserModal" onclick="loadUserEdit(<?= (int) $u['id'] ?>, '<?= htmlspecialchars($u['first_name'] ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars($u['last_name'] ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars($u['email'] ?? '', ENT_QUOTES) ?>', <?= (int) $u['role_id'] ?>, '<?= htmlspecialchars($u['status'] ?? 'active', ENT_QUOTES) ?>')"><i class="bi bi-pencil-fill"></i></button>
                            <form method="POST" action="<?= BASE_URL ?>/admin/users/delete" onsubmit="return confirm('Move this user to recycle bin?')" style="display:inline;">
                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                <button type="submit" class="adm-icon-btn adm-icon-btn--red" title="Delete"><i class="bi bi-trash3-fill"></i></button>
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

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#161b22;border:1px solid #30363d;border-radius:18px;">
            <div class="modal-header" style="border-bottom:1px solid #30363d;">
                <h5 class="modal-title" style="color:#f0f6fc;font-weight:700;"><i class="bi bi-person-plus-fill me-2" style="color:#3b82f6;"></i>Add New User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASE_URL ?>/admin/users" method="POST">
                <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-6"><label class="adm-label">First Name</label><input type="text" name="first_name" class="adm-input" required placeholder="John"></div>
                        <div class="col-6"><label class="adm-label">Last Name</label><input type="text" name="last_name" class="adm-input" required placeholder="Smith"></div>
                        <div class="col-12"><label class="adm-label">Email Address</label><input type="email" name="email" class="adm-input" required placeholder="john@example.com"></div>
                        <div class="col-6"><label class="adm-label">Password</label><input type="password" name="password" class="adm-input" required placeholder="Min 8 characters"></div>
                        <div class="col-6"><label class="adm-label">Role</label>
                            <select name="role_id" class="adm-input adm-select-modal">
                                <option value="3">Student</option>
                                <option value="2">Instructor</option>
                                <option value="1">Administrator</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #30363d;">
                    <button type="button" class="btn btn-sm" style="color:#8b949e;background:rgba(255,255,255,.05);border-radius:8px;" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="adm-btn-primary btn-sm">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#161b22;border:1px solid #30363d;border-radius:18px;">
            <div class="modal-header" style="border-bottom:1px solid #30363d;">
                <h5 class="modal-title" style="color:#f0f6fc;font-weight:700;"><i class="bi bi-pencil-fill me-2" style="color:#3b82f6;"></i>Edit User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editUserForm" action="<?= BASE_URL ?>/admin/users/update" method="POST">
                <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
                <input type="hidden" name="id" id="editUserId" value="">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-6"><label class="adm-label">First Name</label><input type="text" id="editFirstName" name="first_name" class="adm-input" required></div>
                        <div class="col-6"><label class="adm-label">Last Name</label><input type="text" id="editLastName" name="last_name" class="adm-input" required></div>
                        <div class="col-12"><label class="adm-label">Email Address</label><input type="email" id="editEmail" name="email" class="adm-input" required></div>
                        <div class="col-6"><label class="adm-label">Role</label>
                            <select id="editRoleId" name="role_id" class="adm-input adm-select-modal" required>
                                <option value="3">Student</option>
                                <option value="2">Instructor</option>
                                <option value="1">Administrator</option>
                            </select>
                        </div>
                        <div class="col-6"><label class="adm-label">Status</label>
                            <select id="editStatus" name="status" class="adm-input adm-select-modal" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="banned">Banned</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #30363d;">
                    <button type="button" class="btn btn-sm" style="color:#8b949e;background:rgba(255,255,255,.05);border-radius:8px;" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="adm-btn-primary btn-sm">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.adm-page-title{font-family:'Poppins',sans-serif;font-size:1.5rem;font-weight:800;color:#f0f6fc;margin:0 0 2px;}
.adm-page-sub{color:#8b949e;font-size:.85rem;margin:0;}
.adm-btn-primary{background:#3b82f6;color:#fff;border:none;border-radius:9px;padding:9px 20px;font-weight:700;font-size:.88rem;cursor:pointer;transition:.22s;display:inline-flex;align-items:center;}
.adm-btn-primary:hover{background:#2563eb;transform:translateY(-2px);}
.adm-search-wrap{position:relative;display:flex;align-items:center;background:#0d1117;border:1.5px solid #30363d;border-radius:10px;overflow:hidden;transition:.25s;}
.adm-search-wrap:focus-within{border-color:#3b82f6;}
.adm-search-icon{padding:0 12px;color:#8b949e;font-size:.9rem;flex-shrink:0;}
.adm-search-input{flex:1;border:none;outline:none;background:transparent;color:#f0f6fc;font-size:.88rem;padding:10px 12px 10px 0;}
.adm-search-input::placeholder{color:#8b949e;}
.adm-select{width:100%;background:#0d1117;border:1.5px solid #30363d;border-radius:10px;color:#c9d1d9;font-size:.88rem;padding:9px 14px;outline:none;}
.adm-select:focus{border-color:#3b82f6;}
.adm-role-pill{padding:3px 10px;border-radius:50px;font-size:.72rem;font-weight:700;}
.adm-icon-btn{width:30px;height:30px;border:none;border-radius:7px;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.8rem;transition:.2s;}
.adm-icon-btn--blue{background:rgba(59,130,246,.15);color:#3b82f6;}
.adm-icon-btn--blue:hover{background:rgba(59,130,246,.3);}
.adm-icon-btn--red{background:rgba(248,113,113,.15);color:#f87171;}
.adm-icon-btn--red:hover{background:rgba(248,113,113,.3);}
.adm-label{display:block;font-size:.8rem;font-weight:600;color:#c9d1d9;margin-bottom:6px;}
.adm-input{width:100%;background:#0d1117;border:1.5px solid #30363d;border-radius:10px;color:#f0f6fc;font-size:.88rem;padding:10px 14px;outline:none;transition:.25s;}
.adm-input:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.15);}
.adm-select-modal{appearance:none;}
</style>
<script>
/* Load user data into edit modal */
function loadUserEdit(userId, firstName, lastName, email, roleId, status) {
    document.getElementById('editUserId').value = userId;
    document.getElementById('editFirstName').value = firstName;
    document.getElementById('editLastName').value = lastName;
    document.getElementById('editEmail').value = email;
    document.getElementById('editRoleId').value = roleId;
    document.getElementById('editStatus').value = status;
}

/* Live search + filter */
const rows=document.querySelectorAll('#usersTable tbody tr');
function filterTable(){
    const q=document.getElementById('userSearch').value.toLowerCase();
    const role=document.getElementById('roleFilter').value;
    const status=document.getElementById('statusFilter').value;
    rows.forEach(r=>{
        const text=r.textContent.toLowerCase();
        const rRole=r.dataset.role;
        const rStatus=r.dataset.status;
        r.style.display=(!q||text.includes(q))&&(!role||rRole===role)&&(!status||rStatus===status)?'':'none';
    });
}
document.getElementById('userSearch')?.addEventListener('input',filterTable);
document.getElementById('roleFilter')?.addEventListener('change',filterTable);
document.getElementById('statusFilter')?.addEventListener('change',filterTable);
</script>
