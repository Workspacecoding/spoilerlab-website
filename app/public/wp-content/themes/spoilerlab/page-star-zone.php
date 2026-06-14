<?php
/**
 * Template Name: 明星專區
 *
 * @package SpoilerLab
 */

get_header();

$star_categories = array('兩岸三地', '韓國', '日本', '歐美', '相關新聞');
$selected_star = isset($_GET['star_area']) ? sanitize_text_field(wp_unslash($_GET['star_area'])) : '';
$keyword = isset($_GET['keyword']) ? sanitize_text_field(wp_unslash($_GET['keyword'])) : '';
$paged = max(1, get_query_var('paged') ? get_query_var('paged') : get_query_var('page'));
$star_query_args = array(
    'post_type' => 'post',
    'posts_per_page' => 12,
    'paged' => $paged,
    's' => $keyword,
    'ignore_sticky_posts' => true,
);

if ($selected_star) {
    $selected_ids = spoilerlab_category_ids_by_names(array($selected_star));
    if ('相關新聞' === $selected_star) {
        $star_query_args['category__in'] = $selected_ids;
    } else {
        $actor_ids = spoilerlab_category_ids_by_names(array('演員介紹'));
        $star_query_args['category__and'] = array_merge($actor_ids, $selected_ids);
    }
} else {
    $star_query_args['category__in'] = spoilerlab_category_ids_by_names(array('演員介紹', '相關新聞', '兩岸三地', '韓國', '日本', '歐美'));
}

$star_query = new WP_Query($star_query_args);
?>
<main id="primary" class="site-main">
    <section class="archive-hero">
        <div class="container">
            <h1>明星專區</h1>
            <p>演員介紹、代表作品、角色資料與相關新聞。</p>
        </div>
    </section>

    <section class="filter-panel">
        <div class="container">
            <form class="search-filter-form" method="get" action="<?php echo esc_url(get_permalink()); ?>">
                <label class="screen-reader-text" for="star-area">分類</label>
                <select id="star-area" name="star_area">
                    <option value="">全部明星</option>
                    <?php foreach ($star_categories as $star_category) : ?>
                        <option value="<?php echo esc_attr($star_category); ?>" <?php selected($selected_star, $star_category); ?>><?php echo esc_html($star_category); ?></option>
                    <?php endforeach; ?>
                </select>
                <label class="screen-reader-text" for="star-keyword">搜尋</label>
                <input id="star-keyword" type="search" name="keyword" value="<?php echo esc_attr($keyword); ?>" placeholder="搜尋演員、作品或新聞">
                <button type="submit">篩選</button>
            </form>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid grid-3">
                <?php
                if ($star_query->have_posts()) :
                    while ($star_query->have_posts()) :
                        $star_query->the_post();
                        spoilerlab_article_card();
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>目前沒有符合條件的明星文章。</p>';
                endif;
                ?>
            </div>
            <div class="pagination">
                <?php
                echo paginate_links(array(
                    'total' => $star_query->max_num_pages,
                    'current' => $paged,
                    'add_args' => array_filter(array(
                        'star_area' => $selected_star,
                        'keyword' => $keyword,
                    )),
                ));
                ?>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
