<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Cart count fragments, shop loop defaults, excerpt length and body classes.
 */

function tasnafi_get_theme_mod_text($key, $fallback) {
    return get_theme_mod($key, $fallback);
}

function tasnafi_cart_count() {
    if (!function_exists('WC') || !WC()->cart) return 0;
    return WC()->cart->get_cart_contents_count();
}

function tasnafi_cart_fragments($fragments) {
    ob_start(); ?>
    <span class="cart-count"><?php echo esc_html(tasnafi_cart_count()); ?></span>
    <?php
    $fragments['.cart-count'] = ob_get_clean();
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'tasnafi_cart_fragments');

function tasnafi_product_loop_columns() { return 4; }
add_filter('loop_shop_columns', 'tasnafi_product_loop_columns');

function tasnafi_products_per_page() { return 12; }
add_filter('loop_shop_per_page', 'tasnafi_products_per_page', 20);

function tasnafi_excerpt_length($length) { return 22; }
add_filter('excerpt_length', 'tasnafi_excerpt_length', 999);

function tasnafi_body_classes($classes) {
    if (function_exists('is_woocommerce') && (is_woocommerce() || is_cart() || is_checkout() || is_account_page())) $classes[] = 'tasnafi-commerce';
    return $classes;
}
add_filter('body_class', 'tasnafi_body_classes');


/**
 * TASNAFI Phase 7.1 — AJAX Mini Cart Drawer
 */

function tasnafi_mini_cart_drawer_markup() {
    if (is_admin()) {
        return;
    }
    ?>
    <div class="tasnafi-mini-cart-overlay" aria-hidden="true"></div>

    <aside class="tasnafi-mini-cart-drawer"
           role="dialog"
           aria-modal="true"
           aria-label="Shopping cart"
           aria-hidden="true">

        <div class="tasnafi-mini-cart-header">
            <div>
                <span class="tasnafi-mini-cart-eyebrow">YOUR BAG</span>
                <h2>Your Cart</h2>
            </div>

            <button type="button"
                    class="tasnafi-mini-cart-close"
                    aria-label="Close cart">&times;</button>
        </div>

        <div class="tasnafi-mini-cart-content">
            <div class="tasnafi-mini-cart-loading">Loading cart...</div>
        </div>

        <div class="tasnafi-mini-cart-footer">
            <div class="tasnafi-shipping-progress" aria-live="polite">
                <div class="tasnafi-shipping-progress-message">Checking shipping offer...</div>
                <div class="tasnafi-shipping-progress-track">
                    <span class="tasnafi-shipping-progress-fill" style="width:0%"></span>
                </div>
            </div>

            <div class="tasnafi-mini-cart-subtotal">
                <span>Subtotal</span>
                <strong class="tasnafi-mini-cart-subtotal-value"></strong>
            </div>

            <p class="tasnafi-mini-cart-note">
                Shipping and discounts calculated at checkout.
            </p>

            <a class="tasnafi-mini-cart-checkout"
               href="<?php echo esc_url(wc_get_checkout_url()); ?>">
                Proceed to Checkout
            </a>

            <a class="tasnafi-mini-cart-view"
               href="<?php echo esc_url(wc_get_cart_url()); ?>">
                View Cart
            </a>
        </div>
    </aside>
    <?php
}
add_action('wp_footer', 'tasnafi_mini_cart_drawer_markup', 30);


/**
 * AJAX cart data response.
 */
function tasnafi_ajax_mini_cart_contents() {

    check_ajax_referer('tasnafi_mini_cart_nonce', 'nonce');

    if (!function_exists('WC') || !WC()->cart) {
        wp_send_json_error(array(
            'message' => 'Cart is currently unavailable.'
        ));
    }

    wp_send_json_success(tasnafi_mini_cart_get_response());
}

add_action('wp_ajax_tasnafi_get_mini_cart', 'tasnafi_ajax_mini_cart_contents');
add_action('wp_ajax_nopriv_tasnafi_get_mini_cart', 'tasnafi_ajax_mini_cart_contents');


/**
 * TASNAFI Phase 7.2 — Mini Cart AJAX actions
 */

function tasnafi_mini_cart_get_free_shipping_threshold() {

    if (!class_exists('WC_Shipping_Zones') || !function_exists('WC')) {
        return 0;
    }

    $customer = WC()->customer;
    $package = array(
        'destination' => array(
            'country'   => $customer ? $customer->get_shipping_country() : '',
            'state'     => $customer ? $customer->get_shipping_state() : '',
            'postcode'  => $customer ? $customer->get_shipping_postcode() : '',
            'city'      => $customer ? $customer->get_shipping_city() : '',
            'address'   => $customer ? $customer->get_shipping_address() : '',
            'address_2' => $customer ? $customer->get_shipping_address_2() : '',
        ),
    );

    $zone = WC_Shipping_Zones::get_zone_matching_package($package);
    $methods = $zone ? $zone->get_shipping_methods(true) : array();

    foreach ($methods as $method) {
        if (
            'free_shipping' === $method->id &&
            'yes' === $method->enabled &&
            isset($method->min_amount) &&
            (float) $method->min_amount > 0
        ) {
            return (float) $method->min_amount;
        }
    }

    return 0;
}

function tasnafi_mini_cart_get_response() {

    if (!function_exists('WC') || !WC()->cart) {
        return array(
            'html' => '',
            'count' => 0,
            'subtotal' => '',
            'shipping_threshold' => 0,
            'shipping_remaining' => 0,
            'shipping_percent' => 0,
            'shipping_message' => 'Your cart is empty.'
        );
    }

    ob_start();
    woocommerce_mini_cart();
    $html = ob_get_clean();

    $cart = WC()->cart;
    $threshold = tasnafi_mini_cart_get_free_shipping_threshold();

    // Cart subtotal after discounts, before shipping.
    $subtotal = max(
        0,
        (float) $cart->get_subtotal() - (float) $cart->get_discount_total()
    );

    $remaining = $threshold > 0
        ? max(0, $threshold - $subtotal)
        : 0;

    $percent = $threshold > 0
        ? min(100, ($subtotal / $threshold) * 100)
        : 0;

    if ($threshold <= 0) {
        $message = 'Free shipping is not currently configured.';
    } elseif ($remaining <= 0) {
        $message = 'You have unlocked free shipping!';
    } else {
        $message = sprintf(
            'Add %s more to unlock free shipping!',
            wc_price($remaining)
        );
    }

    return array(
        'html' => $html,
        'count' => $cart->get_cart_contents_count(),
        'subtotal' => $cart->get_cart_subtotal(),
        'shipping_threshold' => $threshold,
        'shipping_remaining' => $remaining,
        'shipping_percent' => round($percent, 2),
        'shipping_message' => $message
    );
}


/**
 * Update cart item quantity.
 */
function tasnafi_ajax_update_mini_cart_item() {

    check_ajax_referer('tasnafi_mini_cart_nonce', 'nonce');

    if (!function_exists('WC') || !WC()->cart) {
        wp_send_json_error(array('message' => 'Cart unavailable.'));
    }

    $cart_key = isset($_POST['cart_key'])
        ? wc_clean(wp_unslash($_POST['cart_key']))
        : '';

    $quantity = isset($_POST['quantity'])
        ? absint(wp_unslash($_POST['quantity']))
        : 1;

    $cart = WC()->cart;
    $cart_contents = $cart->get_cart();

    if (!$cart_key || !isset($cart_contents[$cart_key])) {
        wp_send_json_error(array('message' => 'Cart item not found.'));
    }

    if ($quantity < 1) {
        $cart->remove_cart_item($cart_key);
    } else {
        // Respect the product's maximum purchase quantity (stock, sold-individually, limits).
        $cart_item = $cart_contents[$cart_key];
        $max_qty   = (isset($cart_item['data']) && is_object($cart_item['data']) && method_exists($cart_item['data'], 'get_max_purchase_quantity'))
            ? (int) $cart_item['data']->get_max_purchase_quantity()
            : -1;
        if ($max_qty > 0 && $quantity > $max_qty) {
            wp_send_json_error(array('message' => sprintf(
                /* translators: %d: maximum quantity available */
                __('Only %d available for this item.', 'tasnafi'),
                $max_qty
            )));
        }
        // Same validation filter WooCommerce applies on the cart page.
        if (!apply_filters('woocommerce_update_cart_validation', true, $cart_key, $cart_item, $quantity)) {
            wp_send_json_error(array('message' => __('This quantity cannot be set for this item.', 'tasnafi')));
        }
        $cart->set_quantity($cart_key, $quantity, true);
    }

    $cart->calculate_totals();

    wp_send_json_success(tasnafi_mini_cart_get_response());
}
add_action('wp_ajax_tasnafi_update_mini_cart_item', 'tasnafi_ajax_update_mini_cart_item');
add_action('wp_ajax_nopriv_tasnafi_update_mini_cart_item', 'tasnafi_ajax_update_mini_cart_item');


/**
 * Remove cart item.
 */
function tasnafi_ajax_remove_mini_cart_item() {

    check_ajax_referer('tasnafi_mini_cart_nonce', 'nonce');

    if (!function_exists('WC') || !WC()->cart) {
        wp_send_json_error(array('message' => 'Cart unavailable.'));
    }

    $cart_key = isset($_POST['cart_key'])
        ? wc_clean(wp_unslash($_POST['cart_key']))
        : '';

    $cart = WC()->cart;
    $cart_contents = $cart->get_cart();

    if (!$cart_key || !isset($cart_contents[$cart_key])) {
        wp_send_json_error(array('message' => 'Cart item not found.'));
    }

    $cart->remove_cart_item($cart_key);
    $cart->calculate_totals();

    wp_send_json_success(tasnafi_mini_cart_get_response());
}
add_action('wp_ajax_tasnafi_remove_mini_cart_item', 'tasnafi_ajax_remove_mini_cart_item');
add_action('wp_ajax_nopriv_tasnafi_remove_mini_cart_item', 'tasnafi_ajax_remove_mini_cart_item');
