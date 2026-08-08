<?php
/**
 * --------------------------------------------------------
 * Blackburn Business Academy
 * Verify Email
 * --------------------------------------------------------
 */

defined('BASE_PATH') or exit('No direct script access allowed');
?>

<section class="min-vh-100 d-flex align-items-center bg-light">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card border-0 shadow-lg rounded-4">

                    <div class="card-body p-5 text-center">

                        <div class="mb-4">

                            <i class="bi bi-envelope-check-fill text-primary display-1"></i>

                        </div>

                        <h1 class="fw-bold mb-3">

                            Verify Your Email Address

                        </h1>

                        <p class="lead text-muted">

                            Thank you for registering with
                            <strong>Blackburn Business Academy</strong>.
                        </p>

                        <p class="text-muted">

                            We've sent a verification email to your registered
                            email address.

                            Please click the verification link before logging in.

                        </p>

                        <div class="alert alert-info mt-4">

                            <i class="bi bi-info-circle-fill me-2"></i>

                            If you don't see the email,
                            please check your Spam or Junk folder.

                        </div>

                        <div class="d-grid gap-3 mt-5">

                            <form action="<?= BASE_URL ?>/resend-verification"
                                  method="POST">

                                <button
                                    class="btn btn-primary btn-lg w-100">

                                    <i class="bi bi-envelope-arrow-up me-2"></i>

                                    Resend Verification Email

                                </button>

                            </form>

                            <a
                                href="<?= BASE_URL ?>/login"
                                class="btn btn-outline-secondary btn-lg">

                                <i class="bi bi-box-arrow-in-right me-2"></i>

                                Return to Login

                            </a>

                        </div>

                        <hr class="my-5">

                        <div class="row text-center">

                            <div class="col-md-4">

                                <i class="bi bi-shield-check text-success display-6"></i>

                                <h6 class="mt-3">

                                    Secure Account

                                </h6>

                            </div>

                            <div class="col-md-4">

                                <i class="bi bi-lock-fill text-primary display-6"></i>

                                <h6 class="mt-3">

                                    Email Protected

                                </h6>

                            </div>

                            <div class="col-md-4">

                                <i class="bi bi-patch-check-fill text-warning display-6"></i>

                                <h6 class="mt-3">

                                    Verified Identity

                                </h6>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>