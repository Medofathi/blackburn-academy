<?php
/**
 * Blackburn Business Academy
 * Layout Header
 */

defined('BASE_PATH') or exit('No direct script access allowed');

$app = require CONFIG_PATH . '/app.php';

$pageTitle = $title ?? 'Blackburn Business Academy';
$pageDescription = $description ?? 'Professional Online Business Learning Platform';
$pageKeywords = $keywords ?? 'Accounting, Marketing, Finance, Business, Online Learning';

?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>

    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($pageTitle) ?> | <?= htmlspecialchars($app['name']) ?></title>

    <meta name="description"
          content="<?= htmlspecialchars($pageDescription) ?>">

    <meta name="keywords"
          content="<?= htmlspecialchars($pageKeywords) ?>">

    <meta name="author"
          content="Blackburn Business Academy">

    <meta name="robots"
          content="index,follow">

    <meta name="theme-color"
          content="#0d6efd">

    <!-- Open Graph -->

    <meta property="og:type"
          content="website">

    <meta property="og:title"
          content="<?= htmlspecialchars($pageTitle) ?>">

    <meta property="og:description"
          content="<?= htmlspecialchars($pageDescription) ?>">

    <meta property="og:image"
          content="<?= ASSET_URL ?>/images/og-image.jpg">

    <meta property="og:url"
          content="<?= BASE_URL ?>">

    <!-- Twitter -->

    <meta name="twitter:card"
          content="summary_large_image">

    <meta name="twitter:title"
          content="<?= htmlspecialchars($pageTitle) ?>">

    <meta name="twitter:description"
          content="<?= htmlspecialchars($pageDescription) ?>">

    <!-- Favicon -->

    <link rel="icon"
          type="image/png"
          href="<?= ASSET_URL ?>/images/blackburn-academy-logo.png">

    <link rel="apple-touch-icon"
          href="<?= ASSET_URL ?>/images/blackburn-academy-logo.png">

    <!-- Google Fonts -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <!-- Font Awesome -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
          rel="stylesheet">

    <!-- Animate On Scroll -->

    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css"
          rel="stylesheet">

    <!-- Theme CSS -->

    <link rel="stylesheet"
          href="<?= ASSET_URL ?>/css/theme.css">

    <link rel="stylesheet"
          href="<?= ASSET_URL ?>/css/components.css">

    <link rel="stylesheet"
          href="<?= ASSET_URL ?>/css/dashboard.css">

    <link rel="stylesheet"
          href="<?= ASSET_URL ?>/css/responsive.css">

    <link rel="stylesheet"
          href="<?= ASSET_URL ?>/css/dark.css">

</head>

<body>

<div id="app">

<!-- Loading Screen -->

<div id="loader">

    <div class="spinner-border text-primary"
         role="status">

        <span class="visually-hidden">
            Loading...
        </span>

    </div>

</div>