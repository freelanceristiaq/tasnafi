<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Cart count fragments, shop loop defaults, excerpt length and body classes.
 */

function tasnafi_get_theme_mod_text($key, $fallback) {
    return get_theme_mod($key, $fallback);
}

function tasnafi_cart_count() {
    if (!function_exists('WC') || !WC()->cart) return 0;
    return WC()->cart->get_cart_contents_count();
}

function tasnafi_cart_fragments($fragments) {
    ob_start(); ?>
    <span class="cart-count"><?php echo esc_html(tasnafi_cart_count()); ?></span>
    <?php
    $fragments['.cart-count'] = ob_get_clean();
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'tasnafi_cart_fragments');

function tasnafi_product_loop_columns() { return 4; }
add_filter('loop_shop_columns', 'tasnafi_product_loop_columns');

function tasnafi_products_per_page() { return 12; }
add_filter('loop_shop_per_page', 'tasnafi_products_per_page', 20);

function tasnafi_excerpt_length($length) { return 22; }
add_filter('excerpt_length', 'tasnafi_excerpt_length', 999);

function tasnafi_body_classes($classes) {
    if (function_exists('is_woocommerce') && (is_woocommerce() || is_cart() || is_checkout() || is_account_page())) $classes[] = 'tasnafi-commerce';
    return $classes;
}
add_filter('body_class', 'tasnafi_body_classes');
