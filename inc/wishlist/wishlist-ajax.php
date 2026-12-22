<?php
if (!defined('ABSPATH')) { exit; }

function tasnafi_wishlist_ajax_response($success, $message = '') {
    $payload = array(
        'count'   => tasnafi_wishlist_count(),
        'ids'     => tasnafi_get_wishlist_ids(),
        'message' => $message,
    );
    if ($success) {
        wp_send_json_success($payload);
    }
    wp_send_json_error($payload, 400);
}

function tasnafi_wishlist_ajax_toggle() {
    check_ajax_referer('tasnafi_wishlist_nonce', 'nonce');

    $product_id = isset($_POST['product_id']) ? absint(wp_unslash($_POST['product_id'])) : 0;
    $action     = isset($_POST['wishlist_action']) ? sanitize_key(wp_unslash($_POST['wishlist_action'])) : '';

    if (!$product_id || !wc_get_product($product_id) || !in_array($action, array('add', 'remove'), true)) {
        tasnafi_wishlist_ajax_response(false, __('Invalid product request.', 'tasnafi'));
    }

    $ids = tasnafi_get_wishlist_ids();

    if ($action === 'add') {
        if (!in_array($product_id, $ids, true)) {
            $ids[] = $product_id;
        }
        $message = __('Added to your wishlist.', 'tasnafi');
    } else {
        $ids = array_values(array_diff($ids, array($product_id)));
        $message = __('Removed from your wishlist.', 'tasnafi');
    }

    if (!tasnafi_save_wishlist_ids($ids)) {
        tasnafi_wishlist_ajax_response(false, __('Wishlist session could not be started. Please refresh and try again.', 'tasnafi'));
    }

    tasnafi_wishlist_ajax_response(true, $message);
}
add_action('wp_ajax_tasnafi_wishlist_toggle', 'tasnafi_wishlist_ajax_toggle');
add_action('wp_ajax_nopriv_tasnafi_wishlist_toggle', 'tasnafi_wishlist_ajax_toggle');
