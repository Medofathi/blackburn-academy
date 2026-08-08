<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Student Profile
 * ---------------------------------------------------------------
 */

use App\Core\Auth;
use App\Core\Session;

$user      = $user ?? Auth::user();
$firstName = $user['first_name'] ?? '';
$lastName  = $user['last_name']  ?? '';
$email     = $user['email']      ?? '';
$fullName  = trim($firstName . ' ' . $lastName);
$initial   = strtoupper(substr($fullName, 0, 1));

$successMsg = Session::flash('success');
$errorMsg   = Session::flash('error');
?>

<!-- ── Flash ───────────────────────────────────────────────── -->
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

<!-- ── Page header ─────────────────────────────────────────── -->
<div class="mb-4" data-aos="fade-down">
    <h2 class="fw-bold mb-1" style="font-family:'Poppins',sans-serif;color:#0f172a;">My Profile</h2>
    <p class="text-muted mb-0" style="font-size:.9rem;">Manage your personal information and account details.</p>
</div>

<div class="row g-4">

    <!-- ── Left: Avatar card ─────────────────────────────── -->
    <div class="col-lg-4" data-aos="fade-right">

        <div class="dash-card text-center p-4 mb-4">
            <!-- Avatar -->
            <div class="profile-avatar-wrap mx-auto mb-3">
                <div class="profile-avatar">
                    <?= $initial ?>
                </div>
                <button class="profile-avatar-change" title="Change photo">
                    <i class="bi bi-camera-fill"></i>
                </button>
            </div>
            <h4 class="fw-bold mb-1" style="color:#0f172a;"><?= htmlspecialchars($fullName) ?></h4>
            <div class="text-muted mb-3" style="font-size:.85rem;"><?= htmlspecialchars($email) ?></div>
            <span class="badge-pill badge-primary">Student</span>
        </div>

        <!-- Stats summary -->
        <div class="dash-card p-0 overflow-hidden">
            <?php
            $summary = [
                ['icon' => 'bi-collection-play-fill', 'color' => '#2563eb', 'label' => 'Enrolled Courses',  'value' => 4],
                ['icon' => 'bi-award-fill',            'color' => '#f59e0b', 'label' => 'Certificates',      'value' => 1],
                ['icon' => 'bi-clock-history',         'color' => '#10b981', 'label' => 'Hours Studied',     'value' => '28h'],
                ['icon' => 'bi-calendar-check-fill',   'color' => '#7c3aed', 'label' => 'Member Since',      'value' => date('M Y')],
            ];
            foreach ($summary as $s): ?>
                <div class="profile-summary-row">
                    <div class="profile-summary-icon"
                         style="background:<?= $s['color'] ?>18;color:<?= $s['color'] ?>;">
                        <i class="bi <?= $s['icon'] ?>"></i>
                    </div>
                    <span class="profile-summary-label"><?= $s['label'] ?></span>
                    <span class="profile-summary-value"><?= $s['value'] ?></span>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

    <!-- ── Right: Edit form ──────────────────────────────── -->
    <div class="col-lg-8" data-aos="fade-left">

        <div class="dash-card">

            <div class="dash-card-header">
                <h5 class="dash-card-title">
                    <i class="bi bi-person-fill text-primary me-2"></i>
                    Personal Information
                </h5>
            </div>

            <div class="dash-card-body">
                <form action="<?= BASE_URL ?>/student/profile" method="POST" novalidate>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="profile-label">First Name</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-person profile-input-icon"></i>
                                <input type="text" name="first_name"
                                       class="profile-input"
                                       value="<?= htmlspecialchars($firstName) ?>"
                                       placeholder="First name" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="profile-label">Last Name</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-person profile-input-icon"></i>
                                <input type="text" name="last_name"
                                       class="profile-input"
                                       value="<?= htmlspecialchars($lastName) ?>"
                                       placeholder="Last name" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="profile-label">Email Address</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-envelope profile-input-icon"></i>
                                <input type="email" name="email"
                                       class="profile-input"
                                       value="<?= htmlspecialchars($email) ?>"
                                       placeholder="Email" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="profile-label">Phone Number</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-telephone profile-input-icon"></i>
                                <input type="tel" name="phone"
                                       class="profile-input"
                                       placeholder="+61 000 000 000">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="profile-label">Country</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-globe2 profile-input-icon"></i>
                                <select name="country" class="profile-input profile-select">
                                    <option value="">Select Country</option>
                                    <?php foreach (['Australia','New Zealand','United Kingdom','United States','Canada','Kenya','Uganda','South Africa','UAE','India','Philippines','Other'] as $c): ?>
                                        <option><?= $c ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="profile-label">Job Title</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-briefcase profile-input-icon"></i>
                                <input type="text" name="job_title"
                                       class="profile-input"
                                       placeholder="e.g. Accountant, Manager">
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="profile-label">Bio / About Me</label>
                            <textarea name="bio"
                                      class="profile-input"
                                      rows="4"
                                      placeholder="Tell us a little about yourself..."
                                      style="resize:vertical;"></textarea>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="bi bi-check-circle-fill me-2"></i> Save Changes
                            </button>
                        </div>

                    </div>

                </form>
            </div>

        </div>

        <!-- Change Password -->
        <div class="dash-card mt-4">

            <div class="dash-card-header">
                <h5 class="dash-card-title">
                    <i class="bi bi-lock-fill text-warning me-2"></i>
                    Change Password
                </h5>
            </div>

            <div class="dash-card-body">
                <form action="<?= BASE_URL ?>/student/profile" method="POST" novalidate>

                    <div class="row g-4">

                        <div class="col-md-4">
                            <label class="profile-label">Current Password</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-lock profile-input-icon"></i>
                                <input type="password" name="current_password"
                                       class="profile-input"
                                       placeholder="Current password">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="profile-label">New Password</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-lock-fill profile-input-icon"></i>
                                <input type="password" name="new_password"
                                       class="profile-input"
                                       placeholder="New password">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="profile-label">Confirm Password</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-lock-fill profile-input-icon"></i>
                                <input type="password" name="confirm_password"
                                       class="profile-input"
                                       placeholder="Confirm password">
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-outline-primary px-5">
                                <i class="bi bi-key-fill me-2"></i> Update Password
                            </button>
                        </div>

                    </div>

                </form>
            </div>

        </div>

    </div>

</div>

<!-- ── CSS ─────────────────────────────────────────────────── -->
<style>
.profile-avatar-wrap { position: relative; width: 90px; height: 90px; }
.profile-avatar {
    width: 90px; height: 90px; border-radius: 50%;
    background: linear-gradient(135deg, #2563eb, #4f46e5);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 2.2rem; font-weight: 800;
    font-family: 'Poppins', sans-serif;
}
.profile-avatar-change {
    position: absolute; bottom: 0; right: 0;
    width: 28px; height: 28px; border-radius: 50%;
    background: #fff; border: 2px solid #e2e8f0;
    color: #64748b; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: .8rem; transition: .22s;
}
.profile-avatar-change:hover { background: #2563eb; color: #fff; border-color: #2563eb; }

.profile-summary-row {
    display: flex; align-items: center; gap: 14px;
    padding: 14px 18px;
    border-bottom: 1px solid #f1f5f9;
}
.profile-summary-row:last-child { border-bottom: none; }
.profile-summary-icon {
    width: 36px; height: 36px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: .95rem; flex-shrink: 0;
}
.profile-summary-label { flex: 1; font-size: .85rem; color: #64748b; font-weight: 500; }
.profile-summary-value { font-size: .88rem; font-weight: 700; color: #0f172a; }

.profile-label {
    display: block;
    font-size: .82rem; font-weight: 700;
    color: #0f172a; margin-bottom: 8px;
}
.profile-input-wrap {
    position: relative; display: flex; align-items: center;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0; border-radius: 12px;
    overflow: hidden; transition: .25s;
}
.profile-input-wrap:focus-within {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    background: #fff;
}
.profile-input-icon {
    padding: 0 12px; color: #94a3b8;
    font-size: .95rem; flex-shrink: 0; pointer-events: none;
}
.profile-input {
    flex: 1; border: none; outline: none;
    background: transparent;
    font-size: .9rem; color: #0f172a;
    padding: 11px 14px 11px 0;
    width: 100%;
}
.profile-input::placeholder { color: #cbd5e1; }
.profile-select { appearance: none; cursor: pointer; }
textarea.profile-input { padding: 12px 14px; resize: vertical; }

/* Dark mode */
[data-bs-theme="dark"] .dash-card            { background: #161b22; }
[data-bs-theme="dark"] .dash-card-header     { border-bottom-color: #21262d; }
[data-bs-theme="dark"] .dash-card-title      { color: #f0f6fc; }
[data-bs-theme="dark"] .profile-label        { color: #c9d1d9; }
[data-bs-theme="dark"] .profile-input-wrap   { background: #0d1117; border-color: #30363d; }
[data-bs-theme="dark"] .profile-input-wrap:focus-within { border-color: #58a6ff; background: #0d1117; }
[data-bs-theme="dark"] .profile-input        { color: #f0f6fc; }
[data-bs-theme="dark"] .profile-summary-row  { border-bottom-color: #21262d; }
[data-bs-theme="dark"] .profile-summary-label{ color: #8b949e; }
[data-bs-theme="dark"] .profile-summary-value{ color: #f0f6fc; }
</style>
