/**
 * =============================================================
 * BLACKBURN BUSINESS ACADEMY — theme.js
 * Dark / Light mode toggle.
 *
 * Strategy:
 *   • Theme is stored in localStorage under key 'bba-theme'.
 *   • On every page load, the saved theme is applied instantly
 *     (before paint) to avoid a flash of the wrong theme.
 *   • The toggle button updates the icon and aria-label.
 *   • The <html> element receives data-bs-theme="dark"|"light"
 *     which activates all CSS rules in dark.css.
 *   • System preference (prefers-color-scheme) is respected
 *     when no saved preference exists.
 * =============================================================
 */

(function () {

    'use strict';

    /* ─── CONSTANTS ─────────────────────────────────────────── */
    const STORAGE_KEY    = 'bba-theme';
    const DARK           = 'dark';
    const LIGHT          = 'light';
    const ICON_DARK      = 'bi-moon-stars-fill';
    const ICON_LIGHT     = 'bi-sun-fill';
    const LABEL_DARK     = 'Switch to light mode';
    const LABEL_LIGHT    = 'Switch to dark mode';

    /* ─── RESOLVE INITIAL THEME ─────────────────────────────── */
    function getSystemPref() {
        return window.matchMedia('(prefers-color-scheme: dark)').matches
            ? DARK
            : LIGHT;
    }

    function getSavedTheme() {
        try {
            return localStorage.getItem(STORAGE_KEY);
        } catch (_) {
            return null;
        }
    }

    function saveTheme(theme) {
        try {
            localStorage.setItem(STORAGE_KEY, theme);
        } catch (_) { /* storage blocked — silently continue */ }
    }

    /* Apply theme immediately (before DOMContentLoaded) */
    const initialTheme = getSavedTheme() || getSystemPref();
    document.documentElement.setAttribute('data-bs-theme', initialTheme);

    /* ─── APPLY THEME ───────────────────────────────────────── */
    function applyTheme(theme) {

        document.documentElement.setAttribute('data-bs-theme', theme);
        saveTheme(theme);
        updateToggleButton(theme);

        /* Dispatch event so other scripts can react */
        window.dispatchEvent(new CustomEvent('bba:themeChange', { detail: { theme } }));
    }

    /* ─── UPDATE TOGGLE BUTTON ──────────────────────────────── */
    function updateToggleButton(theme) {

        const btn  = document.getElementById('theme-toggle');
        if (!btn) return;

        const icon = btn.querySelector('i');
        const isDark = theme === DARK;

        if (icon) {
            icon.className = `bi ${isDark ? ICON_LIGHT : ICON_DARK}`;
        }

        btn.setAttribute('aria-label', isDark ? LABEL_DARK : LABEL_LIGHT);
        btn.setAttribute('title',      isDark ? LABEL_DARK : LABEL_LIGHT);
    }

    /* ─── TOGGLE HANDLER ────────────────────────────────────── */
    function toggleTheme() {

        const current = document.documentElement.getAttribute('data-bs-theme') || LIGHT;
        const next    = current === DARK ? LIGHT : DARK;

        /* Animate button on click */
        const btn = document.getElementById('theme-toggle');
        if (btn) {
            btn.classList.add('theme-toggle--spinning');
            setTimeout(() => btn.classList.remove('theme-toggle--spinning'), 400);
        }

        applyTheme(next);
    }

    /* ─── DOM READY ─────────────────────────────────────────── */
    document.addEventListener('DOMContentLoaded', () => {

        /* Sync button icon with current theme */
        updateToggleButton(
            document.documentElement.getAttribute('data-bs-theme') || LIGHT
        );

        /* Bind click event */
        const btn = document.getElementById('theme-toggle');
        if (btn) {
            btn.addEventListener('click', toggleTheme);
        }

        /* Also support keyboard shortcut: Alt + Shift + D */
        document.addEventListener('keydown', e => {
            if (e.altKey && e.shiftKey && e.key === 'D') {
                toggleTheme();
            }
        });

        /* ── Respect OS theme changes in real-time ─────────── */
        window.matchMedia('(prefers-color-scheme: dark)')
            .addEventListener('change', e => {
                /* Only follow OS if user has no saved pref */
                if (!getSavedTheme()) {
                    applyTheme(e.matches ? DARK : LIGHT);
                }
            });
    });

    /* ─── CSS FOR SPIN ANIMATION ────────────────────────────── */
    const style = document.createElement('style');
    style.textContent = `
        @keyframes theme-btn-spin {
            0%   { transform: rotate(0deg)   scale(1);    }
            40%  { transform: rotate(180deg) scale(.85);  }
            100% { transform: rotate(360deg) scale(1);    }
        }
        .theme-toggle--spinning {
            animation: theme-btn-spin .4s cubic-bezier(.4,0,.2,1) forwards;
        }
    `;
    document.head.appendChild(style);

    /* ─── PUBLIC API (optional use by other scripts) ─────────── */
    window.BBATheme = {
        toggle  : toggleTheme,
        setDark : () => applyTheme(DARK),
        setLight: () => applyTheme(LIGHT),
        current : () => document.documentElement.getAttribute('data-bs-theme') || LIGHT,
        isDark  : () => window.BBATheme.current() === DARK,
    };

}());
