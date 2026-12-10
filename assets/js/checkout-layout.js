/**
 * TASNAFI Checkout layout enhancement.
 * Keeps WooCommerce's real submit button inside its native checkout form.
 * The sidebar CTA is a visual proxy that invokes the native button.
 */
(function () {
    'use strict';

    function initTasnafiCheckoutLayout() {
        var checkout = document.querySelector('body.woocommerce-checkout .wc-block-checkout');
        if (!checkout || checkout.dataset.tasnafiLayoutReady === '1') return;

        var layout = checkout.querySelector('.wc-block-components-sidebar-layout');
        if (!layout) return;

        var main = layout.querySelector(':scope > .wc-block-components-main, :scope > .wc-block-checkout__main');
        var sidebar = layout.querySelector(':scope > .wc-block-components-sidebar, :scope > .wc-block-checkout__sidebar');
        if (!main || !sidebar) return;
        checkout.dataset.tasnafiLayoutReady = '1';

        function findNativePlaceOrderButton() {
            return main.querySelector(
                '.wc-block-components-checkout-place-order-button, .wc-block-checkout__actions_row button[type="submit"], button.wc-block-components-button[type="submit"]'
            );
        }

        function expandSidebarSummary() {
            var summary = sidebar.querySelector('.wc-block-components-order-summary');
            if (!summary) return;
            var toggle = summary.querySelector('button.wc-block-components-order-summary__button, button[aria-expanded]');
            if (toggle && toggle.getAttribute('aria-expanded') === 'false' && toggle.dataset.tasnafiAutoExpanded !== '1') {
                toggle.dataset.tasnafiAutoExpanded = '1';
                toggle.click();
            }
        }

        function hideMainSummary() {
            // WooCommerce versions differ in the wrapper class used for the inline summary.
            main.querySelectorAll('.wc-block-checkout__order-summary, .wc-block-components-order-summary').forEach(function (node) {
                node.classList.add('tasnafi-checkout-duplicate-summary');
            });
        }

        function syncProxy(nativeButton, proxy) {
            if (!nativeButton || !proxy) return;
            proxy.disabled = !!nativeButton.disabled;
            proxy.setAttribute('aria-disabled', nativeButton.disabled ? 'true' : 'false');
            var nativeText = (nativeButton.innerText || nativeButton.textContent || '').trim();
            if (nativeText && !nativeButton.classList.contains('is-loading')) {
                proxy.textContent = nativeText;
            }
            proxy.classList.toggle('is-loading', nativeButton.classList.contains('is-loading') || nativeButton.getAttribute('aria-busy') === 'true');
        }

        function setupSidebarButton() {
            var nativeButton = findNativePlaceOrderButton();
            if (!nativeButton) return;

            var proxy = sidebar.querySelector('.tasnafi-checkout-sidebar-place-order');
            if (!proxy) {
                proxy = document.createElement('button');
                proxy.type = 'button';
                proxy.className = 'tasnafi-checkout-sidebar-place-order';
                proxy.textContent = (nativeButton.innerText || nativeButton.textContent || 'Place Order').trim();
                proxy.addEventListener('click', function () {
                    var currentNativeButton = findNativePlaceOrderButton();
                    if (!currentNativeButton || currentNativeButton.disabled) return;
                    currentNativeButton.click();
                });
                sidebar.appendChild(proxy);
            }

            layout.classList.add('tasnafi-checkout-proxy-ready');
            syncProxy(nativeButton, proxy);

            if (nativeButton.dataset.tasnafiSyncBound !== '1') {
                nativeButton.dataset.tasnafiSyncBound = '1';
                var buttonObserver = new MutationObserver(function () {
                    syncProxy(findNativePlaceOrderButton(), proxy);
                });
                buttonObserver.observe(nativeButton, {
                    attributes: true,
                    childList: true,
                    subtree: true,
                    attributeFilter: ['disabled', 'class', 'aria-busy']
                });
            }
        }

        function update() {
            hideMainSummary();
            expandSidebarSummary();
            setupSidebarButton();
        }

        update();
        var observer = new MutationObserver(update);
        observer.observe(layout, { childList: true, subtree: true, attributes: true, attributeFilter: ['aria-expanded', 'disabled'] });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTasnafiCheckoutLayout);
    } else {
        initTasnafiCheckoutLayout();
    }

    // WooCommerce Blocks may hydrate after DOMContentLoaded.
    window.addEventListener('load', initTasnafiCheckoutLayout);
})();
