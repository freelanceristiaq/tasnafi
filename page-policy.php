<?php
/**
 * Template Name: TASNAFI Policy Page
 * Template Post Type: page
 *
 * Assign this template to Shipping Information, Returns & Refunds,
 * Privacy Policy, and Terms & Conditions.
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main tasnafi-policy-template">
    <?php while (have_posts()) : the_post(); ?>
        <?php
        $page_title = get_the_title();
        $page_content = apply_filters('the_content', get_the_content());
        ?>
        <header class="tn-policy-hero">
            <div class="tn-policy-hero-inner">
                <nav class="tn-policy-breadcrumb" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url(home_url('/')); ?>">HOME</a>
                    <span aria-hidden="true">/</span>
                    <span><?php echo esc_html($page_title); ?></span>
                </nav>
                <span class="tn-policy-eyebrow">THE TASNAFI WAY</span>
                <h1><?php echo esc_html($page_title); ?></h1>
                <span class="tn-policy-rule" aria-hidden="true"></span>
            </div>
        </header>

        <div class="tn-policy-shell">
            <div class="tn-policy-layout">
                <aside class="tn-policy-aside">
                    <span class="tn-policy-aside-label">ON THIS PAGE</span>
                    <nav class="tn-policy-toc" aria-label="On this page">
                        <?php
                        preg_match_all('/<h2[^>]*id=["\']([^"\']+)["\'][^>]*>(.*?)<\/h2>/is', $page_content, $matches, PREG_SET_ORDER);
                        foreach ($matches as $match) :
                            ?>
                            <a href="#<?php echo esc_attr($match[1]); ?>">
                                <?php echo esc_html(wp_strip_all_tags($match[2])); ?>
                            </a>
                        <?php endforeach; ?>
                    </nav>
                    <div class="tn-policy-aside-note">
                        <span aria-hidden="true">✳</span>
                        <strong>Need a little help?</strong>
                        <p>Our team is here to help with questions about our policies.</p>
                        <a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact us <span aria-hidden="true">↗</span></a>
                    </div>
                </aside>

                <article class="tn-policy-content">
                    <?php echo $page_content; // WordPress-filtered page content. ?>
                </article>
            </div>
        </div>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
