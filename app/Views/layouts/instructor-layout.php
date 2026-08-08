<?php

use App\Core\Auth;
use App\Core\Session;

$title    = $title ?? 'Instructor Dashboard';
$page     = $page  ?? '';
$userName = Auth::name();
$userEmail= Auth::email();
$initial  = strtoupper(substr($userName, 0, 1));

$flashSuccess = Session::flash('success');
$flashError   = Session::flash('error');

$navItems = [
    ['page'=>'dashboard',    'icon'=>'bi-speedometer2',         'label'=>'Dashboard',     'url'=>'/instructor/dashboard'],
    ['page'=>'courses',      'icon'=>'bi-collection-play-fill', 'label'=>'My Courses',    'url'=>'/instructor/courses'],
    ['page'=>'create-course','icon'=>'bi-plus-circle-fill',     'label'=>'Create Course', 'url'=>'/instructor/create-course'],
    ['page'=>'students',     'icon'=>'bi-people-fill',          'label'=>'My Students',   'url'=>'/instructor/students'],
    ['page'=>'profile',      'icon'=>'bi-person-circle',        'label'=>'Profile',       'url'=>'/instructor/profile'],
    ['page'=>'settings',     'icon'=>'bi-gear-fill',            'label'=>'Settings',      'url'=>'/instructor/settings'],
];
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($title) ?> | BBA Instructor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/style.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/components.css">
<script>
    window.BASE_URL = '<?= BASE_URL ?>';
    window.CSRF_TOKEN = '<?= \App\Core\Session::csrf() ?>';
</script>
<style>
:root{--ins-w:260px;--ins-topbar-h:64px;--ins-sidebar:#0f172a;--ins-hover:rgba(255,255,255,.07);--ins-active:rgba(16,185,129,.2);--ins-active-border:#10b981;--ins-primary:#10b981;}
*{box-sizing:border-box;}
body{font-family:'Inter',sans-serif;background:#f1f5f9;overflow-x:hidden;}
a{text-decoration:none;transition:.22s;}

/* Sidebar */
.ins-sidebar{position:fixed;top:0;left:0;bottom:0;width:var(--ins-w);background:var(--ins-sidebar);display:flex;flex-direction:column;z-index:500;overflow-y:auto;}
.ins-sidebar::-webkit-scrollbar{width:4px;}
.ins-sidebar::-webkit-scrollbar-thumb{background:rgba(255,255,255,.1);border-radius:4px;}
.ins-brand{display:flex;align-items:center;gap:10px;padding:20px 18px 16px;border-bottom:1px solid rgba(255,255,255,.06);text-decoration:none;}
.ins-brand-icon{width:38px;height:38px;border-radius:10px;background:var(--ins-primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;}
.ins-brand-name{font-family:'Poppins',sans-serif;font-size:.95rem;font-weight:800;color:#fff;line-height:1.1;}
.ins-brand-sub{font-size:.6rem;color:rgba(255,255,255,.4);}
.ins-nav{flex:1;padding:14px 10px;}
.ins-section-label{font-size:.65rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.3);padding:12px 10px 5px;}
.ins-link{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:9px;color:rgba(255,255,255,.6);font-size:.88rem;font-weight:500;transition:.2s;margin-bottom:2px;border-left:3px solid transparent;}
.ins-link i{font-size:1rem;width:18px;text-align:center;flex-shrink:0;}
.ins-link:hover{background:var(--ins-hover);color:#fff;}
.ins-link.active{background:var(--ins-active);color:#fff;border-left-color:var(--ins-active-border);font-weight:600;}
.ins-link.active i{color:#6ee7b7;}
.ins-footer{padding:12px 10px;border-top:1px solid rgba(255,255,255,.06);}
.ins-user-card{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:9px;background:rgba(255,255,255,.04);}
.ins-user-avatar{width:34px;height:34px;border-radius:50%;background:var(--ins-primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.85rem;font-weight:700;flex-shrink:0;}
.ins-user-name{font-size:.8rem;font-weight:700;color:#fff;line-height:1.2;}
.ins-user-email{font-size:.67rem;color:rgba(255,255,255,.35);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:160px;}

/* Topbar */
.ins-topbar{position:fixed;top:0;left:var(--ins-w);right:0;height:var(--ins-topbar-h);background:#fff;border-bottom:1px solid #e2e8f0;z-index:400;display:flex;align-items:center;padding:0 24px;gap:14px;}
.ins-topbar-toggle{display:none;background:none;border:none;font-size:1.4rem;color:#64748b;cursor:pointer;}
.ins-topbar-title{font-family:'Poppins',sans-serif;font-size:.95rem;font-weight:700;color:#0f172a;flex:1;}
.ins-topbar-btn{width:36px;height:36px;border-radius:50%;background:#f1f5f9;border:none;color:#64748b;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.95rem;transition:.2s;flex-shrink:0;}
.ins-topbar-btn:hover{background:#d1fae5;color:var(--ins-primary);}
.ins-topbar-avatar{width:36px;height:36px;border-radius:50%;background:var(--ins-primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.88rem;font-weight:700;cursor:pointer;flex-shrink:0;}

/* Main */
.ins-main{margin-left:var(--ins-w);margin-top:var(--ins-topbar-h);min-height:calc(100vh - var(--ins-topbar-h));padding:28px;}

/* Overlay */
.ins-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:499;}

/* Cards */
.ins-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;}
.ins-card-header{display:flex;align-items:center;justify-content:space-between;padding:15px 20px;border-bottom:1px solid #f1f5f9;}
.ins-card-title{font-family:'Poppins',sans-serif;font-size:.92rem;font-weight:700;color:#0f172a;display:flex;align-items:center;gap:8px;margin:0;}
.ins-card-body{padding:20px;}

/* Flash */
.flash-wrapper{position:fixed;top:80px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;max-width:360px;width:100%;}
.flash-toast{background:#fff;border-radius:12px;box-shadow:0 8px 30px rgba(0,0,0,.14);padding:14px 18px;display:flex;align-items:center;gap:12px;border-left:4px solid transparent;}
.flash-toast.success{border-left-color:#10b981;}
.flash-toast.error{border-left-color:#ef4444;}
.flash-message{font-size:.87rem;font-weight:600;color:#0f172a;flex:1;}
.flash-close{background:none;border:none;color:#94a3b8;cursor:pointer;font-size:1.1rem;line-height:1;}

/* Stat cards */
.ins-stat-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:20px;transition:.28s;}
.ins-stat-card:hover{transform:translateY(-4px);box-shadow:0 10px 30px rgba(0,0,0,.08);}
.ins-stat-icon{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;margin-bottom:12px;}
.ins-stat-value{font-family:'Poppins',sans-serif;font-size:1.75rem;font-weight:800;color:#0f172a;line-height:1;}
.ins-stat-label{font-size:.78rem;font-weight:600;color:#64748b;margin-top:5px;}
.ins-stat-change{font-size:.72rem;color:#10b981;margin-top:3px;}

@media(max-width:992px){
    .ins-sidebar{transform:translateX(-100%);transition:.3s;}
    .ins-sidebar.open{transform:translateX(0);}
    .ins-overlay.open{display:block;}
    .ins-topbar{left:0;}
    .ins-main{margin-left:0;padding:16px;}
    .ins-topbar-toggle{display:flex;}
}
</style>
</head>
<body>

<aside class="ins-sidebar" id="insSidebar">
    <a class="ins-brand" href="<?= BASE_URL ?>">
        <div class="ins-brand-icon"><i class="bi bi-person-video3"></i></div>
        <div><div class="ins-brand-name">BBA Instructor</div><div class="ins-brand-sub">Teaching Portal</div></div>
    </a>
    <nav class="ins-nav">
        <div class="ins-section-label">Navigation</div>
        <?php foreach($navItems as $item): ?>
        <a href="<?= BASE_URL . $item['url'] ?>" class="ins-link <?= $page===$item['page']?'active':'' ?>">
            <i class="bi <?= $item['icon'] ?>"></i><?= $item['label'] ?>
        </a>
        <?php endforeach; ?>
        <div class="ins-section-label mt-2">Account</div>
        <a href="<?= BASE_URL ?>/account-settings" class="ins-link <?= $page==='account-settings'?'active':'' ?>">
            <i class="bi bi-shield-lock-fill"></i>Account Settings
        </a>
        <div class="ins-section-label mt-2">Site</div>
        <a href="<?= BASE_URL ?>" class="ins-link" target="_blank"><i class="bi bi-house-fill"></i>View Website</a>
        <a href="<?= BASE_URL ?>/courses" class="ins-link"><i class="bi bi-grid-3x3-gap-fill"></i>Browse Courses</a>
    </nav>
    <div class="ins-footer">
        <div class="ins-user-card">
            <div class="ins-user-avatar"><?= $initial ?></div>
            <div style="min-width:0;">
                <div class="ins-user-name"><?= htmlspecialchars($userName) ?></div>
                <div class="ins-user-email"><?= htmlspecialchars($userEmail) ?></div>
            </div>
        </div>
        <a href="<?= BASE_URL ?>/logout" class="ins-link mt-2" style="color:#f87171;"><i class="bi bi-box-arrow-right"></i>Sign Out</a>
    </div>
</aside>

<div class="ins-overlay" id="insOverlay"></div>

<header class="ins-topbar">
    <button class="ins-topbar-toggle" id="insToggle"><i class="bi bi-list"></i></button>
    <span class="ins-topbar-title"><?= htmlspecialchars($title) ?></span>
    <button class="ins-topbar-btn" id="theme-toggle" title="Toggle dark mode"><i class="bi bi-moon-stars-fill"></i></button>
    <a href="<?= BASE_URL ?>/instructor/create-course" class="ins-topbar-btn" title="Create Course" style="background:#d1fae5;color:var(--ins-primary);"><i class="bi bi-plus-lg"></i></a>
    <div class="dropdown">
        <div class="ins-topbar-avatar dropdown-toggle" data-bs-toggle="dropdown" role="button">
            <?= $initial ?>
        </div>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2" style="min-width:210px;">
            <li class="px-3 py-2 border-bottom mb-1">
                <div class="fw-bold" style="font-size:.9rem;color:#0f172a;"><?= htmlspecialchars($userName) ?></div>
                <div class="text-muted" style="font-size:.74rem;">Instructor Account</div>
            </li>
            <li><a class="dropdown-item rounded-3" href="<?= BASE_URL ?>/account-settings"><i class="bi bi-shield-lock-fill me-2 text-primary"></i>Account Settings</a></li>
            <li><a class="dropdown-item rounded-3" href="<?= BASE_URL ?>/instructor/settings"><i class="bi bi-gear me-2 text-muted"></i>Settings</a></li>
            <li><a class="dropdown-item rounded-3" href="<?= BASE_URL ?>/instructor/profile"><i class="bi bi-person-circle me-2" style="color:#10b981;"></i>Profile</a></li>
            <li><hr class="dropdown-divider my-1"></li>
            <li><a class="dropdown-item rounded-3 text-danger" href="<?= BASE_URL ?>/logout"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
        </ul>
    </div>
</header>

<?php if($flashSuccess||$flashError): ?>
<div class="flash-wrapper">
    <?php if($flashSuccess): ?><div class="flash-toast success"><i class="bi bi-check-circle-fill text-success"></i><span class="flash-message"><?= htmlspecialchars($flashSuccess) ?></span><button class="flash-close">&times;</button></div><?php endif; ?>
    <?php if($flashError): ?><div class="flash-toast error"><i class="bi bi-x-circle-fill text-danger"></i><span class="flash-message"><?= htmlspecialchars($flashError) ?></span><button class="flash-close">&times;</button></div><?php endif; ?>
</div>
<?php endif; ?>

<main class="ins-main"><?= $content ?></main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="<?= BASE_URL ?>/public/assets/js/theme.js"></script>
<script src="<?= BASE_URL ?>/public/assets/js/app.js"></script>
<script>
document.addEventListener('DOMContentLoaded',()=>{
    if(typeof AOS!=='undefined')AOS.init({duration:550,once:true,offset:30});
    const sb=document.getElementById('insSidebar'),ov=document.getElementById('insOverlay'),tg=document.getElementById('insToggle');
    tg?.addEventListener('click',()=>{sb.classList.toggle('open');ov.classList.toggle('open');});
    ov?.addEventListener('click',()=>{sb.classList.remove('open');ov.classList.remove('open');});
    document.querySelectorAll('.flash-close').forEach(b=>{b.addEventListener('click',()=>{const t=b.closest('.flash-toast');t.style.opacity='0';setTimeout(()=>t.remove(),300);});});
    setTimeout(()=>{document.querySelectorAll('.flash-toast').forEach(t=>{t.style.transition='opacity .3s';t.style.opacity='0';setTimeout(()=>t.remove(),300);});},4500);
});
</script>
</body>
</html>
