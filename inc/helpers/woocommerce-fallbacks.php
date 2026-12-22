<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Safe fallbacks for WooCommerce conditional tags.
 *
 * Lets the theme load without a fatal error when WooCommerce is inactive
 * (staging, maintenance, plugin conflict). When WooCommerce is active its own
 * functions already exist, so none of these are ever defined.
 */
if (!function_exists('is_woocommerce')) {
    function is_woocommerce() { return false; }
}
if (!function_exists('is_shop')) {
    function is_shop() { return false; }
}
if (!function_exists('is_product')) {
    function is_product() { return false; }
}
if (!function_exists('is_cart')) {
    function is_cart() { return false; }
}
if (!function_exists('is_checkout')) {
    function is_checkout() { return false; }
}
if (!function_exists('is_account_page')) {
    function is_account_page() { return false; }
}
if (!function_exists('is_product_category')) {
    function is_product_category() { return false; }
}
if (!function_exists('is_product_tag')) {
    function is_product_tag() { return false; }
}
if (!function_exists('is_product_taxonomy')) {
    function is_product_taxonomy() { return false; }
}
if (!function_exists('is_order_received_page')) {
    function is_order_received_page() { return false; }
}
if (!function_exists('is_wc_endpoint_url')) {
    function is_wc_endpoint_url() { return false; }
}
