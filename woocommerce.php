<?php
// WooCommerce archive, cart, checkout, and account content are rendered through WooCommerce hooks.
get_header();
if (function_exists('woocommerce_content')) woocommerce_content();
get_footer();
?>
