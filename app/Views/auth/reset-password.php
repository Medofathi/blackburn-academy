<?php
/**
 * --------------------------------------------------------
 * Blackburn Business Academy
 * Reset Password
 * --------------------------------------------------------
 */

defined('BASE_PATH') or exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| In production:
|
| $token = $_GET['token'] ?? '';
| Validate the token before displaying this page.
|--------------------------------------------------------------------------
*/
?>

<section class="min-vh-100 d-flex align-items-center bg-light">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-10">

                <div class="row shadow-lg rounded-4 overflow-hidden bg-white">

                    <!-- Left -->

                    <div class="col-lg-5 bg-success text-white d-none d-lg-flex">

                        <div class="p-5 d-flex flex-column justify-content-center h-100">

                            <span class="badge bg-warning text-dark px-3 py-2 mb-4">

                                Secure Password Reset

                            </span>

                            <h1 class="display-5 fw-bold">

                                Create a New Password

                            </h1>

                            <p class="lead mt-4">

                                Choose a strong password to protect
                                your Blackburn Business Academy account.

                            </p>

                            <div class="mt-5">

                                <div class="mb-4">

                                    <i class="bi bi-shield-lock-fill fs-2 me-2"></i>

                                    Secure Account

                                </div>

                                <div class="mb-4">

                                    <i class="bi bi-key-fill fs-2 me-2"></i>

                                    Strong Password

                                </div>

                                <div>

                                    <i class="bi bi-check-circle-fill fs-2 me-2"></i>

                                    Safe Learning Experience

                                </div>

                            </div>

                            <img
                                src="<?= ASSET_URL ?>/images/reset-password.png"
                                class="img-fluid mt-5"
                                alt="Reset Password">

                        </div>

                    </div>

                    <!-- Right -->

                    <div class="col-lg-7">

                        <div class="p-5">

                            <div class="text-center mb-5">

                                <i class="bi bi-key-fill text-success display-3"></i>

                                <h2 class="fw-bold mt-3">

                                    Reset Password

                                </h2>

                                <p class="text-muted">

                                    Enter your new password below.

                                </p>

                            </div>

                            <!-- Example Alerts -->

                            <?php if(isset($_GET['error'])): ?>

                                <div class="alert alert-danger">

                                    Invalid or expired password reset link.

                                </div>

                            <?php endif; ?>

                            <?php if(isset($_GET['success'])): ?>

                                <div class="alert alert-success">

                                    Password successfully changed.

                                </div>

                            <?php endif; ?>

                            <form
                                action="<?= BASE_URL ?>/reset-password"
                                method="POST">

                                <!-- Hidden Reset Token -->

                                <input
                                    type="hidden"
                                    name="token"
                                    value="<?= htmlspecialchars($_GET['token'] ?? '') ?>">

                                <!-- Password -->

                                <div class="mb-4">

                                    <label class="form-label">

                                        New Password

                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-text">

                                            <i class="bi bi-lock-fill"></i>

                                        </span>

                                        <input
                                            type="password"
                                            id="password"
                                            name="password"
                                            class="form-control"
                                            required>

                                        <button
                                            class="btn btn-outline-secondary"
                                            type="button"
                                            onclick="togglePassword('password')">

                                            <i class="bi bi-eye"></i>

                                        </button>

                                    </div>

                                    <!-- Strength -->

                                    <div class="progress mt-2"
                                         style="height:8px;">

                                        <div
                                            id="strengthBar"
                                            class="progress-bar bg-danger"
                                            style="width:0%">

                                        </div>

                                    </div>

                                    <small class="text-muted">

                                        Use at least 8 characters,
                                        uppercase, lowercase,
                                        numbers and symbols.

                                    </small>

                                </div>

                                <!-- Confirm -->

                                <div class="mb-4">

                                    <label class="form-label">

                                        Confirm Password

                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-text">

                                            <i class="bi bi-lock-fill"></i>

                                        </span>

                                        <input
                                            type="password"
                                            id="confirmPassword"
                                            name="confirm_password"
                                            class="form-control"
                                            required>

                                        <button
                                            class="btn btn-outline-secondary"
                                            type="button"
                                            onclick="togglePassword('confirmPassword')">

                                            <i class="bi bi-eye"></i>

                                        </button>

                                    </div>

                                </div>

                                <button
                                    class="btn btn-success btn-lg w-100">

                                    <i class="bi bi-check-circle-fill me-2"></i>

                                    Save New Password

                                </button>

                            </form>

                            <hr class="my-4">

                            <div class="text-center">

                                <a href="<?= BASE_URL ?>/login">

                                    Return to Login

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<script>

function togglePassword(id){

    const input=document.getElementById(id);

    input.type=input.type==="password"?"text":"password";

}

const password=document.getElementById("password");
const bar=document.getElementById("strengthBar");

password.addEventListener("keyup",function(){

    let score=0;

    if(password.value.length>=8) score+=25;
    if(/[A-Z]/.test(password.value)) score+=25;
    if(/[0-9]/.test(password.value)) score+=25;
    if(/[^A-Za-z0-9]/.test(password.value)) score+=25;

    bar.style.width=score+"%";

    if(score<=25){

        bar.className="progress-bar bg-danger";

    }else if(score<=50){

        bar.className="progress-bar bg-warning";

    }else if(score<=75){

        bar.className="progress-bar bg-info";

    }else{

        bar.className="progress-bar bg-success";

    }

});

</script>