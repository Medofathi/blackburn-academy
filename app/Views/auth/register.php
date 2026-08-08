<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Register
 * ---------------------------------------------------------------
 */
use App\Core\Session;
$errorMsg = Session::flash('error');
$old      = fn(string $k) => htmlspecialchars(Session::old($k, ''));
?>

<div class="auth-page-wrapper">

    <!-- ── Left Panel ─────────────────────────────────────── -->
    <div class="auth-left-panel d-none d-lg-flex">

        <div class="auth-left-inner">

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
                <i class="bi bi-person-plus-fill me-2"></i> Join Today
            </span>

            <h2 class="auth-left-heading">
                Start Your Learning<br>Journey Today
            </h2>

            <p class="auth-left-sub mt-3">
                Create a free account and access professional
                Accounting, Marketing, Finance and Business courses.
            </p>

            <!-- Benefits -->
            <div class="auth-left-benefits mt-5">

                <div class="auth-benefit-item">
                    <div class="auth-benefit-icon" style="background:rgba(16,185,129,.15);color:#10b981;">
                        <i class="bi bi-book-fill"></i>
                    </div>
                    <div>
                        <strong>150+ Courses</strong>
                        <span class="d-block" style="font-size:.8rem;opacity:.75;">Accounting, Finance, Marketing, AI</span>
                    </div>
                </div>

                <div class="auth-benefit-item">
                    <div class="auth-benefit-icon" style="background:rgba(245,158,11,.15);color:#f59e0b;">
                        <i class="bi bi-award-fill"></i>
                    </div>
                    <div>
                        <strong>Professional Certificates</strong>
                        <span class="d-block" style="font-size:.8rem;opacity:.75;">Shareable on LinkedIn &amp; CV</span>
                    </div>
                </div>

                <div class="auth-benefit-item">
                    <div class="auth-benefit-icon" style="background:rgba(124,58,237,.15);color:#7c3aed;">
                        <i class="bi bi-robot"></i>
                    </div>
                    <div>
                        <strong>AI Tutor Included</strong>
                        <span class="d-block" style="font-size:.8rem;opacity:.75;">Instant help, available 24/7</span>
                    </div>
                </div>

                <div class="auth-benefit-item">
                    <div class="auth-benefit-icon" style="background:rgba(37,99,235,.15);color:#2563eb;">
                        <i class="bi bi-infinity"></i>
                    </div>
                    <div>
                        <strong>Lifetime Access</strong>
                        <span class="d-block" style="font-size:.8rem;opacity:.75;">Learn at your own pace, forever</span>
                    </div>
                </div>

            </div>

        </div>

        <div class="auth-blob auth-blob-1"></div>
        <div class="auth-blob auth-blob-2"></div>

    </div>

    <!-- ── Right Panel — Form ─────────────────────────────── -->
    <div class="auth-right-panel">

        <div class="auth-form-wrap auth-form-wrap--wide">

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

            <h1 class="auth-form-title">Create Your Account</h1>
            <p class="auth-form-sub">Free forever. No credit card required.</p>

            <!-- Flash error -->
            <?php if ($errorMsg): ?>
                <div class="alert-custom alert-error-custom mb-4" role="alert">
                    <i class="bi bi-x-circle-fill alert-icon"></i>
                    <span><?= htmlspecialchars($errorMsg) ?></span>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="<?= BASE_URL ?>/register" method="POST" novalidate id="registerForm">

                <div class="row g-4">

                    <!-- First Name -->
                    <div class="col-md-6">
                        <div class="auth-field">
                            <label class="auth-label" for="firstName">First Name <span class="text-danger">*</span></label>
                            <div class="auth-input-wrap">
                                <i class="bi bi-person auth-input-icon"></i>
                                <input type="text" id="firstName" name="first_name"
                                       class="auth-input"
                                       placeholder="John"
                                       value="<?= $old('first_name') ?>"
                                       autocomplete="given-name" required>
                            </div>
                        </div>
                    </div>

                    <!-- Last Name -->
                    <div class="col-md-6">
                        <div class="auth-field">
                            <label class="auth-label" for="lastName">Last Name <span class="text-danger">*</span></label>
                            <div class="auth-input-wrap">
                                <i class="bi bi-person auth-input-icon"></i>
                                <input type="text" id="lastName" name="last_name"
                                       class="auth-input"
                                       placeholder="Smith"
                                       value="<?= $old('last_name') ?>"
                                       autocomplete="family-name" required>
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-12">
                        <div class="auth-field">
                            <label class="auth-label" for="regEmail">Email Address <span class="text-danger">*</span></label>
                            <div class="auth-input-wrap">
                                <i class="bi bi-envelope auth-input-icon"></i>
                                <input type="email" id="regEmail" name="email"
                                       class="auth-input"
                                       placeholder="you@email.com"
                                       value="<?= $old('email') ?>"
                                       autocomplete="email" required>
                            </div>
                        </div>
                    </div>

                    <!-- Phone + Country -->
                    <div class="col-md-6">
                        <div class="auth-field">
                            <label class="auth-label" for="phone">Phone Number</label>
                            <div class="auth-input-wrap">
                                <i class="bi bi-telephone auth-input-icon"></i>
                                <input type="tel" id="phone" name="phone"
                                       class="auth-input"
                                       placeholder="+61 000 000 000"
                                       value="<?= $old('phone') ?>"
                                       autocomplete="tel">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="auth-field">
                            <label class="auth-label" for="country">Country</label>
                            <div class="auth-input-wrap auth-input-wrap--select">
                                <i class="bi bi-globe2 auth-input-icon"></i>
                                <select id="country" name="country" class="auth-input auth-select">
                                    <option value="">Select Country</option>
                                    <?php
                                    $countries = ['Australia','New Zealand','United Kingdom','United States','Canada','Kenya','Uganda','Tanzania','South Africa','UAE','India','Philippines','Other'];
                                    foreach ($countries as $c): ?>
                                        <option value="<?= $c ?>" <?= $old('country') === $c ? 'selected' : '' ?>><?= $c ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="col-md-6">
                        <div class="auth-field">
                            <label class="auth-label" for="regPassword">Password <span class="text-danger">*</span></label>
                            <div class="auth-input-wrap">
                                <i class="bi bi-lock auth-input-icon"></i>
                                <input type="password" id="regPassword" name="password"
                                       class="auth-input"
                                       placeholder="Min. 8 characters"
                                       autocomplete="new-password"
                                       required minlength="8">
                                <button type="button" class="auth-eye-btn"
                                        onclick="toggleAuthPassword('regPassword', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <!-- Strength bar -->
                            <div class="auth-strength-bar mt-2">
                                <div class="auth-strength-fill" id="strengthFill"></div>
                            </div>
                            <div class="auth-strength-label" id="strengthLabel"></div>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="col-md-6">
                        <div class="auth-field">
                            <label class="auth-label" for="confirmPassword">Confirm Password <span class="text-danger">*</span></label>
                            <div class="auth-input-wrap">
                                <i class="bi bi-lock-fill auth-input-icon"></i>
                                <input type="password" id="confirmPassword" name="confirm_password"
                                       class="auth-input"
                                       placeholder="Repeat your password"
                                       autocomplete="new-password"
                                       required>
                                <button type="button" class="auth-eye-btn"
                                        onclick="toggleAuthPassword('confirmPassword', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="col-12">
                        <div class="form-check auth-terms-check">
                            <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                            <label class="form-check-label text-muted" for="agreeTerms" style="font-size:.88rem;">
                                I agree to the
                                <a href="<?= BASE_URL ?>/terms" target="_blank">Terms &amp; Conditions</a>
                                and
                                <a href="<?= BASE_URL ?>/privacy" target="_blank">Privacy Policy</a>
                            </label>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="col-12">
                        <button type="submit" class="auth-submit-btn">
                            <i class="bi bi-person-check-fill me-2"></i>
                            Create Free Account
                        </button>
                    </div>

                </div>

            </form>

            <!-- Login link -->
            <p class="auth-switch-link">
                Already have an account?
                <a href="<?= BASE_URL ?>/login">Sign in here</a>
            </p>

        </div>

    </div>

</div>

<!-- Shared CSS -->
<?php require BASE_PATH . '/app/Views/auth/auth-styles.php'; ?>

<!-- JS -->
<script>
function toggleAuthPassword(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
    input.type     = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'text' ? 'bi bi-eye-slash' : 'bi bi-eye';
}

/* Password strength meter */
const pwInput  = document.getElementById('regPassword');
const fill     = document.getElementById('strengthFill');
const label    = document.getElementById('strengthLabel');

const levels = [
    { min: 0,  color: '#ef4444', text: 'Too short',    pct: '15%'  },
    { min: 1,  color: '#f59e0b', text: 'Weak',         pct: '30%'  },
    { min: 2,  color: '#f59e0b', text: 'Fair',         pct: '55%'  },
    { min: 3,  color: '#10b981', text: 'Good',         pct: '75%'  },
    { min: 4,  color: '#2563eb', text: 'Strong',       pct: '100%' },
];

pwInput.addEventListener('input', () => {
    const v = pwInput.value;
    let score = 0;
    if (v.length >= 8)               score++;
    if (/[A-Z]/.test(v))             score++;
    if (/[0-9]/.test(v))             score++;
    if (/[^A-Za-z0-9]/.test(v))     score++;
    if (v.length === 0) { fill.style.width = '0'; label.textContent = ''; return; }
    const lvl = levels[Math.min(score, 4)];
    fill.style.width = lvl.pct;
    fill.style.background = lvl.color;
    label.textContent = lvl.text;
    label.style.color = lvl.color;
});
</script>
