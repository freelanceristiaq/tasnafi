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

    // Shop archive presentation and filter drawer assets.
    // These files already contain the premium shop UI; they must load on
    // WooCommerce archives for the category chips and filter panel to render.
    if (function_exists('is_shop') && (is_shop() || is_product_taxonomy())) {
        $tasnafi_shop_css = get_template_directory() . '/assets/css/shop-experience.css';
        if (file_exists($tasnafi_shop_css)) {
            wp_enqueue_style(
                'tasnafi-shop-experience',
                get_template_directory_uri() . '/assets/css/shop-experience.css',
                array('tasnafi-main'),
                (string) filemtime($tasnafi_shop_css)
            );
        }

        $tasnafi_shop_js = get_template_directory() . '/assets/js/shop-experience.js';
        if (file_exists($tasnafi_shop_js)) {
            wp_enqueue_script(
                'tasnafi-shop-experience',
                get_template_directory_uri() . '/assets/js/shop-experience.js',
                array(),
                (string) filemtime($tasnafi_shop_js),
                true
            );
        }
    }
    // Product detail enhancements; keep native WooCommerce variation handling.
    if (function_exists('is_product') && is_product()) {
        $tasnafi_product_css = get_template_directory() . '/product-experience.css';
        if (file_exists($tasnafi_product_css)) {
            wp_enqueue_style(
                'tasnafi-product-experience',
                get_template_directory_uri() . '/product-experience.css',
                array('tasnafi-main'),
                (string) filemtime($tasnafi_product_css)
            );
        }
        $tasnafi_product_js = get_template_directory() . '/product-experience.js';
        if (file_exists($tasnafi_product_js)) {
            wp_enqueue_script(
                'tasnafi-product-experience',
                get_template_directory_uri() . '/product-experience.js',
                array('jquery', 'wc-add-to-cart-variation'),
                (string) filemtime($tasnafi_product_js),
                true
            );
        }
    }

    // Cart and checkout presentation assets.
    if (function_exists('is_cart') && (is_cart() || is_checkout())) {
        $tasnafi_cart_css = get_template_directory() . '/assets/css/cart-checkout.css';
        if (file_exists($tasnafi_cart_css)) {
            wp_enqueue_style(
                'tasnafi-cart-checkout',
                get_template_directory_uri() . '/assets/css/cart-checkout.css',
                array('tasnafi-main'),
                (string) filemtime($tasnafi_cart_css)
            );
        }
        $tasnafi_cart_js = get_template_directory() . '/assets/js/cart-checkout.js';
        if (file_exists($tasnafi_cart_js)) {
            wp_enqueue_script(
                'tasnafi-cart-checkout',
                get_template_directory_uri() . '/assets/js/cart-checkout.js',
                array('jquery'),
                (string) filemtime($tasnafi_cart_js),
                true
            );
        }
    }

    // Reference redesign styles must load on the global homepage AND
    // TASNAFI's custom country homepage routes (/us/, /uk/, /ca/, /au/).
    // Country routes render front-page.php via template_include, but are not
    // necessarily is_front_page() in WordPress' main query.
    $tasnafi_is_country_home = function_exists('tasnafi_country_current') && (bool) tasnafi_country_current();
    if (is_front_page() || $tasnafi_is_country_home) {
        $tasnafi_home_css = get_template_directory() . '/assets/css/homepage-reference.css';
        if (file_exists($tasnafi_home_css)) {
            wp_enqueue_style('tasnafi-homepage-reference', get_template_directory_uri() . '/assets/css/homepage-reference.css', array('tasnafi-main'), (string) filemtime($tasnafi_home_css));
        }
        $tasnafi_social_js = get_template_directory() . '/assets/js/social-gallery.js';
        if (file_exists($tasnafi_social_js)) {
            wp_enqueue_script('tasnafi-social-gallery', get_template_directory_uri() . '/assets/js/social-gallery.js', array(), (string) filemtime($tasnafi_social_js), true);
        }
    }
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

/**
 * Variation swatches are implemented in assets/js/main.js.
 * WooCommerce's native variation form script remains the source of truth.
 * Do not enqueue the non-existent assets/js/variation-swatches.js file.
 */
function tasnafi_product_variation_dependencies() {
    if (function_exists('is_product') && is_product()) {
        wp_enqueue_script('wc-add-to-cart-variation');
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_product_variation_dependencies', 30);


/**
 * TASNAFI sticky header, mobile bottom navigation and back-to-top assets.
 * Loaded site-wide without changing WooCommerce page templates or interactions.
 */
function tasnafi_navigation_ui_assets() {
    $css_path = get_template_directory() . '/assets/css/navigation-ui.css';
    if (file_exists($css_path)) {
        wp_enqueue_style(
            'tasnafi-navigation-ui',
            get_template_directory_uri() . '/assets/css/navigation-ui.css',
            array('tasnafi-main'),
            (string) filemtime($css_path)
        );
    }

    $js_path = get_template_directory() . '/assets/js/navigation-ui.js';
    if (file_exists($js_path)) {
        wp_enqueue_script(
            'tasnafi-navigation-ui',
            get_template_directory_uri() . '/assets/js/navigation-ui.js',
            array(),
            (string) filemtime($js_path),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_navigation_ui_assets', 60);


/** Dashboard-managed Our Story, FAQ and Contact page presentation. */
function tasnafi_dashboard_cms_assets() {
    if (!is_page()) { return; }
    $path = get_template_directory() . '/assets/css/dashboard-cms.css';
    if (file_exists($path)) {
        wp_enqueue_style('tasnafi-dashboard-cms', get_template_directory_uri() . '/assets/css/dashboard-cms.css', array('tasnafi-main'), (string) filemtime($path));
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_dashboard_cms_assets', 70);



/**
 * TASNAFI Content Pages CSS
 * Our Story and FAQ pages
 */
function tasnafi_content_pages_assets() {

    if (is_page(array(
        'our-story',
        'our-success-story',
        'faq'
    ))) {

        $css_path = get_template_directory() . '/assets/css/content-pages.css';

        if (file_exists($css_path)) {

            wp_enqueue_style(
                'tasnafi-content-pages',
                get_template_directory_uri() . '/assets/css/content-pages.css',
                array('tasnafi-main'),
                filemtime($css_path)
            );

        }
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_content_pages_assets', 30);



/* =========================================================
 * TASNAFI POLICY PAGES — CSS ENQUEUE
 * Shipping Information, Returns & Refunds,
 * Privacy Policy, Terms & Conditions
 * ========================================================= */

function tasnafi_policy_pages_assets() {

    if ( ! is_page( array(
        'shipping-information',
        'returns-refunds',
        'privacy-policy',
        'terms-and-conditions'
    ) ) ) {
        return;
    }

    $css_file = get_template_directory() . '/assets/css/policy-pages.css';
    $css_url  = get_template_directory_uri() . '/assets/css/policy-pages.css';

    if ( file_exists( $css_file ) ) {

        wp_enqueue_style(
            'tasnafi-policy-pages',
            $css_url,
            array(),
            filemtime( $css_file )
        );

    }
}

add_action( 'wp_enqueue_scripts', 'tasnafi_policy_pages_assets', 30 );
