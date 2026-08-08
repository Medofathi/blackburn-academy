<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy
 * Homepage — Hero Section
 * ---------------------------------------------------------------
 * Full-screen hero with gradient background, inline search bar,
 * animated floating trust badges, and decorative shapes.
 * ---------------------------------------------------------------
 */
?>

<section class="hero-section position-relative overflow-hidden" id="home">

    <!-- Decorative background shapes -->
    <div class="hero-bg-gradient"></div>
    <div class="hero-blob hero-blob-1"></div>
    <div class="hero-blob hero-blob-2"></div>
    <div class="hero-blob hero-blob-3"></div>

    <div class="container position-relative">

        <div class="row align-items-center hero-row">

            <!-- ===== LEFT COLUMN — COPY ===== -->

            <div class="col-xl-6 col-lg-6" data-aos="fade-right" data-aos-duration="900">

                <!-- Label pill -->
                <div class="hero-label mb-4">
                    <span class="hero-label-dot"></span>
                    Australia's Premier Business Academy
                </div>

                <!-- Heading -->
                <h1 class="hero-heading">
                    Learn Business Skills<br>
                    That <span class="hero-highlight">Build Real</span><br>
                    Careers
                </h1>

                <!-- Subheading -->
                <p class="hero-subtext">
                    Professional Accounting, Finance, Marketing, Leadership,
                    AI and Entrepreneurship courses taught by industry experts.
                    Study online, earn certificates, advance your career.
                </p>

                <!-- Inline search bar -->
                <form class="hero-search-form mb-5" action="<?= BASE_URL ?>/courses" method="GET">

                    <div class="hero-search-wrapper">

                        <i class="bi bi-search hero-search-icon"></i>

                        <input
                            type="text"
                            name="q"
                            class="hero-search-input"
                            placeholder="Search for Accounting, Marketing, Finance…">

                        <button type="submit" class="hero-search-btn">
                            Search Courses
                        </button>

                    </div>

                    <!-- Quick links -->
                    <div class="hero-search-suggestions mt-3">
                        <span class="me-2 text-muted small">Popular:</span>
                        <a href="<?= BASE_URL ?>/courses?q=accounting" class="hero-suggestion-tag">Accounting</a>
                        <a href="<?= BASE_URL ?>/courses?q=marketing"  class="hero-suggestion-tag">Marketing</a>
                        <a href="<?= BASE_URL ?>/courses?q=finance"    class="hero-suggestion-tag">Finance</a>
                        <a href="<?= BASE_URL ?>/courses?q=ai"         class="hero-suggestion-tag">AI for Business</a>
                    </div>

                </form>

                <!-- Trust stats row -->
                <div class="hero-stats-row">

                    <div class="hero-stat">
                        <span class="hero-stat-number" data-count="150">150</span>
                        <span class="hero-stat-suffix">+</span>
                        <span class="hero-stat-label">Courses</span>
                    </div>

                    <div class="hero-stat-divider"></div>

                    <div class="hero-stat">
                        <span class="hero-stat-number" data-count="8500">8,500</span>
                        <span class="hero-stat-suffix">+</span>
                        <span class="hero-stat-label">Students</span>
                    </div>

                    <div class="hero-stat-divider"></div>

                    <div class="hero-stat">
                        <span class="hero-stat-number" data-count="40">40</span>
                        <span class="hero-stat-suffix">+</span>
                        <span class="hero-stat-label">Instructors</span>
                    </div>

                    <div class="hero-stat-divider"></div>

                    <div class="hero-stat">
                        <span class="hero-stat-number" data-count="25">25</span>
                        <span class="hero-stat-suffix">+</span>
                        <span class="hero-stat-label">Countries</span>
                    </div>

                </div>

            </div>

            <!-- ===== RIGHT COLUMN — VISUAL ===== -->

            <div class="col-xl-6 col-lg-6 d-none d-lg-block" data-aos="fade-left" data-aos-duration="900" data-aos-delay="150">

                <div class="hero-visual-wrapper">

                    <!-- Main illustration / image -->
                    <div class="hero-image-card">
                        <img
                            src="<?= BASE_URL ?>/public/assets/images/hero-learning.png"
                            alt="Professional online learning"
                            class="hero-main-image">
                    </div>

                    <!-- Floating badge — certificate -->
                    <div class="hero-float-badge hero-float-badge--cert" data-aos="zoom-in" data-aos-delay="500">
                        <div class="hero-float-icon hero-float-icon--green">
                            <i class="bi bi-patch-check-fill"></i>
                        </div>
                        <div class="hero-float-text">
                            <strong>Certified Courses</strong>
                            <span>Industry-recognised certificates</span>
                        </div>
                    </div>

                    <!-- Floating badge — students -->
                    <div class="hero-float-badge hero-float-badge--students" data-aos="zoom-in" data-aos-delay="650">
                        <div class="hero-float-icon hero-float-icon--blue">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="hero-float-text">
                            <strong>8,500+ Students</strong>
                            <span>Learning right now</span>
                        </div>
                    </div>

                    <!-- Floating badge — AI -->
                    <div class="hero-float-badge hero-float-badge--ai" data-aos="zoom-in" data-aos-delay="800">
                        <div class="hero-float-icon hero-float-icon--purple">
                            <i class="bi bi-robot"></i>
                        </div>
                        <div class="hero-float-text">
                            <strong>AI Tutor</strong>
                            <span>Available 24 / 7</span>
                        </div>
                    </div>

                    <!-- Floating badge — rating -->
                    <div class="hero-float-badge hero-float-badge--rating" data-aos="zoom-in" data-aos-delay="750">
                        <div class="hero-stars">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <div class="hero-float-text">
                            <strong>4.9 / 5 Rating</strong>
                            <span>Based on 2,400+ reviews</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Scroll indicator -->
    <div class="hero-scroll-indicator">
        <a href="#search-section">
            <span class="hero-scroll-dot"></span>
        </a>
    </div>

</section>
