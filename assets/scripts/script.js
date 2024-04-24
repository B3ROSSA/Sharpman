// Анимация иконки бургера
jQuery(document).ready(function () {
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

//$(document).ready(function () {
//    $(window).resize(function () {
//        let waveHeight = $("#waveDownLight").height();
//        $("#waveDownLight").css('bottom', waveHeight);
//    });
//});