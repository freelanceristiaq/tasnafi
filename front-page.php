<?php get_header(); ?>
<main id="primary" class="site-main">
<section class="hero-section">
  <div class="container hero-grid">
    <div class="hero-copy">
      <p class="eyebrow"><?php echo esc_html(tasnafi_get_theme_mod_text('tasnafi_eyebrow', 'A LITTLE LOVE FOR EVERY LITTLE ONE.')); ?></p>
      <h1><?php echo esc_html(tasnafi_get_theme_mod_text('tasnafi_hero_title', 'Little moments. Big love.')); ?></h1>
      <p class="hero-description"><?php echo esc_html(tasnafi_get_theme_mod_text('tasnafi_hero_text', 'Discover thoughtful essentials for the little people who mean everything.')); ?></p>
      <a class="button button-primary" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>"><?php echo esc_html(tasnafi_get_theme_mod_text('tasnafi_hero_button', 'Shop the collection')); ?> <span aria-hidden="true">→</span></a>
      <div class="hero-notes"><span>✓ Thoughtfully selected</span><span>✓ Made for little moments</span></div>
    </div>
    <div class="hero-art">
      <?php
      $hero_id = absint(get_theme_mod('tasnafi_hero_image_id', 0));
      $hero_url = $hero_id ? wp_get_attachment_image_url($hero_id, 'large') : get_theme_mod('tasnafi_hero_image', '');
      if ($hero_url) : ?>
        <img src="<?php echo esc_url($hero_url); ?>" alt="<?php esc_attr_e('TASNAFI baby and kids collection', 'tasnafi'); ?>">
      <?php else : ?>
        <div class="hero-graphic" aria-label="Made with love"><div class="hero-orb"></div><div class="hero-note"><small>LITTLE THINGS</small><strong>made with<br>love<span>.</span></strong></div><div class="hero-caption">LITTLE MOMENTS. ENDLESS LOVE.</div><div class="hero-sticker">For every<br><b>little wonder</b> ✦</div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="benefits-strip"><div class="container benefits-grid">
  <div><span class="benefit-icon">♡</span><span><b>Thoughtful finds</b><small>Selected with care</small></span></div>
  <div><span class="benefit-icon">✦</span><span><b>Little details</b><small>Made for everyday life</small></span></div>
  <div><span class="benefit-icon">↗</span><span><b>Worldwide shopping</b><small>Shipping where available</small></span></div>
</div></section>

<section class="category-section section-space"><div class="container">
  <div class="section-heading"><div><p class="eyebrow">FIND THEIR NEW FAVORITES</p><h2>Shop by category</h2></div><a class="text-link" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>">Explore all <span>→</span></a></div>
  <div class="category-grid">
  <?php
  $categories = array(
    array('slug'=>'newborn-essentials','name'=>'Newborn essentials','class'=>'peach','symbol'=>'✳'),
    array('slug'=>'baby-clothing','name'=>'Baby clothing','class'=>'blue','symbol'=>'♡'),
    array('slug'=>'toys-play','name'=>'Toys & play','class'=>'yellow','symbol'=>'✦'),
    array('slug'=>'nursery-bedding','name'=>'Nursery & more','class'=>'sage','symbol'=>'☼'),
  );
  foreach ($categories as $cat) :
    $term = get_term_by('slug', $cat['slug'], 'product_cat');
    $url = ($term && !is_wp_error($term)) ? get_term_link($term) : (function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/'));
  ?>
    <a class="category-card <?php echo esc_attr($cat['class']); ?>" href="<?php echo esc_url($url); ?>">
      <span class="category-symbol"><?php echo esc_html($cat['symbol']); ?></span><span class="category-name"><?php echo esc_html($cat['name']); ?></span><span class="category-arrow">↗</span>
    </a>
  <?php endforeach; ?>
  </div>
</div></section>

<section class="favorites-section section-space"><div class="container">
  <div class="section-heading"><div><p class="eyebrow">A FEW THINGS TO LOVE</p><h2>Little favorites</h2></div><a class="text-link" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>">Shop all products <span>→</span></a></div>
  <?php if (class_exists('WooCommerce')) : ?>
    <?php echo do_shortcode('[products limit="8" columns="4" category="tasnafi-baby-kids" orderby="date" order="DESC" visibility="visible"]'); ?>
  <?php else : ?>
    <p class="notice-inline"><?php esc_html_e('Activate WooCommerce to display products here.', 'tasnafi'); ?></p>
  <?php endif; ?>
</div></section>

<section class="story-banner"><div class="container story-inner"><div class="story-mark">t<span>.</span></div><div><p class="eyebrow">THE TASNAFI WAY</p><h2><?php echo esc_html(tasnafi_get_theme_mod_text('tasnafi_story_title', 'For the little things that mean everything.')); ?></h2><p><?php echo esc_html(tasnafi_get_theme_mod_text('tasnafi_story_text', 'From first cuddles to everyday adventures, discover thoughtful pieces for every little milestone.')); ?></p></div><a class="button button-light" href="<?php echo esc_url(home_url('/our-story/')); ?>">Our story <span>→</span></a></div></section>

<section class="newsletter-section"><div class="container newsletter-inner"><p class="eyebrow">A LITTLE NOTE FROM US</p><h2><?php echo esc_html(tasnafi_get_theme_mod_text('tasnafi_newsletter_title', 'Good things for little people.')); ?></h2><p><?php echo esc_html(tasnafi_get_theme_mod_text('tasnafi_newsletter_text', 'Stay close for new arrivals, thoughtful finds and special offers.')); ?></p><div class="newsletter-widget"><?php if (is_active_sidebar('footer-widgets')) : dynamic_sidebar('footer-widgets'); else : ?><span>Add your preferred email marketing form in Appearance → Widgets.</span><?php endif; ?></div></div></section>
</main>
<?php get_footer(); ?>
