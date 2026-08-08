<?php

declare(strict_types=1);

use App\Core\View;

?>

<main id="homepage">

    <?php View::partial('home/hero'); ?>

    <?php View::partial('home/search'); ?>

    <?php View::partial('home/categories', ['categories' => $categories]); ?>

    <?php View::partial('home/featured', ['courses' => $courses]); ?>

    <?php View::partial('home/learning-paths'); ?>

    <?php View::partial('home/statistics'); ?>

    <?php View::partial('home/testimonials'); ?>

    <?php View::partial('home/partners'); ?>

    <?php View::partial('home/newsletter'); ?>

    <?php View::partial('home/footer-cta'); ?>

</main>