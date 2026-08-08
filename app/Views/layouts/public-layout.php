<?php

declare(strict_types=1);

/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy
 * Public Layout
 * ---------------------------------------------------------------
 * All vendor libraries loaded from CDN.
 * Local custom CSS loaded from /public/assets/css/
 * ---------------------------------------------------------------
 */

$title       = $title       ?? 'Blackburn Business Academy';
$description = $description ?? 'Learn Accounting, Marketing, Leadership, AI and Business Skills with Blackburn Business Academy.';
$page        = $page        ?? '';

?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= htmlspecialchars($description) ?>">
    <meta name="author" content="Blackburn Business Academy">

    <!-- Open Graph -->
    <meta property="og:title"       content="<?= htmlspecialchars($title) ?> | Blackburn Business Academy">
    <meta property="og:description" content="<?= htmlspecialchars($description) ?>">
    <meta property="og:type"        content="website">
    <meta property="og:url"         content="<?= BASE_URL ?>">

    <title><?= htmlspecialchars($title) ?> | Blackburn Business Academy</title>

    <!-- ── VENDOR CSS (CDN) ──────────────────────────────────── -->

    <!-- Bootstrap 5.3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons 1.11 -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AOS — Animate on Scroll -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

    <!-- Swiper 11 -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Google Fonts: Inter + Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- ── LOCAL CSS ─────────────────────────────────────────── -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/components.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/responsive.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/dark.css">

</head>

<body class="<?= $page ? 'page-' . htmlspecialchars($page) : '' ?>">

    <!-- Flash messages (rendered by controller via session) -->
    <?php if (function_exists('App\Core\Session::flash') || class_exists('App\Core\Session')): ?>
        <?php
        $flashSuccess = \App\Core\Session::flash('success');
        $flashError   = \App\Core\Session::flash('error');
        $flashInfo    = \App\Core\Session::flash('info');
        ?>
        <?php if ($flashSuccess || $flashError || $flashInfo): ?>
            <div class="flash-wrapper" id="flashWrapper">
                <?php if ($flashSuccess): ?>
                    <div class="flash-toast success">
                        <i class="bi bi-check-circle-fill flash-icon text-success"></i>
                        <span class="flash-message"><?= htmlspecialchars($flashSuccess) ?></span>
                        <button class="flash-close" aria-label="Close">&times;</button>
                    </div>
                <?php endif; ?>
                <?php if ($flashError): ?>
                    <div class="flash-toast error">
                        <i class="bi bi-x-circle-fill flash-icon text-danger"></i>
                        <span class="flash-message"><?= htmlspecialchars($flashError) ?></span>
                        <button class="flash-close" aria-label="Close">&times;</button>
                    </div>
                <?php endif; ?>
                <?php if ($flashInfo): ?>
                    <div class="flash-toast info">
                        <i class="bi bi-info-circle-fill flash-icon text-primary"></i>
                        <span class="flash-message"><?= htmlspecialchars($flashInfo) ?></span>
                        <button class="flash-close" aria-label="Close">&times;</button>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Navigation -->
    <?php require BASE_PATH . '/app/Views/layouts/navigation/navbar.php'; ?>

    <!-- Page content -->
    <main id="main-content">
        <?= $content ?>
    </main>

    <!-- Footer -->
    <?php require BASE_PATH . '/app/Views/layouts/footers/footer.php'; ?>

    <!-- ── VENDOR JS (CDN) ───────────────────────────────────── -->

    <!-- Bootstrap Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

    <!-- Swiper -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- CountUp.js -->
    <script src="https://cdn.jsdelivr.net/npm/countup.js@2.8.0/dist/countUp.umd.js"></script>

    <!-- ── LOCAL JS ──────────────────────────────────────────── -->

    <!-- Theme toggle (must load before app.js so BBATheme is available) -->
    <script src="<?= BASE_URL ?>/public/assets/js/theme.js"></script>

    <!-- Main app script -->
    <script src="<?= BASE_URL ?>/public/assets/js/app.js"></script>

</body>

</html>
