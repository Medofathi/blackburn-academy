<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Main Navigation
 * ---------------------------------------------------------------
 * Glass navbar, sticky, dark-mode aware.
 * All links wired to real routes.
 * ---------------------------------------------------------------
 */

use App\Core\Auth;

/* Current path for active-link detection */
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

/* Strip project sub-folder prefix (XAMPP sub-directory installs) */
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
if ($scriptDir && $scriptDir !== '/' && str_starts_with($currentPath, $scriptDir)) {
    $currentPath = substr($currentPath, strlen($scriptDir));
}
$currentPath = $currentPath ?: '/';

/**
 * Returns "active" when $path matches current URL.
 * Exact match for homepage, prefix match for everything else.
 */
function navActive(string $path, string $current): string
{
    if ($path === '/') {
        return $current === '/' ? 'active' : '';
    }
    return str_starts_with($current, $path) ? 'active' : '';
}

$isLoggedIn = Auth::check();
$userName   = $isLoggedIn ? Auth::name() : '';
$userRole   = $isLoggedIn ? Auth::role() : null;

$dashboardUrl = match ($userRole) {
    1 => BASE_URL . '/admin/dashboard',
    2 => BASE_URL . '/instructor/dashboard',
    default => BASE_URL . '/student/dashboard',
};

$categories = [
    ['label' => 'Accounting',              'icon' => 'bi-calculator-fill',               'slug' => 'accounting'],
    ['label' => 'Finance',                 'icon' => 'bi-cash-stack',                    'slug' => 'finance'],
    ['label' => 'Marketing',               'icon' => 'bi-megaphone-fill',                'slug' => 'marketing'],
    ['label' => 'Business Management',     'icon' => 'bi-briefcase-fill',                'slug' => 'business'],
    ['label' => 'Leadership',              'icon' => 'bi-people-fill',                   'slug' => 'leadership'],
    ['label' => 'Artificial Intelligence', 'icon' => 'bi-cpu-fill',                      'slug' => 'ai'],
    ['label' => 'Microsoft Excel',         'icon' => 'bi-file-earmark-spreadsheet-fill', 'slug' => 'excel'],
    ['label' => 'Entrepreneurship',        'icon' => 'bi-rocket-takeoff-fill',           'slug' => 'entrepreneurship'],
];
?>

<nav id="mainNavbar"
     class="navbar navbar-expand-lg fixed-top glass-navbar"
     role="navigation"
     aria-label="Main navigation">

    <div class="container">

        <!-- ── Logo ─────────────────────────────────────────── -->
        <a class="navbar-brand d-flex align-items-center gap-2"
           href="<?= BASE_URL ?>"
           aria-label="Blackburn Business Academy home">

            <img src="<?= BASE_URL ?>/public/assets/images/blackburn-academy-logo.png"
                 alt="Blackburn Business Academy logo"
                 class="navbar-logo-icon"
                 style="width:42px;height:42px;object-fit:contain;">

            <div class="lh-1">
                <div class="brand-name">Blackburn</div>
                <div class="brand-sub">Business Academy</div>
            </div>

        </a>

        <!-- ── Mobile toggle ─────────────────────────────────── -->
        <button class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <i class="bi bi-list fs-2" style="color:#2563eb;"></i>
        </button>

        <!-- ── Collapsible menu ──────────────────────────────── -->
        <div class="collapse navbar-collapse" id="navbarMenu">

            <!-- Nav links -->
            <ul class="navbar-nav mx-auto align-items-lg-center">

                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link <?= navActive('/', $currentPath) ?>"
                       href="<?= BASE_URL ?>">
                        Home
                    </a>
                </li>

                <!-- Courses mega-dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= navActive('/courses', $currentPath) ?>"
                       href="<?= BASE_URL ?>/courses"
                       role="button"
                       data-bs-toggle="dropdown"
                       data-bs-auto-close="true"
                       aria-expanded="false">
                        Courses
                    </a>

                    <div class="dropdown-menu navbar-mega-menu shadow-lg p-3">

                        <div class="row g-0">

                            <!-- Category links -->
                            <div class="col-lg-8">
                                <h6 class="dropdown-header text-uppercase mb-3">
                                    <i class="bi bi-grid-3x3-gap-fill me-1 text-primary"></i>
                                    Browse by Category
                                </h6>
                                <div class="row g-1">
                                    <?php foreach ($categories as $cat): ?>
                                        <div class="col-6">
                                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2"
                                               href="<?= BASE_URL ?>/courses?category=<?= urlencode($cat['slug']) ?>">
                                                <i class="bi <?= $cat['icon'] ?> text-primary" style="width:18px;"></i>
                                                <?= $cat['label'] ?>
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Right CTA column -->
                            <div class="col-lg-4 ps-lg-3 mt-3 mt-lg-0">
                                <div class="navbar-mega-cta">
                                    <div class="navbar-mega-cta-inner">
                                        <i class="bi bi-mortarboard-fill fs-2 text-primary mb-3 d-block"></i>
                                        <h6 class="fw-bold mb-1" style="color:#0f172a;">New to BBA?</h6>
                                        <p class="text-muted mb-3" style="font-size:.82rem;">
                                            Start with a free course today.
                                        </p>
                                        <a href="<?= BASE_URL ?>/register"
                                           class="btn btn-primary btn-sm w-100">
                                            Get Started Free
                                        </a>
                                        <a href="<?= BASE_URL ?>/courses"
                                           class="btn btn-outline-primary btn-sm w-100 mt-2">
                                            Browse All Courses
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </li>

                <!-- About -->
                <li class="nav-item">
                    <a class="nav-link <?= navActive('/about', $currentPath) ?>"
                       href="<?= BASE_URL ?>/about">
                        About
                    </a>
                </li>

                <!-- Contact -->
                <li class="nav-item">
                    <a class="nav-link <?= navActive('/contact', $currentPath) ?>"
                       href="<?= BASE_URL ?>/contact">
                        Contact
                    </a>
                </li>

            </ul>

            <!-- ── Right side controls ──────────────────────── -->
            <div class="d-flex align-items-center gap-2">

                <!-- Inline search (desktop) -->
                <form class="navbar-search-form d-none d-xl-flex"
                      action="<?= BASE_URL ?>/search"
                      method="GET">
                    <div class="navbar-search-wrap">
                        <i class="bi bi-search navbar-search-icon"></i>
                        <input type="text"
                               name="q"
                               class="navbar-search-input"
                               placeholder="Search courses…"
                               aria-label="Search courses">
                    </div>
                </form>

                <!-- Dark mode toggle -->
                <button id="theme-toggle"
                        class="btn btn-light btn-icon-round"
                        title="Toggle dark mode"
                        aria-label="Toggle dark mode">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>

                <?php if (!$isLoggedIn): ?>

                    <!-- Guest: Login + Register -->
                    <a href="<?= BASE_URL ?>/login"
                       class="btn btn-outline-primary d-none d-md-inline-flex">
                        Login
                    </a>
                    <a href="<?= BASE_URL ?>/register"
                       class="btn btn-primary">
                        Get Started
                    </a>

                <?php else: ?>

                    <!-- Logged in: user menu -->
                    <div class="dropdown bba-profile-dropdown">

                        <button class="bba-avatar-btn"
                                id="navProfileBtn"
                                type="button"
                                data-bs-toggle="dropdown"
                                data-bs-offset="0,8"
                                aria-expanded="false"
                                aria-haspopup="true">
                            <div class="bba-avatar-ring">
                                <?= strtoupper(substr($userName, 0, 1)) ?>
                            </div>
                            <span class="bba-avatar-name d-none d-md-inline">
                                <?= htmlspecialchars(explode(' ', $userName)[0]) ?>
                            </span>
                            <i class="bi bi-chevron-down bba-avatar-chevron d-none d-md-inline"></i>
                        </button>

                        <div class="dropdown-menu dropdown-menu-end bba-profile-menu"
                             aria-labelledby="navProfileBtn">

                            <!-- Header -->
                            <div class="bba-menu-header">
                                <div class="bba-menu-avatar">
                                    <?= strtoupper(substr($userName, 0, 1)) ?>
                                </div>
                                <div class="bba-menu-info">
                                    <div class="bba-menu-name"><?= htmlspecialchars($userName) ?></div>
                                    <div class="bba-menu-role">
                                        <?php
                                        $roleLabel = match($userRole) {
                                            1 => '<i class="bi bi-shield-fill-check me-1"></i>Administrator',
                                            2 => '<i class="bi bi-person-video3 me-1"></i>Instructor',
                                            default => '<i class="bi bi-mortarboard-fill me-1"></i>Student Account',
                                        };
                                        echo $roleLabel;
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <div class="bba-menu-divider"></div>

                            <?php
                            $menuItems = match($userRole) {
                                1 => [ // Admin
                                    ['url' => $dashboardUrl, 'icon' => 'bi-speedometer2', 'label' => 'Dashboard', 'bg' => 'rgba(37,99,235,.12)', 'color' => '#2563eb'],
                                    ['url' => BASE_URL . '/admin/users', 'icon' => 'bi-people-fill', 'label' => 'Manage Users', 'bg' => 'rgba(99,102,241,.12)', 'color' => '#6366f1'],
                                    ['url' => BASE_URL . '/admin/reports', 'icon' => 'bi-bar-chart-fill', 'label' => 'Reports', 'bg' => 'rgba(245,158,11,.12)', 'color' => '#f59e0b'],
                                    ['url' => BASE_URL . '/admin/settings', 'icon' => 'bi-gear-fill', 'label' => 'Settings', 'bg' => 'rgba(124,58,237,.12)', 'color' => '#7c3aed'],
                                    ['url' => BASE_URL . '/profile', 'icon' => 'bi-person-circle', 'label' => 'Profile', 'bg' => 'rgba(99,102,241,.12)', 'color' => '#6366f1'],
                                ],
                                2 => [ // Instructor
                                    ['url' => $dashboardUrl, 'icon' => 'bi-speedometer2', 'label' => 'Dashboard', 'bg' => 'rgba(37,99,235,.12)', 'color' => '#2563eb'],
                                    ['url' => BASE_URL . '/instructor/courses', 'icon' => 'bi-collection-play-fill', 'label' => 'My Courses', 'bg' => 'rgba(16,185,129,.12)', 'color' => '#10b981'],
                                    ['url' => BASE_URL . '/instructor/courses/create', 'icon' => 'bi-plus-square-fill', 'label' => 'Create Course', 'bg' => 'rgba(6,182,212,.12)', 'color' => '#06b6d4'],
                                    ['url' => BASE_URL . '/profile', 'icon' => 'bi-person-circle', 'label' => 'Profile', 'bg' => 'rgba(99,102,241,.12)', 'color' => '#6366f1'],
                                    ['url' => BASE_URL . '/account-settings', 'icon' => 'bi-shield-lock-fill', 'label' => 'Account Settings', 'bg' => 'rgba(124,58,237,.12)', 'color' => '#7c3aed'],
                                ],
                                default => [ // Student / default
                                    ['url' => $dashboardUrl, 'icon' => 'bi-speedometer2', 'label' => 'Dashboard', 'bg' => 'rgba(37,99,235,.12)', 'color' => '#2563eb'],
                                    ['url' => BASE_URL . '/my-courses', 'icon' => 'bi-collection-play-fill', 'label' => 'My Courses', 'bg' => 'rgba(16,185,129,.12)', 'color' => '#10b981'],
                                    ['url' => BASE_URL . '/student/certificates', 'icon' => 'bi-award-fill', 'label' => 'Certificates', 'bg' => 'rgba(245,158,11,.12)', 'color' => '#f59e0b'],
                                    ['url' => BASE_URL . '/profile', 'icon' => 'bi-person-circle', 'label' => 'Profile', 'bg' => 'rgba(99,102,241,.12)', 'color' => '#6366f1'],
                                    ['url' => BASE_URL . '/account-settings', 'icon' => 'bi-shield-lock-fill', 'label' => 'Account Settings', 'bg' => 'rgba(124,58,237,.12)', 'color' => '#7c3aed'],
                                    ['url' => BASE_URL . '/student/notifications', 'icon' => 'bi-bell-fill', 'label' => 'Notifications', 'bg' => 'rgba(239,68,68,.12)', 'color' => '#ef4444'],
                                    ['url' => BASE_URL . '/student/wishlist', 'icon' => 'bi-heart-fill', 'label' => 'Wishlist', 'bg' => 'rgba(236,72,153,.12)', 'color' => '#ec4899'],
                                    ['url' => BASE_URL . '/student/downloads', 'icon' => 'bi-download', 'label' => 'Downloads', 'bg' => 'rgba(6,182,212,.12)', 'color' => '#06b6d4'],
                                    ['url' => BASE_URL . '/contact', 'icon' => 'bi-question-circle-fill', 'label' => 'Help Center', 'bg' => 'rgba(100,116,139,.12)', 'color' => '#64748b'],
                                ],
                            };

                            foreach ($menuItems as $item): ?>
                                <a class="bba-menu-item" href="<?= $item['url'] ?>">
                                    <span class="bba-menu-icon" style="background:<?= $item['bg'] ?>;color:<?= $item['color'] ?>;"><i class="bi <?= $item['icon'] ?>"></i></span>
                                    <span class="bba-menu-label"><?= $item['label'] ?></span>
                                </a>
                            <?php endforeach; ?>

                            <div class="bba-menu-divider"></div>

                            <a class="bba-menu-item bba-menu-item--danger" href="<?= BASE_URL ?>/logout">
                                <span class="bba-menu-icon" style="background:rgba(239,68,68,.12);color:#ef4444;"><i class="bi bi-box-arrow-right"></i></span>
                                <span class="bba-menu-label">Sign Out</span>
                            </a>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</nav>

<!-- Spacer so content doesn't hide under fixed navbar -->
<div class="navbar-spacer"></div>

<style>
/* ── Navbar tokens ──────────────────────────────────────────── */
#mainNavbar {
    padding: 12px 0;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    background: rgba(255,255,255,.92);
    border-bottom: 1px solid rgba(226,232,240,.7);
    transition: .3s ease;
}
#mainNavbar.scrolled {
    padding: 8px 0;
    box-shadow: 0 4px 24px rgba(0,0,0,.09);
    background: rgba(255,255,255,.98);
}

/* Logo */
.navbar-logo-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    background: #dbeafe;
    color: #2563eb;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
.brand-name { font-family:'Poppins',sans-serif; font-size:1rem; font-weight:800; color:#0f172a; line-height:1.1; }
.brand-sub  { font-size:.65rem; color:#64748b; font-weight:500; }

/* Nav links */
.nav-link { font-weight:600; font-size:.9rem; color:#334155 !important; padding:8px 14px !important; border-radius:8px; transition:.22s; }
.nav-link:hover, .nav-link.active { color:#2563eb !important; background:#dbeafe; }

/* Mega menu */
.navbar-mega-menu {
    width: 640px;
    border: none;
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,.15);
}
.navbar-mega-cta { height:100%; }
.navbar-mega-cta-inner { background:#f8fafc; border-radius:14px; padding:20px; height:100%; display:flex; flex-direction:column; justify-content:center; }

/* Right controls */
.btn-icon-round { width:38px; height:38px; border-radius:50%; padding:0; display:flex; align-items:center; justify-content:center; flex-shrink:0; }

/* Inline search */
.navbar-search-wrap { display:flex; align-items:center; background:#f1f5f9; border:1.5px solid #e2e8f0; border-radius:50px; padding:0 16px; transition:.25s; }
.navbar-search-wrap:focus-within { border-color:#2563eb; background:#fff; box-shadow:0 0 0 3px rgba(37,99,235,.1); }
.navbar-search-icon { color:#94a3b8; font-size:.85rem; flex-shrink:0; }
.navbar-search-input { border:none; outline:none; background:transparent; font-size:.85rem; padding:8px 10px; width:190px; color:#334155; }
.navbar-search-input::placeholder { color:#94a3b8; }

/* User avatar */
.navbar-user-avatar { width:26px; height:26px; border-radius:50%; background:rgba(255,255,255,.25); color:#fff; display:flex; align-items:center; justify-content:center; font-size:.75rem; font-weight:700; flex-shrink:0; }

/* Spacer */
.navbar-spacer { height: 72px; }

/* Dark mode */
[data-bs-theme="dark"] #mainNavbar { background:rgba(13,17,23,.92); border-bottom-color:rgba(48,54,61,.7); }
[data-bs-theme="dark"] #mainNavbar.scrolled { background:rgba(13,17,23,.98); }
[data-bs-theme="dark"] .nav-link { color:#c9d1d9 !important; }
[data-bs-theme="dark"] .nav-link:hover, [data-bs-theme="dark"] .nav-link.active { color:#58a6ff !important; background:rgba(88,166,255,.1); }
[data-bs-theme="dark"] .brand-name { color:#f0f6fc; }
[data-bs-theme="dark"] .brand-sub  { color:#8b949e; }
[data-bs-theme="dark"] .navbar-logo-icon { background:rgba(88,166,255,.15); color:#58a6ff; }
[data-bs-theme="dark"] .navbar-search-wrap { background:#161b22; border-color:#30363d; }
[data-bs-theme="dark"] .navbar-search-wrap:focus-within { border-color:#58a6ff; }
[data-bs-theme="dark"] .navbar-search-input { color:#f0f6fc; }
[data-bs-theme="dark"] .navbar-mega-menu { background:#161b22; }
[data-bs-theme="dark"] .navbar-mega-cta-inner { background:#0d1117; }
[data-bs-theme="dark"] .navbar-mega-cta-inner h6 { color:#f0f6fc; }
[data-bs-theme="dark"] .navbar-mega-cta-inner p  { color:#8b949e; }
[data-bs-theme="dark"] .dropdown-menu { background:#161b22; border:1px solid #30363d; }
[data-bs-theme="dark"] .dropdown-item { color:#c9d1d9; }
[data-bs-theme="dark"] .dropdown-item:hover { background:rgba(88,166,255,.1); color:#58a6ff; }

/* Mobile */
@media (max-width:992px) {
    .navbar-collapse { background:#fff; border-radius:16px; box-shadow:0 16px 50px rgba(0,0,0,.14); padding:16px; margin-top:10px; }
    .navbar-mega-menu { width:100%; border-radius:14px; }
    [data-bs-theme="dark"] .navbar-collapse { background:#161b22; }
}

/* ── BBA Profile Dropdown (shared) ── */
.bba-avatar-btn {
    display: flex; align-items: center; gap: 8px;
    background: #2563eb; border: none; border-radius: 50px;
    padding: 5px 14px 5px 5px;
    cursor: pointer; transition: .25s; outline: none;
}
.bba-avatar-btn:hover  { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37,99,235,.35); }
.bba-avatar-btn:focus  { box-shadow: 0 0 0 3px rgba(37,99,235,.35); }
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
    border: none !important; border-radius: 18px !important;
    box-shadow: 0 20px 60px rgba(0,0,0,.18) !important;
    background: #fff;
    animation: bbaMenuIn .22s cubic-bezier(.4,0,.2,1) both;
    transform-origin: top right;
}
.bba-profile-menu.show {
    display: block;
}
@keyframes bbaMenuIn {
    from { opacity: 0; transform: scale(.94) translateY(-6px); }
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
    background: linear-gradient(135deg,#2563eb,#4f46e5); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; font-weight: 800; flex-shrink: 0;
    font-family: 'Poppins', sans-serif;
}
.bba-menu-name { font-size: .9rem; font-weight: 700; color: #0f172a; line-height: 1.2; font-family: 'Poppins', sans-serif; }
.bba-menu-role { font-size: .73rem; color: #2563eb; font-weight: 600; margin-top: 2px; }
.bba-menu-divider { height: 1px; background: #f1f5f9; margin: 6px 4px; }
.bba-menu-item {
    display: flex; align-items: center; gap: 11px;
    padding: 8px 10px; border-radius: 10px;
    text-decoration: none; color: #334155;
    font-size: .875rem; font-weight: 500; transition: .2s; margin-bottom: 2px;
}
.bba-menu-item:hover             { background: #f8fafc; color: #2563eb; transform: translateX(3px); }
.bba-menu-item--danger           { color: #ef4444; }
.bba-menu-item--danger:hover     { background: #fff5f5; color: #dc2626; }
.bba-menu-icon {
    width: 32px; height: 32px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: .88rem; flex-shrink: 0; transition: .2s;
}
.bba-menu-item:hover .bba-menu-icon { transform: scale(1.1); }

/* dark */
[data-bs-theme="dark"] .bba-profile-menu   { background: #1e2533; box-shadow: 0 20px 60px rgba(0,0,0,.5) !important; border: 1px solid #30363d !important; }
[data-bs-theme="dark"] .bba-menu-header    { background: linear-gradient(135deg,rgba(37,99,235,.15),rgba(79,70,229,.1)); }
[data-bs-theme="dark"] .bba-menu-name      { color: #f0f6fc; }
[data-bs-theme="dark"] .bba-menu-divider   { background: #30363d; }
[data-bs-theme="dark"] .bba-menu-item      { color: #c9d1d9; }
[data-bs-theme="dark"] .bba-menu-item:hover{ background: rgba(255,255,255,.05); color: #58a6ff; }
[data-bs-theme="dark"] .bba-menu-item--danger      { color: #f87171; }
[data-bs-theme="dark"] .bba-menu-item--danger:hover{ background: rgba(239,68,68,.08); color: #f87171; }

@media (max-width:576px) {
    .bba-profile-menu { min-width: 240px; }
    .bba-avatar-btn   { padding: 5px; border-radius: 50%; }
}
</style>
