<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Contact Us
 * ---------------------------------------------------------------
 */
?>

<!-- ═══ HERO ═══════════════════════════════════════════════════ -->
<section class="contact-hero-section">
    <div class="contact-hero-bg"></div>
    <div class="container position-relative">
        <div class="row justify-content-center text-center" style="padding:120px 0 80px;">
            <div class="col-lg-7" data-aos="fade-up">

                <nav aria-label="breadcrumb" class="mb-4 justify-content-center d-flex">
                    <ol class="breadcrumb-custom">
                        <li><a href="<?= BASE_URL ?>">Home</a><span class="sep"><i class="bi bi-chevron-right"></i></span></li>
                        <li><span class="current">Contact</span></li>
                    </ol>
                </nav>

                <span class="section-tag mx-auto mb-3 d-inline-flex">
                    <i class="bi bi-envelope-fill me-2"></i> Get in Touch
                </span>

                <h1 class="contact-hero-heading mt-3">
                    We'd Love to <span class="text-primary">Hear From You</span>
                </h1>
                <p class="contact-hero-sub mt-4">
                    Have a question about a course, partnership, corporate training or
                    general enquiry? Our team is ready to help.
                </p>

            </div>
        </div>
    </div>
</section>

<!-- ═══ CONTACT INFO + FORM ═════════════════════════════════════ -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-5 align-items-start">

            <!-- ── Contact Info ── -->
            <div class="col-lg-4" data-aos="fade-right">

                <h3 class="fw-bold mb-4" style="color:#0f172a;">Contact Information</h3>

                <div class="contact-info-list">

                    <div class="contact-info-item">
                        <div class="contact-info-icon" style="background:#dbeafe;color:#2563eb;">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div>
                            <strong>Office Address</strong>
                            <p>Perth, Western Australia, Australia</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon" style="background:#d1fae5;color:#10b981;">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div>
                            <strong>Email Address</strong>
                            <p><a href="mailto:info@blackburnaccounting.com.au">info@blackburnaccounting.com.au</a></p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon" style="background:#fef3c7;color:#d97706;">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div>
                            <strong>Phone Number</strong>
                            <p><a href="tel:+61086454581">+61 (08) 6454 5831</a></p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon" style="background:#ede9fe;color:#7c3aed;">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <div>
                            <strong>Office Hours</strong>
                            <p>Mon – Fri: 9:00am – 5:00pm AWST</p>
                        </div>
                    </div>

                </div>

                <!-- Social -->
                <div class="mt-5">
                    <h6 class="fw-bold mb-3" style="color:#0f172a;">Follow Us</h6>
                    <div class="d-flex gap-2">
                        <a href="#" class="contact-social-btn" style="background:#1877f2;" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="contact-social-btn" style="background:#0077b5;" aria-label="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="#" class="contact-social-btn" style="background:#ff0000;" aria-label="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                        <a href="#" class="contact-social-btn" style="background:#e1306c;" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </div>
                </div>

            </div>

            <!-- ── Contact Form ── -->
            <div class="col-lg-8" data-aos="fade-left">

                <div class="contact-form-card">

                    <h3 class="fw-bold mb-2" style="color:#0f172a;">Send Us a Message</h3>
                    <p class="text-muted mb-4">Fill out the form and we will respond within 24 hours.</p>

                    <form action="<?= BASE_URL ?>/contact" method="POST" id="contactForm" novalidate>

                        <div class="row g-4">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0">
                                        <i class="bi bi-person text-muted"></i>
                                    </span>
                                    <input type="text" name="name" class="form-control border-start-0"
                                           placeholder="Your full name"
                                           value="<?= htmlspecialchars(\App\Core\Session::old('name')) ?>"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0">
                                        <i class="bi bi-envelope text-muted"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control border-start-0"
                                           placeholder="your@email.com"
                                           value="<?= htmlspecialchars(\App\Core\Session::old('email')) ?>"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0">
                                        <i class="bi bi-telephone text-muted"></i>
                                    </span>
                                    <input type="tel" name="phone" class="form-control border-start-0"
                                           placeholder="+61 000 000 000"
                                           value="<?= htmlspecialchars(\App\Core\Session::old('phone')) ?>">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
                                <select name="subject" class="form-select" required>
                                    <option value="">Select a subject</option>
                                    <option <?= \App\Core\Session::old('subject') === 'Course Enquiry' ? 'selected' : '' ?>>Course Enquiry</option>
                                    <option <?= \App\Core\Session::old('subject') === 'Corporate Training' ? 'selected' : '' ?>>Corporate Training</option>
                                    <option <?= \App\Core\Session::old('subject') === 'Partnership' ? 'selected' : '' ?>>Partnership</option>
                                    <option <?= \App\Core\Session::old('subject') === 'Technical Support' ? 'selected' : '' ?>>Technical Support</option>
                                    <option <?= \App\Core\Session::old('subject') === 'Billing' ? 'selected' : '' ?>>Billing</option>
                                    <option <?= \App\Core\Session::old('subject') === 'Other' ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Message <span class="text-danger">*</span></label>
                                <textarea name="message" class="form-control" rows="6"
                                          placeholder="Tell us how we can help you..."
                                          required><?= htmlspecialchars(\App\Core\Session::old('message')) ?></textarea>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="bi bi-send-fill me-2"></i> Send Message
                                </button>
                                <span class="text-muted ms-3 small">We reply within 24 hours</span>
                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
</section>

<!-- ═══ FAQ STRIP ════════════════════════════════════════════════ -->
<section class="py-5" style="background:var(--clr-bg);">
    <div class="container">

        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag"><i class="bi bi-question-circle me-2"></i>Quick Answers</span>
            <h2 class="section-heading mt-3">Frequently Asked Questions</h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="accordion contact-accordion" id="faqAccordion">

                    <?php
                    $faqs = [
                        ['How quickly will I receive a reply?',         'Our team typically responds within 24 business hours Monday to Friday.'],
                        ['Can I enrol in multiple courses at once?',    'Yes — there is no limit to how many courses you can enrol in simultaneously.'],
                        ['Do you offer corporate or group training?',   'Absolutely. Contact us using the form above and we will prepare a custom training proposal for your organisation.'],
                        ['Are your certificates internationally recognised?', 'Our certificates are issued by Blackburn Business Academy and are widely accepted by employers in Australia and internationally.'],
                        ['What payment methods do you accept?',         'We accept all major credit and debit cards, PayPal and bank transfer for corporate orders.'],
                    ];
                    foreach ($faqs as $i => $faq): ?>
                        <div class="accordion-item border-0 mb-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?> fw-semibold"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#faq<?= $i ?>">
                                    <?= $faq[0] ?>
                                </button>
                            </h2>
                            <div id="faq<?= $i ?>"
                                 class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>"
                                 data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted"><?= $faq[1] ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>

    </div>
</section>

<!-- ═══ CONTACT PAGE CSS ════════════════════════════════════════ -->
<style>
.contact-hero-section { position: relative; }
.contact-hero-bg { position: absolute; inset: 0; background: linear-gradient(135deg,#f0f7ff,#e8f0fe 50%,#f5f3ff); z-index: 0; }
.contact-hero-heading { font-size: clamp(2rem,4vw,3rem); font-weight: 800; color: #0f172a; line-height: 1.2; }
.contact-hero-sub { font-size: 1.05rem; color: #64748b; max-width: 500px; margin: 0 auto; line-height: 1.8; }

.contact-info-list { display: flex; flex-direction: column; gap: 22px; }
.contact-info-item { display: flex; align-items: flex-start; gap: 16px; }
.contact-info-icon { width: 52px; height: 52px; min-width: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
.contact-info-item strong { display: block; font-size: .9rem; font-weight: 700; color: #0f172a; margin-bottom: 2px; }
.contact-info-item p  { font-size: .88rem; color: #64748b; margin: 0; }
.contact-info-item a  { color: #2563eb; }
.contact-info-item a:hover { text-decoration: underline; }

.contact-social-btn { width: 42px; height: 42px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: 1.1rem; transition: .28s; }
.contact-social-btn:hover { transform: translateY(-4px); opacity: .9; color: #fff; }

.contact-form-card { background: #fff; border-radius: 24px; padding: 40px; box-shadow: 0 10px 40px rgba(0,0,0,.08); border: 1px solid #e2e8f0; }

.contact-accordion .accordion-item   { border-radius: 14px !important; overflow: hidden; background: #fff; }
.contact-accordion .accordion-button { background: #fff; border-radius: 14px !important; font-size: .95rem; color: #0f172a; }
.contact-accordion .accordion-button:not(.collapsed) { color: #2563eb; background: #dbeafe; box-shadow: none; }
.contact-accordion .accordion-button::after { filter: none; }
.contact-accordion .accordion-body { font-size: .9rem; background: #fff; }
</style>
