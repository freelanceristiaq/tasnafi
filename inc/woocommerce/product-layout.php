<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Product information panel markup, related-product count and placement.
 */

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
