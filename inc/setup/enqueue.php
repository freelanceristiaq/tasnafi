<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Prioritize the homepage hero image so it is requested before the browser
 * discovers the image element during HTML parsing. This is limited to the
 * homepage and TASNAFI country-home routes.
 */
function tasnafi_preload_home_hero_image() {
    $is_country_home = function_exists('tasnafi_country_current') && (bool) tasnafi_country_current();
    if (!is_front_page() && !$is_country_home) {
        return;
    }

    if (!function_exists('tasnafi_cms_options')) {
        return;
    }

    $cms = tasnafi_cms_options();
    $hero_id = !empty($cms['hero_image_id']) ? absint($cms['hero_image_id']) : absint(get_theme_mod('tasnafi_hero_image_id', 0));
    $hero_url = $hero_id ? wp_get_attachment_image_url($hero_id, 'full') : get_theme_mod('tasnafi_hero_image', '');

    if (!$hero_url) {
        $hero_url = get_template_directory_uri() . '/assets/images/tasnafi-home-hero.png';
    }

    if ($hero_url) {
        printf(
            '<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n",
            esc_url($hero_url)
        );
    }
}
add_action('wp_head', 'tasnafi_preload_home_hero_image', 1);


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

/**
 * Cache-busting version for a theme file: its modification time, or the theme
 * version when the file cannot be read.
 */
function tasnafi_asset_ver($relative_path) {
    $path = get_template_directory() . $relative_path;
    return file_exists($path) ? (string) filemtime($path) : TASNAFI_VERSION;
}

/**
 * Cart and checkout assets - the single place these are registered and loaded.
 *
 * - cart-checkout.css : cart, checkout and order-received pages
 * - cart-checkout.js  : cart page only (quantity +/- buttons; delegated events,
 *                       so it keeps working after WooCommerce refreshes the cart via AJAX)
 * - checkout-layout.js: checkout page only, not the order-received page
 *
 * Native WooCommerce cart, checkout and AJAX scripts are never replaced.
 */
function tasnafi_cart_checkout_assets() {
    if (!function_exists('is_cart') || !function_exists('is_checkout')) {
        return;
    }
    $is_cart     = is_cart();
    $is_checkout = is_checkout();
    if (!$is_cart && !$is_checkout) {
        return;
    }

    $uri = get_template_directory_uri();
    $dir = get_template_directory();

    if (file_exists($dir . '/assets/css/cart-checkout.css')) {
        wp_register_style('tasnafi-cart-checkout', $uri . '/assets/css/cart-checkout.css', array('tasnafi-main'), tasnafi_asset_ver('/assets/css/cart-checkout.css'));
        wp_enqueue_style('tasnafi-cart-checkout');
    }

    if ($is_cart && file_exists($dir . '/assets/js/cart-checkout.js')) {
        wp_register_script('tasnafi-cart-checkout', $uri . '/assets/js/cart-checkout.js', array('jquery'), tasnafi_asset_ver('/assets/js/cart-checkout.js'), true);
        wp_enqueue_script('tasnafi-cart-checkout');
    }

    if ($is_checkout && !is_order_received_page() && file_exists($dir . '/assets/js/checkout-layout.js')) {
        wp_register_script('tasnafi-checkout-layout', $uri . '/assets/js/checkout-layout.js', array(), tasnafi_asset_ver('/assets/js/checkout-layout.js'), true);
        wp_enqueue_script('tasnafi-checkout-layout');
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_cart_checkout_assets', 40);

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


/**
 * Pages that use the dashboard-managed editorial layout (Our Story, FAQ, Contact),
 * matched by slug or by assigned page template.
 */
function tasnafi_is_core_content_page() {
    if (!is_page()) {
        return false;
    }
    return is_page(array('our-story', 'our-success-story', 'faq', 'contact'))
        || is_page_template(array('page-our-story.php', 'page-faq.php', 'page-contact.php', 'page-templates/page-faq.php', 'page-templates/page-contact.php'));
}

/** Policy pages: Shipping Information, Returns & Refunds, Privacy Policy, Terms & Conditions. */
function tasnafi_is_policy_page() {
    if (!is_page()) {
        return false;
    }
    return is_page(array('shipping-information', 'returns-refunds', 'privacy-policy', 'terms-and-conditions'))
        || is_page_template('page-policy.php');
}

/** Dashboard-managed Our Story, FAQ and Contact page presentation. */
function tasnafi_dashboard_cms_assets() {
    if (!tasnafi_is_core_content_page()) {
        return;
    }
    if (file_exists(get_template_directory() . '/assets/css/dashboard-cms.css')) {
        wp_enqueue_style('tasnafi-dashboard-cms', get_template_directory_uri() . '/assets/css/dashboard-cms.css', array('tasnafi-main'), tasnafi_asset_ver('/assets/css/dashboard-cms.css'));
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_dashboard_cms_assets', 70);

/** Our Story and FAQ editorial styling. */
function tasnafi_content_pages_assets() {
    if (!is_page(array('our-story', 'our-success-story', 'faq')) && !is_page_template(array('page-faq.php', 'page-templates/page-faq.php'))) {
        return;
    }
    if (file_exists(get_template_directory() . '/assets/css/content-pages.css')) {
        wp_enqueue_style('tasnafi-content-pages', get_template_directory_uri() . '/assets/css/content-pages.css', array('tasnafi-main'), tasnafi_asset_ver('/assets/css/content-pages.css'));
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_content_pages_assets', 30);

/**
 * Policy pages CSS. Depends on tasnafi-main so it always prints after the
 * core theme styles, and is versioned by file modification time.
 */
function tasnafi_policy_pages_assets() {
    if (!tasnafi_is_policy_page()) {
        return;
    }
    if (file_exists(get_template_directory() . '/assets/css/policy-pages.css')) {
        wp_enqueue_style('tasnafi-policy-pages', get_template_directory_uri() . '/assets/css/policy-pages.css', array('tasnafi-main'), tasnafi_asset_ver('/assets/css/policy-pages.css'));
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_policy_pages_assets', 30);

/** Connect early to the Google Fonts hosts the theme already uses (no visual change, faster first paint). */
function tasnafi_resource_hints($urls, $relation_type) {
    if ('preconnect' === $relation_type) {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = array('href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous');
    }
    return $urls;
}
add_filter('wp_resource_hints', 'tasnafi_resource_hints', 10, 2);
