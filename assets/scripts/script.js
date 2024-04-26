
// Анимация иконки бургера
jQuery(document).ready(function () {
    new WOW().init();
    if (jQuery(window).width() < 992) {
        var navMain = $(".navbar-collapse"); 
        navMain.on("click", "a:not([data-toggle])", null, function () {
            navMain.collapse('hide');
            $('#burger__icon').toggleClass('fa-xmark', 300);
            $('body').toggleClass('no__scroll');
        });
    }
})



//Кнопка бургера
$('.navbar-toggler').on('click', function () {
    $('#burger__icon').toggleClass('fa-xmark', 300);
    $('body').toggleClass('no__scroll');
});

// Соединение секций
$(document).ready(function () {
    let waveHeight = $("#waveDownLight").height();
    $("#waveDownLight").css('bottom', waveHeight);
    $(window).resize(function () {
        let waveHeight = $("#waveDownLight").height();
        $("#waveDownLight").css('bottom', waveHeight);
    });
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

// Выключение кнопки в рассылке
jQuery(document).ready(function () {
    if ($('#personalDataAgree').prop('checked') === false) {
        $("#subNewsLetter").prop("disabled", true);
    }
    $('#personalDataAgree').on('change', function () {
        if ($('#personalDataAgree').prop('checked') === true) {
            $("#subNewsLetter").prop("disabled", false);
        }
        else {
            $("#subNewsLetter").prop("disabled", true);
        }
    })
})