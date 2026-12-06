<?php get_header(); ?><main id="primary" class="site-main"><div class="container page-content">
<?php while (have_posts()) : the_post(); ?><article <?php post_class(); ?>><header class="page-header"><p class="eyebrow"><?php echo esc_html(get_the_date()); ?></p><h1><?php the_title(); ?></h1></header><?php if (has_post_thumbnail()) the_post_thumbnail('large'); ?><div class="entry-content"><?php the_content(); ?></div></article><?php endwhile; ?>
</div></main><?php get_footer(); ?>
