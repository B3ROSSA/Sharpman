$("#formRestorePass__code").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: "./vendor/php/user/checkRestoreCode.php",
        type: "POST",
        cache: false,
        data: $('#formRestorePass__code').serialize(),
        dataType: "html",
        success: function (data) {
            data = JSON.parse(data);
            if (data.indexOf("Неправильный код! Попробуйте ещё раз!")) {
                $("#successMessageForm").html("<i class='fa-regular fa-face-smile'></i>" + data);
                $("#form__success").fadeIn(300);
                setTimeout(function () {
                    $("#form__success").fadeOut(300);
                }, 5000);
                $("#formRestorePass__code").hide();
                $("#formRestorePass__newPass").fadeIn(300);
            } else {
                $("#errorMessageForm").html("<i class='fa-regular fa-face-angry'></i>" + data);
                $("#form__errors").fadeIn(300);
                setTimeout(function () {
                    $("#form__errors").fadeOut(300);
                }, 5000);
            }
        },
    });
});