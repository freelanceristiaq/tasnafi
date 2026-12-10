<?php
if (!defined('ABSPATH')) { exit; }

/** TASNAFI Shop Experience — native WooCommerce category navigation and filters. */

if (!function_exists('tasnafi_shop_current_url')) {
    function tasnafi_shop_current_url() {
        if (is_product_category()) {
            $term = get_queried_object();
            if ($term && !is_wp_error($term)) {
                $url = get_term_link($term);
                if (!is_wp_error($url)) return $url;
            }
        }
        return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
    }
}

if (!function_exists('tasnafi_shop_category_navigation')) {
    function tasnafi_shop_category_navigation() {
        if (!function_exists('is_shop') || !(is_shop() || is_product_taxonomy())) return;
        $terms = get_terms(array(
            'taxonomy' => 'product_cat',
            'hide_empty' => true,
            'parent' => 0,
            'orderby' => 'menu_order',
            'order' => 'ASC',
        ));
        if (is_wp_error($terms) || empty($terms)) return;
        $current_id = is_product_category() ? (int) get_queried_object_id() : 0;
        echo '<nav class="tasnafi-shop-categories" aria-label="' . esc_attr__('Shop categories', 'tasnafi') . '">';
        echo '<a class="tasnafi-category-chip ' . (is_shop() ? 'is-active' : '') . '" href="' . esc_url(wc_get_page_permalink('shop')) . '">' . esc_html__('All Products', 'tasnafi') . '</a>';
        foreach ($terms as $term) {
            $link = get_term_link($term);
            if (is_wp_error($link)) continue;
            $active = ($current_id === (int) $term->term_id || (is_product_category() && term_is_ancestor_of($term->term_id, $current_id, 'product_cat')));
            echo '<a class="tasnafi-category-chip ' . ($active ? 'is-active' : '') . '" href="' . esc_url($link) . '">' . esc_html($term->name) . '<span>' . esc_html((string) $term->count) . '</span></a>';
        }
        echo '</nav>';
    }
}
add_action('woocommerce_before_shop_loop', 'tasnafi_shop_category_navigation', 4);

if (!function_exists('tasnafi_shop_filter_drawer')) {
    function tasnafi_shop_filter_drawer() {
        if (!function_exists('is_shop') || !(is_shop() || is_product_taxonomy())) return;
        $min = isset($_GET['tasnafi_min_price']) ? wc_clean(wp_unslash($_GET['tasnafi_min_price'])) : '';
        $max = isset($_GET['tasnafi_max_price']) ? wc_clean(wp_unslash($_GET['tasnafi_max_price'])) : '';
        $sale = isset($_GET['tasnafi_on_sale']) && '1' === sanitize_text_field(wp_unslash($_GET['tasnafi_on_sale']));
        $stock = isset($_GET['tasnafi_stock']) && '1' === sanitize_text_field(wp_unslash($_GET['tasnafi_stock']));
        $action = tasnafi_shop_current_url();
        echo '<section class="tasnafi-shop-tools" aria-label="' . esc_attr__('Shop filters', 'tasnafi') . '">';
        echo '<div class="tasnafi-shop-tools-top"><div class="tasnafi-shop-tools-heading"><span class="tasnafi-shop-eyebrow">' . esc_html__('Find your favorites', 'tasnafi') . '</span><h2>' . esc_html__('Shop the collection', 'tasnafi') . '</h2></div>';
        echo '<button type="button" class="tasnafi-filter-toggle" aria-expanded="false" aria-controls="tasnafi-filter-panel"><span aria-hidden="true">☷</span> ' . esc_html__('Filter & Sort', 'tasnafi') . '</button></div>';
        echo '<div class="tasnafi-filter-backdrop" hidden></div>';
        echo '<form id="tasnafi-filter-panel" class="tasnafi-filter-panel" method="get" action="' . esc_url($action) . '">';
        echo '<div class="tasnafi-filter-panel-head"><strong>' . esc_html__('Refine your search', 'tasnafi') . '</strong><button type="button" class="tasnafi-filter-close" aria-label="' . esc_attr__('Close filters', 'tasnafi') . '">×</button></div>';
        echo '<div class="tasnafi-filter-fields">';
        echo '<fieldset class="tasnafi-filter-group"><legend>' . esc_html__('Price range', 'tasnafi') . '</legend><div class="tasnafi-price-fields">';
        echo '<label><span>' . esc_html__('Min', 'tasnafi') . '</span><input type="number" min="0" step="0.01" name="tasnafi_min_price" value="' . esc_attr($min) . '" placeholder="0"></label>';
        echo '<label><span>' . esc_html__('Max', 'tasnafi') . '</span><input type="number" min="0" step="0.01" name="tasnafi_max_price" value="' . esc_attr($max) . '" placeholder="' . esc_attr__('Any', 'tasnafi') . '"></label>';
        echo '</div></fieldset>';
        echo '<fieldset class="tasnafi-filter-group"><legend>' . esc_html__('Availability & offers', 'tasnafi') . '</legend>';
        echo '<label class="tasnafi-filter-check"><input type="checkbox" name="tasnafi_on_sale" value="1" ' . checked($sale, true, false) . '> <span>' . esc_html__('On sale', 'tasnafi') . '</span></label>';
        echo '<label class="tasnafi-filter-check"><input type="checkbox" name="tasnafi_stock" value="1" ' . checked($stock, true, false) . '> <span>' . esc_html__('In stock only', 'tasnafi') . '</span></label>';
        echo '</fieldset></div>';
        echo '<div class="tasnafi-filter-actions"><a class="tasnafi-filter-reset" href="' . esc_url($action) . '">' . esc_html__('Clear all', 'tasnafi') . '</a><button type="submit" class="tasnafi-filter-apply">' . esc_html__('Apply filters', 'tasnafi') . '</button></div>';
        echo '</form></section>';
    }
}
add_action('woocommerce_before_shop_loop', 'tasnafi_shop_filter_drawer', 8);

/** Apply custom filter values to the native WooCommerce product query. */
function tasnafi_apply_shop_filters($query) {
    if (is_admin() || !$query->is_main_query() || !(is_shop() || is_product_taxonomy())) return;

    $min = isset($_GET['tasnafi_min_price']) ? wc_format_decimal(wp_unslash($_GET['tasnafi_min_price'])) : '';
    $max = isset($_GET['tasnafi_max_price']) ? wc_format_decimal(wp_unslash($_GET['tasnafi_max_price'])) : '';
    if ($min !== '' || $max !== '') {
        $range = array('key' => '_price', 'type' => 'NUMERIC');
        if ($min !== '' && $max !== '') {
            if ((float) $min > (float) $max) { $swap = $min; $min = $max; $max = $swap; }
            $range['value'] = array((float) $min, (float) $max);
            $range['compare'] = 'BETWEEN';
        } elseif ($min !== '') {
            $range['value'] = (float) $min;
            $range['compare'] = '>=';
        } else {
            $range['value'] = (float) $max;
            $range['compare'] = '<=';
        }
        $meta_query = (array) $query->get('meta_query');
        $meta_query[] = $range;
        $query->set('meta_query', $meta_query);
    }

    if (isset($_GET['tasnafi_stock']) && '1' === sanitize_text_field(wp_unslash($_GET['tasnafi_stock']))) {
        $meta_query = (array) $query->get('meta_query');
        $meta_query[] = array('key' => '_stock_status', 'value' => 'instock');
        $query->set('meta_query', $meta_query);
    }

    if (isset($_GET['tasnafi_on_sale']) && '1' === sanitize_text_field(wp_unslash($_GET['tasnafi_on_sale']))) {
        $sale_ids = function_exists('wc_get_product_ids_on_sale') ? wc_get_product_ids_on_sale() : array();
        $existing = $query->get('post__in');
        if (!empty($existing)) $sale_ids = array_values(array_intersect((array) $existing, $sale_ids));
        $query->set('post__in', !empty($sale_ids) ? $sale_ids : array(0));
    }
}
add_action('woocommerce_product_query', 'tasnafi_apply_shop_filters', 30);
