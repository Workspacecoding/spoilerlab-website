<?php
/**
 * Theme footer.
 *
 * @package SpoilerLab
 */
?>
<footer class="site-footer">
    <div class="container footer-inner">
        <div>
            <strong><?php bloginfo('name'); ?></strong>
            <p>影劇解析、劇情研究、演員資料與觀看順序整理。</p>
        </div>
        <nav class="footer-nav" aria-label="<?php esc_attr_e('頁尾選單', 'spoilerlab'); ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>">首頁</a>
            <a href="<?php echo esc_url(home_url('/recommended-dramas/')); ?>">推薦影劇</a>
            <a href="<?php echo esc_url(home_url('/watch-guide/')); ?>">追劇指南</a>
            <a href="<?php echo esc_url(home_url('/stars/')); ?>">明星專區</a>
            <a href="<?php echo esc_url(home_url('/spoiler-weekly/')); ?>">劇透週報</a>
            <a href="<?php echo esc_url(home_url('/cooperation/')); ?>">諮詢合作</a>
        </nav>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
