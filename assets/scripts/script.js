// Анимация Шапки
const header = $("header");
const headerHeight = $("header").height();
jQuery(document).ready(function () {
    if (jQuery(window).width() > 992) {
        $('#header__container').attr('class', 'container');
        $(window).scroll(function () {
            if ($(document).scrollTop() > headerHeight) {
                header.css("background-color", "#111111");
            } else {
                header.css("background-color", "transparent");
            }
        });
    } else {
        $('#header__container').attr('class', 'container-fluid');
        header.css("background-color", "#111111");
    }
});

$(document).ready(function () {
    $(window).resize(function () {
        if ($(window).width() < "992") {
            $('#header__container').attr('class', 'container-fluid');
            header.css("background-color", "#111111");
        } else {
            $('#header__container').attr('class', 'container');
            header.css("background-color", "transparent");
        }
        let waveHeight = $("#waveDownLight").height();
        $("#waveDownLight").css('bottom', waveHeight);
    });
});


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

// Переключение прайс-листа
$(document).ready(function () {
    $('#additionalServices').hide();
    $('#complexServices').hide();
    $('#btnMainServices').on('click', function (e) {
        e.preventDefault();
        $('#btnMainServices').addClass('service__active');
        $('#btnAdditionalServices').removeClass('service__active');
        $('#btnComplexServices').removeClass('service__active');
        $('#additionalServices').hide();
        $('#complexServices').hide();
        $('#mainServices').fadeIn(600);
    })
    $('#btnAdditionalServices').on('click', function (e) {
        e.preventDefault();
        $('#btnAdditionalServices').addClass('service__active');
        $('#btnMainServices').removeClass('service__active');
        $('#btnComplexServices').removeClass('service__active');
        $('#mainServices').hide();
        $('#complexServices').hide();
        $('#additionalServices').fadeIn(600);
    })
    $('#btnComplexServices').on('click', function (e) {
        e.preventDefault();
        $('#btnComplexServices').addClass('service__active');
        $('#btnMainServices').removeClass('service__active');
        $('#btnAdditionalServices').removeClass('service__active');
        $('#mainServices').hide();
        $('#additionalServices').hide();
        $('#complexServices').fadeIn(600);
    })
});

///function calcScroll() {
//		let div = document.createElement('div');

//		div.style.width = '50px';
//		div.style.height = '50px';
//		div.style.overflowY = 'scroll';
//		div.style.visibility = 'hidden';

//		document.body.appendChild(div);
//		let scrollWidth = div.offsetWidth - div.clientWidth;
//		div.remove();

//		return scrollWidth;
//	}