/* =========================================================
   TASNAFI — CHECKOUT MOBILE FIX (paste at the VERY END of cart-checkout.css)
   Mobile / tablet (<900px): Form -> Order Summary -> Place Order
   Pure CSS. No WooCommerce node is moved; button keeps working.
========================================================= */

/* Toggle lock (replaces the script-injected CSS) */
body.woocommerce-checkout .tasnafi-summary-toggle {
    pointer-events: none !important;
    cursor: default !important;
}
body.woocommerce-checkout .tasnafi-summary-toggle svg {
    display: none !important;
}

@media (max-width: 899px) {

    /* One flex column; wrappers dissolve so the form steps, the
       sidebar and the Place Order block become siblings. */
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-sidebar-layout {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 0 !important;
        row-gap: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        position: static !important;
        min-height: 0 !important;
        overflow: visible !important;
    }

    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-sidebar-layout > .wc-block-components-main,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-sidebar-layout > .wc-block-checkout__main,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-sidebar-layout > .wc-block-checkout__main form,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-sidebar-layout > .wc-block-components-main form {
        display: contents !important;
    }

    /* Order Summary (sidebar) = after the form steps */
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-sidebar-layout > .wc-block-components-sidebar,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-sidebar-layout > .wc-block-checkout__sidebar {
        order: 1 !important;
        position: static !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        height: auto !important;
        margin: 24px 0 0 !important;
        padding: 18px !important;
        box-sizing: border-box !important;
        border: 1px solid #E7E9ED !important;
        border-radius: 16px !important;
        background: #fff !important;
        box-shadow: 0 10px 30px rgba(11, 19, 32, .055) !important;
        overflow: visible !important;
    }

    /* Place Order block = after the Order Summary */
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wp-block-woocommerce-checkout-actions-block {
        order: 2 !important;
        position: static !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 24px 0 0 !important;
        padding: 0 !important;
        box-sizing: border-box !important;
        transform: none !important;
    }

    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wp-block-woocommerce-checkout-actions-block .wc-block-components-checkout-place-order-button,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wp-block-woocommerce-checkout-actions-block .wc-block-checkout__actions_row {
        width: 100% !important;
        max-width: 100% !important;
    }

    /* Full-width form fields and payment box */
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-checkout-step,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-text-input,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-select,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-combobox,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-address-form__country,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-radio-control,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-payment-methods {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }

    /* Summary content must not be clipped */
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-sidebar .wc-block-components-order-summary,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-sidebar .wc-block-components-order-summary__content,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-sidebar .wc-block-components-totals-wrapper {
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        overflow: visible !important;
    }
}

@media (max-width: 600px) {
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-sidebar-layout > .wc-block-components-sidebar,
    body.woocommerce-checkout .wp-block-woocommerce-checkout .wc-block-checkout .wc-block-components-sidebar-layout > .wc-block-checkout__sidebar {
        padding: 16px !important;
    }
}
