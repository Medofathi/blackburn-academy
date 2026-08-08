<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Login
 * ---------------------------------------------------------------
 */
use App\Core\Session;
$errorMsg   = Session::flash('error');
$successMsg = Session::flash('success');
$oldEmail   = Session::old('email');
?>

<div class="auth-page-wrapper">

    <!-- ── Left Panel ─────────────────────────────────────── -->
    <div class="auth-left-panel d-none d-lg-flex">

        <div class="auth-left-inner">

            <!-- Logo -->
            <a href="<?= BASE_URL ?>" class="auth-logo mb-5 d-flex align-items-center gap-3">
                <img src="<?= BASE_URL ?>/public/assets/images/blackburn-academy-logo.png"
                     alt="Blackburn Business Academy logo"
                     width="54"
                     height="54"
                     style="object-fit:contain;">
                <div>
                    <span class="auth-logo-name d-block">Blackburn</span>
                    <span class="auth-logo-sub d-block">Business Academy</span>
                </div>
            </a>

            <span class="auth-left-tag mb-4 d-inline-flex">
                <i class="bi bi-mortarboard-fill me-2"></i> Welcome Back
            </span>

            <h2 class="auth-left-heading">
                Continue Your<br>Learning Journey
            </h2>

            <p class="auth-left-sub mt-3">
                Access 150+ professional business courses,
                track your progress and earn certificates.
            </p>

            <ul class="auth-left-features mt-5">
                <li><i class="bi bi-check-circle-fill"></i> Learn from industry experts</li>
                <li><i class="bi bi-check-circle-fill"></i> Earn professional certificates</li>
                <li><i class="bi bi-check-circle-fill"></i> Study at your own pace</li>
                <li><i class="bi bi-check-circle-fill"></i> Lifetime access to all materials</li>
            </ul>

            <!-- Testimonial quote -->
            <div class="auth-left-quote mt-5">
                <p class="mb-2">"Blackburn Academy changed my career. The accounting course was exactly what I needed."</p>
                <div class="d-flex align-items-center gap-2 mt-3">
                    <div class="auth-quote-avatar">S</div>
                    <div>
                        <strong class="d-block" style="font-size:.88rem;">Sarah K.</strong>
                        <span style="font-size:.78rem;opacity:.7;">Student, Kenya</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Decorative blobs -->
        <div class="auth-blob auth-blob-1"></div>
        <div class="auth-blob auth-blob-2"></div>

    </div>

    <!-- ── Right Panel — Form ─────────────────────────────── -->
    <div class="auth-right-panel">

        <div class="auth-form-wrap">

            <!-- Mobile logo -->
            <a href="<?= BASE_URL ?>" class="auth-mobile-logo d-flex d-lg-none align-items-center gap-2 mb-5">
                <img src="<?= BASE_URL ?>/public/assets/images/blackburn-academy-logo.png"
                     alt="Blackburn Business Academy logo"
                     width="40"
                     height="40"
                     style="object-fit:contain;">
                <div>
                    <div class="fw-bold lh-1" style="color:#0f172a;">Blackburn</div>
                    <small class="text-muted">Business Academy</small>
                </div>
            </a>

            <h1 class="auth-form-title">Sign In</h1>
            <p class="auth-form-sub">Welcome back — please log in to your account.</p>

            <!-- Flash messages -->
            <?php if ($errorMsg): ?>
                <div class="alert-custom alert-error-custom mb-4" role="alert">
                    <i class="bi bi-x-circle-fill alert-icon"></i>
                    <span><?= htmlspecialchars($errorMsg) ?></span>
                </div>
            <?php endif; ?>
            <?php if ($successMsg): ?>
                <div class="alert-custom alert-success-custom mb-4" role="alert">
                    <i class="bi bi-check-circle-fill alert-icon"></i>
                    <span><?= htmlspecialchars($successMsg) ?></span>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="<?= BASE_URL ?>/login" method="POST" novalidate>

                <!-- Email -->
                <div class="auth-field mb-4">
                    <label class="auth-label" for="email">Email Address</label>
                    <div class="auth-input-wrap">
                        <i class="bi bi-envelope auth-input-icon"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="auth-input"
                            placeholder="you@email.com"
                            value="<?= htmlspecialchars($oldEmail ?? '') ?>"
                            autocomplete="email"
                            required>
                    </div>
                </div>

                <!-- Password -->
                <div class="auth-field mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="auth-label mb-0" for="loginPassword">Password</label>
                        <a href="<?= BASE_URL ?>/forgot-password" class="auth-forgot-link">Forgot password?</a>
                    </div>
                    <div class="auth-input-wrap">
                        <i class="bi bi-lock auth-input-icon"></i>
                        <input
                            type="password"
                            id="loginPassword"
                            name="password"
                            class="auth-input"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required>
                        <button type="button"
                                class="auth-eye-btn"
                                aria-label="Toggle password visibility"
                                onclick="toggleAuthPassword('loginPassword', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember me -->
                <div class="d-flex align-items-center mb-5">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label text-muted" for="remember" style="font-size:.88rem;">
                            Keep me logged in
                        </label>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" class="auth-submit-btn">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Sign In
                </button>

            </form>

            <!-- Divider -->
            <div class="auth-divider">
                <span>or continue with</span>
            </div>

            <!-- Social buttons -->
            <div class="d-grid gap-3">
                <button class="auth-social-btn auth-social-google" type="button">
                    <i class="bi bi-google me-2"></i> Continue with Google
                </button>
                <button class="auth-social-btn auth-social-microsoft" type="button">
                    <i class="bi bi-microsoft me-2"></i> Continue with Microsoft
                </button>
            </div>

            <!-- Register link -->
            <p class="auth-switch-link">
                Don't have an account?
                <a href="<?= BASE_URL ?>/register">Create a free account</a>
            </p>

        </div>

    </div>

</div>

<!-- ── Auth shared CSS ──────────────────────────────────────── -->
<?php require BASE_PATH . '/app/Views/auth/auth-styles.php'; ?>

<!-- ── Auth JS ─────────────────────────────────────────────── -->
<script>
function toggleAuthPassword(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type    = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type    = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
