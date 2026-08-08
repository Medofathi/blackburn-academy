/**
 * =============================================================
 * BLACKBURN BUSINESS ACADEMY — app.js
 * Main application JavaScript.
 *
 * Sections:
 *   1. Navbar — scroll class + mobile close-on-click
 *   2. AOS    — initialise Animate-on-Scroll
 *   3. Swiper — partners carousel + testimonials slider
 *   4. CountUp — animated statistics counters
 *   5. Hero search — category tab active state
 *   6. Flash toasts — auto-dismiss
 *   7. Progress bars — animate on scroll into view
 *   8. Sticky course sidebar — scroll behaviour
 *   9. Smooth scroll — anchor links
 *  10. Navbar search — live suggest placeholder
 *  11. Back-to-top button
 *  12. Video preview modal
 * =============================================================
 */

'use strict';

/* ─── DOM READY ─────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {

    initNavbar();
    initAOS();
    initSwipers();
    initCountUp();
    initCategoryTabs();
    initFlashToasts();
    initProgressBars();
    initStickyCourseSidebar();
    initSmoothScroll();
    initBackToTop();
    initVideoModal();

});

/* =============================================================
   1. NAVBAR
   ============================================================= */
function initNavbar() {

    const navbar  = document.getElementById('mainNavbar');
    const toggler = document.querySelector('.navbar-toggler');
    const menu    = document.getElementById('navbarMenu');

    if (!navbar) return;

    /* Add .scrolled class after 60px scroll */
    const onScroll = () => {
        navbar.classList.toggle('scrolled', window.scrollY > 60);
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); /* run on load in case page is already scrolled */

    /* Close mobile menu when a nav-link is clicked */
    if (menu) {
        menu.querySelectorAll('.nav-link:not(.dropdown-toggle)').forEach(link => {
            link.addEventListener('click', () => {
                const bsCollapse = bootstrap?.Collapse?.getInstance(menu);
                if (bsCollapse) bsCollapse.hide();
            });
        });
    }

    /* Prevent body scroll when mobile menu is open */
    if (toggler && menu) {
        menu.addEventListener('show.bs.collapse',  () => document.body.style.overflow = 'hidden');
        menu.addEventListener('hide.bs.collapse',  () => document.body.style.overflow = '');
        menu.addEventListener('hidden.bs.collapse',() => document.body.style.overflow = '');
    }
}

/* =============================================================
   2. AOS — Animate on Scroll
   ============================================================= */
function initAOS() {
    if (typeof AOS === 'undefined') return;

    AOS.init({
        duration : 750,
        easing   : 'ease-out-cubic',
        once     : true,
        offset   : 60,
        delay    : 0,
    });
}

/* =============================================================
   3. SWIPER CAROUSELS
   ============================================================= */
function initSwipers() {
    if (typeof Swiper === 'undefined') return;

    /* ── Partners logo strip ─────────────────────────────── */
    const partnersEl = document.querySelector('.partners-swiper');
    if (partnersEl) {
        new Swiper('.partners-swiper', {
            slidesPerView  : 2,
            spaceBetween   : 16,
            loop           : true,
            speed          : 3500,
            autoplay       : {
                delay               : 0,
                disableOnInteraction: false,
                pauseOnMouseEnter   : true,
            },
            freeMode       : { enabled: true, momentum: false },
            breakpoints    : {
                480  : { slidesPerView: 3 },
                768  : { slidesPerView: 4 },
                992  : { slidesPerView: 5 },
                1200 : { slidesPerView: 6 },
            },
        });
    }

    /* ── Testimonials slider ─────────────────────────────── */
    const testimonialsEl = document.querySelector('.testimonials-swiper');
    if (testimonialsEl) {
        new Swiper('.testimonials-swiper', {
            slidesPerView  : 1,
            spaceBetween   : 24,
            loop           : true,
            autoplay       : { delay: 5000, disableOnInteraction: false },
            pagination     : {
                el        : '.swiper-pagination',
                clickable : true,
            },
            navigation     : {
                nextEl : '.swiper-button-next',
                prevEl : '.swiper-button-prev',
            },
            breakpoints    : {
                768  : { slidesPerView: 2 },
                1200 : { slidesPerView: 3 },
            },
        });
    }

    /* ── Featured courses slider (if used) ───────────────── */
    const featuredEl = document.querySelector('.featured-swiper');
    if (featuredEl) {
        new Swiper('.featured-swiper', {
            slidesPerView  : 1,
            spaceBetween   : 24,
            loop           : true,
            autoplay       : { delay: 4000, disableOnInteraction: false },
            pagination     : { el: '.featured-pagination', clickable: true },
            breakpoints    : {
                576  : { slidesPerView: 2 },
                992  : { slidesPerView: 3 },
                1200 : { slidesPerView: 4 },
            },
        });
    }
}

/* =============================================================
   4. COUNTUP — Animated Statistics Counters
   ============================================================= */
function initCountUp() {

    const els = document.querySelectorAll('.countup');
    if (!els.length) return;

    /* Use IntersectionObserver so counters only fire when visible */
    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;

            const el     = entry.target;
            const target = parseInt(el.dataset.target, 10);
            const duration = 2000; /* ms */
            const start    = performance.now();

            /* Easing: ease-out cubic */
            const ease = t => 1 - Math.pow(1 - t, 3);

            const tick = (now) => {
                const elapsed  = now - start;
                const progress = Math.min(elapsed / duration, 1);
                const current  = Math.round(ease(progress) * target);

                /* Format with locale separator e.g. 8,500 */
                el.textContent = current.toLocaleString();

                if (progress < 1) {
                    requestAnimationFrame(tick);
                } else {
                    el.textContent = target.toLocaleString();
                }
            };

            requestAnimationFrame(tick);
            obs.unobserve(el); /* fire once */
        });
    }, { threshold: 0.3 });

    els.forEach(el => observer.observe(el));
}

/* =============================================================
   5. CATEGORY TABS — hero search & search band
   ============================================================= */
function initCategoryTabs() {

    /* Search band category tabs */
    const tabs = document.querySelectorAll('.search-cat-tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('search-cat-tab--active'));
            /* Don't mark "View All" as active */
            if (!tab.classList.contains('search-cat-tab--all')) {
                tab.classList.add('search-cat-tab--active');
            }
        });
    });
}

/* =============================================================
   6. FLASH TOASTS — auto-dismiss after 4 s
   ============================================================= */
function initFlashToasts() {

    const toasts = document.querySelectorAll('.flash-toast');

    toasts.forEach((toast, i) => {

        /* Stagger entry animation */
        toast.style.animationDelay = `${i * 0.12}s`;

        /* Auto dismiss */
        setTimeout(() => dismissToast(toast), 4000 + i * 300);

        /* Manual close button */
        const closeBtn = toast.querySelector('.flash-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => dismissToast(toast));
        }
    });
}

function dismissToast(toast) {
    toast.style.transition  = 'opacity .35s ease, transform .35s ease';
    toast.style.opacity     = '0';
    toast.style.transform   = 'translateX(100%)';
    setTimeout(() => toast.remove(), 380);
}

/* =============================================================
   7. PROGRESS BARS — animate fill on scroll into view
   ============================================================= */
function initProgressBars() {

    const bars = document.querySelectorAll('.progress-fill');
    if (!bars.length) return;

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const bar = entry.target;
                /* data-width="75" → width: 75% */
                const width = bar.dataset.width || bar.style.width;
                bar.style.width = '0';
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        bar.style.width = width;
                    });
                });
                observer.unobserve(bar);
            }
        });
    }, { threshold: 0.4 });

    bars.forEach(bar => observer.observe(bar));
}

/* =============================================================
   8. STICKY COURSE SIDEBAR
   ============================================================= */
function initStickyCourseSidebar() {

    const sidebar = document.querySelector('.sticky-card');
    if (!sidebar) return;

    const NAVBAR_H  = 90;
    const GAP       = 12;
    const topOffset = NAVBAR_H + GAP;

    sidebar.style.top = `${topOffset}px`;
}

/* =============================================================
   9. SMOOTH SCROLL — anchor links
   ============================================================= */
function initSmoothScroll() {

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', e => {

            const href = anchor.getAttribute('href');
            if (href === '#' || href === '#!') return;

            const target = document.querySelector(href);
            if (!target) return;

            e.preventDefault();

            const navbarH = document.getElementById('mainNavbar')?.offsetHeight || 80;
            const y = target.getBoundingClientRect().top + window.scrollY - navbarH - 16;

            window.scrollTo({ top: y, behavior: 'smooth' });
        });
    });
}

/* =============================================================
   10. BACK TO TOP BUTTON
   ============================================================= */
function initBackToTop() {

    /* Create button if it doesn't exist in the HTML */
    let btn = document.getElementById('back-to-top');

    if (!btn) {
        btn = document.createElement('button');
        btn.id        = 'back-to-top';
        btn.innerHTML = '<i class="bi bi-arrow-up-short"></i>';
        btn.setAttribute('aria-label', 'Back to top');
        btn.style.cssText = [
            'position:fixed',
            'bottom:28px',
            'right:28px',
            'z-index:999',
            'width:46px',
            'height:46px',
            'border-radius:50%',
            'border:none',
            'background:#2563eb',
            'color:#fff',
            'font-size:1.4rem',
            'display:flex',
            'align-items:center',
            'justify-content:center',
            'cursor:pointer',
            'box-shadow:0 6px 24px rgba(37,99,235,.4)',
            'opacity:0',
            'transform:translateY(20px)',
            'transition:.3s cubic-bezier(.4,0,.2,1)',
            'pointer-events:none',
        ].join(';');

        document.body.appendChild(btn);
    }

    const show = () => {
        const visible = window.scrollY > 400;
        btn.style.opacity       = visible ? '1' : '0';
        btn.style.transform     = visible ? 'translateY(0)' : 'translateY(20px)';
        btn.style.pointerEvents = visible ? 'auto' : 'none';
    };

    window.addEventListener('scroll', show, { passive: true });
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    show();
}

/* =============================================================
   11. VIDEO PREVIEW MODAL
   ============================================================= */
function initVideoModal() {

    /* Pause/stop video when Bootstrap modal is closed */
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('hidden.bs.modal', () => {
            modal.querySelectorAll('iframe, video').forEach(media => {
                if (media.tagName === 'IFRAME') {
                    /* Reset src to stop the video */
                    const src = media.src;
                    media.src = '';
                    media.src = src;
                } else {
                    media.pause();
                    media.currentTime = 0;
                }
            });
        });
    });

    /* Play button triggers modal or inline toggle */
    document.querySelectorAll('[data-video-trigger]').forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.dataset.videoTrigger;
            const modal    = document.getElementById(targetId);
            if (modal && typeof bootstrap !== 'undefined') {
                new bootstrap.Modal(modal).show();
            }
        });
    });
}

/* =============================================================
   12. UTILITY HELPERS
   ============================================================= */

/**
 * Debounce — limit how often a function fires.
 * @param {Function} fn
 * @param {number} wait  ms
 */
function debounce(fn, wait = 200) {
    let t;
    return (...args) => {
        clearTimeout(t);
        t = setTimeout(() => fn(...args), wait);
    };
}

/**
 * Format number with commas: 8500 → "8,500"
 * @param {number} n
 */
function formatNumber(n) {
    return n.toLocaleString();
}

/**
 * Truncate text to a max length and append ellipsis.
 * @param {string} text
 * @param {number} max
 */
function truncate(text, max = 80) {
    return text.length <= max ? text : text.slice(0, max).trimEnd() + '…';
}

/**
 * Cookie helper — set a cookie.
 * @param {string} name
 * @param {string} value
 * @param {number} days
 */
function setCookie(name, value, days = 365) {
    const d = new Date();
    d.setTime(d.getTime() + days * 86400000);
    document.cookie = `${name}=${value};expires=${d.toUTCString()};path=/;SameSite=Lax`;
}

/**
 * Cookie helper — get a cookie value.
 * @param {string} name
 */
function getCookie(name) {
    const match = document.cookie.match(new RegExp(`(?:^|; )${name}=([^;]*)`));
    return match ? decodeURIComponent(match[1]) : null;
}
