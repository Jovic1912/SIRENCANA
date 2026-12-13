/**
 * Interaksi UI SIRENCANA.
 *
 * Semua perilaku dipasang lewat atribut data-* agar tidak ada event handler
 * inline. Kebijakan CSP hanya mengizinkan script dari origin sendiri
 * (script-src 'self' + nonce), sehingga atribut onclick/onsubmit/onchange
 * tidak akan dieksekusi oleh browser.
 */
(function () {
    'use strict';

    function confirmSubmit(event) {
        var form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        var message = (event.submitter && event.submitter.getAttribute('data-confirm'))
            || form.getAttribute('data-confirm');

        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    }

    function handleChange(event) {
        var el = event.target;
        if (!(el instanceof HTMLSelectElement)) {
            return;
        }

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
            var show = el.value === el.getAttribute('data-toggle-value');
            document.querySelectorAll(target).forEach(function (node) {
                node.style.display = show ? '' : 'none';
            });
        }
    }

    function handleClick(event) {
        var el = event.target instanceof Element ? event.target.closest('[data-back], [data-print]') : null;
        if (!el) {
            return;
        }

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

    document.addEventListener('submit', confirmSubmit);
    document.addEventListener('change', handleChange);
    document.addEventListener('click', handleClick);
})();
