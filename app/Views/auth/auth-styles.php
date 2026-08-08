<?php /* Shared Auth CSS — included by login.php and register.php */ ?>
<style>
/* ─── AUTH WRAPPER ──────────────────────────────────────────── */
.auth-page-wrapper {
    display: flex;
    min-height: 100vh;
}

/* ─── LEFT PANEL ────────────────────────────────────────────── */
.auth-left-panel {
    flex: 0 0 420px;
    background: linear-gradient(145deg, #0f172a 0%, #1e3a5f 60%, #0f172a 100%);
    position: relative;
    overflow: hidden;
    padding: 0;
    flex-direction: column;
    justify-content: center;
}
.auth-left-inner {
    position: relative;
    z-index: 2;
    padding: 52px 44px;
}
.auth-blob {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: 1;
}
.auth-blob-1 {
    width: 360px; height: 360px;
    background: radial-gradient(circle, rgba(37,99,235,.25), transparent 70%);
    bottom: -80px; right: -80px;
}
.auth-blob-2 {
    width: 220px; height: 220px;
    background: radial-gradient(circle, rgba(124,58,237,.2), transparent 70%);
    top: -40px; left: -40px;
}

.auth-logo        { text-decoration: none; }
.auth-logo-name   { font-family: 'Poppins', sans-serif; font-size: 1.5rem; font-weight: 800; color: #fff; line-height: 1; }
.auth-logo-sub    { font-size: .75rem; color: rgba(255,255,255,.55); margin-top: 2px; }

.auth-left-tag {
    background: rgba(255,255,255,.1);
    color: rgba(255,255,255,.9);
    padding: 6px 16px;
    border-radius: 50px;
    font-size: .78rem;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}
.auth-left-heading {
    font-size: 1.9rem;
    font-weight: 800;
    color: #fff;
    line-height: 1.25;
    margin: 0;
}
.auth-left-sub {
    color: rgba(255,255,255,.65);
    font-size: .95rem;
    line-height: 1.75;
    max-width: 320px;
}

/* Feature list */
.auth-left-features {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.auth-left-features li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: .9rem;
    color: rgba(255,255,255,.85);
}
.auth-left-features li i {
    color: #34d399;
    font-size: 1rem;
    flex-shrink: 0;
}

/* Benefits (register) */
.auth-left-benefits {
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.auth-benefit-item {
    display: flex;
    align-items: center;
    gap: 14px;
}
.auth-benefit-icon {
    width: 46px; height: 46px; min-width: 46px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
.auth-benefit-item strong { font-size: .9rem; color: #fff; }

/* Quote */
.auth-left-quote {
    background: rgba(255,255,255,.07);
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 16px;
    padding: 20px;
    font-size: .88rem;
    color: rgba(255,255,255,.8);
    font-style: italic;
}
.auth-quote-avatar {
    width: 36px; height: 36px;
    border-radius: 50%;
    background: #2563eb;
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700;
    font-size: .9rem;
    flex-shrink: 0;
}

/* ─── RIGHT PANEL ───────────────────────────────────────────── */
.auth-right-panel {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    padding: 40px 20px;
    overflow-y: auto;
}
.auth-form-wrap {
    width: 100%;
    max-width: 440px;
}
.auth-form-wrap--wide {
    max-width: 620px;
}

.auth-mobile-logo { text-decoration: none; }

.auth-form-title {
    font-size: 1.85rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 6px;
    font-family: 'Poppins', sans-serif;
}
.auth-form-sub {
    font-size: .93rem;
    color: #64748b;
    margin-bottom: 28px;
}

/* ─── FORM FIELDS ───────────────────────────────────────────── */
.auth-label {
    display: block;
    font-size: .85rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
}
.auth-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    transition: .25s;
}
.auth-input-wrap:focus-within {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.12);
}
.auth-input-icon {
    padding: 0 14px;
    color: #94a3b8;
    font-size: 1rem;
    flex-shrink: 0;
    pointer-events: none;
}
.auth-input {
    flex: 1;
    border: none;
    outline: none;
    background: transparent;
    font-size: .93rem;
    color: #0f172a;
    padding: 13px 14px 13px 0;
}
.auth-input::placeholder { color: #cbd5e1; }
.auth-select {
    appearance: none;
    -webkit-appearance: none;
    padding-right: 36px;
    cursor: pointer;
}
.auth-input-wrap--select::after {
    content: '\F282'; /* bi-chevron-down */
    font-family: 'bootstrap-icons';
    position: absolute;
    right: 14px;
    color: #94a3b8;
    font-size: .8rem;
    pointer-events: none;
}
.auth-eye-btn {
    background: none;
    border: none;
    padding: 0 14px;
    color: #94a3b8;
    cursor: pointer;
    font-size: 1rem;
    transition: .2s;
    line-height: 1;
}
.auth-eye-btn:hover { color: #2563eb; }
.auth-forgot-link {
    font-size: .82rem;
    color: #2563eb;
    font-weight: 600;
    text-decoration: none;
}
.auth-forgot-link:hover { text-decoration: underline; }

/* Strength bar */
.auth-strength-bar {
    height: 5px;
    background: #e2e8f0;
    border-radius: 50px;
    overflow: hidden;
}
.auth-strength-fill {
    height: 100%;
    width: 0;
    border-radius: 50px;
    transition: width .4s ease, background .4s ease;
}
.auth-strength-label {
    font-size: .75rem;
    font-weight: 600;
    margin-top: 4px;
    min-height: 16px;
}

/* Terms check */
.auth-terms-check .form-check-input { margin-top: 3px; }
.auth-terms-check a { color: #2563eb; font-weight: 600; }
.auth-terms-check a:hover { text-decoration: underline; }

/* Submit button */
.auth-submit-btn {
    width: 100%;
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 12px;
    padding: 14px 24px;
    font-size: 1rem;
    font-weight: 700;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
    transition: .28s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.auth-submit-btn:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(37,99,235,.35);
}

/* Divider */
.auth-divider {
    display: flex;
    align-items: center;
    gap: 14px;
    margin: 24px 0;
    color: #94a3b8;
    font-size: .82rem;
}
.auth-divider::before,
.auth-divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e2e8f0;
}

/* Social buttons */
.auth-social-btn {
    width: 100%;
    padding: 12px 20px;
    border-radius: 12px;
    border: 1.5px solid #e2e8f0;
    background: #fff;
    font-size: .9rem;
    font-weight: 600;
    color: #334155;
    cursor: pointer;
    transition: .24s;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Poppins', sans-serif;
}
.auth-social-btn:hover { border-color: #2563eb; background: #f0f7ff; color: #2563eb; }
.auth-social-google:hover    { border-color: #ea4335; background: #fff5f5; color: #ea4335; }
.auth-social-microsoft:hover { border-color: #0078d4; background: #f0f7ff; color: #0078d4; }

/* Switch link */
.auth-switch-link {
    text-align: center;
    margin-top: 28px;
    font-size: .9rem;
    color: #64748b;
}
.auth-switch-link a {
    color: #2563eb;
    font-weight: 700;
    text-decoration: none;
}
.auth-switch-link a:hover { text-decoration: underline; }

/* ─── RESPONSIVE ────────────────────────────────────────────── */
@media (max-width: 992px) {
    .auth-page-wrapper { flex-direction: column; }
    .auth-right-panel  { padding: 50px 16px; }
}

/* ─── DARK MODE ─────────────────────────────────────────────── */
[data-bs-theme="dark"] .auth-right-panel   { background: #0d1117; }
[data-bs-theme="dark"] .auth-form-title    { color: #f0f6fc; }
[data-bs-theme="dark"] .auth-label         { color: #e2e8f0; }
[data-bs-theme="dark"] .auth-input-wrap    { background: #161b22; border-color: #30363d; }
[data-bs-theme="dark"] .auth-input-wrap:focus-within { border-color: #58a6ff; box-shadow: 0 0 0 3px rgba(88,166,255,.15); }
[data-bs-theme="dark"] .auth-input         { color: #f0f6fc; }
[data-bs-theme="dark"] .auth-social-btn    { background: #161b22; border-color: #30363d; color: #c9d1d9; }
[data-bs-theme="dark"] .auth-social-btn:hover { background: #21262d; color: #58a6ff; border-color: #58a6ff; }
[data-bs-theme="dark"] .auth-divider       { color: #8b949e; }
[data-bs-theme="dark"] .auth-divider::before,
[data-bs-theme="dark"] .auth-divider::after { background: #30363d; }
[data-bs-theme="dark"] .auth-switch-link   { color: #8b949e; }
[data-bs-theme="dark"] .auth-strength-bar  { background: #21262d; }
[data-bs-theme="dark"] .auth-terms-check .form-check-label { color: #8b949e; }
</style>
