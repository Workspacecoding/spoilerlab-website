<?php
/**
 * Template Name: 作者頁：拾光
 *
 * @package SpoilerLab
 */

get_header();
$author = spoilerlab_author_profile();
?>
<main id="primary" class="site-main">
    <section class="page-hero author-hero">
        <div class="container page-hero-grid">
            <div>
                <span class="eyebrow">作者頁</span>
                <h1><?php echo esc_html($author['name']); ?></h1>
                <p><?php echo esc_html($author['bio']); ?></p>
            </div>
            <aside class="author-portrait-card">
                <img src="<?php echo esc_url($author['image']); ?>" alt="<?php echo esc_attr($author['name']); ?>" loading="lazy">
            </aside>
        </div>
    </section>

    <section class="page-content">
        <div class="container author-page-layout">
            <article class="page-panel">
                <h2>關於拾光</h2>
                <p>拾光擅長把故事拆成清楚的線索：從劇情結構、角色關係到世界觀設定，都希望讓讀者在最短時間裡抓到作品真正有趣的地方。她也長期接觸 SEO 內容，熟悉關鍵字、文章架構與搜尋意圖，能把創作感和資料整理放在同一張桌上。</p>

                <h2>作品</h2>
                <div class="author-list-grid">
                    <section>
                        <h3>校際得獎作品</h3>
                        <ul>
                            <li>《荒月》佳作</li>
                            <li>《死人ｘ驅魔師ｘ廢除十二夜》第三名</li>
                            <li>《逢魔傾刻》第三名</li>
                        </ul>
                    </section>
                    <section>
                        <h3>出版入圍作品</h3>
                        <ul>
                            <li>新月創作獎第六屆入圍</li>
                            <li>《奪運》</li>
                        </ul>
                    </section>
                </div>
            </article>

            <aside class="page-panel">
                <h2>經歷</h2>
                <h3>曾任</h3>
                <ul class="author-plain-list">
                    <li>鑫新企劃 SEO 寫手</li>
                    <li>戰國策 SEO 寫手</li>
                    <li>VPN 及 eSIM SEO 寫手</li>
                </ul>
                <h3>現任</h3>
                <ul class="author-plain-list">
                    <li>Radex markets SEO 工程師</li>
                </ul>
            </aside>
        </div>
    </section>
</main>
<?php
get_footer();
