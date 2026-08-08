<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Student Dashboard Layout
 * ---------------------------------------------------------------
 * Sidebar + topbar shell used by all student dashboard pages.
 * $content is injected by View::render().
 * ---------------------------------------------------------------
 */

use App\Core\Auth;

$title       = $title ?? 'Student Dashboard';
$page        = $page  ?? '';
$user        = Auth::user();
$userName    = Auth::name();
$userEmail   = Auth::email();
$userInitial = strtoupper(substr($userName, 0, 1));

/* Flash messages */
$flashSuccess = \App\Core\Session::flash('success');
$flashError   = \App\Core\Session::flash('error');

/* Navigation items */
$navItems = [
    ['page' => 'dashboard',    'icon' => 'bi-speedometer2',         'label' => 'Dashboard',      'url' => '/student/dashboard'],
    ['page' => 'my-courses',   'icon' => 'bi-collection-play-fill', 'label' => 'My Courses',     'url' => '/student/my-courses'],
    ['page' => 'certificates', 'icon' => 'bi-award-fill',           'label' => 'Certificates',   'url' => '/student/certificates'],
    ['page' => 'quizzes',      'icon' => 'bi-patch-question-fill',  'label' => 'Quizzes',        'url' => '/student/quizzes'],
    ['page' => 'grades',       'icon' => 'bi-bar-chart-fill',        'label' => 'Grades',         'url' => '/student/grades'],
    ['page' => 'assignments',  'icon' => 'bi-clipboard2-check-fill','label' => 'Assignments',    'url' => '/student/assignments'],
    ['page' => 'wishlist',     'icon' => 'bi-heart-fill',           'label' => 'Wishlist',       'url' => '/student/wishlist'],
    ['page' => 'downloads',    'icon' => 'bi-download',             'label' => 'Downloads',      'url' => '/student/downloads'],
    ['page' => 'notifications','icon' => 'bi-bell-fill',            'label' => 'Notifications',  'url' => '/student/notifications'],
    ['page' => 'profile',      'icon' => 'bi-person-circle',        'label' => 'Profile',        'url' => '/student/profile'],
    ['page' => 'settings',     'icon' => 'bi-gear-fill',            'label' => 'Settings',       'url' => '/student/settings'],
];
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> | Blackburn Business Academy</title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/components.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/dark.css">

    <!-- BBA Profile Dropdown Styles -->
    <style>
    /* ── BBA Profile Dropdown ─────────────────────────────── */
    .bba-avatar-btn {
        display: flex; align-items: center; gap: 8px;
        background: #2563eb; border: none; border-radius: 50px;
        padding: 5px 14px 5px 5px;
        cursor: pointer; transition: .25s; outline: none;
    }
    .bba-avatar-btn:hover { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37,99,235,.35); }
    .bba-avatar-btn:focus { box-shadow: 0 0 0 3px rgba(37,99,235,.35); }
    .bba-avatar-ring {
        width: 30px; height: 30px; border-radius: 50%;
        background: rgba(255,255,255,.25); color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: .82rem; font-weight: 800; flex-shrink: 0;
        font-family: 'Poppins', sans-serif;
    }
    .bba-avatar-name    { color: #fff; font-size: .85rem; font-weight: 700; font-family: 'Poppins', sans-serif; }
    .bba-avatar-chevron { color: rgba(255,255,255,.7); font-size: .72rem; transition: transform .28s ease; }
    .bba-avatar-btn[aria-expanded="true"] .bba-avatar-chevron { transform: rotate(180deg); }

    .bba-profile-menu {
        display: none;
        min-width: 270px; padding: 8px;
        border: none !important;
        border-radius: 18px !important;
        box-shadow: 0 20px 60px rgba(0,0,0,.22) !important;
        background: #fff;
        z-index: 9999 !important;
    }
    .bba-profile-menu.show {
        display: block;
        animation: bbaMenuIn .2s cubic-bezier(.4,0,.2,1) both;
    }
    @keyframes bbaMenuIn {
        from { opacity: 0; transform: scale(.95) translateY(-8px); }
        to   { opacity: 1; transform: scale(1)   translateY(0); }
    }
    .bba-menu-header {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 14px; border-radius: 12px;
        background: linear-gradient(135deg,#f0f7ff,#e8f0fe);
        margin-bottom: 6px;
    }
    .bba-menu-avatar {
        width: 42px; height: 42px; border-radius: 50%;
        background: linear-gradient(135deg,#2563eb,#4f46e5);
        color: #fff; display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; font-weight: 800; flex-shrink: 0;
        font-family: 'Poppins', sans-serif;
    }
    .bba-menu-name { font-size: .9rem; font-weight: 700; color: #0f172a; line-height: 1.2; font-family: 'Poppins', sans-serif; }
    .bba-menu-role { font-size: .73rem; color: #2563eb; font-weight: 600; margin-top: 2px; }
    .bba-menu-divider { height: 1px; background: #f1f5f9; margin: 6px 4px; }
    .bba-menu-item {
        display: flex; align-items: center; gap: 11px;
        padding: 9px 10px; border-radius: 10px;
        text-decoration: none; color: #334155;
        font-size: .875rem; font-weight: 500;
        transition: background .18s, color .18s, transform .18s;
        margin-bottom: 1px;
    }
    .bba-menu-item:hover            { background: #f1f5f9; color: #2563eb; transform: translateX(3px); }
    .bba-menu-item--danger          { color: #ef4444; }
    .bba-menu-item--danger:hover    { background: #fff0f0; color: #dc2626; transform: translateX(3px); }
    .bba-menu-icon {
        width: 32px; height: 32px; border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: .88rem; flex-shrink: 0;
    }
    .bba-menu-label { line-height: 1; }

    /* Dark mode */
    [data-bs-theme="dark"] .bba-profile-menu   { background: #1e2533 !important; border: 1px solid #30363d !important; box-shadow: 0 20px 60px rgba(0,0,0,.55) !important; }
    [data-bs-theme="dark"] .bba-menu-header    { background: linear-gradient(135deg,rgba(37,99,235,.15),rgba(79,70,229,.1)); }
    [data-bs-theme="dark"] .bba-menu-name      { color: #f0f6fc; }
    [data-bs-theme="dark"] .bba-menu-divider   { background: #2d3748; }
    [data-bs-theme="dark"] .bba-menu-item      { color: #c9d1d9; }
    [data-bs-theme="dark"] .bba-menu-item:hover{ background: rgba(255,255,255,.06); color: #58a6ff; }
    [data-bs-theme="dark"] .bba-menu-item--danger      { color: #f87171; }
    [data-bs-theme="dark"] .bba-menu-item--danger:hover{ background: rgba(239,68,68,.1); color: #f87171; }

    @media (max-width:576px) { .bba-profile-menu { min-width:240px; } }
    </style>

    <style>
    /* ── Dashboard shell ──────────────────────────────────── */
    :root {
        --sidebar-w: 260px;
        --topbar-h:  64px;
        --sidebar-bg: #0f172a;
        --sidebar-hover: rgba(255,255,255,.07);
        --sidebar-active: rgba(37,99,235,.25);
        --sidebar-active-border: #2563eb;
    }

    body { background: #f1f5f9; font-family: 'Inter', sans-serif; }

    /* ── Sidebar ──────────────────────────────────────────── */
    .dash-sidebar {
        position: fixed;
        top: 0; left: 0; bottom: 0;
        width: var(--sidebar-w);
        background: var(--sidebar-bg);
        z-index: 500;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        transition: transform .3s ease;
    }
    .dash-sidebar::-webkit-scrollbar { width: 4px; }
    .dash-sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 4px; }

    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 20px 20px 16px;
        border-bottom: 1px solid rgba(255,255,255,.06);
        text-decoration: none;
    }
    .sidebar-brand-icon { width: 38px; height: 38px; border-radius: 10px; background: #2563eb; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; }
    .sidebar-brand-name { font-family: 'Poppins',sans-serif; font-size: .95rem; font-weight: 800; color: #fff; line-height: 1.1; }
    .sidebar-brand-sub  { font-size: .65rem; color: rgba(255,255,255,.4); }

    .sidebar-nav { flex: 1; padding: 16px 12px; }
    .sidebar-section-label { font-size: .68rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: rgba(255,255,255,.3); padding: 12px 10px 6px; }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 10px 12px;
        border-radius: 10px;
        text-decoration: none;
        color: rgba(255,255,255,.65);
        font-size: .88rem;
        font-weight: 500;
        transition: .22s;
        margin-bottom: 2px;
        border-left: 3px solid transparent;
    }
    .sidebar-link i { font-size: 1.05rem; width: 20px; text-align: center; flex-shrink: 0; }
    .sidebar-link:hover { background: var(--sidebar-hover); color: #fff; }
    .sidebar-link.active { background: var(--sidebar-active); color: #fff; border-left-color: var(--sidebar-active-border); font-weight: 600; }
    .sidebar-link.active i { color: #60a5fa; }

    .sidebar-footer {
        padding: 14px 12px;
        border-top: 1px solid rgba(255,255,255,.06);
    }
    .sidebar-user {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        background: rgba(255,255,255,.05);
    }
    .sidebar-user-avatar {
        width: 36px; height: 36px; border-radius: 50%;
        background: #2563eb; color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: .9rem; font-weight: 700; flex-shrink: 0;
    }
    .sidebar-user-name  { font-size: .82rem; font-weight: 700; color: #fff; line-height: 1.2; }
    .sidebar-user-email { font-size: .7rem; color: rgba(255,255,255,.4); }

    /* ── Topbar ───────────────────────────────────────────── */
    .dash-topbar {
        position: fixed;
        top: 0;
        left: var(--sidebar-w);
        right: 0;
        height: var(--topbar-h);
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
        z-index: 600;
        display: flex;
        align-items: center;
        padding: 0 24px;
        gap: 16px;
        overflow: visible;
    }
    .topbar-toggle { display: none; background: none; border: none; font-size: 1.4rem; color: #64748b; cursor: pointer; padding: 0; line-height: 1; }
    .topbar-title  { font-family: 'Poppins',sans-serif; font-size: 1rem; font-weight: 700; color: #0f172a; flex: 1; }
    .topbar-btn    { width: 38px; height: 38px; border-radius: 50%; background: #f1f5f9; border: none; color: #64748b; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1rem; transition: .22s; flex-shrink: 0; }
    .topbar-btn:hover { background: #dbeafe; color: #2563eb; }
    .topbar-avatar { width: 38px; height: 38px; border-radius: 50%; background: #2563eb; color: #fff; display: flex; align-items: center; justify-content: center; font-size: .9rem; font-weight: 700; cursor: pointer; flex-shrink: 0; }

    /* ── Main content area ────────────────────────────────── */
    .dash-main {
        margin-left: var(--sidebar-w);
        margin-top: var(--topbar-h);
        min-height: calc(100vh - var(--topbar-h));
        padding: 28px 28px 40px;
    }

    /* ── Mobile overlay ───────────────────────────────────── */
    .sidebar-overlay {
        display: none;
        position: fixed; inset: 0;
        background: rgba(0,0,0,.5);
        z-index: 499;
    }

    /* ── Dark mode overrides ──────────────────────────────── */
    [data-bs-theme="dark"] .dash-topbar { background: #161b22; border-bottom-color: #30363d; }
    [data-bs-theme="dark"] .topbar-title { color: #f0f6fc; }
    [data-bs-theme="dark"] .topbar-btn   { background: #21262d; color: #8b949e; }
    [data-bs-theme="dark"] .topbar-btn:hover { background: rgba(88,166,255,.1); color: #58a6ff; }
    [data-bs-theme="dark"] .dash-main    { background: #0d1117; }

    /* ── Responsive ───────────────────────────────────────── */
    @media (max-width: 992px) {
        .dash-sidebar      { transform: translateX(-100%); }
        .dash-sidebar.open { transform: translateX(0); }
        .sidebar-overlay.open { display: block; }
        .dash-topbar       { left: 0; }
        .dash-main         { margin-left: 0; padding: 16px 16px 40px; }
        .topbar-toggle     { display: flex; }
    }
    </style>
</head>

<body>

<!-- ── Sidebar ─────────────────────────────────────────────── -->
<aside class="dash-sidebar" id="dashSidebar">

    <!-- Brand -->
    <a class="sidebar-brand" href="<?= BASE_URL ?>">
        <div class="sidebar-brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <div>
            <div class="sidebar-brand-name">Blackburn</div>
            <div class="sidebar-brand-sub">Business Academy</div>
        </div>
    </a>

    <!-- Nav -->
    <nav class="sidebar-nav">

        <div class="sidebar-section-label">Main Menu</div>

        <?php foreach ($navItems as $item): ?>
            <a href="<?= BASE_URL . $item['url'] ?>"
               class="sidebar-link <?= $page === $item['page'] ? 'active' : '' ?>">
                <i class="bi <?= $item['icon'] ?>"></i>
                <?= $item['label'] ?>
            </a>
        <?php endforeach; ?>

        <div class="sidebar-section-label mt-3">Quick Links</div>

        <a href="<?= BASE_URL ?>/courses" class="sidebar-link">
            <i class="bi bi-grid-3x3-gap-fill"></i> Browse Courses
        </a>
        <a href="<?= BASE_URL ?>" class="sidebar-link">
            <i class="bi bi-house-fill"></i> Back to Website
        </a>

    </nav>

    <!-- User footer -->
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar"><?= $userInitial ?></div>
            <div class="flex-1 overflow-hidden">
                <div class="sidebar-user-name"><?= htmlspecialchars($userName) ?></div>
                <div class="sidebar-user-email"><?= htmlspecialchars($userEmail) ?></div>
            </div>
        </div>
        <a href="<?= BASE_URL ?>/logout"
           class="sidebar-link mt-2" style="color:#f87171;">
            <i class="bi bi-box-arrow-right"></i> Sign Out
        </a>
    </div>

</aside>

<!-- Mobile overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ── Topbar ──────────────────────────────────────────────── -->
<header class="dash-topbar">

    <button class="topbar-toggle" id="topbarToggle" aria-label="Toggle sidebar">
        <i class="bi bi-list"></i>
    </button>

    <span class="topbar-title"><?= htmlspecialchars($title) ?></span>

    <!-- Search -->
    <form action="<?= BASE_URL ?>/courses" method="GET"
          class="d-none d-md-flex align-items-center"
          style="background:#f1f5f9;border-radius:50px;padding:0 16px;border:1.5px solid #e2e8f0;transition:.25s;">
        <i class="bi bi-search" style="color:#94a3b8;font-size:.85rem;"></i>
        <input type="text" name="q" placeholder="Search courses…"
               style="border:none;outline:none;background:transparent;font-size:.85rem;padding:8px 10px;width:160px;color:#334155;">
    </form>

    <!-- Dark mode -->
    <button class="topbar-btn" id="theme-toggle" title="Toggle dark mode">
        <i class="bi bi-moon-stars-fill"></i>
    </button>

    <!-- Notifications -->
    <button class="topbar-btn" title="Notifications">
        <i class="bi bi-bell-fill"></i>
    </button>

    <!-- ── User profile dropdown ─────────────────────────── -->
    <div class="dropdown bba-profile-dropdown">

        <!-- Trigger button -->
        <button class="bba-avatar-btn"
                id="studentProfileBtn"
                type="button"
                data-bs-toggle="dropdown"
                data-bs-offset="0,8"
                aria-expanded="false"
                aria-haspopup="true"
                aria-label="Open user menu">
            <div class="bba-avatar-ring">
                <?= $userInitial ?>
            </div>
            <span class="bba-avatar-name d-none d-md-inline">
                <?= htmlspecialchars(explode(' ', $userName)[0]) ?>
            </span>
            <i class="bi bi-chevron-down bba-avatar-chevron d-none d-md-inline"></i>
        </button>

        <!-- Dropdown panel -->
        <div class="dropdown-menu dropdown-menu-end bba-profile-menu"
             id="bbaProfileMenu"
             aria-labelledby="studentProfileBtn">

            <!-- ── Header ── -->
            <div class="bba-menu-header">
                <div class="bba-menu-avatar"><?= $userInitial ?></div>
                <div class="bba-menu-info">
                    <div class="bba-menu-name"><?= htmlspecialchars($userName) ?></div>
                    <div class="bba-menu-role">
                        <i class="bi bi-mortarboard-fill me-1"></i>Student Account
                    </div>
                </div>
            </div>

            <div class="bba-menu-divider"></div>

            <!-- ── Navigation items ── -->
            <a class="bba-menu-item" href="<?= BASE_URL ?>/student/dashboard">
                <span class="bba-menu-icon" style="background:rgba(37,99,235,.12);color:#2563eb;">
                    <i class="bi bi-speedometer2"></i>
                </span>
                <span class="bba-menu-label">Dashboard</span>
            </a>

            <a class="bba-menu-item" href="<?= BASE_URL ?>/student/my-courses">
                <span class="bba-menu-icon" style="background:rgba(16,185,129,.12);color:#10b981;">
                    <i class="bi bi-collection-play-fill"></i>
                </span>
                <span class="bba-menu-label">My Courses</span>
            </a>

            <a class="bba-menu-item" href="<?= BASE_URL ?>/student/certificates">
                <span class="bba-menu-icon" style="background:rgba(245,158,11,.12);color:#f59e0b;">
                    <i class="bi bi-award-fill"></i>
                </span>
                <span class="bba-menu-label">Certificates</span>
            </a>

            <a class="bba-menu-item" href="<?= BASE_URL ?>/student/profile">
                <span class="bba-menu-icon" style="background:rgba(99,102,241,.12);color:#6366f1;">
                    <i class="bi bi-person-circle"></i>
                </span>
                <span class="bba-menu-label">Profile</span>
            </a>

            <a class="bba-menu-item" href="<?= BASE_URL ?>/account-settings">
                <span class="bba-menu-icon" style="background:rgba(124,58,237,.12);color:#7c3aed;">
                    <i class="bi bi-shield-lock-fill"></i>
                </span>
                <span class="bba-menu-label">Account Settings</span>
            </a>

            <a class="bba-menu-item" href="<?= BASE_URL ?>/student/notifications">
                <span class="bba-menu-icon" style="background:rgba(239,68,68,.12);color:#ef4444;">
                    <i class="bi bi-bell-fill"></i>
                </span>
                <span class="bba-menu-label">Notifications</span>
            </a>

            <a class="bba-menu-item" href="<?= BASE_URL ?>/student/wishlist">
                <span class="bba-menu-icon" style="background:rgba(236,72,153,.12);color:#ec4899;">
                    <i class="bi bi-heart-fill"></i>
                </span>
                <span class="bba-menu-label">Wishlist</span>
            </a>

            <a class="bba-menu-item" href="<?= BASE_URL ?>/student/downloads">
                <span class="bba-menu-icon" style="background:rgba(6,182,212,.12);color:#06b6d4;">
                    <i class="bi bi-download"></i>
                </span>
                <span class="bba-menu-label">Downloads</span>
            </a>

            <a class="bba-menu-item" href="<?= BASE_URL ?>/contact">
                <span class="bba-menu-icon" style="background:rgba(100,116,139,.12);color:#64748b;">
                    <i class="bi bi-question-circle-fill"></i>
                </span>
                <span class="bba-menu-label">Help Center</span>
            </a>

            <div class="bba-menu-divider"></div>

            <!-- ── Logout ── -->
            <a class="bba-menu-item bba-menu-item--danger" href="<?= BASE_URL ?>/logout">
                <span class="bba-menu-icon" style="background:rgba(239,68,68,.12);color:#ef4444;">
                    <i class="bi bi-box-arrow-right"></i>
                </span>
                <span class="bba-menu-label">Sign Out</span>
            </a>

        </div>

    </div>

</header>

<!-- ── Flash messages ──────────────────────────────────────── -->
<?php if ($flashSuccess || $flashError): ?>
    <div class="flash-wrapper" id="flashWrapper">
        <?php if ($flashSuccess): ?>
            <div class="flash-toast success">
                <i class="bi bi-check-circle-fill flash-icon text-success"></i>
                <span class="flash-message"><?= htmlspecialchars($flashSuccess) ?></span>
                <button class="flash-close">&times;</button>
            </div>
        <?php endif; ?>
        <?php if ($flashError): ?>
            <div class="flash-toast error">
                <i class="bi bi-x-circle-fill flash-icon text-danger"></i>
                <span class="flash-message"><?= htmlspecialchars($flashError) ?></span>
                <button class="flash-close">&times;</button>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- ── Main content ────────────────────────────────────────── -->
<main class="dash-main" id="dashMain">
    <?= $content ?>
</main>

<!-- ── Scripts ─────────────────────────────────────────────── -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="<?= BASE_URL ?>/public/assets/js/theme.js"></script>
<script src="<?= BASE_URL ?>/public/assets/js/app.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {

    /* AOS */
    if (typeof AOS !== 'undefined') AOS.init({ duration: 600, once: true, offset: 40 });

    /* ── Explicitly initialise Bootstrap dropdown ───────────
     * Necessary because app.js may load before Bootstrap
     * finishes registering data-bs-toggle listeners.
     * ─────────────────────────────────────────────────────── */
    const profileBtn = document.getElementById('studentProfileBtn');
    if (profileBtn && typeof bootstrap !== 'undefined') {
        /* Bootstrap 5 auto-initialises data-bs-toggle elements,
         * but we create a manual instance as a guaranteed fallback. */
        new bootstrap.Dropdown(profileBtn, {
            autoClose: 'inside',
            offset:    [0, 8],
        });
    }

    /* Fallback: if Bootstrap isn't available or dropdown fails to open,
     * attach a simple click handler to toggle the menu's `.show` class.
     * This helps when the bundle isn't loaded or a runtime error prevents
     * the Bootstrap Dropdown from initialising. */
    const profileMenu = document.getElementById('bbaProfileMenu');
    function attachProfileFallback() {
        if (!profileBtn || !profileMenu) return;

        // Prevent double-binding if already attached
        if (profileBtn.__bbaFallbackAttached) return;
        profileBtn.__bbaFallbackAttached = true;

        profileBtn.addEventListener('click', (ev) => {
            ev.preventDefault();
            const isOpen = profileMenu.classList.toggle('show');
            profileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        // Close when clicking outside
        document.addEventListener('click', (ev) => {
            if (!profileBtn.contains(ev.target) && !profileMenu.contains(ev.target)) {
                profileMenu.classList.remove('show');
                profileBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // If bootstrap is missing, attach fallback. If bootstrap exists but
    // initialisation didn't run for any reason, still attach fallback.
    if (typeof bootstrap === 'undefined') {
        attachProfileFallback();
    } else {
        // Small safety: try to detect if the menu opens when clicking once;
        // if not, enable the fallback.
        profileBtn?.addEventListener('click', function _checkOpenOnce() {
            setTimeout(() => {
                const opened = profileMenu?.classList.contains('show');
                if (!opened) attachProfileFallback();
            }, 10);
            profileBtn.removeEventListener('click', _checkOpenOnce);
        });
    }

    /* ── Sidebar mobile toggle ──────────────────────────────── */
    const sidebar = document.getElementById('dashSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle  = document.getElementById('topbarToggle');

    toggle?.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('open');
    });
    overlay?.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
    });

    /* ── Flash toast auto-dismiss ───────────────────────────── */
    document.querySelectorAll('.flash-close').forEach(btn => {
        btn.addEventListener('click', () => {
            const toast = btn.closest('.flash-toast');
            if (toast) { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 300); }
        });
    });
    setTimeout(() => {
        document.querySelectorAll('.flash-toast').forEach(t => {
            t.style.transition = 'opacity .3s'; t.style.opacity = '0';
            setTimeout(() => t.remove(), 300);
        });
    }, 4000);

});
</script>

</body>
</html>
