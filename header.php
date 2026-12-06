<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="announcement-bar"><?php esc_html_e('Thoughtful finds for every little milestone.', 'tasnafi'); ?></div>
<header class="site-header">
  <div class="container header-inner">
    <div class="site-branding">
      <?php if (has_custom_logo()) : the_custom_logo(); else : ?>
        <a class="wordmark" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php bloginfo('name'); ?>">tasnafi<span>.</span></a>
      <?php endif; ?>
    </div>
    <button class="menu-toggle" aria-label="<?php esc_attr_e('Toggle menu', 'tasnafi'); ?>" aria-expanded="false"><span></span><span></span><span></span></button>
    <nav class="primary-navigation" aria-label="<?php esc_attr_e('Primary navigation', 'tasnafi'); ?>">
      <?php wp_nav_menu(array('theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'tasnafi_default_menu')); ?>
    </nav>
    <div class="header-actions">
      <a class="account-link" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : wp_login_url()); ?>"><?php esc_html_e('Account', 'tasnafi'); ?></a>
      <?php if (function_exists('wc_get_cart_url')) : ?>
        <a class="cart-pill" href="<?php echo esc_url(wc_get_cart_url()); ?>"><?php esc_html_e('Bag', 'tasnafi'); ?> <span class="cart-count"><?php echo esc_html(tasnafi_cart_count()); ?></span></a>
      <?php endif; ?>
    </div>
  </div>
</header>
