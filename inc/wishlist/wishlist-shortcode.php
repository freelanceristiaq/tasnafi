<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Render the customer's saved products using the standard WooCommerce product-card template.
 */
function tasnafi_wishlist_shortcode() {
    if (!function_exists('wc_get_product')) {
        return '<p>' . esc_html__('WooCommerce is required for the wishlist.', 'tasnafi') . '</p>';
    }

    $ids = tasnafi_get_wishlist_ids();
    $ids = array_values(array_filter(array_map('absint', $ids)));

    ob_start();
    echo '<div class="tasnafi-wishlist-page">';
    echo '<div class="tasnafi-wishlist-heading"><h2>' . esc_html__('Your Wishlist', 'tasnafi') . '</h2><span class="tasnafi-wishlist-page-count">' . esc_html(sprintf(_n('%s item', '%s items', count($ids), 'tasnafi'), number_format_i18n(count($ids)))) . '</span></div>';

    if (empty($ids)) {
        echo '<div class="tasnafi-wishlist-empty"><span class="tasnafi-wishlist-empty-heart" aria-hidden="true">♡</span><h3>' . esc_html__('Your wishlist is waiting', 'tasnafi') . '</h3><p>' . esc_html__('Save your favorite little finds here and come back anytime.', 'tasnafi') . '</p><a class="button" href="' . esc_url(wc_get_page_permalink('shop')) . '">' . esc_html__('Explore products', 'tasnafi') . '</a></div>';
    } else {
        $wishlist_query = new WP_Query(array(
            'post_type'           => 'product',
            'post_status'         => 'publish',
            'post__in'            => $ids,
            'orderby'             => 'post__in',
            'posts_per_page'      => count($ids),
            'ignore_sticky_posts' => true,
            'no_found_rows'       => true,
        ));

        if ($wishlist_query->have_posts()) {
            echo '<ul class="products columns-3 tasnafi-wishlist-products">';
            while ($wishlist_query->have_posts()) {
                $wishlist_query->the_post();
                $product = wc_get_product(get_the_ID());
                if (!$product || !$product->is_visible()) {
                    continue;
                }
                wc_get_template_part('content', 'product');
            }
            echo '</ul>';
        } else {
            echo '<div class="tasnafi-wishlist-empty"><span class="tasnafi-wishlist-empty-heart" aria-hidden="true">♡</span><h3>' . esc_html__('Your wishlist is waiting', 'tasnafi') . '</h3><p>' . esc_html__('These products are no longer available. Explore our latest favorites.', 'tasnafi') . '</p><a class="button" href="' . esc_url(wc_get_page_permalink('shop')) . '">' . esc_html__('Explore products', 'tasnafi') . '</a></div>';
        }
        wp_reset_postdata();
    }

    echo '</div>';
    return ob_get_clean();
}
add_shortcode('tasnafi_wishlist', 'tasnafi_wishlist_shortcode');
