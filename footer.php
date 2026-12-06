<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand">
      <a class="wordmark" href="<?php echo esc_url(home_url('/')); ?>">tasnafi<span>.</span></a>
      <p class="tagline">Little Moments, Endless Love.</p>
      <p><?php esc_html_e('Thoughtfully chosen essentials for the little moments and big memories.', 'tasnafi'); ?></p>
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
    <div class="footer-signup"><h3><?php esc_html_e('Stay in the loop', 'tasnafi'); ?></h3>
      <p><?php esc_html_e('Get updates on new arrivals and little joys.', 'tasnafi'); ?></p>
      <?php if (is_active_sidebar('footer-widgets')) : dynamic_sidebar('footer-widgets'); else : ?>
        <p class="small-note"><?php esc_html_e('Add your email signup form in Appearance → Widgets → Footer Newsletter / Widgets.', 'tasnafi'); ?></p>
      <?php endif; ?>
    </div>
  </div>
  <div class="footer-bottom"><div class="container">© <?php echo esc_html(date_i18n('Y')); ?> TASNAFI. <?php esc_html_e('Made with love for little moments.', 'tasnafi'); ?></div></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
