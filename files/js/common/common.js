/* ハンバーガーメニュー開閉
***************************************************************/
document.querySelector('.js-header-toggle').addEventListener('click', function () {
    this.classList.toggle('is-open');
    document.querySelector('.js-header').classList.toggle('is-open');
})



$(function(){
	$(window).scroll(function (){
		$('.c-fade-in').each(function(){
			var elemPos = $(this).offset().top;
			var scroll = $(window).scrollTop();
			var windowHeight = $(window).height();
			if (scroll > elemPos - windowHeight + 150){
				$(this).addClass('is-scrolled');
			}
		});
	});
});



$(function(){
	$(window).scroll(function (){
		$('.c-fade-in-right').each(function(){
			var elemPos = $(this).offset().top;
			var scroll = $(window).scrollTop();
			var windowHeight = $(window).height();
			if (scroll > elemPos - windowHeight + 150){
				$(this).addClass('is-scrolled');
			}
		});
	});

});

$(function(){
	$(window).scroll(function (){
		$('.c-fade-in-left').each(function(){
			var elemPos = $(this).offset().top;
			var scroll = $(window).scrollTop();
			var windowHeight = $(window).height();
			if (scroll > elemPos - windowHeight + 150){
				$(this).addClass('is-scrolled');
			}
		});
	});

});
$(function(){
    var enableScrollEffect = function() {
        $('.c-fade-in').each(function(){
            var elemPos = $(this).offset().top;
            var scroll = $(window).scrollTop();
            var windowHeight = $(window).height();
            if (scroll > elemPos - windowHeight + 50){
                $(this).addClass('is-scrolled');
            }
        });
    };

    // 画面幅が768px以下かどうかをチェックするメディアクエリ
    var mediaQuery = window.matchMedia('(max-width: 768px)');

    var handleMediaChange = function(e) {
        if (e.matches) {
            // メディアクエリがtrueの場合（画面幅が768px以下の場合）、スクロールイベントを有効にする
            $(window).on('scroll', enableScrollEffect);
        } else {
            // メディアクエリがfalseの場合（画面幅が768pxを超える場合）、スクロールイベントを無効にする
            $(window).off('scroll', enableScrollEffect);
            $('.c-fade-in').removeClass('is-scrolled'); // 既に適用されている場合はクラスを削除
        }
    };

    // メディアクエリの状態が変化したときに実行されるリスナーを追加
    mediaQuery.addListener(handleMediaChange);
    // 初期状態をチェック
    handleMediaChange(mediaQuery);
});


$(function(){
    var enableScrollEffect = function() {
        $('.c-fade-in-left').each(function(){
            var elemPos = $(this).offset().top;
            var scroll = $(window).scrollTop();
            var windowHeight = $(window).height();
            if (scroll > elemPos - windowHeight + 50){
                $(this).addClass('is-scrolled');
            }
        });
    };

    // 画面幅が768px以下かどうかをチェックするメディアクエリ
    var mediaQuery = window.matchMedia('(max-width: 768px)');

    var handleMediaChange = function(e) {
        if (e.matches) {
            // メディアクエリがtrueの場合（画面幅が768px以下の場合）、スクロールイベントを有効にする
            $(window).on('scroll', enableScrollEffect);
        } else {
            // メディアクエリがfalseの場合（画面幅が768pxを超える場合）、スクロールイベントを無効にする
            $(window).off('scroll', enableScrollEffect);
            $('.c-fade-in-left').removeClass('is-scrolled'); // 既に適用されている場合はクラスを削除
        }
    };

    // メディアクエリの状態が変化したときに実行されるリスナーを追加
    mediaQuery.addListener(handleMediaChange);
    // 初期状態をチェック
    handleMediaChange(mediaQuery);
});


$(function(){
    var enableScrollEffect = function() {
        $('.c-fade-in-right').each(function(){
            var elemPos = $(this).offset().top;
            var scroll = $(window).scrollTop();
            var windowHeight = $(window).height();
            if (scroll > elemPos - windowHeight + 50){
                $(this).addClass('is-scrolled');
            }
        });
    };

    // 画面幅が768px以下かどうかをチェックするメディアクエリ
    var mediaQuery = window.matchMedia('(max-width: 768px)');

    var handleMediaChange = function(e) {
        if (e.matches) {
            // メディアクエリがtrueの場合（画面幅が768px以下の場合）、スクロールイベントを有効にする
            $(window).on('scroll', enableScrollEffect);
        } else {
            // メディアクエリがfalseの場合（画面幅が768pxを超える場合）、スクロールイベントを無効にする
            $(window).off('scroll', enableScrollEffect);
            $('.c-fade-in-right').removeClass('is-scrolled'); // 既に適用されている場合はクラスを削除
        }
    };

    // メディアクエリの状態が変化したときに実行されるリスナーを追加
    mediaQuery.addListener(handleMediaChange);
    // 初期状態をチェック
    handleMediaChange(mediaQuery);
});



if (typeof jQuery !== 'undefined') {
    console.log('jQuery is loaded');
} else {
    console.log('jQuery is not loaded');
}