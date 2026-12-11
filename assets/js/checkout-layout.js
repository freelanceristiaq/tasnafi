/**
 * TASNAFI Checkout layout helper.
 * Keep the native WooCommerce sidebar at the top of the right column and
 * expand its native order summary. Do not move React-managed nodes or submit
 * the order programmatically.
 */
(function () {
    'use strict';

    function hideLeftDuplicate() {
        var checkout = document.querySelector('body.woocommerce-checkout .wc-block-checkout');
        if (!checkout) return;

        var main = checkout.querySelector(
            '.wc-block-components-sidebar-layout > .wc-block-components-main, ' +
            '.wc-block-components-sidebar-layout > .wc-block-checkout__main'
        );
        if (!main) return;

        // Preserve the working duplicate-summary removal from the deployed theme.
        main.querySelectorAll(
            '.wc-block-checkout__order-summary, .wc-block-components-order-summary'
        ).forEach(function (node) {
            node.classList.add('tasnafi-hide-inline-order-summary');
        });

        var headings = main.querySelectorAll('h1,h2,h3,h4,[role="heading"]');
        headings.forEach(function (heading) {
            if ((heading.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase() !== 'order summary') return;
            var node = heading;
            for (var i = 0; i < 8 && node && node !== main; i++) {
                node = node.parentElement;
                if (!node || node === main) break;
                var coupon = node.querySelector(
                    '.wc-block-components-totals-coupon, .wc-block-components-totals-coupon-link, [class*="totals-coupon"]'
                );
                var total = node.querySelector(
                    '.wc-block-components-totals-footer-item, .wc-block-components-totals-item, [class*="totals-footer"]'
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

    function positionAndExpandSidebar() {
        var checkout = document.querySelector('body.woocommerce-checkout .wc-block-checkout');
        if (!checkout) return;

        var layout = checkout.querySelector('.wc-block-components-sidebar-layout');
        if (!layout) return;

        var sidebar = layout.querySelector(
            ':scope > .wc-block-components-sidebar, ' +
            ':scope > .wc-block-checkout__sidebar, ' +
            ':scope > .wc-block-components-sidebar-layout__sidebar'
        );

        // Tag the real sidebar so CSS can reliably place it in grid row one.
        if (sidebar) sidebar.classList.add('tasnafi-sidebar-top');

        var summary = (sidebar || layout).querySelector('.wc-block-components-order-summary');
        if (!summary) return;

        summary.classList.add('tasnafi-sidebar-summary-open');

        var content = summary.querySelector(
            '.wc-block-components-order-summary__content, .wc-block-components-order-summary__items'
        );
        var toggle = summary.querySelector(
            'button.wc-block-components-order-summary__button, ' +
            'button[aria-expanded], [role="button"][aria-expanded]'
        );

        var contentHidden = false;
        if (content) {
            var style = window.getComputedStyle(content);
            contentHidden = content.hidden ||
                content.getAttribute('aria-hidden') === 'true' ||
                style.display === 'none' ||
                style.visibility === 'hidden' ||
                content.getBoundingClientRect().height === 0;
        }

        if (toggle && (toggle.getAttribute('aria-expanded') === 'false' || contentHidden)) {
            if (toggle.dataset.tasnafiExpandAttempt !== '1') {
                toggle.dataset.tasnafiExpandAttempt = '1';
                toggle.click();
            }
        }
    }

    function apply() {
        hideLeftDuplicate();
        positionAndExpandSidebar();
    }

    function schedulePasses() {
        apply();
        window.setTimeout(apply, 500);
        window.setTimeout(apply, 1300);
        window.setTimeout(apply, 2400);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', schedulePasses, { once: true });
    } else {
        schedulePasses();
    }
    window.addEventListener('load', apply, { once: true });
})();
