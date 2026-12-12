<?php
/**
 * TASNAFI Homepage — redesigned content only.
 * Header and footer are intentionally rendered by the existing theme files.
 */
get_header();
$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$hero_image = get_template_directory_uri() . '/assets/images/tasnafi-home-hero.png';
?>
<main id="primary" class="site-main tasnafi-home-redesign">

  <section class="tn-home-hero">
    <div class="container tn-hero-layout">
      <div class="tn-hero-copy">
        <p class="tn-kicker">A LITTLE LOVE FOR EVERY LITTLE ONE</p>
        <h1>Little moments.<br><em>Big love.</em></h1>
        <p class="tn-hero-intro">Discover thoughtful essentials for the little people who mean everything.</p>
        <div class="tn-hero-actions">
          <a class="tn-button tn-button-orange" href="<?php echo esc_url($shop_url); ?>">Shop the collection <span>→</span></a>
          <a class="tn-story-link" href="<?php echo esc_url(home_url('/our-story/')); ?>"><span class="tn-play">▶</span> Watch our story</a>
        </div>
        <div class="tn-hero-trust"><span>✓ Thoughtfully selected</span><span>✓ Made for little moments</span></div>
      </div>
      <div class="tn-hero-visual">
        <img src="<?php echo esc_url($hero_image); ?>" alt="<?php esc_attr_e('A happy baby cuddling a teddy bear in a warm nursery', 'tasnafi'); ?>">
        <span class="tn-image-note">LITTLE MOMENTS. ENDLESS LOVE.</span>
        <span class="tn-floating-note">For every<br><strong>little wonder</strong> ✦</span>
      </div>
    </div>
    <a class="tn-scroll-cue" href="#tn-collections">Scroll to explore <span>↓</span></a>
  </section>

  <section class="tn-promise-bar" aria-label="Shopping benefits">
    <div class="container tn-promise-grid">
      <div><span class="tn-promise-icon">♡</span><span><b>Thoughtfully selected</b><small>Chosen with care</small></span></div>
      <div><span class="tn-promise-icon">✦</span><span><b>Made for little moments</b><small>Everyday essentials</small></span></div>
      <div><span class="tn-promise-icon">↗</span><span><b>Worldwide shopping</b><small>USA · UK · Canada · Australia</small></span></div>
      <div><span class="tn-promise-icon">✓</span><span><b>Secure checkout</b><small>Shop with confidence</small></span></div>
    </div>
  </section>

  <section class="tn-collections section-space" id="tn-collections">
    <div class="container">
      <div class="tn-section-head">
        <div><p class="tn-kicker">EXPLORE OUR COLLECTIONS</p><h2>Shop by category</h2></div>
        <a class="tn-text-link" href="<?php echo esc_url($shop_url); ?>">View all categories <span>→</span></a>
      </div>
      <div class="tn-category-grid">
        <?php
        $tn_categories = array(
          array('slug'=>'newborn-essentials','title'=>'Newborn essentials','desc'=>'Soft starts for the first days.','tone'=>'peach','num'=>'01'),
          array('slug'=>'baby-clothing','title'=>'Baby clothing','desc'=>'Cozy pieces for every day.','tone'=>'blue','num'=>'02'),
          array('slug'=>'toys-play','title'=>'Toys & play','desc'=>'Little hands, big curiosity.','tone'=>'yellow','num'=>'03'),
          array('slug'=>'nursery-bedding','title'=>'Nursery & more','desc'=>'Calm corners for sleepy moments.','tone'=>'sage','num'=>'04'),
        );
        foreach ($tn_categories as $tn_cat) :
          $tn_term = get_term_by('slug', $tn_cat['slug'], 'product_cat');
          $tn_link = ($tn_term && !is_wp_error($tn_term)) ? get_term_link($tn_term) : $shop_url;
          $tn_thumb = ($tn_term && !is_wp_error($tn_term)) ? absint(get_term_meta($tn_term->term_id, 'thumbnail_id', true)) : 0;
          $tn_image = $tn_thumb ? wp_get_attachment_image_url($tn_thumb, 'large') : '';
        ?>
          <a class="tn-category-card tn-<?php echo esc_attr($tn_cat['tone']); ?>" href="<?php echo esc_url($tn_link); ?>">
            <span class="tn-category-number"><?php echo esc_html($tn_cat['num']); ?> / 04</span>
            <?php if ($tn_image) : ?><img src="<?php echo esc_url($tn_image); ?>" alt="<?php echo esc_attr($tn_cat['title']); ?>"><?php else : ?><span class="tn-category-art" aria-hidden="true"><?php echo esc_html(array('peach'=>'✳','blue'=>'♡','yellow'=>'✦','sage'=>'☼')[$tn_cat['tone']]); ?></span><?php endif; ?>
            <span class="tn-category-info"><b><?php echo esc_html($tn_cat['title']); ?></b><small><?php echo esc_html($tn_cat['desc']); ?></small><strong>Shop now <span>↗</span></strong></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="tn-story-band">
    <div class="container tn-story-layout">
      <div class="tn-story-emblem">t<span>.</span></div>
      <div><p class="tn-kicker">THE TASNAFI WAY</p><h2>For the little things<br>that mean everything.</h2><p>From first cuddles to everyday adventures, thoughtful pieces for every little milestone.</p></div>
      <a class="tn-button tn-button-light" href="<?php echo esc_url(home_url('/our-story/')); ?>">Our story <span>→</span></a>
    </div>
  </section>

  <section class="tn-favorites section-space">
    <div class="container">
      <div class="tn-section-head">
        <div><p class="tn-kicker">A FEW THINGS TO LOVE</p><h2>Little favorites</h2></div>
        <a class="tn-text-link" href="<?php echo esc_url($shop_url); ?>">Shop all products <span>→</span></a>
      </div>
      <?php if (class_exists('WooCommerce')) : ?>
        <?php echo do_shortcode('[products limit="8" columns="4" category="tasnafi-baby-kids" orderby="date" order="DESC" visibility="visible"]'); ?>
      <?php else : ?>
        <p>Our collection is coming soon.</p>
      <?php endif; ?>
    </div>
  </section>

  <section class="tn-shopping-confidence">
    <div class="container">
      <div class="tn-confidence-heading"><p class="tn-kicker">SHOP WITH CONFIDENCE</p><h2>From our door to yours.</h2><p>Thoughtful service at every step of your order.</p></div>
      <div class="tn-steps">
        <article><span>01</span><h3>Choose with care</h3><p>Browse thoughtfully selected essentials for your little one.</p></article>
        <article><span>02</span><h3>We prepare your order</h3><p>Your chosen items are carefully prepared for dispatch.</p></article>
        <article><span>03</span><h3>Track your delivery</h3><p>Follow your order with the tracking information provided.</p></article>
        <article><span>04</span><h3>Here to help</h3><p>Our team is here if you need help with your order.</p></article>
      </div>
    </div>
  </section>

  <?php
  // Show genuine approved customer reviews only; never display placeholder ratings.
  $tn_reviews = get_comments(array('status'=>'approve','type'=>'review','number'=>3,'orderby'=>'comment_date_gmt','order'=>'DESC'));
  if (!empty($tn_reviews)) :
  ?>
  <section class="tn-reviews section-space">
    <div class="container">
      <div class="tn-confidence-heading"><p class="tn-kicker">LOVED BY PARENTS</p><h2>Little words, big smiles.</h2></div>
      <div class="tn-review-grid">
        <?php foreach ($tn_reviews as $tn_review) :
          $tn_product = wc_get_product($tn_review->comment_post_ID);
          $tn_rating = (int) get_comment_meta($tn_review->comment_ID, 'rating', true);
        ?>
          <article class="tn-review-card">
            <?php if ($tn_rating) : ?><div class="tn-review-stars" aria-label="<?php echo esc_attr($tn_rating); ?> out of 5 stars"><?php echo esc_html(str_repeat('★', $tn_rating)); ?></div><?php endif; ?>
            <p>“<?php echo esc_html(wp_trim_words($tn_review->comment_content, 34)); ?>”</p>
            <b><?php echo esc_html($tn_review->comment_author); ?></b>
            <?php if ($tn_product) : ?><small>Bought: <?php echo esc_html($tn_product->get_name()); ?></small><?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="tn-newsletter">
    <div class="container tn-newsletter-inner">
      <p class="tn-kicker">A LITTLE NOTE FROM US</p><h2>Good things for little people.</h2>
      <p>Stay close for new arrivals, thoughtful finds and special offers.</p>
      <div class="tn-newsletter-form">
        <?php if (is_active_sidebar('footer-widgets')) : dynamic_sidebar('footer-widgets'); else : ?>
          <span>Add your email signup form in Appearance → Widgets.</span>
        <?php endif; ?>
      </div>
    </div>
  </section>

</main>
<?php get_footer(); ?>
