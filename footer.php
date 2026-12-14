<?php $tasnafi_cms = function_exists("tasnafi_cms_options") ? tasnafi_cms_options() : array(); ?>
<footer class="site-footer tasnafi-premium-footer">
  <div class="tasnafi-footer-benefits">
    <div class="container tasnafi-footer-benefits-inner">
      <div class="tasnafi-footer-benefit"><span class="tasnafi-benefit-icon" aria-hidden="true">↗</span><span><strong>Tracked delivery</strong><small>On every order, to your door</small></span></div>
      <div class="tasnafi-footer-benefit"><span class="tasnafi-benefit-icon" aria-hidden="true">↶</span><span><strong>Easy returns</strong><small>Clear returns and refunds</small></span></div>
      <div class="tasnafi-footer-benefit"><span class="tasnafi-benefit-icon" aria-hidden="true">♙</span><span><strong>Secure checkout</strong><small>Your details stay protected</small></span></div>
      <div class="tasnafi-footer-benefit"><span class="tasnafi-benefit-icon" aria-hidden="true">▱</span><span><strong>Friendly support</strong><small>We are here to help</small></span></div>
    </div>
  </div>
  <div class="container footer-grid">
    <div class="footer-brand">
      <a class="wordmark" href="<?php echo esc_url(home_url('/')); ?>">tasnafi<span>.</span></a>
      <p class="tagline"><?php echo esc_html($tasnafi_cms['footer_tagline'] ?? 'Little Moments, Endless Love.'); ?></p>
      <p><?php echo esc_html($tasnafi_cms['footer_description'] ?? __('Thoughtfully chosen essentials for the little moments and big memories.','tasnafi')); ?></p>
      <?php
      $tasnafi_social_links = $tasnafi_cms['social_links'] ?? array();
      $tasnafi_social_glyphs = array('facebook'=>'f','instagram'=>'◎','tiktok'=>'♪','youtube'=>'▶','pinterest'=>'p','x'=>'𝕏','linkedin'=>'in','snapchat'=>'👻','whatsapp'=>'◔','telegram'=>'➤');
      $tasnafi_social_labels = array('facebook'=>'Facebook','instagram'=>'Instagram','tiktok'=>'TikTok','youtube'=>'YouTube','pinterest'=>'Pinterest','x'=>'X','linkedin'=>'LinkedIn','snapchat'=>'Snapchat','whatsapp'=>'WhatsApp','telegram'=>'Telegram');
      $tasnafi_has_social_links = false;
      foreach($tasnafi_social_glyphs as $network=>$glyph) { if(!empty($tasnafi_social_links[$network]['enabled']) && !empty($tasnafi_social_links[$network]['url'])) { $tasnafi_has_social_links=true; break; } }
      ?>
      <?php if($tasnafi_has_social_links): ?><nav class="tasnafi-footer-social" aria-label="<?php esc_attr_e('Social media links','tasnafi'); ?>">
        <?php foreach($tasnafi_social_glyphs as $network=>$glyph): if(empty($tasnafi_social_links[$network]['enabled']) || empty($tasnafi_social_links[$network]['url'])) continue; ?>
          <a class="tasnafi-social-icon tasnafi-social-<?php echo esc_attr($network); ?>" href="<?php echo esc_url($tasnafi_social_links[$network]['url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($tasnafi_social_labels[$network]); ?>"><span aria-hidden="true"><?php echo esc_html($glyph); ?></span></a>
        <?php endforeach; ?>
      </nav><?php endif; ?>
    </div>
    <div><h3><?php esc_html_e('Explore', 'tasnafi'); ?></h3>
      <?php wp_nav_menu(array('theme_location' => 'footer', 'container' => false, 'fallback_cb' => 'tasnafi_footer_fallback')); ?>
    </div>
    <div><h3><?php esc_html_e('Help & Support', 'tasnafi'); ?></h3>
      <ul>
        <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact Us</a></li>
        <li><a href="<?php echo esc_url(home_url('/shipping-information/')); ?>">Shipping Information</a></li>
        <li><a href="<?php echo esc_url(home_url('/returns-refunds/')); ?>">Returns &amp; Refunds</a></li>
        <li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a></li>
      </ul>
    </div>
    <div class="tasnafi-footer-company"><h3><?php esc_html_e('Company', 'tasnafi'); ?></h3>
      <ul>
        <li><a href="<?php echo esc_url(home_url('/our-story/')); ?>"><?php esc_html_e('Our story', 'tasnafi'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php esc_html_e('Privacy Policy', 'tasnafi'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/terms-and-conditions/')); ?>"><?php esc_html_e('Terms & Conditions', 'tasnafi'); ?></a></li>
      </ul>
    </div>
    <div class="footer-signup" id="tasnafi-footer-newsletter"><h3><?php esc_html_e('Stay in the loop', 'tasnafi'); ?></h3>
      <p><?php esc_html_e('Get updates on new arrivals and little joys.', 'tasnafi'); ?></p>
      <?php if (is_active_sidebar('footer-widgets')) : dynamic_sidebar('footer-widgets'); else : ?>
        <p class="small-note"><?php esc_html_e('Add your email signup form in Appearance → Widgets → Footer Newsletter / Widgets.', 'tasnafi'); ?></p>
      <?php endif; ?>
    </div>
  </div>
  <div class="tasnafi-footer-trust">
    <div class="container tasnafi-footer-trust-inner">
      <div class="tasnafi-footer-payment-copy">
        <strong><?php esc_html_e('Secure payments', 'tasnafi'); ?></strong>
        <span><?php esc_html_e('Your checkout is protected', 'tasnafi'); ?></span>
      </div>
      <div class="tasnafi-payment-methods" aria-label="<?php esc_attr_e('Payment methods configured for the store', 'tasnafi'); ?>">
        <?php $tasnafi_payments = $tasnafi_cms['footer_payment_methods'] ?? array('gpay','paypal','visa','mastercard','amex'); ?>
        <?php if (in_array('gpay',$tasnafi_payments,true)) : ?><span class="tasnafi-payment-logo payment-gpay" aria-label="Google Pay"><b>G</b><span>Pay</span></span><?php endif; ?>
        <?php if (in_array('paypal',$tasnafi_payments,true)) : ?><span class="tasnafi-payment-logo payment-paypal" aria-label="PayPal"><b>Pay</b><strong>Pal</strong></span><?php endif; ?>
        <?php if (in_array('visa',$tasnafi_payments,true)) : ?><span class="tasnafi-payment-logo payment-visa" aria-label="Visa">VISA</span><?php endif; ?>
        <?php if (in_array('mastercard',$tasnafi_payments,true)) : ?><span class="tasnafi-payment-logo payment-mastercard" aria-label="Mastercard"><i></i><b>mastercard</b></span><?php endif; ?>
        <?php if (in_array('amex',$tasnafi_payments,true)) : ?><span class="tasnafi-payment-logo payment-amex" aria-label="American Express">AMEX</span><?php endif; ?>
      </div>
      <div class="tasnafi-footer-security">
        <span class="tasnafi-security-icon" aria-hidden="true">✓</span>
        <span><?php esc_html_e('Safe & secure checkout', 'tasnafi'); ?></span>
      </div>
    </div>
  </div>
  <div class="footer-bottom"><div class="container tasnafi-footer-bottom-inner">
    <span>© <?php echo esc_html(date_i18n('Y')); ?> TASNAFI. <?php esc_html_e('Made with love for little moments.', 'tasnafi'); ?></span>
    <span class="tasnafi-footer-legal">
      <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php esc_html_e('Privacy', 'tasnafi'); ?></a>
      <a href="<?php echo esc_url(home_url('/terms-and-conditions/')); ?>"><?php esc_html_e('Terms', 'tasnafi'); ?></a>
    </span>
  </div></div>
  <div class="tasnafi-footer-watermark" aria-hidden="true">tasnafi<span>.</span></div>
</footer>

<?php
$tasnafi_claims_page = get_page_by_path('claims');
$tasnafi_rewards_page = get_page_by_path('rewards');
$tasnafi_claims_url = $tasnafi_claims_page ? get_permalink($tasnafi_claims_page) : (function_exists('wc_get_account_endpoint_url') ? wc_get_account_endpoint_url('orders') : home_url('/my-account/'));
$tasnafi_rewards_url = $tasnafi_rewards_page ? get_permalink($tasnafi_rewards_page) : home_url('/wishlist/');
?>

<nav class="tasnafi-mobile-dock" aria-label="<?php esc_attr_e('Mobile quick navigation', 'tasnafi'); ?>">
  <a class="tasnafi-dock-item <?php echo is_front_page() ? 'is-active' : ''; ?>" href="<?php echo esc_url(home_url('/')); ?>" <?php echo is_front_page() ? 'aria-current="page"' : ''; ?>>
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"></path></svg>
    <span><?php esc_html_e('Home', 'tasnafi'); ?></span>
  </a>
  <a class="tasnafi-dock-item" href="<?php echo esc_url($tasnafi_claims_url); ?>">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5 6.5 4h11L20 7.5v12a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 19.5z"></path><path d="M4 8h16M8 4l-1 4m9-4 1 4"></path></svg>
    <span><?php esc_html_e('Claims', 'tasnafi'); ?></span>
  </a>
  <a class="tasnafi-dock-item" href="<?php echo esc_url($tasnafi_rewards_url); ?>">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10h18v11H3zM2 6h20v4H2zM12 6v15M12 6H7.5a2.5 2.5 0 1 1 2.4-3.2C10.5 4.4 12 6 12 6Zm0 0h4.5a2.5 2.5 0 1 0-2.4-3.2C13.5 4.4 12 6 12 6Z"></path></svg>
    <span><?php esc_html_e('Rewards', 'tasnafi'); ?></span>
  </a>
  <button class="tasnafi-dock-item tasnafi-dock-more" type="button" aria-controls="primary-navigation" aria-expanded="false">
    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="5" cy="12" r="1.7"></circle><circle cx="12" cy="12" r="1.7"></circle><circle cx="19" cy="12" r="1.7"></circle></svg>
    <span><?php esc_html_e('More', 'tasnafi'); ?></span>
  </button>
</nav>

<button class="tasnafi-back-to-top" type="button" aria-label="<?php esc_attr_e('Back to top', 'tasnafi'); ?>">
  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 14 6-6 6 6"></path></svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
