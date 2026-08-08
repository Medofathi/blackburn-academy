<!-- Bootstrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS -->

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<!-- Chart.js -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- SweetAlert2 -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Theme -->

<script src="<?= ASSET_URL ?>/js/theme.js"></script>

<!-- App -->

<script src="<?= ASSET_URL ?>/js/app.js"></script>

<script>

AOS.init({

    duration:800,

    once:true

});

</script>

<!-- Fallback for BBA profile dropdown (ensures menu toggles even if Bootstrap fails) -->
<script>
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {

        // Attach fallback to any dropdown-toggle (covers public header and other dropdowns)
        document.querySelectorAll('.dropdown-toggle').forEach(btn => {
                const dropdown = btn.closest('.dropdown');
                const menu = dropdown ? dropdown.querySelector('.dropdown-menu') : null;
            if (!menu) return;
                if (btn.__bbaFallbackAttached) return;
                btn.__bbaFallbackAttached = true;

                function toggleMenu(ev) {
                    ev && ev.preventDefault();
                    const isOpen = menu.classList.toggle('show');
                    try { btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false'); } catch (_) {}
                }

                if (typeof bootstrap === 'undefined') {
                    btn.addEventListener('click', toggleMenu);
                } else {
                    btn.addEventListener('click', function _checkOnce() {
                        setTimeout(() => {
                            if (!menu.classList.contains('show')) {
                                btn.addEventListener('click', toggleMenu);
                            }
                        }, 10);
                        btn.removeEventListener('click', _checkOnce);
                    });
                }

                document.addEventListener('click', (ev) => {
                    if (!btn.contains(ev.target) && !menu.contains(ev.target)) {
                        menu.classList.remove('show');
                        try { btn.setAttribute('aria-expanded', 'false'); } catch (_) {}
                    }
                });
        });

    });

}());
</script>

</body>

</html>