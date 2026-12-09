
<?php
if (!defined('ABSPATH')) { exit; }

function tasnafi_wishlist_shortcode() {
    if (!function_exists('wc_get_product')) {
        return '<p>' . esc_html__('WooCommerce is required for the wishlist.', 'tasnafi') . '</p>';
    }

    $ids = tasnafi_get_wishlist_ids();
    ob_start();

    echo '<div class="tasnafi-wishlist-page">';
    echo '<div class="tasnafi-wishlist-heading"><h2>' . esc_html__('Your Wishlist', 'tasnafi') . '</h2><span class="tasnafi-wishlist-page-count">' . esc_html(sprintf(_n('%s item', '%s items', count($ids), 'tasnafi'), number_format_i18n(count($ids)))) . '</span></div>';

    $products = array();
    foreach ($ids as $id) {
        $product = wc_get_product($id);
        if ($product && $product->is_visible()) {
            $products[] = $product;
        }
    }

    if (!$products) {
        echo '<div class="tasnafi-wishlist-empty"><span class="tasnafi-wishlist-empty-heart" aria-hidden="true">♡</span><h3>' . esc_html__('Your wishlist is waiting', 'tasnafi') . '</h3><p>' . esc_html__('Save your favorite little finds here and come back anytime.', 'tasnafi') . '</p><a class="button" href="' . esc_url(wc_get_page_permalink('shop')) . '">' . esc_html__('Explore products', 'tasnafi') . '</a></div>';
    } else {
        echo '<ul class="products columns-3 tasnafi-wishlist-products">';
        global $post, $product;
        foreach ($products as $wishlist_product) {
            $post_object = get_post($wishlist_product->get_id());
            if (!$post_object) { continue; }
            $post = $post_object;
            setup_postdata($post);
            $product = $wishlist_product;
            wc_get_template_part('content', 'product');
        }
        wp_reset_postdata();
        echo '</ul>';
    }

    echo '</div>';
    return ob_get_clean();
}
add_shortcode('tasnafi_wishlist', 'tasnafi_wishlist_shortcode');
