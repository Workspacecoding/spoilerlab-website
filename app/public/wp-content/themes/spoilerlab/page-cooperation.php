<?php
/**
 * Template Name: 諮詢合作
 *
 * @package SpoilerLab
 */

get_header();
?>
<main id="primary" class="site-main">
    <section class="page-hero">
        <div class="container page-hero-grid">
            <div>
                <span class="eyebrow">合作洽詢</span>
                <h1>諮詢合作</h1>
                <p>劇透研究所聚焦影劇解析、作品資料整理、觀看順序與 SEO 長尾流量，適合影視、串流、內容平台與品牌專案合作。</p>
                <div class="button-row">
                    <a class="button" href="#contact-form">提出合作</a>
                    <a class="button secondary" href="#cooperation-types">合作類型</a>
                </div>
            </div>
            <aside class="hero-summary">
                <h2>合作重點</h2>
                <dl>
                    <div><dt>網站定位</dt><dd>影劇解析與資料庫型內容站</dd></div>
                    <div><dt>曝光來源</dt><dd>網站、社群媒體</dd></div>
                    <div><dt>合作形式</dt><dd>廣告、聯盟、內容、品牌專案</dd></div>
                </dl>
            </aside>
        </div>
    </section>

    <section class="page-content">
        <div class="container">
            <div class="process-layout">
                <article class="page-panel">
                    <h2 id="cooperation-types">合作類型</h2>
                    <div class="info-grid">
                        <section>
                            <strong>廣告合作</strong>
                            <p>適合曝光型需求，可規劃版位、文章頁廣告、推薦區或專題入口。</p>
                        </section>
                        <section>
                            <strong>品牌合作</strong>
                            <p>適合影視平台、活動、品牌內容或片單策展，重點是自然融入讀者搜尋情境。</p>
                        </section>
                        <section>
                            <strong>聯盟合作</strong>
                            <p>可搭配串流平台、購票、影音服務或相關產品，以內容導購方式承接搜尋需求。</p>
                        </section>
                        <section>
                            <strong>內容合作</strong>
                            <p>可規劃作品解析、觀看順序、角色介紹、演員專題與 SEO 文章群。</p>
                        </section>
                    </div>

                    <h2>合作流程</h2>
                    <ol class="step-list compact">
                        <li><span>1</span><strong>提交需求</strong><p>請提供合作類型、預算區間、時程與希望達成的目標。</p></li>
                        <li><span>2</span><strong>確認方向</strong><p>我們會依內容屬性評估版位、文章形式、關鍵字與曝光節奏。</p></li>
                        <li><span>3</span><strong>內容執行</strong><p>確認合作後進行內容撰寫、審稿、發布與後續追蹤。</p></li>
                    </ol>
                </article>

                <aside id="contact-form" class="subscribe-panel contact-panel">
                    <span class="panel-kicker">合作表單</span>
                    <h2>告訴我們你的需求</h2>
                    <p>欄位先採 MVP 表單結構，未來可串接 CRM、Google Sheet、Email 通知或 REST API。</p>
                    <?php echo do_shortcode('[spoilerlab_contact]'); ?>
                    <p class="fine-print">建議在內容欄附上合作期間、目標受眾、預算範圍與希望曝光的位置。</p>
                </aside>
            </div>

            <section class="page-panel">
                <h2>適合合作的內容形式</h2>
                <ul class="check-list columns">
                    <li>影劇專題懶人包</li>
                    <li>觀看順序與入坑指南</li>
                    <li>結局解析與彩蛋整理</li>
                    <li>演員作品資料整理</li>
                    <li>串流平台片單導流</li>
                    <li>品牌內容與活動頁導流</li>
                </ul>
            </section>
        </div>
    </section>
</main>
<?php
get_footer();
