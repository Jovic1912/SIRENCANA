/**
 * Interaksi UI SIRENCANA — Modern Minimalist
 *
 * Semua perilaku dipasang lewat atribut data-* agar tidak ada event handler
 * inline. Kebijakan CSP hanya mengizinkan script dari origin sendiri
 * (script-src 'self' + nonce), sehingga atribut onclick/onsubmit/onchange
 * tidak akan dieksekusi oleh browser.
 *
 * Fitur:
 * - Theme toggle (light/dark) dengan localStorage + prefers-color-scheme
 * - Mobile sidebar toggle
 * - Stagger list animation
 * - Reduced motion respect
 * - Confirm submit, autosubmit, toggle target, back/print
 */
(function () {
    'use strict';

    // ============================================================
    // THEME SYSTEM
    // ============================================================
    var THEME_KEY = 'sirencana-theme';
    var html = document.documentElement;
    var themeToggle = document.getElementById('theme-toggle');

    function getPreferredTheme() {
        var stored = localStorage.getItem(THEME_KEY);
        if (stored) { return stored; }
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function applyTheme(theme) {
        html.setAttribute('data-theme', theme);
        localStorage.setItem(THEME_KEY, theme);
        updateThemeToggleIcon(theme);
    }

    function updateThemeToggleIcon(theme) {
        if (!themeToggle) { return; }
        var moonIcon = themeToggle.querySelector('.moon-icon');
        var sunIcon = themeToggle.querySelector('.sun-icon');
        if (theme === 'dark') {
            if (moonIcon) { moonIcon.style.display = 'none'; }
            if (sunIcon) { sunIcon.style.display = 'block'; }
        } else {
            if (moonIcon) { moonIcon.style.display = 'block'; }
            if (sunIcon) { sunIcon.style.display = 'none'; }
        }
    }

    function initTheme() {
        var theme = getPreferredTheme();
        applyTheme(theme);

        // Listen for system theme changes
        var mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
        mediaQuery.addEventListener('change', function (e) {
            if (!localStorage.getItem(THEME_KEY)) {
                applyTheme(e.matches ? 'dark' : 'light');
            }
        });

        // Toggle button
        if (themeToggle) {
            themeToggle.addEventListener('click', function () {
                var current = html.getAttribute('data-theme');
                applyTheme(current === 'dark' ? 'light' : 'dark');
            });
        }
    }

    // ============================================================
    // MOBILE SIDEBAR
    // ============================================================
    var sidebar = document.getElementById('sidebar');
    var sidebarToggle = document.getElementById('sidebar-toggle');
    var sidebarOverlay = document.getElementById('sidebar-overlay');

    function initSidebar() {
        if (!sidebar || !sidebarToggle || !sidebarOverlay) { return; }

        sidebarToggle.addEventListener('click', function () {
            var isOpen = sidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('visible', isOpen);
            sidebarToggle.setAttribute('aria-expanded', isOpen);
            document.body.classList.toggle('sidebar-open', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
        });

        sidebarOverlay.addEventListener('click', function () {
            closeSidebar();
        });

        // Close on nav link click (mobile)
        sidebar.querySelectorAll('nav a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 900) { closeSidebar(); }
            });
        });

        // Close on Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && sidebar.classList.contains('open')) {
                closeSidebar();
            }
        });
    }

    function closeSidebar() {
        sidebar.classList.remove('open');
        sidebarOverlay.classList.remove('visible');
        sidebarToggle.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('sidebar-open');
        document.body.style.overflow = '';
    }

    // ============================================================
    // STAGGER LIST ANIMATION
    // ============================================================
    function initStaggerLists() {
        // Check reduced motion
        var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion) { return; }

        // Animate table rows with .stagger-children
        document.querySelectorAll('.stagger-children > *').forEach(function (el, index) {
            el.style.animationDelay = 'calc(var(--stagger-delay) * ' + (index + 1) + ')';
            if (index >= 10) {
                el.style.animationDelay = 'var(--stagger-max-delay)';
            }
        });

        // Also add stagger-children class to tables that don't have it but should
        document.querySelectorAll('table:not(.no-stagger) tbody').forEach(function (tbody) {
            tbody.classList.add('stagger-children');
        });
    }

    // ============================================================
    // MICRO-INTERACTIONS
    // ============================================================

    // Logo fallback: jika gambar gagal dimuat, tampilkan div fallback
    function initLogoFallback() {
        document.querySelectorAll('img.logo-img').forEach(function (img) {
            var fallback = img.nextElementSibling;
            if (fallback && fallback.classList.contains('logo-fallback')) {
                img.addEventListener('error', function () {
                    img.style.display = 'none';
                    fallback.style.display = 'flex';
                });
            }
        });
    }

    // Hover lift for cards - handled by CSS .card-hover

    // Focus visible - handled by CSS :focus-visible

    // Button loading state
    function initButtonLoading() {
        document.addEventListener('submit', function (e) {
            if (e.defaultPrevented) { return; }
            var form = e.target;
            if (!(form instanceof HTMLFormElement)) { return; }

            var btn = e.submitter && e.submitter.hasAttribute('data-loading-text')
                ? e.submitter
                : form.querySelector('[data-loading-text]');
            if (!btn) { return; }

            btn.classList.add('loading');
            btn.disabled = true;

            // Auto-remove after 10s as safety
            setTimeout(function () {
                btn.classList.remove('loading');
                btn.disabled = false;
            }, 10000);
        });
    }

    // Signature pad (halaman Tanda Tangan Digital)
    function initSignaturePad() {
        var canvas = document.querySelector('[data-signature-pad]');
        if (!canvas) { return; }

        var ctx = canvas.getContext('2d');
        var input = document.getElementById(canvas.getAttribute('data-signature-pad'));
        var clearBtn = document.querySelector('[data-signature-clear]');
        var form = canvas.closest('form');
        var drawing = false;
        var hasInk = false;

        ctx.lineWidth = 2.4;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.strokeStyle = getComputedStyle(document.documentElement)
            .getPropertyValue('--color-brand-700').trim() || '#003857';

        function pos(e) {
            var r = canvas.getBoundingClientRect();
            return [
                (e.clientX - r.left) * canvas.width / r.width,
                (e.clientY - r.top) * canvas.height / r.height
            ];
        }

        canvas.addEventListener('pointerdown', function (e) {
            drawing = true;
            hasInk = true;
            canvas.setPointerCapture(e.pointerId);
            var p = pos(e);
            ctx.beginPath();
            ctx.moveTo(p[0], p[1]);
        });

        canvas.addEventListener('pointermove', function (e) {
            if (!drawing) { return; }
            var p = pos(e);
            ctx.lineTo(p[0], p[1]);
            ctx.stroke();
        });

        ['pointerup', 'pointerleave', 'pointercancel'].forEach(function (ev) {
            canvas.addEventListener(ev, function () { drawing = false; });
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                hasInk = false;
                if (input) { input.value = ''; }
            });
        }

        if (form) {
            form.addEventListener('submit', function (e) {
                var fileField = form.querySelector('[name=ttd_file]');
                var hasFile = fileField && fileField.files.length > 0;
                if (hasInk && input) {
                    input.value = canvas.toDataURL('image/png');
                }
                if (!hasInk && !hasFile) {
                    e.preventDefault();
                    alert('Gambar tanda tangan pada kotak atau unggah file gambar.');
                }
            });
        }
    }

    // Dropdown menu (keyboard navigation)
    function initDropdowns() {
        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('[data-dropdown-trigger]');
            if (trigger) {
                e.preventDefault();
                var menu = document.getElementById(trigger.getAttribute('data-dropdown-trigger'));
                if (menu) {
                    closeAllDropdowns();
                    menu.classList.toggle('open');
                    trigger.setAttribute('aria-expanded', menu.classList.contains('open'));
                }
                return;
            }

            // Close on outside click
            if (!e.target.closest('[data-dropdown-menu]') && !e.target.closest('[data-dropdown-trigger]')) {
                closeAllDropdowns();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { closeAllDropdowns(); }
        });
    }

    function closeAllDropdowns() {
        document.querySelectorAll('[data-dropdown-menu].open').forEach(function (menu) {
            menu.classList.remove('open');
            var trigger = document.querySelector('[data-dropdown-trigger=\"' + menu.id + '\"]');
            if (trigger) { trigger.setAttribute('aria-expanded', 'false'); }
        });
    }

    // ============================================================
    // EXISTING HANDLERS (Preserved)
    // ============================================================
    function confirmSubmit(event) {
        var form = event.target;
        if (!(form instanceof HTMLFormElement)) { return; }

        var message = (event.submitter && event.submitter.getAttribute('data-confirm'))
            || form.getAttribute('data-confirm');

        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    }

    function handleChange(event) {
        var el = event.target;
        if (!(el instanceof HTMLSelectElement)) { return; }

        if (el.hasAttribute('data-autosubmit') && el.form) {
            el.form.requestSubmit();
            return;
        }

        var prefix = el.getAttribute('data-goto');
        if (prefix && el.value !== '') {
            window.location.assign(prefix + el.value);
            return;
        }

        var target = el.getAttribute('data-toggle-target');
        if (target) {
            var toggleValue = el.getAttribute('data-toggle-value');
            var values = toggleValue ? toggleValue.split(/\s+/) : [];
            var show = values.includes(el.value);
            document.querySelectorAll(target).forEach(function (node) {
                node.style.display = show ? '' : 'none';
            });
        }
    }

    function handleClick(event) {
        var el = event.target instanceof Element ? event.target.closest('[data-back], [data-print]') : null;
        if (!el) { return; }

        if (el.hasAttribute('data-print')) {
            window.print();
            return;
        }

        event.preventDefault();
        if (window.history.length > 1) {
            window.history.back();
        } else {
            window.close();
        }
    }

    // ============================================================
    // INITIALIZATION
    // ============================================================
    document.addEventListener('DOMContentLoaded', function () {
        initTheme();
        initSidebar();
        initStaggerLists();
        initButtonLoading();
        initDropdowns();
        initLogoFallback();
        initSignaturePad();

        // Re-init stagger on dynamic content (e.g., after AJAX)
        var observer = new MutationObserver(function (mutations) {
            var shouldReinit = false;
            mutations.forEach(function (mutation) {
                if (mutation.addedNodes.length) {
                    shouldReinit = true;
                }
            });
            if (shouldReinit) { initStaggerLists(); }
        });
        observer.observe(document.body, { childList: true, subtree: true });
    });

    // Global listeners
    document.addEventListener('submit', confirmSubmit);
    document.addEventListener('change', handleChange);
    document.addEventListener('click', handleClick);

    // Expose for external use
    window.SIRENCANA = {
        closeSidebar: closeSidebar,
        closeAllDropdowns: closeAllDropdowns,
        applyTheme: applyTheme,
    };
})();
