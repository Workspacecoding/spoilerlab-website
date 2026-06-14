<?php
/**
 * 404 template.
 *
 * @package SpoilerLab
 */

get_header();
?>
<main id="primary" class="site-main">
    <section class="archive-hero">
        <div class="container">
            <h1>找不到這篇解析</h1>
            <p>這個頁面可能已移動，或作品名稱有不同譯名。</p>
            <?php get_search_form(); ?>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <a class="button" href="<?php echo esc_url(home_url('/')); ?>">回首頁</a>
        </div>
    </section>
</main>
<?php
get_footer();
