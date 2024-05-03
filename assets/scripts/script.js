if (window.location.hash != ''){
    window.hashName = window.location.hash;
    window.location.hash = '';
    history.pushState('', document.title, window.location.pathname);
    $(document).ready(function() {
        $('html').animate({scrollTop: $(window.hashName).offset().top-83}, 500, function() {});
    });
}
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
    // Модальное окно онлайн-записи
    $('.createAppointment').on('click', function (e) {
        e.preventDefault();
        var appointmentModel = new bootstrap.Modal($(".modal__appointment"));
        appointmentModel.toggle();
    })
})

// Онлайн-запись
let selectBarbers = document.getElementById("appointment_barbers");

selectBarbers.addEventListener("change", (e) => {
  let id = e.target.value;
  fetch("vendor/php/appointments/getSchedule.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json;charset=utf-8",
    },
    body: JSON.stringify({ id: id }),
  })
    .then((response) => response.json())
    .then((result) => {
      console.log(result);
      if (result.status) {
        let schedules = result.schedules;
        let select = createSelect(schedules, "schedule_id", "Дата", "appointment_date");
        select.addEventListener("change", (e) => {
          let id = e.target.value;
          getAppointment(id);
        });
        document.getElementById("appointment_id").innerHTML = "";
        document.getElementById("button").innerHTML = "";
        $('#select_service').fadeIn(300);
        $('#select_date').fadeIn(300);
        document.getElementById("schedule_id").innerHTML = "";
        document.getElementById("schedule_id").append(select);
      }
    });
});

function createSelect(arr, name, dafault, value) {
  console.log(arr);
  let select = document.createElement("select");
    select.name = name;
    select.id = name;
    select.required = true;
  let html = `<option selected disabled>${dafault}</option>`;
  arr.forEach((element) => {
    html += `<option value="${element.id}">${element[value]}</option>`;
  });
  select.innerHTML = html;
  return select;
}

function getAppointment(id) {
  fetch("vendor/php/appointments/getAppointment.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json;charset=utf-8",
    },
    body: JSON.stringify({ id: id }),
  })
    .then((response) => response.json())
    .then((result) => {
      console.log(result);
      if (result.status) {
        let appointment = result.appointment;
        let select = createSelect(
          appointment,
          "appointment_id",
          "Время",
          "appointment_time"
          );
          $('#select_time').fadeIn(300);
          $('#button').fadeIn(300);
        document.getElementById("appointment_id").innerHTML = "";
        document.getElementById("appointment_id").append(select);
        document.getElementById("button").innerHTML =
          "<button class='btn__form'>Записаться</button>";
      }
    });
}