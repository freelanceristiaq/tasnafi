<?php
// WooCommerce archive, cart, checkout, and account content are rendered through WooCommerce hooks.
get_header();
if (function_exists('woocommerce_content')) woocommerce_content();
get_footer();

/* ==========================================
   TASNAFI SINGLE PRODUCT LAYOUT FIX
========================================== */

/**
 * Move related products outside the product
 * summary/tabs area into their own section.
 */
function tasnafi_reposition_related_products() {

    if (!function_exists('is_product') || !is_product()) {
        return;
    }

    remove_action(
        'woocommerce_after_single_product_summary',
        'woocommerce_output_related_products',
        20
    );

    add_action(
        'woocommerce_after_single_product',
        'woocommerce_output_related_products',
        20
    );
}
add_action('wp', 'tasnafi_reposition_related_products');

?>
