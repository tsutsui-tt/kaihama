<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8" >
    <meta name="viewport" content="width=device-width,initial-scale=1" >
    <title>
        <?php
        global $page, $paged;
        if (is_front_page()) : //トップページ
            echo '';
            bloginfo('name');
        elseif (is_404()) : //404ページ
            echo '404｜';
            bloginfo('name');
        endif;
        ?>
    </title>
    <meta name="description" content="<?php bloginfo('description'); ?>" >
    <!-- OGP -->
    <meta property="og:url" content="<?php echo esc_url(home_url('/')); ?>" >
    <meta property="og:title" content="<?php bloginfo('name'); ?>" >
    <meta property="og:type" content="website" >
    <meta property="og:description" content="<?php bloginfo('description'); ?>" >
    <meta property="og:image" content="https://root123.net/kaihama/wp-content/themes/kaihama/files/images/ogp.jpg" >
<style>
@font-face {
    font-display: swap;
    font-family: 'Noto Sans JP';
    font-style: normal;
    font-weight: 400;
    src: url('/kaihama/wp-content/themes/kaihama/fonts/noto-sans-jp-v53-latin-regular.woff2') format('woff2');
}

@font-face {
    font-display: swap;
    font-family: 'Noto Sans JP';
    font-style: normal;
    font-weight: 500;
    src: url('/kaihama/wp-content/themes/kaihama/fonts/noto-sans-jp-v53-latin-500.woff2') format('woff2');
}

@font-face {
    font-display: swap;
    font-family: 'Noto Sans JP';
    font-style: normal;
    font-weight: 700;
    src: url('/kaihama/wp-content/themes/kaihama/fonts/noto-sans-jp-v53-latin-700.woff2') format('woff2');
}

@font-face {
    font-display: swap;
    font-family: 'Quicksand';
    font-style: normal;
    font-weight: 300;
    src: url('/kaihama/wp-content/themes/kaihama/fonts/quicksand-v31-latin-300.woff2') format('woff2');
}
</style>

<?php wp_head(); ?>
</head>


<body <?php body_class(); ?>>
    <header class="header js-header">
    <div class="header__inner">
        <div class="header__logo-container">
            <a class="header__logo-link" href='<?php echo esc_url(home_url()); ?>'>
                <img class="header__logo-img" src="<?php echo esc_url(get_theme_file_uri("files/images/logo.svg")); ?>" alt="ロゴ" loading="lazy">
            </a>
            <button class="header__toggle js-header-toggle">
                <span class="header__toggle-line"></span>
            </button>
        </div>
        <div class="header__nav">
            <nav class="header__global-nav">
                <ul class="header__menu">
                    <li class="header__menu-item">
                        <a class="header__menu-link" href="<?php echo esc_url(home_url('')); ?>">私たちの思い</a>
                    </li>
                    <li class="header__menu-item">
                        <a class="header__menu-link" href="<?php echo esc_url(home_url('')); ?>">家造りの特徴</a>
                    </li>
                    <li class="header__menu-item">
                        <a class="header__menu-link" href="<?php echo esc_url(home_url('')); ?>">施工実績</a>
                    </li>
                    <li class="header__menu-item">
                        <a class="header__menu-link" href="<?php echo esc_url(home_url('')); ?>">商品ラインナップ</a>
                    </li>
                    <li class="header__menu-item">
                        <a class="header__menu-link" href="<?php echo esc_url(home_url('')); ?>">イベント</a>
                    </li>
                    <li class="header__menu-item">
                        <a class="header__menu-link" href="<?php echo esc_url(home_url('')); ?>">会社情報</a>
                    </li>
                </ul>
                <ul class="header__actions">
                    <li class="header__actions-item header__actions-item--house">
                        <a class="header__actions-link" href="<?php echo esc_url(home_url('')); ?>">
                            <img class="header__actions-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/Icon-house.svg")); ?>" alt="家アイコン" loading="lazy">
                            <p class="header__actions-text">モデルハウス</p>
                        </a>
                    </li>
                    <li class="header__actions-item header__actions-item--event">
                        <a class="header__actions-link" href="<?php echo esc_url(home_url('')); ?>">
                            <img class="header__actions-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/Icon-event.svg")); ?>" alt="イベントアイコン" loading="lazy">
                            <p class="header__actions-text">イベント情報</p>
                        </a>
                    </li>
                    <li class="header__actions-item header__actions-item--mail">
                        <a class="header__actions-link" href="<?php echo esc_url(home_url('')); ?>">
                            <img class="header__actions-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/Icon-mail.svg")); ?>" alt="メールアイコン" loading="lazy">
                            <p class="header__actions-text">資料請求<br class="u-pc-only"><span class="u-sp-only">・</span><span>お問い合わせ</span></p>
                        </a>
                    </li>
                </ul>
                <div class="header__drawer-content">
                    <a class="header__tel-link" href="tel:0120-123-3949">
                        <img class="header__tel-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/Icon-tel.svg")); ?>" alt="電話アイコン" loading="lazy">
                        <p class="header__tel-number">0120-123-3949</p>
                    </a>
                    <p class="header__open-time">営業時間 10:00〜19:00(月曜定休)</p>
                    <div class="header__sns">
                        <a class="header__sns-link" href="#">
                            <img class="header__sns-icon header__sns-icon--insta" src="<?php echo esc_url(get_theme_file_uri("files/images/sns-Instagram.svg")); ?>" alt="インスタグラムアイコン" loading="lazy"></a>
                        <a class="header__sns-link" href="#">
                            <img class="header__sns-icon header__sns-icon--x" src="<?php echo esc_url(get_theme_file_uri("files/images/sns-X.svg")); ?>" alt="Xアイコン" loading="lazy"></a>
                        <a class="header__sns-link" href="#">
                            <img class="header__sns-icon header__sns-icon--face" src="<?php echo esc_url(get_theme_file_uri("files/images/sns-YouTube.svg")); ?>" alt="YouTubeアイコン" loading="lazy"></a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</header>
    <main>