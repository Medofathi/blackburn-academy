<?php $user = $user ?? ['first_name' => '', 'last_name' => '', 'email' => '', 'role_id' => 1]; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" data-aos="fade-down">
    <div>
        <h2 class="adm-page-title">Admin Profile</h2>
        <p class="adm-page-sub">Update your account information and contact details.</p>
    </div>
</div>

<div class="adm-card" data-aos="fade-up">
    <div class="adm-card-body">
        <form action="<?= BASE_URL ?>/admin/profile" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="adm-label">First Name</label>
                    <input type="text" name="first_name" class="adm-input" value="<?= htmlspecialchars($user['first_name'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="adm-label">Last Name</label>
                    <input type="text" name="last_name" class="adm-input" value="<?= htmlspecialchars($user['last_name'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="adm-label">Email Address</label>
                    <input type="email" name="email" class="adm-input" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="adm-label">Role</label>
                    <input type="text" class="adm-input" value="<?= htmlspecialchars(((int)($user['role_id'] ?? 3) === 1 ? 'Administrator' : ((int)($user['role_id'] ?? 3) === 2 ? 'Instructor' : 'Student'))) ?>" disabled>
                </div>
                <div class="col-12">
                    <button type="submit" class="adm-btn-primary"><i class="bi bi-save-fill me-2"></i>Save Profile</button>
                </div>
            </div>
        </form>
    </div>
</div>
