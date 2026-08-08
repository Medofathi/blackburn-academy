<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Student Settings
 * ---------------------------------------------------------------
 */

use App\Core\Auth;
use App\Core\Session;

$user       = $user ?? Auth::user();
$successMsg = Session::flash('success');
?>

<?php if ($successMsg): ?>
    <div class="alert-custom alert-success-custom mb-4" role="alert">
        <i class="bi bi-check-circle-fill alert-icon"></i>
        <span><?= htmlspecialchars($successMsg) ?></span>
    </div>
<?php endif; ?>

<!-- Header -->
<div class="mb-4" data-aos="fade-down">
    <h2 class="fw-bold mb-1" style="font-family:'Poppins',sans-serif;color:#0f172a;">
        Account Settings
    </h2>
    <p class="text-muted mb-0" style="font-size:.9rem;">
        Manage your preferences, notifications and privacy settings.
    </p>
</div>

<div class="row g-4">

    <!-- ── Left: Settings nav ────────────────────────────── -->
    <div class="col-lg-3" data-aos="fade-right">
        <div class="settings-nav">
            <button class="settings-nav-btn active" data-panel="notifications">
                <i class="bi bi-bell-fill"></i> Notifications
            </button>
            <button class="settings-nav-btn" data-panel="privacy">
                <i class="bi bi-shield-fill-check"></i> Privacy
            </button>
            <button class="settings-nav-btn" data-panel="appearance">
                <i class="bi bi-palette-fill"></i> Appearance
            </button>
            <button class="settings-nav-btn" data-panel="language">
                <i class="bi bi-globe2"></i> Language
            </button>
            <button class="settings-nav-btn" data-panel="danger">
                <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                <span class="text-danger">Danger Zone</span>
            </button>
        </div>
    </div>

    <!-- ── Right: Panels ─────────────────────────────────── -->
    <div class="col-lg-9" data-aos="fade-left">

        <form action="<?= BASE_URL ?>/student/settings" method="POST">

            <!-- Notification Settings -->
            <div class="settings-panel active" id="panel-notifications">
                <div class="dash-card">
                    <div class="dash-card-header">
                        <h5 class="dash-card-title">
                            <i class="bi bi-bell-fill text-primary me-2"></i>
                            Notification Preferences
                        </h5>
                    </div>
                    <div class="dash-card-body">

                        <?php
                        $notifSettings = [
                            ['key' => 'notif_new_lesson',    'label' => 'New lesson available',           'desc' => 'Get notified when a new lesson is added to your enrolled courses.',     'default' => true],
                            ['key' => 'notif_quiz_reminder', 'label' => 'Quiz reminders',                 'desc' => 'Receive reminders before a quiz deadline.',                            'default' => true],
                            ['key' => 'notif_assignment',    'label' => 'Assignment due reminders',       'desc' => 'Get reminded 3 days before an assignment is due.',                    'default' => true],
                            ['key' => 'notif_certificate',   'label' => 'Certificate earned',             'desc' => 'Be notified when you earn a new certificate.',                         'default' => true],
                            ['key' => 'notif_promotions',    'label' => 'New course promotions',          'desc' => 'Receive emails about discounts and new course launches.',               'default' => false],
                            ['key' => 'notif_newsletter',    'label' => 'Academy newsletter',             'desc' => 'Weekly digest of business tips and new content.',                      'default' => false],
                            ['key' => 'notif_instructor_msg','label' => 'Instructor messages',            'desc' => 'Get notified when an instructor sends you feedback.',                  'default' => true],
                        ];
                        foreach ($notifSettings as $setting): ?>
                            <div class="settings-toggle-row">
                                <div class="settings-toggle-info">
                                    <div class="settings-toggle-label"><?= $setting['label'] ?></div>
                                    <div class="settings-toggle-desc"><?= $setting['desc'] ?></div>
                                </div>
                                <label class="settings-switch">
                                    <input type="checkbox"
                                           name="<?= $setting['key'] ?>"
                                           <?= $setting['default'] ? 'checked' : '' ?>>
                                    <span class="settings-switch-slider"></span>
                                </label>
                            </div>
                        <?php endforeach; ?>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="bi bi-check-circle-fill me-2"></i> Save Preferences
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Privacy Settings -->
            <div class="settings-panel d-none" id="panel-privacy">
                <div class="dash-card">
                    <div class="dash-card-header">
                        <h5 class="dash-card-title">
                            <i class="bi bi-shield-fill-check text-success me-2"></i>
                            Privacy Settings
                        </h5>
                    </div>
                    <div class="dash-card-body">

                        <?php
                        $privacySettings = [
                            ['key' => 'profile_public',      'label' => 'Public profile',       'desc' => 'Allow other students to view your learning profile.',  'default' => false],
                            ['key' => 'show_certificates',   'label' => 'Show certificates',    'desc' => 'Display your earned certificates on your profile.',    'default' => true],
                            ['key' => 'show_progress',       'label' => 'Show course progress', 'desc' => 'Show your course completion progress publicly.',       'default' => false],
                            ['key' => 'allow_leaderboard',   'label' => 'Leaderboard visibility','desc' => 'Appear on the student achievement leaderboard.',      'default' => true],
                        ];
                        foreach ($privacySettings as $setting): ?>
                            <div class="settings-toggle-row">
                                <div class="settings-toggle-info">
                                    <div class="settings-toggle-label"><?= $setting['label'] ?></div>
                                    <div class="settings-toggle-desc"><?= $setting['desc'] ?></div>
                                </div>
                                <label class="settings-switch">
                                    <input type="checkbox"
                                           name="<?= $setting['key'] ?>"
                                           <?= $setting['default'] ? 'checked' : '' ?>>
                                    <span class="settings-switch-slider"></span>
                                </label>
                            </div>
                        <?php endforeach; ?>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="bi bi-check-circle-fill me-2"></i> Save Settings
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Appearance -->
            <div class="settings-panel d-none" id="panel-appearance">
                <div class="dash-card">
                    <div class="dash-card-header">
                        <h5 class="dash-card-title">
                            <i class="bi bi-palette-fill text-purple me-2"></i>
                            Appearance
                        </h5>
                    </div>
                    <div class="dash-card-body">

                        <div class="settings-toggle-label mb-2">Theme</div>
                        <div class="d-flex gap-3 mb-4 flex-wrap">

                            <label class="theme-option">
                                <input type="radio" name="theme" value="light" checked>
                                <span class="theme-option-card theme-option-light">
                                    <i class="bi bi-sun-fill"></i>
                                    <span>Light</span>
                                </span>
                            </label>

                            <label class="theme-option">
                                <input type="radio" name="theme" value="dark">
                                <span class="theme-option-card theme-option-dark">
                                    <i class="bi bi-moon-stars-fill"></i>
                                    <span>Dark</span>
                                </span>
                            </label>

                            <label class="theme-option">
                                <input type="radio" name="theme" value="system">
                                <span class="theme-option-card theme-option-system">
                                    <i class="bi bi-circle-half"></i>
                                    <span>System</span>
                                </span>
                            </label>

                        </div>

                        <div class="settings-toggle-label mb-2">Dashboard Layout</div>
                        <select name="layout" class="form-select mb-4" style="max-width:280px;">
                            <option value="default" selected>Default (Sidebar Left)</option>
                            <option value="compact">Compact</option>
                        </select>

                        <button type="submit" class="btn btn-primary px-5">
                            <i class="bi bi-check-circle-fill me-2"></i> Apply Changes
                        </button>

                    </div>
                </div>
            </div>

            <!-- Language -->
            <div class="settings-panel d-none" id="panel-language">
                <div class="dash-card">
                    <div class="dash-card-header">
                        <h5 class="dash-card-title">
                            <i class="bi bi-globe2 text-info me-2"></i>
                            Language &amp; Region
                        </h5>
                    </div>
                    <div class="dash-card-body">

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="profile-label">Language</label>
                                <select name="language" class="form-select">
                                    <option selected>English (Australia)</option>
                                    <option>English (UK)</option>
                                    <option>English (US)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="profile-label">Timezone</label>
                                <select name="timezone" class="form-select">
                                    <option selected>Australia/Perth (AWST)</option>
                                    <option>Australia/Sydney (AEDT)</option>
                                    <option>Africa/Nairobi (EAT)</option>
                                    <option>Europe/London (GMT)</option>
                                    <option>America/New_York (EST)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-5">
                                    <i class="bi bi-check-circle-fill me-2"></i> Save
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </form>

        <!-- Danger Zone (no form submit needed) -->
        <div class="settings-panel d-none" id="panel-danger">
            <div class="dash-card">
                <div class="dash-card-header">
                    <h5 class="dash-card-title">
                        <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>
                        Danger Zone
                    </h5>
                </div>
                <div class="dash-card-body">

                    <div class="danger-zone-item">
                        <div>
                            <div class="fw-bold" style="color:#0f172a;">Delete My Account</div>
                            <div class="text-muted" style="font-size:.85rem;margin-top:4px;">
                                Permanently delete your account and all associated data.
                                This action cannot be undone.
                            </div>
                        </div>
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure? This cannot be undone.')">
                            <i class="bi bi-trash3-fill me-1"></i> Delete Account
                        </button>
                    </div>

                    <div class="danger-zone-item mt-3 border-0">
                        <div>
                            <div class="fw-bold" style="color:#0f172a;">Sign Out All Devices</div>
                            <div class="text-muted" style="font-size:.85rem;margin-top:4px;">
                                Log out from all browsers and devices simultaneously.
                            </div>
                        </div>
                        <a href="<?= BASE_URL ?>/logout" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-box-arrow-right me-1"></i> Sign Out All
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>

<!-- ── CSS ─────────────────────────────────────────────────── -->
<style>
/* Settings nav */
.settings-nav { display: flex; flex-direction: column; gap: 3px; }
.settings-nav-btn {
    display: flex; align-items: center; gap: 10px;
    padding: 11px 14px; border-radius: 10px;
    border: none; background: transparent;
    font-size: .88rem; font-weight: 600; color: #64748b;
    cursor: pointer; text-align: left; transition: .22s;
    width: 100%;
}
.settings-nav-btn:hover  { background: #f1f5f9; color: #0f172a; }
.settings-nav-btn.active { background: #dbeafe; color: #2563eb; }
.settings-nav-btn i      { font-size: 1rem; width: 18px; text-align: center; flex-shrink: 0; }

/* Toggle rows */
.settings-toggle-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px 0; border-bottom: 1px solid #f1f5f9;
    gap: 20px;
}
.settings-toggle-row:last-of-type { border-bottom: none; }
.settings-toggle-label { font-size: .9rem; font-weight: 700; color: #0f172a; margin-bottom: 3px; }
.settings-toggle-desc  { font-size: .8rem; color: #64748b; line-height: 1.5; }

/* Custom toggle switch */
.settings-switch { position: relative; display: inline-block; width: 46px; height: 26px; flex-shrink: 0; }
.settings-switch input { opacity: 0; width: 0; height: 0; }
.settings-switch-slider {
    position: absolute; cursor: pointer; inset: 0;
    background: #e2e8f0; border-radius: 50px; transition: .28s;
}
.settings-switch-slider::before {
    content: ''; position: absolute;
    width: 20px; height: 20px; border-radius: 50%;
    background: #fff; left: 3px; top: 3px;
    box-shadow: 0 2px 6px rgba(0,0,0,.15);
    transition: .28s;
}
.settings-switch input:checked + .settings-switch-slider { background: #2563eb; }
.settings-switch input:checked + .settings-switch-slider::before { transform: translateX(20px); }

/* Theme options */
.theme-option { cursor: pointer; }
.theme-option input { display: none; }
.theme-option-card {
    display: flex; flex-direction: column; align-items: center; gap: 8px;
    padding: 18px 26px; border-radius: 14px;
    border: 2px solid #e2e8f0;
    font-size: .85rem; font-weight: 600; color: #64748b;
    transition: .25s; cursor: pointer;
}
.theme-option-card i { font-size: 1.4rem; }
.theme-option-light  { background: #f8fafc; }
.theme-option-dark   { background: #0f172a; color: #c9d1d9; border-color: #30363d; }
.theme-option-system { background: linear-gradient(135deg,#f8fafc 50%,#0f172a 50%); color: #64748b; }
.theme-option input:checked + .theme-option-card { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.15); }

/* Danger zone */
.danger-zone-item {
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px 0; border-bottom: 1px solid #fee2e2;
    gap: 20px; flex-wrap: wrap;
}

/* Dark mode */
[data-bs-theme="dark"] .dash-card            { background: #161b22; }
[data-bs-theme="dark"] .dash-card-header     { border-bottom-color: #21262d; }
[data-bs-theme="dark"] .dash-card-title      { color: #f0f6fc; }
[data-bs-theme="dark"] .settings-nav-btn     { color: #8b949e; }
[data-bs-theme="dark"] .settings-nav-btn:hover  { background: #21262d; color: #f0f6fc; }
[data-bs-theme="dark"] .settings-nav-btn.active { background: rgba(88,166,255,.1); color: #58a6ff; }
[data-bs-theme="dark"] .settings-toggle-row  { border-bottom-color: #21262d; }
[data-bs-theme="dark"] .settings-toggle-label{ color: #f0f6fc; }
[data-bs-theme="dark"] .settings-toggle-desc { color: #8b949e; }
[data-bs-theme="dark"] .settings-switch-slider { background: #30363d; }
[data-bs-theme="dark"] .profile-label        { color: #c9d1d9; }
</style>

<!-- ── JS ──────────────────────────────────────────────────── -->
<script>
document.querySelectorAll('.settings-nav-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        /* Nav active state */
        document.querySelectorAll('.settings-nav-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        /* Panel visibility */
        document.querySelectorAll('.settings-panel').forEach(p => p.classList.add('d-none'));
        const panel = document.getElementById('panel-' + btn.dataset.panel);
        if (panel) { panel.classList.remove('d-none'); panel.style.animation='fadePanel .3s ease'; }
    });
});
</script>
