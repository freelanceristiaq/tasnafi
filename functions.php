<?php
if (!defined('ABSPATH')) exit;

define('TASNAFI_VERSION', '1.2.0');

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
    wp_enqueue_script('tasnafi-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), TASNAFI_VERSION, true);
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

remove_action(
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



/* =========================================================
   TASNAFI PREMIUM PRODUCT PAGE — WooCommerce integrations
   Keeps WooCommerce as the source of truth for variations,
   prices, stock, cart, product attributes and reviews.
========================================================= */

/* Move related products outside the product details grid. */
function tasnafi_reposition_related_products() {
    if (!function_exists('is_product') || !is_product()) {
        return;
    }

    remove_action(
        'woocommerce_after_single_product_summary',
        'woocommerce_output_related_products',
        20
    );

    add_action(
        'woocommerce_after_single_product',
        'woocommerce_output_related_products',
        20
    );
}
add_action('wp', 'tasnafi_reposition_related_products');

/* Show the real WooCommerce rating below the product title.
   No rating or review count is fabricated for products without reviews. */
function tasnafi_product_rating_summary() {
    global $product;

    if (!$product instanceof WC_Product || !wc_review_ratings_enabled()) {
        return;
    }

    $review_count = (int) $product->get_review_count();
    $average      = (float) $product->get_average_rating();

    if ($review_count < 1 || $average <= 0) {
        return;
    }

    echo '<div class="tasnafi-rating-summary">';
    echo wc_get_rating_html($average, $review_count);
    echo '<span class="tasnafi-rating-value">' . esc_html(number_format_i18n($average, 1)) . '</span>';
    echo '<a class="tasnafi-rating-count" href="#reviews">';
    echo esc_html(sprintf(_n('%s review', '%s reviews', $review_count, 'tasnafi'), number_format_i18n($review_count)));
    echo '</a>';
    echo '</div>';
}
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
add_action('woocommerce_single_product_summary', 'tasnafi_product_rating_summary', 6);

/* Add a lightweight browser-based wishlist control beside Add to Cart.
   This is a convenience toggle only; it does not claim account syncing. */
function tasnafi_product_wishlist_button() {
    global $product;

    if (!$product instanceof WC_Product) {
        return;
    }

    echo '<button type="button" class="tasnafi-wishlist-button" data-product-id="' . esc_attr($product->get_id()) . '" aria-pressed="false" aria-label="' . esc_attr__('Add to wishlist', 'tasnafi') . '">';
    echo '<span aria-hidden="true">♡</span><span class="tasnafi-wishlist-label">' . esc_html__('Save', 'tasnafi') . '</span>';
    echo '</button>';
}
add_action('woocommerce_after_add_to_cart_button', 'tasnafi_product_wishlist_button', 20);

/* Give the native WooCommerce Additional information tab a clearer label.
   Product attributes such as Color, Size, Material and Dimensions remain native. */
function tasnafi_product_tab_labels($tabs) {
    if (isset($tabs['additional_information'])) {
        $tabs['additional_information']['title'] = __('Specifications', 'tasnafi');
    }
    return $tabs;
}
add_filter('woocommerce_product_tabs', 'tasnafi_product_tab_labels', 30);

/* Expose the active theme version in a cache-busting-safe manner. */
function tasnafi_theme_asset_version($src) {
    if (strpos($src, get_template_directory_uri()) === 0) {
        $path = get_template_directory() . str_replace(get_template_directory_uri(), '', $src);
        if (file_exists($path)) {
            return add_query_arg('ver', filemtime($path), $src);
        }
    }
    return $src;
}
add_filter('style_loader_src', 'tasnafi_theme_asset_version', 20);
add_filter('script_loader_src', 'tasnafi_theme_asset_version', 20);



/* =========================================================
   TASNAFI PREMIUM PRODUCT PAGE — demo-ready content + tabs
   WooCommerce remains authoritative for product data,
   variations, price, stock, cart and customer reviews.
========================================================= */

function tasnafi_default_menu() {
    echo '<ul class="menu">';
    $items = array(
        'Baby Essentials' => '/product-category/baby-essentials/',
        'Feeding' => '/product-category/feeding/',
        'Bath & Care' => '/product-category/bath-care/',
        'Nursery' => '/product-category/nursery/',
        'Travel' => '/product-category/travel/',
        'Toys' => '/product-category/toys/',
    );
    foreach ($items as $label => $path) {
        echo '<li class="menu-item"><a href="' . esc_url(home_url($path)) . '">' . esc_html($label) . '</a></li>';
    }
    echo '<li class="menu-item menu-item-sale"><a href="' . esc_url(home_url('/sale/')) . '">Sale</a></li>';
    echo '</ul>';
}

function tasnafi_product_brand_label() {
    echo '<p class="tasnafi-product-brand">TASNAFI</p>';
}
add_action('woocommerce_single_product_summary', 'tasnafi_product_brand_label', 4);

function tasnafi_demo_rating_note() {
    global $product;
    if (!$product instanceof WC_Product) return;
    $count = (int) $product->get_review_count();
    if ($count > 0 && $product->get_average_rating() > 0) {
        echo '<div class="tasnafi-rating-summary">' . wc_get_rating_html($product->get_average_rating(), $count) . '<span class="tasnafi-rating-count">' . esc_html(sprintf(_n('%s review', '%s reviews', $count, 'tasnafi'), number_format_i18n($count))) . '</span></div>';
    } else {
        echo '<div class="tasnafi-rating-summary tasnafi-demo-rating"><span class="tasnafi-demo-stars" aria-hidden="true">★★★★★</span><span>Demo rating · Sample content</span></div>';
    }
}
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
remove_action('woocommerce_single_product_summary', 'tasnafi_product_rating_summary', 6);
add_action('woocommerce_single_product_summary', 'tasnafi_demo_rating_note', 7);

function tasnafi_product_savings_badge() {
    global $product;
    if (!$product instanceof WC_Product || !$product->is_on_sale()) return;
    $regular = (float) $product->get_regular_price();
    $sale = (float) $product->get_sale_price();
    if ($regular > 0 && $sale > 0 && $sale < $regular) {
        $percent = (int) round((($regular - $sale) / $regular) * 100);
        echo '<span class="tasnafi-savings-badge">Save ' . esc_html($percent) . '%</span>';
    }
}
add_action('woocommerce_single_product_summary', 'tasnafi_product_savings_badge', 11);

function tasnafi_product_stock_note() {
    global $product;
    if (!$product instanceof WC_Product) return;
    if ($product->is_in_stock()) {
        echo '<div class="tasnafi-stock-note"><span class="tasnafi-stock-dot"></span><strong>In Stock</strong><span class="tasnafi-stock-separator">|</span><span>Demo dispatch estimate: 1–2 working days</span></div>';
    } else {
        echo '<div class="tasnafi-stock-note is-out-of-stock">Currently unavailable</div>';
    }
}
add_action('woocommerce_before_add_to_cart_button', 'tasnafi_product_stock_note', 5);

function tasnafi_purchase_trust_row() {
    if (!is_product()) return;
    echo '<div class="tasnafi-purchase-trust">';
    echo '<div><span class="trust-icon">♧</span><span><strong>Fast Delivery</strong><small>Demo estimate: 1–3 days</small></span></div>';
    echo '<div><span class="trust-icon">◇</span><span><strong>Secure Payment</strong><small>Payment options at checkout</small></span></div>';
    echo '<div><span class="trust-icon">↻</span><span><strong>Easy Returns</strong><small>See returns policy</small></span></div>';
    echo '</div>';
}
add_action('woocommerce_single_product_summary', 'tasnafi_purchase_trust_row', 41);

function tasnafi_product_demo_tabs($tabs) {
    $tabs['tasnafi_features'] = array('title' => __('Features', 'tasnafi'), 'priority' => 15, 'callback' => 'tasnafi_features_tab_content');
    $tabs['tasnafi_dimensions'] = array('title' => __('Dimensions', 'tasnafi'), 'priority' => 20, 'callback' => 'tasnafi_dimensions_tab_content');
    $tabs['tasnafi_care'] = array('title' => __('Care Instructions', 'tasnafi'), 'priority' => 25, 'callback' => 'tasnafi_care_tab_content');
    if (isset($tabs['additional_information'])) unset($tabs['additional_information']);
    return $tabs;
}
add_filter('woocommerce_product_tabs', 'tasnafi_product_demo_tabs', 40);

function tasnafi_features_tab_content() {
    echo '<div class="tasnafi-tab-copy"><p>Demo content — replace with supplier-confirmed product features before publishing.</p><ul><li>Spacious multi-compartment layout</li><li>Multiple storage pockets</li><li>Designed for everyday family outings</li><li>Neutral, versatile colour options</li></ul></div>';
}
function tasnafi_dimensions_tab_content() {
    echo '<div class="tasnafi-tab-copy"><p>Demo dimensions only. Confirm exact measurements, capacity and weight with your supplier before accepting orders.</p><div class="tasnafi-spec-grid"><div><span>Size</span><strong>Standard / Large (Demo)</strong></div><div><span>Capacity</span><strong>30L / 40L (Demo)</strong></div><div><span>Material</span><strong>Supplier confirmation required</strong></div><div><span>Weight</span><strong>To be confirmed</strong></div></div></div>';
}
function tasnafi_care_tab_content() {
    echo '<div class="tasnafi-tab-copy"><p>Sample care guidance only. Follow the final manufacturer label and supplier instructions.</p><ul><li>Spot clean with a soft damp cloth where permitted</li><li>Allow the item to air dry fully</li><li>Do not use bleach unless approved by the manufacturer</li><li>Check all care labels before cleaning</li></ul></div>';
}

function tasnafi_product_tabs_reviews_count($tabs) {
    if (isset($tabs['reviews'])) {
        global $product;
        $count = $product instanceof WC_Product ? (int) $product->get_review_count() : 0;
        $tabs['reviews']['title'] = sprintf(__('Reviews (%d)', 'tasnafi'), $count);
    }
    return $tabs;
}
add_filter('woocommerce_product_tabs', 'tasnafi_product_tabs_reviews_count', 50);

function tasnafi_description_demo_layout($content) {
    if (!is_product() || !is_main_query() || !in_the_loop()) return $content;
    $features = '<div class="tasnafi-description-features">'
        . '<div><span>♧</span><strong>Spacious<br>& Organized</strong></div>'
        . '<div><span>▱</span><strong>Water-Resistant<br>Finish*</strong></div>'
        . '<div><span>♨</span><strong>Insulated<br>Bottle Pockets*</strong></div>'
        . '<div><span>◈</span><strong>Lightweight<br>& Durable*</strong></div>'
        . '</div>';
    return '<div class="tasnafi-description-layout"><div class="tasnafi-description-copy">' . $content . '</div>' . $features . '</div>'
        . '<p class="tasnafi-demo-disclaimer">*Demo feature labels — confirm product specifications with your supplier before publishing.</p>';
}
add_filter('the_content', 'tasnafi_description_demo_layout', 20);

function tasnafi_product_gallery_classes($classes) {
    if (is_product()) $classes[] = 'tasnafi-premium-product';
    return $classes;
}
add_filter('body_class', 'tasnafi_product_gallery_classes');



/* TASNAFI — Product SKU below title */

if ( ! function_exists( 'tasnafi_sku_under_title' ) ) {

    function tasnafi_sku_under_title() {
        global $product;

        if ( ! $product instanceof WC_Product ) {
            return;
        }

        $sku = $product->get_sku();

        if ( ! $sku ) {
            return;
        }

        echo '<div class="tasnafi-product-sku">';
        echo '<strong>SKU:</strong> ';
        echo esc_html( $sku );
        echo '</div>';
    }
}

add_action(
    'woocommerce_single_product_summary',
    'tasnafi_sku_under_title',
    6
);


<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Load Theme Core Files
 */
$tasnafi_includes = array(

    // Theme Setup
    '/inc/setup/theme-setup.php',
    '/inc/setup/theme-support.php',
    '/inc/setup/enqueue.php',

    // WooCommerce
    '/inc/woocommerce/product-functions.php',
    '/inc/woocommerce/product-hooks.php',
    '/inc/woocommerce/product-customization.php',
    '/inc/woocommerce/cart-functions.php',

    // Wishlist
    '/inc/wishlist/wishlist-functions.php',
    '/inc/wishlist/wishlist-ajax.php',
    '/inc/wishlist/wishlist-shortcode.php',

    // AJAX
    '/inc/ajax/ajax-handlers.php',

    // Helpers
    '/inc/helpers/template-functions.php',
);

foreach ($tasnafi_includes as $file) {
    $path = get_template_directory() . $file;

    if (file_exists($path)) {
        require_once $path;
    }
}
