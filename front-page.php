<?php
/**
 * TASNAFI homepage — rebuilt from the supplied desktop HTML reference.
 * Header and footer are intentionally rendered by the existing theme files.
 */
get_header();
$cms = tasnafi_cms_options();
$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$story_url = home_url('/our-story/');
$hero_id = absint($cms['hero_image_id']) ?: absint(get_theme_mod('tasnafi_hero_image_id', 0));
$hero_url = $hero_id ? wp_get_attachment_image_url($hero_id, 'full') : get_theme_mod('tasnafi_hero_image', '');
if (!$hero_url) $hero_url = get_template_directory_uri() . '/assets/images/tasnafi-home-hero.png';
$category_data = $cms['categories'];

?>
<main id="primary" class="site-main tasnafi-home">
  <?php $tasnafi_section_html=array(); ob_start(); ?>
  <section class="ts-source-hero" aria-label="<?php echo esc_attr($cms["hero_eyebrow"]); ?>">
    <div class="ts-source-hero-sticky">
      <div class="ts-source-hero-clip">
        <div class="ts-source-hero-zoom">
          <img src="<?php echo esc_url($hero_url); ?>" alt="<?php echo esc_attr($cms["hero_alt"]); ?>" loading="eager" fetchpriority="high" decoding="async">
        </div>
        <div class="ts-source-hero-shade"></div>
      </div>

      <div class="ts-source-hero-copy">
        <div class="ts-source-hero-copy-item ts-source-hero-eyebrow"><?php echo esc_html($cms["hero_eyebrow"]); ?></div>
        <h1><span class="ts-source-hero-line-one"><?php echo esc_html($cms["hero_title_one"]); ?></span><span class="ts-source-hero-line-two"><?php echo esc_html($cms["hero_title_two"]); ?> <span class="ts-source-hero-love"><?php echo esc_html($cms["hero_love"]); ?><svg viewBox="0 0 100 14" preserveAspectRatio="none" aria-hidden="true"><path d="M2 9C30 2 70 2 98 8" fill="none" stroke="#FF5A00" stroke-width="4" stroke-linecap="round"></path></svg></span></span></h1>
        <div class="ts-source-hero-copy-item">
          <p><?php echo esc_html($cms["hero_description"]); ?></p>
          <div class="ts-source-hero-actions">
            <a class="ts-source-hero-pill ts-source-hero-primary" href="<?php echo tasnafi_cms_url($cms["hero_primary_url"], $shop_url); ?>"><?php echo esc_html($cms["hero_primary_label"]); ?></a>
            <a class="ts-source-hero-pill ts-source-hero-secondary" href="<?php echo tasnafi_cms_url($cms["hero_secondary_url"], $story_url); ?>">
              <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M10 8l6 4-6 4z" fill="#FF5A00"></path></svg>
              <?php echo esc_html($cms['hero_secondary_label']); ?>
            </a>
          </div>
          <div class="ts-source-hero-benefits">
            <?php foreach ($cms['hero_benefits'] as $benefit) : ?>
              <div><span><b><?php echo esc_html($benefit['title']); ?></b><small><?php echo esc_html($benefit['copy']); ?></small></span></div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="ts-source-hero-card">
        <div>LITTLE THINGS</div><strong>made with love<span>.</span></strong>
      </div>
      <svg class="ts-source-hero-heart" viewBox="0 0 70 90" fill="none" aria-hidden="true"><path d="M35 40C20 22 6 28 8 42c2 14 22 22 27 22s25-8 27-22c2-14-12-20-27-2z" stroke="#FF5A00" stroke-width="3" stroke-linecap="round"></path><path d="M35 64c-8 10 6 14 0 24" stroke="#FF5A00" stroke-width="3" stroke-linecap="round"></path></svg>
      <div class="ts-source-hero-finale">
        <div><?php echo esc_html($cms["promise_eyebrow"]); ?></div>
        <h2><?php echo esc_html($cms["promise_title"]); ?></h2>
        <a class="ts-source-hero-pill ts-source-hero-primary" href="<?php echo tasnafi_cms_url($cms["promise_url"], $story_url); ?>"><?php echo esc_html($cms["promise_button"]); ?></a>
      </div>
      <div class="ts-source-hero-hint"> <span class="ts-source-hero-mouse"></span><span>Scroll to explore</span></div>
      <div class="ts-source-hero-progress"></div>
    </div>
  </section>

  <?php $tasnafi_section_html['hero']=ob_get_clean(); ob_start(); ?>
  <div class="ts-ticker" aria-label="TASNAFI shopping benefits"><div class="ts-track" aria-hidden="true"><?php $ticker_items=array_filter(array_map('trim',preg_split('/\r\n|\r|\n/',$cms['ticker']))); for($i=0;$i<2;$i++): foreach($ticker_items as $item): ?><span><?php echo esc_html($item); ?></span><i></i><?php endforeach; endfor; ?></div></div>

  <?php $tasnafi_section_html['ticker']=ob_get_clean(); ob_start(); ?>
  <section class="ts-story-intro ts-section-pad" id="tasnafi-story">
    <p class="ts-eyebrow ts-rise"><?php echo esc_html($cms["story_eyebrow"]); ?></p>
    <h2 class="ts-fill"><?php echo esc_html($cms["story_title"]); ?></h2>
    <p class="ts-story-lead ts-rise"><?php echo esc_html($cms["story_text"]); ?></p>
  </section>

  <?php $tasnafi_section_html['story']=ob_get_clean(); ob_start(); ?>
  <section class="ts-categories ts-section-pad">
    <div class="ts-section-head ts-rise"><div><p class="ts-eyebrow">EXPLORE OUR COLLECTIONS</p><h2><?php echo esc_html($cms["category_heading"]); ?></h2></div><a class="ts-text-link" href="<?php echo esc_url($shop_url); ?>"><?php echo esc_html($cms["category_link_label"]); ?> <span>↗</span></a></div>
    <div class="ts-category-stack">
      <?php foreach ($category_data as $index => $cat) :
        $term = !empty($cat['slug']) ? get_term_by('slug', $cat['slug'], 'product_cat') : false;
        $term_url = !empty($cat['url']) ? esc_url($cat['url']) : (($term && !is_wp_error($term)) ? get_term_link($term) : $shop_url);
        $thumb_id = !empty($cat['image']) ? absint($cat['image']) : (($term && !is_wp_error($term)) ? absint(get_term_meta($term->term_id, 'thumbnail_id', true)) : 0);
      ?>
        <a class="ts-category-card ts-tone-<?php echo esc_attr($cat['tone'] ?? 'peach'); ?> ts-card-<?php echo esc_attr($index + 1); ?>" href="<?php echo esc_url($term_url); ?>">
          <div class="ts-category-copy"><span class="ts-category-number"><?php echo esc_html(sprintf('%02d',$index+1)); ?> / 04</span><h3><?php echo esc_html($cat['title'] ?? ''); ?></h3><p><?php echo esc_html($cat['copy'] ?? ''); ?></p><span class="ts-category-link">Explore collection <b>↗</b></span></div>
          <div class="ts-category-image"><?php if ($thumb_id) { echo wp_get_attachment_image($thumb_id, 'large', false, array('alt' => esc_attr($cat['title'] ?? ''), 'loading' => 'lazy')); } else { ?><span class="ts-category-symbol" aria-hidden="true"><?php echo esc_html($cat['symbol'] ?? '✦'); ?></span><?php } ?></div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <?php $tasnafi_section_html['categories']=ob_get_clean(); ob_start(); ?>
  <section class="ts-promise ts-rise">
    <div class="ts-promise-copy"><p class="ts-eyebrow"><?php echo esc_html($cms["promise_eyebrow"]); ?></p><h2><?php echo esc_html($cms["promise_title"]); ?></h2><p><?php echo esc_html($cms["promise_text"]); ?></p><a class="ts-button ts-button-dark" href="<?php echo tasnafi_cms_url($cms["promise_url"], $story_url); ?>"><?php echo esc_html($cms["promise_button"]); ?> <span>↗</span></a></div>
    <div class="ts-promise-art" aria-hidden="true"><span class="ts-promise-orb"></span><span class="ts-promise-arch"></span><span class="ts-promise-stamp">MADE FOR<br><b>LITTLE LOVE</b></span></div>
  </section>

  <?php $tasnafi_section_html['promise']=ob_get_clean(); ob_start(); ?>
  <section class="ts-favorites ts-section-pad">
    <div class="ts-section-head ts-rise"><div><p class="ts-eyebrow"><?php echo esc_html($cms["favorites_eyebrow"]); ?></p><h2><?php echo esc_html($cms["favorites_title"]); ?></h2></div><a class="ts-text-link" href="<?php echo esc_url($shop_url); ?>"><?php echo esc_html($cms["favorites_link"]); ?> <span>↗</span></a></div>
    <?php if (class_exists('WooCommerce')) : ?>
      <?php
      $favorites_limit = max(1, min(24, absint($cms['favorites_limit'])));
      $favorites_category = sanitize_title($cms['favorites_category'] ?? '');
      $favorites_shortcode = sprintf(
          '[products limit="%d" columns="4" category="%s" orderby="date" order="DESC" visibility="visible"]',
          $favorites_limit,
          esc_attr($favorites_category)
      );
      $favorites_html = do_shortcode($favorites_shortcode);

      /*
       * If the configured category has no matching catalog-visible products,
       * fall back to published products so the section does not remain empty
       * when products exist under another category (or no category).
       */
      if (trim(wp_strip_all_tags($favorites_html)) === '') {
          $favorites_product_ids = wc_get_products(array(
              'status'  => 'publish',
              'limit'   => $favorites_limit,
              'orderby' => 'date',
              'order'   => 'DESC',
              'return'  => 'ids',
          ));

          if (!empty($favorites_product_ids)) {
              $favorites_ids = implode(',', array_map('absint', $favorites_product_ids));
              $favorites_html = do_shortcode(
                  sprintf('[products limit="%d" columns="4" ids="%s" orderby="post__in"]', $favorites_limit, esc_attr($favorites_ids))
              );
          }
      }

      if (trim($favorites_html) !== '') {
          echo $favorites_html; // WooCommerce generates the product markup.
      } else {
          echo '<p class="ts-favorites-empty">' . esc_html__('Our little favorites are coming soon.', 'tasnafi') . '</p>';
      }
      ?>
    <?php else : ?><p>Our products will be available here soon.</p><?php endif; ?>
  </section>

  <?php $tasnafi_section_html['favorites']=ob_get_clean(); ob_start(); ?>
  <section class="ts-confidence ts-section-pad">
    <div class="ts-confidence-heading ts-rise"><p class="ts-eyebrow"><?php echo esc_html($cms["steps_eyebrow"]); ?></p><h2><?php echo wp_kses_post(nl2br(esc_html($cms["steps_title"]))); ?></h2></div>
    <div class="ts-confidence-steps"><?php foreach($cms["steps"] as $i=>$step): ?><article class="ts-rise"><span><?php echo esc_html(sprintf("%02d",$i+1)); ?></span><h3><?php echo esc_html($step["title"]); ?></h3><p><?php echo esc_html($step["copy"]); ?></p></article><?php endforeach; ?></div>
  </section>

  <?php $tasnafi_section_html['confidence']=ob_get_clean(); ob_start(); ?>
  <section class="ts-marquee-panel"><div class="ts-marquee-track" aria-hidden="true"><span><?php echo esc_html($cms["marquee"]); ?></span><i>✦</i><span><?php echo esc_html($cms["marquee"]); ?></span><i>✦</i></div><div class="ts-marquee-bottom"><p><?php echo esc_html($cms["marquee_text"]); ?></p><a class="ts-button ts-button-light" href="<?php echo tasnafi_cms_url($cms["marquee_url"], $story_url); ?>"><?php echo esc_html($cms["marquee_button"]); ?> <span>↗</span></a></div></section>

  <?php $tasnafi_section_html['marquee']=ob_get_clean(); ob_start(); ?>
  <?php if (!empty($cms['reviews_enabled'])) :
    $review_source = $cms['reviews_source'] ?? 'both';
    $manual_testimonials = ($review_source === 'woocommerce') ? array() : array_filter((array)($cms['testimonials'] ?? array()), function($item) { return !empty($item['quote']) && !empty($item['name']); });
    $approved_reviews = (in_array($review_source, array('woocommerce','both'), true) && function_exists('get_comments') && class_exists('WooCommerce')) ? get_comments(array('status'=>'approve','type'=>'review','number'=>max(1,min(12,absint($cms['reviews_limit']))),'orderby'=>'comment_date_gmt','order'=>'DESC')) : array();
    if (!empty($manual_testimonials) || !empty($approved_reviews)) : ?>
      <section class="ts-reviews ts-section-pad"><div class="ts-section-head ts-rise"><div><p class="ts-eyebrow"><?php echo esc_html($cms['reviews_eyebrow']); ?></p><h2><?php echo esc_html($cms['reviews_title']); ?></h2></div></div><div class="ts-review-grid">
        <?php foreach ($manual_testimonials as $testimonial) : ?><article class="ts-review-card"><div class="ts-review-stars" aria-label="<?php echo esc_attr(sprintf(__('%d out of 5 stars','tasnafi'), max(1,min(5,absint($testimonial['rating'] ?? 5))))); ?>"><?php echo esc_html(str_repeat('★', max(1,min(5,absint($testimonial['rating'] ?? 5))))); ?></div><p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($testimonial['quote']), 34)); ?></p><strong><?php echo esc_html($testimonial['name']); ?></strong><?php if (!empty($testimonial['location'])) : ?><small><?php echo esc_html($testimonial['location']); ?></small><?php endif; ?><?php if (!empty($testimonial['product'])) : ?><small><?php echo esc_html($testimonial['product']); ?></small><?php endif; ?><?php if (!empty($testimonial['image'])) : ?><?php echo wp_get_attachment_image(absint($testimonial['image']), 'thumbnail', false, array('class'=>'ts-review-avatar','loading'=>'lazy')); ?><?php endif; ?></article><?php endforeach; ?>
        <?php foreach ($approved_reviews as $review) : $product = function_exists('wc_get_product') ? wc_get_product($review->comment_post_ID) : false; $rating = absint(get_comment_meta($review->comment_ID, 'rating', true)); ?><article class="ts-review-card"><div class="ts-review-stars" aria-label="<?php echo esc_attr(sprintf(__('%d out of 5 stars', 'tasnafi'), $rating)); ?>"><?php echo $rating ? esc_html(str_repeat('★', min(5, $rating))) : ''; ?></div><p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($review->comment_content), 34)); ?></p><strong><?php echo esc_html($review->comment_author); ?></strong><?php if ($product) : ?><small><?php echo esc_html($product->get_name()); ?></small><?php endif; ?></article><?php endforeach; ?>
      </div></section>
    <?php endif; endif; ?>

  <?php $tasnafi_section_html['reviews']=ob_get_clean(); ob_start(); ?>
  <section class="ts-social ts-section-pad"><div class="ts-section-head ts-rise"><div><p class="ts-eyebrow"><?php echo esc_html($cms["social_eyebrow"]); ?></p><h2><?php echo esc_html($cms["social_title"]); ?></h2></div></div><?php $social_gallery = array_slice(array_filter(array_map('absint',(array)$cms['social_images'])),0,6); ?>
    <?php if ($social_gallery) : ?><div class="ts-social-gallery">
      <?php foreach ($social_gallery as $social_image_id) : ?>
        <?php echo wp_get_attachment_image($social_image_id,'medium',false,array('loading'=>'lazy','class'=>'ts-social-gallery-image')); ?>
      <?php endforeach; ?>
    </div><?php endif; ?>
    <div class="ts-social-note"><span>♡</span><p><?php echo esc_html($cms["social_handle"]); ?> — <?php esc_html_e('Tag your little moments and share the joy with the TASNAFI community.','tasnafi'); ?></p><?php if($cms["social_url"]): ?><a class="ts-text-link" href="<?php echo esc_url($cms["social_url"]); ?>" target="_blank" rel="noopener"><?php esc_html_e('Follow us','tasnafi'); ?> ↗</a><?php endif; ?></div></section>

  <?php $tasnafi_section_html['social']=ob_get_clean(); ob_start(); ?>
  <section class="ts-newsletter ts-section-pad"><p class="ts-eyebrow"><?php echo esc_html($cms["newsletter_eyebrow"]); ?></p><h2><?php echo wp_kses_post(nl2br(esc_html($cms["newsletter_title"]))); ?></h2><p><?php echo esc_html($cms["newsletter_text"]); ?></p><a class="ts-button ts-button-dark" href="<?php echo esc_url($cms["newsletter_url"]); ?>"><?php echo esc_html($cms["newsletter_button"]); ?> <span>↓</span></a></section>
  <?php
    $tasnafi_section_html['newsletter']=ob_get_clean();
    $section_order=(array)($cms['section_order']??array_keys($tasnafi_section_html));
    $section_visibility=(array)($cms['section_visibility']??array());
    foreach($section_order as $section_key) {
      if(!array_key_exists($section_key,$tasnafi_section_html)) continue;
      if(isset($section_visibility[$section_key]) && empty($section_visibility[$section_key])) continue;
      if($section_key==='reviews' && empty($cms['reviews_enabled'])) continue;
      echo $tasnafi_section_html[$section_key];
    }
  ?>
</main>
<?php get_footer(); ?>
