// Запись клиентов
    $("#client_phone").inputmask("+7 (999)-999-99-99");
    let selectBarbersAdmin = document.getElementById("new_appointment_barbers");

    selectBarbersAdmin.addEventListener("change", (e) => {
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
                    document.getElementById("new_appointment_id").innerHTML = "";
                    document.getElementById("new_appointment_button").innerHTML = "";
                    $('#new_appointment_services').fadeIn(300);
                    $('#select_date').fadeIn(300);
                    document.getElementById("new_schedule_id").innerHTML = "";
                    document.getElementById("new_schedule_id").append(select);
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
                    document.getElementById("new_appointment_id").innerHTML = "";
                    document.getElementById("new_appointment_id").append(select);
                    document.getElementById("new_appointment_button").innerHTML =
                        "<button class='admin__table__btn' name='btnAddStock'><i class='fa-solid fa-check'></i>";
                }
            });
    }

    // Якоря
if (window.location.hash != '')
{
    window.hashName = window.location.hash;
    window.location.hash = '';
    $(document).ready(function() {
        $('html').animate({scrollTop: $(window.hashName).offset().top - 83}, 500, function() {});
    });
    }
    // Открытие таблиц
jQuery(document).ready(function () {
    $(".admin__scrollto").click(function(event){     
        event.preventDefault();
        $('html,body').animate({scrollTop:$(this.hash).offset().top - 83}, 500);
    });
    $(".appointment__btn").hide();
    $(".back-to-top").css('bottom', '30px');
    $(".back-to-top").css('right', '30px');
        $("#account").toggleClass('active');
        $("#dropdown__admin").toggleClass('dropdown__active');

        $('#toggleAllAppointments').on('click', function () {
            $('#table_all_appointments').fadeToggle(300);
        });

        $('#toggleSchedule').on('click', function () {
            $('#table_schedule').fadeToggle(300);
        });

        $('#toggleStocks').on('click', function () {
            $('#table_stocks').fadeToggle(300);
        });

        $('#toggleBarbers').on('click', function () {
            $('#table_barbers').fadeToggle(300);
        });

        $('#toggleStatuses').on('click', function () {
            $('#table_statuses').fadeToggle(300);
        });

        $('#toggleUsers').on('click', function () {
            $('#table_users').fadeToggle(300);
        });

        $('#toggleCategories').on('click', function () {
            $('#table_categories').fadeToggle(300);
        });

        $('#togglePricelist').on('click', function () {
            $('#table_pricelist').fadeToggle(300);
        });
        //if ($(window.location.hash.indexOf('#') !== -1)) {
        //    let anchor = $(window.location);
        //    if (anchor) {
        //        $('html,body').animate({ scrollTop: anchor.offset().top - 83 }, 500);
        //    }
        //}
        //var searchParams = new URLSearchParams(window.location.search);
        //if (searchParams.toString() === "") {
        //} else {
        //    let anchor = $(window.location);
        //    if (anchor) {
        //        $('html,body').animate({ scrollTop: anchor.offset().top - 83 }, 500);
        //    }
        //}
    })