<?php
if (!defined('ABSPATH')) exit;

define('TASNAFI_VERSION', '1.0.0');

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

function tasnafi_assets() {
    wp_enqueue_style('tasnafi-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Nunito:wght@400;500;600;700;800;900&display=swap', array(), null);
    wp_enqueue_style('tasnafi-style', get_stylesheet_uri(), array(), TASNAFI_VERSION);
    wp_enqueue_style('tasnafi-main', get_template_directory_uri() . '/assets/css/main.css', array('tasnafi-style'), TASNAFI_VERSION);
    wp_enqueue_script('tasnafi-main', get_template_directory_uri() . '/assets/js/main.js', array(), TASNAFI_VERSION, true);
    wp_localize_script('tasnafi-main', 'tasnafiData', array('cartUrl' => function_exists('wc_get_cart_url') ? wc_get_cart_url() : '#'));
}
add_action('wp_enqueue_scripts', 'tasnafi_assets');

function tasnafi_customize_register($wp_customize) {
    $wp_customize->add_section('tasnafi_home', array(
        'title' => __('TASNAFI Homepage', 'tasnafi'),
        'priority' => 35,
    ));
    $fields = array(
        'tasnafi_eyebrow' => array('Hero eyebrow', 'A LITTLE LOVE FOR EVERY LITTLE ONE.'),
        'tasnafi_hero_title' => array('Hero title', 'Little moments. Big love.'),
        'tasnafi_hero_text' => array('Hero description', 'Discover thoughtful essentials for the little people who mean everything.'),
        'tasnafi_hero_button' => array('Hero button label', 'Shop the collection'),
        'tasnafi_hero_image' => array('Hero image URL', ''),
        'tasnafi_story_title' => array('Story banner title', 'For the little things that mean everything.'),
        'tasnafi_story_text' => array('Story banner text', 'From first cuddles to everyday adventures, discover thoughtful pieces for every little milestone.'),
        'tasnafi_newsletter_title' => array('Newsletter title', 'Good things for little people.'),
        'tasnafi_newsletter_text' => array('Newsletter text', 'Stay close for new arrivals, thoughtful finds and special offers.'),
    );
    foreach ($fields as $id => $field) {
        $wp_customize->add_setting($id, array('default' => $field[1], 'sanitize_callback' => ($id === 'tasnafi_hero_image' ? 'esc_url_raw' : 'sanitize_text_field')));
        $wp_customize->add_control($id, array('label' => __($field[0], 'tasnafi'), 'section' => 'tasnafi_home', 'type' => 'text'));
    }
    $wp_customize->add_setting('tasnafi_hero_image_id', array('default' => 0, 'sanitize_callback' => 'absint'));
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'tasnafi_hero_image_id', array(
        'label' => __('Hero image (recommended)', 'tasnafi'), 'section' => 'tasnafi_home', 'mime_type' => 'image'
    )));
}
add_action('customize_register', 'tasnafi_customize_register');

function tasnafi_get_theme_mod_text($key, $fallback) {
    return get_theme_mod($key, $fallback);
}

function tasnafi_cart_count() {
    if (!function_exists('WC') || !WC()->cart) return 0;
    return WC()->cart->get_cart_contents_count();
}

function tasnafi_cart_fragments($fragments) {
    ob_start(); ?>
    <span class="cart-count"><?php echo esc_html(tasnafi_cart_count()); ?></span>
    <?php
    $fragments['.cart-count'] = ob_get_clean();
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'tasnafi_cart_fragments');

function tasnafi_product_loop_columns() { return 4; }
add_filter('loop_shop_columns', 'tasnafi_product_loop_columns');

function tasnafi_products_per_page() { return 12; }
add_filter('loop_shop_per_page', 'tasnafi_products_per_page', 20);

function tasnafi_excerpt_length($length) { return 22; }
add_filter('excerpt_length', 'tasnafi_excerpt_length', 999);

function tasnafi_body_classes($classes) {
    if (function_exists('is_woocommerce') && (is_woocommerce() || is_cart() || is_checkout() || is_account_page())) $classes[] = 'tasnafi-commerce';
    return $classes;
}
add_filter('body_class', 'tasnafi_body_classes');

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
add_action('woocommerce_before_main_content', 'tasnafi_woocommerce_breadcrumbs', 20);



/* ==========================================
   TASNAFI PRODUCT INFORMATION PANELS
========================================== */

function tasnafi_product_information_panels() {
    if (!is_product()) {
        return;
    }
    ?>

    <div class="tasnafi-product-info-row">

        <!-- Product Highlights -->
        <section class="tasnafi-product-highlights">

            <div class="tasnafi-highlight-item">
                <span class="tasnafi-highlight-icon">♡</span>
                <div>
                    <strong>Thoughtfully Selected</strong>
                    <p>Little essentials for everyday moments.</p>
                </div>
            </div>

            <div class="tasnafi-highlight-item">
                <span class="tasnafi-highlight-icon">✦</span>
                <div>
                    <strong>Made for Little Moments</strong>
                    <p>Discover products for your little ones.</p>
                </div>
            </div>

            <div class="tasnafi-highlight-item">
                <span class="tasnafi-highlight-icon">↗</span>
                <div>
                    <strong>Worldwide Shopping</strong>
                    <p>Shipping options shown at checkout.</p>
                </div>
            </div>

        </section>

        <!-- Delivery & Returns -->
        <section class="tasnafi-delivery-panel">

            <div class="tasnafi-delivery-heading">
                <span class="tasnafi-delivery-icon">📦</span>
                <div>
                    <h3>Delivery Information</h3>
                    <p>Available shipping methods and estimated costs are displayed during checkout.</p>
                </div>
            </div>

            <div class="tasnafi-delivery-heading">
                <span class="tasnafi-delivery-icon">↩</span>
                <div>
                    <h3>Returns & Refunds</h3>
                    <p>Please review our returns and refunds policy before placing your order.</p>
                    <a href="<?php echo esc_url(home_url('/returns-refunds/')); ?>">
                        View Returns Policy →
                    </a>
                </div>
            </div>

        </section>

    </div>

    <?php
}

add_action(
    'woocommerce_after_single_product_summary',
    'tasnafi_product_information_panels',
    15
);


/* TASNAFI: Show more related products for carousel */
function tasnafi_related_products_carousel_args($args) {
    $args['posts_per_page'] = 8;
    $args['columns'] = 4;
    return $args;
}
add_filter('woocommerce_output_related_products_args', 'tasnafi_related_products_carousel_args');


/* ==========================================
   TASNAFI - PRODUCT VARIATION SWATCH ASSETS
========================================== */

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

