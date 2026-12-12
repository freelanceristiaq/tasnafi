<?php
/**
 * TASNAFI homepage — reference-led layout.
 * Header and footer are intentionally rendered by the existing theme templates.
 */
get_header();
$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$hero_id  = absint(get_theme_mod('tasnafi_hero_image_id', 0));
$hero_url = $hero_id ? wp_get_attachment_image_url($hero_id, 'full') : get_theme_mod('tasnafi_hero_image', '');
if (!$hero_url) {
    $hero_url = get_template_directory_uri() . '/assets/images/tasnafi-home-hero.png';
}
$category_cards = array(
    array('slug'=>'newborn-essentials','name'=>'Newborn essentials','desc'=>'Soft starts for the first days.','number'=>'01 / 04','tone'=>'peach','fallback'=>'✳'),
    array('slug'=>'baby-clothing','name'=>'Baby clothing','desc'=>'Cozy pieces for every day.','number'=>'02 / 04','tone'=>'blue','fallback'=>'♡'),
    array('slug'=>'toys-play','name'=>'Toys & play','desc'=>'Little hands, big curiosity.','number'=>'03 / 04','tone'=>'yellow','fallback'=>'✦'),
    array('slug'=>'nursery-bedding','name'=>'Nursery & more','desc'=>'Calm corners for sleepy moments.','number'=>'04 / 04','tone'=>'sage','fallback'=>'☼'),
);
?>
<main id="primary" class="site-main tasnafi-reference-home">
    <div class="trh-promo">Thoughtful finds for little ones <span>·</span> Tracked delivery <span>·</span> Made for little moments</div>

    <section class="trh-hero">
        <div class="trh-hero-inner">
            <div class="trh-hero-copy">
                <p class="trh-eyebrow">A LITTLE LOVE FOR EVERY LITTLE ONE.</p>
                <h1>Little moments.<br><span>Big love.</span></h1>
                <p class="trh-hero-description">Discover thoughtful essentials for the little people who mean everything.</p>
                <div class="trh-hero-actions">
                    <a class="trh-button trh-button-orange" href="<?php echo esc_url($shop_url); ?>">Shop the collection <span>→</span></a>
                    <a class="trh-button trh-button-outline" href="<?php echo esc_url(home_url('/our-story/')); ?>"><span class="trh-play">▶</span> Our story</a>
                </div>
                <div class="trh-hero-points">
                    <div><b>♡</b><span><strong>Thoughtful finds</strong><small>Selected with care</small></span></div>
                    <div><b>✦</b><span><strong>Little details</strong><small>Made for everyday life</small></span></div>
                    <div><b>◎</b><span><strong>Worldwide shopping</strong><small>Shipping where available</small></span></div>
                </div>
            </div>
            <div class="trh-hero-visual">
                <?php if ($hero_url) : ?><img src="<?php echo esc_url($hero_url); ?>" alt="A little one enjoying a cozy moment" fetchpriority="high"><?php endif; ?>
                <div class="trh-hero-sticker"><small>LITTLE THINGS</small><strong>made with love<span>.</span></strong></div>
            </div>
            <div class="trh-spark trh-spark-one">✳</div><div class="trh-spark trh-spark-two">✦</div>
        </div>
    </section>

    <section class="trh-category-section">
        <div class="trh-section-heading">
            <div><p class="trh-eyebrow">EXPLORE OUR COLLECTIONS</p><h2>Shop by category</h2></div>
            <a href="<?php echo esc_url($shop_url); ?>" class="trh-text-link">View all categories <span>→</span></a>
        </div>
        <div class="trh-category-grid">
            <?php foreach ($category_cards as $card) :
                $term = get_term_by('slug', $card['slug'], 'product_cat');
                $term_url = ($term && !is_wp_error($term)) ? get_term_link($term) : $shop_url;
                $thumb_id = ($term && !is_wp_error($term)) ? absint(get_term_meta($term->term_id, 'thumbnail_id', true)) : 0;
                $thumb = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'large') : '';
            ?>
                <a class="trh-category-card trh-<?php echo esc_attr($card['tone']); ?>" href="<?php echo esc_url($term_url); ?>">
                    <span class="trh-category-number"><?php echo esc_html($card['number']); ?></span>
                    <span class="trh-category-content"><strong><?php echo esc_html($card['name']); ?></strong><small><?php echo esc_html($card['desc']); ?></small><em>Shop now <b>↗</b></em></span>
                    <span class="trh-category-image"><?php if ($thumb) : ?><img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($card['name']); ?>" loading="lazy"><?php else : ?><i><?php echo esc_html($card['fallback']); ?></i><?php endif; ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="trh-story-band">
        <div class="trh-story-inner"><span class="trh-story-symbol">✿</span><div><p class="trh-eyebrow">THE TASNAFI WAY</p><h2>For the little things<br>that mean everything.</h2><p>From first cuddles to everyday adventures, discover thoughtful pieces for every little milestone.</p></div><a href="<?php echo esc_url(home_url('/our-story/')); ?>" class="trh-story-link">Our story <span>→</span></a></div>
    </section>

    <section class="trh-favorites-section">
        <div class="trh-section-heading"><div><p class="trh-eyebrow">A FEW THINGS TO LOVE</p><h2>Little favorites</h2></div><a href="<?php echo esc_url($shop_url); ?>" class="trh-text-link">Shop all products <span>→</span></a></div>
        <div class="trh-products">
            <?php if (class_exists('WooCommerce')) : ?>
                <?php echo do_shortcode('[products limit="8" columns="4" category="tasnafi-baby-kids" orderby="date" order="DESC" visibility="visible"]'); ?>
            <?php else : ?><p>Activate WooCommerce to display products here.</p><?php endif; ?>
        </div>
    </section>

    <section class="trh-confidence">
        <div class="trh-centered-heading"><p class="trh-eyebrow">SHOP WITH CONFIDENCE</p><h2>From our door to yours.</h2><p>Thoughtful little finds, with a smoother shopping experience from start to finish.</p></div>
        <div class="trh-steps">
            <article><span>01</span><b class="trh-step-icon">♡</b><h3>Choose with care</h3><p>Explore thoughtfully selected essentials for every little stage.</p></article>
            <article><span>02</span><b class="trh-step-icon">✦</b><h3>We prepare your order</h3><p>Your chosen little favorites are prepared for their journey.</p></article>
            <article><span>03</span><b class="trh-step-icon">↗</b><h3>Follow the journey</h3><p>Keep up with your order using available tracking updates.</p></article>
            <article><span>04</span><b class="trh-step-icon">♡</b><h3>Here to help</h3><p>Our support team is here if you need a hand along the way.</p></article>
        </div>
    </section>

    <?php
    // Show only genuine, approved WooCommerce reviews; never publish reference placeholders.
    $review_args = array('status'=>'approve','type'=>'review','number'=>3,'orderby'=>'comment_date_gmt','order'=>'DESC');
    $real_reviews = function_exists('get_comments') ? get_comments($review_args) : array();
    if (!empty($real_reviews)) :
    ?>
    <section class="trh-reviews">
        <div class="trh-centered-heading"><p class="trh-eyebrow">KIND WORDS FROM OUR COMMUNITY</p><h2>Good things, shared by you.</h2></div>
        <div class="trh-review-grid">
            <?php foreach ($real_reviews as $review) : $rating = (int) get_comment_meta($review->comment_ID, 'rating', true); ?>
                <article class="trh-review-card"><div class="trh-stars" aria-label="<?php echo esc_attr($rating); ?> out of 5 stars"><?php echo esc_html(str_repeat('★', max(0,min(5,$rating)))); ?></div><p><?php echo esc_html(wp_trim_words($review->comment_content, 34)); ?></p><strong><?php echo esc_html(get_comment_author($review)); ?></strong></article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="trh-follow">
        <div class="trh-follow-heading"><div><p class="trh-eyebrow">FOLLOW ALONG</p><h2>Little moments, together.</h2></div></div>
        <div class="trh-follow-tiles"><div>♡</div><div>✦</div><div>✿</div><div>☼</div><div>♡</div><div>✧</div></div>
    </section>

    <section class="trh-newsletter">
        <p class="trh-eyebrow">A LITTLE NOTE FROM US</p><h2>Good things for little people.</h2><p>Stay close for new arrivals, thoughtful finds and special offers.</p>
        <div class="trh-newsletter-action"><a class="trh-button trh-button-orange" href="<?php echo esc_url(home_url('/contact/')); ?>">Stay in touch <span>→</span></a></div>
    </section>
</main>
<?php get_footer(); ?>
