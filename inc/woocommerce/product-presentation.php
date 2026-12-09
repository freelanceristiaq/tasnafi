<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Product page brand, rating, sale, stock, trust row, tabs, description and SKU presentation.
 */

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
