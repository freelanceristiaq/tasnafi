<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * WooCommerce product rating and specification tab hooks.
 *
 * Wishlist button functions are loaded separately from:
 * inc/wishlist/wishlist-hooks.php
 */

if (!function_exists('tasnafi_product_rating_summary')) {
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
}

remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
add_action('woocommerce_single_product_summary', 'tasnafi_product_rating_summary', 6);

if (!function_exists('tasnafi_product_tab_labels')) {
    function tasnafi_product_tab_labels($tabs) {
        if (isset($tabs['additional_information'])) {
            $tabs['additional_information']['title'] = __('Specifications', 'tasnafi');
        }

        return $tabs;
    }
}

add_filter('woocommerce_product_tabs', 'tasnafi_product_tab_labels', 30);
