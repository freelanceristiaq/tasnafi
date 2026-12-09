<?php
if (!defined('ABSPATH')) { exit; }

/**
 * WooCommerce product rating, wishlist button and specification tab hooks.
 */

function tasnafi_product_rating_summary() {
    global $product;

    if (!$product instanceof WC_Product || !wc_review_ratings_enabled()) {
        return;
    }

    $review_count = (int) $product->get_review_count();
    $average      = (float) $product->get_average_rating();

    if ($review_count < 1 || $average <= 0) {
        return;
    }

    echo '<div class="tasnafi-rating-summary">';
    echo wc_get_rating_html($average, $review_count);
    echo '<span class="tasnafi-rating-value">' . esc_html(number_format_i18n($average, 1)) . '</span>';
    echo '<a class="tasnafi-rating-count" href="#reviews">';
    echo esc_html(sprintf(_n('%s review', '%s reviews', $review_count, 'tasnafi'), number_format_i18n($review_count)));
    echo '</a>';
    echo '</div>';
}
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
add_action('woocommerce_single_product_summary', 'tasnafi_product_rating_summary', 6);

/* Add a lightweight browser-based wishlist control beside Add to Cart.
   This is a convenience toggle only; it does not claim account syncing. */
function tasnafi_product_wishlist_button() {
    global $product;

    if (!$product instanceof WC_Product) {
        return;
    }

    echo '<button type="button" class="tasnafi-wishlist-button" data-product-id="' . esc_attr($product->get_id()) . '" aria-pressed="false" aria-label="' . esc_attr__('Add to wishlist', 'tasnafi') . '">';
    echo '<span aria-hidden="true">♡</span><span class="tasnafi-wishlist-label">' . esc_html__('Save', 'tasnafi') . '</span>';
    echo '</button>';
}
add_action('woocommerce_after_add_to_cart_button', 'tasnafi_product_wishlist_button', 20);

/* Give the native WooCommerce Additional information tab a clearer label.
   Product attributes such as Color, Size, Material and Dimensions remain native. */
function tasnafi_product_tab_labels($tabs) {
    if (isset($tabs['additional_information'])) {
        $tabs['additional_information']['title'] = __('Specifications', 'tasnafi');
    }
    return $tabs;
}
add_filter('woocommerce_product_tabs', 'tasnafi_product_tab_labels', 30);


<?php
if (!defined('ABSPATH')) { exit; }

/**
 * WooCommerce product rating, wishlist button and specification tab hooks.
 */

function tasnafi_product_rating_summary() {
    global $product;

    if (!$product instanceof WC_Product || !wc_review_ratings_enabled()) {
        return;
    }

    $review_count = (int) $product->get_review_count();
    $average      = (float) $product->get_average_rating();

    if ($review_count < 1 || $average <= 0) {
        return;
    }

    echo '<div class="tasnafi-rating-summary">';
    echo wc_get_rating_html($average, $review_count);
    echo '<span class="tasnafi-rating-value">' . esc_html(number_format_i18n($average, 1)) . '</span>';
    echo '<a class="tasnafi-rating-count" href="#reviews">';
    echo esc_html(sprintf(_n('%s review', '%s reviews', $review_count, 'tasnafi'), number_format_i18n($review_count)));
    echo '</a>';
    echo '</div>';
}
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
add_action('woocommerce_single_product_summary', 'tasnafi_product_rating_summary', 6);

/* Give the native WooCommerce Additional information tab a clearer label.
   Product attributes such as Color, Size, Material and Dimensions remain native. */
function tasnafi_product_tab_labels($tabs) {
    if (isset($tabs['additional_information'])) {
        $tabs['additional_information']['title'] = __('Specifications', 'tasnafi');
    }
    return $tabs;
}
add_filter('woocommerce_product_tabs', 'tasnafi_product_tab_labels', 30);
