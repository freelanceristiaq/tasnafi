/**
 * TASNAFI Checkout layout helper.
 *
 * Important: do not observe the whole WooCommerce React checkout tree.
 * WooCommerce re-renders it frequently; a broad MutationObserver can create
 * an update loop and make the browser tab unresponsive.
 *
 * The native Place Order button stays in its original checkout form.
 */
(function () {
    'use strict';

    function applyCheckoutLayout() {
        var checkout = document.querySelector('body.woocommerce-checkout .wc-block-checkout');
        if (!checkout) return;

        var layout = checkout.querySelector('.wc-block-components-sidebar-layout');
        if (!layout) return;

        var main = layout.querySelector(':scope > .wc-block-components-main, :scope > .wc-block-checkout__main');
        var sidebar = layout.querySelector(':scope > .wc-block-components-sidebar, :scope > .wc-block-checkout__sidebar');

        if (main) {
            main.classList.add('tasnafi-checkout-main-column');

            // Hide only the extra order-summary block rendered in the left
            // column. Keep contact, address, payment, terms and native submit.
            main.querySelectorAll('.wc-block-checkout__order-summary').forEach(function (node) {
                node.classList.add('tasnafi-checkout-inline-summary');
            });
        }

        if (sidebar) {
            sidebar.classList.add('tasnafi-checkout-summary-column');

            // Open the native sidebar summary once so the products are visible.
            // No observer, repeated clicks, DOM moves, or synthetic submit proxy.
            var toggle = sidebar.querySelector(
                'button.wc-block-components-order-summary__button, button[aria-expanded]'
            );

            if (toggle && toggle.getAttribute('aria-expanded') === 'false' &&
                toggle.dataset.tasnafiOpened !== '1') {
                toggle.dataset.tasnafiOpened = '1';
                toggle.click();
            }
        }

        checkout.classList.add('tasnafi-checkout-layout-ready');
    }

    function runOnce() {
        applyCheckoutLayout();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runOnce, { once: true });
    } else {
        runOnce();
    }

    // A single post-load pass covers WooCommerce Blocks hydration without
    // continuously watching React-managed DOM.
    window.addEventListener('load', runOnce, { once: true });
})();
