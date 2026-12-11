
/**
 * TASNAFI — Checkout Summary + Payment Layout
 *
 * Desktop:
 * - Order Summary stays on the RIGHT.
 * - Summary is ALWAYS expanded and visible.
 * - Payment Options stays in a separate card BELOW Summary.
 * - Payment position follows the full expanded Summary height.
 *
 * Mobile:
 * - Native stacked layout.
 *
 * WooCommerce React nodes are not moved.
 * Native payment and Place Order functionality is preserved.
 */
(function () {
    'use strict';

    var SELECTOR = 'body.woocommerce-checkout .wc-block-checkout';
    var resizeObserver = null;
    var mutationObserver = null;
    var scheduled = false;
    var applying = false;

    function getParts() {
        var checkout = document.querySelector(SELECTOR);
        if (!checkout) return null;

        var layout = checkout.querySelector('.wc-block-components-sidebar-layout');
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

    /*
     * Measure the complete expanded summary, including
     * product rows, coupon, subtotal and total.
     */
    function getExpandedSummaryHeight(summary) {
        var rect = summary.getBoundingClientRect();
        var height = Math.max(
            rect.height,
            summary.scrollHeight || 0
        );

        summary.querySelectorAll('*').forEach(function (child) {
            var style = window.getComputedStyle(child);

            if (
                style.display === 'none' ||
                style.visibility === 'hidden'
            ) return;

            var childRect = child.getBoundingClientRect();

            if (childRect.width > 0 && childRect.height > 0) {
                height = Math.max(
                    height,
                    childRect.bottom - rect.top
                );
            }
        });

        return Math.ceil(height);
    }

    function clearPaymentPosition(payment) {
        [
            'position',
            'top',
            'left',
            'right',
            'bottom',
            'width',
            'max-width',
            'z-index',
            'margin',
            'box-sizing',
            'transform'
        ].forEach(function (property) {
            payment.style.removeProperty(property);
        });
    }

    function positionPayment(parts, payment, summary) {
        if (!payment || !summary) return;

        if (window.matchMedia('(max-width: 899px)').matches) {
            clearPaymentPosition(payment);
            payment.classList.remove(
                'tasnafi-premium-payment-card'
            );
            return;
        }

        var layout = parts.layout;
        var sidebar = parts.sidebar;

        layout.style.setProperty(
            'position', 'relative', 'important'
        );

        layout.style.setProperty(
            'overflow', 'visible', 'important'
        );

        var layoutRect = layout.getBoundingClientRect();
        var sidebarRect = sidebar.getBoundingClientRect();
        var summaryRect = summary.getBoundingClientRect();

        var summaryHeight = getExpandedSummaryHeight(summary);

        // Payment starts after the FULL expanded Order Summary.
        var top = Math.round(
            summaryRect.top - layoutRect.top +
            summaryHeight + 24
        );

        var left = Math.round(
            sidebarRect.left - layoutRect.left
        );

        var width = Math.round(sidebarRect.width);

        payment.classList.add(
            'tasnafi-premium-payment-card'
        );

        payment.style.setProperty(
            'position', 'absolute', 'important'
        );

        payment.style.setProperty(
            'top', top + 'px', 'important'
        );

        payment.style.setProperty(
            'left', left + 'px', 'important'
        );

        payment.style.setProperty(
            'right', 'auto', 'important'
        );

        payment.style.setProperty(
            'bottom', 'auto', 'important'
        );

        payment.style.setProperty(
            'width', width + 'px', 'important'
        );

        payment.style.setProperty(
            'max-width', width + 'px', 'important'
        );

        payment.style.setProperty(
            'z-index', '4', 'important'
        );

        payment.style.setProperty(
            'margin', '0', 'important'
        );

        payment.style.setProperty(
            'box-sizing', 'border-box', 'important'
        );

        payment.style.removeProperty('transform');
    }

    function apply() {
        scheduled = false;

        if (applying) return;

        var parts = getParts();
        if (!parts) return;

        applying = true;

        try {
            hideDuplicateSummary(parts.main);

            var summary = getSummary(parts);
            var payment = findPayment(parts.main);

            if (!summary) return;

            forceSummaryOpen(summary);

            if (payment) {
                positionPayment(parts, payment, summary);
            }
        } finally {
            applying = false;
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

    function attachObservers() {
        var parts = getParts();
        if (!parts) return;

        var summary = getSummary(parts);
        if (!summary) return;

        if (resizeObserver) {
            resizeObserver.disconnect();
        }

        if (window.ResizeObserver) {
            resizeObserver = new ResizeObserver(scheduleApply);

            resizeObserver.observe(parts.layout);
            resizeObserver.observe(parts.sidebar);
            resizeObserver.observe(summary);

            summary.querySelectorAll(
                '.wc-block-components-order-summary__content, ' +
                '.wc-block-components-order-summary__items'
            ).forEach(function (panel) {
                resizeObserver.observe(panel);
            });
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

    // Prevent the Order Summary from being collapsed.
    document.addEventListener('click', function (event) {
        var target = event.target;

        if (!target || !target.closest) return;

        var toggle = target.closest(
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

    function initialize() {
        attachObservers();

        [250, 600, 1100, 1800, 2800].forEach(function (delay) {
            window.setTimeout(attachObservers, delay);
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
