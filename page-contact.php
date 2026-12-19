<?php
/** TASNAFI Contact — page copy is editable; form recipient and labels are in Settings → TASNAFI CMS. */
if (!defined('ABSPATH')) { exit; }
get_header(); ?>
<main id="primary" class="site-main tasnafi-editorial-page tasnafi-core-page tasnafi-contact-page">
  <div class="container tasnafi-core-container">
    <?php while (have_posts()) : the_post(); ?>
      <header class="tasnafi-core-heading"><p class="tasnafi-core-eyebrow"><?php esc_html_e('LET’S TALK', 'tasnafi'); ?></p><h1><?php the_title(); ?></h1><div class="tasnafi-page-intro"><?php the_content(); ?></div></header>
    <?php endwhile; ?>
    <div class="tasnafi-contact-layout">
      <div class="tasnafi-contact-copy"><span class="tasnafi-core-eyebrow"><?php esc_html_e('WE ARE HERE TO HELP', 'tasnafi'); ?></span><h2><?php esc_html_e('A little question? We’re listening.', 'tasnafi'); ?></h2><p><?php esc_html_e('For order-related enquiries, include your order number in your message so our team can assist you.', 'tasnafi'); ?></p></div>
      <?php echo do_shortcode('[tasnafi_contact_form]'); ?>
    </div>
  </div>
</main>
<?php get_footer(); ?>
