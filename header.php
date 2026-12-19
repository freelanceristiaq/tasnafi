<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
// Preserve integrations hooked to wp_body_open(), but strip accidental literal
// escaped newline sequences that some integrations may print as visible text.
ob_start();
wp_body_open();
$tasnafi_body_open_output = ob_get_clean();
if (is_string($tasnafi_body_open_output) && $tasnafi_body_open_output !== '') {
    $tasnafi_body_open_output = preg_replace('/(?:\\\\[rn]){2,}/', '', $tasnafi_body_open_output);
    echo $tasnafi_body_open_output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted WordPress hook output.
}
$tasnafi_cms = function_exists('tasnafi_cms_options') ? tasnafi_cms_options() : array();
?>
<?php if (!empty($tasnafi_cms['header_announcement_enabled'])) : ?>
<div class="tasnafi-topbar"><div class="container tasnafi-topbar-inner">
  <p class="tasnafi-shipping-announcement"><?php echo esc_html($tasnafi_cms['header_announcement_text'] ?? 'Free shipping on orders over $75'); ?></p>
  <?php if (class_exists('TASNAFI_Global_Commerce')) : $tgc=TASNAFI_Global_Commerce::instance(); $tgc_settings=$tgc->settings(); $tgc_markets=$tgc_settings['markets'] ?? array(); $tgc_current=(function_exists('tasnafi_country_current') && tasnafi_country_current()) ? tasnafi_country_current() : $tgc->current_market(); $tgc_flags=array('us'=>'🇺🇸','uk'=>'🇬🇧','ca'=>'🇨🇦','au'=>'🇦🇺'); ?>
  <form class="tasnafi-market-form" method="post" action="">
    <label class="screen-reader-text" for="tasnafi-market-select">Country and currency</label>
    <span class="tasnafi-market-flag" aria-hidden="true"><?php echo tasnafi_country_flag_svg($tgc_current); ?></span>
    <select id="tasnafi-market-select" name="tgc_market_select" aria-label="Choose country and currency" onchange="this.form.submit()">
      <?php foreach ($tgc_markets as $slug=>$market) : if (empty($market['enabled'])) continue; ?>
        <option value="<?php echo esc_attr($slug); ?>" <?php selected($tgc_current,$slug); ?>><?php echo esc_html($market['name'].' ('.$market['currency'].')'); ?></option>
      <?php endforeach; ?>
    </select>
    <noscript><button type="submit">Update</button></noscript>
  </form>
  <?php endif; ?>
</div></div>
<?php endif; ?>
<header class="site-header tasnafi-premium-header" id="site-header">
  <div class="container header-inner">
    <div class="site-branding">
      <?php if (has_custom_logo()) : the_custom_logo(); else : ?>
        <a class="wordmark" href="<?php echo esc_url(home_url('/')); ?>" aria-label="TASNAFI home"><span class="tasnafi-brand-mark" aria-hidden="true">✿</span> TASNAFI</a>
      <?php endif; ?>
    </div>

    <button class="menu-toggle" type="button"
      aria-label="<?php esc_attr_e('Open navigation menu', 'tasnafi'); ?>"
      aria-controls="primary-navigation" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>

    <nav class="primary-navigation" id="primary-navigation" aria-label="<?php esc_attr_e('Primary navigation', 'tasnafi'); ?>">
      <?php wp_nav_menu(array('theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'tasnafi_default_menu')); ?>
    </nav>


    <div class="header-actions tasnafi-header-icons">
      <a class="header-icon-link" href="<?php echo esc_url(home_url('/?s=&post_type=product')); ?>" aria-label="<?php esc_attr_e('Search products', 'tasnafi'); ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg>
      </a>
      <a class="header-icon-link" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : wp_login_url()); ?>" aria-label="<?php esc_attr_e('My account', 'tasnafi'); ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="7.5" r="4"></circle><path d="M4.5 21c.5-4.2 3.2-6.5 7.5-6.5s7 2.3 7.5 6.5"></path></svg>
      </a>
      <a class="header-icon-link header-wishlist-link" href="<?php echo esc_url(home_url('/wishlist/')); ?>" aria-label="<?php esc_attr_e('Wishlist', 'tasnafi'); ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6.1a4.8 4.8 0 0 1 8.8 2.7Z"></path></svg>
        <?php echo function_exists('tasnafi_header_wishlist_count') ? tasnafi_header_wishlist_count() : '<span class="header-count">0</span>'; ?>
      </a>
      <?php if (function_exists('wc_get_cart_url')) : ?>
        <a class="header-icon-link header-cart-link" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="<?php esc_attr_e('Shopping cart', 'tasnafi'); ?>">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 3h2l2.2 12.2a2 2 0 0 0 2 1.6h9.9a2 2 0 0 0 1.9-1.5L22 8H5"></path><circle cx="9" cy="21" r="1.2"></circle><circle cx="18" cy="21" r="1.2"></circle></svg>
          <span class="header-count cart-count"><?php echo esc_html(tasnafi_cart_count()); ?></span>
        </a>
      <?php endif; ?>
      <a class="tasnafi-header-shop-cta" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>">
        <?php echo esc_html($tasnafi_cms['header_shop_label'] ?? __('Shop now','tasnafi')); ?>
      </a>
    </div>
  </div>
</header>
