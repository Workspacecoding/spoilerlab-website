<?php
/**
 * Template Name: 推薦影劇
 *
 * @package SpoilerLab
 */

get_header();

$genre_slugs = array('韓劇', '陸劇', '美劇', '台劇', '電影', '動漫');
$selected_genre = isset($_GET['genre']) ? sanitize_text_field(wp_unslash($_GET['genre'])) : '';
$keyword = isset($_GET['keyword']) ? sanitize_text_field(wp_unslash($_GET['keyword'])) : '';
$paged = max(1, get_query_var('paged') ? get_query_var('paged') : get_query_var('page'));
$tax_query = array();

if ($selected_genre) {
    $tax_query[] = array(
        'taxonomy' => 'category',
        'field' => 'term_id',
        'terms' => spoilerlab_category_ids_by_names(array($selected_genre)),
    );
}

$recommended_query = new WP_Query(array(
    'post_type' => 'post',
    'posts_per_page' => 12,
    'paged' => $paged,
    's' => $keyword,
    'tax_query' => $tax_query,
    'category__not_in' => spoilerlab_category_ids_by_names(array('平台比較', '觀看教學', '優惠方案', '訂閱推薦', '演員介紹', '兩岸三地', '韓國', '日本', '歐美', '相關新聞')),
    'ignore_sticky_posts' => true,
));
?>
<main id="primary" class="site-main">
    <section class="archive-hero">
        <div class="container">
            <h1>推薦影劇</h1>
            <p>韓劇、陸劇、美劇、台劇、電影與動漫的高效率追劇入口。</p>
        </div>
    </section>
    <section class="filter-panel">
        <div class="container">
            <form class="search-filter-form" method="get" action="<?php echo esc_url(get_permalink()); ?>">
                <label class="screen-reader-text" for="genre">分類</label>
                <select id="genre" name="genre">
                    <option value="">全部分類</option>
                    <?php foreach ($genre_slugs as $genre) : ?>
                        <option value="<?php echo esc_attr($genre); ?>" <?php selected($selected_genre, $genre); ?>><?php echo esc_html($genre); ?></option>
                    <?php endforeach; ?>
                </select>
                <label class="screen-reader-text" for="keyword">搜尋</label>
                <input id="keyword" type="search" name="keyword" value="<?php echo esc_attr($keyword); ?>" placeholder="搜尋作品、演員或主題">
                <button type="submit">篩選</button>
            </form>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="grid grid-3">
                <?php
                if ($recommended_query->have_posts()) :
                    while ($recommended_query->have_posts()) :
                        $recommended_query->the_post();
                        spoilerlab_article_card();
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>目前沒有符合條件的推薦影劇。</p>';
                endif;
                ?>
            </div>
            <div class="pagination">
                <?php
                echo paginate_links(array(
                    'total' => $recommended_query->max_num_pages,
                    'current' => $paged,
                    'add_args' => array_filter(array(
                        'genre' => $selected_genre,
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
