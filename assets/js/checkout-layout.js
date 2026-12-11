/**
 * TASNAFI — Checkout order summary placement.
 *
 * Hide the duplicate totals/order-summary card rendered in the main column,
 * expand the native WooCommerce summary in the sidebar, and leave the native
 * Place Order button untouched inside WooCommerce's checkout form.
 *
 * Deliberately uses a few one-shot passes instead of a MutationObserver.
 */
(function () {
    'use strict';

    function textOf(node) {
        return (node && (node.innerText || node.textContent) || '')
            .replace(/\\s+/g, ' ')
            .trim()
            .toLowerCase();
    }

    function hideInlineSummary(main) {
        if (!main) return;

        // First cover WooCommerce's known wrapper classes.
        main.querySelectorAll(
            '.wc-block-checkout__order-summary, .wc-block-components-order-summary'
        ).forEach(function (node) {
            node.classList.add('tasnafi-hide-inline-order-summary');
        });

        // Some WooCommerce Blocks versions render the coupon/subtotal/total
        // panel without the older order-summary wrapper class. Find its
        // "Order summary" heading and hide the nearest compact ancestor that
        // contains both the coupon control and the total row.
        var headings = main.querySelectorAll('h1, h2, h3, h4, [role="heading"]');
        headings.forEach(function (heading) {
            if (textOf(heading) !== 'order summary') return;

            var candidate = heading;
            for (var level = 0; level < 6 && candidate && candidate !== main; level++) {
                candidate = candidate.parentElement;
                if (!candidate || candidate === main) break;

                var hasCoupon = !!candidate.querySelector(
                    '.wc-block-components-totals-coupon, .wc-block-components-totals-coupon-link'
                );
                var hasTotal = !!candidate.querySelector(
                    '.wc-block-components-totals-footer-item, .wc-block-components-totals-item'
                );

                if (hasCoupon && hasTotal) {
                    candidate.classList.add('tasnafi-hide-inline-order-summary');
                    break;
                }
            }
        });
    }

    function expandSidebar(sidebar) {
        if (!sidebar) return;

        var summary = sidebar.querySelector('.wc-block-components-order-summary');
        if (!summary) return;

        // WooCommerce Blocks versions have used more than one toggle class.
        // Prefer the summary's own button, then any collapsed disclosure
        // control inside this sidebar summary.
        var toggle = summary.querySelector(
            'button.wc-block-components-order-summary__button, ' +
            'button[aria-expanded="false"], [role="button"][aria-expanded="false"]'
        );

        if (toggle && toggle.getAttribute('aria-expanded') === 'false') {
            toggle.click();
        }

        // Keep the expanded content visible after the native toggle updates.
        summary.classList.add('tasnafi-sidebar-summary-open');
    }

    function apply() {
        var checkout = document.querySelector(
            'body.woocommerce-checkout .wc-block-checkout'
        );
        if (!checkout) return;

        var layout = checkout.querySelector('.wc-block-components-sidebar-layout');
        if (!layout) return;

        var main = layout.querySelector(
            ':scope > .wc-block-components-main, :scope > .wc-block-checkout__main'
        );
        var sidebar = layout.querySelector(
            ':scope > .wc-block-components-sidebar, :scope > .wc-block-checkout__sidebar'
        );

        hideInlineSummary(main);
        expandSidebar(sidebar);
        checkout.classList.add('tasnafi-summary-placement-ready');
    }

    function runPasses() {
        apply();
        window.setTimeout(apply, 400);
        window.setTimeout(apply, 1100);
        window.setTimeout(apply, 2200);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runPasses, { once: true });
    } else {
        runPasses();
    }

    window.addEventListener('load', apply, { once: true });
})();


/**
 * TASNAFI requested adjustment:
 * Visually shift only the native Payment Options section into the right
 * column. The element remains in its original WooCommerce form/React tree.
 */
(function () {
    'use strict';

    function findPaymentSection(main) {
        if (!main) return null;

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
                return headings[i].closest(
                    '.wc-block-components-checkout-step, ' +
                    '.wc-block-components-checkout-step__container, ' +
                    '.wc-block-checkout__payment-method'
                ) || headings[i].parentElement;
            }
        }
        return null;
    }

    function positionPaymentOnly() {
        var checkout = document.querySelector('body.woocommerce-checkout .wc-block-checkout');
        if (!checkout) return;

        var layout = checkout.querySelector('.wc-block-components-sidebar-layout');
        if (!layout) return;

        var main = layout.querySelector(
            ':scope > .wc-block-components-main, :scope > .wc-block-checkout__main'
        );
        var sidebar = layout.querySelector(
            ':scope > .wc-block-components-sidebar, :scope > .wc-block-checkout__sidebar'
        );
        var payment = findPaymentSection(main);
        if (!main || !sidebar || !payment) return;

        payment.classList.add('tasnafi-payment-right-column');

        if (window.matchMedia('(max-width: 899px)').matches) {
            payment.style.removeProperty('position');
            payment.style.removeProperty('top');
            payment.style.removeProperty('left');
            payment.style.removeProperty('width');
            payment.style.removeProperty('max-width');
            payment.style.removeProperty('z-index');
            payment.style.removeProperty('margin');
            return;
        }

        var layoutRect = layout.getBoundingClientRect();
        var paymentRect = payment.getBoundingClientRect();
        var sidebarRect = sidebar.getBoundingClientRect();

        // Position the existing payment section in the right column without
        // reserving its old left-column space. Absolute positioning is
        // relative to the checkout grid, so it scrolls naturally with the page
        // and does not become sticky/fixed to the WordPress viewport.
        layout.style.position = 'relative';
        payment.style.position = 'absolute';
        payment.style.top = Math.round(paymentRect.top - layoutRect.top + layout.scrollTop) + 'px';
        payment.style.left = Math.round(sidebarRect.left - layoutRect.left + layout.scrollLeft) + 'px';
        payment.style.width = Math.round(sidebarRect.width) + 'px';
        payment.style.maxWidth = Math.round(sidebarRect.width) + 'px';
        payment.style.zIndex = '2';
        payment.style.boxSizing = 'border-box';
        payment.style.margin = '0';
    }

    function runPaymentPosition() {
        positionPaymentOnly();
        window.setTimeout(positionPaymentOnly, 600);
        window.setTimeout(positionPaymentOnly, 1500);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runPaymentPosition, { once: true });
    } else {
        runPaymentPosition();
    }
    window.addEventListener('load', positionPaymentOnly, { once: true });
    window.addEventListener('resize', positionPaymentOnly);
})();
