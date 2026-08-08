<?php
use App\Core\Auth;
use App\Core\Session;

$title    = $title ?? 'Admin Dashboard';
$page     = $page  ?? '';
$userName = Auth::name();
$initial  = strtoupper(substr($userName, 0, 1));

$flashSuccess = Session::flash('success');
$flashError   = Session::flash('error');

$nav = [
    ['page'=>'dashboard',   'icon'=>'bi-speedometer2',          'label'=>'Dashboard',    'url'=>'/admin/dashboard'],
    ['page'=>'users',       'icon'=>'bi-people-fill',           'label'=>'All Users',    'url'=>'/admin/users'],
    ['page'=>'students',    'icon'=>'bi-person-fill',           'label'=>'Students',     'url'=>'/admin/students'],
    ['page'=>'instructors', 'icon'=>'bi-person-video3',         'label'=>'Instructors',  'url'=>'/admin/instructors'],
    ['page'=>'courses',     'icon'=>'bi-collection-play-fill',  'label'=>'Courses',      'url'=>'/admin/courses'],
    ['page'=>'categories',  'icon'=>'bi-grid-fill',             'label'=>'Categories',   'url'=>'/admin/categories'],
    ['page'=>'certificates','icon'=>'bi-award-fill',              'label'=>'Certificates', 'url'=>'/admin/certificates'],
    ['page'=>'reports',     'icon'=>'bi-bar-chart-fill',        'label'=>'Reports',      'url'=>'/admin/reports'],
    ['page'=>'settings',    'icon'=>'bi-gear-fill',             'label'=>'Settings',     'url'=>'/admin/settings'],
    ['page'=>'profile',     'icon'=>'bi-person-circle',         'label'=>'Profile',      'url'=>'/admin/profile'],
    ['page'=>'logout',      'icon'=>'bi-box-arrow-right',      'label'=>'Logout',       'url'=>'/logout'],
];
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($title) ?> | BBA Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
<style>
:root{
    --adm-sidebar:#0d1117;
    --adm-sidebar-hover:rgba(255,255,255,.07);
    --adm-active:rgba(59,130,246,.22);
    --adm-active-border:#3b82f6;
    --adm-topbar:#161b22;
    --adm-bg:#0d1117;
    --adm-card:#161b22;
    --adm-border:#30363d;
    --adm-text:#c9d1d9;
    --adm-muted:#8b949e;
    --adm-primary:#3b82f6;
    --adm-w:260px;
    --adm-topbar-h:62px;
}
*{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{font-family:'Inter',sans-serif;background:var(--adm-bg);color:var(--adm-text);overflow-x:hidden;}
a{text-decoration:none;transition:.22s;}

/* Sidebar */
.adm-sidebar{position:fixed;top:0;left:0;bottom:0;width:var(--adm-w);background:var(--adm-sidebar);display:flex;flex-direction:column;z-index:500;overflow-y:auto;border-right:1px solid var(--adm-border);}
.adm-sidebar::-webkit-scrollbar{width:4px;}
.adm-sidebar::-webkit-scrollbar-thumb{background:var(--adm-border);border-radius:4px;}

.adm-brand{display:flex;align-items:center;gap:10px;padding:20px 18px 16px;border-bottom:1px solid var(--adm-border);text-decoration:none;}
.adm-brand-icon{width:38px;height:38px;border-radius:10px;background:var(--adm-primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;}
.adm-brand-name{font-family:'Poppins',sans-serif;font-size:.92rem;font-weight:800;color:#fff;line-height:1.1;}
.adm-brand-sub{font-size:.6rem;color:var(--adm-muted);}

.adm-nav{flex:1;padding:14px 10px;}
.adm-section-label{font-size:.65rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--adm-muted);padding:12px 10px 5px;}
.adm-link{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:9px;color:rgba(255,255,255,.6);font-size:.875rem;font-weight:500;transition:.2s;margin-bottom:2px;border-left:3px solid transparent;}
.adm-link i{font-size:1rem;width:18px;text-align:center;flex-shrink:0;}
.adm-link:hover{background:var(--adm-sidebar-hover);color:#fff;}
.adm-link.active{background:var(--adm-active);color:#fff;border-left-color:var(--adm-active-border);font-weight:600;}
.adm-link.active i{color:#93c5fd;}

.adm-sidebar-footer{padding:12px 10px;border-top:1px solid var(--adm-border);}
.adm-user-card{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:9px;background:rgba(255,255,255,.04);}
.adm-user-avatar{width:34px;height:34px;border-radius:50%;background:var(--adm-primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.85rem;font-weight:700;flex-shrink:0;}
.adm-user-name{font-size:.8rem;font-weight:700;color:#fff;line-height:1.2;}
.adm-user-role{font-size:.67rem;color:var(--adm-muted);}

/* Topbar */
.adm-topbar{position:fixed;top:0;left:var(--adm-w);right:0;height:var(--adm-topbar-h);background:var(--adm-topbar);border-bottom:1px solid var(--adm-border);z-index:400;display:flex;align-items:center;padding:0 24px;gap:14px;}
.adm-topbar-toggle{display:none;background:none;border:none;color:var(--adm-muted);font-size:1.4rem;cursor:pointer;line-height:1;}
.adm-topbar-title{font-family:'Poppins',sans-serif;font-size:.95rem;font-weight:700;color:#fff;flex:1;}
.adm-topbar-btn{width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.05);border:none;color:var(--adm-muted);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.95rem;transition:.2s;flex-shrink:0;}
.adm-topbar-btn:hover{background:rgba(59,130,246,.15);color:var(--adm-primary);}

/* Main */
.adm-main{margin-left:var(--adm-w);margin-top:var(--adm-topbar-h);min-height:calc(100vh - var(--adm-topbar-h));padding:28px;}

/* Cards */
.adm-card{background:var(--adm-card);border:1px solid var(--adm-border);border-radius:16px;overflow:hidden;}
.adm-card-header{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--adm-border);}
.adm-card-title{font-family:'Poppins',sans-serif;font-size:.93rem;font-weight:700;color:#fff;display:flex;align-items:center;gap:8px;margin:0;}
.adm-card-body{padding:20px;}

/* Overlay */
.adm-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:499;}

/* Flash */
.flash-wrapper{position:fixed;top:80px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;max-width:360px;width:100%;}
.flash-toast{background:var(--adm-card);border-radius:12px;box-shadow:0 8px 30px rgba(0,0,0,.5);padding:14px 18px;display:flex;align-items:center;gap:12px;border-left:4px solid transparent;}
.flash-toast.success{border-left-color:#22c55e;}
.flash-toast.error{border-left-color:#ef4444;}
.flash-message{font-size:.87rem;font-weight:600;color:#f0f6fc;flex:1;}
.flash-close{background:none;border:none;color:var(--adm-muted);cursor:pointer;font-size:1.1rem;line-height:1;}

@media(max-width:992px){
    .adm-sidebar{transform:translateX(-100%);transition:.3s;}
    .adm-sidebar.open{transform:translateX(0);}
    .adm-overlay.open{display:block;}
    .adm-topbar{left:0;}
    .adm-main{margin-left:0;padding:16px;}
    .adm-topbar-toggle{display:flex;}
}
</style>
</head>
<body>

<aside class="adm-sidebar" id="admSidebar">
    <a class="adm-brand" href="<?= BASE_URL ?>">
        <div class="adm-brand-icon"><i class="bi bi-shield-fill-check"></i></div>
        <div><div class="adm-brand-name">BBA Admin</div><div class="adm-brand-sub">Control Panel</div></div>
    </a>
    <nav class="adm-nav">
        <div class="adm-section-label">Main</div>
        <?php foreach($nav as $item): ?>
        <a href="<?= BASE_URL . $item['url'] ?>" class="adm-link <?= $page===$item['page']?'active':'' ?>">
            <i class="bi <?= $item['icon'] ?>"></i><?= $item['label'] ?>
        </a>
        <?php endforeach; ?>
        <div class="adm-section-label mt-2">Site</div>
        <a href="<?= BASE_URL ?>" class="adm-link" target="_blank"><i class="bi bi-box-arrow-up-right"></i>View Website</a>
    </nav>
    <div class="adm-sidebar-footer">
        <div class="adm-user-card">
            <div class="adm-user-avatar"><?= $initial ?></div>
            <div><div class="adm-user-name"><?= htmlspecialchars($userName) ?></div><div class="adm-user-role">Administrator</div></div>
        </div>
        <a href="<?= BASE_URL ?>/logout" class="adm-link mt-2" style="color:#f87171;"><i class="bi bi-box-arrow-right"></i>Sign Out</a>
    </div>
</aside>

<div class="adm-overlay" id="admOverlay"></div>

<header class="adm-topbar">
    <button class="adm-topbar-toggle" id="admToggle"><i class="bi bi-list"></i></button>
    <span class="adm-topbar-title"><?= htmlspecialchars($title) ?></span>
    <a href="<?= BASE_URL ?>/admin/users" class="adm-topbar-btn" title="Users"><i class="bi bi-people-fill"></i></a>
    <a href="<?= BASE_URL ?>/admin/settings" class="adm-topbar-btn" title="Settings"><i class="bi bi-gear-fill"></i></a>
    <div class="dropdown">
        <button class="adm-topbar-btn dropdown-toggle border-0" data-bs-toggle="dropdown" style="background:var(--adm-primary);color:#fff;width:34px;height:34px;border-radius:50%;font-weight:700;"><?= $initial ?></button>
        <ul class="dropdown-menu dropdown-menu-end border-0 shadow" style="background:#161b22;min-width:180px;border-radius:12px;padding:8px;">
            <li class="px-3 py-2" style="border-bottom:1px solid #30363d;margin-bottom:6px;">
                <div style="font-size:.85rem;font-weight:700;color:#f0f6fc;"><?= htmlspecialchars($userName) ?></div>
                <div style="font-size:.72rem;color:#8b949e;">Administrator</div>
            </li>
            <li><a class="dropdown-item rounded-2" href="<?= BASE_URL ?>/admin/profile" style="color:#c9d1d9;font-size:.85rem;"><i class="bi bi-person-circle me-2"></i>Profile</a></li>
            <li><a class="dropdown-item rounded-2" href="<?= BASE_URL ?>/admin/settings" style="color:#c9d1d9;font-size:.85rem;"><i class="bi bi-gear me-2"></i>Settings</a></li>
            <li><hr class="dropdown-divider" style="border-color:#30363d;"></li>
            <li><a class="dropdown-item rounded-2" href="<?= BASE_URL ?>/logout" style="color:#f87171;font-size:.85rem;"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
        </ul>
    </div>
</header>

<?php if($flashSuccess||$flashError): ?>
<div class="flash-wrapper">
    <?php if($flashSuccess): ?><div class="flash-toast success"><i class="bi bi-check-circle-fill text-success"></i><span class="flash-message"><?= htmlspecialchars($flashSuccess) ?></span><button class="flash-close">&times;</button></div><?php endif; ?>
    <?php if($flashError): ?><div class="flash-toast error"><i class="bi bi-x-circle-fill text-danger"></i><span class="flash-message"><?= htmlspecialchars($flashError) ?></span><button class="flash-close">&times;</button></div><?php endif; ?>
</div>
<?php endif; ?>

<main class="adm-main" id="admMain"><?= $content ?></main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
document.addEventListener('DOMContentLoaded',()=>{
    if(typeof AOS!=='undefined')AOS.init({duration:500,once:true,offset:30});
    const sb=document.getElementById('admSidebar'),ov=document.getElementById('admOverlay'),tg=document.getElementById('admToggle');
    tg?.addEventListener('click',()=>{sb.classList.toggle('open');ov.classList.toggle('open');});
    ov?.addEventListener('click',()=>{sb.classList.remove('open');ov.classList.remove('open');});
    document.querySelectorAll('.flash-close').forEach(b=>{b.addEventListener('click',()=>{const t=b.closest('.flash-toast');t.style.opacity='0';setTimeout(()=>t.remove(),300);});});
    setTimeout(()=>{document.querySelectorAll('.flash-toast').forEach(t=>{t.style.transition='opacity .3s';t.style.opacity='0';setTimeout(()=>t.remove(),300);});},4500);
});
</script>
</body></html>
