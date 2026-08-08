<?php

$year = date('Y');

?>

<footer class="footer-section bg-dark text-white pt-5">

    <div class="container">

        <div class="row gy-5">

            <!-- Company -->

            <div class="col-lg-4">

                <div class="d-flex align-items-center mb-3">

                    <img
                        src="<?= BASE_URL ?>/public/assets/images/blackburn-academy-logo.png"
                        width="56"
                        height="56"
                        class="me-3 rounded-3"
                        style="object-fit:contain;"
                        alt="Blackburn Business Academy logo">

                    <div>

                        <h4 class="fw-bold mb-0">

                            Blackburn

                        </h4>

                        <small class="text-light">

                            Business Academy

                        </small>

                    </div>

                </div>

                <p class="text-light opacity-75">

                    Learn practical Accounting, Finance,
                    Marketing, Leadership and Artificial
                    Intelligence from industry professionals.

                </p>

                <div class="d-flex gap-2 mt-4">

                    <a href="#" class="social-icon">

                        <i class="bi bi-facebook"></i>

                    </a>

                    <a href="#" class="social-icon">

                        <i class="bi bi-linkedin"></i>

                    </a>

                    <a href="#" class="social-icon">

                        <i class="bi bi-youtube"></i>

                    </a>

                    <a href="#" class="social-icon">

                        <i class="bi bi-instagram"></i>

                    </a>

                </div>

            </div>

            <!-- Courses -->

            <div class="col-lg-2">

                <h5 class="fw-bold mb-4">

                    Courses

                </h5>

                <ul class="footer-links">

                    <li><a href="#">Accounting</a></li>

                    <li><a href="#">Marketing</a></li>

                    <li><a href="#">Finance</a></li>

                    <li><a href="#">Leadership</a></li>

                    <li><a href="#">Artificial Intelligence</a></li>

                    <li><a href="#">Business Strategy</a></li>

                </ul>

            </div>

            <!-- Company -->

            <div class="col-lg-2">

                <h5 class="fw-bold mb-4">

                    Company

                </h5>

                <ul class="footer-links">

                    <li>

                        <a href="<?= BASE_URL ?>">

                            Home

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>/about">

                            About

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>/courses">

                            Courses

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>/contact">

                            Contact

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>/faq">

                            FAQ

                        </a>

                    </li>

                </ul>

            </div>

            <!-- Newsletter -->

            <div class="col-lg-4">

                <h5 class="fw-bold mb-4">

                    Stay Updated

                </h5>

                <p class="text-light opacity-75">

                    Subscribe to receive free business tips,
                    new courses and academy news.

                </p>

                <form>

                    <div class="input-group">

                        <input
                            type="email"
                            class="form-control rounded-start-pill"
                            placeholder="Your Email">

                        <button
                            class="btn btn-primary rounded-end-pill px-4">

                            Subscribe

                        </button>

                    </div>

                </form>

                <div class="mt-4">

                    <div>

                        <i class="bi bi-geo-alt-fill me-2"></i>

                        Perth, Western Australia

                    </div>

                    <div>

                        <i class="bi bi-envelope-fill me-2"></i>

                        info@blackburnaccounting.com.au

                    </div>

                    <div>

                        <i class="bi bi-telephone-fill me-2"></i>

                        +61 (08) 6454 5831

                    </div>

                </div>

            </div>

        </div>

        <hr class="border-secondary my-5">

        <div class="row">

            <div class="col-md-6">

                <small>

                    © <?= $year; ?>

                    Blackburn Business Academy.

                    All Rights Reserved.

                </small>

            </div>

            <div class="col-md-6 text-md-end">

                <small>

                    <a href="<?= BASE_URL ?>/privacy"
                       class="text-decoration-none text-light me-3">

                        Privacy

                    </a>

                    <a href="<?= BASE_URL ?>/terms"
                       class="text-decoration-none text-light me-3">

                        Terms

                    </a>

                    <a href="<?= BASE_URL ?>/cookies"
                       class="text-decoration-none text-light">

                        Cookies

                    </a>

                </small>

            </div>

        </div>

    </div>

</footer>