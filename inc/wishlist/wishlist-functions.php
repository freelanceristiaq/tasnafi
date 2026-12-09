
<?php
if (!defined('ABSPATH')) { exit; }

/**
 * TASNAFI native wishlist storage.
 * Logged-in customers: WordPress user meta.
 * Guests: WooCommerce session.
 */

function tasnafi_wishlist_session() {
    if (!function_exists('WC') || !WC()) {
        return null;
    }

    if (!WC()->session && method_exists(WC(), 'initialize_session')) {
        WC()->initialize_session();
    }

    if (WC()->session && !is_user_logged_in() && method_exists(WC()->session, 'set_customer_session_cookie')) {
        WC()->session->set_customer_session_cookie(true);
    }

    return WC()->session;
}

function tasnafi_get_wishlist_ids() {
    if (is_user_logged_in()) {
        $ids = get_user_meta(get_current_user_id(), '_tasnafi_wishlist', true);
    } else {
        $session = tasnafi_wishlist_session();
        $ids = $session ? $session->get('tasnafi_wishlist', array()) : array();
    }

    if (!is_array($ids)) {
        $ids = array();
    }

    $ids = array_map('absint', $ids);
    $ids = array_filter($ids);
    return array_values(array_unique($ids));
}

function tasnafi_save_wishlist_ids($ids) {
    $ids = array_values(array_unique(array_filter(array_map('absint', (array) $ids))));

    if (is_user_logged_in()) {
        update_user_meta(get_current_user_id(), '_tasnafi_wishlist', $ids);
        return true;
    }

    $session = tasnafi_wishlist_session();
    if (!$session) {
        return false;
    }

    $session->set('tasnafi_wishlist', $ids);
    return true;
}

function tasnafi_wishlist_count() {
    return count(tasnafi_get_wishlist_ids());
}

function tasnafi_is_product_in_wishlist($product_id) {
    return in_array(absint($product_id), tasnafi_get_wishlist_ids(), true);
}
