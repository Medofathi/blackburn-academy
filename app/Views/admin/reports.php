<div class="mb-4" data-aos="fade-down">
    <h2 class="adm-page-title">Reports &amp; Analytics</h2>
    <p class="adm-page-sub">Platform performance overview</p>
</div>

<!-- Summary cards -->
<div class="row g-3 mb-4">
    <?php $cards=[
        ['New Students (30d)','24','bi-person-plus-fill','#3b82f6','rgba(59,130,246,.15)','+12% vs last month'],
        ['Course Completions','18','bi-patch-check-fill','#34d399','rgba(52,211,153,.15)','+8% vs last month'],
        ['Certificates Issued','15','bi-award-fill','#a78bfa','rgba(167,139,250,.15)','This month'],
        ['Revenue (30d)','$1,240','bi-currency-dollar','#fbbf24','rgba(251,191,36,.15)','+22% vs last month'],
    ];
    foreach($cards as $i=>$c): ?>
    <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="<?= $i*50 ?>">
        <div class="adm-stat-card">
            <div class="adm-stat-icon" style="background:<?= $c[4] ?>;color:<?= $c[3] ?>;"><i class="bi <?= $c[2] ?>"></i></div>
            <div class="adm-stat-value"><?= $c[1] ?></div>
            <div class="adm-stat-label"><?= $c[0] ?></div>
            <div class="adm-stat-change"><?= $c[5] ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <!-- Enrolment chart placeholder -->
    <div class="col-lg-8" data-aos="fade-up">
        <div class="adm-card">
            <div class="adm-card-header">
                <h5 class="adm-card-title"><i class="bi bi-bar-chart-fill" style="color:#3b82f6;"></i>Monthly Enrolments</h5>
                <select class="adm-select" style="width:auto;padding:5px 12px;font-size:.8rem;">
                    <option>Last 6 months</option><option>Last 12 months</option><option>This year</option>
                </select>
            </div>
            <div class="adm-card-body">
                <div id="enrolmentChart" style="height:240px;display:flex;align-items:flex-end;gap:8px;padding:10px 0;">
                    <?php
                    $months=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                    $vals=[12,18,9,24,30,15,22,28,19,35,27,40];
                    $max=max($vals);
                    foreach($months as $idx=>$m): $h=round(($vals[$idx]/$max)*100); ?>
                    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:5px;">
                        <span style="font-size:.7rem;color:#8b949e;"><?= $vals[$idx] ?></span>
                        <div style="width:100%;height:<?= $h ?>%;background:linear-gradient(0deg,#1d4ed8,#3b82f6);border-radius:6px 6px 0 0;min-height:4px;transition:.6s;"></div>
                        <span style="font-size:.68rem;color:#8b949e;"><?= $m ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Top categories -->
    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="80">
        <div class="adm-card">
            <div class="adm-card-header"><h5 class="adm-card-title"><i class="bi bi-pie-chart-fill" style="color:#a78bfa;"></i>Top Categories</h5></div>
            <div class="adm-card-body">
                <?php
                $cats=[['Accounting',38,'#3b82f6'],['Marketing',24,'#34d399'],['Finance',18,'#fbbf24'],['Leadership',12,'#a78bfa'],['AI',8,'#f87171']];
                foreach($cats as $c): ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:.83rem;color:#c9d1d9;font-weight:600;"><?= $c[0] ?></span>
                        <span style="font-size:.78rem;color:#8b949e;"><?= $c[1] ?>%</span>
                    </div>
                    <div style="height:6px;background:#21262d;border-radius:50px;overflow:hidden;">
                        <div style="width:<?= $c[1] ?>%;height:100%;background:<?= $c[2] ?>;border-radius:50px;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Recent activity table -->
    <div class="col-12" data-aos="fade-up">
        <div class="adm-card">
            <div class="adm-card-header">
                <h5 class="adm-card-title"><i class="bi bi-activity" style="color:#34d399;"></i>Recent Platform Activity</h5>
                <button class="adm-btn-primary btn-sm" style="padding:6px 14px;font-size:.8rem;"><i class="bi bi-download me-1"></i>Export CSV</button>
            </div>
            <div class="adm-card-body p-0">
                <div class="table-responsive">
                    <table class="adm-table">
                        <thead><tr><th>Action</th><th>User</th><th>Details</th><th>Time</th></tr></thead>
                        <tbody>
                        <?php
                        $activities=[
                            ['New Enrolment','John M.','Accounting Fundamentals','2 hours ago'],
                            ['Certificate Issued','Sarah K.','Digital Marketing Mastery','3 hours ago'],
                            ['New Registration','Ahmed R.','Joined as Student','5 hours ago'],
                            ['Course Completed','Emma L.','Business Management','Yesterday'],
                            ['Payment Received','David C.','AI for Business — $79','Yesterday'],
                        ];
                        foreach($activities as $a): ?>
                        <tr>
                            <td><span class="adm-role-pill" style="background:rgba(59,130,246,.12);color:#93c5fd;"><?= $a[0] ?></span></td>
                            <td style="font-weight:600;color:#f0f6fc;"><?= $a[1] ?></td>
                            <td style="color:#8b949e;font-size:.83rem;"><?= $a[2] ?></td>
                            <td style="color:#8b949e;font-size:.82rem;"><?= $a[3] ?></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
