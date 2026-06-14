<?php
/**
 * Generic page template.
 *
 * @package SpoilerLab
 */

get_header();
?>
<main id="primary" class="site-main">
    <?php while (have_posts()) : the_post(); ?>
        <section class="archive-hero">
            <div class="container">
                <h1><?php the_title(); ?></h1>
            </div>
        </section>
        <section class="page-content">
            <div class="container">
                <article <?php post_class('page-card'); ?>>
                    <?php the_content(); ?>
                </article>
            </div>
        </section>
    <?php endwhile; ?>
</main>
<?php
get_footer();
