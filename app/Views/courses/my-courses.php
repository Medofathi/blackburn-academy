<?php
$ti = $title ?? 'My Courses';
$courses = $courses ?? [];
?>
<section class="py-5">
    <div class="container">
        <h2 class="mb-4"><?= htmlspecialchars($ti) ?></h2>
        <?php if (empty($courses)): ?>
            <div class="empty-state">
                <h4>No enrolled courses yet</h4>
                <p>Browse available courses and enrol to get started.</p>
                <a href="<?= BASE_URL ?>/courses" class="btn btn-primary mt-3">Browse Courses</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($courses as $c):
                    $slug = $c['slug'] ?? '';
                    $price = $c['price'] ?? 0;
                    $isFree = ($price == 0);
                ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card p-3 h-100">
                            <h5 class="mb-2"><a href="<?= BASE_URL ?>/course?slug=<?= urlencode($slug) ?>"><?= htmlspecialchars($c['title']) ?></a></h5>
                            <p class="text-muted small mb-2"><?= htmlspecialchars($c['category'] ?? '') ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <a href="<?= BASE_URL ?>/course?slug=<?= urlencode($slug) ?>" class="btn btn-outline-secondary btn-sm">View Course</a>
                                <?php if ($isFree): ?>
                                    <span class="badge-pill badge-success">Free</span>
                                <?php else: ?>
                                    <span class="badge-pill badge-primary">Paid</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
