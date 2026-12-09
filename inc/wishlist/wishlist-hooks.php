<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Wishlist buttons on product detail and catalog cards.
 */
function tasnafi_render_wishlist_button($product_id, $show_label = true) {
    $product_id = absint($product_id);
    if (!$product_id) { return; }

    $saved = tasnafi_is_product_in_wishlist($product_id);
    $label = $saved ? __('Saved', 'tasnafi') : __('Save', 'tasnafi');
    $aria  = $saved ? __('Remove from wishlist', 'tasnafi') : __('Add to wishlist', 'tasnafi');

    echo '<button type="button" class="tasnafi-wishlist-button' . ($saved ? ' is-active' : '') . '" data-product-id="' . esc_attr($product_id) . '" data-wishlist-state="' . ($saved ? 'saved' : 'unsaved') . '" aria-pressed="' . ($saved ? 'true' : 'false') . '" aria-label="' . esc_attr($aria) . '">';
    echo '<span class="tasnafi-wishlist-heart" aria-hidden="true">' . ($saved ? '♥' : '♡') . '</span>';
    if ($show_label) {
        echo '<span class="tasnafi-wishlist-label">' . esc_html($label) . '</span>';
    }
    echo '</button>';
}

function tasnafi_product_wishlist_button() {
    global $product;
    if ($product instanceof WC_Product) {
        tasnafi_render_wishlist_button($product->get_id(), true);
    }
}
add_action('woocommerce_after_add_to_cart_button', 'tasnafi_product_wishlist_button', 20);

function tasnafi_loop_wishlist_button() {
    global $product;
    if ($product instanceof WC_Product) {
        echo '<div class="tasnafi-loop-wishlist">';
        tasnafi_render_wishlist_button($product->get_id(), false);
        echo '</div>';
    }
}
add_action('woocommerce_before_shop_loop_item_title', 'tasnafi_loop_wishlist_button', 8);

/**
 * Make the header heart count dynamic. Existing header markup is retained.
 */
function tasnafi_header_wishlist_count() {
    return '<span class="header-count tasnafi-wishlist-count" aria-live="polite">' . esc_html(tasnafi_wishlist_count()) . '</span>';
}

function tasnafi_wishlist_assets() {
    $js_path  = get_template_directory() . '/assets/js/wishlist.js';
    $css_path = get_template_directory() . '/assets/css/wishlist.css';

    if (file_exists($css_path)) {
        wp_enqueue_style('tasnafi-wishlist', get_template_directory_uri() . '/assets/css/wishlist.css', array('tasnafi-main'), filemtime($css_path));
    }

    if (file_exists($js_path)) {
        wp_enqueue_script('tasnafi-wishlist', get_template_directory_uri() . '/assets/js/wishlist.js', array('jquery'), filemtime($js_path), true);
        wp_localize_script('tasnafi-wishlist', 'tasnafiWishlist', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('tasnafi_wishlist_nonce'),
            'messages' => array(
                'error' => __('Something went wrong. Please try again.', 'tasnafi'),
                'added' => __('Added to your wishlist.', 'tasnafi'),
                'removed' => __('Removed from your wishlist.', 'tasnafi'),
            ),
        ));
    }
}
add_action('wp_enqueue_scripts', 'tasnafi_wishlist_assets', 40);
