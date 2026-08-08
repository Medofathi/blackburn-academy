<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Why Choose Us Section
 * ---------------------------------------------------------------
 */
?>

<section class="why-section">

    <div class="container">

        <!-- Header -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-aos="fade-up">
                <span class="section-tag">
                    <i class="bi bi-star-fill me-2"></i>
                    Why Choose Blackburn
                </span>
                <h2 class="section-heading mt-3">
                    Everything You Need to<br>Build a Successful Career
                </h2>
                <p class="section-subtext">
                    We combine professional expertise, modern technology and
                    practical learning to deliver world-class business education.
                </p>
            </div>
        </div>

        <!-- Features grid -->
        <div class="row g-4 mb-5">

            <?php
            $features = [
                [
                    'icon'  => 'bi-award-fill',
                    'color' => '#2563eb',
                    'bg'    => '#dbeafe',
                    'title' => 'Accredited Certificates',
                    'desc'  => 'Earn industry-recognised certificates that strengthen your CV and demonstrate practical business skills to employers worldwide.',
                    'delay' => 0,
                ],
                [
                    'icon'  => 'bi-laptop',
                    'color' => '#10b981',
                    'bg'    => '#d1fae5',
                    'title' => '100% Online Learning',
                    'desc'  => 'Study from any device, anywhere in the world, at any time. No commuting, no fixed schedules — just flexible learning that fits your life.',
                    'delay' => 80,
                ],
                [
                    'icon'  => 'bi-robot',
                    'color' => '#7c3aed',
                    'bg'    => '#ede9fe',
                    'title' => 'AI Learning Assistant',
                    'desc'  => 'Get instant explanations, personalised study guidance and smart recommendations from our built-in AI Tutor available 24/7.',
                    'delay' => 160,
                ],
                [
                    'icon'  => 'bi-camera-video-fill',
                    'color' => '#ea580c',
                    'bg'    => '#ffedd5',
                    'title' => 'HD Video Lessons',
                    'desc'  => 'Professionally produced video content with subtitles, downloadable resources and lifetime access so you can revisit lessons anytime.',
                    'delay' => 0,
                ],
                [
                    'icon'  => 'bi-people-fill',
                    'color' => '#f59e0b',
                    'bg'    => '#fef3c7',
                    'title' => 'Expert Instructors',
                    'desc'  => 'Learn from qualified accountants, marketers, business leaders and tech professionals with decades of real-world experience.',
                    'delay' => 80,
                ],
                [
                    'icon'  => 'bi-globe2',
                    'color' => '#06b6d4',
                    'bg'    => '#cffafe',
                    'title' => 'Global Community',
                    'desc'  => 'Join learners from 25+ countries. Network, collaborate and grow your professional connections in a worldwide community of students.',
                    'delay' => 160,
                ],
            ];

            foreach ($features as $feature): ?>

                <div class="col-md-6 col-lg-4"
                     data-aos="fade-up"
                     data-aos-delay="<?= $feature['delay'] ?>">

                    <div class="why-card">

                        <div class="why-card-icon"
                             style="background:<?= $feature['bg'] ?>;color:<?= $feature['color'] ?>;">
                            <i class="bi <?= $feature['icon'] ?>"></i>
                        </div>

                        <h4 class="why-card-title"><?= $feature['title'] ?></h4>

                        <p class="why-card-desc"><?= $feature['desc'] ?></p>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- Bottom highlight strip -->
        <div class="why-highlight-strip" data-aos="fade-up">

            <div class="why-highlight-item">
                <div class="why-highlight-icon" style="background:#dbeafe;color:#2563eb;">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <div>
                    <strong>Self-Paced</strong>
                    <span>Study at your own speed</span>
                </div>
            </div>

            <div class="why-highlight-sep"></div>

            <div class="why-highlight-item">
                <div class="why-highlight-icon" style="background:#d1fae5;color:#10b981;">
                    <i class="bi bi-infinity"></i>
                </div>
                <div>
                    <strong>Lifetime Access</strong>
                    <span>Revisit content forever</span>
                </div>
            </div>

            <div class="why-highlight-sep"></div>

            <div class="why-highlight-item">
                <div class="why-highlight-icon" style="background:#fef3c7;color:#d97706;">
                    <i class="bi bi-star-fill"></i>
                </div>
                <div>
                    <strong>4.9 / 5 Rating</strong>
                    <span>2,400+ student reviews</span>
                </div>
            </div>

            <div class="why-highlight-sep"></div>

            <div class="why-highlight-item">
                <div class="why-highlight-icon" style="background:#ede9fe;color:#7c3aed;">
                    <i class="bi bi-shield-fill-check"></i>
                </div>
                <div>
                    <strong>30-Day Guarantee</strong>
                    <span>Full money-back promise</span>
                </div>
            </div>

            <div class="why-highlight-sep"></div>

            <div class="why-highlight-item">
                <div class="why-highlight-icon" style="background:#cffafe;color:#0891b2;">
                    <i class="bi bi-headset"></i>
                </div>
                <div>
                    <strong>Dedicated Support</strong>
                    <span>Help when you need it</span>
                </div>
            </div>

        </div>

    </div>

</section>

<style>
.why-section { background: #f8fafc; padding: 100px 0; }

/* Cards */
.why-card {
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 20px;
    padding: 34px 28px;
    height: 100%;
    transition: .32s ease;
    position: relative;
    overflow: hidden;
}
.why-card::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0;
    width: 100%; height: 3px;
    background: linear-gradient(90deg, #2563eb, #4f46e5);
    transform: scaleX(0);
    transform-origin: left;
    transition: .32s ease;
}
.why-card:hover { border-color: transparent; box-shadow: 0 16px 45px rgba(0,0,0,.1); transform: translateY(-8px); }
.why-card:hover::after { transform: scaleX(1); }

.why-card-icon {
    width: 64px; height: 64px; border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem;
    margin-bottom: 20px;
    transition: .32s;
}
.why-card:hover .why-card-icon { transform: scale(1.08) rotate(-3deg); }

.why-card-title { font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-bottom: 10px; }
.why-card-desc  { font-size: .88rem; color: #64748b; line-height: 1.75; margin: 0; }

/* Highlight strip */
.why-highlight-strip {
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 20px;
    padding: 24px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,.05);
}
.why-highlight-item {
    display: flex; align-items: center; gap: 12px;
    flex: 1; min-width: 160px;
}
.why-highlight-icon {
    width: 44px; height: 44px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; flex-shrink: 0;
}
.why-highlight-item strong {
    display: block; font-size: .88rem; font-weight: 700; color: #0f172a; line-height: 1.2;
}
.why-highlight-item span {
    display: block; font-size: .75rem; color: #64748b;
}
.why-highlight-sep { width: 1px; height: 40px; background: #e2e8f0; flex-shrink: 0; }

/* Dark mode */
[data-bs-theme="dark"] .why-section         { background: #0d1117; }
[data-bs-theme="dark"] .why-card            { background: #161b22; border-color: #30363d; }
[data-bs-theme="dark"] .why-card:hover      { border-color: transparent; }
[data-bs-theme="dark"] .why-card-title      { color: #f0f6fc; }
[data-bs-theme="dark"] .why-card-desc       { color: #8b949e; }
[data-bs-theme="dark"] .why-highlight-strip { background: #161b22; border-color: #30363d; }
[data-bs-theme="dark"] .why-highlight-sep   { background: #30363d; }
[data-bs-theme="dark"] .why-highlight-item strong { color: #f0f6fc; }
[data-bs-theme="dark"] .why-highlight-item span   { color: #8b949e; }

@media (max-width: 768px) {
    .why-highlight-sep   { display: none; }
    .why-highlight-strip { gap: 20px; }
    .why-highlight-item  { min-width: 140px; }
}
</style>
