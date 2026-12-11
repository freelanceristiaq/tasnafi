/**
 * TASNAFI — Premium WooCommerce Checkout Layout
 * Desktop: centered two-column layout; order summary and payment on the right.
 * Mobile: native stacked layout.
 *
 * The WooCommerce React tree is never moved. Payment is visually positioned
 * beneath the native sidebar summary, preserving payment and submit handlers.
 */
(function () {
    'use strict';

    var SELECTOR = 'body.woocommerce-checkout .wc-block-checkout';

    function cleanInline(el, properties) {
        if (!el) return;
        properties.forEach(function (property) {
            el.style.removeProperty(property);
        });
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

    function hideDuplicateSummary(main) {
        // The separate left-side totals panel was the duplicate. Do not hide
        // the native sidebar summary or the payment/Place Order form.
        main.querySelectorAll(
            '.wc-block-checkout__order-summary, .wc-block-components-order-summary'
        ).forEach(function (node) {
            node.classList.add('tasnafi-hide-inline-order-summary');
        });

        main.querySelectorAll('h1,h2,h3,h4,[role="heading"]').forEach(function (heading) {
            var label = (heading.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
            if (label !== 'order summary') return;

            var node = heading;
            for (var i = 0; i < 7 && node && node !== main; i++) {
                node = node.parentElement;
                if (!node || node === main) break;

                var coupon = node.querySelector(
                    '.wc-block-components-totals-coupon, .wc-block-components-totals-coupon-link'
                );
                var total = node.querySelector(
                    '.wc-block-components-totals-footer-item, .wc-block-components-totals-item'
                );
                var action = node.querySelector(
                    '.wc-block-components-checkout-place-order-button, .wc-block-checkout__actions_row'
                );

                if (coupon && total && !action) {
                    node.classList.add('tasnafi-hide-inline-order-summary');
                    break;
                }
                if (node.matches('form,.wc-block-components-main,.wc-block-checkout__main')) break;
            }
        });
    }

    function expandSummary(summary) {
        if (!summary) return;

        summary.classList.add('tasnafi-premium-summary-open');

        var content = summary.querySelectorAll(
            '.wc-block-components-order-summary__content, ' +
            '.wc-block-components-order-summary__items'
        );
        content.forEach(function (panel) {
            panel.hidden = false;
            panel.removeAttribute('aria-hidden');
            panel.style.setProperty('display', 'block', 'important');
            panel.style.setProperty('height', 'auto', 'important');
            panel.style.setProperty('max-height', 'none', 'important');
            panel.style.setProperty('overflow', 'visible', 'important');
            panel.style.setProperty('visibility', 'visible', 'important');
            panel.style.setProperty('opacity', '1', 'important');
        });

        // User requested a permanently open summary: no toggle click required.
        var toggle = summary.querySelector(
            'button.wc-block-components-order-summary__button, button[aria-expanded]'
        );
        if (toggle) {
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-disabled', 'true');
            toggle.style.setProperty('pointer-events', 'none', 'important');
            toggle.style.setProperty('cursor', 'default', 'important');
        }
    }

    function findPayment(main) {
        var payment = main.querySelector(
            '.wc-block-components-checkout-step--payment, ' +
            '.wc-block-checkout__payment-method, ' +
            '.wc-block-components-payment-methods'
        );
        if (payment) return payment;

        var headings = main.querySelectorAll('h1,h2,h3,h4,[role="heading"],legend');
        for (var i = 0; i < headings.length; i++) {
            var label = (headings[i].textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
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

    function positionPayment(parts, payment, summary) {
        var layout = parts.layout;
        var sidebar = parts.sidebar;

        if (window.matchMedia('(max-width: 899px)').matches) {
            cleanInline(payment, ['position','top','left','right','width','max-width','z-index','margin','box-sizing']);
            cleanInline(layout, ['position','overflow']);
            return;
        }

        // Position relative to the whole checkout grid so it scrolls with the
        // document and does not leave an empty slot in the left form column.
        var layoutRect = layout.getBoundingClientRect();
        var sidebarRect = sidebar.getBoundingClientRect();
        var summaryRect = summary ? summary.getBoundingClientRect() : sidebarRect;

        layout.style.position = 'relative';
        layout.style.overflow = 'visible';

        var top = Math.round(summaryRect.bottom - layoutRect.top + 24);
        var left = Math.round(sidebarRect.left - layoutRect.left);
        var width = Math.round(sidebarRect.width);

        payment.style.position = 'absolute';
        payment.style.top = top + 'px';
        payment.style.left = left + 'px';
        payment.style.right = 'auto';
        payment.style.width = width + 'px';
        payment.style.maxWidth = width + 'px';
        payment.style.zIndex = '4';
        payment.style.margin = '0';
        payment.style.boxSizing = 'border-box';
        payment.classList.add('tasnafi-premium-payment-card');
    }

    function apply() {
        var parts = getParts();
        if (!parts) return;

        hideDuplicateSummary(parts.main);

        var summary = parts.sidebar.querySelector('.wc-block-components-order-summary');
        expandSummary(summary);

        var payment = findPayment(parts.main);
        if (payment) positionPayment(parts, payment, summary);
    }

    function runPasses() {
        [0, 350, 900, 1700, 2800].forEach(function (delay) {
            window.setTimeout(apply, delay);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runPasses, { once: true });
    } else {
        runPasses();
    }

    window.addEventListener('load', apply, { once: true });
    window.addEventListener('resize', apply);
})();
