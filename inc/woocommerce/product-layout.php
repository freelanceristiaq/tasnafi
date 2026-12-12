<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Product information panels use store policy pages and verified WooCommerce data.
 */

function tasnafi_product_information_panels() {
    if (!is_product()) return;

    $shipping_page = get_page_by_path('shipping-information');
    $returns_page = get_page_by_path('returns-refunds');
    if (!$shipping_page && !$returns_page) return;
    ?>
    <div class="tasnafi-product-info-row">
        <?php if ($shipping_page) : ?>
        <section class="tasnafi-delivery-panel">
            <div class="tasnafi-delivery-heading">
                <span class="tasnafi-delivery-icon" aria-hidden="true">📦</span>
                <div>
                    <h3><?php esc_html_e('Delivery Information', 'tasnafi'); ?></h3>
                    <p><?php esc_html_e('Review available delivery methods, shipping regions and charges.', 'tasnafi'); ?></p>
                    <a href="<?php echo esc_url(get_permalink($shipping_page)); ?>"><?php esc_html_e('View shipping information', 'tasnafi'); ?> →</a>
                </div>
            </div>
        </section>
        <?php endif; ?>
        <?php if ($returns_page) : ?>
        <section class="tasnafi-delivery-panel">
            <div class="tasnafi-delivery-heading">
                <span class="tasnafi-delivery-icon" aria-hidden="true">↩</span>
                <div>
                    <h3><?php esc_html_e('Returns & Refunds', 'tasnafi'); ?></h3>
                    <p><?php esc_html_e('Please review the store returns policy before placing your order.', 'tasnafi'); ?></p>
                    <a href="<?php echo esc_url(get_permalink($returns_page)); ?>"><?php esc_html_e('View returns policy', 'tasnafi'); ?> →</a>
                </div>
            </div>
        </section>
        <?php endif; ?>
    </div>
    <?php
}

remove_action('woocommerce_after_single_product_summary', 'tasnafi_product_information_panels', 15);

function tasnafi_related_products_carousel_args($args) {
    $args['posts_per_page'] = 8;
    $args['columns'] = 4;
    return $args;
}
add_filter('woocommerce_output_related_products_args', 'tasnafi_related_products_carousel_args');

function tasnafi_reposition_related_products() {
    if (!function_exists('is_product') || !is_product()) return;
    remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
    add_action('woocommerce_after_single_product', 'woocommerce_output_related_products', 20);
}
add_action('wp', 'tasnafi_reposition_related_products');
