<?php
/**
 * Front page template.
 *
 * @package SpoilerLab
 */

$hero_images = array_filter(array(
    spoilerlab_image_field_url('spoilerlab_hero_image_1', 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=1800&q=82'),
    spoilerlab_image_field_url('spoilerlab_hero_image_2', 'https://images.unsplash.com/photo-1517602302552-471fe67acf66?auto=format&fit=crop&w=1800&q=82'),
    spoilerlab_image_field_url('spoilerlab_hero_image_3', 'https://images.unsplash.com/photo-1524985069026-dd778a71c7b4?auto=format&fit=crop&w=1800&q=82'),
    spoilerlab_image_field_url('spoilerlab_hero_image_4', 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=1800&q=82'),
));

get_header();
?>
<main id="primary" class="site-main">
    <section class="hero" data-hero-carousel>
        <div class="hero-slides" aria-hidden="true">
            <?php foreach ($hero_images as $index => $hero_image) : ?>
                <div class="hero-slide <?php echo 0 === $index ? 'is-active' : ''; ?>" style="background-image:url('<?php echo esc_url($hero_image); ?>');"></div>
            <?php endforeach; ?>
        </div>
        <div class="container hero-inner">
            <div class="hero-copy">
                <span class="eyebrow"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_hero_eyebrow', '影劇解析 × 劇情研究 × 演員資料庫')); ?></span>
                <h1><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_hero_title', '劇透研究所')); ?></h1>
                <p class="lead"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_hero_lead', '用最短時間看懂一部作品')); ?></p>
                <p><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_hero_description', '劇情解析、角色介紹、演員資料、觀看順序與結局分析')); ?></p>
                <div class="button-row">
                    <a class="button" href="<?php echo esc_url(spoilerlab_get_acf_value('spoilerlab_hero_primary_url', '#latest')); ?>"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_hero_primary_text', '開始閱讀')); ?></a>
                    <a class="button secondary" href="<?php echo esc_url(spoilerlab_get_acf_value('spoilerlab_hero_secondary_url', '#newsletter')); ?>"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_hero_secondary_text', '免費訂閱')); ?></a>
                </div>
            </div>
        </div>
    </section>

    <section class="section dark">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2 class="section-title"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_home_popular_title', '本週熱門影劇')); ?></h2>
                    <p class="section-description"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_home_popular_desc', '用分類與閱讀量整理最值得追的作品。')); ?></p>
                </div>
                <a class="button secondary" href="<?php echo esc_url(home_url('/recommended-dramas/')); ?>">查看全部</a>
            </div>
            <div class="carousel drama-carousel" data-carousel data-autoplay="true">
                <button class="carousel-button carousel-button-prev" type="button" data-carousel-prev aria-label="上一批本週熱門影劇">‹</button>
                <div class="rail-scroll drama-rail" data-carousel-track aria-label="本週熱門影劇列表">
                    <?php
                    $popular_dramas = new WP_Query(array(
                        'posts_per_page' => 12,
                        'category__in' => spoilerlab_category_ids_by_names(array('韓劇', '陸劇', '美劇', '台劇', '電影', '動漫')),
                        'ignore_sticky_posts' => true,
                    ));

                    if ($popular_dramas->have_posts()) :
                        while ($popular_dramas->have_posts()) :
                            $popular_dramas->the_post();
                            ?>
                            <article class="drama-card">
                                <a class="card-media" href="<?php the_permalink(); ?>"><?php spoilerlab_post_thumbnail(); ?></a>
                                <div class="card-body">
                                    <div class="meta-row"><?php echo wp_kses_post(spoilerlab_category_pill()); ?></div>
                                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                    <a class="pill" href="<?php the_permalink(); ?>">閱讀文章</a>
                                </div>
                            </article>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        foreach (array('韓劇熱榜作品', '美劇高分片單', '電影話題作品', '動漫必看新番', '台劇口碑新作', '陸劇話題作品', '懸疑電影片單', '動漫必看續作', '犯罪懸疑精選', '療癒愛情劇單', '科幻世界觀入門', '家庭群像好評作') as $title) :
                            ?>
                            <article class="drama-card">
                                <a class="card-media" href="#"><img class="card-image" src="<?php echo esc_url(spoilerlab_get_fallback_image()); ?>" alt="<?php echo esc_attr($title); ?>"></a>
                                <div class="card-body">
                                    <div class="meta-row"><span class="pill">影劇推薦</span></div>
                                    <h3><a href="#"><?php echo esc_html($title); ?></a></h3>
                                    <a class="pill" href="#">閱讀文章</a>
                                </div>
                            </article>
                            <?php
                        endforeach;
                    endif;
                    ?>
                </div>
                <button class="carousel-button carousel-button-next" type="button" data-carousel-next aria-label="下一批本週熱門影劇">›</button>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2 class="section-title"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_home_analysis_title', '熱門劇情解析')); ?></h2>
                    <p class="section-description"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_home_analysis_desc', '劇情解析、結局解析、彩蛋整理與世界觀研究。')); ?></p>
                </div>
            </div>
            <div class="topic-carousel" data-topic-carousel>
                <button class="topic-nav topic-nav-prev" type="button" data-topic-prev aria-label="上一個劇情分類">‹</button>
                <div class="topic-list compact-topics" data-topic-track>
                    <?php foreach (array('劇情解析', '結局解析', '彩蛋整理', '世界觀研究') as $topic) : ?>
                        <a class="topic-link" href="<?php echo esc_url(spoilerlab_category_url($topic)); ?>"><?php echo esc_html($topic); ?></a>
                    <?php endforeach; ?>
                </div>
                <button class="topic-nav topic-nav-next" type="button" data-topic-next aria-label="下一個劇情分類">›</button>
            </div>
            <div class="analysis-list">
                <?php
                $analysis_query = new WP_Query(array(
                    'posts_per_page' => 4,
                    'category__in' => spoilerlab_category_ids_by_names(array('劇情解析', '結局解析', '彩蛋整理', '世界觀研究')),
                    'ignore_sticky_posts' => true,
                ));

                if ($analysis_query->have_posts()) :
                    while ($analysis_query->have_posts()) :
                        $analysis_query->the_post();
                        ?>
                        <article class="analysis-card">
                            <a class="analysis-media" href="<?php the_permalink(); ?>">
                                <?php spoilerlab_post_thumbnail('spoilerlab-card', 'analysis-image'); ?>
                            </a>
                            <div class="analysis-body">
                                <div class="meta-row">
                                    <?php echo wp_kses_post(spoilerlab_category_pill()); ?>
                                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
                                </div>
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
                                <a class="read-more-link" href="<?php the_permalink(); ?>">閱讀解析</a>
                            </div>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    $fallback_analysis = array(
                        array('title' => '劇情解析：三分鐘看懂主線與角色動機', 'type' => '劇情解析', 'desc' => '整理故事背景、人物關係與核心衝突，適合先快速掌握作品全貌。'),
                        array('title' => '結局解析：最後一幕代表什麼意思', 'type' => '結局解析', 'desc' => '拆解結局轉折、伏筆回收與續集可能性，避免看完還卡在疑問裡。'),
                        array('title' => '彩蛋整理：片尾細節與隱藏訊息', 'type' => '彩蛋整理', 'desc' => '把容易錯過的畫面、台詞與致敬元素整理成可收藏的清單。'),
                        array('title' => '世界觀研究：設定規則與時間線整理', 'type' => '世界觀研究', 'desc' => '用資料庫方式拆解作品設定、時間線、勢力關係與關鍵名詞。'),
                    );

                    foreach ($fallback_analysis as $item) :
                        ?>
                        <article class="analysis-card">
                            <a class="analysis-media" href="<?php echo esc_url(spoilerlab_category_url($item['type'])); ?>">
                                <img class="analysis-image" src="<?php echo esc_url(spoilerlab_get_fallback_image()); ?>" alt="<?php echo esc_attr($item['title']); ?>" loading="lazy">
                            </a>
                            <div class="analysis-body">
                                <div class="meta-row">
                                    <span class="pill"><?php echo esc_html($item['type']); ?></span>
                                    <span>精選</span>
                                </div>
                                <h3><a href="<?php echo esc_url(spoilerlab_category_url($item['type'])); ?>"><?php echo esc_html($item['title']); ?></a></h3>
                                <p><?php echo esc_html($item['desc']); ?></p>
                                <a class="read-more-link" href="<?php echo esc_url(spoilerlab_category_url($item['type'])); ?>">查看分類</a>
                            </div>
                        </article>
                        <?php
                    endforeach;
                endif;
                ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_home_actor_title', '熱門演員')); ?></h2>
            </div>
            <div class="carousel actor-carousel" data-carousel data-autoplay="true">
                <button class="carousel-button carousel-button-prev" type="button" data-carousel-prev aria-label="上一批熱門演員">‹</button>
                <div class="rail-scroll actor-rail" data-carousel-track aria-label="熱門演員列表">
                    <?php
                    $actor_category_ids = spoilerlab_category_ids_by_names(array('演員介紹', '韓國'));
                    $actor_query_args = array(
                        'posts_per_page' => 8,
                        'ignore_sticky_posts' => true,
                    );

                    if (2 === count($actor_category_ids)) {
                        $actor_query_args['category__and'] = $actor_category_ids;
                    } else {
                        $actor_query_args['category__in'] = spoilerlab_category_ids_by_names(array('演員介紹'));
                    }

                    $actor_posts = new WP_Query($actor_query_args);

                    if ($actor_posts->have_posts()) :
                        while ($actor_posts->have_posts()) :
                            $actor_posts->the_post();
                            ?>
                            <article class="actor-card">
                                <a class="card-media" href="<?php the_permalink(); ?>">
                                    <?php
                                    $actor_image_url = get_post_meta(get_the_ID(), 'actor_image_url', true);
                                    if (has_post_thumbnail()) {
                                        the_post_thumbnail('spoilerlab-portrait', array('class' => 'card-image'));
                                    } elseif ($actor_image_url) {
                                        printf('<img class="card-image" src="%s" alt="%s" loading="lazy">', esc_url($actor_image_url), esc_attr(get_the_title()));
                                    } else {
                                        printf('<img class="card-image" src="%s" alt="%s" loading="lazy">', esc_url(spoilerlab_get_fallback_image('portrait')), esc_attr(get_the_title()));
                                    }
                                    ?>
                                </a>
                                <div class="card-body">
                                    <strong><?php the_title(); ?></strong>
                                </div>
                            </article>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        $actors = array(
                            array('name' => '熱門演員資料', 'work' => '代表作品整理'),
                            array('name' => '演員作品年表', 'work' => '主演劇集與電影'),
                            array('name' => '角色關係整理', 'work' => '人氣角色與作品'),
                            array('name' => '演員入門指南', 'work' => '必看代表作'),
                            array('name' => '韓劇演員專題', 'work' => '近期主演與代表作'),
                            array('name' => '電影演員片單', 'work' => '入門必看作品'),
                            array('name' => '人氣配角研究', 'work' => '角色魅力與作品表'),
                            array('name' => '新生代演員庫', 'work' => '值得追的新作品'),
                        );
                        foreach ($actors as $actor) :
                            ?>
                            <article class="actor-card">
                                <a class="card-media" href="<?php echo esc_url(spoilerlab_category_url('演員介紹')); ?>">
                                    <img class="card-image" src="<?php echo esc_url(spoilerlab_get_fallback_image('portrait')); ?>" alt="<?php echo esc_attr($actor['name']); ?>" loading="lazy">
                                </a>
                                <div class="card-body">
                                    <strong><?php echo esc_html($actor['name']); ?></strong>
                                </div>
                            </article>
                            <?php
                        endforeach;
                    endif;
                    ?>
                </div>
                <button class="carousel-button carousel-button-next" type="button" data-carousel-next aria-label="下一批熱門演員">›</button>
            </div>

            <div class="ticker-panel" aria-label="明星快訊">
                <div class="ticker-label"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_home_ticker_label', '明星快訊')); ?></div>
                <div class="ticker-window">
                    <div class="ticker-track">
                        <?php
                        $celebrity_news = new WP_Query(array(
                            'posts_per_page' => 6,
                            'category__in' => spoilerlab_category_ids_by_names(array('相關新聞', '演員介紹')),
                            'ignore_sticky_posts' => true,
                        ));

                        $ticker_items = array();
                        if ($celebrity_news->have_posts()) :
                            while ($celebrity_news->have_posts()) :
                                $celebrity_news->the_post();
                                $ticker_items[] = array(
                                    'title' => get_the_title(),
                                    'url' => get_permalink(),
                                );
                            endwhile;
                            wp_reset_postdata();
                        else :
                            $ticker_items = array(
                                array('title' => '《花路便利店》主演新作消息整理', 'url' => home_url('/celebrity-news/')),
                                array('title' => '韓劇演員代表作品與入坑順序更新', 'url' => home_url('/actor-introductions/')),
                                array('title' => '人氣配角專題：角色魅力與作品表', 'url' => home_url('/actor-introductions/')),
                                array('title' => '本週演員搜尋熱度與作品推薦整理', 'url' => home_url('/stars/')),
                            );
                        endif;

                        for ($ticker_loop = 0; $ticker_loop < 2; $ticker_loop++) :
                            foreach ($ticker_items as $item) :
                                ?>
                                <a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['title']); ?></a>
                                <?php
                            endforeach;
                        endfor;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section watch-guide-home-section">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2 class="section-title"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_home_watch_title', '追劇指南')); ?></h2>
                    <p class="section-description"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_home_watch_desc', '平台比較、觀看教學、優惠方案與訂閱推薦。')); ?></p>
                </div>
            </div>
            <div class="topic-list compact-topics">
                <?php foreach (array('平台比較', '觀看教學', '優惠方案', '訂閱推薦') as $guide_tag) : ?>
                    <a class="topic-link" href="<?php echo esc_url(spoilerlab_tag_url($guide_tag)); ?>"><?php echo esc_html($guide_tag); ?></a>
                <?php endforeach; ?>
            </div>
            <div class="analysis-list">
                <?php
                $guide_terms = array_filter(array_map(function ($tag_name) {
                    $term = get_term_by('name', $tag_name, 'post_tag');
                    return $term ? (int) $term->term_id : 0;
                }, array('平台比較', '觀看教學', '優惠方案', '訂閱推薦')));

                $guide_posts = new WP_Query(array(
                    'posts_per_page' => 3,
                    'tag__in' => $guide_terms,
                    'ignore_sticky_posts' => true,
                ));

                if ($guide_posts->have_posts()) :
                    while ($guide_posts->have_posts()) :
                        $guide_posts->the_post();
                        ?>
                        <article class="analysis-card">
                            <a class="analysis-media" href="<?php the_permalink(); ?>">
                                <?php spoilerlab_post_thumbnail('spoilerlab-card', 'analysis-image'); ?>
                            </a>
                            <div class="analysis-body">
                                <div class="meta-row">
                                    <?php
                                    $post_tags = get_the_tags();
                                    if (!empty($post_tags)) {
                                        echo '<span class="pill">' . esc_html($post_tags[0]->name) . '</span>';
                                    } else {
                                        echo wp_kses_post(spoilerlab_category_pill());
                                    }
                                    ?>
                                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
                                </div>
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
                                <a class="read-more-link" href="<?php the_permalink(); ?>">閱讀指南</a>
                            </div>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    foreach (array(
                        array('title' => '串流平台比較：哪個平台最適合追劇', 'type' => '平台比較'),
                        array('title' => '訂閱教學：付款、字幕與裝置設定', 'type' => '觀看教學'),
                        array('title' => '優惠方案整理：月費年費怎麼選', 'type' => '優惠方案'),
                        array('title' => '訂閱推薦：依照追劇習慣選方案', 'type' => '訂閱推薦'),
                    ) as $guide_item) :
                        ?>
                        <article class="analysis-card">
                            <a class="analysis-media" href="<?php echo esc_url(home_url('/watch-guide/')); ?>">
                                <img class="analysis-image" src="<?php echo esc_url(spoilerlab_get_fallback_image()); ?>" alt="<?php echo esc_attr($guide_item['title']); ?>" loading="lazy">
                            </a>
                            <div class="analysis-body">
                                <div class="meta-row">
                                    <span class="pill"><?php echo esc_html($guide_item['type']); ?></span>
                                    <span>指南</span>
                                </div>
                                <h3><a href="<?php echo esc_url(home_url('/watch-guide/')); ?>"><?php echo esc_html($guide_item['title']); ?></a></h3>
                                <p>追劇前先選對平台、方案與觀看方式，省時間也省預算。</p>
                                <a class="read-more-link" href="<?php echo esc_url(home_url('/watch-guide/')); ?>">閱讀指南</a>
                            </div>
                        </article>
                        <?php
                    endforeach;
                endif;
                ?>
            </div>
        </div>
    </section>

    <section class="ad-section compact-ad-section">
        <div class="container">
            <div class="compact-ad-slot">
                <?php echo wp_kses_post(spoilerlab_ad_slot('追劇指南與最新文章之間')); ?>
            </div>
        </div>
    </section>

    <section id="latest" class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_home_latest_title', '最新文章')); ?></h2>
                <p class="section-description"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_home_latest_desc', '適合大量發布的 SEO 文章列表。')); ?></p>
            </div>
            <div class="grid grid-3">
                <?php
                $latest_posts = new WP_Query(array(
                    'posts_per_page' => 6,
                    'category__in' => spoilerlab_category_ids_by_names(array('韓劇', '陸劇', '美劇', '台劇', '電影', '動漫')),
                    'category__not_in' => spoilerlab_category_ids_by_names(array('平台比較', '觀看教學', '優惠方案', '訂閱推薦', '演員介紹', '兩岸三地', '韓國', '日本', '歐美', '相關新聞')),
                    'ignore_sticky_posts' => true,
                ));
                $count = 0;

                if ($latest_posts->have_posts()) :
                    while ($latest_posts->have_posts()) :
                        $latest_posts->the_post();
                        $count++;
                        spoilerlab_article_card();
                        if (3 === $count) {
                            echo '<div style="grid-column:1/-1;">' . wp_kses_post(spoilerlab_ad_slot('首頁文章列表中間')) . '</div>';
                        }
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>尚無文章，開始發布第一篇影劇解析吧。</p>';
                endif;
                ?>
            </div>
        </div>
    </section>

    <section id="newsletter" class="section newsletter-band">
        <div class="container newsletter-inner">
            <div>
                <h2 class="section-title"><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_home_newsletter_title', '免費訂閱《劇透週報》')); ?></h2>
                <p><?php echo esc_html(spoilerlab_get_acf_value('spoilerlab_home_newsletter_desc', '每週整理熱門影劇、最新解析與必看作品推薦')); ?></p>
            </div>
            <?php echo do_shortcode('[spoilerlab_newsletter]'); ?>
        </div>
    </section>
</main>
<?php
get_footer();
