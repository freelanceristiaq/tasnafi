<?php
/**
 * Template Name: TASNAFI FAQ
 * Template Post Type: page
 */
if (!defined('ABSPATH')) { exit; }
get_header(); ?>
<main id="primary" class="site-main tasnafi-core-page tasnafi-faq-page">
  <div class="container tasnafi-core-container">
    <?php while (have_posts()) : the_post(); ?>
      <header class="tasnafi-core-heading"><h1><?php the_title(); ?></h1>
        <div class="tasnafi-page-intro"><?php the_content(); ?></div>
      </header>
    <?php endwhile; ?>
    <?php
    $faq_terms = get_terms(array('taxonomy'=>'tasnafi_faq_category','hide_empty'=>true));
    if (!is_wp_error($faq_terms) && $faq_terms) :
      foreach ($faq_terms as $term) :
        $items = new WP_Query(array('post_type'=>'tasnafi_faq','post_status'=>'publish','posts_per_page'=>-1,'orderby'=>array('menu_order'=>'ASC','date'=>'ASC'),'tax_query'=>array(array('taxonomy'=>'tasnafi_faq_category','field'=>'term_id','terms'=>$term->term_id))));
        if ($items->have_posts()) : ?>
          <section class="tasnafi-faq-group"><h2><?php echo esc_html($term->name); ?></h2>
          <?php while ($items->have_posts()) : $items->the_post(); ?>
            <details class="tasnafi-faq-item"><summary><?php the_title(); ?></summary><div class="tasnafi-faq-answer"><?php the_content(); ?></div></details>
          <?php endwhile; ?></section>
        <?php endif; wp_reset_postdata();
      endforeach;
    else :
      $items = new WP_Query(array('post_type'=>'tasnafi_faq','post_status'=>'publish','posts_per_page'=>-1,'orderby'=>array('menu_order'=>'ASC','date'=>'ASC')));
      if ($items->have_posts()) : ?><section class="tasnafi-faq-group">
        <?php while ($items->have_posts()) : $items->the_post(); ?><details class="tasnafi-faq-item"><summary><?php the_title(); ?></summary><div class="tasnafi-faq-answer"><?php the_content(); ?></div></details><?php endwhile; ?>
      </section><?php else : ?><p class="tasnafi-empty-note"><?php esc_html_e('FAQs are being prepared. Please contact our team if you need assistance.', 'tasnafi'); ?></p><?php endif; wp_reset_postdata();
    endif; ?>
  </div>
</main>
<?php get_footer(); ?>
