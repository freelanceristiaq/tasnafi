<?php
/** TASNAFI FAQ — questions and answers are managed under TASNAFI FAQs in Dashboard. */
if (!defined('ABSPATH')) { exit; }
get_header(); ?>
<main id="primary" class="site-main tasnafi-editorial-page tasnafi-core-page tasnafi-faq-page">
  <div class="container tasnafi-core-container">
    <?php while (have_posts()) : the_post(); ?>
      <header class="tasnafi-core-heading"><p class="tasnafi-core-eyebrow"><?php esc_html_e('HERE TO HELP', 'tasnafi'); ?></p><h1><?php the_title(); ?></h1><div class="tasnafi-page-intro"><?php the_content(); ?></div></header>
    <?php endwhile; ?>
    <?php
    $terms = get_terms(array('taxonomy'=>'tasnafi_faq_category','hide_empty'=>true));
    if (!is_wp_error($terms) && $terms) :
      foreach ($terms as $term) :
        $q = new WP_Query(array('post_type'=>'tasnafi_faq','post_status'=>'publish','posts_per_page'=>-1,'orderby'=>array('menu_order'=>'ASC','date'=>'ASC'),'tax_query'=>array(array('taxonomy'=>'tasnafi_faq_category','field'=>'term_id','terms'=>$term->term_id))));
        if ($q->have_posts()) : ?><section class="tasnafi-faq-group"><h2><?php echo esc_html($term->name); ?></h2>
          <?php while ($q->have_posts()) : $q->the_post(); ?><details class="tasnafi-faq-item"><summary><?php the_title(); ?></summary><div class="tasnafi-faq-answer"><?php the_content(); ?></div></details><?php endwhile; ?>
        </section><?php endif; wp_reset_postdata();
      endforeach;
    else :
      $q = new WP_Query(array('post_type'=>'tasnafi_faq','post_status'=>'publish','posts_per_page'=>-1,'orderby'=>array('menu_order'=>'ASC','date'=>'ASC')));
      if ($q->have_posts()) : ?><section class="tasnafi-faq-group"><?php while ($q->have_posts()) : $q->the_post(); ?><details class="tasnafi-faq-item"><summary><?php the_title(); ?></summary><div class="tasnafi-faq-answer"><?php the_content(); ?></div></details><?php endwhile; ?></section><?php else : ?><p class="tasnafi-empty-note"><?php esc_html_e('FAQs will appear here when you publish them from the Dashboard.', 'tasnafi'); ?></p><?php endif; wp_reset_postdata();
    endif; ?>
  </div>
</main>
<?php get_footer(); ?>
