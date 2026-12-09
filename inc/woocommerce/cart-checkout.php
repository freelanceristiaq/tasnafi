<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * TASNAFI Phase 3: Classic WooCommerce Cart & Checkout enhancements.
 * Keeps WooCommerce cart calculations, payment gateways and checkout processing native.
 */

function tasnafi_cart_quantity_minus_button() {
    if (!function_exists('is_cart') || !is_cart()) {
        return;
    }

    echo '<button type="button" class="tasnafi-qty-button tasnafi-qty-minus" aria-label="' . esc_attr__('Decrease quantity', 'tasnafi') . '">−</button>';
}
add_action('woocommerce_before_quantity_input_field', 'tasnafi_cart_quantity_minus_button', 5);

function tasnafi_cart_quantity_plus_button() {
    if (!function_exists('is_cart') || !is_cart()) {
        return;
    }

    echo '<button type="button" class="tasnafi-qty-button tasnafi-qty-plus" aria-label="' . esc_attr__('Increase quantity', 'tasnafi') . '">+</button>';
}
add_action('woocommerce_after_quantity_input_field', 'tasnafi_cart_quantity_plus_button', 50);

/**
 * A small reassurance note before the payment methods.
 * Actual payment methods and processing remain controlled by the active gateway.
 */
function tasnafi_checkout_reassurance() {
    echo '<div class="tasnafi-checkout-reassurance">';
    echo '<span class="tasnafi-checkout-reassurance-icon" aria-hidden="true">✓</span>';
    echo '<div><strong>' . esc_html__('You’re almost there!', 'tasnafi') . '</strong>';
    echo '<p>' . esc_html__('Review your order details and selected payment method before placing your order.', 'tasnafi') . '</p></div>';
    echo '</div>';
}
add_action('woocommerce_review_order_before_payment', 'tasnafi_checkout_reassurance', 5);

/**
 * Load Phase 3 assets only on the cart and checkout pages.
 */
function tasnafi_cart_checkout_assets() {
    if (!function_exists('is_cart') || (!is_cart() && !is_checkout())) {
        return;
    }

    $css_path = get_template_directory() . '/assets/css/cart-checkout.css';
    $js_path  = get_template_directory() . '/assets/js/cart-checkout.js';

    if (file_exists($css_path)) {
        wp_enqueue_style(
            'tasnafi-cart-checkout',
            get_template_directory_uri() . '/assets/css/cart-checkout.css',
            array('tasnafi-main'),
            filemtime($css_path)
        );
    }

    if (is_cart() && file_exists($js_path)) {
        wp_enqueue_script(
            'tasnafi-cart-checkout',
            get_template_directory_uri() . '/assets/js/cart-checkout.js',
            array('jquery'),
            filemtime($js_path),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_cart_checkout_assets', 50);
