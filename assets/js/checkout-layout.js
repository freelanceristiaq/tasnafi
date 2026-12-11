/**
 * TASNAFI — Checkout: Order Summary always open + Payment under it (right column)
 * Desktop only for the payment move. Native Woo nodes are not moved.
 */
(function () {
    'use strict';

    var SELECTOR = 'body.woocommerce-checkout .wc-block-checkout';
    var DESKTOP = '(min-width: 900px)';
    var GAP = 24;
    var scheduled = false, applying = false, lastClick = 0;

    function isDesktop() { return window.matchMedia(DESKTOP).matches; }

    function getParts() {
        var checkout = document.querySelector(SELECTOR);
        if (!checkout) return null;
        var layout = checkout.querySelector('.wc-block-components-sidebar-layout');
        if (!layout) return null;
        var main = layout.querySelector(':scope > .wc-block-components-main, :scope > .wc-block-checkout__main');
        var sidebar = layout.querySelector(':scope > .wc-block-components-sidebar, :scope > .wc-block-checkout__sidebar');
        if (!main || !sidebar) return null;
        return { checkout: checkout, layout: layout, main: main, sidebar: sidebar };
    }

    /* ---------- Order summary: always open ---------- */

    function getToggle(root) {
        var t = root.querySelector(
            '.wc-block-components-checkout-order-summary__title, ' +
            '.wc-block-components-order-summary__button'
        );
        if (t) return t;
        var all = root.querySelectorAll('[aria-expanded]');
        for (var i = 0; i < all.length; i++) {
            if (!all[i].closest('.wc-block-components-totals-coupon')) return all[i];
        }
        return null;
    }

    function openSummary(root) {
        var toggle = getToggle(root);
        if (!toggle) return;

        // Open it natively (React state), once, if it is closed
        if (toggle.getAttribute('aria-expanded') === 'false' &&
            Date.now() - lastClick > 400) {
            lastClick = Date.now();
            toggle.click();
        }

        toggle.classList.add('tasnafi-summary-toggle');

        root.querySelectorAll(
            '.wc-block-components-checkout-order-summary__content, ' +
            '.wc-block-components-order-summary__content, ' +
            '.wc-block-components-order-summary'
        ).forEach(function (p) {
            p.hidden = false;
            p.removeAttribute('hidden');
            p.removeAttribute('aria-hidden');
            p.style.setProperty('display', 'block', 'important');
            p.style.setProperty('height', 'auto', 'important');
            p.style.setProperty('max-height', 'none', 'important');
            p.style.setProperty('overflow', 'visible', 'important');
            p.style.setProperty('visibility', 'visible', 'important');
            p.style.setProperty('opacity', '1', 'important');
        });
    }

    // Hide the duplicate "Order summary" block inside the left column (desktop)
    function toggleInlineSummary(main, hide) {
        main.querySelectorAll(
            '.wc-block-checkout__order-summary, .wc-block-components-order-summary'
        ).forEach(function (n) {
            n.style.setProperty('display', hide ? 'none' : '', hide ? 'important' : '');
            if (!hide) n.style.removeProperty('display');
        });

        main.querySelectorAll('h1,h2,h3,h4,[role="heading"]').forEach(function (h) {
            var label = (h.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
            if (label !== 'order summary') return;
            var node = h;
            for (var i = 0; i < 7 && node && node !== main; i++) {
                node = node.parentElement;
                if (!node || node === main) break;
                var hasTotals = node.querySelector('.wc-block-components-totals-footer-item, .wc-block-components-totals-item');
                var hasAction = node.querySelector('.wc-block-components-checkout-place-order-button, .wc-block-checkout__actions_row');
                if (hasTotals && !hasAction) {
                    if (hide) node.style.setProperty('display', 'none', 'important');
                    else node.style.removeProperty('display');
                    break;
                }
            }
        });
    }

    /* ---------- Payment ---------- */

    function findPayment(main) {
        var p = main.querySelector(
            '.wc-block-components-checkout-step--payment, ' +
            '.wc-block-checkout__payment-method, ' +
            '.wp-block-woocommerce-checkout-payment-block'
        );
        if (p) return p;
        var hs = main.querySelectorAll('h1,h2,h3,h4,[role="heading"],legend');
        for (var i = 0; i < hs.length; i++) {
            var l = (hs[i].textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
            if (l === 'payment options' || l === 'payment') {
                return hs[i].closest('.wc-block-components-checkout-step, .wc-block-checkout__payment-method') || hs[i].parentElement;
            }
        }
        return null;
    }

    // Real bottom of everything visible inside the sidebar
    function sidebarBottom(sidebar) {
        var bottom = sidebar.getBoundingClientRect().top;
        sidebar.querySelectorAll('*').forEach(function (c) {
            var r = c.getBoundingClientRect();
            if (r.width > 0 && r.height > 0) bottom = Math.max(bottom, r.bottom);
        });
        return bottom;
    }

    function resetPayment(parts, payment) {
        ['position','top','left','right','bottom','width','max-width','z-index','margin','box-sizing']
            .forEach(function (p) { payment.style.removeProperty(p); });
        payment.classList.remove('tasnafi-premium-payment-card');
        parts.layout.style.removeProperty('min-height');
    }

    function placePayment(parts, payment) {
        var layout = parts.layout;
        layout.style.setProperty('position', 'relative', 'important');
        layout.style.setProperty('overflow', 'visible', 'important');

        var lr = layout.getBoundingClientRect();
        var sr = parts.sidebar.getBoundingClientRect();

        var top = Math.round(sidebarBottom(parts.sidebar) - lr.top + GAP);
        var left = Math.round(sr.left - lr.left);
        var width = Math.round(sr.width);

        payment.classList.add('tasnafi-premium-payment-card');
        var s = function (k, v) { payment.style.setProperty(k, v, 'important'); };
        s('position', 'absolute'); s('top', top + 'px'); s('left', left + 'px');
        s('right', 'auto'); s('bottom', 'auto');
        s('width', width + 'px'); s('max-width', width + 'px');
        s('z-index', '4'); s('margin', '0'); s('box-sizing', 'border-box');

        // keep layout tall enough so nothing overlaps the footer
        var needed = top + payment.offsetHeight + GAP;
        if (layout.offsetHeight < needed) {
            layout.style.setProperty('min-height', needed + 'px', 'important');
        }
    }

    /* ---------- Apply ---------- */

    function apply() {
        scheduled = false;
        if (applying) return;
        var parts = getParts();
        if (!parts) return;
        applying = true;
        try {
            var desktop = isDesktop();
            openSummary(parts.sidebar);
            toggleInlineSummary(parts.main, desktop);

            var payment = findPayment(parts.main);
            if (!payment) return;

            if (desktop) placePayment(parts, payment);
            else resetPayment(parts, payment);
        } finally {
            applying = false;
        }
    }

    function scheduleApply() {
        if (scheduled) return;
        scheduled = true;
        requestAnimationFrame(function () {
            apply();
            requestAnimationFrame(apply);
        });
    }

    // Stop manual collapsing
    document.addEventListener('click', function (e) {
        if (!e.isTrusted) return; // allow our own programmatic open
        var t = e.target && e.target.closest &&
            e.target.closest('.wc-block-components-checkout-order-summary__title, .wc-block-components-order-summary__button');
        if (!t) return;
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
    }, true);

    function init() {
        if (window.MutationObserver) {
            new MutationObserver(scheduleApply).observe(document.body, { childList: true, subtree: true });
        }
        if (window.ResizeObserver) {
            var ro = new ResizeObserver(scheduleApply);
            ro.observe(document.body);
        }
        scheduleApply();
        [300, 800, 1500, 2500].forEach(function (d) { setTimeout(scheduleApply, d); });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }
    window.addEventListener('load', scheduleApply);
    window.addEventListener('resize', scheduleApply);
})();
