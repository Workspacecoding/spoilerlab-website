<?php
/**
 * Single post template.
 *
 * @package SpoilerLab
 */

get_header();
?>
<div class="reading-progress" aria-hidden="true"><span></span></div>
<main id="primary" class="site-main">
    <?php while (have_posts()) : the_post(); ?>
        <div class="container article-layout">
            <article <?php post_class('article-shell'); ?>>
                <header class="article-header">
                    <div class="meta-row">
                        <?php echo wp_kses_post(spoilerlab_category_pill()); ?>
                        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
                    </div>
                    <h1><?php the_title(); ?></h1>

                    <section class="reading-brief" aria-label="閱讀重點">
                        <div>
                            <span class="brief-label">快速掌握</span>
                            <p><?php echo esc_html(spoilerlab_reading_summary()); ?></p>
                        </div>
                    </section>

                    <?php echo wp_kses_post(spoilerlab_ad_slot('文章頁標題下方')); ?>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="featured-image"><?php the_post_thumbnail('large'); ?></div>
                    <?php endif; ?>
                </header>

                <section class="ai-article-structure">
                    <h2>本文閱讀路線</h2>
                    <ul>
                        <li>先用摘要確認這篇是否符合搜尋意圖。</li>
                        <li>中段用小標快速定位劇情、角色、結局或觀看順序。</li>
                        <li>文末接相關文章，把單篇流量導向作品資料庫。</li>
                    </ul>
                </section>

                <div class="article-content">
                    <?php
                    the_content();
                    wp_link_pages(array(
                        'before' => '<div class="pagination">',
                        'after' => '</div>',
                    ));
                    echo wp_kses_post(spoilerlab_ad_slot('文章結尾'));
                    ?>
                </div>

                <?php $author = spoilerlab_author_profile(); ?>
                <section class="author-box">
                    <a class="author-box-image" href="<?php echo esc_url($author['url']); ?>">
                        <img src="<?php echo esc_url($author['image']); ?>" alt="<?php echo esc_attr($author['name']); ?>" loading="lazy">
                    </a>
                    <div>
                        <span class="brief-label">作者</span>
                        <h2><a href="<?php echo esc_url($author['url']); ?>"><?php echo esc_html($author['name']); ?></a></h2>
                        <p><?php echo esc_html($author['bio']); ?></p>
                        <a class="read-more-link" href="<?php echo esc_url($author['url']); ?>">查看作者頁</a>
                    </div>
                </section>
            </article>

            <aside class="article-sidebar">
                <nav class="sidebar-panel toc-box" aria-label="文章目錄">
                    <h2>閱讀導覽</h2>
                    <ol class="toc-list"></ol>
                </nav>
                <?php echo wp_kses_post(spoilerlab_ad_slot('Sidebar 或文章推薦區')); ?>
                <section class="sidebar-panel sidebar-related">
                    <h2>相關主題文章推薦</h2>
                    <div class="sidebar-related-list">
                        <?php
                        $sidebar_categories = wp_get_post_categories(get_the_ID());
                        $sidebar_related = new WP_Query(array(
                            'posts_per_page' => 4,
                            'post__not_in' => array(get_the_ID()),
                            'category__in' => $sidebar_categories,
                            'ignore_sticky_posts' => true,
                        ));

                        if ($sidebar_related->have_posts()) :
                            while ($sidebar_related->have_posts()) :
                                $sidebar_related->the_post();
                                ?>
                                <a class="sidebar-related-item" href="<?php the_permalink(); ?>">
                                    <span><?php the_title(); ?></span>
                                    <small><?php echo esc_html(get_the_date('Y.m.d')); ?></small>
                                </a>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                        else :
                            echo '<p>暫無相關主題文章。</p>';
                        endif;
                        ?>
                    </div>
                </section>
                <?php if (is_active_sidebar('article-sidebar')) : ?>
                    <?php dynamic_sidebar('article-sidebar'); ?>
                <?php endif; ?>
            </aside>

            <section class="related-posts" style="grid-column:1/-1;">
                <h2>相關文章</h2>
                <div class="grid grid-3">
                    <?php
                    $categories = wp_get_post_categories(get_the_ID());
                    $related = new WP_Query(array(
                        'posts_per_page' => 3,
                        'post__not_in' => array(get_the_ID()),
                        'category__in' => $categories,
                        'ignore_sticky_posts' => true,
                    ));

                    if ($related->have_posts()) :
                        while ($related->have_posts()) :
                            $related->the_post();
                            spoilerlab_article_card();
                        endwhile;
                        wp_reset_postdata();
                    else :
                        echo '<p>暫無相關文章。</p>';
                    endif;
                    ?>
                </div>
            </section>

            <nav class="post-navigation" style="grid-column:1/-1;" aria-label="文章導覽">
                <div><?php previous_post_link('%link', '上一篇：%title'); ?></div>
                <div><?php next_post_link('%link', '下一篇：%title'); ?></div>
            </nav>
        </div>
    <?php endwhile; ?>
</main>
<?php
get_footer();
