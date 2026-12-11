/**
 * TASNAFI — Checkout duplicate totals cleanup.
 *
 * The Checkout editor contains two native child blocks: Checkout Fields and
 * Checkout Totals. WooCommerce also renders its responsive sidebar summary.
 * This script hides only the extra left-column totals panel, never the native
 * Place Order action, payment methods, terms, or the right sidebar summary.
 */
(function () {
    'use strict';

    var HIDE_CLASS = 'tasnafi-hide-left-checkout-totals';

    function normalise(value) {
        return String(value || '').replace(/\\s+/g, ' ').trim().toLowerCase();
    }

    function isSidebar(node, sidebar) {
        return !!(sidebar && (node === sidebar || sidebar.contains(node)));
    }

    function containsCoupon(node) {
        return !!node.querySelector(
            '.wc-block-components-totals-coupon, ' +
            '.wc-block-components-totals-coupon-link, ' +
            '[class*="totals-coupon"]'
        );
    }

    function containsTotal(node) {
        return !!node.querySelector(
            '.wc-block-components-totals-footer-item, ' +
            '.wc-block-components-totals-item, ' +
            '[class*="totals-footer"]'
        );
    }

    function containsCheckoutAction(node) {
        return !!node.querySelector(
            '.wc-block-components-checkout-place-order-button, ' +
            '.wc-block-checkout__actions, ' +
            '.wc-block-checkout__actions_row, ' +
            'button[type="submit"][name="woocommerce_checkout_place_order"]'
        );
    }

    function findAndHideLeftTotals(checkout, sidebar) {
        // WooCommerce versions use different heading wrappers. Match by
        // exact visible text rather than assuming a specific heading tag.
        var candidates = checkout.querySelectorAll(
            'h1,h2,h3,h4,[role="heading"],div,span,p'
        );

        candidates.forEach(function (heading) {
            if (isSidebar(heading, sidebar)) return;
            if (normalise(heading.textContent) !== 'order summary') return;

            // Walk upward and select the smallest ancestor containing the
            // coupon and totals but not the native submit/payment form.
            var parent = heading.parentElement;
            for (var depth = 0; parent && depth < 12 && parent !== checkout; depth++) {
                if (isSidebar(parent, sidebar)) break;

                var hasCoupon = containsCoupon(parent);
                var hasTotal = containsTotal(parent);
                var hasAction = containsCheckoutAction(parent);

                if (hasCoupon && hasTotal && !hasAction) {
                    parent.classList.add(HIDE_CLASS);
                    break;
                }

                // Stop before climbing into the entire checkout form/fields.
                if (parent.matches(
                    '.wc-block-components-main, .wc-block-checkout__main, ' +
                    '.wc-block-components-checkout-step, form'
                )) {
                    break;
                }
                parent = parent.parentElement;
            }
        });
    }

    function expandRightSummary(sidebar) {
        if (!sidebar) return;

        var summary = sidebar.querySelector('.wc-block-components-order-summary');
        if (!summary) return;

        var toggle = summary.querySelector(
            'button.wc-block-components-order-summary__button, button[aria-expanded]'
        );

        if (toggle && toggle.getAttribute('aria-expanded') === 'false' &&
            toggle.dataset.tasnafiExpanded !== '1') {
            toggle.dataset.tasnafiExpanded = '1';
            toggle.click();
        }
    }

    function apply() {
        var checkout = document.querySelector(
            'body.woocommerce-checkout .wc-block-checkout'
        );
        if (!checkout) return;

        var layout = checkout.querySelector('.wc-block-components-sidebar-layout') || checkout;
        var sidebar = layout.querySelector(
            '.wc-block-components-sidebar, .wc-block-checkout__sidebar'
        );

        findAndHideLeftTotals(layout, sidebar);
        expandRightSummary(sidebar);
    }

    function runPasses() {
        apply();
        window.setTimeout(apply, 700);
        window.setTimeout(apply, 1800);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runPasses, { once: true });
    } else {
        runPasses();
    }
    window.addEventListener('load', apply, { once: true });
})();
