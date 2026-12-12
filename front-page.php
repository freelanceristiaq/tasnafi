<?php
/**
 * TASNAFI homepage — rebuilt from the supplied desktop HTML reference.
 * Header and footer are intentionally rendered by the existing theme files.
 */
get_header();
$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$story_url = home_url('/our-story/');
$hero_id = absint(get_theme_mod('tasnafi_hero_image_id', 0));
$hero_url = $hero_id ? wp_get_attachment_image_url($hero_id, 'full') : get_theme_mod('tasnafi_hero_image', '');
$category_data = array(
    array('slug' => 'newborn-essentials', 'title' => 'Newborn essentials', 'copy' => 'Soft starts for the first days.', 'tone' => 'peach', 'number' => '01', 'symbol' => '✳'),
    array('slug' => 'baby-clothing', 'title' => 'Baby clothing', 'copy' => 'Cozy pieces for every day.', 'tone' => 'blue', 'number' => '02', 'symbol' => '♡'),
    array('slug' => 'toys-play', 'title' => 'Toys & play', 'copy' => 'Little hands, big curiosity.', 'tone' => 'butter', 'number' => '03', 'symbol' => '✦'),
    array('slug' => 'nursery-bedding', 'title' => 'Nursery & more', 'copy' => 'Calm corners for sleepy moments.', 'tone' => 'sage', 'number' => '04', 'symbol' => '☼'),
);
?>
<main id="primary" class="site-main tasnafi-home">
  <section class="ts-source-hero" aria-label="TASNAFI introduction">
    <div class="ts-source-hero-sticky">
      <div class="ts-source-hero-clip">
        <div class="ts-source-hero-zoom">
          <img src="<?php echo esc_url($hero_url ? $hero_url : get_template_directory_uri() . '/assets/images/tasnafi-home-hero.png'); ?>" alt="<?php echo esc_attr(get_theme_mod('tasnafi_hero_image_alt', 'TASNAFI baby and kids collection')); ?>" loading="eager" fetchpriority="high">
        </div>
        <div class="ts-source-hero-shade"></div>
      </div>

      <div class="ts-source-hero-copy">
        <div class="ts-source-hero-copy-item ts-source-hero-eyebrow">A LITTLE LOVE FOR EVERY LITTLE ONE.</div>
        <h1><span class="ts-source-hero-line-one">Little moments.</span><span class="ts-source-hero-line-two">Big <span class="ts-source-hero-love">love.<svg viewBox="0 0 100 14" preserveAspectRatio="none" aria-hidden="true"><path d="M2 9C30 2 70 2 98 8" fill="none" stroke="#FF5A00" stroke-width="4" stroke-linecap="round"></path></svg></span></span></h1>
        <div class="ts-source-hero-copy-item">
          <p>Discover thoughtful essentials for the little people who mean everything.</p>
          <div class="ts-source-hero-actions">
            <a class="ts-source-hero-pill ts-source-hero-primary" href="<?php echo esc_url($shop_url); ?>">Shop the collection</a>
            <a class="ts-source-hero-pill ts-source-hero-secondary" href="<?php echo esc_url($story_url); ?>">
              <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M10 8l6 4-6 4z" fill="#FF5A00"></path></svg>
              Watch our story
            </a>
          </div>
          <div class="ts-source-hero-benefits">
            <div><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 20s-8-5-8-11a4.5 4.5 0 018-2.5A4.5 4.5 0 0120 9c0 6-8 11-8 11z"></path></svg><span><b>Thoughtful finds</b><small>Selected with care</small></span></div>
            <div><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3l2.5 6.5L21 12l-6.5 2.5L12 21l-2.5-6.5L3 12l6.5-2.5z"></path></svg><span><b>Little details</b><small>Made for everyday life</small></span></div>
            <div><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"></path></svg><span><b>Worldwide shipping</b><small>USA, UK, Canada, Australia</small></span></div>
          </div>
        </div>
      </div>

      <div class="ts-source-hero-card">
        <div>LITTLE THINGS</div><strong>made with love<span>.</span></strong>
      </div>
      <svg class="ts-source-hero-heart" viewBox="0 0 70 90" fill="none" aria-hidden="true"><path d="M35 40C20 22 6 28 8 42c2 14 22 22 27 22s25-8 27-22c2-14-12-20-27-2z" stroke="#FF5A00" stroke-width="3" stroke-linecap="round"></path><path d="M35 64c-8 10 6 14 0 24" stroke="#FF5A00" stroke-width="3" stroke-linecap="round"></path></svg>
      <div class="ts-source-hero-finale">
        <div>THE TASNAFI PROMISE</div>
        <h2>Thoughtfully chosen essentials for the little moments and big memories.</h2>
        <a class="ts-source-hero-pill ts-source-hero-primary" href="<?php echo esc_url($shop_url); ?>">Shop the collection</a>
      </div>
      <div class="ts-source-hero-hint"> <span class="ts-source-hero-mouse"></span><span>Scroll to explore</span></div>
      <div class="ts-source-hero-progress"></div>
    </div>
  </section>

  <div class="ts-ticker" aria-label="TASNAFI shopping benefits"><div class="ts-track" aria-hidden="true"><?php for ($i = 0; $i < 2; $i++) : ?><span>Tracked delivery worldwide</span><i></i><span>Thoughtfully selected</span><i></i><span>Made for little moments</span><i></i><span>Easy help when you need it</span><i></i><span>Secure checkout</span><i></i><?php endfor; ?></div></div>

  <section class="ts-story-intro ts-section-pad" id="tasnafi-story">
    <p class="ts-eyebrow ts-rise">THE TASNAFI WAY</p>
    <h2 class="ts-fill">For the little things that mean everything.</h2>
    <p class="ts-story-lead ts-rise">From first cuddles to everyday adventures, thoughtful pieces for every little milestone.</p>
  </section>

  <section class="ts-categories ts-section-pad">
    <div class="ts-section-head ts-rise"><div><p class="ts-eyebrow">EXPLORE OUR COLLECTIONS</p><h2>Shop by category</h2></div><a class="ts-text-link" href="<?php echo esc_url($shop_url); ?>">View all categories <span>↗</span></a></div>
    <div class="ts-category-stack">
      <?php foreach ($category_data as $index => $cat) :
        $term = get_term_by('slug', $cat['slug'], 'product_cat');
        $term_url = ($term && !is_wp_error($term)) ? get_term_link($term) : $shop_url;
        $thumb_id = ($term && !is_wp_error($term)) ? absint(get_term_meta($term->term_id, 'thumbnail_id', true)) : 0;
      ?>
        <a class="ts-category-card ts-tone-<?php echo esc_attr($cat['tone']); ?> ts-card-<?php echo esc_attr($index + 1); ?>" href="<?php echo esc_url($term_url); ?>">
          <div class="ts-category-copy"><span class="ts-category-number"><?php echo esc_html($cat['number']); ?> / 04</span><h3><?php echo esc_html($cat['title']); ?></h3><p><?php echo esc_html($cat['copy']); ?></p><span class="ts-category-link">Explore collection <b>↗</b></span></div>
          <div class="ts-category-image"><?php if ($thumb_id) { echo wp_get_attachment_image($thumb_id, 'large', false, array('alt' => esc_attr($cat['title']), 'loading' => 'lazy')); } else { ?><span class="ts-category-symbol" aria-hidden="true"><?php echo esc_html($cat['symbol']); ?></span><?php } ?></div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="ts-promise ts-rise">
    <div class="ts-promise-copy"><p class="ts-eyebrow">THE TASNAFI PROMISE</p><h2>A thoughtful start for every little one.</h2><p>Practical, thoughtfully designed essentials for every stage of early childhood.</p><a class="ts-button ts-button-dark" href="<?php echo esc_url($story_url); ?>">Learn more <span>↗</span></a></div>
    <div class="ts-promise-art" aria-hidden="true"><span class="ts-promise-orb"></span><span class="ts-promise-arch"></span><span class="ts-promise-stamp">MADE FOR<br><b>LITTLE LOVE</b></span></div>
  </section>

  <section class="ts-favorites ts-section-pad">
    <div class="ts-section-head ts-rise"><div><p class="ts-eyebrow">A FEW THINGS TO LOVE</p><h2>Little favorites</h2></div><a class="ts-text-link" href="<?php echo esc_url($shop_url); ?>">Shop all products <span>↗</span></a></div>
    <?php if (class_exists('WooCommerce')) : ?>
      <?php echo do_shortcode('[products limit="8" columns="4" category="tasnafi-baby-kids" orderby="date" order="DESC" visibility="visible"]'); ?>
    <?php else : ?><p>Our products will be available here soon.</p><?php endif; ?>
  </section>

  <section class="ts-confidence ts-section-pad">
    <div class="ts-confidence-heading ts-rise"><p class="ts-eyebrow">SHOP WITH CONFIDENCE</p><h2>From our door<br>to yours.</h2></div>
    <div class="ts-confidence-steps"><article class="ts-rise"><span>01</span><h3>Choose with care</h3><p>Find thoughtful pieces made for little lives and everyday moments.</p></article><article class="ts-rise"><span>02</span><h3>We prepare your order</h3><p>We carefully prepare your selected essentials for their journey.</p></article><article class="ts-rise"><span>03</span><h3>Track to your door</h3><p>Follow your delivery with the tracking details provided for your order.</p></article><article class="ts-rise"><span>04</span><h3>Here to help</h3><p>Need a hand? Get in touch with our team and we’ll be happy to help.</p></article></div>
  </section>

  <section class="ts-marquee-panel"><div class="ts-marquee-track" aria-hidden="true"><span>Little Moments, Endless Love</span><i>✦</i><span>Little Moments, Endless Love</span><i>✦</i></div><div class="ts-marquee-bottom"><p>Thoughtfully chosen essentials for the little moments and big memories.</p><a class="ts-button ts-button-light" href="<?php echo esc_url($story_url); ?>">Our story <span>↗</span></a></div></section>

  <?php
  $approved_reviews = function_exists('get_comments') ? get_comments(array('status' => 'approve', 'type' => 'review', 'number' => 3, 'orderby' => 'comment_date_gmt', 'order' => 'DESC')) : array();
  if (!empty($approved_reviews)) : ?>
    <section class="ts-reviews ts-section-pad"><div class="ts-section-head ts-rise"><div><p class="ts-eyebrow">LOVED BY PARENTS</p><h2>Little words, big smiles.</h2></div></div><div class="ts-review-grid">
      <?php foreach ($approved_reviews as $review) : $product = wc_get_product($review->comment_post_ID); $rating = absint(get_comment_meta($review->comment_ID, 'rating', true)); ?>
        <article class="ts-review-card"><div class="ts-review-stars" aria-label="<?php echo esc_attr(sprintf(__('%d out of 5 stars', 'tasnafi'), $rating)); ?>"><?php echo $rating ? esc_html(str_repeat('★', min(5, $rating))) : ''; ?></div><p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($review->comment_content), 34)); ?></p><strong><?php echo esc_html($review->comment_author); ?></strong><?php if ($product) : ?><small><?php echo esc_html($product->get_name()); ?></small><?php endif; ?></article>
      <?php endforeach; ?>
    </div></section>
  <?php endif; ?>

  <section class="ts-social ts-section-pad"><div class="ts-section-head ts-rise"><div><p class="ts-eyebrow">LITTLE MOMENTS, SHARED</p><h2>Follow along.</h2></div></div><div class="ts-social-note"><span>♡</span><p>Tag your little moments and share the joy with the TASNAFI community.</p></div></section>

  <section class="ts-newsletter ts-section-pad"><p class="ts-eyebrow">A LITTLE NOTE FROM US</p><h2>Good things for<br>little people.</h2><p>Stay close for new arrivals, thoughtful finds and special offers.</p><a class="ts-button ts-button-dark" href="#tasnafi-footer-newsletter">Stay in touch <span>↓</span></a></section>
</main>
<?php get_footer(); ?>
