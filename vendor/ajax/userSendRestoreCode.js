$("#formRestorePass__email").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: "./vendor/php/user/sendRestoreCode.php",
        type: "POST",
        cache: false,
        data: $('#formRestorePass__email').serialize(),
        dataType: "html",
        beforeSend: function () {
            $('body,html').animate({scrollTop: 0}, 500);
            $("#btn__RestorePass").prop("disabled", true);
        },
        success: function (data) {
            data = JSON.parse(data);
            if (data.indexOf("Некорректный E-Mail!")) {
                $("#form__errors").hide();
                $("#successMessageForm").html("<i class='fa-regular fa-face-smile'></i>" + data);
                $("#form__success").fadeToggle(300);
                setTimeout(function () {
                    $("#form__success").fadeToggle(300);
                }, 5000);
                $("#formRestorePass__email").hide();
                $("#formRestorePass__code").fadeIn(300);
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