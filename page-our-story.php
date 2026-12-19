<?php
/** TASNAFI Our Story — content is managed in WordPress Pages. */
if (!defined('ABSPATH')) { exit; }
get_header(); ?>
<main id="primary" class="site-main tasnafi-editorial-page tasnafi-core-page">
  <div class="container tasnafi-core-container">
    <?php while (have_posts()) : the_post(); ?>
      <header class="tasnafi-core-heading"><p class="tasnafi-core-eyebrow"><?php esc_html_e('THE TASNAFI WAY', 'tasnafi'); ?></p><h1><?php the_title(); ?></h1></header>
      <article <?php post_class('tasnafi-story-editor-content'); ?>>
        <?php if (has_post_thumbnail()) : ?><div class="tasnafi-story-featured-image"><?php the_post_thumbnail('large'); ?></div><?php endif; ?>
        <div class="entry-content"><?php the_content(); ?></div>
      </article>
    <?php endwhile; ?>
  </div>
</main>
<?php get_footer(); ?>
