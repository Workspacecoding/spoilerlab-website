<?php
/**
 * Template Name: 相關新聞
 *
 * @package SpoilerLab
 */

get_header();
?>
<main id="primary" class="site-main">
    <section class="archive-hero">
        <div class="container">
            <h1>相關新聞</h1>
            <p>演員動態、作品消息、專題整理與明星相關文章。</p>
        </div>
    </section>
    <section class="page-content">
        <div class="container">
            <div class="grid grid-3">
                <?php
                $news_query = new WP_Query(array(
                    'posts_per_page' => 12,
                    'category__in' => spoilerlab_category_ids_by_names(array('相關新聞')),
                    'ignore_sticky_posts' => true,
                ));

                if ($news_query->have_posts()) :
                    while ($news_query->have_posts()) :
                        $news_query->the_post();
                        spoilerlab_article_card();
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>尚無相關新聞文章。</p>';
                endif;
                ?>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
