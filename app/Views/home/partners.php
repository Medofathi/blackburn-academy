<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy
 * Homepage — Partners & Accreditations Section
 * ---------------------------------------------------------------
 * Scrolling logo row using Swiper. Logos grayscale by default,
 * full colour on hover.
 * ---------------------------------------------------------------
 */

$partners = [
    ['name' => 'MYOB',              'icon' => 'bi-bar-chart-fill',           'color' => '#6f42c1'],
    ['name' => 'Xero',              'icon' => 'bi-cloud-check-fill',         'color' => '#13B5EA'],
    ['name' => 'QuickBooks',        'icon' => 'bi-calculator-fill',          'color' => '#2CA01C'],
    ['name' => 'Microsoft 365',     'icon' => 'bi-microsoft',                'color' => '#f25022'],
    ['name' => 'Google Workspace',  'icon' => 'bi-google',                   'color' => '#4285F4'],
    ['name' => 'Canva',             'icon' => 'bi-palette-fill',             'color' => '#00C4CC'],
    ['name' => 'HubSpot',           'icon' => 'bi-megaphone-fill',           'color' => '#FF7A59'],
    ['name' => 'LinkedIn Learning', 'icon' => 'bi-linkedin',                 'color' => '#0077B5'],
    ['name' => 'Stripe',            'icon' => 'bi-credit-card-fill',         'color' => '#635BFF'],
    ['name' => 'Zoom',              'icon' => 'bi-camera-video-fill',        'color' => '#2D8CFF'],
];
?>

<section class="partners-section">

    <div class="container">

        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag">
                <i class="bi bi-patch-check-fill me-2 text-primary"></i>
                Trusted Tools &amp; Integrations
            </span>
            <h2 class="section-heading mt-3">
                We Teach Industry-Leading Tools
            </h2>
            <p class="section-subtext">
                Our courses use the same tools used by top businesses around the world.
            </p>
        </div>

        <!-- Swiper carousel -->
        <div class="swiper partners-swiper" data-aos="fade-up" data-aos-delay="150">

            <div class="swiper-wrapper">

                <?php foreach ($partners as $partner): ?>

                    <div class="swiper-slide">
                        <div class="partner-logo-card">
                            <div class="partner-logo-icon" style="--partner-color: <?= $partner['color'] ?>">
                                <i class="bi <?= $partner['icon'] ?>"></i>
                            </div>
                            <span class="partner-logo-name"><?= htmlspecialchars($partner['name']) ?></span>
                        </div>
                    </div>

                <?php endforeach; ?>

            </div>

        </div>

        <!-- Accreditation note -->
        <div class="partners-note text-center mt-5" data-aos="fade-up" data-aos-delay="200">
            <i class="bi bi-shield-fill-check text-success me-2"></i>
            <span>
                All courses follow industry standards and are designed with real workplace outcomes in mind.
            </span>
        </div>

    </div>

</section>
