
<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Theme supports, navigation, widget areas, WooCommerce wrappers and breadcrumb placement.
 */

function tasnafi_setup() {
    load_theme_textdomain('tasnafi', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    add_theme_support('align-wide');
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'tasnafi'),
        'footer'  => __('Footer Menu', 'tasnafi'),
    ));
}
add_action('after_setup_theme', 'tasnafi_setup');

function tasnafi_widgets_init() {
    register_sidebar(array(
        'name' => __('Shop Sidebar', 'tasnafi'),
        'id' => 'shop-sidebar',
        'description' => __('Widgets displayed beside shop and product category listings.', 'tasnafi'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
    register_sidebar(array(
        'name' => __('Footer Newsletter / Widgets', 'tasnafi'),
        'id' => 'footer-widgets',
        'description' => __('Optional newsletter form or other footer widgets.', 'tasnafi'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'tasnafi_widgets_init');

function tasnafi_woocommerce_wrapper_before() {
    echo '<main id="primary" class="site-main commerce-main"><div class="container">';
}
function tasnafi_woocommerce_wrapper_after() {
    echo '</div></main>';
}
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);
add_action('woocommerce_before_main_content', 'tasnafi_woocommerce_wrapper_before', 10);
add_action('woocommerce_after_main_content', 'tasnafi_woocommerce_wrapper_after', 10);

function tasnafi_woocommerce_breadcrumbs() {
    if (function_exists('woocommerce_breadcrumb')) woocommerce_breadcrumb();
}


/* TASNAFI — Product breadcrumb below header */

remove_action(
    'woocommerce_before_main_content',
    'woocommerce_breadcrumb',
    20
);

remove_action(
    'woocommerce_before_main_content',
    'tasnafi_woocommerce_breadcrumbs',
    20
);

add_action(
    'woocommerce_before_single_product',
    'tasnafi_woocommerce_breadcrumbs',
    5
);
