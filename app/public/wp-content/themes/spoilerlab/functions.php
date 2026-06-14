<?php
/**
 * SpoilerLab theme functions.
 *
 * @package SpoilerLab
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SPOILERLAB_VERSION', '1.0.0');

function spoilerlab_setup()
{
    load_theme_textdomain('spoilerlab', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('custom-logo', array(
        'height' => 80,
        'width' => 240,
        'flex-height' => true,
        'flex-width' => true,
    ));

    register_nav_menus(array(
        'primary' => __('主選單', 'spoilerlab'),
    ));

    add_image_size('spoilerlab-card', 720, 420, true);
    add_image_size('spoilerlab-portrait', 420, 520, true);
}
add_action('after_setup_theme', 'spoilerlab_setup');

function spoilerlab_enqueue_assets()
{
    wp_enqueue_style('spoilerlab-style', get_stylesheet_uri(), array(), SPOILERLAB_VERSION);
    wp_enqueue_script('spoilerlab-main', get_template_directory_uri() . '/assets/js/main.js', array(), SPOILERLAB_VERSION, true);
}
add_action('wp_enqueue_scripts', 'spoilerlab_enqueue_assets');

function spoilerlab_register_sidebars()
{
    register_sidebar(array(
        'name' => __('文章側欄 / 推薦區', 'spoilerlab'),
        'id' => 'article-sidebar',
        'description' => __('可放置推薦文章、廣告或分類列表。', 'spoilerlab'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));
}
add_action('widgets_init', 'spoilerlab_register_sidebars');

function spoilerlab_default_menu()
{
    $items = array(
        array('label' => '首頁', 'url' => home_url('/')),
        array('label' => '推薦影劇', 'url' => home_url('/recommended-dramas/')),
        array('label' => '追劇指南', 'url' => home_url('/watch-guide/')),
        array('label' => '明星專區', 'url' => home_url('/stars/')),
        array('label' => '劇透週報', 'url' => home_url('/spoiler-weekly/')),
        array('label' => '諮詢合作', 'url' => home_url('/cooperation/')),
    );

    echo '<ul id="primary-menu" class="primary-menu">';
    foreach ($items as $item) {
        printf(
            '<li><a href="%s">%s</a></li>',
            esc_url($item['url']),
            esc_html($item['label'])
        );
    }
    echo '</ul>';
}

function spoilerlab_menu_title_labels($title)
{
    if ('訂閱資訊' === $title) {
        return '劇透週報';
    }

    return $title;
}
add_filter('nav_menu_item_title', 'spoilerlab_menu_title_labels');

function spoilerlab_ad_slot($context = '')
{
    $label = $context ? 'AdSense 廣告區塊預留：' . $context : 'AdSense 廣告區塊預留';
    return '<div class="ad-placeholder" role="complementary">' . esc_html($label) . '</div>';
}

function spoilerlab_author_profile()
{
    return array(
        'name' => '拾光',
        'url' => home_url('/author-shiguang/'),
        'image' => get_template_directory_uri() . '/assets/images/author-shiguang.png',
        'bio' => '寫影劇，也寫搜尋。拾光關注故事裡的伏筆、角色與世界觀，也熟悉 SEO 內容規劃，習慣把龐雜資訊整理成讀者能快速理解的路線。',
    );
}

function spoilerlab_get_fallback_image($variant = 'landscape')
{
    if ('portrait' === $variant) {
        return 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=800&q=75';
    }

    return 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=1200&q=75';
}

function spoilerlab_get_acf_value($field_name, $fallback = '')
{
    if (function_exists('get_field')) {
        $value = get_field($field_name);
        if ('' !== $value && null !== $value && false !== $value) {
            return $value;
        }
    }

    return $fallback;
}

function spoilerlab_image_field_url($field_name, $fallback = '')
{
    $image = spoilerlab_get_acf_value($field_name, '');

    if (is_array($image) && !empty($image['url'])) {
        return $image['url'];
    }

    if (is_numeric($image)) {
        $url = wp_get_attachment_image_url((int) $image, 'full');
        if ($url) {
            return $url;
        }
    }

    if (is_string($image) && $image) {
        return $image;
    }

    return $fallback;
}

function spoilerlab_post_thumbnail($size = 'spoilerlab-card', $class = 'card-image')
{
    if (has_post_thumbnail()) {
        the_post_thumbnail($size, array('class' => $class));
        return;
    }

    printf(
        '<img class="%s" src="%s" alt="%s" loading="lazy">',
        esc_attr($class),
        esc_url(spoilerlab_get_fallback_image()),
        esc_attr(get_the_title())
    );
}

function spoilerlab_primary_category($post_id = null)
{
    $categories = get_the_category($post_id);
    if (!empty($categories)) {
        return $categories[0];
    }

    return null;
}

function spoilerlab_category_pill($post_id = null)
{
    $category = spoilerlab_primary_category($post_id);
    if (!$category) {
        return '';
    }

    return sprintf(
        '<a class="pill" href="%s">%s</a>',
        esc_url(get_category_link($category)),
        esc_html($category->name)
    );
}

function spoilerlab_category_ids_by_names($names)
{
    $ids = array();

    foreach ($names as $name) {
        $id = get_cat_ID($name);
        if ($id) {
            $ids[] = $id;
        }
    }

    return $ids;
}

function spoilerlab_category_url($name)
{
    $id = get_cat_ID($name);
    if (!$id) {
        return home_url('/');
    }

    return get_category_link($id);
}

function spoilerlab_tag_url($name)
{
    $term = get_term_by('name', $name, 'post_tag');
    if (!$term) {
        return home_url('/');
    }

    return get_tag_link($term);
}

function spoilerlab_article_card($post_id = null)
{
    $post_id = $post_id ? $post_id : get_the_ID();
    ?>
    <article class="content-card">
        <a class="card-media" href="<?php echo esc_url(get_permalink($post_id)); ?>">
            <?php spoilerlab_post_thumbnail('spoilerlab-card', 'card-image'); ?>
        </a>
        <div class="card-body">
            <div class="meta-row">
                <?php echo wp_kses_post(spoilerlab_category_pill($post_id)); ?>
                <time datetime="<?php echo esc_attr(get_the_date('c', $post_id)); ?>"><?php echo esc_html(get_the_date('Y.m.d', $post_id)); ?></time>
            </div>
            <h3><a href="<?php echo esc_url(get_permalink($post_id)); ?>"><?php echo esc_html(get_the_title($post_id)); ?></a></h3>
            <p><?php echo esc_html(wp_trim_words(get_the_excerpt($post_id), 34)); ?></p>
        </div>
    </article>
    <?php
}

function spoilerlab_estimated_reading_time($post_id = null)
{
    $post_id = $post_id ? $post_id : get_the_ID();
    $content = wp_strip_all_tags(get_post_field('post_content', $post_id));
    $length = function_exists('mb_strlen') ? mb_strlen($content, 'UTF-8') : strlen($content);
    $minutes = max(1, (int) ceil($length / 650));

    return sprintf('%d 分鐘閱讀', $minutes);
}

function spoilerlab_reading_summary($post_id = null)
{
    $post_id = $post_id ? $post_id : get_the_ID();
    $seo_description = get_post_meta($post_id, 'seo_description', true);

    if ($seo_description) {
        return $seo_description;
    }

    if (has_excerpt($post_id)) {
        return get_the_excerpt($post_id);
    }

    return wp_trim_words(get_post_field('post_content', $post_id), 52);
}

function spoilerlab_reading_facts($post_id = null)
{
    $post_id = $post_id ? $post_id : get_the_ID();
    $facts = array(
        '閱讀時間' => spoilerlab_estimated_reading_time($post_id),
    );

    $meta_map = array(
        'article_type' => '文章類型',
        'target_keyword' => '目標關鍵字',
        'related_drama' => '關聯作品',
        'related_actor' => '關聯演員',
    );

    foreach ($meta_map as $key => $label) {
        $value = get_post_meta($post_id, $key, true);
        if ($value) {
            $facts[$label] = $value;
        }
    }

    return $facts;
}

function spoilerlab_register_keyword_cpt()
{
    $labels = array(
        'name' => '影劇關鍵字資料庫',
        'singular_name' => '影劇關鍵字',
        'menu_name' => '影劇關鍵字',
        'add_new_item' => '新增影劇關鍵字',
        'edit_item' => '編輯影劇關鍵字',
        'new_item' => '新增關鍵字',
        'view_item' => '檢視關鍵字',
        'search_items' => '搜尋關鍵字',
        'not_found' => '尚無關鍵字',
    );

    register_post_type('sl_keyword', array(
        'labels' => $labels,
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-search',
        'supports' => array('title'),
        'capability_type' => 'post',
        'show_in_rest' => true,
        'rest_base' => 'spoilerlab-keywords',
    ));
}
add_action('init', 'spoilerlab_register_keyword_cpt');

function spoilerlab_keyword_fields()
{
    return array(
        'sl_keyword' => '關鍵字',
        'sl_work_title' => '作品名稱',
        'sl_genre' => '類型',
        'sl_article_type' => '文章類型',
        'sl_search_intent' => '搜尋意圖',
        'sl_search_volume' => '預估搜尋量',
        'sl_competition' => '競爭程度',
        'sl_target_title' => '目標標題',
        'sl_publish_status' => '發文狀態',
        'sl_article_url' => '對應文章 URL',
        'sl_notes' => '備註',
    );
}

function spoilerlab_keyword_options($field)
{
    $options = array(
        'sl_genre' => array('韓劇', '陸劇', '美劇', '台劇', '電影', '動漫'),
        'sl_article_type' => array('劇情解析', '結局解析', '角色介紹', '演員介紹', '觀看順序', '世界觀研究', '彩蛋整理'),
        'sl_publish_status' => array('未撰寫', '已產文', '已審稿', '已發布'),
        'sl_competition' => array('低', '中', '高'),
    );

    return isset($options[$field]) ? $options[$field] : array();
}

function spoilerlab_add_keyword_metabox()
{
    add_meta_box('spoilerlab_keyword_meta', '關鍵字內容規劃', 'spoilerlab_render_keyword_metabox', 'sl_keyword', 'normal', 'high');
}
add_action('add_meta_boxes', 'spoilerlab_add_keyword_metabox');

function spoilerlab_render_keyword_metabox($post)
{
    wp_nonce_field('spoilerlab_save_keyword_meta', 'spoilerlab_keyword_nonce');
    echo '<div class="spoilerlab-admin-grid">';

    foreach (spoilerlab_keyword_fields() as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);
        $options = spoilerlab_keyword_options($key);

        echo '<p>';
        printf('<label for="%s"><strong>%s</strong></label>', esc_attr($key), esc_html($label));

        if (!empty($options)) {
            printf('<select id="%s" name="%s">', esc_attr($key), esc_attr($key));
            echo '<option value="">請選擇</option>';
            foreach ($options as $option) {
                printf('<option value="%1$s" %2$s>%1$s</option>', esc_attr($option), selected($value, $option, false));
            }
            echo '</select>';
        } elseif ('sl_notes' === $key || 'sl_search_intent' === $key) {
            printf('<textarea id="%s" name="%s" rows="4">%s</textarea>', esc_attr($key), esc_attr($key), esc_textarea($value));
        } else {
            $type = ('sl_search_volume' === $key) ? 'number' : 'text';
            printf('<input id="%s" type="%s" name="%s" value="%s">', esc_attr($key), esc_attr($type), esc_attr($key), esc_attr($value));
        }

        echo '</p>';
    }

    echo '</div>';
}

function spoilerlab_save_keyword_meta($post_id)
{
    if (!isset($_POST['spoilerlab_keyword_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['spoilerlab_keyword_nonce'])), 'spoilerlab_save_keyword_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    foreach (spoilerlab_keyword_fields() as $key => $label) {
        if (!isset($_POST[$key])) {
            delete_post_meta($post_id, $key);
            continue;
        }

        $raw = wp_unslash($_POST[$key]);
        $value = ('sl_notes' === $key || 'sl_search_intent' === $key) ? sanitize_textarea_field($raw) : sanitize_text_field($raw);
        update_post_meta($post_id, $key, $value);
    }
}
add_action('save_post_sl_keyword', 'spoilerlab_save_keyword_meta');

function spoilerlab_register_ai_meta()
{
    $fields = array(
        'ai_generated' => 'boolean',
        'ai_model' => 'string',
        'ai_prompt' => 'string',
        'ai_review_status' => 'string',
        'target_keyword' => 'string',
        'seo_title' => 'string',
        'seo_description' => 'string',
        'article_type' => 'string',
        'related_drama' => 'string',
        'related_actor' => 'string',
    );

    foreach ($fields as $key => $type) {
        register_post_meta('post', $key, array(
            'type' => $type,
            'single' => true,
            'show_in_rest' => true,
            'auth_callback' => function () {
                return current_user_can('edit_posts');
            },
            'sanitize_callback' => ('boolean' === $type) ? 'rest_sanitize_boolean' : 'sanitize_text_field',
        ));
    }
}
add_action('init', 'spoilerlab_register_ai_meta');

function spoilerlab_seed_categories()
{
    $category_groups = array(
        '劇種分類' => array('韓劇', '陸劇', '美劇', '台劇', '電影', '動漫'),
        '內容分類' => array('劇情解析', '結局解析', '角色介紹', '演員介紹', '觀看順序', '世界觀研究', '彩蛋整理'),
        '追劇指南' => array('平台比較', '觀看教學', '優惠方案', '訂閱推薦'),
        '明星專區' => array('兩岸三地', '韓國', '日本', '歐美', '相關新聞'),
    );

    foreach ($category_groups as $parent_name => $children) {
        $parent = term_exists($parent_name, 'category');
        if (!$parent) {
            $parent = wp_insert_term($parent_name, 'category');
        }

        if (is_wp_error($parent)) {
            continue;
        }

        $parent_id = is_array($parent) ? (int) $parent['term_id'] : (int) $parent;
        foreach ($children as $child_name) {
            if (!term_exists($child_name, 'category')) {
                wp_insert_term($child_name, 'category', array('parent' => $parent_id));
            }
        }
    }
}
add_action('after_switch_theme', 'spoilerlab_seed_categories');

function spoilerlab_seed_tags()
{
    foreach (array('平台比較', '觀看教學', '優惠方案', '訂閱推薦') as $tag_name) {
        if (!term_exists($tag_name, 'post_tag')) {
            wp_insert_term($tag_name, 'post_tag');
        }
    }
}
add_action('after_switch_theme', 'spoilerlab_seed_tags');

function spoilerlab_required_pages()
{
    return array(
        array(
            'title' => '推薦影劇',
            'slug' => 'recommended-dramas',
            'template' => 'page-recommended-dramas.php',
            'content' => '<p>依照韓劇、陸劇、美劇、台劇、電影與動漫分類整理推薦作品。</p>',
        ),
        array(
            'title' => '劇透週報',
            'slug' => 'spoiler-weekly',
            'template' => 'page-spoiler-weekly.php',
            'content' => '<p>免費訂閱《劇透週報》，每週收到熱門影劇、最新解析與必看作品推薦。</p>',
        ),
        array(
            'title' => '追劇指南',
            'slug' => 'watch-guide',
            'template' => 'page-watch-guide.php',
            'content' => '<p>整理平台比較、觀看教學、優惠方案與訂閱推薦。</p>',
        ),
        array(
            'title' => '明星專區',
            'slug' => 'stars',
            'template' => 'page-star-zone.php',
            'content' => '<p>整理演員介紹與相關新聞。</p>',
        ),
        array(
            'title' => '演員介紹',
            'slug' => 'actor-introductions',
            'template' => 'page-actor-introductions.php',
            'content' => '<p>演員資料、代表作品與角色整理。</p>',
        ),
        array(
            'title' => '相關新聞',
            'slug' => 'celebrity-news',
            'template' => 'page-celebrity-news.php',
            'content' => '<p>明星與演員相關新聞文章列表。</p>',
        ),
        array(
            'title' => '諮詢合作',
            'slug' => 'cooperation',
            'template' => 'page-cooperation.php',
            'content' => '<p>廣告合作、品牌合作、聯盟合作與內容合作洽詢。</p>',
        ),
        array(
            'title' => '拾光',
            'slug' => 'author-shiguang',
            'template' => 'page-author-shiguang.php',
            'content' => '<p>劇透研究所作者頁。</p>',
        ),
    );
}

function spoilerlab_seed_required_pages()
{
    foreach (spoilerlab_required_pages() as $page) {
        $existing = get_page_by_path($page['slug'], OBJECT, 'page');

        if ($existing) {
            update_post_meta($existing->ID, '_wp_page_template', $page['template']);
            continue;
        }

        $page_id = wp_insert_post(array(
            'post_title' => $page['title'],
            'post_name' => $page['slug'],
            'post_content' => $page['content'],
            'post_status' => 'publish',
            'post_type' => 'page',
            'post_author' => get_current_user_id() ? get_current_user_id() : 1,
        ), true);

        if (!is_wp_error($page_id)) {
            update_post_meta($page_id, '_wp_page_template', $page['template']);
        }
    }
}
add_action('after_switch_theme', 'spoilerlab_seed_required_pages');

function spoilerlab_seed_required_pages_from_admin()
{
    if (current_user_can('manage_options')) {
        spoilerlab_seed_categories();
        spoilerlab_seed_tags();
        spoilerlab_seed_required_pages();
    }
}
add_action('admin_init', 'spoilerlab_seed_required_pages_from_admin');

function spoilerlab_demo_posts()
{
    return array(
        array(
            'title' => '《午夜回聲》劇情解析：時間迴圈、真相線索與結局伏筆整理',
            'slug' => 'midnight-echo-plot-analysis',
            'excerpt' => '用時間線拆解《午夜回聲》的核心謎團，整理角色動機、關鍵線索與結局伏筆。',
            'categories' => array('劇情解析', '結局解析', '美劇'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '午夜回聲 劇情解析',
                'seo_title' => '《午夜回聲》劇情解析：時間迴圈與結局伏筆',
                'seo_description' => '完整整理《午夜回聲》的時間迴圈設定、角色動機、真相線索與結局伏筆，適合想快速看懂劇情的讀者。',
                'article_type' => '劇情解析',
                'related_drama' => '午夜回聲',
            ),
            'content' => '<p>《午夜回聲》是一部以時間迴圈包裝家庭創傷與案件真相的懸疑作品。本文會用最短路徑整理故事設定、人物動機與結局線索，讓讀者快速掌握主線。</p><h2>故事背景</h2><p>故事發生在一座海邊小鎮。女主角林夏在父親失蹤十週年當晚聽見舊錄音帶中的陌生聲音，隔天醒來卻回到同一天早晨。</p><h2>核心謎團</h2><p>時間迴圈並不是單純的超自然事件，而是與舊燈塔、失蹤案卷宗和母親留下的日記有關。每一次迴圈都揭露一個被刻意隱藏的細節。</p><h2>角色動機</h2><p>林夏想找回父親，警探周遠想彌補當年辦案失誤，鎮長則試圖維持小鎮表面的平靜。三人的目標互相衝突，也讓真相推進更有張力。</p><h2>結局伏筆</h2><p>結局中錄音帶最後出現的回聲，暗示林夏並不是第一個進入迴圈的人。這個伏筆也保留了第二季可以展開的世界觀。</p><h2>適合誰看</h2><p>如果你喜歡時間線整理、伏筆回收與懸疑推理，《午夜回聲》很適合列入追劇清單。</p>',
        ),
        array(
            'title' => '《花路便利店》角色介紹：主要人物關係、感情線與成長弧光',
            'slug' => 'flower-road-store-character-guide',
            'excerpt' => '整理《花路便利店》主要角色、人物關係、感情線與每位角色的成長重點。',
            'categories' => array('角色介紹', '演員介紹', '韓劇'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '花路便利店 角色介紹',
                'seo_title' => '《花路便利店》角色介紹：人物關係與感情線整理',
                'seo_description' => '快速看懂《花路便利店》的主要人物設定、感情線、角色成長與演員代表作品。',
                'article_type' => '角色介紹',
                'related_drama' => '花路便利店',
                'related_actor' => '韓序原、李多允',
            ),
            'content' => '<p>《花路便利店》用一間深夜便利店串起城市中不同人的選擇。角色看似日常，實際上每個人都背著一段未完成的故事。</p><h2>主要人物</h2><p>姜恩序是便利店夜班店員，擅長觀察客人卻不擅長面對自己。尹道賢是前職棒選手，因傷離開球場後開始重新理解人生。</p><h2>人物關係</h2><p>恩序與道賢的關係從誤會開始，慢慢變成彼此支撐。店長、常客與家人線則負責補足整部劇的生活感。</p><h2>感情線重點</h2><p>這部劇的感情線不靠灑狗血，而是透過小事累積信任。兩位主角的靠近，重點在於一起承認脆弱。</p><h2>角色成長</h2><p>恩序的弧光是從逃避夢想到願意再次嘗試，道賢則是從失去掌聲到找回生活節奏。</p><h2>演員亮點</h2><p>主演的表演偏自然派，適合喜歡溫暖療癒型韓劇的觀眾。</p>',
        ),
        array(
            'title' => '《星艦檔案》觀看順序：正傳、前傳、外傳怎麼看最順',
            'slug' => 'starship-archive-watch-order',
            'excerpt' => '整理《星艦檔案》系列正傳、前傳與外傳觀看順序，附新手入門與世界觀路線。',
            'categories' => array('觀看順序', '世界觀研究', '電影'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '星艦檔案 觀看順序',
                'seo_title' => '《星艦檔案》觀看順序：正傳前傳外傳完整整理',
                'seo_description' => '新手也能看懂的《星艦檔案》觀看順序，包含上映順、劇情時間線與世界觀補完路線。',
                'article_type' => '觀看順序',
                'related_drama' => '星艦檔案',
            ),
            'content' => '<p>《星艦檔案》系列作品多，很多新觀眾會卡在正傳、前傳與外傳到底該先看哪一部。本文用三種路線整理最適合的觀看順序。</p><h2>新手推薦順序</h2><p>建議先看正傳三部曲，因為角色關係最完整，也能最快理解聯邦、邊境星域與人工智慧議題。</p><h2>劇情時間線順序</h2><p>如果想按照世界觀年代觀看，可以從前傳電影開始，再接正傳第一集，最後補外傳影集。這種順序適合已經確定想深入研究設定的讀者。</p><h2>上映順序</h2><p>上映順序最能體會系列演化，包含美術風格、特效語言與主題從冒險轉向政治寓言的過程。</p><h2>外傳要不要看</h2><p>外傳不是理解主線的必要條件，但能補完邊境殖民地、星艦議會與反派種族的背景。</p><h2>最快補完建議</h2><p>只想快速跟上討論的人，看正傳三部曲加最新外傳電影即可；想研究世界觀的人，再回頭補前傳與影集。</p>',
        ),
        array(
            'title' => '《雨夜公寓》結局解析：最後房門打開的人是誰',
            'slug' => 'rainy-apartment-ending-explained',
            'excerpt' => '拆解《雨夜公寓》結局、角色視角與最後一幕的反轉含義。',
            'categories' => array('結局解析', '劇情解析', '台劇'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '雨夜公寓 結局解析',
                'seo_title' => '《雨夜公寓》結局解析：最後房門打開的人是誰',
                'seo_description' => '快速看懂《雨夜公寓》的結局反轉、角色視角與關鍵伏筆。',
                'article_type' => '結局解析',
                'related_drama' => '雨夜公寓',
            ),
            'content' => '<p>《雨夜公寓》的結局把前面看似零散的住戶故事收束成同一條時間線。真正的重點不是兇手是誰，而是每個人如何選擇隱瞞。</p><h2>結局重點</h2><p>最後打開房門的人代表事件仍未結束，也暗示主角的記憶仍有缺口。</p><h2>伏筆整理</h2><p>雨傘、電梯監視器與停電時間，是理解結局的三個關鍵。</p>',
        ),
        array(
            'title' => '《長安第九局》劇情解析：權謀線、案件線與角色陣營',
            'slug' => 'changan-ninth-bureau-plot-analysis',
            'excerpt' => '整理《長安第九局》的權謀主線、案件推進與主要角色陣營。',
            'categories' => array('劇情解析', '角色介紹', '陸劇'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '長安第九局 劇情解析',
                'seo_title' => '《長安第九局》劇情解析：權謀線與角色陣營',
                'seo_description' => '用角色陣營和案件時間線整理《長安第九局》的劇情主線。',
                'article_type' => '劇情解析',
                'related_drama' => '長安第九局',
            ),
            'content' => '<p>《長安第九局》以案件單元包裝朝堂權謀，每一案都會推進主角與第九局的身世謎團。</p><h2>角色陣營</h2><p>第九局、御史台與太府三方互相牽制，讓案件不只是破案，也牽動政治利益。</p><h2>觀看重點</h2><p>建議留意每集開頭的證物特寫，通常會在後半段成為反轉關鍵。</p>',
        ),
        array(
            'title' => '《霓虹庭院》角色介紹：四位主角的秘密與感情線',
            'slug' => 'neon-courtyard-character-guide',
            'excerpt' => '快速整理《霓虹庭院》四位主角設定、秘密與感情線走向。',
            'categories' => array('角色介紹', '演員介紹', '韓劇'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '霓虹庭院 角色介紹',
                'seo_title' => '《霓虹庭院》角色介紹：主角秘密與感情線',
                'seo_description' => '整理《霓虹庭院》主要角色、人際關係、秘密與感情線。',
                'article_type' => '角色介紹',
                'related_drama' => '霓虹庭院',
            ),
            'content' => '<p>《霓虹庭院》用合租屋串起四位主角的秘密。人物關係看似輕鬆，實際上每條線都指向一個未說出口的選擇。</p><h2>主要角色</h2><p>四位主角分別代表事業、家庭、愛情與自我認同的壓力。</p><h2>感情線</h2><p>感情線不是單純配對，而是讓角色面對自己真正害怕的事。</p>',
        ),
        array(
            'title' => '《北境航線》世界觀研究：航線制度、家族勢力與戰爭起點',
            'slug' => 'northern-route-worldbuilding',
            'excerpt' => '整理《北境航線》的世界觀設定、家族勢力與戰爭爆發背景。',
            'categories' => array('世界觀研究', '劇情解析', '美劇'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '北境航線 世界觀',
                'seo_title' => '《北境航線》世界觀研究：航線制度與家族勢力',
                'seo_description' => '看懂《北境航線》的航線制度、家族勢力、戰爭起點與世界觀規則。',
                'article_type' => '世界觀研究',
                'related_drama' => '北境航線',
            ),
            'content' => '<p>《北境航線》的世界觀建立在航線壟斷與家族盟約之上。理解航線制度，就能看懂主要衝突為何無法和平解決。</p><h2>航線制度</h2><p>航線不只是交通路線，也代表稅收、軍權與貿易控制權。</p><h2>戰爭起點</h2><p>第一場衝突來自邊境港口失守，背後其實是家族盟約破裂。</p>',
        ),
        array(
            'title' => '《夏日修復師》推薦理由：療癒節奏、角色成長與適合觀眾',
            'slug' => 'summer-restorer-recommendation',
            'excerpt' => '整理《夏日修復師》的推薦理由、療癒看點與適合入坑的觀眾。',
            'categories' => array('台劇', '劇情解析'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '夏日修復師 推薦',
                'seo_title' => '《夏日修復師》推薦理由：療癒節奏與角色成長',
                'seo_description' => '整理《夏日修復師》的療癒看點、角色成長與適合觀眾。',
                'article_type' => '劇情解析',
                'related_drama' => '夏日修復師',
            ),
            'content' => '<p>《夏日修復師》是一部節奏溫柔的台劇，故事從修復老屋開始，慢慢帶出每個角色的傷口。</p><h2>推薦理由</h2><p>它適合喜歡生活感、慢節奏與角色成長的觀眾。</p><h2>觀看重點</h2><p>每一次修復物件，都是角色重新理解過去的方式。</p>',
        ),
        array(
            'title' => '《銀河食堂》彩蛋整理：片尾畫面與前作連動一次看懂',
            'slug' => 'galaxy-diner-easter-eggs',
            'excerpt' => '整理《銀河食堂》的片尾彩蛋、前作連動與隱藏角色。',
            'categories' => array('彩蛋整理', '動漫'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '銀河食堂 彩蛋',
                'seo_title' => '《銀河食堂》彩蛋整理：片尾畫面與前作連動',
                'seo_description' => '整理《銀河食堂》的片尾彩蛋、前作連動、隱藏角色與續作伏筆。',
                'article_type' => '彩蛋整理',
                'related_drama' => '銀河食堂',
            ),
            'content' => '<p>《銀河食堂》看似是單元美食動畫，但片尾彩蛋其實把每集客人的故事串成同一條宇宙航線。</p><h2>片尾彩蛋</h2><p>第六集片尾出現的舊菜單，是前作主角曾經留下的物品。</p><h2>續作伏筆</h2><p>最後一顆未命名行星，暗示下一季會前往邊境星域。</p>',
        ),
        array(
            'title' => 'Netflix、Disney+、Prime Video 怎麼選：三大平台追劇比較',
            'slug' => 'streaming-platform-comparison-guide',
            'excerpt' => '從片庫、價格、畫質、家庭共享與適合族群比較主流串流平台。',
            'categories' => array('平台比較'),
            'tags' => array('平台比較', '訂閱推薦'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '串流平台 比較',
                'seo_title' => '串流平台比較：Netflix、Disney+、Prime Video 怎麼選',
                'seo_description' => '比較主流串流平台片庫、價格、畫質與適合觀眾，幫你選出最適合的追劇平台。',
                'article_type' => '平台比較',
            ),
            'content' => '<p>選串流平台前，最重要的是先確認自己常看的作品類型，而不是只看月費高低。</p><h2>比較重點</h2><p>片庫、獨家作品、畫質、裝置支援、家庭共享與字幕體驗都會影響實際追劇感受。</p><h2>推薦選法</h2><p>如果只想追熱門劇，可優先看獨家片單；如果家人一起使用，家庭方案與裝置數更重要。</p>',
        ),
        array(
            'title' => '串流平台訂閱教學：註冊、付款、字幕與裝置設定一次看',
            'slug' => 'streaming-subscription-tutorial',
            'excerpt' => '整理串流平台註冊付款、字幕設定、裝置登入與常見問題。',
            'categories' => array('觀看教學'),
            'tags' => array('觀看教學'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '串流平台 訂閱教學',
                'seo_title' => '串流平台訂閱教學：註冊付款與字幕設定',
                'seo_description' => '新手適用的串流平台訂閱教學，包含註冊、付款、字幕、裝置登入與取消訂閱。',
                'article_type' => '觀看教學',
            ),
            'content' => '<p>第一次訂閱串流平台時，建議先確認付款方式、支援裝置與字幕設定。</p><h2>訂閱流程</h2><p>一般流程是建立帳號、選擇方案、綁定付款方式，再到常用裝置登入。</p><h2>常見設定</h2><p>字幕語言、畫質、自動播放與觀看紀錄都可以先調整，後續使用會更順。</p>',
        ),
        array(
            'title' => '串流平台優惠方案整理：月費、年費、家庭方案怎麼買最划算',
            'slug' => 'streaming-discount-plans',
            'excerpt' => '整理串流平台常見優惠、家庭方案、年費方案與訂閱省錢策略。',
            'categories' => array('優惠方案'),
            'tags' => array('優惠方案', '訂閱推薦'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '串流平台 優惠方案',
                'seo_title' => '串流平台優惠方案整理：月費年費家庭方案怎麼選',
                'seo_description' => '整理串流平台優惠方案、年費折扣、家庭方案與適合的訂閱策略。',
                'article_type' => '優惠方案',
            ),
            'content' => '<p>優惠方案不一定代表最適合，重點是你會不會持續使用這個平台。</p><h2>月費與年費</h2><p>短期追劇適合月費，長期固定使用才適合年費。</p><h2>家庭方案</h2><p>多人使用時要確認同時觀看裝置數、個人化推薦與帳戶管理限制。</p>',
        ),
        array(
            'title' => '韓序原作品整理：代表作、角色特色與入坑推薦',
            'slug' => 'han-seoyuan-actor-profile',
            'excerpt' => '整理韓序原的代表作品、角色特色與適合新觀眾的入坑順序。',
            'categories' => array('演員介紹', '韓劇'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '韓序原 作品',
                'seo_title' => '韓序原作品整理：代表作與入坑推薦',
                'seo_description' => '整理韓序原代表作品、角色特色與適合入坑的觀看順序。',
                'article_type' => '演員介紹',
                'related_actor' => '韓序原',
            ),
            'content' => '<p>韓序原的角色多半帶有克制、溫柔與內在衝突，適合喜歡細膩表演的觀眾。</p><h2>代表作品</h2><p>可以先從口碑最高的都市情感劇開始，再補懸疑與職人題材作品。</p>',
        ),
        array(
            'title' => '韓序原',
            'slug' => 'actor-han-seoyuan-card',
            'excerpt' => '代表作品：《花路便利店》、《霓虹庭院》',
            'categories' => array('演員介紹', '韓國'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '韓序原 演員介紹',
                'seo_title' => '韓序原演員介紹：代表作品與角色整理',
                'seo_description' => '整理韓序原代表作品、角色特色與入門推薦。',
                'article_type' => '演員介紹',
                'related_actor' => '韓序原',
                'actor_image_url' => 'https://images.unsplash.com/photo-1509967419530-da38b4704bc6?auto=format&fit=crop&w=800&q=80',
            ),
            'content' => '<p>韓序原是劇透研究所範例演員資料，適合用來展示明星專區與首頁熱門演員圖卡。</p><h2>代表作品</h2><p>代表作品包含《花路便利店》與《霓虹庭院》，角色多帶有細膩情緒與成長線。</p>',
        ),
        array(
            'title' => '李多允',
            'slug' => 'actor-lee-dayun-card',
            'excerpt' => '代表作品：《午夜咖啡館》、《首爾雨季》',
            'categories' => array('演員介紹', '韓國'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '李多允 演員介紹',
                'seo_title' => '李多允演員介紹：代表作品與角色整理',
                'seo_description' => '整理李多允代表作品、角色特色與入門推薦。',
                'article_type' => '演員介紹',
                'related_actor' => '李多允',
                'actor_image_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=800&q=80',
            ),
            'content' => '<p>李多允是範例韓國演員卡資料，設定為都會愛情與生活劇常見主演類型。</p><h2>代表作品</h2><p>代表作品包含《午夜咖啡館》與《首爾雨季》，適合放在首頁熱門演員輪播中展示。</p>',
        ),
        array(
            'title' => '朴到賢',
            'slug' => 'actor-park-dohyun-card',
            'excerpt' => '代表作品：《第七搜查組》、《黑色星期三》',
            'categories' => array('演員介紹', '韓國'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '朴到賢 演員介紹',
                'seo_title' => '朴到賢演員介紹：代表作品與角色整理',
                'seo_description' => '整理朴到賢代表作品、角色特色與入門推薦。',
                'article_type' => '演員介紹',
                'related_actor' => '朴到賢',
                'actor_image_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=800&q=80',
            ),
            'content' => '<p>朴到賢是範例韓國演員卡資料，適合懸疑、犯罪與動作題材的角色展示。</p><h2>代表作品</h2><p>代表作品包含《第七搜查組》與《黑色星期三》，可用於明星專區演員資料範例。</p>',
        ),
        array(
            'title' => '鄭夏琳',
            'slug' => 'actor-jung-harin-card',
            'excerpt' => '代表作品：《春日病房》、《便利店的凌晨三點》',
            'categories' => array('演員介紹', '韓國'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '鄭夏琳 演員介紹',
                'seo_title' => '鄭夏琳演員介紹：代表作品與角色整理',
                'seo_description' => '整理鄭夏琳代表作品、角色特色與入門推薦。',
                'article_type' => '演員介紹',
                'related_actor' => '鄭夏琳',
                'actor_image_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=80',
            ),
            'content' => '<p>鄭夏琳是範例韓國演員卡資料，適合療癒劇與青春成長題材。</p><h2>代表作品</h2><p>代表作品包含《春日病房》與《便利店的凌晨三點》，可作為首頁熱門演員圖卡內容。</p>',
        ),
        array(
            'title' => '《花路便利店》主演確定回歸新作，角色路線可能延伸',
            'slug' => 'flower-road-store-cast-new-project-news',
            'excerpt' => '整理《花路便利店》主演新作消息，以及可能延伸的角色形象。',
            'categories' => array('相關新聞', '韓劇'),
            'meta' => array(
                'ai_generated' => true,
                'ai_model' => 'demo-seed',
                'ai_review_status' => '已審稿',
                'target_keyword' => '花路便利店 主演 新作',
                'seo_title' => '《花路便利店》主演新作消息整理',
                'seo_description' => '整理《花路便利店》主演新作消息、角色方向與後續作品關注重點。',
                'article_type' => '相關新聞',
                'related_drama' => '花路便利店',
                'related_actor' => '韓序原',
            ),
            'content' => '<p>《花路便利店》主演的新作消息公開後，許多觀眾關注角色形象是否會延續療癒路線。</p><h2>消息重點</h2><p>目前釋出的資訊顯示，新作會更偏職場與人物成長題材。</p>',
        ),
    );
}

function spoilerlab_seed_demo_posts()
{
    spoilerlab_seed_categories();
    spoilerlab_seed_tags();

    $admin_users = get_users(array(
        'role' => 'administrator',
        'number' => 1,
        'fields' => array('ID'),
    ));
    $author_id = !empty($admin_users) ? (int) $admin_users[0]->ID : 1;
    $created = 0;

    foreach (spoilerlab_demo_posts() as $demo_post) {
        $existing = get_page_by_path($demo_post['slug'], OBJECT, 'post');
        if ($existing) {
            continue;
        }

        $category_ids = spoilerlab_category_ids_by_names($demo_post['categories']);
        $post_id = wp_insert_post(array(
            'post_title' => $demo_post['title'],
            'post_name' => $demo_post['slug'],
            'post_excerpt' => $demo_post['excerpt'],
            'post_content' => $demo_post['content'],
            'post_status' => 'publish',
            'post_type' => 'post',
            'post_author' => $author_id,
            'post_category' => $category_ids,
        ), true);

        if (is_wp_error($post_id)) {
            continue;
        }

        foreach ($demo_post['meta'] as $key => $value) {
            update_post_meta($post_id, $key, $value);
        }

        if (!empty($demo_post['tags'])) {
            wp_set_post_tags($post_id, $demo_post['tags'], false);
        }

        $created++;
    }

    update_option('spoilerlab_demo_posts_seeded', count(spoilerlab_demo_posts()));
}
add_action('after_switch_theme', 'spoilerlab_seed_demo_posts');

function spoilerlab_seed_demo_posts_from_admin()
{
    if (current_user_can('manage_options')) {
        spoilerlab_seed_demo_posts();
    }
}
add_action('admin_init', 'spoilerlab_seed_demo_posts_from_admin');

function spoilerlab_register_acf_fields()
{
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_spoilerlab_home',
        'title' => '劇透研究所首頁設定',
        'fields' => array(
            array('key' => 'field_spoilerlab_hero_eyebrow', 'label' => 'Hero 小標', 'name' => 'spoilerlab_hero_eyebrow', 'type' => 'text', 'default_value' => '影劇解析 × 劇情研究 × 演員資料庫'),
            array('key' => 'field_spoilerlab_hero_title', 'label' => 'Hero 標題', 'name' => 'spoilerlab_hero_title', 'type' => 'text', 'default_value' => '劇透研究所'),
            array('key' => 'field_spoilerlab_hero_lead', 'label' => 'Hero 副標', 'name' => 'spoilerlab_hero_lead', 'type' => 'text', 'default_value' => '用最短時間看懂一部作品'),
            array('key' => 'field_spoilerlab_hero_description', 'label' => 'Hero 說明文字', 'name' => 'spoilerlab_hero_description', 'type' => 'textarea', 'rows' => 3, 'default_value' => '劇情解析、角色介紹、演員資料、觀看順序與結局分析'),
            array('key' => 'field_spoilerlab_hero_primary_text', 'label' => '主要 CTA 文字', 'name' => 'spoilerlab_hero_primary_text', 'type' => 'text', 'default_value' => '開始閱讀'),
            array('key' => 'field_spoilerlab_hero_primary_url', 'label' => '主要 CTA 連結', 'name' => 'spoilerlab_hero_primary_url', 'type' => 'text', 'default_value' => '#latest'),
            array('key' => 'field_spoilerlab_hero_secondary_text', 'label' => '次要 CTA 文字', 'name' => 'spoilerlab_hero_secondary_text', 'type' => 'text', 'default_value' => '免費訂閱'),
            array('key' => 'field_spoilerlab_hero_secondary_url', 'label' => '次要 CTA 連結', 'name' => 'spoilerlab_hero_secondary_url', 'type' => 'text', 'default_value' => '#newsletter'),
            array('key' => 'field_spoilerlab_hero_image_1', 'label' => 'Hero 輪播圖片 1', 'name' => 'spoilerlab_hero_image_1', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium'),
            array('key' => 'field_spoilerlab_hero_image_2', 'label' => 'Hero 輪播圖片 2', 'name' => 'spoilerlab_hero_image_2', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium'),
            array('key' => 'field_spoilerlab_hero_image_3', 'label' => 'Hero 輪播圖片 3', 'name' => 'spoilerlab_hero_image_3', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium'),
            array('key' => 'field_spoilerlab_hero_image_4', 'label' => 'Hero 輪播圖片 4', 'name' => 'spoilerlab_hero_image_4', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium'),
            array('key' => 'field_spoilerlab_home_popular_title', 'label' => '本週熱門影劇標題', 'name' => 'spoilerlab_home_popular_title', 'type' => 'text', 'default_value' => '本週熱門影劇'),
            array('key' => 'field_spoilerlab_home_popular_desc', 'label' => '本週熱門影劇說明', 'name' => 'spoilerlab_home_popular_desc', 'type' => 'text', 'default_value' => '用分類與閱讀量整理最值得追的作品。'),
            array('key' => 'field_spoilerlab_home_analysis_title', 'label' => '熱門劇情解析標題', 'name' => 'spoilerlab_home_analysis_title', 'type' => 'text', 'default_value' => '熱門劇情解析'),
            array('key' => 'field_spoilerlab_home_analysis_desc', 'label' => '熱門劇情解析說明', 'name' => 'spoilerlab_home_analysis_desc', 'type' => 'text', 'default_value' => '劇情解析、結局解析、彩蛋整理與世界觀研究。'),
            array('key' => 'field_spoilerlab_home_actor_title', 'label' => '熱門演員標題', 'name' => 'spoilerlab_home_actor_title', 'type' => 'text', 'default_value' => '熱門演員'),
            array('key' => 'field_spoilerlab_home_ticker_label', 'label' => '明星快訊標籤', 'name' => 'spoilerlab_home_ticker_label', 'type' => 'text', 'default_value' => '明星快訊'),
            array('key' => 'field_spoilerlab_home_watch_title', 'label' => '追劇指南標題', 'name' => 'spoilerlab_home_watch_title', 'type' => 'text', 'default_value' => '追劇指南'),
            array('key' => 'field_spoilerlab_home_watch_desc', 'label' => '追劇指南說明', 'name' => 'spoilerlab_home_watch_desc', 'type' => 'text', 'default_value' => '平台比較、觀看教學、優惠方案與訂閱推薦。'),
            array('key' => 'field_spoilerlab_home_latest_title', 'label' => '最新文章標題', 'name' => 'spoilerlab_home_latest_title', 'type' => 'text', 'default_value' => '最新文章'),
            array('key' => 'field_spoilerlab_home_latest_desc', 'label' => '最新文章說明', 'name' => 'spoilerlab_home_latest_desc', 'type' => 'text', 'default_value' => '適合大量發布的 SEO 文章列表。'),
            array('key' => 'field_spoilerlab_home_newsletter_title', 'label' => '電子報標題', 'name' => 'spoilerlab_home_newsletter_title', 'type' => 'text', 'default_value' => '免費訂閱《劇透週報》'),
            array('key' => 'field_spoilerlab_home_newsletter_desc', 'label' => '電子報說明', 'name' => 'spoilerlab_home_newsletter_desc', 'type' => 'text', 'default_value' => '每週整理熱門影劇、最新解析與必看作品推薦'),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
        'position' => 'acf_after_title',
        'style' => 'default',
        'active' => true,
    ));
}
add_action('acf/init', 'spoilerlab_register_acf_fields');

function spoilerlab_newsletter_shortcode()
{
    ob_start();
    ?>
    <form class="newsletter-form" action="#" method="post">
        <label class="screen-reader-text" for="spoilerlab-newsletter-email">Email</label>
        <input id="spoilerlab-newsletter-email" type="email" name="email" placeholder="輸入 Email" required>
        <button type="submit">免費訂閱</button>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('spoilerlab_newsletter', 'spoilerlab_newsletter_shortcode');

function spoilerlab_contact_shortcode()
{
    ob_start();
    ?>
    <form class="contact-form" action="#" method="post">
        <div class="form-grid">
            <label>姓名<input type="text" name="name" required></label>
            <label>Email<input type="email" name="email" required></label>
            <label>合作類型
                <select name="type" required>
                    <option value="">請選擇</option>
                    <option>廣告合作</option>
                    <option>品牌合作</option>
                    <option>聯盟合作</option>
                    <option>內容合作</option>
                </select>
            </label>
            <label>主旨<input type="text" name="subject" required></label>
        </div>
        <label>內容<textarea name="message" rows="7" required></textarea></label>
        <button type="submit">送出諮詢</button>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('spoilerlab_contact', 'spoilerlab_contact_shortcode');

function spoilerlab_insert_mid_content_ad($content)
{
    if (!is_singular('post') || !in_the_loop() || !is_main_query()) {
        return $content;
    }

    $ad = spoilerlab_ad_slot('文章內文中段');
    $paragraphs = explode('</p>', $content);

    if (count($paragraphs) < 4) {
        return $content . $ad;
    }

    $output = '';
    foreach ($paragraphs as $index => $paragraph) {
        if (trim($paragraph)) {
            $output .= $paragraph . '</p>';
        }

        if (2 === $index) {
            $output .= $ad;
        }
    }

    return $output;
}
add_filter('the_content', 'spoilerlab_insert_mid_content_ad', 12);

function spoilerlab_admin_styles()
{
    echo '<style>
        .spoilerlab-admin-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px 18px; }
        .spoilerlab-admin-grid label { display:block; margin-bottom:6px; }
        .spoilerlab-admin-grid input, .spoilerlab-admin-grid select, .spoilerlab-admin-grid textarea { width:100%; max-width:100%; }
        @media (max-width: 782px) { .spoilerlab-admin-grid { grid-template-columns:1fr; } }
    </style>';
}
add_action('admin_head', 'spoilerlab_admin_styles');
