<?php
/**
 * Template Name: 劇透週報
 *
 * @package SpoilerLab
 */

get_header();
?>
<main id="primary" class="site-main">
    <section class="page-hero">
        <div class="container page-hero-grid">
            <div>
                <span class="eyebrow">免費電子報</span>
                <h1>劇透週報</h1>
                <p>每週整理熱門影劇、最新解析、演員作品與值得追的新劇，幫你用更少時間掌握影劇討論重點。</p>
                <div class="button-row">
                    <a class="button" href="#subscribe-form">免費訂閱</a>
                    <a class="button secondary" href="#weekly-preview">查看內容</a>
                </div>
            </div>
            <aside class="hero-summary">
                <h2>週報節奏</h2>
                <dl>
                    <div><dt>寄送頻率</dt><dd>每週 1 封</dd></div>
                    <div><dt>閱讀時間</dt><dd>約 3-5 分鐘</dd></div>
                    <div><dt>內容方向</dt><dd>影劇解析、觀看順序、結局整理</dd></div>
                </dl>
            </aside>
        </div>
    </section>

    <section class="page-content">
        <div class="container">
            <div class="process-layout">
                <article class="page-panel">
                    <h2 id="weekly-preview">你會收到什麼</h2>
                    <div class="info-grid">
                        <section>
                            <strong>本週熱門影劇</strong>
                            <p>整理近期搜尋與討論度上升的作品，包含韓劇、陸劇、美劇、台劇、電影與動漫。</p>
                        </section>
                        <section>
                            <strong>最新結局解析</strong>
                            <p>用清楚時間線拆解結局、伏筆、彩蛋與續集可能性，避免讀完還是一頭霧水。</p>
                        </section>
                        <section>
                            <strong>熱門演員作品整理</strong>
                            <p>追完一部劇後，快速找到演員代表作、相似角色與下一部可以補的作品。</p>
                        </section>
                        <section>
                            <strong>值得追的新劇推薦</strong>
                            <p>不做灌水片單，只整理有討論度、題材亮點或適合入坑的作品。</p>
                        </section>
                    </div>

                    <h2>適合訂閱的人</h2>
                    <ul class="check-list">
                        <li>想快速看懂熱門作品，但沒有時間追完所有討論。</li>
                        <li>常搜尋劇情、結局、角色關係、觀看順序與彩蛋整理。</li>
                        <li>喜歡資料庫式整理，不想被娛樂新聞和八卦洗版。</li>
                        <li>想固定收到一份可收藏、可回查的影劇摘要。</li>
                    </ul>
                </article>

                <aside id="subscribe-form" class="subscribe-panel">
                    <span class="panel-kicker">免費訂閱</span>
                    <h2>加入《劇透週報》</h2>
                    <p>留下 Email，每週收到一封整理好的影劇研究摘要。未來可串接 Mailchimp、Brevo、ConvertKit 或自架名單系統。</p>
                    <?php echo do_shortcode('[spoilerlab_newsletter]'); ?>
                    <p class="fine-print">我們會優先寄送高資訊密度內容，不寄八卦、不洗信箱。</p>
                </aside>
            </div>

            <section class="page-panel timeline-panel">
                <h2>訂閱流程</h2>
                <ol class="step-list">
                    <li><span>1</span><strong>輸入 Email</strong><p>先留下常用信箱，未來可加入雙重確認機制。</p></li>
                    <li><span>2</span><strong>收到確認信</strong><p>確認訂閱後，系統會把你加入週報名單。</p></li>
                    <li><span>3</span><strong>每週收到整理</strong><p>固定收到熱門作品、解析文章與推薦片單。</p></li>
                </ol>
            </section>
        </div>
    </section>
</main>
<?php
get_footer();
