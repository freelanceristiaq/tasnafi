<?php
/**
 * WooCommerce template wrapper for TASNAFI.
 *
 * WooCommerce renders product, shop, cart and checkout content through its
 * native hooks. Product-specific integrations are registered in functions.php.
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (function_exists('woocommerce_content')) {
    woocommerce_content();
}

get_footer();
