<?php
/**
 * --------------------------------------------------------
 * Blackburn Business Academy
 * Two-Factor Authentication
 * --------------------------------------------------------
 */

defined('BASE_PATH') or exit('No direct script access allowed');
?>

<section class="min-vh-100 d-flex align-items-center bg-light">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-6">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-body p-5">

<div class="text-center mb-5">

<i class="bi bi-phone-fill text-primary display-2"></i>

<h2 class="fw-bold mt-4">

Two-Factor Authentication

</h2>

<p class="text-muted">

Enter the 6-digit verification code sent
to your email or authenticator app.

</p>

</div>

<form action="<?= BASE_URL ?>/two-factor"

method="POST">

<div class="mb-4">

<label class="form-label">

Verification Code

</label>

<input

type="text"

maxlength="6"

class="form-control form-control-lg text-center fw-bold"

name="code"

placeholder="000000"

required>

</div>

<button

class="btn btn-primary btn-lg w-100">

Verify Code

</button>

</form>

<div class="text-center mt-4">

Didn't receive the code?

</div>

<div class="d-grid mt-3">

<button

class="btn btn-outline-secondary">

Resend Code

</button>

</div>

<hr class="my-4">

<div class="text-center">

<a href="<?= BASE_URL ?>/logout">

Cancel Login

</a>

</div>

</div>

</div>

</div>

</div>

</div>

</section>