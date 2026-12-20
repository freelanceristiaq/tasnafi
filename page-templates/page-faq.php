<?php
/**
 * Template Name: TASNAFI FAQ
 * Template Post Type: page
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main tasnafi-core-page tasnafi-faq-page">
    <div class="container tasnafi-core-container">

        <?php
        while (have_posts()) :
            the_post();

            // Render the page's HTML/editor content, but remove the temporary
            // "FAQs are being prepared..." placeholder if it was pasted there.
            $page_content = apply_filters('the_content', get_the_content());

            $page_content = preg_replace(
                '#<p\b[^>]*>\s*FAQs are being prepared\.\s*Please contact our team if you need assistance\.\s*</p>#i',
                '',
                $page_content
            );

            $page_content = str_ireplace(
                'FAQs are being prepared. Please contact our team if you need assistance.',
                '',
                $page_content
            );
            ?>

            <header class="tasnafi-core-heading">
                <h1><?php the_title(); ?></h1>
            </header>

            <?php if (trim(wp_strip_all_tags($page_content)) !== '') : ?>
                <div class="tasnafi-page-intro">
                    <?php echo $page_content; // WordPress-filtered page content. ?>
                </div>
            <?php endif; ?>

        <?php endwhile; ?>

        <?php
        // Load FAQ entries only when published FAQ posts actually exist.
        $faq_terms = get_terms(array(
            'taxonomy'   => 'tasnafi_faq_category',
            'hide_empty' => true,
        ));

        if (!is_wp_error($faq_terms) && !empty($faq_terms)) :

            foreach ($faq_terms as $term) :

                $faq_items = new WP_Query(array(
                    'post_type'      => 'tasnafi_faq',
                    'post_status'    => 'publish',
                    'posts_per_page' => -1,
                    'orderby'        => array(
                        'menu_order' => 'ASC',
                        'date'       => 'ASC',
                    ),
                    'tax_query'      => array(
                        array(
                            'taxonomy' => 'tasnafi_faq_category',
                            'field'    => 'term_id',
                            'terms'    => $term->term_id,
                        ),
                    ),
                ));

                if ($faq_items->have_posts()) :
                    ?>
                    <section class="tasnafi-faq-group">
                        <h2><?php echo esc_html($term->name); ?></h2>

                        <?php
                        while ($faq_items->have_posts()) :
                            $faq_items->the_post();
                            ?>
                            <details class="tasnafi-faq-item">
                                <summary><?php the_title(); ?></summary>
                                <div class="tasnafi-faq-answer">
                                    <?php the_content(); ?>
                                </div>
                            </details>
                        <?php endwhile; ?>
                    </section>
                    <?php
                endif;

                wp_reset_postdata();

            endforeach;

        else :

            // If no FAQ categories are configured, show published FAQ entries
            // in one list instead of displaying an empty-state placeholder.
            $faq_items = new WP_Query(array(
                'post_type'      => 'tasnafi_faq',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
                'orderby'        => array(
                    'menu_order' => 'ASC',
                    'date'       => 'ASC',
                ),
            ));

            if ($faq_items->have_posts()) :
                ?>
                <section class="tasnafi-faq-group">
                    <?php
                    while ($faq_items->have_posts()) :
                        $faq_items->the_post();
                        ?>
                        <details class="tasnafi-faq-item">
                            <summary><?php the_title(); ?></summary>
                            <div class="tasnafi-faq-answer">
                                <?php the_content(); ?>
                            </div>
                        </details>
                    <?php endwhile; ?>
                </section>
                <?php
            endif;

            wp_reset_postdata();

        endif;
        ?>

    </div>
</main>

<?php get_footer(); ?>
