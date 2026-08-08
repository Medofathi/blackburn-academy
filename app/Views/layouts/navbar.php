<?php

$currentUrl = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

function active($url, $currentUrl)
{
    return $url == $currentUrl ? 'active' : '';
}

$isLoggedIn = false;

// Later
// $isLoggedIn = Auth::check();

?>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

    <div class="container">

        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>">

            <i class="bi bi-mortarboard-fill text-primary"></i>

            Blackburn Business Academy

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMain">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMain">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link <?= active('/', $currentUrl); ?>"
                       href="<?= BASE_URL ?>">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= active('/courses', $currentUrl); ?>"
                       href="<?= BASE_URL ?>/courses">
                        Courses
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= active('/about', $currentUrl); ?>"
                       href="<?= BASE_URL ?>/about">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= active('/contact', $currentUrl); ?>"
                       href="<?= BASE_URL ?>/contact">
                        Contact
                    </a>
                </li>

            </ul>

            <form class="d-flex me-3">

                <input class="form-control"
                       type="search"
                       placeholder="Search Courses">

            </form>

            <button id="theme-toggle"
                    class="btn btn-light me-2">

                <i class="bi bi-moon-stars"></i>

            </button>

            <?php if(!$isLoggedIn): ?>

                <a href="<?= BASE_URL ?>/login"
                   class="btn btn-outline-primary me-2">

                    Login

                </a>

                <a href="<?= BASE_URL ?>/register"
                   class="btn btn-primary">

                    Register

                </a>

            <?php else: ?>

                <div class="dropdown">

                    <button class="btn btn-primary dropdown-toggle"
                            data-bs-toggle="dropdown">

                        Mohamed

                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                            <a class="dropdown-item"
                               href="<?= BASE_URL ?>/student/dashboard">

                                Dashboard

                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="<?= BASE_URL ?>/profile">

                                Profile

                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>

                            <a class="dropdown-item"
                               href="<?= BASE_URL ?>/logout">

                                Logout

                            </a>

                        </li>

                    </ul>

                </div>

            <?php endif; ?>

        </div>

    </div>

</nav>