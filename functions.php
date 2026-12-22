<?php
/**
 * TASNAFI Theme Bootstrap
 * Keep this file limited to loading modular theme files.
 */
if (!defined('ABSPATH')) {
    exit;
}

define('TASNAFI_VERSION', '1.7.1');

$tasnafi_includes = array(
    '/inc/helpers/woocommerce-fallbacks.php',
    '/inc/setup/theme-setup.php',
    '/inc/setup/customizer.php',
    '/inc/setup/homepage-cms.php',
    '/inc/setup/country-homepages.php',
    '/inc/setup/enqueue.php',
    '/inc/cms/dashboard-cms.php',
    '/inc/pages/core-pages.php',
    '/inc/woocommerce/cart-functions.php',
    '/inc/woocommerce/cart-checkout.php',
    '/inc/woocommerce/product-layout.php',
    '/inc/woocommerce/product-hooks.php',
    '/inc/woocommerce/shop-experience.php',
    '/inc/woocommerce/product-presentation.php',
    '/inc/helpers/template-functions.php',
    '/inc/helpers/brand-icons.php',
    '/inc/wishlist/wishlist-functions.php',
    '/inc/wishlist/wishlist-ajax.php',
    '/inc/wishlist/wishlist-shortcode.php',
    '/inc/wishlist/wishlist-hooks.php',
);

foreach ($tasnafi_includes as $tasnafi_file) {
    $tasnafi_path = get_template_directory() . $tasnafi_file;
    if (is_readable($tasnafi_path)) {
        require_once $tasnafi_path;
    } else {
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('TASNAFI: Missing theme include: ' . $tasnafi_file);
        }
    }
}
