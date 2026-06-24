</main>
<?php if (!is_front_page()) : ?>
<?php endif; ?>
<footer class="footer">
    <div class="footer__nav-container">
        <ul class="footer__nav-list footer__nav-list--col-1">
            <li class="footer__nav-item">
                <a class="footer__nav-link" href="#">ホーム</a>
            </li>
            <li class="footer__nav-item">
                <a class="footer__nav-link" href="#">イベント</a>
            </li>
            <li class="footer__nav-item">
                <a class="footer__nav-link" href="#">家造りの特徴</a>
            </li>
            <li class="footer__nav-item">
                <a class="footer__nav-link" href="#">施工実績</a>
            </li>
        </ul>
        <ul class="footer__nav-list footer__nav-list--col-2">
            <li class="footer__nav-item">
                <a class="footer__nav-link" href="#">商品ラインナップ</a>
            </li>
            <li class="footer__nav-item footer__nav-item--sub">
                <a class="footer__nav-link" href="#">・新築注文住宅</a>
            </li>
            <li class="footer__nav-item footer__nav-item--sub">
                <a class="footer__nav-link" href="#">・エコ住宅・省エネ設計</a>
            </li>
            <li class="footer__nav-item footer__nav-item--sub">
                <a class="footer__nav-link" href="#">・デザイナーズハウス</a>
            </li>
        </ul>
        <ul class="footer__nav-list footer__nav-list--col-3">
            <li class="footer__nav-item">
                <a class="footer__nav-link" href="#">お知らせ</a>
            </li>
            <li class="footer__nav-item">
                <a class="footer__nav-link" href="#">会社情報</a>
            </li>
            <li class="footer__nav-item">
                <a class="footer__nav-link" href="#">ブログ</a>
            </li>
            <li class="footer__nav-item">
                <a class="footer__nav-link" href="#">お問い合わせ</a>
            </li>
        </ul>
        <ul class="footer__nav-list footer__nav-list--col-4">
            <li class="footer__nav-item">
                <a class="footer__nav-link" href="#">サイトマップ</a>
            </li>
            <li class="footer__nav-item">
                <a class="footer__nav-link" href="#">プライバシーポリシー</a>
            </li>
        </ul>
    </div>
    <div class="footer__company">
        <a class="footer__company-logo-link" href="#">
            <img class="footer__company-logo-img" src="<?php echo esc_url(get_theme_file_uri("files/images/logo.svg")); ?>" alt="" loading="lazy">
        </a>
        <p class="footer__company-name">海浜工務店</p>
        <p class="footer__company-address">〒123-1423 東京都墨田区浪速1-12-22</p>
        <div class="footer__company-contact">
            <a class="footer__company-tel" href="tel:0120-123-3949">Tell：0120-123-3949</a>
            <p class="footer__company-fax">Fax：0120-123-3948</p>
        </div>
    </div>
    <div class="footer__bottom">
        <p class="footer__copyright u-font-quicksand-sp">Copyrights © Kaihama Co., Ltd. all rights reserved.</p>
        <div class="footer__sns">
            <a href="" class="footer__sns-link footer__sns-link--insta"><img class="footer__sns-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/sns-Instagram.svg")); ?>" alt="" loading="lazy"></a>
            <a href="" class="footer__sns-link footer__sns-link--x"><img class="footer__sns-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/sns-X.svg")); ?>" alt="" loading="lazy"></a>
            <a href="" class="footer__sns-link footer__sns-link--face"><img class="footer__sns-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/sns-YouTube.svg")); ?>" alt="" loading="lazy"></a>
        </div>
    </div>
</footer>

</body>
<?php wp_footer(); ?>

</html>