<?php
/**
 * --------------------------------------------------------
 * Blackburn Business Academy
 * Account Locked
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

<i class="bi bi-shield-lock-fill text-danger display-1"></i>

</div>

<h1 class="fw-bold">

Account Temporarily Locked

</h1>

<p class="lead text-muted">

Too many unsuccessful login attempts.

</p>

<div class="alert alert-danger mt-4">

For your security,
your account has been temporarily locked.

Please try again in 15 minutes
or reset your password.

</div>

<div class="row mt-5">

<div class="col-md-6">

<a href="<?= BASE_URL ?>/forgot-password"

class="btn btn-warning w-100 btn-lg">

Reset Password

</a>

</div>

<div class="col-md-6">

<a href="<?= BASE_URL ?>/contact"

class="btn btn-outline-secondary w-100 btn-lg">

Contact Support

</a>

</div>

</div>

<hr class="my-5">

<p class="text-muted">

Need immediate assistance?

support@blackburnacademy.com

</p>

</div>

</div>

</div>

</div>

</div>

</section>