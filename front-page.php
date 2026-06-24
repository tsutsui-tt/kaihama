<?php
// 外部のCSSを追加
wp_enqueue_style('outside-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css');
wp_enqueue_style('outside-css1', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css');
// 外部のJavaScriptを追加
wp_enqueue_script('outside-js', 'https://code.jquery.com/jquery-3.4.1.min.js');
wp_enqueue_script('outside-js1', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js');

wp_enqueue_style('css1', get_template_directory_uri() . '/files/css/front/front.css', array(), false, false);
wp_enqueue_script('js1', get_template_directory_uri() . '/files/js/front/front.js', array(), '1.0', true);
?>
<?php get_header(); ?>

<!-- ファーストビュー -->
<section class="fv">
    <div class="fv__txt-box">
        <p class="fv__title font-quicksand"><span>B</span>UILDING<br>
            HOME<span>S</span><br>
            BUI<span>L</span>DING<br>
            <span>F</span>UTUR<span>E</span>S
        </p>
        <h1 class="fv__sub-title">家を建てる未来を築く</h1>
    </div>
    <div class="fv__slide-show">
        <div class="fv__slide-img"></div>
        <div class="fv__slide-img"></div>
        <div class="fv__slide-img"></div>
    </div>
    <div class="fv__arrow">
		<img src="<?php echo esc_url(get_theme_file_uri("files/images/scroll-arrow.svg")); ?>" alt="矢印" loading="lazy">
    </div>
</section>

<!-- section1 -->
<section class="front-event c-fade-in">
    <div class="section-header">
        <p class="section-header__sub font-quicksand">EVENT</p>
        <h2 class="section-header__title">イベント</h2>
    </div>
    <ul class="front-event__slider js-slick-event">
        <li class="front-event__item"><img src="<?php echo esc_url(get_theme_file_uri("files/images/sec1-1.jpg")); ?>" alt="" loading="lazy">
            <p class="front-event__item-label">見学会</p>
            <p class="front-event__item-date">2024年4月14日〜2024年4月20日</p>
            <img class="front-event__item-border" src="<?php echo esc_url(get_theme_file_uri("files/images/sec1-border.svg")); ?>"
                alt="" loading="lazy">
            <h3 class="front-event__item-title">最新リフォーム住宅見学会【予約不要/無料】</h3>
            <p class="front-event__item-location">開催場所：田園調布</p>
        </li>
        <li class="front-event__item"><img src="<?php echo esc_url(get_theme_file_uri("files/images/sec1-2.jpg")); ?>" alt="" loading="lazy">
            <p class="front-event__item-label">相談会</p>
            <p class="front-event__item-date">2024年5月1日〜2024年5月5日</p>
            <img class="front-event__item-border" src="<?php echo esc_url(get_theme_file_uri("files/images/sec1-border.svg")); ?>"
                alt="" loading="lazy">
            <h3 class="front-event__item-title">子育てを考慮した住宅建設相談会【完全予約制/無料】</h3>
            <p class="front-event__item-location">開催場所：みなとみらいショールーム</p>
        </li>
        <li class="front-event__item"><img src="<?php echo esc_url(get_theme_file_uri("files/images/sec1-3.jpg")); ?>" alt="" loading="lazy">
            <p class="front-event__item-label">見学会</p>
            <p class="front-event__item-date">2024年5月20日〜2024年5月25日</p>
            <img class="front-event__item-border" src="<?php echo esc_url(get_theme_file_uri("files/images/sec1-border.svg")); ?>"
                alt="" loading="lazy">
            <h3 class="front-event__item-title">最新技術を使用したエコ住宅見学会【予約不要/無料】</h3>
            <p class="front-event__item-location">開催場所：二子玉川</p>
        </li>
        <li class="front-event__item"><img src="<?php echo esc_url(get_theme_file_uri("files/images/sec1-4.jpg")); ?>" alt="" loading="lazy">
            <p class="front-event__item-label">見学会</p>
            <p class="front-event__item-date">2024年6月1日〜2024年6月5日</p>
            <img class="front-event__item-border" src="<?php echo esc_url(get_theme_file_uri("files/images/sec1-border.svg")); ?>"
                alt="" loading="lazy">
            <h3 class="front-event__item-title">システムキッチン見学会【予約不要/無料】</h3>
            <p class="front-event__item-location">開催場所：水道橋ショールーム</p>
        </li>
        <!--/slider-->
    </ul>
    <a href="#" class="c-btn">イベント一覧</a>
</section>

<!-- section2 -->
<section class="front-feature c-fade-in">
    <div class="section-header">
        <p class="section-header__sub font-quicksand">FEATURE</p>
        <h2 class="section-header__title">家造りの特徴</h2>
        <p class="section-header__desc u-pc-only">お客様のご希望に添えるように、新築工事から外装工事、<br>
            リフォームまで承っております。</p>
    </div>
    <div class="front-feature__inner">
        <div class="front-feature__grid">
            <div class="front-feature__card--large">
                <a href="<?php echo esc_url(get_theme_file_uri("")); ?>">
                    <div class="front-feature__card-img-wrap">
                        <picture>
                            <source srcset="<?php echo esc_url(get_theme_file_uri("files/images/sec2-1.jpg")); ?>"
                                media="(min-width: 769px)">
                            <img src="<?php echo esc_url(get_theme_file_uri("files/images/sec2-1-sp.png")); ?>" alt="" loading="lazy">
                        </picture>
                    </div>
                    <div class="front-feature__card-body--large">
                        <picture>
                            <source srcset="<?php echo esc_url(get_theme_file_uri("files/images/sec2-1-icon.svg")); ?>"
                                media="(min-width: 769px)">
                            <img src="<?php echo esc_url(get_theme_file_uri("files/images/sec2-1-icon-sp.svg")); ?>"
                                alt="" loading="lazy">
                        </picture>
                        <h3 class="front-feature__card-title">新築工事</h3>
                        <p class="front-feature__card-text">お客様の希望を丁寧にヒアリングし、それに基づいて理想の住まいをデザインします。<br>
                            <span
                                class="u-pc-only">機能性、デザイン、耐久性、省エネルギーなど、様々な要素をバランスよく融合させ、一つ一つの部屋が調和した美しい住まいを創り上げます。</span>
                        </p>
                    </div>
                </a>
            </div>
            <div class="front-feature__sub-grid">
                <a href="<?php echo esc_url(get_theme_file_uri("")); ?>">
                    <div class="front-feature__card--small">
                        <div class="front-feature__card-img-wrap">
                            <picture>
                                <source srcset="<?php echo esc_url(get_theme_file_uri("files/images/sec2-2.jpg")); ?>"
                                    media="(min-width: 769px)">
                                <img src="<?php echo esc_url(get_theme_file_uri("files/images/sec2-2-sp.png")); ?>"
                                    alt="" loading="lazy">
                            </picture>
                        </div>
                        <div class="front-feature__card-body--small">
                            <picture>
                                <source
                                    srcset="<?php echo esc_url(get_theme_file_uri("files/images/sec2-2-icon.svg")); ?>"
                                    media="(min-width: 769px)">
                                <img src="<?php echo esc_url(get_theme_file_uri("files/images/sec2-2-icon-sp.svg")); ?>"
                                    alt="" loading="lazy">
                            </picture>
                            <h3 class="front-feature__card-title">外構工事</h3>
                            <p class="front-feature__card-text">敷地内の外部空間の整備・デザイン、<br>
                                庭造り、フェンスや門の設置をいたします。</p>
                        </div>
                    </div>
                </a>
                <a href="<?php echo esc_url(get_theme_file_uri("")); ?>">
                    <div class="front-feature__card--small">
                        <div class="front-feature__card-img-wrap">
                            <picture>
                                <source srcset="<?php echo esc_url(get_theme_file_uri("files/images/sec2-3.jpg")); ?>"
                                    media="(min-width: 769px)">
                                <img src="<?php echo esc_url(get_theme_file_uri("files/images/sec2-3-sp.png")); ?>"
                                    alt="" loading="lazy">
                            </picture>
                        </div>
                        <div class="front-feature__card-body--small">
                            <picture>
                                <source
                                    srcset="<?php echo esc_url(get_theme_file_uri("files/images/sec2-3-icon.svg")); ?>"
                                    media="(min-width: 769px)">
                                <img src="<?php echo esc_url(get_theme_file_uri("files/images/sec2-3-icon-sp.svg")); ?>"
                                    alt="" loading="lazy">
                            </picture>
                            <h3 class="front-feature__card-title">リフォーム</h3>
                            <p class="front-feature__card-text">キッチンやバスルーム、トイレの<br>
                                リフォーム・改装・設置をいたします。</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
<!-- section3 -->
<section class="front-achievement c-fade-in">
    <div class="section-header">
        <p class="section-header__sub font-quicksand">ACHIEVEMENT</p>
        <h2 class="section-header__title">施工実績</h2>
    </div>
    <ul class="front-achievement__slider js-slick-achievement">
        <li class="front-achievement__item">
            <a class="front-achievement__item-link" href="#">
                <img class="front-achievement__item-img" src="<?php echo esc_url(get_theme_file_uri("files/images/sec3-1.jpg")); ?>" alt="" loading="lazy">
                <p class="front-achievement__item-meta">2022.11 E様</p>
                <p class="front-achievement__item-title">モダンで贅沢な都市の住まい</p>
            </a>
        </li>
        <li class="front-achievement__item">
            <a class="front-achievement__item-link" href="#">
                <img class="front-achievement__item-img" src="<?php echo esc_url(get_theme_file_uri("files/images/sec3-2.jpg")); ?>" alt="" loading="lazy">
                <p class="front-achievement__item-meta">2022.12 F様</p>
                <p class="front-achievement__item-title">豊かな暮らしを追求する家</p>
            </a>
        </li>
        <li class="front-achievement__item">
            <a class="front-achievement__item-link" href="#">
                <img class="front-achievement__item-img" src="<?php echo esc_url(get_theme_file_uri("files/images/sec3-3.jpg")); ?>" alt="" loading="lazy">
                <p class="front-achievement__item-meta">2023.10 K様</p>
                <p class="front-achievement__item-title">温かみを大切にする家</p>
            </a>
        </li>
        <li class="front-achievement__item">
            <a class="front-achievement__item-link" href="#">
                <img class="front-achievement__item-img" src="<?php echo esc_url(get_theme_file_uri("files/images/sec3-4.jpg")); ?>" alt="" loading="lazy">
                <p class="front-achievement__item-meta">2023.01 C様</p>
                <p class="front-achievement__item-title">ラグジュアリーな都市生活を彩る家</p>
            </a>
        </li>
        <li class="front-achievement__item">
            <a class="front-achievement__item-link" href="#">
                <img class="front-achievement__item-img" src="<?php echo esc_url(get_theme_file_uri("files/images/sec3-5.jpg")); ?>" alt="" loading="lazy">
                <p class="front-achievement__item-meta">2023.06 Y様</p>
                <p class="front-achievement__item-title">自然と共に調和する家</p>
            </a>
        </li>
        <li class="front-achievement__item">
            <a class="front-achievement__item-link" href="#">
                <img class="front-achievement__item-img" src="<?php echo esc_url(get_theme_file_uri("files/images/sec3-6.jpg")); ?>" alt="" loading="lazy">
                <p class="front-achievement__item-meta">2023.03 A様</p>
                <p class="front-achievement__item-title">共感と調和の家</p>
            </a>
        </li>
    </ul>
    <a href="#" class="c-btn">実績一覧</a>
</section>

<!-- section4 -->
<section class="front-lineup">
    <div class="section-header">
        <p class="section-header__sub font-quicksand">LINE UP</p>
        <h2 class="section-header__title">商品ラインナップ</h2>
        <p class="section-header__desc">お客様のさまざまなニーズにお応えできるように、幅広い商品ラインナップを取り揃えております。<br class="u-pc-only">
            主な商品のご紹介いたします。</p>
    </div>
    <ul class="front-lineup__list">
        <li class="front-lineup__item c-fade-in-right">
            <div class="front-lineup__item-img-wrap">
                <picture>
                    <source srcset="<?php echo esc_url(get_theme_file_uri("files/images/sec4-1.jpg")); ?>"
                        media="(min-width: 769px)">
                    <img src="<?php echo esc_url(get_theme_file_uri("files/images/sec4-1-sp.jpg")); ?>" alt="" loading="lazy">
                </picture>
            </div>
            <div class="front-lineup__item-body">
                <p class="front-lineup__item-label font-quicksand">LINE UP 01</p>
                <h3 class="front-lineup__item-title">新築注文住宅</h3>
                <p class="front-lineup__item-text">お客様の夢をカタチに。理想を追求したオリジナルの住まいを提案します。</p>
                <a href="#" class="c-btn">詳しく見る</a>
            </div>
        </li>
        <li class="front-lineup__item c-fade-in-left">
            <div class="front-lineup__item-img-wrap">
                <picture>
                    <source srcset="<?php echo esc_url(get_theme_file_uri("files/images/sec4-2.jpg")); ?>"
                        media="(min-width: 769px)">
                    <img src="<?php echo esc_url(get_theme_file_uri("files/images/sec4-2-sp.jpg")); ?>" alt="" loading="lazy">
                </picture>
            </div>
            <div class="front-lineup__item-body font-quicksand">
                <p class="front-lineup__item-label">LINE UP 02</p>
                <h3 class="front-lineup__item-title">エコ住宅・省エネ設計</h3>
                <p class="front-lineup__item-text">環境とお財布に優しい。最新の省エネ技術を取り入れた快適な住まい。</p>
                <a href="#" class="c-btn">詳しく見る</a>
            </div>
        </li>
        <li class="front-lineup__item c-fade-in-right">
            <div class="front-lineup__item-img-wrap">
                <picture>
                    <source srcset="<?php echo esc_url(get_theme_file_uri("files/images/sec4-3.jpg")); ?>"
                        media="(min-width: 769px)">
                    <img src="<?php echo esc_url(get_theme_file_uri("files/images/sec4-3-sp.jpg")); ?>" alt="" loading="lazy">
                </picture>
            </div>
            <div class="front-lineup__item-body font-quicksand">
                <p class="front-lineup__item-label">LINE UP 03</p>
                <h3 class="front-lineup__item-title">デザイナーズハウス</h3>
                <p class="front-lineup__item-text">一歩先を行くデザイン性。独自のセンスで空間を彩る特別な住空間を。</p>
                <a href="#" class="c-btn">詳しく見る</a>
            </div>
        </li>
    </ul>
</section>

<!-- section5 -->
<section class="front-news c-fade-in">
    <div class="section-header">
        <p class="section-header__sub font-quicksand">NEWS</p>
        <h2 class="section-header__title">お知らせ</h2>
    </div>
    <div class="front-news__container">
        <div class="front-news__featured">
            <a class="front-news__featured-link" href="#">
                <div class="front-news__featured-img-wrap">
                    <img src="<?php echo esc_url(get_theme_file_uri("files/images/sec5-1.jpg")); ?>" alt="" loading="lazy">
                </div>
                <div class="front-news__featured-body">
                    <p class="front-news__featured-date">2024.4.14</p>
                    <h3 class="front-news__featured-title">リフォーム相談会</h3>
                    <div class="front-news__featured-text u-pc-only">
                        お客様が住宅や建物のリフォームに関する疑問や希望を気軽に相談できる場を提供するイベントです。専門家や経験豊富なスタッフが集まり、リフォームに関する様々なテーマについてアドバイスや解説を行います。
                    </div>
                </div>
            </a>
        </div>
        <ul class="front-news__list">
            <li class="front-news__item">
                <a class="front-news__item-link" href="#">
                    <div class="front-news__item-img-wrap">
                        <img src="<?php echo esc_url(get_theme_file_uri("files/images/sec5-2.jpg")); ?>" alt="" loading="lazy">
                    </div>
                    <div class="front-news__item-body">
                        <p class="front-news__item-date">2024.4.14</p>
                        <p class="front-news__item-title">住宅セミナー・ワークショップ</p>
                    </div>
                </a>
            </li>
            <li class="front-news__item">
                <a class="front-news__item-link" href="#">
                    <div class="front-news__item-img-wrap">
                        <img src="<?php echo esc_url(get_theme_file_uri("files/images/sec5-3.jpg")); ?>" alt="" loading="lazy">
                    </div>
                    <div class="front-news__item-body">
                        <p class="front-news__item-date">2024.4.14</p>
                        <p class="front-news__item-title">キッチンリフォーム展示会</p>
                    </div>
                </a>
            </li>
            <li class="front-news__item">
                <a class="front-news__item-link" href="#">
                    <div class="front-news__item-img-wrap">
                        <img src="<?php echo esc_url(get_theme_file_uri("files/images/sec5-4.jpg")); ?>" alt="" loading="lazy">
                    </div>
                    <div class="front-news__item-body">
                        <p class="front-news__item-date">2024.4.14</p>
                        <p class="front-news__item-title">建築見学会</p>
                    </div>
                </a>
            </li>
        </ul>
    </div>
    <a href="#" class="c-btn">ニュース一覧</a>
</section>

<!-- section6 -->
<section class="front-contact c-fade-in">
    <div class="front-contact__wrapper">
        <div class="front-contact__inner">
            <div class="section-header">
                <p class="section-header__sub font-quicksand">CONTACT</p>
                <h2 class="section-header__title">お問い合わせ</h2>
            </div>
            <div class="front-contact__box">
                <div class="front-contact__text">弊社では、住宅や建物に関するご質問、ご相談、お見積もり依頼、リフォームのご相談など、<br class="u-pc-only">
                    どんな些細なことでも構いません。<br>
                    お客様のご要望やご不明点にお答えし、最適なご提案をさせていただくために、<br class="u-pc-only">
                    丁寧に対応させていただきます。</div>
                <div class="front-contact__btn-container">
                    <a href="#" class="front-contact__btn--event">
                        イベントに参加する
                    </a>
                    <a href="#" class="front-contact__btn--mail">
                        お問い合わせ・資料請求
                    </a>
                </div>
                <a class="front-contact__tel" href="tel:0120-123-3949">
                    <img class="front-contact__tel-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/Icon-tel.svg")); ?>" alt="" loading="lazy">
                    <p class="front-contact__tel-number font-quicksand">0120-123-3949</p>
                </a>
                <p class="front-contact__hours">営業時間　10:00〜19:00(月曜定休)</p>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>