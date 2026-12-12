<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Theme styles/scripts and product variation swatch assets.
 */

function tasnafi_assets() {
    wp_enqueue_style('tasnafi-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Nunito:wght@400;500;600;700;800;900&display=swap', array(), null);
    wp_enqueue_style('tasnafi-style', get_stylesheet_uri(), array(), TASNAFI_VERSION);
    $tasnafi_main_css = get_template_directory() . '/assets/css/main.css';
    $tasnafi_main_css_version = file_exists($tasnafi_main_css) ? (string) filemtime($tasnafi_main_css) : TASNAFI_VERSION;
    wp_enqueue_style('tasnafi-main', get_template_directory_uri() . '/assets/css/main.css', array('tasnafi-style'), $tasnafi_main_css_version);
    $tasnafi_main_js = get_template_directory() . '/assets/js/main.js';
    $tasnafi_main_js_version = file_exists($tasnafi_main_js) ? (string) filemtime($tasnafi_main_js) : TASNAFI_VERSION;

    wp_enqueue_script(
        'tasnafi-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array('jquery'),
        $tasnafi_main_js_version,
        true
    );

    // The mini-cart AJAX script requires both values. Without them, its
    // request is sent to an undefined URL and the drawer remains empty.
    wp_localize_script('tasnafi-main', 'tasnafiData', array(
        'cartUrl'       => function_exists('wc_get_cart_url') ? wc_get_cart_url() : '#',
        'ajaxUrl'       => admin_url('admin-ajax.php'),
        'miniCartNonce' => wp_create_nonce('tasnafi_mini_cart_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'tasnafi_assets');

/** Reference-led homepage stylesheet; loaded only on the front page. */
function tasnafi_homepage_reference_assets() {
    if (!is_front_page()) {
        return;
    }
    $file_path = get_template_directory() . '/assets/css/homepage-reference.css';
    if (file_exists($file_path)) {
        wp_enqueue_style(
            'tasnafi-homepage-reference',
            get_template_directory_uri() . '/assets/css/homepage-reference.css',
            array('tasnafi-main'),
            (string) filemtime($file_path)
        );
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_homepage_reference_assets', 20);

/** Scroll reveal, stagger and gentle hero parallax for the reference homepage. */
function tasnafi_homepage_scroll_effects() {
    if (!is_front_page()) {
        return;
    }

    $file_path = get_template_directory() . '/assets/js/homepage-scroll-effects.js';
    if (file_exists($file_path)) {
        wp_enqueue_script(
            'tasnafi-homepage-scroll-effects',
            get_template_directory_uri() . '/assets/js/homepage-scroll-effects.js',
            array(),
            (string) filemtime($file_path),
            false
        );
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_homepage_scroll_effects', 25);



/** Checkout-only layout enhancement; keeps the native WooCommerce submit flow. */
function tasnafi_checkout_layout_assets() {
    if (!function_exists('is_checkout') || !is_checkout() || is_order_received_page()) {
        return;
    }

    $file_path = get_template_directory() . '/assets/js/checkout-layout.js';
    $file_uri  = get_template_directory_uri() . '/assets/js/checkout-layout.js';

    if (file_exists($file_path)) {
        wp_enqueue_script(
            'tasnafi-checkout-layout',
            $file_uri,
            array(),
            (string) filemtime($file_path),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_checkout_layout_assets', 40);

function tasnafi_variation_swatches_assets() {

    if (!is_product()) {
        return;
    }

    $file_path = get_template_directory() . '/assets/js/variation-swatches.js';
    $file_uri  = get_template_directory_uri() . '/assets/js/variation-swatches.js';

    if (file_exists($file_path)) {
        wp_enqueue_script(
            'tasnafi-variation-swatches',
            $file_uri,
            array('jquery', 'wc-add-to-cart-variation'),
            filemtime($file_path),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_variation_swatches_assets', 30);
