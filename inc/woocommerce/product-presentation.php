<?php
if (!defined('ABSPATH')) { exit; }

/**
 * TASNAFI product presentation.
 * Product-specific claims are displayed only when entered in WooCommerce.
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

/** Product editor fields for supplier-verified product information. */
function tasnafi_register_product_information_fields() {
    add_meta_box(
        'tasnafi_product_information',
        __('TASNAFI Product Information', 'tasnafi'),
        'tasnafi_render_product_information_fields',
        'product',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes_product', 'tasnafi_register_product_information_fields');

function tasnafi_render_product_information_fields($post) {
    wp_nonce_field('tasnafi_save_product_information', 'tasnafi_product_information_nonce');
    $fields = array(
        '_tasnafi_brand' => array(__('Brand (optional)', 'tasnafi'), 'text'),
        '_tasnafi_features' => array(__('Product features (one item per line)', 'tasnafi'), 'textarea'),
        '_tasnafi_dimensions' => array(__('Dimensions / specifications', 'tasnafi'), 'textarea'),
        '_tasnafi_material' => array(__('Material', 'tasnafi'), 'text'),
        '_tasnafi_care' => array(__('Care instructions', 'tasnafi'), 'textarea'),
        '_tasnafi_dispatch_note' => array(__('Verified dispatch note (optional)', 'tasnafi'), 'text'),
    );
    echo '<p class="description">' . esc_html__('Enter only information confirmed by your supplier or manufacturer. Leave fields empty when details are unknown.', 'tasnafi') . '</p>';
    foreach ($fields as $key => $field) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<p><label for="' . esc_attr($key) . '"><strong>' . esc_html($field[0]) . '</strong></label><br>';
        if ($field[1] === 'textarea') {
            echo '<textarea class="widefat" rows="4" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '">' . esc_textarea($value) . '</textarea>';
        } else {
            echo '<input class="widefat" type="text" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '">';
        }
        echo '</p>';
    }
}

function tasnafi_save_product_information_fields($post_id) {
    if (!isset($_POST['tasnafi_product_information_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tasnafi_product_information_nonce'])), 'tasnafi_save_product_information')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    $fields = array(
        '_tasnafi_brand' => 'text',
        '_tasnafi_features' => 'textarea',
        '_tasnafi_dimensions' => 'textarea',
        '_tasnafi_material' => 'text',
        '_tasnafi_care' => 'textarea',
        '_tasnafi_dispatch_note' => 'text',
    );
    foreach ($fields as $key => $type) {
        if (!isset($_POST[$key])) {
            delete_post_meta($post_id, $key);
            continue;
        }
        $raw = wp_unslash($_POST[$key]);
        $value = ($type === 'textarea') ? sanitize_textarea_field($raw) : sanitize_text_field($raw);
        if ($value === '') delete_post_meta($post_id, $key);
        else update_post_meta($post_id, $key, $value);
    }
}
add_action('save_post_product', 'tasnafi_save_product_information_fields');

function tasnafi_product_brand_label() {
    $brand = get_post_meta(get_the_ID(), '_tasnafi_brand', true);
    if ($brand) {
        echo '<p class="tasnafi-product-brand">' . esc_html($brand) . '</p>';
    }
}
add_action('woocommerce_single_product_summary', 'tasnafi_product_brand_label', 4);

remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
remove_action('woocommerce_single_product_summary', 'tasnafi_product_rating_summary', 6);
add_action('woocommerce_single_product_summary', 'tasnafi_product_rating_summary', 7);

function tasnafi_product_savings_badge() {
    global $product;
    if (!$product instanceof WC_Product || !$product->is_on_sale()) return;
    $regular = (float) $product->get_regular_price();
    $sale = (float) $product->get_sale_price();
    if ($regular > 0 && $sale > 0 && $sale < $regular) {
        echo '<span class="tasnafi-savings-badge">' . esc_html(sprintf(__('Save %s%%', 'tasnafi'), (int) round((($regular - $sale) / $regular) * 100))) . '</span>';
    }
}
add_action('woocommerce_single_product_summary', 'tasnafi_product_savings_badge', 11);

function tasnafi_product_stock_note() {
    global $product;
    if (!$product instanceof WC_Product) return;
    if (!$product->is_in_stock()) {
        echo '<div class="tasnafi-stock-note is-out-of-stock">' . esc_html__('Currently unavailable', 'tasnafi') . '</div>';
        return;
    }

    $is_backorder = $product->is_on_backorder(1);
    $dispatch = get_post_meta($product->get_id(), '_tasnafi_dispatch_note', true);
    $status_label = $is_backorder ? __('Available on backorder', 'tasnafi') : __('In stock', 'tasnafi');

    echo '<div class="tasnafi-stock-note' . ($is_backorder ? ' is-backorder' : '') . '"><span class="tasnafi-stock-dot"></span><strong>' . esc_html($status_label) . '</strong>';
    if ($dispatch) echo '<span class="tasnafi-stock-separator">|</span><span>' . esc_html($dispatch) . '</span>';
    echo '</div>';
}
add_action('woocommerce_before_add_to_cart_button', 'tasnafi_product_stock_note', 5);

function tasnafi_purchase_trust_row() {
    if (!function_exists('is_product') || !is_product()) return;
    // Real page permalinks; a link is shown only when the page exists and is published.
    $shipping_url = tasnafi_get_page_url_by_path('shipping-information');
    $returns_url  = tasnafi_get_page_url_by_path('returns-refunds');

    echo '<div class="tasnafi-purchase-trust">';
    echo '<div><span class="trust-icon" aria-hidden="true">◇</span><span><strong>' . esc_html__('Secure checkout', 'tasnafi') . '</strong><small>' . esc_html__('Payment options at checkout', 'tasnafi') . '</small></span></div>';
    echo '<div><span class="trust-icon" aria-hidden="true">↗</span><span><strong>' . esc_html__('Delivery information', 'tasnafi') . '</strong><small>';
    if ($shipping_url !== '') {
        echo '<a href="' . esc_url($shipping_url) . '">' . esc_html__('View shipping information', 'tasnafi') . '</a>';
    } else {
        echo esc_html__('Shipping options at checkout', 'tasnafi');
    }
    echo '</small></span></div>';
    if ($returns_url !== '') {
        echo '<div><span class="trust-icon" aria-hidden="true">↻</span><span><strong>' . esc_html__('Easy returns', 'tasnafi') . '</strong><small><a href="' . esc_url($returns_url) . '">' . esc_html__('View returns policy', 'tasnafi') . '</a></small></span></div>';
    }
    echo '</div>';
}
add_action('woocommerce_single_product_summary', 'tasnafi_purchase_trust_row', 41);

function tasnafi_product_dynamic_tabs($tabs) {
    $features = get_post_meta(get_the_ID(), '_tasnafi_features', true);
    $dimensions = get_post_meta(get_the_ID(), '_tasnafi_dimensions', true);
    $material = get_post_meta(get_the_ID(), '_tasnafi_material', true);
    $care = get_post_meta(get_the_ID(), '_tasnafi_care', true);

    if ($features) $tabs['tasnafi_features'] = array('title' => __('Features', 'tasnafi'), 'priority' => 15, 'callback' => 'tasnafi_features_tab_content');
    if ($dimensions || $material) $tabs['tasnafi_dimensions'] = array('title' => __('Specifications', 'tasnafi'), 'priority' => 20, 'callback' => 'tasnafi_dimensions_tab_content');
    if ($care) $tabs['tasnafi_care'] = array('title' => __('Care Instructions', 'tasnafi'), 'priority' => 25, 'callback' => 'tasnafi_care_tab_content');
    return $tabs;
}
add_filter('woocommerce_product_tabs', 'tasnafi_product_dynamic_tabs', 40);

function tasnafi_features_tab_content() {
    $features = get_post_meta(get_the_ID(), '_tasnafi_features', true);
    if (!$features) return;
    $items = preg_split('/\r\n|\r|\n/', $features);
    echo '<div class="tasnafi-tab-copy"><ul>';
    foreach ($items as $item) {
        $item = trim($item);
        if ($item !== '') echo '<li>' . esc_html($item) . '</li>';
    }
    echo '</ul></div>';
}
function tasnafi_dimensions_tab_content() {
    $dimensions = get_post_meta(get_the_ID(), '_tasnafi_dimensions', true);
    $material = get_post_meta(get_the_ID(), '_tasnafi_material', true);
    if (!$dimensions && !$material) return;
    echo '<div class="tasnafi-tab-copy">';
    if ($dimensions) echo wpautop(esc_html($dimensions));
    if ($material) echo '<p><strong>' . esc_html__('Material:', 'tasnafi') . '</strong> ' . esc_html($material) . '</p>';
    echo '</div>';
}
function tasnafi_care_tab_content() {
    $care = get_post_meta(get_the_ID(), '_tasnafi_care', true);
    if ($care) echo '<div class="tasnafi-tab-copy">' . wpautop(esc_html($care)) . '</div>';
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

function tasnafi_description_product_features($content) {
    if (!function_exists('is_product') || !is_product() || !is_main_query() || !in_the_loop()) return $content;
    $features = get_post_meta(get_the_ID(), '_tasnafi_features', true);
    if (!$features) return $content;
    $items = preg_split('/\r\n|\r|\n/', $features);
    $valid = array_filter(array_map('trim', $items));
    if (!$valid) return $content;
    $feature_html = '<div class="tasnafi-description-features">';
    foreach ($valid as $item) {
        $feature_html .= '<div><span>✦</span><strong>' . esc_html($item) . '</strong></div>';
    }
    $feature_html .= '</div>';
    return '<div class="tasnafi-description-layout"><div class="tasnafi-description-copy">' . $content . '</div>' . $feature_html . '</div>';
}
add_filter('the_content', 'tasnafi_description_product_features', 20);

function tasnafi_product_gallery_classes($classes) {
    if (function_exists('is_product') && is_product()) $classes[] = 'tasnafi-premium-product';
    return $classes;
}
add_filter('body_class', 'tasnafi_product_gallery_classes');

function tasnafi_sku_under_title() {
    global $product;
    if (!$product instanceof WC_Product) return;
    $sku = $product->get_sku();
    if (!$sku) return;
    echo '<div class="tasnafi-product-sku"><strong>' . esc_html__('SKU:', 'tasnafi') . '</strong> ' . esc_html($sku) . '</div>';
}
add_action('woocommerce_single_product_summary', 'tasnafi_sku_under_title', 6);
