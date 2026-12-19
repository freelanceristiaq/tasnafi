<?php
/**
 * Template Name: TASNAFI Contact
 * Template Post Type: page
 */
if (!defined('ABSPATH')) { exit; }
get_header(); ?>
<main id="primary" class="site-main tasnafi-core-page tasnafi-contact-page">
  <div class="container tasnafi-core-container">
    <?php while (have_posts()) : the_post(); ?>
      <header class="tasnafi-core-heading"><h1><?php the_title(); ?></h1>
        <div class="tasnafi-page-intro"><?php the_content(); ?></div>
      </header>
    <?php endwhile; ?>
    <div class="tasnafi-contact-layout">
      <div class="tasnafi-contact-copy">
        <span class="tasnafi-core-eyebrow"><?php esc_html_e('WE ARE HERE TO HELP', 'tasnafi'); ?></span>
        <h2><?php esc_html_e('Let’s talk about the little things.', 'tasnafi'); ?></h2>
        <p><?php esc_html_e('Questions about a product or an order? Send us a message and our team will be happy to help.', 'tasnafi'); ?></p>
      </div>
      <?php echo do_shortcode('[tasnafi_contact_form]'); ?>
    </div>
  </div>
</main>
<?php get_footer(); ?>
