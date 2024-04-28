jQuery(document).ready(function () {
    //Инициализация WOW
    new WOW().init();
    // Адаптив шапки
    if (jQuery(window).width() > 992) {
        $('#header__container').attr('class', 'container');
    } else {
        $('#header__container').attr('class', 'container-fluid');
    }
    $(window).resize(function () {
        if ($(window).width() < "992") {
            $('#header__container').attr('class', 'container-fluid');
        } else {
            $('#header__container').attr('class', 'container');
        }
    });
    // Анимация иконки бургера
    if (jQuery(window).width() < 992) {
        var navMain = $(".navbar-collapse"); 
        navMain.on("click", "a:not([data-toggle])", null, function () {
            navMain.collapse('hide');
            $('#burger__icon').toggleClass('fa-xmark', 300);
            $('body').toggleClass('no__scroll');
        });
    }
    //Кнопка бургера
    $('.navbar-toggler').on('click', function () {
        $('#burger__icon').toggleClass('fa-xmark', 300);
        $('body').toggleClass('no__scroll');
    });
    // Соединение секций
    let waveHeight = $("#waveDownLight").height();
    $("#waveDownLight").css('bottom', waveHeight);
    $(window).resize(function () {
        let waveHeight = $("#waveDownLight").height();
        $("#waveDownLight").css('bottom', waveHeight);
    });
    // Рассылка в футере
    $("#subNewsLetter").prop('disabled', true);
    $("#form__mailing").on('change input paste', 'input', function(e) {
        $("#subNewsLetter").prop('disabled', !$("#email").val() || $('#personalDataAgree').prop('checked') === false);
    });
    // Кнопка "Наверх"
    let backTT = $(".back-to-top");
    function backToTop() {
        if ($(window.innerWidth) < 1200) {
            backTT.hide();
        } else {
            $(window).on("scroll", () => {
                if ($(this).scrollTop() >= 50) {
                    backTT.fadeIn();
                } else {
                    backTT.fadeOut();
                }
            });
            backTT.on("click", function goTop() {
                $("body, html").animate({ scrollTop: 0 }, 500);
            });
        }
    }
    backToTop();
})