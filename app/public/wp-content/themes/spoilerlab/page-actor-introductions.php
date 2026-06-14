<?php
/**
 * Template Name: 演員介紹
 *
 * @package SpoilerLab
 */

get_header();
?>
<main id="primary" class="site-main">
    <section class="archive-hero">
        <div class="container">
            <h1>演員介紹</h1>
            <p>演員資料、代表作品、角色整理與入門推薦。</p>
        </div>
    </section>
    <section class="page-content">
        <div class="container">
            <div class="grid grid-3">
                <?php
                $actor_query = new WP_Query(array(
                    'posts_per_page' => 12,
                    'category__in' => spoilerlab_category_ids_by_names(array('演員介紹')),
                    'ignore_sticky_posts' => true,
                ));

                if ($actor_query->have_posts()) :
                    while ($actor_query->have_posts()) :
                        $actor_query->the_post();
                        spoilerlab_article_card();
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>尚無演員介紹文章。</p>';
                endif;
                ?>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
