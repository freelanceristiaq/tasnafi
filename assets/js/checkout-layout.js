/**
 * TASNAFI — Checkout layout
 * Desktop (>=900px):
 *  - Order Summary on the RIGHT, always open.
 *  - Place Order on the RIGHT, directly below the summary.
 *  - Payment options stay on the LEFT.
 * Mobile (<900px):
 *  - Form -> Order Summary (open) -> Place Order.
 * Native Woo nodes are never moved; only CSS positioning/order is used.
 */
(function () {
    'use strict';

    var SELECTOR = 'body.woocommerce-checkout .wc-block-checkout';
    var DESKTOP = '(min-width: 900px)';
    var GAP = 24;
    var scheduled = false, applying = false, lastClick = 0;

    /* ---------- Injected CSS (mobile ordering + toggle lock) ---------- */
    (function injectCSS() {
        if (document.getElementById('tasnafi-checkout-css')) return;
        var css =
            'body.woocommerce-checkout .tasnafi-summary-toggle{pointer-events:none!important;cursor:default!important}' +
            'body.woocommerce-checkout .tasnafi-summary-toggle svg{display:none!important}' +
            '@media (max-width:899px){' +
            '  body.woocommerce-checkout .tasnafi-m-layout{display:flex!important;flex-direction:column!important;align-items:stretch!important;width:100%!important;position:static!important;min-height:0!important}' +
            '  body.woocommerce-checkout .tasnafi-m-contents{display:contents!important}' +
            '  body.woocommerce-checkout .tasnafi-m-layout > .tasnafi-m-pad{padding:0 16px;box-sizing:border-box;width:100%}' +
            '  body.woocommerce-checkout .tasnafi-m-sidebar{order:1!important;width:100%!important;max-width:100%!important;margin:24px 0 0!important;padding:0 16px!important;box-sizing:border-box!important;position:static!important}' +
            '  body.woocommerce-checkout .tasnafi-m-actions{order:2!important;width:100%!important;max-width:100%!important;margin:24px 0 0!important;padding:0 16px!important;box-sizing:border-box!important;position:static!important}' +
            '  body.woocommerce-checkout .tasnafi-m-actions .wc-block-components-checkout-place-order-button{width:100%!important}' +
            '  body.woocommerce-checkout .tasnafi-m-layout *{max-width:100%}' +
            '}';
        var style = document.createElement('style');
        style.id = 'tasnafi-checkout-css';
        style.textContent = css;
        document.head.appendChild(style);
    })();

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

    // Hide the duplicate "Order summary" block inside the left/main column
    function hideInlineSummary(main) {
        main.querySelectorAll(
            '.wc-block-checkout__order-summary, .wc-block-components-order-summary'
        ).forEach(function (n) {
            n.style.setProperty('display', 'none', 'important');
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
                    node.style.setProperty('display', 'none', 'important');
                    break;
                }
            }
        });
    }

    /* ---------- Payment: keep native (left) ---------- */

    function restorePayment(main) {
        main.querySelectorAll('.tasnafi-premium-payment-card').forEach(function (p) {
            ['position','top','left','right','bottom','width','max-width','z-index','margin','box-sizing','transform']
                .forEach(function (k) { p.style.removeProperty(k); });
            p.classList.remove('tasnafi-premium-payment-card');
        });
    }

    /* ---------- Place Order ---------- */

    function findActions(main) {
        var a = main.querySelector('.wp-block-woocommerce-checkout-actions-block');
        if (a) return a;
        var btn = main.querySelector('.wc-block-components-checkout-place-order-button');
        if (!btn) return null;
        return btn.closest('.wc-block-checkout__actions') || btn.parentElement;
    }

    function sidebarBottom(sidebar) {
        var bottom = sidebar.getBoundingClientRect().top;
        sidebar.querySelectorAll('*').forEach(function (c) {
            var r = c.getBoundingClientRect();
            if (r.width > 0 && r.height > 0) bottom = Math.max(bottom, r.bottom);
        });
        return bottom;
    }

    // Remove every desktop-only inline style
    function resetActions(parts, actions) {
        ['position','top','left','right','bottom','width','max-width','z-index','margin','box-sizing','transform']
            .forEach(function (p) { actions.style.removeProperty(p); });
        actions.classList.remove('tasnafi-place-order-card');
        parts.layout.style.removeProperty('min-height');
        parts.layout.style.removeProperty('position');
        parts.layout.style.removeProperty('overflow');
    }

    function placeActionsDesktop(parts, actions) {
        var layout = parts.layout;
        layout.style.setProperty('position', 'relative', 'important');
        layout.style.setProperty('overflow', 'visible', 'important');

        var lr = layout.getBoundingClientRect();
        var sr = parts.sidebar.getBoundingClientRect();

        var top = Math.round(sidebarBottom(parts.sidebar) - lr.top + GAP);
        var left = Math.round(sr.left - lr.left);
        var width = Math.round(sr.width);

        actions.classList.add('tasnafi-place-order-card');
        var s = function (k, v) { actions.style.setProperty(k, v, 'important'); };
        s('position', 'absolute'); s('top', top + 'px'); s('left', left + 'px');
        s('right', 'auto'); s('bottom', 'auto');
        s('width', width + 'px'); s('max-width', width + 'px');
        s('z-index', '4'); s('margin', '0'); s('box-sizing', 'border-box');
        s('transform', 'none');

        var needed = top + actions.offsetHeight + GAP;
        if (layout.offsetHeight < needed) {
            layout.style.setProperty('min-height', needed + 'px', 'important');
        } else {
            layout.style.removeProperty('min-height');
        }
    }

    /* ---------- Mobile: Form -> Summary -> Place Order (CSS order only) ---------- */

    function clearMobileClasses(parts) {
        parts.layout.classList.remove('tasnafi-m-layout');
        parts.sidebar.classList.remove('tasnafi-m-sidebar');
        parts.layout.querySelectorAll('.tasnafi-m-contents').forEach(function (n) {
            n.classList.remove('tasnafi-m-contents');
        });
        parts.layout.querySelectorAll('.tasnafi-m-actions').forEach(function (n) {
            n.classList.remove('tasnafi-m-actions');
        });
        parts.layout.querySelectorAll('.tasnafi-m-pad').forEach(function (n) {
            n.classList.remove('tasnafi-m-pad');
        });
    }

    function applyMobile(parts, actions) {
        parts.layout.classList.add('tasnafi-m-layout');
        parts.sidebar.classList.add('tasnafi-m-sidebar');
        actions.classList.add('tasnafi-m-actions');

        // Dissolve every wrapper between the layout and the actions block,
        // so the actions block becomes a direct flex item of the layout.
        var node = actions.parentElement;
        while (node && node !== parts.layout) {
            node.classList.add('tasnafi-m-contents');
            // keep side padding for the remaining form blocks
            Array.prototype.forEach.call(node.children, function (child) {
                if (child !== actions && !child.contains(actions)) {
                    child.classList.add('tasnafi-m-pad');
                }
            });
            node = node.parentElement;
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
            hideInlineSummary(parts.main);
            restorePayment(parts.main);

            var actions = findActions(parts.main);
            if (!actions) return;

            if (desktop) {
                clearMobileClasses(parts);
                placeActionsDesktop(parts, actions);
            } else {
                resetActions(parts, actions);
                clearMobileClasses(parts);
                applyMobile(parts, actions);
            }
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

    // Stop manual collapsing of the summary
    document.addEventListener('click', function (e) {
        if (!e.isTrusted) return;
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
            new ResizeObserver(scheduleApply).observe(document.body);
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
