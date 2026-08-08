<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Account Settings
 * ---------------------------------------------------------------
 */

use App\Core\Auth;
use App\Core\Session;

$user        = $user ?? Auth::user();
$firstName   = $user['first_name'] ?? '';
$lastName    = $user['last_name']  ?? '';
$email       = $user['email']      ?? '';
$timezone    = $user['timezone'] ?? 'UTC';
$language    = $user['preferred_language'] ?? 'en';
$twoFaStatus = (int)($user['two_factor_enabled'] ?? 0) === 1;
$lastPassChange = $user['last_password_change'] ?? null;
$failedAttempts = (int)($user['failed_login_attempts'] ?? 0);
$lastLogin   = $user['last_login_at'] ?? null;

$successMsg = Session::flash('success');
$errorMsg   = Session::flash('error');

$languages = [
    'en' => 'English',
    'ar' => 'العربية (Arabic)',
    'sw' => 'Kiswahili (Swahili)',
];

$commonTimezones = [
    'UTC',
    'Africa/Cairo',
    'Africa/Johannesburg',
    'Africa/Lagos',
    'Africa/Nairobi',
    'Africa/Accra',
    'Americas/New_York',
    'America/Chicago',
    'America/Denver',
    'America/Los_Angeles',
    'Asia/Dubai',
    'Asia/Kolkata',
    'Asia/Bangkok',
    'Asia/Singapore',
    'Australia/Sydney',
    'Australia/Melbourne',
    'Australia/Perth',
    'Europe/London',
    'Europe/Paris',
    'Europe/Berlin',
    'Europe/Moscow',
];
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
<div class="mb-4" data-aos="fade-down">
    <h2 class="fw-bold mb-1" style="font-family:'Poppins',sans-serif;color:#0f172a;">Account Settings</h2>
    <p class="text-muted mb-0" style="font-size:.9rem;">Manage your security, preferences, and account details.</p>
</div>

<div class="row g-4">

    <!-- ── Left: Security Status Card ────────────────────────– -->
    <div class="col-lg-4" data-aos="fade-right">

        <!-- Security Status -->
        <div class="dash-card p-4 mb-4">
            <div class="text-center">
                <div style="width:80px;height:80px;margin:0 auto 16px;border-radius:16px;background:linear-gradient(135deg, #2563eb, #4f46e5);display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-shield-check" style="font-size:2.2rem;color:#fff;"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color:#0f172a;">Account Security</h5>
                <p class="text-muted mb-3" style="font-size:.85rem;">Your account is secure</p>
            </div>
        </div>

        <!-- Security Details -->
        <div class="dash-card p-0 overflow-hidden">
            <div style="padding:16px 18px;border-bottom:1px solid #e2e8f0;">
                <h6 class="fw-bold mb-3" style="color:#0f172a;font-size:.85rem;">SECURITY DETAILS</h6>
                
                <!-- Last Login -->
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;font-size:.83rem;">
                    <span style="color:#64748b;">Last Login</span>
                    <span style="color:#0f172a;font-weight:600;">
                        <?= $lastLogin ? date('M d, Y H:i', strtotime($lastLogin)) : 'Never' ?>
                    </span>
                </div>

                <!-- Last Password Change -->
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;font-size:.83rem;">
                    <span style="color:#64748b;">Password Changed</span>
                    <span style="color:#0f172a;font-weight:600;">
                        <?= $lastPassChange ? date('M d, Y', strtotime($lastPassChange)) : 'Not set' ?>
                    </span>
                </div>

                <!-- Failed Attempts -->
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;font-size:.83rem;">
                    <span style="color:#64748b;">Failed Attempts</span>
                    <span style="color:<?= $failedAttempts >= 3 ? '#f59e0b' : '#10b981' ?>;font-weight:600;">
                        <?= $failedAttempts ?>/5
                    </span>
                </div>

                <!-- Two-Factor Status -->
                <div style="display:flex;justify-content:space-between;align-items:center;font-size:.83rem;">
                    <span style="color:#64748b;">Two-Factor Auth</span>
                    <span style="color:<?= $twoFaStatus ? '#10b981' : '#64748b' ?>;font-weight:600;">
                        <?= $twoFaStatus ? '✓ Enabled' : '○ Disabled' ?>
                    </span>
                </div>
            </div>

            <!-- Timezone & Language -->
            <div style="padding:16px 18px;">
                <h6 class="fw-bold mb-3" style="color:#0f172a;font-size:.85rem;">PREFERENCES</h6>
                
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;font-size:.83rem;">
                    <span style="color:#64748b;">Timezone</span>
                    <span style="color:#0f172a;font-weight:600;"><?= htmlspecialchars($timezone) ?></span>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;font-size:.83rem;">
                    <span style="color:#64748b;">Language</span>
                    <span style="color:#0f172a;font-weight:600;"><?= $languages[$language] ?? $language ?></span>
                </div>
            </div>
        </div>

    </div>

    <!-- ── Right: Settings Forms ─────────────────────────────– -->
    <div class="col-lg-8" data-aos="fade-left">

        <!-- Change Password -->
        <div class="dash-card mb-4">
            <div class="dash-card-header">
                <h5 class="dash-card-title">
                    <i class="bi bi-lock-fill text-warning me-2"></i>
                    Change Password
                </h5>
            </div>
            <div class="dash-card-body">
                <form action="<?= BASE_URL ?>/account-settings" method="POST" novalidate>
                    <input type="hidden" name="action" value="change_password">
                    
                    <div class="row g-4 mb-4">
                        <div class="col-md-4">
                            <label class="profile-label">Current Password</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-lock profile-input-icon"></i>
                                <input type="password" name="current_password"
                                       class="profile-input" placeholder="Current password">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="profile-label">New Password</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-lock-fill profile-input-icon"></i>
                                <input type="password" name="new_password"
                                       class="profile-input" placeholder="New password">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="profile-label">Confirm Password</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-lock-fill profile-input-icon"></i>
                                <input type="password" name="confirm_password"
                                       class="profile-input" placeholder="Confirm password">
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-outline-warning px-4">
                        <i class="bi bi-key-fill me-2"></i> Update Password
                    </button>
                </form>
            </div>
        </div>

        <!-- Timezone & Language Settings -->
        <div class="dash-card mb-4">
            <div class="dash-card-header">
                <h5 class="dash-card-title">
                    <i class="bi bi-globe2 text-info me-2"></i>
                    Preferences
                </h5>
            </div>
            <div class="dash-card-body">
                <div class="row g-4">
                    <!-- Timezone -->
                    <div class="col-md-6">
                        <form action="<?= BASE_URL ?>/account-settings" method="POST">
                            <input type="hidden" name="action" value="update_timezone">
                            <label class="profile-label">Timezone</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-globe2 profile-input-icon"></i>
                                <select name="timezone" class="profile-input profile-select" onchange="this.form.submit();">
                                    <?php foreach ($commonTimezones as $tz): ?>
                                        <option value="<?= htmlspecialchars($tz) ?>" <?= $tz === $timezone ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($tz) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </form>
                    </div>

                    <!-- Language -->
                    <div class="col-md-6">
                        <form action="<?= BASE_URL ?>/account-settings" method="POST">
                            <input type="hidden" name="action" value="update_language">
                            <label class="profile-label">Language</label>
                            <div class="profile-input-wrap">
                                <i class="bi bi-chat-left-dots profile-input-icon"></i>
                                <select name="language" class="profile-input profile-select" onchange="this.form.submit();">
                                    <?php foreach ($languages as $code => $label): ?>
                                        <option value="<?= htmlspecialchars($code) ?>" <?= $code === $language ? 'selected' : '' ?>>
                                            <?= $label ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Two-Factor Authentication -->
        <div class="dash-card mb-4">
            <div class="dash-card-header">
                <h5 class="dash-card-title">
                    <i class="bi bi-shield-exclamation text-danger me-2"></i>
                    Two-Factor Authentication
                </h5>
            </div>
            <div class="dash-card-body">
                <p class="mb-4" style="font-size:.9rem;color:#64748b;">
                    <?php if ($twoFaStatus): ?>
                        Two-Factor Authentication is currently <strong style="color:#10b981;">enabled</strong>. 
                        You will be asked to verify your identity on next login.
                    <?php else: ?>
                        Two-Factor Authentication is currently <strong style="color:#f59e0b;">disabled</strong>. 
                        Enable it to add an extra layer of security to your account.
                    <?php endif; ?>
                </p>

                <?php if (!$twoFaStatus): ?>
                    <form action="<?= BASE_URL ?>/account-settings" method="POST">
                        <input type="hidden" name="action" value="enable_2fa">
                        <label class="profile-label">Confirm Password</label>
                        <div class="profile-input-wrap mb-4">
                            <i class="bi bi-lock profile-input-icon"></i>
                            <input type="password" name="confirm_password_2fa"
                                   class="profile-input" placeholder="Confirm password" required>
                        </div>
                        <button type="submit" class="btn btn-outline-success px-4">
                            <i class="bi bi-check-circle-fill me-2"></i> Enable 2FA
                        </button>
                    </form>
                <?php else: ?>
                    <form action="<?= BASE_URL ?>/account-settings" method="POST">
                        <input type="hidden" name="action" value="disable_2fa">
                        <label class="profile-label">Confirm Password</label>
                        <div class="profile-input-wrap mb-4">
                            <i class="bi bi-lock profile-input-icon"></i>
                            <input type="password" name="confirm_password_disable_2fa"
                                   class="profile-input" placeholder="Confirm password" required>
                        </div>
                        <button type="submit" class="btn btn-outline-danger px-4">
                            <i class="bi bi-x-circle-fill me-2"></i> Disable 2FA
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Remember Me / Logout All Devices -->
        <div class="dash-card">
            <div class="dash-card-header">
                <h5 class="dash-card-title">
                    <i class="bi bi-laptop text-primary me-2"></i>
                    Active Sessions
                </h5>
            </div>
            <div class="dash-card-body">
                <p class="mb-4" style="font-size:.9rem;color:#64748b;">
                    If you have enabled "Remember Me" on other devices, you can log out from all of them here.
                </p>
                <form action="<?= BASE_URL ?>/account-settings" method="POST">
                    <input type="hidden" name="action" value="logout_all_devices">
                    <label class="profile-label">Confirm Password</label>
                    <div class="profile-input-wrap mb-4">
                        <i class="bi bi-lock profile-input-icon"></i>
                        <input type="password" name="confirm_password_logout_devices"
                               class="profile-input" placeholder="Confirm password" required>
                    </div>
                    <button type="submit" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-box-arrow-left me-2"></i> Logout from All Devices
                    </button>
                </form>
            </div>
        </div>

    </div>

</div>

<!-- ── CSS ────────────────────────────────────────────────────– -->
<style>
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

/* Dark mode */
[data-bs-theme="dark"] .dash-card            { background: #161b22; }
[data-bs-theme="dark"] .dash-card-header     { border-bottom-color: #21262d; }
[data-bs-theme="dark"] .dash-card-title      { color: #f0f6fc; }
[data-bs-theme="dark"] .profile-label        { color: #c9d1d9; }
[data-bs-theme="dark"] .profile-input-wrap   { background: #0d1117; border-color: #30363d; }
[data-bs-theme="dark"] .profile-input-wrap:focus-within { border-color: #58a6ff; background: #0d1117; }
[data-bs-theme="dark"] .profile-input        { color: #f0f6fc; }
</style>
