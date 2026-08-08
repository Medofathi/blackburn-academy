<?php
/**
 * --------------------------------------------------------
 * Blackburn Business Academy
 * Forgot Password Page
 * --------------------------------------------------------
 */

defined('BASE_PATH') or exit('No direct script access allowed');
?>

<section class="min-vh-100 d-flex align-items-center bg-light">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-10">

                <div class="row shadow-lg rounded-4 overflow-hidden bg-white">

                    <!-- Left Side -->

                    <div class="col-lg-5 bg-primary text-white d-none d-lg-flex">

                        <div class="p-5 d-flex flex-column justify-content-center">

                            <span class="badge bg-warning text-dark px-3 py-2 mb-3">

                                Password Recovery

                            </span>

                            <h1 class="display-5 fw-bold">

                                Forgot Your Password?

                            </h1>

                            <p class="lead mt-4">

                                No worries. Enter your email address and we'll
                                send you a secure password reset link.

                            </p>

                            <div class="mt-5">

                                <div class="mb-3">

                                    <i class="bi bi-shield-lock-fill fs-2 me-2"></i>

                                    Secure Recovery

                                </div>

                                <div class="mb-3">

                                    <i class="bi bi-envelope-check-fill fs-2 me-2"></i>

                                    Email Verification

                                </div>

                                <div>

                                    <i class="bi bi-key-fill fs-2 me-2"></i>

                                    Create New Password

                                </div>

                            </div>

                            <img
                                src="<?= ASSET_URL ?>/images/forgot-password.png"
                                class="img-fluid mt-5"
                                alt="Forgot Password">

                        </div>

                    </div>

                    <!-- Right Side -->

                    <div class="col-lg-7">

                        <div class="p-5">

                            <div class="text-center mb-5">

                                <i class="bi bi-envelope-lock-fill text-primary display-3"></i>

                                <h2 class="fw-bold mt-3">

                                    Reset Password

                                </h2>

                                <p class="text-muted">

                                    Enter your registered email address.

                                </p>

                            </div>

                            <!-- Success Message -->

                            <?php if(isset($_GET['success'])): ?>

                                <div class="alert alert-success">

                                    Password reset instructions have been sent to your email.

                                </div>

                            <?php endif; ?>

                            <!-- Error Message -->

                            <?php if(isset($_GET['error'])): ?>

                                <div class="alert alert-danger">

                                    We couldn't find an account with that email.

                                </div>

                            <?php endif; ?>

                            <form
                                action="<?= BASE_URL ?>/forgot-password"
                                method="POST">

                                <div class="mb-4">

                                    <label class="form-label">

                                        Email Address

                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-text">

                                            <i class="bi bi-envelope-fill"></i>

                                        </span>

                                        <input
                                            type="email"
                                            name="email"
                                            class="form-control"
                                            placeholder="Enter your email"
                                            required>

                                    </div>

                                </div>

                                <button
                                    class="btn btn-primary btn-lg w-100">

                                    <i class="bi bi-send-fill me-2"></i>

                                    Send Reset Link

                                </button>

                            </form>

                            <hr class="my-4">

                            <div class="text-center">

                                Remember your password?

                                <a
                                    href="<?= BASE_URL ?>/login"
                                    class="fw-bold text-decoration-none">

                                    Login Here

                                </a>

                            </div>

                            <div class="text-center mt-3">

                                Don't have an account?

                                <a
                                    href="<?= BASE_URL ?>/register"
                                    class="fw-bold text-decoration-none">

                                    Create One

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>