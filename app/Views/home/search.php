<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy
 * Homepage — Course Search Section
 * ---------------------------------------------------------------
 * Full-width search band with category filter tabs.
 * Sits directly below the hero section.
 * ---------------------------------------------------------------
 */
?>

<section class="search-section" id="search-section">

    <div class="container">

        <div class="search-band" data-aos="fade-up" data-aos-duration="700">

            <!-- Section label -->
            <div class="search-band-label">
                <i class="bi bi-search me-2"></i>
                Find Your Course
            </div>

            <!-- Main search row -->
            <form class="search-band-form" action="<?= BASE_URL ?>/courses" method="GET">

                <div class="search-band-input-group">

                    <!-- Category dropdown -->
                    <div class="search-band-category">
                        <select name="category" class="search-band-select">
                            <option value="">All Categories</option>
                            <option value="accounting">Accounting</option>
                            <option value="finance">Finance</option>
                            <option value="marketing">Marketing</option>
                            <option value="business">Business Management</option>
                            <option value="leadership">Leadership</option>
                            <option value="ai">Artificial Intelligence</option>
                            <option value="excel">Microsoft Excel</option>
                            <option value="entrepreneurship">Entrepreneurship</option>
                        </select>
                        <i class="bi bi-chevron-down search-band-select-icon"></i>
                    </div>

                    <div class="search-band-divider"></div>

                    <!-- Keyword input -->
                    <input
                        type="text"
                        name="q"
                        class="search-band-text"
                        placeholder="What do you want to learn today?">

                    <!-- Level filter -->
                    <div class="search-band-category search-band-level d-none d-md-flex">
                        <select name="level" class="search-band-select">
                            <option value="">All Levels</option>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>
                        </select>
                        <i class="bi bi-chevron-down search-band-select-icon"></i>
                    </div>

                    <div class="search-band-divider d-none d-md-block"></div>

                    <!-- Submit -->
                    <button type="submit" class="search-band-btn">
                        <i class="bi bi-search me-2"></i>
                        Search
                    </button>

                </div>

            </form>

            <!-- Category quick tabs -->
            <div class="search-category-tabs" data-aos="fade-up" data-aos-delay="150">

                <a href="<?= BASE_URL ?>/courses?category=accounting"
                   class="search-cat-tab search-cat-tab--active">
                    <i class="bi bi-calculator-fill"></i>
                    Accounting
                </a>

                <a href="<?= BASE_URL ?>/courses?category=marketing"
                   class="search-cat-tab">
                    <i class="bi bi-megaphone-fill"></i>
                    Marketing
                </a>

                <a href="<?= BASE_URL ?>/courses?category=finance"
                   class="search-cat-tab">
                    <i class="bi bi-cash-stack"></i>
                    Finance
                </a>

                <a href="<?= BASE_URL ?>/courses?category=leadership"
                   class="search-cat-tab">
                    <i class="bi bi-people-fill"></i>
                    Leadership
                </a>

                <a href="<?= BASE_URL ?>/courses?category=ai"
                   class="search-cat-tab">
                    <i class="bi bi-cpu-fill"></i>
                    AI for Business
                </a>

                <a href="<?= BASE_URL ?>/courses?category=excel"
                   class="search-cat-tab">
                    <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                    Excel
                </a>

                <a href="<?= BASE_URL ?>/courses?category=business"
                   class="search-cat-tab">
                    <i class="bi bi-briefcase-fill"></i>
                    Business
                </a>

                <a href="<?= BASE_URL ?>/courses"
                   class="search-cat-tab search-cat-tab--all">
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                    View All
                </a>

            </div>

        </div>

    </div>

</section>
