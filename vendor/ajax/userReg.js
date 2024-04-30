$("#formReg").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: "./vendor/php/user/reg.php",
        type: "POST",
        cache: false,
        data: $('#formReg').serialize(),
        dataType: "html",
        beforeSend: function () {
            $('body,html').animate({scrollTop: 0}, 500);
            $("#btnReg").prop("disabled", true);
        },
        success: function (data) {
            data = JSON.parse(data);
            if (data.indexOf("Данный E-Mail уже зарегистрирован!")) {
                $("#form__errors").hide();
                $("#formReg").trigger('reset');
                //$("#btnReg").prop('disabled', true);
                $("#successMessageForm").html("<i class='fa-regular fa-face-smile'></i>" + data);
                $("#form__success").fadeToggle(300);
                setTimeout(function () {
                    $("#form__success").fadeToggle(300);
                }, 5000);
                $('#form__reg__toggler').removeClass('form__toggler__active');
                $('#form__auth__toggler').toggleClass('form__toggler__active');
                $('#formReg').hide();
                $("#form__errors").hide();
                $('#formAuth').fadeIn(500);
            } else {
                $("#errorMessageForm").html("<i class='fa-regular fa-face-angry'></i>" + data);
                $("#form__errors").fadeToggle(300);
                setTimeout(function () {
                    $("#form__errors").fadeToggle(300);
                }, 5000);
            }
        },
    });
});