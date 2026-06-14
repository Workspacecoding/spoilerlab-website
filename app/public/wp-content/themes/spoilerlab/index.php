<?php
/**
 * Main index template.
 *
 * @package SpoilerLab
 */

get_header();
?>
<main id="primary" class="site-main">
    <section class="archive-hero">
        <div class="container">
            <h1><?php bloginfo('name'); ?></h1>
            <p>影劇解析、演員資料、觀看順序與結局研究。</p>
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
                    echo '<p>尚無文章。</p>';
                endif;
                ?>
            </div>
            <div class="pagination"><?php the_posts_pagination(array('mid_size' => 2)); ?></div>
        </div>
    </section>
</main>
<?php
get_footer();
