<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Search Results
 * ---------------------------------------------------------------
 * Global search across courses, categories, and pages.
 * ---------------------------------------------------------------
 */

$query      = $query ?? '';
$results    = $results ?? ['courses' => [], 'categories' => [], 'pages' => []];
$totalCount = $totalCount ?? 0;
?>

<!-- ═══ HERO ══════════════════════════════════════════════════════ -->
<section class="search-hero-section">
    <div class="search-hero-bg"></div>
    <div class="container position-relative">
        <div class="row align-items-center justify-content-center" style="min-height:280px;">

            <div class="col-lg-8 py-5 text-center" data-aos="fade-up">

                <h1 class="search-hero-heading">
                    <?php if ($query !== ''): ?>
                        Search Results
                    <?php else: ?>
                        Search
                    <?php endif; ?>
                </h1>

                <?php if ($query !== ''): ?>
                    <p class="search-hero-sub">
                        Found <strong><?= $totalCount ?></strong> result<?= $totalCount !== 1 ? 's' : '' ?> for "<strong><?= htmlspecialchars($query) ?></strong>"
                    </p>
                <?php else: ?>
                    <p class="search-hero-sub">
                        Search for courses, categories, or site content
                    </p>
                <?php endif; ?>

                <!-- Search form -->
                <form class="search-hero-form" action="<?= BASE_URL ?>/search" method="GET" data-aos="fade-up" data-aos-delay="100">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           name="q"
                           placeholder="Type your search query..."
                           value="<?= htmlspecialchars($query) ?>"
                           autofocus>
                    <button type="submit">Search</button>
                </form>

            </div>

        </div>
    </div>
</section>

<!-- ═══ RESULTS ═══════════════════════════════════════════════════ -->
<?php if ($query !== ''): ?>

    <section class="py-5 bg-white">
        <div class="container">

            <?php if ($totalCount === 0): ?>

                <!-- No results -->
                <div class="text-center py-5" data-aos="fade-up">
                    <i class="bi bi-search fs-1 d-block mb-3 text-muted opacity-50"></i>
                    <h4 class="mb-2">No Results Found</h4>
                    <p class="text-muted mb-4">We couldn't find anything matching "<strong><?= htmlspecialchars($query) ?></strong>"</p>
                    <p class="text-muted">Try using different keywords or browse our <a href="<?= BASE_URL ?>/courses">courses</a> and <a href="<?= BASE_URL ?>/categories">categories</a>.</p>
                </div>

            <?php else: ?>

                <!-- Courses results -->
                <?php if (!empty($results['courses'])): ?>
                    <div class="search-results-section" data-aos="fade-up">
                        <h3 class="search-results-heading">
                            <i class="bi bi-play-circle-fill me-2 text-primary"></i>
                            Courses <span class="badge bg-primary"><?= count($results['courses']) ?></span>
                        </h3>

                        <div class="search-results-grid">
                            <?php foreach ($results['courses'] as $item): ?>
                                <a href="<?= htmlspecialchars($item['url']) ?>" class="search-result-card">
                                    <div class="search-result-icon">
                                        <i class="bi <?= htmlspecialchars($item['icon']) ?>"></i>
                                    </div>
                                    <div class="search-result-content">
                                        <h5 class="search-result-title"><?= htmlspecialchars($item['title']) ?></h5>
                                        <p class="search-result-desc"><?= htmlspecialchars($item['description']) ?></p>
                                        <span class="search-result-meta">
                                            <i class="bi bi-grid-fill me-1"></i><?= htmlspecialchars($item['meta']) ?>
                                        </span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Categories results -->
                <?php if (!empty($results['categories'])): ?>
                    <div class="search-results-section" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="search-results-heading">
                            <i class="bi bi-grid-fill me-2 text-success"></i>
                            Categories <span class="badge bg-success"><?= count($results['categories']) ?></span>
                        </h3>

                        <div class="search-results-grid">
                            <?php foreach ($results['categories'] as $item): ?>
                                <a href="<?= htmlspecialchars($item['url']) ?>" class="search-result-card">
                                    <div class="search-result-icon">
                                        <i class="bi <?= htmlspecialchars($item['icon']) ?>"></i>
                                    </div>
                                    <div class="search-result-content">
                                        <h5 class="search-result-title"><?= htmlspecialchars($item['title']) ?></h5>
                                        <?php if (!empty($item['description'])): ?>
                                            <p class="search-result-desc"><?= htmlspecialchars($item['description']) ?></p>
                                        <?php endif; ?>
                                        <span class="search-result-meta">
                                            <i class="bi bi-book-fill me-1"></i><?= htmlspecialchars($item['meta']) ?>
                                        </span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Pages results -->
                <?php if (!empty($results['pages'])): ?>
                    <div class="search-results-section" data-aos="fade-up" data-aos-delay="200">
                        <h3 class="search-results-heading">
                            <i class="bi bi-file-text-fill me-2 text-info"></i>
                            Pages <span class="badge bg-info"><?= count($results['pages']) ?></span>
                        </h3>

                        <div class="search-results-grid">
                            <?php foreach ($results['pages'] as $item): ?>
                                <a href="<?= htmlspecialchars($item['url']) ?>" class="search-result-card">
                                    <div class="search-result-icon">
                                        <i class="bi <?= htmlspecialchars($item['icon']) ?>"></i>
                                    </div>
                                    <div class="search-result-content">
                                        <h5 class="search-result-title"><?= htmlspecialchars($item['title']) ?></h5>
                                        <p class="search-result-desc"><?= htmlspecialchars($item['description']) ?></p>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

            <?php endif; ?>

        </div>
    </section>

<?php endif; ?>

<!-- Styles -->
<style>
/* ── Hero ──────────────────────────────────────────────────── */
.search-hero-section {
    position: relative;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    overflow: hidden;
}
.search-hero-bg {
    position: absolute;
    inset: 0;
    background: 
        radial-gradient(circle at 30% 40%, rgba(59, 130, 246, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 70% 60%, rgba(16, 185, 129, 0.12) 0%, transparent 50%);
    pointer-events: none;
}
.search-hero-heading {
    font-family: 'Poppins', sans-serif;
    font-size: 2.5rem;
    font-weight: 900;
    color: #f8fafc;
    margin: 0 0 12px;
}
.search-hero-sub {
    font-size: 1rem;
    color: #cbd5e1;
    margin: 0 0 24px;
}

/* ── Hero Search Form ──────────────────────────────────────── */
.search-hero-form {
    display: flex;
    align-items: center;
    background: #ffffff;
    border-radius: 50px;
    padding: 6px 6px 6px 20px;
    max-width: 600px;
    margin: 0 auto;
    box-shadow: 0 10px 30px rgba(0,0,0,.25);
}
.search-hero-form i {
    color: #94a3b8;
    font-size: 1.1rem;
    margin-right: 12px;
}
.search-hero-form input {
    flex: 1;
    border: none;
    outline: none;
    font-size: .95rem;
    color: #1e293b;
    padding: 10px 0;
}
.search-hero-form input::placeholder {
    color: #94a3b8;
}
.search-hero-form button {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #ffffff;
    border: none;
    border-radius: 50px;
    padding: 10px 28px;
    font-weight: 700;
    font-size: .9rem;
    cursor: pointer;
    transition: .2s;
}
.search-hero-form button:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(59, 130, 246, .4);
}

/* ── Results Section ───────────────────────────────────────── */
.search-results-section {
    margin-bottom: 40px;
}
.search-results-heading {
    font-family: 'Poppins', sans-serif;
    font-size: 1.3rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
}
.search-results-heading .badge {
    margin-left: 10px;
    font-size: .75rem;
}

/* ── Result Cards ──────────────────────────────────────────── */
.search-results-grid {
    display: grid;
    gap: 16px;
}
.search-result-card {
    display: flex;
    gap: 16px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 20px;
    text-decoration: none;
    transition: .3s;
}
.search-result-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(0,0,0,.12);
    border-color: #cbd5e1;
}

.search-result-icon {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 1.3rem;
}

.search-result-content {
    flex: 1;
}

.search-result-title {
    font-family: 'Poppins', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 6px;
}

.search-result-desc {
    font-size: .85rem;
    color: #64748b;
    margin: 0 0 8px;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.search-result-meta {
    font-size: .75rem;
    color: #94a3b8;
    font-weight: 600;
}

/* ── Responsive ────────────────────────────────────────────── */
@media (max-width: 768px) {
    .search-hero-heading {
        font-size: 2rem;
    }
    .search-hero-form {
        flex-direction: column;
        align-items: stretch;
        border-radius: 16px;
        padding: 16px;
    }
    .search-hero-form button {
        margin-top: 12px;
    }
}
</style>
