<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme styles/scripts and product variation swatch assets.
 */

function tasnafi_assets() {

    wp_enqueue_style(
        'tasnafi-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Nunito:wght@400;500;600;700;800;900&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'tasnafi-style',
        get_stylesheet_uri(),
        array(),
        TASNAFI_VERSION
    );

    wp_enqueue_style(
        'tasnafi-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array('tasnafi-style'),
        TASNAFI_VERSION
    );

    // Shared WooCommerce product-card component.
    // Homepage + Related Products + Upsells.
    $tasnafi_cards_path = get_template_directory() . '/assets/css/product-cards.css';

    if (file_exists($tasnafi_cards_path)) {

        wp_enqueue_style(
            'tasnafi-product-cards',
            get_template_directory_uri() . '/assets/css/product-cards.css',
            array('tasnafi-main'),
            filemtime($tasnafi_cards_path)
        );
    }

    wp_enqueue_script(
        'tasnafi-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array('jquery'),
        TASNAFI_VERSION,
        true
    );

    wp_localize_script(
        'tasnafi-main',
        'tasnafiData',
        array(
            'cartUrl' => function_exists('wc_get_cart_url')
                ? wc_get_cart_url()
                : '#'
        )
    );
}
add_action('wp_enqueue_scripts', 'tasnafi_assets');



/** Shop archive category navigation and responsive filter drawer. */
function tasnafi_shop_experience_assets() {
    if (!function_exists('is_shop') || !(is_shop() || is_product_taxonomy())) return;
    $css_path = get_template_directory() . '/assets/css/shop-experience.css';
    $js_path  = get_template_directory() . '/assets/js/shop-experience.js';
    if (file_exists($css_path)) {
        wp_enqueue_style('tasnafi-shop-experience', get_template_directory_uri() . '/assets/css/shop-experience.css', array('tasnafi-main'), filemtime($css_path));
    }
    if (file_exists($js_path)) {
        wp_enqueue_script('tasnafi-shop-experience', get_template_directory_uri() . '/assets/js/shop-experience.js', array(), filemtime($js_path), true);
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_shop_experience_assets', 40);

/**
 * Product variation swatches assets.
 */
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
