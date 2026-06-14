<?php
/**
 * Archive template.
 *
 * @package SpoilerLab
 */

get_header();
?>
<main id="primary" class="site-main">
    <section class="archive-hero">
        <div class="container">
            <h1><?php the_archive_title(); ?></h1>
            <?php the_archive_description('<p>', '</p>'); ?>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="grid grid-3">
                <?php
                if (have_posts()) :
                    while (have_posts()) :
                        the_post();
                        spoilerlab_article_card();
                    endwhile;
                else :
                    echo '<p>這個分類目前沒有文章。</p>';
                endif;
                ?>
            </div>
            <div class="pagination"><?php the_posts_pagination(array('mid_size' => 2)); ?></div>
        </div>
    </section>
</main>
<?php
get_footer();
