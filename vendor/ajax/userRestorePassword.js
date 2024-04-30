$("#formRestorePass__newPass").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: "./vendor/php/user/restorePassword.php",
        type: "POST",
        cache: false,
        data: $('#formRestorePass__newPass').serialize(),
        dataType: "html",
        beforeSend: function () {
            $('body,html').animate({scrollTop: 0}, 500);
            $("#btn__SaveNewPass").prop("disabled", true);
        },
        success: function (data) {
            data = JSON.parse(data);
            if (data.indexOf("Пароли не совпадают!")) {
                $("#form__errors").hide();
                $("#successMessageForm").html("<i class='fa-regular fa-face-smile'></i>" + data);
                $("#form__success").fadeToggle(300);
                setTimeout(function () {
                    $("#form__success").fadeToggle(300);
                }, 5000);
                $("#formRestorePass__newPass").hide();
                $('#form__auth__toggler').toggleClass('form__toggler__active');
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