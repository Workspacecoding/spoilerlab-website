<?php
/**
 * Search results template.
 *
 * @package SpoilerLab
 */

get_header();
?>
<main id="primary" class="site-main">
    <section class="archive-hero">
        <div class="container">
            <h1>搜尋：<?php echo esc_html(get_search_query()); ?></h1>
            <?php get_search_form(); ?>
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
                    echo '<p>找不到符合的影劇資料，請換個關鍵字試試。</p>';
                endif;
                ?>
            </div>
            <div class="pagination"><?php the_posts_pagination(array('mid_size' => 2)); ?></div>
        </div>
    </section>
</main>
<?php
get_footer();
