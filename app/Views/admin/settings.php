<div class="mb-4" data-aos="fade-down">
    <h2 class="adm-page-title">Website Settings</h2>
    <p class="adm-page-sub">Configure your platform preferences</p>
</div>

<div class="row g-4">
    <div class="col-lg-3" data-aos="fade-right">
        <div class="adm-card">
            <div class="adm-card-body p-2">
                <?php $sections=['general'=>['bi-gear-fill','General'],'appearance'=>['bi-palette-fill','Appearance'],'email'=>['bi-envelope-fill','Email'],'payments'=>['bi-credit-card-fill','Payments'],'security'=>['bi-shield-fill-check','Security'],'seo'=>['bi-search','SEO']]; ?>
                <?php foreach($sections as $k=>$s): ?>
                <button class="adm-settings-nav-btn <?= $k==='general'?'active':'' ?>" data-panel="<?= $k ?>">
                    <i class="bi <?= $s[0] ?>"></i><?= $s[1] ?>
                </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-9" data-aos="fade-left">
        <form action="<?= BASE_URL ?>/admin/settings" method="POST">

            <!-- General -->
            <div class="adm-settings-panel active" id="panel-general">
                <div class="adm-card">
                    <div class="adm-card-header"><h5 class="adm-card-title"><i class="bi bi-gear-fill" style="color:#3b82f6;"></i>General Settings</h5></div>
                    <div class="adm-card-body"><div class="row g-3">
                        <div class="col-md-6"><label class="adm-label">Site Name</label><input type="text" name="site_name" class="adm-input" value="Blackburn Business Academy"></div>
                        <div class="col-md-6"><label class="adm-label">Site URL</label><input type="text" name="site_url" class="adm-input" value="<?= BASE_URL ?>"></div>
                        <div class="col-md-6"><label class="adm-label">Admin Email</label><input type="email" name="admin_email" class="adm-input" placeholder="admin@domain.com"></div>
                        <div class="col-md-6"><label class="adm-label">Timezone</label>
                            <select name="timezone" class="adm-input adm-select-modal">
                                <option>Australia/Perth</option><option>Australia/Sydney</option><option>UTC</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="adm-label">Site Description</label><textarea name="description" class="adm-input" rows="2" style="resize:vertical;">Australia's premier online business academy.</textarea></div>
                        <div class="col-12"><button type="submit" class="adm-btn-primary"><i class="bi bi-check-circle-fill me-2"></i>Save Settings</button></div>
                    </div></div>
                </div>
            </div>

            <!-- Appearance -->
            <div class="adm-settings-panel d-none" id="panel-appearance">
                <div class="adm-card">
                    <div class="adm-card-header"><h5 class="adm-card-title"><i class="bi bi-palette-fill" style="color:#a78bfa;"></i>Appearance</h5></div>
                    <div class="adm-card-body"><div class="row g-3">
                        <div class="col-md-6"><label class="adm-label">Primary Colour</label><input type="color" name="primary_color" class="adm-input" value="#2563eb" style="height:44px;padding:4px 8px;cursor:pointer;"></div>
                        <div class="col-md-6"><label class="adm-label">Logo Upload</label><input type="file" name="logo" class="adm-input" accept="image/*" style="padding:8px 12px;"></div>
                        <div class="col-md-6"><label class="adm-label">Default Dashboard Theme</label>
                            <select name="theme" class="adm-input adm-select-modal">
                                <option value="dark" selected>Dark</option><option value="light">Light</option>
                            </select>
                        </div>
                        <div class="col-12"><button type="submit" class="adm-btn-primary"><i class="bi bi-check-circle-fill me-2"></i>Save Appearance</button></div>
                    </div></div>
                </div>
            </div>

            <!-- Email -->
            <div class="adm-settings-panel d-none" id="panel-email">
                <div class="adm-card">
                    <div class="adm-card-header"><h5 class="adm-card-title"><i class="bi bi-envelope-fill" style="color:#34d399;"></i>Email Settings</h5></div>
                    <div class="adm-card-body"><div class="row g-3">
                        <div class="col-md-6"><label class="adm-label">SMTP Host</label><input type="text" name="smtp_host" class="adm-input" placeholder="smtp.gmail.com"></div>
                        <div class="col-md-3"><label class="adm-label">SMTP Port</label><input type="number" name="smtp_port" class="adm-input" value="587"></div>
                        <div class="col-md-3"><label class="adm-label">Encryption</label>
                            <select name="smtp_enc" class="adm-input adm-select-modal"><option>TLS</option><option>SSL</option></select>
                        </div>
                        <div class="col-md-6"><label class="adm-label">SMTP Username</label><input type="text" name="smtp_user" class="adm-input" placeholder="you@gmail.com"></div>
                        <div class="col-md-6"><label class="adm-label">SMTP Password</label><input type="password" name="smtp_pass" class="adm-input" placeholder="App password"></div>
                        <div class="col-12"><button type="submit" class="adm-btn-primary"><i class="bi bi-check-circle-fill me-2"></i>Save Email Config</button></div>
                    </div></div>
                </div>
            </div>

            <!-- Payments -->
            <div class="adm-settings-panel d-none" id="panel-payments">
                <div class="adm-card">
                    <div class="adm-card-header"><h5 class="adm-card-title"><i class="bi bi-credit-card-fill" style="color:#fbbf24;"></i>Payment Settings</h5></div>
                    <div class="adm-card-body"><div class="row g-3">
                        <div class="col-md-6"><label class="adm-label">Stripe Public Key</label><input type="text" name="stripe_pub" class="adm-input" placeholder="pk_live_…"></div>
                        <div class="col-md-6"><label class="adm-label">Stripe Secret Key</label><input type="password" name="stripe_sec" class="adm-input" placeholder="sk_live_…"></div>
                        <div class="col-md-6"><label class="adm-label">Currency</label>
                            <select name="currency" class="adm-input adm-select-modal"><option>AUD</option><option>USD</option><option>GBP</option></select>
                        </div>
                        <div class="col-12"><button type="submit" class="adm-btn-primary"><i class="bi bi-check-circle-fill me-2"></i>Save Payment Config</button></div>
                    </div></div>
                </div>
            </div>

            <!-- Security -->
            <div class="adm-settings-panel d-none" id="panel-security">
                <div class="adm-card">
                    <div class="adm-card-header"><h5 class="adm-card-title"><i class="bi bi-shield-fill-check" style="color:#34d399;"></i>Security</h5></div>
                    <div class="adm-card-body"><div class="row g-3">
                        <div class="col-12">
                            <?php $toggles=[['allow_registration','Allow New Registrations',true],['require_email_verification','Require Email Verification',false],['enable_two_factor','Two-Factor Authentication',false],['maintenance_mode','Maintenance Mode',false]];
                            foreach($toggles as $t): ?>
                            <div class="adm-toggle-row">
                                <div><div style="font-weight:600;color:#f0f6fc;font-size:.9rem;"><?= $t[1] ?></div></div>
                                <label class="adm-switch"><input type="checkbox" name="<?= $t[0] ?>" <?= $t[2]?'checked':'' ?>><span class="adm-switch-slider"></span></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="col-12"><button type="submit" class="adm-btn-primary"><i class="bi bi-check-circle-fill me-2"></i>Save Security</button></div>
                    </div></div>
                </div>
            </div>

            <!-- SEO -->
            <div class="adm-settings-panel d-none" id="panel-seo">
                <div class="adm-card">
                    <div class="adm-card-header"><h5 class="adm-card-title"><i class="bi bi-search" style="color:#38bdf8;"></i>SEO Settings</h5></div>
                    <div class="adm-card-body"><div class="row g-3">
                        <div class="col-12"><label class="adm-label">Meta Title</label><input type="text" name="meta_title" class="adm-input" value="Blackburn Business Academy — Online Business Courses"></div>
                        <div class="col-12"><label class="adm-label">Meta Description</label><textarea name="meta_desc" class="adm-input" rows="3" style="resize:vertical;">Learn Accounting, Finance, Marketing and AI with Blackburn Business Academy.</textarea></div>
                        <div class="col-12"><label class="adm-label">Meta Keywords</label><input type="text" name="meta_keywords" class="adm-input" placeholder="accounting, finance, marketing, online courses"></div>
                        <div class="col-12"><label class="adm-label">Google Analytics ID</label><input type="text" name="ga_id" class="adm-input" placeholder="G-XXXXXXXXXX"></div>
                        <div class="col-12"><button type="submit" class="adm-btn-primary"><i class="bi bi-check-circle-fill me-2"></i>Save SEO</button></div>
                    </div></div>
                </div>
            </div>

        </form>
    </div>
</div>

<style>
.adm-settings-nav-btn{display:flex;align-items:center;gap:10px;width:100%;padding:10px 14px;border:none;background:transparent;color:#8b949e;font-size:.87rem;font-weight:600;border-radius:9px;cursor:pointer;transition:.2s;text-align:left;margin-bottom:2px;}
.adm-settings-nav-btn i{font-size:.95rem;width:16px;}
.adm-settings-nav-btn:hover{background:rgba(255,255,255,.05);color:#fff;}
.adm-settings-nav-btn.active{background:rgba(59,130,246,.18);color:#93c5fd;}
.adm-toggle-row{display:flex;align-items:center;justify-content:space-between;padding:14px 0;border-bottom:1px solid #21262d;}
.adm-toggle-row:last-child{border-bottom:none;}
.adm-switch{position:relative;display:inline-block;width:44px;height:24px;flex-shrink:0;}
.adm-switch input{opacity:0;width:0;height:0;}
.adm-switch-slider{position:absolute;cursor:pointer;inset:0;background:#30363d;border-radius:50px;transition:.28s;}
.adm-switch-slider::before{content:'';position:absolute;width:18px;height:18px;border-radius:50%;background:#fff;left:3px;top:3px;transition:.28s;}
.adm-switch input:checked+.adm-switch-slider{background:#3b82f6;}
.adm-switch input:checked+.adm-switch-slider::before{transform:translateX(20px);}
</style>
<script>
document.querySelectorAll('.adm-settings-nav-btn').forEach(btn=>{
    btn.addEventListener('click',()=>{
        document.querySelectorAll('.adm-settings-nav-btn').forEach(b=>b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.adm-settings-panel').forEach(p=>p.classList.add('d-none'));
        const panel=document.getElementById('panel-'+btn.dataset.panel);
        if(panel)panel.classList.remove('d-none');
    });
});
</script>
