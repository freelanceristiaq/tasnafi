<?php get_header(); ?>
<main id="primary" class="site-main"><div class="container content-layout">
  <div class="content-main"><?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class('post-card'); ?>><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php if (has_post_thumbnail()) the_post_thumbnail('large'); ?><div><?php the_excerpt(); ?></div></article>
  <?php endwhile; the_posts_pagination(); else : ?><h1><?php esc_html_e('Nothing found', 'tasnafi'); ?></h1><?php endif; ?></div>
</div></main><?php get_footer(); ?>
