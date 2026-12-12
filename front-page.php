<?php
/**
 * TASNAFI homepage — rebuilt from the supplied desktop HTML reference.
 * Header and footer are intentionally rendered by the existing theme files.
 */
get_header();
$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$story_page = get_page_by_path('our-story');
$story_url = $story_page ? get_permalink($story_page) : '#tasnafi-story';
$hero_id = absint(get_theme_mod('tasnafi_hero_image_id', 0));
$hero_url = $hero_id ? wp_get_attachment_image_url($hero_id, 'full') : 'https://freelanceristiaq.com/tasnafi/wp-content/uploads/2026/12/hero-img.png';
$category_data = array(
    array('slug' => 'newborn-essentials', 'title' => 'Newborn essentials', 'copy' => 'Soft starts for the first days.', 'tone' => 'peach', 'number' => '01', 'symbol' => '✳'),
    array('slug' => 'baby-clothing', 'title' => 'Baby clothing', 'copy' => 'Cozy pieces for every day.', 'tone' => 'blue', 'number' => '02', 'symbol' => '♡'),
    array('slug' => 'toys-play', 'title' => 'Toys & play', 'copy' => 'Little hands, big curiosity.', 'tone' => 'butter', 'number' => '03', 'symbol' => '✦'),
    array('slug' => 'nursery-bedding', 'title' => 'Nursery & more', 'copy' => 'Calm corners for sleepy moments.', 'tone' => 'sage', 'number' => '04', 'symbol' => '☼'),
);
?>
<main id="primary" class="site-main tasnafi-home">
  <section class="ts-hero" aria-label="TASNAFI introduction">
    <div class="ts-hero-sticky">
      <div class="ts-hero-copy">
        <p class="ts-eyebrow ts-l1">A LITTLE LOVE FOR EVERY LITTLE ONE.</p>
        <h1 class="ts-l2">Little moments.<br>Big <span>love.</span></h1>
        <p class="ts-hero-description ts-copy">Thoughtfully chosen essentials for the little people who mean everything. Made for first cuddles, everyday adventures and all the moments in between.</p>
        <div class="ts-hero-actions ts-copy"><a class="ts-button ts-button-dark ts-hero-shop-button" href="<?php echo esc_url($shop_url); ?>">Shop the collection</a><a class="ts-hero-story-button" href="<?php echo esc_url($story_url); ?>"><span aria-hidden="true">▷</span> Watch our story</a></div>
        <div class="ts-hero-benefits ts-l1"><div><i aria-hidden="true">♡</i><span><b>Thoughtful finds</b><small>Selected with care</small></span></div><div><i aria-hidden="true">✧</i><span><b>Little details</b><small>Made for everyday life</small></span></div><div><i aria-hidden="true">◎</i><span><b>Worldwide shipping</b><small>USA, UK, Canada, Australia</small></span></div></div>
      </div>
      <div class="ts-hero-visual">
        <div class="ts-hero-photo ts-clip">
          <?php if ($hero_url) : ?><img class="ts-zoom" src="<?php echo esc_url($hero_url); ?>" alt="TASNAFI baby and kids collection" /><?php else : ?>
            <div class="ts-hero-artwork ts-zoom"><span class="ts-art-sun"></span><span class="ts-art-arch"></span><span class="ts-art-label">made with<br><strong>love.</strong></span><span class="ts-art-caption">LITTLE MOMENTS · ENDLESS LOVE</span></div>
          <?php endif; ?>
          <div class="ts-photo-shade"></div>
        </div>
        <div class="ts-floating-note ts-crd">A little something<br><strong>for your little one</strong> <span>✦</span></div>
        <div class="ts-heart ts-ht" aria-hidden="true">♡</div>
      </div>
      <div class="ts-scroll-hint">SCROLL TO DISCOVER <span>↓</span></div>
      <div class="ts-progress"><span></span></div>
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
        if (!$term || is_wp_error($term)) {
            $term = get_term_by('name', $cat['title'], 'product_cat');
        }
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
      <?php
        // Keep this section connected to the live WooCommerce catalogue.
        // Use the existing TASNAFI category when available; otherwise show
        // the latest published products rather than rendering an empty rail.
        $favorites_category = get_term_by('slug', 'tasnafi-baby-kids', 'product_cat');
        $favorites_shortcode = ($favorites_category && !is_wp_error($favorites_category))
            ? '[products limit="8" columns="4" category="tasnafi-baby-kids" orderby="date" order="DESC" visibility="visible"]'
            : '[products limit="8" columns="4" orderby="date" order="DESC" visibility="visible"]';
        echo do_shortcode($favorites_shortcode);
        ?>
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

  <section class="ts-newsletter ts-section-pad"><p class="ts-eyebrow">A LITTLE NOTE FROM US</p><h2>Good things for<br>little people.</h2><p>Stay close for new arrivals, thoughtful finds and special offers.</p><a class="ts-button ts-button-dark" href="#colophon">Stay in touch <span>↓</span></a></section>
</main>
<?php get_footer(); ?>
