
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

    'ajaxUrl' => admin_url('admin-ajax.php'),
'miniCartNonce' => wp_create_nonce('tasnafi_mini_cart_nonce'),
}
add_action('wp_enqueue_scripts', 'tasnafi_assets');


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


/**
 * TASNAFI Phase 6 — single-product AJAX cart interaction.
 * Uses WooCommerce's own add-to-cart endpoint and cart fragments.
 */
function tasnafi_product_experience_assets() {
    if (!function_exists('is_product') || !is_product()) {
        return;
    }

    $css_path = get_template_directory() . '/assets/css/product-experience.css';
    if (file_exists($css_path)) {
        wp_enqueue_style(
            'tasnafi-product-experience',
            get_template_directory_uri() . '/assets/css/product-experience.css',
            array('tasnafi-main'),
            filemtime($css_path)
        );
    }

    $file_path = get_template_directory() . '/assets/js/product-experience.js';
    if (!file_exists($file_path)) {
        return;
    }

    wp_enqueue_script(
        'tasnafi-product-experience',
        get_template_directory_uri() . '/assets/js/product-experience.js',
        array('jquery', 'wc-add-to-cart', 'wc-add-to-cart-variation'),
        filemtime($file_path),
        true
    );
}
add_action('wp_enqueue_scripts', 'tasnafi_product_experience_assets', 40);
