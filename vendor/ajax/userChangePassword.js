$("#form__change__password").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: "./vendor/php/user/changePassword.php",
        type: "POST",
        cache: false,
        data: $('#form__change__password').serialize(),
        dataType: "html",
        beforeSend: function () {
            $('body,html').animate({scrollTop: 0}, 500);
            $("#btnSaveNewPassword").prop("disabled", true);
        },
        success: function (data) {
            data = JSON.parse(data);
            if (data.indexOf("Пароли совпадают!") && data.indexOf("Неправильный старый пароль!") && data.indexOf("Заполните поля!")) {
                $("#successMessageForm").html("<i class='fa-regular fa-face-smile'></i>" + data);
                $("#form__success").fadeToggle(300);
                setTimeout(function () {
                    $("#form__success").fadeToggle(300);
                }, 3000);
                setTimeout(function () {
                    window.location.replace('account.php');
                }, 4000);
            } else {
                $('body,html').animate({scrollTop: 0}, 500);
                $("#errorMessageForm").html("<i class='fa-regular fa-face-angry'></i>" + data);
                $("#form__errors").fadeToggle(300);
                setTimeout(function () {
                    $("#form__errors").fadeToggle(300);
                }, 5000);
            }
        },
    });
});