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
  <section class="ts-source-hero" aria-label="<?php echo esc_attr($cms["hero_eyebrow"]); ?>">
    <div class="ts-source-hero-sticky">
      <div class="ts-source-hero-clip">
        <div class="ts-source-hero-zoom">
          <img src="<?php echo esc_url($hero_url); ?>" alt="<?php echo esc_attr($cms["hero_alt"]); ?>" loading="eager" fetchpriority="high">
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

  <div class="ts-ticker" aria-label="TASNAFI shopping benefits"><div class="ts-track" aria-hidden="true"><?php $ticker_items=array_filter(array_map('trim',preg_split('/\r\n|\r|\n/',$cms['ticker']))); for($i=0;$i<2;$i++): foreach($ticker_items as $item): ?><span><?php echo esc_html($item); ?></span><i></i><?php endforeach; endfor; ?></div></div>

  <section class="ts-story-intro ts-section-pad" id="tasnafi-story">
    <p class="ts-eyebrow ts-rise"><?php echo esc_html($cms["story_eyebrow"]); ?></p>
    <h2 class="ts-fill"><?php echo esc_html($cms["story_title"]); ?></h2>
    <p class="ts-story-lead ts-rise"><?php echo esc_html($cms["story_text"]); ?></p>
  </section>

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

  <section class="ts-promise ts-rise">
    <div class="ts-promise-copy"><p class="ts-eyebrow"><?php echo esc_html($cms["promise_eyebrow"]); ?></p><h2><?php echo esc_html($cms["promise_title"]); ?></h2><p><?php echo esc_html($cms["promise_text"]); ?></p><a class="ts-button ts-button-dark" href="<?php echo tasnafi_cms_url($cms["promise_url"], $story_url); ?>"><?php echo esc_html($cms["promise_button"]); ?> <span>↗</span></a></div>
    <div class="ts-promise-art" aria-hidden="true"><span class="ts-promise-orb"></span><span class="ts-promise-arch"></span><span class="ts-promise-stamp">MADE FOR<br><b>LITTLE LOVE</b></span></div>
  </section>

  <section class="ts-favorites ts-section-pad">
    <div class="ts-section-head ts-rise"><div><p class="ts-eyebrow"><?php echo esc_html($cms["favorites_eyebrow"]); ?></p><h2><?php echo esc_html($cms["favorites_title"]); ?></h2></div><a class="ts-text-link" href="<?php echo esc_url($shop_url); ?>"><?php echo esc_html($cms["favorites_link"]); ?> <span>↗</span></a></div>
    <?php if (class_exists('WooCommerce')) : ?>
      <?php $shortcode = sprintf('[products limit="%d" columns="4" category="%s" orderby="date" order="DESC" visibility="visible"]', max(1,min(24,absint($cms['favorites_limit']))), esc_attr($cms['favorites_category']));
      echo do_shortcode($shortcode); ?>
    <?php else : ?><p>Our products will be available here soon.</p><?php endif; ?>
  </section>

  <section class="ts-confidence ts-section-pad">
    <div class="ts-confidence-heading ts-rise"><p class="ts-eyebrow"><?php echo esc_html($cms["steps_eyebrow"]); ?></p><h2><?php echo wp_kses_post(nl2br(esc_html($cms["steps_title"]))); ?></h2></div>
    <div class="ts-confidence-steps"><?php foreach($cms["steps"] as $i=>$step): ?><article class="ts-rise"><span><?php echo esc_html(sprintf("%02d",$i+1)); ?></span><h3><?php echo esc_html($step["title"]); ?></h3><p><?php echo esc_html($step["copy"]); ?></p></article><?php endforeach; ?></div>
  </section>

  <section class="ts-marquee-panel"><div class="ts-marquee-track" aria-hidden="true"><span><?php echo esc_html($cms["marquee"]); ?></span><i>✦</i><span><?php echo esc_html($cms["marquee"]); ?></span><i>✦</i></div><div class="ts-marquee-bottom"><p><?php echo esc_html($cms["marquee_text"]); ?></p><a class="ts-button ts-button-light" href="<?php echo tasnafi_cms_url($cms["marquee_url"], $story_url); ?>"><?php echo esc_html($cms["marquee_button"]); ?> <span>↗</span></a></div></section>

  <?php
  $approved_reviews = function_exists('get_comments') ? get_comments(array('status' => 'approve', 'type' => 'review', 'number' => max(1,min(12,absint($cms['reviews_limit']))), 'orderby' => 'comment_date_gmt', 'order' => 'DESC')) : array();
  if (!empty($approved_reviews)) : ?>
    <section class="ts-reviews ts-section-pad"><div class="ts-section-head ts-rise"><div><p class="ts-eyebrow"><?php echo esc_html($cms["reviews_eyebrow"]); ?></p><h2><?php echo esc_html($cms["reviews_title"]); ?></h2></div></div><div class="ts-review-grid">
      <?php foreach ($approved_reviews as $review) : $product = wc_get_product($review->comment_post_ID); $rating = absint(get_comment_meta($review->comment_ID, 'rating', true)); ?>
        <article class="ts-review-card"><div class="ts-review-stars" aria-label="<?php echo esc_attr(sprintf(__('%d out of 5 stars', 'tasnafi'), $rating)); ?>"><?php echo $rating ? esc_html(str_repeat('★', min(5, $rating))) : ''; ?></div><p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($review->comment_content), 34)); ?></p><strong><?php echo esc_html($review->comment_author); ?></strong><?php if ($product) : ?><small><?php echo esc_html($product->get_name()); ?></small><?php endif; ?></article>
      <?php endforeach; ?>
    </div></section>
  <?php endif; ?>

  <?php
  $social_items = array();
  if (!empty($cms['social_items']) && is_array($cms['social_items'])) {
      $social_items = array_values(array_filter($cms['social_items'], function($item){ return !empty($item['image']); }));
  } else {
      foreach (array_slice(array_filter(array_map('absint',(array)($cms['social_images'] ?? array()))),0,8) as $legacy_id) {
          $social_items[] = array('image'=>$legacy_id,'link'=>'','alt'=>'','order'=>count($social_items)+1);
      }
  }
  $social_cta_url = !empty($cms['social_cta_url']) ? $cms['social_cta_url'] : ($cms['social_networks']['instagram']['url'] ?? '');
  ?>
  <section class="ts-social ts-section-pad">
    <div class="ts-section-head ts-rise"><div><p class="ts-eyebrow"><?php echo esc_html($cms['social_eyebrow']); ?></p><h2><?php echo esc_html($cms['social_title']); ?></h2></div></div>
    <?php if ($social_items) : ?><div class="ts-social-gallery">
      <?php foreach ($social_items as $social_item) :
        $social_id = absint($social_item['image']);
        $full_url = wp_get_attachment_image_url($social_id, 'full');
        $alt_text = !empty($social_item['alt']) ? $social_item['alt'] : get_post_meta($social_id,'_wp_attachment_image_alt',true);
        $thumb = wp_get_attachment_image($social_id, 'medium_large', false, array('loading'=>'lazy','class'=>'ts-social-gallery-image','alt'=>$alt_text));
        if (!$full_url || !$thumb) continue;
      ?>
        <article class="ts-social-card">
          <?php if (!empty($social_item['link'])) : ?><a class="ts-social-card-link" href="<?php echo esc_url($social_item['link']); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($alt_text ?: __('View social gallery post','tasnafi')); ?>"><?php echo $thumb; ?></a>
          <?php else : ?><div class="ts-social-card-media"><?php echo $thumb; ?></div><?php endif; ?>
          <button class="ts-social-lightbox-trigger" type="button" data-full="<?php echo esc_url($full_url); ?>" data-alt="<?php echo esc_attr($alt_text); ?>" aria-label="<?php esc_attr_e('Preview image','tasnafi'); ?>"><span aria-hidden="true">⌕</span></button>
        </article>
      <?php endforeach; ?>
    </div><?php endif; ?>
    <div class="ts-social-note"><span class="ts-social-heart" aria-hidden="true">♡</span><p><?php echo esc_html($cms['social_handle']); ?> — <?php esc_html_e('Tag your little moments and share the joy with the TASNAFI community.','tasnafi'); ?></p>
      <?php
      $social_networks=$cms['social_networks']??array();
      $social_labels=array('facebook'=>'Facebook','instagram'=>'Instagram','tiktok'=>'TikTok','youtube'=>'YouTube','pinterest'=>'Pinterest','x'=>'X','linkedin'=>'LinkedIn','snapchat'=>'Snapchat','whatsapp'=>'WhatsApp','telegram'=>'Telegram');
      $enabled_socials=array();
      foreach($social_labels as $platform=>$label) { $network=$social_networks[$platform]??array(); if(!empty($network['enabled']) && !empty($network['url'])) $enabled_socials[$platform]=array('label'=>$label,'url'=>$network['url']); }
      ?>
      <?php if($enabled_socials): ?><nav class="ts-social-links" aria-label="<?php esc_attr_e('Follow TASNAFI on social media','tasnafi'); ?>">
        <?php foreach($enabled_socials as $platform=>$network): ?><a class="ts-social-link ts-social-link-<?php echo esc_attr($platform); ?>" href="<?php echo esc_url($network['url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr('TASNAFI on '.$network['label']); ?>" title="<?php echo esc_attr($network['label']); ?>"><?php echo tasnafi_social_icon_svg($platform); ?></a><?php endforeach; ?>
      </nav><?php endif; ?>
      <?php if($social_cta_url): ?><a class="ts-social-instagram-cta" href="<?php echo esc_url($social_cta_url); ?>" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="18" cy="6" r=".8" class="ts-instagram-dot"/></svg><?php echo esc_html($cms['social_cta_label'] ?: __('Follow us on Instagram','tasnafi')); ?><span aria-hidden="true">↗</span></a><?php elseif(!empty($cms['social_url'])): ?><a class="ts-text-link" href="<?php echo esc_url($cms['social_url']); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Follow us','tasnafi'); ?> ↗</a><?php endif; ?>
    </div>
    <div class="ts-social-lightbox" hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Gallery image preview','tasnafi'); ?>"><button type="button" class="ts-social-lightbox-close" aria-label="<?php esc_attr_e('Close preview','tasnafi'); ?>">×</button><img src="" alt=""></div>
  </section>

  <section class="ts-newsletter ts-section-pad"><p class="ts-eyebrow"><?php echo esc_html($cms["newsletter_eyebrow"]); ?></p><h2><?php echo wp_kses_post(nl2br(esc_html($cms["newsletter_title"]))); ?></h2><p><?php echo esc_html($cms["newsletter_text"]); ?></p><a class="ts-button ts-button-dark" href="<?php echo esc_url($cms["newsletter_url"]); ?>"><?php echo esc_html($cms["newsletter_button"]); ?> <span>↓</span></a></section>
</main>
<?php get_footer(); ?>
