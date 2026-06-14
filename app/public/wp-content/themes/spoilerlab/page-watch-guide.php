<?php
/**
 * Template Name: 追劇指南
 *
 * @package SpoilerLab
 */

get_header();

$guide_tags = array('平台比較', '觀看教學', '優惠方案', '訂閱推薦');
$selected_guide = isset($_GET['guide']) ? sanitize_text_field(wp_unslash($_GET['guide'])) : '';
$keyword = isset($_GET['keyword']) ? sanitize_text_field(wp_unslash($_GET['keyword'])) : '';
$paged = max(1, get_query_var('paged') ? get_query_var('paged') : get_query_var('page'));
$tag_ids = array_filter(array_map(function ($tag_name) {
    $term = get_term_by('name', $tag_name, 'post_tag');
    return $term ? (int) $term->term_id : 0;
}, $guide_tags));
$query_args = array(
    'post_type' => 'post',
    'posts_per_page' => 12,
    'paged' => $paged,
    's' => $keyword,
    'ignore_sticky_posts' => true,
);

if ($selected_guide) {
    $term = get_term_by('name', $selected_guide, 'post_tag');
    $query_args['tag__in'] = $term ? array((int) $term->term_id) : array(0);
} else {
    $query_args['tag__in'] = $tag_ids;
}

$guide_query = new WP_Query($query_args);
?>
<main id="primary" class="site-main">
    <section class="archive-hero">
        <div class="container">
            <h1>追劇指南</h1>
            <p>平台比較、觀看教學、優惠方案與訂閱推薦。</p>
        </div>
    </section>

    <section class="filter-panel">
        <div class="container">
            <form class="search-filter-form" method="get" action="<?php echo esc_url(get_permalink()); ?>">
                <label class="screen-reader-text" for="guide">分類</label>
                <select id="guide" name="guide">
                    <option value="">全部指南</option>
                    <?php foreach ($guide_tags as $guide_tag) : ?>
                        <option value="<?php echo esc_attr($guide_tag); ?>" <?php selected($selected_guide, $guide_tag); ?>><?php echo esc_html($guide_tag); ?></option>
                    <?php endforeach; ?>
                </select>
                <label class="screen-reader-text" for="guide-keyword">搜尋</label>
                <input id="guide-keyword" type="search" name="keyword" value="<?php echo esc_attr($keyword); ?>" placeholder="搜尋平台、方案或教學">
                <button type="submit">篩選</button>
            </form>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid grid-3">
                <?php
                if ($guide_query->have_posts()) :
                    while ($guide_query->have_posts()) :
                        $guide_query->the_post();
                        spoilerlab_article_card();
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>目前沒有符合條件的追劇指南。</p>';
                endif;
                ?>
            </div>
            <div class="pagination">
                <?php
                echo paginate_links(array(
                    'total' => $guide_query->max_num_pages,
                    'current' => $paged,
                    'add_args' => array_filter(array(
                        'guide' => $selected_guide,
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
