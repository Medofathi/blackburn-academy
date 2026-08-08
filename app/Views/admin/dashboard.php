<?php
$stats          = $stats          ?? ['students'=>0,'instructors'=>0,'courses'=>0,'certificates'=>0,'revenue'=>0];
$recentStudents = $recentStudents ?? [];
?>

<!-- Welcome -->
<div class="adm-welcome mb-4" data-aos="fade-down">
    <div>
        <h1 class="adm-welcome-title">Welcome back, <?= htmlspecialchars(explode(' ', \App\Core\Auth::name())[0]) ?> 👋</h1>
        <p class="adm-welcome-sub">Here's what's happening at Blackburn Business Academy today.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="<?= BASE_URL ?>/admin/courses" class="btn btn-sm" style="background:#3b82f6;color:#fff;border-radius:8px;font-weight:600;"><i class="bi bi-plus-lg me-1"></i>Add Course</a>
        <a href="<?= BASE_URL ?>/admin/users"   class="btn btn-sm" style="background:rgba(255,255,255,.08);color:#fff;border-radius:8px;font-weight:600;border:1px solid #30363d;"><i class="bi bi-people me-1"></i>Manage Users</a>
    </div>
</div>

<!-- Stat cards -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total Users',       'value'=>$stats['total_users'],      'icon'=>'bi-people-fill',          'color'=>'#3b82f6', 'bg'=>'rgba(59,130,246,.15)',  'change'=>'+2% this month'],
        ['label'=>'Students',          'value'=>$stats['students'],         'icon'=>'bi-person-fill',          'color'=>'#10b981', 'bg'=>'rgba(16,185,129,.15)',  'change'=>'+8% this month'],
        ['label'=>'Instructors',       'value'=>$stats['instructors'],      'icon'=>'bi-person-video3',        'color'=>'#f59e0b', 'bg'=>'rgba(245,158,11,.15)',  'change'=>'Active teachers'],
        ['label'=>'Total Courses',     'value'=>$stats['total_courses'],    'icon'=>'bi-collection-play-fill', 'color'=>'#a78bfa', 'bg'=>'rgba(167,139,250,.15)', 'change'=>'All courses'],
        ['label'=>'Published Courses', 'value'=>$stats['published_courses'],'icon'=>'bi-bookmark-check-fill','color'=>'#34d399','bg'=>'rgba(52,211,153,.15)','change'=>'Live now'],
        ['label'=>'Enrollments',       'value'=>$stats['enrollments'],      'icon'=>'bi-person-badge-fill',    'color'=>'#60a5fa', 'bg'=>'rgba(96,165,250,.15)',  'change'=>'Total enrollments'],
        ['label'=>'Revenue (AUD)',     'value'=>'$'.number_format($stats['revenue'],0),'icon'=>'bi-currency-dollar','color'=>'#38bdf8','bg'=>'rgba(56,189,248,.15)','change'=>'Estimated'],
    ];
    foreach($cards as $i=>$c): ?>
    <div class="col-6 col-xl" data-aos="fade-up" data-aos-delay="<?= $i*50 ?>">
        <div class="adm-stat-card">
            <div class="adm-stat-icon" style="background:<?= $c['bg'] ?>;color:<?= $c['color'] ?>;"><i class="bi <?= $c['icon'] ?>"></i></div>
            <div class="adm-stat-value"><?= $c['value'] ?></div>
            <div class="adm-stat-label"><?= $c['label'] ?></div>
            <div class="adm-stat-change"><?= $c['change'] ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Quick actions + recent students -->
<div class="row g-4 mb-4">

    <!-- Quick actions -->
    <div class="col-lg-4" data-aos="fade-up">
        <div class="adm-card h-100">
            <div class="adm-card-header">
                <h5 class="adm-card-title"><i class="bi bi-lightning-fill" style="color:#f59e0b;"></i>Quick Actions</h5>
            </div>
            <div class="adm-card-body p-2">
                <?php
                $actions = [
                    [BASE_URL.'/admin/users',      'bi-person-plus-fill',          '#3b82f6', 'Add New User'],
                    [BASE_URL.'/admin/courses',     'bi-collection-play-fill',      '#10b981', 'Manage Courses'],
                    [BASE_URL.'/admin/categories',  'bi-grid-fill',                 '#f59e0b', 'Edit Categories'],
                    [BASE_URL.'/admin/students',    'bi-mortarboard-fill',          '#a78bfa', 'View Students'],
                    [BASE_URL.'/admin/instructors', 'bi-person-video3',             '#34d399', 'View Instructors'],
                    [BASE_URL.'/admin/reports',     'bi-bar-chart-fill',            '#f87171', 'View Reports'],
                    [BASE_URL.'/admin/settings',    'bi-gear-fill',                 '#94a3b8', 'Website Settings'],
                ];
                foreach($actions as $a): ?>
                <a href="<?= $a[0] ?>" class="adm-quick-btn">
                    <div class="adm-quick-icon" style="background:<?= $a[2] ?>18;color:<?= $a[2] ?>;"><i class="bi <?= $a[1] ?>"></i></div>
                    <span><?= $a[3] ?></span>
                    <i class="bi bi-chevron-right ms-auto" style="font-size:.72rem;color:#30363d;"></i>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Recent students -->
    <div class="col-lg-8" data-aos="fade-up" data-aos-delay="60">
        <div class="adm-card h-100">
            <div class="adm-card-header">
                <h5 class="adm-card-title"><i class="bi bi-person-fill" style="color:#3b82f6;"></i>Recent Students</h5>
                <a href="<?= BASE_URL ?>/admin/students" style="font-size:.82rem;color:#3b82f6;font-weight:600;">View All</a>
            </div>
            <div class="adm-card-body p-0">
                <?php if(empty($recentStudents)): ?>
                <div class="text-center py-5" style="color:#8b949e;">
                    <i class="bi bi-people fs-1 d-block mb-2 opacity-50"></i>No students yet
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="adm-table">
                        <thead><tr><th>Student</th><th>Email</th><th>Status</th><th>Joined</th></tr></thead>
                        <tbody>
                        <?php foreach($recentStudents as $s): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="adm-avatar"><?= strtoupper(substr($s['first_name']??'S',0,1)) ?></div>
                                    <span><?= htmlspecialchars(($s['first_name']??'').' '.($s['last_name']??'')) ?></span>
                                </div>
                            </td>
                            <td style="color:#8b949e;font-size:.82rem;"><?= htmlspecialchars($s['email']??'') ?></td>
                            <td><span class="adm-badge adm-badge-<?= $s['status']??'active' ?>"><?= ucfirst($s['status']??'active') ?></span></td>
                            <td style="color:#8b949e;font-size:.82rem;"><?= date('M d, Y',strtotime($s['created_at']??'now')) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4" data-aos="fade-up">
        <div class="adm-card h-100">
            <div class="adm-card-header">
                <h5 class="adm-card-title"><i class="bi bi-collection-play-fill" style="color:#3b82f6;"></i>Latest Courses</h5>
                <a href="<?= BASE_URL ?>/admin/courses" style="font-size:.82rem;color:#3b82f6;font-weight:600;">View All</a>
            </div>
            <div class="adm-card-body p-0">
                <?php if (empty($latestCourses)): ?>
                    <div class="text-center py-5" style="color:#8b949e;"><i class="bi bi-collection-play fs-1 d-block mb-2 opacity-50"></i>No courses found.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="adm-table">
                            <thead><tr><th>Course</th><th>Status</th></tr></thead>
                            <tbody>
                            <?php foreach ($latestCourses as $course): ?>
                                <tr>
                                    <td style="font-weight:600;color:#f0f6fc;"><?= htmlspecialchars($course['title'] ?? 'Unnamed') ?></td>
                                    <td><span class="adm-badge adm-badge-<?= htmlspecialchars($course['status'] ?? 'draft') ?>"><?= ucfirst($course['status'] ?? 'Draft') ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="60">
        <div class="adm-card h-100">
            <div class="adm-card-header">
                <h5 class="adm-card-title"><i class="bi bi-people-fill" style="color:#10b981;"></i>Latest Instructors</h5>
                <a href="<?= BASE_URL ?>/admin/instructors" style="font-size:.82rem;color:#3b82f6;font-weight:600;">View All</a>
            </div>
            <div class="adm-card-body p-0">
                <?php if (empty($latestInstructors)): ?>
                    <div class="text-center py-5" style="color:#8b949e;"><i class="bi bi-person-video3 fs-1 d-block mb-2 opacity-50"></i>No instructors yet.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="adm-table">
                            <thead><tr><th>Name</th><th>Status</th></tr></thead>
                            <tbody>
                            <?php foreach ($latestInstructors as $instr): ?>
                                <tr>
                                    <td style="font-weight:600;color:#f0f6fc;"><?= htmlspecialchars(($instr['first_name'] ?? 'Instructor') . ' ' . ($instr['last_name'] ?? '')) ?></td>
                                    <td><span class="adm-badge adm-badge-<?= htmlspecialchars($instr['status'] ?? 'active') ?>"><?= ucfirst($instr['status'] ?? 'Active') ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="120">
        <div class="adm-card h-100">
            <div class="adm-card-header">
                <h5 class="adm-card-title"><i class="bi bi-journal-bookmark" style="color:#fbbf24;"></i>Latest Enrollments</h5>
                <a href="<?= BASE_URL ?>/admin/students" style="font-size:.82rem;color:#3b82f6;font-weight:600;">View Students</a>
            </div>
            <div class="adm-card-body p-0">
                <?php if (empty($latestEnrollments)): ?>
                    <div class="text-center py-5" style="color:#8b949e;"><i class="bi bi-journal-bookmark fs-1 d-block mb-2 opacity-50"></i>No enrollments yet.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="adm-table">
                            <thead><tr><th>Student</th><th>Joined</th></tr></thead>
                            <tbody>
                            <?php foreach ($latestEnrollments as $enrollment): ?>
                                <tr>
                                    <td style="font-weight:600;color:#f0f6fc;"><?= htmlspecialchars(($enrollment['student_first_name'] ?? 'Student') . ' ' . ($enrollment['student_last_name'] ?? '')) ?></td>
                                    <td style="color:#8b949e;font-size:.82rem;"><?= date('M d, Y', strtotime($enrollment['enrolled_at'] ?? 'now')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- System info bar -->
<div class="adm-info-bar" data-aos="fade-up">
    <div class="adm-info-item"><i class="bi bi-server" style="color:#3b82f6;"></i><span>PHP <?= PHP_VERSION ?></span></div>
    <div class="adm-info-sep"></div>
    <div class="adm-info-item"><i class="bi bi-database" style="color:#10b981;"></i><span>MySQL Connected</span></div>
    <div class="adm-info-sep"></div>
    <div class="adm-info-item"><i class="bi bi-clock" style="color:#f59e0b;"></i><span><?= date('D, d M Y H:i') ?></span></div>
    <div class="adm-info-sep"></div>
    <div class="adm-info-item"><i class="bi bi-shield-fill-check" style="color:#a78bfa;"></i><span>Admin Session Active</span></div>
</div>

<style>
.adm-welcome{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;background:linear-gradient(135deg,#1e3a5f,#1d4ed8 60%,#4f46e5);border-radius:16px;padding:28px 30px;}
.adm-welcome-title{font-family:'Poppins',sans-serif;font-size:clamp(1.2rem,2.5vw,1.6rem);font-weight:800;color:#fff;margin:0 0 4px;}
.adm-welcome-sub{color:rgba(255,255,255,.7);font-size:.88rem;margin:0;}

.adm-stat-card{background:#161b22;border:1px solid #30363d;border-radius:14px;padding:20px 16px;transition:.28s;}
.adm-stat-card:hover{transform:translateY(-5px);box-shadow:0 12px 35px rgba(0,0,0,.4);}
.adm-stat-icon{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;margin-bottom:12px;}
.adm-stat-value{font-family:'Poppins',sans-serif;font-size:1.8rem;font-weight:800;color:#f0f6fc;line-height:1;}
.adm-stat-label{font-size:.78rem;font-weight:600;color:#8b949e;margin-top:5px;}
.adm-stat-change{font-size:.72rem;color:#34d399;margin-top:3px;}

.adm-quick-btn{display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:10px;color:#c9d1d9;font-size:.87rem;font-weight:600;transition:.22s;}
.adm-quick-btn:hover{background:rgba(255,255,255,.05);color:#fff;padding-left:18px;}
.adm-quick-icon{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:.95rem;flex-shrink:0;}

.adm-table{width:100%;border-collapse:collapse;}
.adm-table thead th{padding:11px 18px;font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#8b949e;border-bottom:1px solid #30363d;background:#0d1117;}
.adm-table tbody td{padding:12px 18px;font-size:.87rem;color:#c9d1d9;border-bottom:1px solid #21262d;}
.adm-table tbody tr:last-child td{border-bottom:none;}
.adm-table tbody tr:hover td{background:rgba(255,255,255,.02);}

.adm-avatar{width:32px;height:32px;border-radius:50%;background:#1d4ed8;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.78rem;font-weight:700;flex-shrink:0;}

.adm-badge{padding:3px 10px;border-radius:50px;font-size:.72rem;font-weight:700;}
.adm-badge-active{background:rgba(52,211,153,.15);color:#34d399;}
.adm-badge-inactive,.adm-badge-pending{background:rgba(245,158,11,.15);color:#fbbf24;}
.adm-badge-blocked,.adm-badge-banned{background:rgba(248,113,113,.15);color:#f87171;}

.adm-info-bar{background:#161b22;border:1px solid #30363d;border-radius:12px;padding:14px 20px;display:flex;align-items:center;flex-wrap:wrap;gap:8px;}
.adm-info-item{display:flex;align-items:center;gap:7px;font-size:.8rem;color:#8b949e;padding:0 12px;}
.adm-info-sep{width:1px;height:18px;background:#30363d;}
</style>
