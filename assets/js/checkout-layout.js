
/**
 * TASNAFI — Permanent Expanded Order Summary
 *
 * Desktop:
 * - Order Summary stays on the RIGHT.
 * - Order Summary is ALWAYS expanded.
 * - Summary toggle cannot collapse it.
 * - Payment Options stays directly BELOW the summary.
 *
 * Mobile:
 * - Native stacked layout.
 *
 * No WooCommerce React nodes are moved.
 * Native payment and Place Order functionality is preserved.
 */
(function () {
    'use strict';

    var SELECTOR = 'body.woocommerce-checkout .wc-block-checkout';
    var resizeObserver = null;
    var mutationObserver = null;
    var scheduled = false;

    function getParts() {
        var checkout = document.querySelector(SELECTOR);
        if (!checkout) return null;

        var layout = checkout.querySelector(
            '.wc-block-components-sidebar-layout'
        );
        if (!layout) return null;

        var main = layout.querySelector(
            ':scope > .wc-block-components-main, ' +
            ':scope > .wc-block-checkout__main'
        );

        var sidebar = layout.querySelector(
            ':scope > .wc-block-components-sidebar, ' +
            ':scope > .wc-block-checkout__sidebar'
        );

        if (!main || !sidebar) return null;

        return {
            checkout: checkout,
            layout: layout,
            main: main,
            sidebar: sidebar
        };
    }

    function hideDuplicateSummary(main) {
        main.querySelectorAll(
            '.wc-block-checkout__order-summary, ' +
            '.wc-block-components-order-summary'
        ).forEach(function (node) {
            node.classList.add('tasnafi-hide-inline-order-summary');
        });

        main.querySelectorAll(
            'h1,h2,h3,h4,[role="heading"]'
        ).forEach(function (heading) {
            var label = (heading.textContent || '')
                .replace(/\s+/g, ' ')
                .trim()
                .toLowerCase();

            if (label !== 'order summary') return;

            var node = heading;

            for (var i = 0; i < 7 && node && node !== main; i++) {
                node = node.parentElement;

                if (!node || node === main) break;

                var coupon = node.querySelector(
                    '.wc-block-components-totals-coupon, ' +
                    '.wc-block-components-totals-coupon-link'
                );

                var total = node.querySelector(
                    '.wc-block-components-totals-footer-item, ' +
                    '.wc-block-components-totals-item'
                );

                var action = node.querySelector(
                    '.wc-block-components-checkout-place-order-button, ' +
                    '.wc-block-checkout__actions_row'
                );

                if (coupon && total && !action) {
                    node.classList.add(
                        'tasnafi-hide-inline-order-summary'
                    );
                    break;
                }

                if (node.matches(
                    'form,.wc-block-components-main,.wc-block-checkout__main'
                )) break;
            }
        });
    }

    function getSummary(parts) {
        return parts.sidebar.querySelector(
            '.wc-block-components-order-summary'
        );
    }

    function forceSummaryOpen(summary) {
        if (!summary) return;

        summary.classList.add(
            'tasnafi-premium-summary-open'
        );

        summary.querySelectorAll(
            '.wc-block-components-order-summary__content, ' +
            '.wc-block-components-order-summary__items'
        ).forEach(function (panel) {
            panel.hidden = false;
            panel.removeAttribute('hidden');
            panel.removeAttribute('aria-hidden');

            panel.style.setProperty(
                'display', 'block', 'important'
            );
            panel.style.setProperty(
                'height', 'auto', 'important'
            );
            panel.style.setProperty(
                'max-height', 'none', 'important'
            );
            panel.style.setProperty(
                'overflow', 'visible', 'important'
            );
            panel.style.setProperty(
                'visibility', 'visible', 'important'
            );
            panel.style.setProperty(
                'opacity', '1', 'important'
            );
        });

        var toggle = summary.querySelector(
            'button.wc-block-components-order-summary__button, ' +
            'button[aria-expanded], ' +
            '[role="button"][aria-expanded]'
        );

        if (toggle) {
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-disabled', 'true');
            toggle.setAttribute('tabindex', '-1');
            toggle.style.setProperty(
                'pointer-events', 'none', 'important'
            );
            toggle.style.setProperty(
                'cursor', 'default', 'important'
            );
        }
    }

    /*
     * Block every attempt to collapse the summary.
     * This runs before WooCommerce's React click handler.
     */
    document.addEventListener('click', function (event) {
        var toggle = event.target.closest(
            '.wc-block-components-order-summary__button, ' +
            '.wc-block-components-order-summary button[aria-expanded], ' +
            '.wc-block-components-order-summary [role="button"][aria-expanded]'
        );

        if (!toggle) return;

        var summary = toggle.closest(
            '.wc-block-components-order-summary'
        );

        if (!summary) return;

        event.preventDefault();
        event.stopPropagation();
        event.stopImmediatePropagation();

        forceSummaryOpen(summary);
        scheduleApply();
    }, true);

    function findPayment(main) {
        var payment = main.querySelector(
            '.wc-block-components-checkout-step--payment, ' +
            '.wc-block-checkout__payment-method, ' +
            '.wc-block-components-payment-methods'
        );

        if (payment) return payment;

        var headings = main.querySelectorAll(
            'h1,h2,h3,h4,[role="heading"],legend'
        );

        for (var i = 0; i < headings.length; i++) {
            var label = (headings[i].textContent || '')
                .replace(/\s+/g, ' ')
                .trim()
                .toLowerCase();

            if (
                label === 'payment options' ||
                label === 'payment'
            ) {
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
        if (!payment || !summary) return;

        if (window.matchMedia('(max-width: 899px)').matches) {
            [
                'position',
                'top',
                'left',
                'right',
                'width',
                'max-width',
                'z-index',
                'margin',
                'box-sizing'
            ].forEach(function (property) {
                payment.style.removeProperty(property);
            });

            return;
        }

        var layout = parts.layout;
        var sidebar = parts.sidebar;

        var layoutRect = layout.getBoundingClientRect();
        var sidebarRect = sidebar.getBoundingClientRect();
        var summaryRect = summary.getBoundingClientRect();

        layout.style.position = 'relative';
        layout.style.overflow = 'visible';

        var top = Math.round(
            summaryRect.bottom - layoutRect.top + 24
        );

        var left = Math.round(
            sidebarRect.left - layoutRect.left
        );

        var width = Math.round(sidebarRect.width);

        payment.classList.add(
            'tasnafi-premium-payment-card'
        );

        payment.style.position = 'absolute';
        payment.style.top = top + 'px';
        payment.style.left = left + 'px';
        payment.style.right = 'auto';
        payment.style.width = width + 'px';
        payment.style.maxWidth = width + 'px';
        payment.style.zIndex = '4';
        payment.style.margin = '0';
        payment.style.boxSizing = 'border-box';
    }

    function apply() {
        scheduled = false;

        var parts = getParts();
        if (!parts) return;

        hideDuplicateSummary(parts.main);

        var summary = getSummary(parts);
        if (!summary) return;

        forceSummaryOpen(summary);

        var payment = findPayment(parts.main);

        if (payment) {
            positionPayment(parts, payment, summary);
        }
    }

    function scheduleApply() {
        if (scheduled) return;

        scheduled = true;

        window.requestAnimationFrame(function () {
            apply();

            window.requestAnimationFrame(function () {
                apply();
            });
        });
    }

    function observeCheckout() {
        var parts = getParts();
        if (!parts) return;

        var summary = getSummary(parts);

        if (resizeObserver) {
            resizeObserver.disconnect();
        }

        if (window.ResizeObserver) {
            resizeObserver = new ResizeObserver(function () {
                scheduleApply();
            });

            resizeObserver.observe(parts.layout);
            resizeObserver.observe(parts.sidebar);

            if (summary) {
                resizeObserver.observe(summary);
            }
        }

        if (mutationObserver) {
            mutationObserver.disconnect();
        }

        if (window.MutationObserver) {
            mutationObserver = new MutationObserver(function () {
                scheduleApply();
            });

            mutationObserver.observe(parts.checkout, {
                childList: true,
                subtree: true
            });
        }

        scheduleApply();
    }

    function initialize() {
        observeCheckout();

        [300, 700, 1200, 2000, 3000].forEach(function (delay) {
            window.setTimeout(function () {
                observeCheckout();
            }, delay);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initialize,
            { once: true }
        );
    } else {
        initialize();
    }

    window.addEventListener('load', scheduleApply);
    window.addEventListener('resize', scheduleApply);
})();
