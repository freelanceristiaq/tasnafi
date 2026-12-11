/**
 * TASNAFI — Checkout Summary + Payment Layout
 *
 * Desktop:
 * - Order Summary on the RIGHT, always expanded (no collapse).
 * - Payment Options in its own card directly BELOW the full Order Summary.
 *
 * Mobile:
 * - Native stacked layout, Order Summary always expanded.
 *
 * WooCommerce React nodes are not moved.
 * Native payment and Place Order functionality is preserved.
 */
(function () {
    'use strict';

    var SELECTOR = 'body.woocommerce-checkout .wc-block-checkout';
    var DESKTOP_MQ = '(min-width: 900px)';
    var GAP = 24;

    var resizeObserver = null;
    var mutationObserver = null;
    var scheduled = false;
    var applying = false;

    function isDesktop() {
        return window.matchMedia(DESKTOP_MQ).matches;
    }

    function getParts() {
        var checkout = document.querySelector(SELECTOR);
        if (!checkout) return null;

        var layout = checkout.querySelector('.wc-block-components-sidebar-layout');
        if (!layout) return null;

        var main = layout.querySelector(
            ':scope > .wc-block-components-main, :scope > .wc-block-checkout__main'
        );
        var sidebar = layout.querySelector(
            ':scope > .wc-block-components-sidebar, :scope > .wc-block-checkout__sidebar'
        );

        if (!main || !sidebar) return null;

        return { checkout: checkout, layout: layout, main: main, sidebar: sidebar };
    }

    /* ---------- Order Summary ---------- */

    function getSidebarSummary(parts) {
        return parts.sidebar.querySelector('.wc-block-components-order-summary');
    }

    // The whole summary block (items + coupon + subtotal + total)
    function getSummaryBlock(parts) {
        return (
            parts.sidebar.querySelector('.wp-block-woocommerce-checkout-order-summary-block') ||
            parts.sidebar
        );
    }

    function forceSummaryOpen(summary) {
        if (!summary) return;

        summary.classList.add('tasnafi-premium-summary-open');
        summary.hidden = false;
        summary.style.setProperty('height', 'auto', 'important');
        summary.style.setProperty('max-height', 'none', 'important');
        summary.style.setProperty('overflow', 'visible', 'important');

        summary.querySelectorAll(
            '.wc-block-components-order-summary__content, ' +
            '.wc-block-components-order-summary__items'
        ).forEach(function (panel) {
            panel.hidden = false;
            panel.removeAttribute('hidden');
            panel.removeAttribute('aria-hidden');
            panel.style.setProperty('display', 'block', 'important');
            panel.style.setProperty('height', 'auto', 'important');
            panel.style.setProperty('min-height', '0', 'important');
            panel.style.setProperty('max-height', 'none', 'important');
            panel.style.setProperty('overflow', 'visible', 'important');
            panel.style.setProperty('visibility', 'visible', 'important');
            panel.style.setProperty('opacity', '1', 'important');
        });

        var toggle = summary.querySelector(
            'button.wc-block-components-order-summary__button, ' +
            'button[aria-expanded], [role="button"][aria-expanded]'
        );

        if (toggle) {
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-disabled', 'true');
            toggle.setAttribute('tabindex', '-1');
            toggle.style.setProperty('pointer-events', 'none', 'important');
            toggle.style.setProperty('cursor', 'default', 'important');
        }
    }

    // Force EVERY order summary open (sidebar one + mobile inline one)
    function forceAllSummariesOpen(parts) {
        parts.checkout
            .querySelectorAll('.wc-block-components-order-summary')
            .forEach(forceSummaryOpen);
    }

    // Desktop only: hide the duplicate inline summary inside the main column
    function toggleInlineSummary(main, hide) {
        var nodes = main.querySelectorAll(
            '.wc-block-checkout__order-summary, .wc-block-components-order-summary'
        );

        nodes.forEach(function (node) {
            if (hide) {
                node.classList.add('tasnafi-hide-inline-order-summary');
                node.style.setProperty('display', 'none', 'important');
            } else {
                node.classList.remove('tasnafi-hide-inline-order-summary');
                node.style.removeProperty('display');
            }
        });
    }

    /* ---------- Payment ---------- */

    function findPayment(main) {
        var payment = main.querySelector(
            '.wc-block-components-checkout-step--payment, ' +
            '.wc-block-checkout__payment-method, ' +
            '.wc-block-components-payment-methods'
        );
        if (payment) return payment;

        var headings = main.querySelectorAll('h1,h2,h3,h4,[role="heading"],legend');

        for (var i = 0; i < headings.length; i++) {
            var label = (headings[i].textContent || '')
                .replace(/\s+/g, ' ').trim().toLowerCase();

            if (label === 'payment options' || label === 'payment') {
                return (
                    headings[i].closest(
                        '.wc-block-components-checkout-step, ' +
                        '.wc-block-components-checkout-step__container, ' +
                        '.wc-block-checkout__payment-method'
                    ) || headings[i].parentElement
                );
            }
        }
        return null;
    }

    function clearPaymentPosition(parts, payment) {
        [
            'position', 'top', 'left', 'right', 'bottom',
            'width', 'max-width', 'z-index', 'margin',
            'box-sizing', 'transform'
        ].forEach(function (p) {
            payment.style.removeProperty(p);
        });

        payment.classList.remove('tasnafi-premium-payment-card');

        parts.layout.style.removeProperty('min-height');
        parts.layout.style.removeProperty('box-sizing');
    }

    function positionPayment(parts, payment) {
        var layout = parts.layout;
        var sidebar = parts.sidebar;

        layout.style.setProperty('position', 'relative', 'important');
        layout.style.setProperty('overflow', 'visible', 'important');
        layout.style.setProperty('box-sizing', 'border-box', 'important');

        var layoutRect = layout.getBoundingClientRect();
        var sidebarRect = sidebar.getBoundingClientRect();
        var blockRect = getSummaryBlock(parts).getBoundingClientRect();

        var summary = getSidebarSummary(parts);
        var bottom = blockRect.bottom;

        // Make sure we are below the full summary (items, coupon, totals)
        if (summary) {
            bottom = Math.max(bottom, summary.getBoundingClientRect().bottom);
        }

        var top = Math.round(bottom - layoutRect.top + GAP);
        var left = Math.round(sidebarRect.left - layoutRect.left);
        var width = Math.round(sidebarRect.width);

        payment.classList.add('tasnafi-premium-payment-card');

        payment.style.setProperty('position', 'absolute', 'important');
        payment.style.setProperty('top', top + 'px', 'important');
        payment.style.setProperty('left', left + 'px', 'important');
        payment.style.setProperty('right', 'auto', 'important');
        payment.style.setProperty('bottom', 'auto', 'important');
        payment.style.setProperty('width', width + 'px', 'important');
        payment.style.setProperty('max-width', width + 'px', 'important');
        payment.style.setProperty('z-index', '4', 'important');
        payment.style.setProperty('margin', '0', 'important');
        payment.style.setProperty('box-sizing', 'border-box', 'important');
        payment.style.removeProperty('transform');

        // Reserve space so the absolute payment card never overlaps what is below
        var needed = top + payment.offsetHeight + GAP;
        layout.style.setProperty('min-height', needed + 'px', 'important');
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
            var payment = findPayment(parts.main);

            forceAllSummariesOpen(parts);
            toggleInlineSummary(parts.main, desktop);

            if (!payment) return;

            if (desktop && getSidebarSummary(parts)) {
                positionPayment(parts, payment);
            } else {
                clearPaymentPosition(parts, payment);
            }
        } finally {
            // Ignore mutations caused by this script itself
            if (mutationObserver) mutationObserver.takeRecords();
            applying = false;
        }
    }

    function scheduleApply() {
        if (scheduled) return;
        scheduled = true;

        window.requestAnimationFrame(function () {
            apply();
            window.requestAnimationFrame(apply);
        });
    }

    function attachObservers() {
        var parts = getParts();
        if (!parts) return;

        var summary = getSidebarSummary(parts);
        if (!summary) return;

        if (resizeObserver) resizeObserver.disconnect();

        if (window.ResizeObserver) {
            resizeObserver = new ResizeObserver(scheduleApply);
            resizeObserver.observe(parts.layout);
            resizeObserver.observe(parts.sidebar);
            resizeObserver.observe(getSummaryBlock(parts));
            resizeObserver.observe(summary);
        }

        if (mutationObserver) mutationObserver.disconnect();

        if (window.MutationObserver) {
            mutationObserver = new MutationObserver(scheduleApply);
            mutationObserver.observe(parts.checkout, {
                childList: true,
                subtree: true
            });
        }

        scheduleApply();
    }

    // Block collapsing of the Order Summary
    document.addEventListener('click', function (event) {
        var target = event.target;
        if (!target || !target.closest) return;

        var toggle = target.closest(
            '.wc-block-components-order-summary__button, ' +
            '.wc-block-components-order-summary button[aria-expanded], ' +
            '.wc-block-components-order-summary [role="button"][aria-expanded]'
        );
        if (!toggle) return;

        var summary = toggle.closest('.wc-block-components-order-summary');
        if (!summary) return;

        event.preventDefault();
        event.stopPropagation();
        event.stopImmediatePropagation();

        forceSummaryOpen(summary);
        scheduleApply();
    }, true);

    function initialize() {
        attachObservers();
        [250, 600, 1100, 1800, 2800].forEach(function (delay) {
            window.setTimeout(attachObservers, delay);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize, { once: true });
    } else {
        initialize();
    }

    window.addEventListener('load', scheduleApply);
    window.addEventListener('resize', scheduleApply);
})();
