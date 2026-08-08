<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Newsletter Section
 * ---------------------------------------------------------------
 */
?>

<section class="newsletter-section">

    <!-- Decorative shapes -->
    <div class="newsletter-shape newsletter-shape-1"></div>
    <div class="newsletter-shape newsletter-shape-2"></div>

    <div class="container position-relative">

        <div class="row align-items-center g-5">

            <!-- Left copy -->
            <div class="col-lg-6" data-aos="fade-right">

                <span class="newsletter-tag">
                    <i class="bi bi-envelope-fill me-2"></i>
                    Stay in the Loop
                </span>

                <h2 class="newsletter-heading mt-3">
                    Get Free Business Tips<br>
                    Delivered to Your Inbox
                </h2>

                <p class="newsletter-sub mt-3">
                    Join 8,500+ learners receiving weekly business insights,
                    new course announcements and exclusive learning resources.
                    Unsubscribe anytime.
                </p>

                <!-- Trust indicators -->
                <div class="newsletter-trust mt-4">

                    <div class="newsletter-trust-item">
                        <i class="bi bi-shield-fill-check"></i>
                        <span>No spam, ever</span>
                    </div>

                    <div class="newsletter-trust-item">
                        <i class="bi bi-people-fill"></i>
                        <span>8,500+ subscribers</span>
                    </div>

                    <div class="newsletter-trust-item">
                        <i class="bi bi-calendar-week"></i>
                        <span>Weekly digest</span>
                    </div>

                </div>

            </div>

            <!-- Right form -->
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100">

                <div class="newsletter-form-card">

                    <div class="newsletter-form-icon">
                        <i class="bi bi-envelope-paper-fill"></i>
                    </div>

                    <h4 class="newsletter-form-title">Subscribe for Free</h4>
                    <p class="newsletter-form-sub">Get your first weekly digest this Friday.</p>

                    <form id="newsletterForm" class="mt-4" novalidate>

                        <div class="newsletter-field-group">
                            <div class="newsletter-field">
                                <i class="bi bi-person newsletter-field-icon"></i>
                                <input type="text"
                                       name="name"
                                       id="nlName"
                                       class="newsletter-input"
                                       placeholder="Your first name">
                            </div>

                            <div class="newsletter-field mt-3">
                                <i class="bi bi-envelope newsletter-field-icon"></i>
                                <input type="email"
                                       name="email"
                                       id="nlEmail"
                                       class="newsletter-input"
                                       placeholder="your@email.com"
                                       required>
                            </div>

                            <button type="submit" class="newsletter-submit-btn mt-3">
                                <i class="bi bi-send-fill me-2"></i>
                                Subscribe Now — It's Free
                            </button>
                        </div>

                        <!-- Success state (hidden) -->
                        <div id="nlSuccess" class="newsletter-success d-none">
                            <i class="bi bi-check-circle-fill"></i>
                            <div>
                                <strong>You're subscribed!</strong>
                                <span class="d-block">Check your inbox for a welcome email.</span>
                            </div>
                        </div>

                    </form>

                    <p class="newsletter-privacy mt-3">
                        <i class="bi bi-lock-fill me-1"></i>
                        Your email is safe. We never share it with third parties.
                        <a href="<?= BASE_URL ?>/privacy">Privacy Policy</a>
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<style>
/* ── Newsletter Section ───────────────────────────────────── */
.newsletter-section {
    background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 55%, #4f46e5 100%);
    padding: 100px 0;
    position: relative;
    overflow: hidden;
}

.newsletter-shape {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}
.newsletter-shape-1 {
    width: 420px; height: 420px;
    background: rgba(255,255,255,.05);
    top: -140px; right: -80px;
}
.newsletter-shape-2 {
    width: 260px; height: 260px;
    background: rgba(255,255,255,.04);
    bottom: -80px; left: -60px;
}

/* Copy */
.newsletter-tag {
    display: inline-flex; align-items: center;
    background: rgba(255,255,255,.15);
    color: rgba(255,255,255,.9);
    padding: 7px 18px; border-radius: 50px;
    font-size: .78rem; font-weight: 700;
    letter-spacing: .04em; text-transform: uppercase;
}
.newsletter-heading {
    font-size: clamp(1.6rem,3vw,2.2rem);
    font-weight: 800; color: #fff; line-height: 1.25;
    font-family: 'Poppins',sans-serif; margin: 0;
}
.newsletter-sub { color: rgba(255,255,255,.75); font-size: .97rem; line-height: 1.75; max-width: 420px; }

.newsletter-trust { display: flex; flex-wrap: wrap; gap: 16px; }
.newsletter-trust-item {
    display: flex; align-items: center; gap: 7px;
    color: rgba(255,255,255,.85); font-size: .84rem; font-weight: 500;
}
.newsletter-trust-item i { color: #a7f3d0; font-size: .9rem; }

/* Form card */
.newsletter-form-card {
    background: #fff;
    border-radius: 24px;
    padding: 36px 32px;
    box-shadow: 0 20px 60px rgba(0,0,0,.25);
}
.newsletter-form-icon {
    width: 58px; height: 58px; border-radius: 16px;
    background: #dbeafe; color: #2563eb;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; margin-bottom: 16px;
}
.newsletter-form-title { font-size: 1.2rem; font-weight: 800; color: #0f172a; margin: 0 0 4px; font-family: 'Poppins',sans-serif; }
.newsletter-form-sub   { font-size: .88rem; color: #64748b; margin: 0; }

/* Fields */
.newsletter-field {
    position: relative;
    display: flex; align-items: center;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0; border-radius: 12px;
    overflow: hidden; transition: .25s;
}
.newsletter-field:focus-within {
    border-color: #2563eb;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}
.newsletter-field-icon {
    padding: 0 14px; color: #94a3b8;
    font-size: .95rem; flex-shrink: 0; pointer-events: none;
}
.newsletter-input {
    flex: 1; border: none; outline: none;
    background: transparent;
    font-size: .92rem; color: #0f172a;
    padding: 12px 14px 12px 0;
}
.newsletter-input::placeholder { color: #cbd5e1; }

/* Submit button */
.newsletter-submit-btn {
    width: 100%;
    background: #2563eb; color: #fff;
    border: none; border-radius: 12px;
    padding: 14px 24px;
    font-size: .95rem; font-weight: 700;
    font-family: 'Poppins',sans-serif;
    cursor: pointer; transition: .28s;
    display: flex; align-items: center; justify-content: center;
}
.newsletter-submit-btn:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(37,99,235,.4);
}

/* Success state */
.newsletter-success {
    display: flex; align-items: center; gap: 14px;
    background: #d1fae5; border-radius: 12px;
    padding: 16px 18px; color: #065f46;
}
.newsletter-success i { font-size: 1.5rem; color: #10b981; flex-shrink: 0; }
.newsletter-success strong { font-size: .92rem; font-weight: 700; }
.newsletter-success span   { font-size: .82rem; }

/* Privacy note */
.newsletter-privacy { font-size: .78rem; color: #94a3b8; text-align: center; }
.newsletter-privacy a { color: #2563eb; }
.newsletter-privacy a:hover { text-decoration: underline; }

/* Dark mode card */
[data-bs-theme="dark"] .newsletter-form-card { background: #161b22; }
[data-bs-theme="dark"] .newsletter-form-title { color: #f0f6fc; }
[data-bs-theme="dark"] .newsletter-form-sub   { color: #8b949e; }
[data-bs-theme="dark"] .newsletter-field      { background: #0d1117; border-color: #30363d; }
[data-bs-theme="dark"] .newsletter-field:focus-within { background: #0d1117; border-color: #58a6ff; }
[data-bs-theme="dark"] .newsletter-input      { color: #f0f6fc; }
[data-bs-theme="dark"] .newsletter-privacy    { color: #8b949e; }
</style>

<script>
document.getElementById('newsletterForm')?.addEventListener('submit', function (e) {
    e.preventDefault();
    const email = document.getElementById('nlEmail').value.trim();
    if (!email || !email.includes('@')) {
        document.getElementById('nlEmail').style.borderColor = '#ef4444';
        return;
    }
    /* Show success state */
    this.querySelector('.newsletter-field-group').classList.add('d-none');
    document.getElementById('nlSuccess').classList.remove('d-none');
});
</script>
