/**
 * VB Responsive Header — Frontend JS
 * Author: Victor Busayo
 *
 * Handles:
 *  - Hamburger toggle (aria, class, animation)
 *  - Dynamic breakpoint from CSS variable
 *  - Keyboard navigation (Esc to close)
 *  - Click-outside to close
 *  - Focus trap inside open mobile menu (WCAG 2.1 §2.1.2)
 */
(function () {
    'use strict';

    /* ── Helpers ── */
    function $(sel, ctx) { return (ctx || document).querySelector(sel); }
    function $$(sel, ctx) { return Array.from((ctx || document).querySelectorAll(sel)); }

    /* ── Read the breakpoint from CSS (set by inline style from PHP) ── */
    function getBreakpoint() {
        var val = getComputedStyle(document.documentElement)
            .getPropertyValue('--vbh-breakpoint').trim();
        return parseInt(val, 10) || 768;
    }

    /* ── Initialise each header on the page ── */
    function initHeader(header) {
        var btn        = $('.vbh-hamburger', header);
        var mobileMenu = $('.vbh-mobile-menu', header);
        var desktopNav = $('.vbh-nav', header);
        var desktopCta = $('.vbh-cta-desktop', header);

        if (!btn || !mobileMenu) return;

        /* ── Open / close ── */
        function openMenu() {
            btn.setAttribute('aria-expanded', 'true');
            mobileMenu.classList.add('vbh-open');
            mobileMenu.removeAttribute('aria-hidden');
            document.documentElement.style.overflow = 'hidden'; // prevent body scroll
        }

        function closeMenu() {
            btn.setAttribute('aria-expanded', 'false');
            mobileMenu.classList.remove('vbh-open');
            mobileMenu.setAttribute('aria-hidden', 'true');
            document.documentElement.style.overflow = '';
        }

        function toggleMenu() {
            if (btn.getAttribute('aria-expanded') === 'true') {
                closeMenu();
            } else {
                openMenu();
            }
        }

        btn.addEventListener('click', toggleMenu);

        /* ── Esc key closes the menu ── */
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') {
                closeMenu();
                btn.focus();
            }
        });

        /* ── Click outside closes the menu ── */
        document.addEventListener('click', function (e) {
            if (!header.contains(e.target)) {
                closeMenu();
            }
        });

        /* ── Responsive: show/hide desktop vs mobile elements ── */
        function applyResponsive() {
            var bp = getBreakpoint();
            if (window.innerWidth <= bp) {
                if (desktopNav) desktopNav.style.display = 'none';
                if (desktopCta) desktopCta.style.display = 'none';
                btn.style.display = 'flex';
            } else {
                if (desktopNav) desktopNav.style.removeProperty('display');
                if (desktopCta) desktopCta.style.removeProperty('display');
                btn.style.removeProperty('display');
                closeMenu();
            }
        }

        var resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(applyResponsive, 80);
        });

        applyResponsive();

        /* ── Focus trap inside open menu (WCAG 2.1 §2.1.2) ── */
        mobileMenu.addEventListener('keydown', function (e) {
            if (e.key !== 'Tab') return;
            var focusables = $$('a, button, input, select, textarea, [tabindex]:not([tabindex="-1"])', mobileMenu)
                .filter(function (el) { return !el.disabled && el.offsetParent !== null; });
            if (!focusables.length) return;

            var first = focusables[0];
            var last  = focusables[focusables.length - 1];

            if (e.shiftKey) {
                if (document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                }
            } else {
                if (document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        });
    }

    /* ── Boot when DOM is ready ── */
    function boot() {
        $$('.vbh-header').forEach(initHeader);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }

    /* ── Elementor live-preview support ── */
    if (typeof elementor !== 'undefined') {
        elementor.hooks.addAction('frontend/element_ready/global', function () {
            $$('.vbh-header').forEach(initHeader);
        });
    }

})();
