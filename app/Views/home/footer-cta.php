<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy
 * Homepage — Footer CTA Section
 * ---------------------------------------------------------------
 * Bold, high-contrast call-to-action directly above the footer.
 * Gradient background, two buttons, trust indicators.
 * ---------------------------------------------------------------
 */
?>

<section class="footer-cta-section">

    <!-- Decorative shapes -->
    <div class="fcta-shape fcta-shape-1"></div>
    <div class="fcta-shape fcta-shape-2"></div>

    <div class="container position-relative">

        <div class="row align-items-center">

            <!-- Left copy -->
            <div class="col-lg-7 mb-4 mb-lg-0" data-aos="fade-right" data-aos-duration="800">

                <span class="fcta-label">
                    <i class="bi bi-mortarboard-fill me-2"></i>
                    Start Today — It's Free
                </span>

                <h2 class="fcta-heading mt-3">
                    Ready to Build Your<br>
                    <span class="fcta-highlight">Business Career?</span>
                </h2>

                <p class="fcta-subtext">
                    Join over 8,500 students already learning Accounting, Marketing,
                    Finance, AI and Leadership with Blackburn Business Academy.
                    Create your free account and access your first course in minutes.
                </p>

                <!-- Trust badges -->
                <div class="fcta-trust-row mt-4">

                    <div class="fcta-trust-item">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Free courses available</span>
                    </div>

                    <div class="fcta-trust-item">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>No credit card required</span>
                    </div>

                    <div class="fcta-trust-item">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Cancel anytime</span>
                    </div>

                </div>

            </div>

            <!-- Right actions -->
            <div class="col-lg-5 text-lg-end" data-aos="fade-left" data-aos-duration="800" data-aos-delay="150">

                <div class="fcta-action-box">

                    <a href="<?= BASE_URL ?>/register"
                       class="btn fcta-btn-primary mb-3">
                        <i class="bi bi-person-plus-fill me-2"></i>
                        Create Free Account
                    </a>

                    <a href="<?= BASE_URL ?>/courses"
                       class="btn fcta-btn-outline">
                        <i class="bi bi-collection-play-fill me-2"></i>
                        Browse All Courses
                    </a>

                    <!-- Social proof -->
                    <div class="fcta-social-proof mt-4">

                        <div class="fcta-avatars">
                            <div class="fcta-avatar" style="background:#4e9af1;">T</div>
                            <div class="fcta-avatar" style="background:#f59e0b;">S</div>
                            <div class="fcta-avatar" style="background:#10b981;">A</div>
                            <div class="fcta-avatar" style="background:#ef4444;">J</div>
                        </div>

                        <div class="fcta-proof-text">
                            <div class="fcta-stars">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <span>Rated 4.9 by 2,400+ students</span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
