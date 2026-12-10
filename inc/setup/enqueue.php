
<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * TASNAFI Theme Assets
 */

function tasnafi_assets() {

    // Google Fonts
    wp_enqueue_style(
        'tasnafi-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Nunito:wght@400;500;600;700;800;900&display=swap',
        array(),
        null
    );

    // Theme stylesheet
    wp_enqueue_style(
        'tasnafi-style',
        get_stylesheet_uri(),
        array(),
        TASNAFI_VERSION
    );

    // Main CSS
    $main_css = get_template_directory() . '/assets/css/main.css';

    wp_enqueue_style(
        'tasnafi-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array('tasnafi-style'),
        file_exists($main_css) ? filemtime($main_css) : TASNAFI_VERSION
    );

    // Product Cards CSS
    $cards_path = get_template_directory() . '/assets/css/product-cards.css';

    if (file_exists($cards_path)) {
        wp_enqueue_style(
            'tasnafi-product-cards',
            get_template_directory_uri() . '/assets/css/product-cards.css',
            array('tasnafi-main'),
            filemtime($cards_path)
        );
    }

    // Main JavaScript
    $main_js = get_template_directory() . '/assets/js/main.js';

    wp_enqueue_script(
        'tasnafi-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array('jquery'),
        file_exists($main_js) ? filemtime($main_js) : TASNAFI_VERSION,
        true
    );

    // Global JavaScript configuration
    wp_localize_script(
        'tasnafi-main',
        'tasnafiData',
        array(
            'cartUrl' => function_exists('wc_get_cart_url')
                ? wc_get_cart_url()
                : '#',

            'ajaxUrl' => admin_url('admin-ajax.php'),

            'miniCartNonce' => wp_create_nonce(
                'tasnafi_mini_cart_nonce'
            )
        )
    );
}
add_action('wp_enqueue_scripts', 'tasnafi_assets');


/**
 * Shop Experience CSS & JS
 */
function tasnafi_shop_experience_assets() {

    if (
        !function_exists('is_shop') ||
        !(is_shop() || is_product_taxonomy())
    ) {
        return;
    }

    $css_path = get_template_directory() . '/assets/css/shop-experience.css';
    $js_path  = get_template_directory() . '/assets/js/shop-experience.js';

    if (file_exists($css_path)) {
        wp_enqueue_style(
            'tasnafi-shop-experience',
            get_template_directory_uri() . '/assets/css/shop-experience.css',
            array('tasnafi-main'),
            filemtime($css_path)
        );
    }

    if (file_exists($js_path)) {
        wp_enqueue_script(
            'tasnafi-shop-experience',
            get_template_directory_uri() . '/assets/js/shop-experience.js',
            array('jquery'),
            filemtime($js_path),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_shop_experience_assets', 40);


/**
 * Product Variation Swatches
 */
function tasnafi_variation_swatches_assets() {

    if (!is_product()) {
        return;
    }

    $file_path = get_template_directory() . '/assets/js/variation-swatches.js';

    if (file_exists($file_path)) {
        wp_enqueue_script(
            'tasnafi-variation-swatches',
            get_template_directory_uri() . '/assets/js/variation-swatches.js',
            array('jquery', 'wc-add-to-cart-variation'),
            filemtime($file_path),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_variation_swatches_assets', 30);
