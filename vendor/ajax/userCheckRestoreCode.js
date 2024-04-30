$("#formRestorePass__code").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: "./vendor/php/user/checkRestoreCode.php",
        type: "POST",
        cache: false,
        data: $('#formRestorePass__code').serialize(),
        dataType: "html",
        beforeSend: function () {
            $('body,html').animate({scrollTop: 0}, 500);
            $("#btn__SendCode").prop("disabled", true);
        },
        success: function (data) {
            data = JSON.parse(data);
            if (data.indexOf("Неверный код!")) {
                $("#form__errors").hide();
                $("#successMessageForm").html("<i class='fa-regular fa-face-smile'></i>" + data);
                $("#form__success").fadeToggle(300);
                setTimeout(function () {
                    $("#form__success").fadeToggle(300);
                }, 5000);
                $("#formRestorePass__code").hide();
                $("#formRestorePass__newPass").fadeIn(300);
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