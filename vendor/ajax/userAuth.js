$("#formAuth").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: "./vendor/php/user/auth.php",
        type: "POST",
        cache: false,
        data: $('#formAuth').serialize(),
        dataType: "html",
        beforeSend: function () {
            $("#btnAuth").prop("disabled", true);
            $('body,html').animate({scrollTop: 0}, 500);
        },
        success: function (data) {
            data = JSON.parse(data);
            if (data.indexOf("Неправильный логин или пароль!")) {
                $("#form__errors").hide();
                $("#successMessageForm").html("<i class='fa-regular fa-face-smile'></i>" + data);
                $("#form__success").fadeToggle(300);
                setTimeout(function () {
                    $("#form__success").fadeToggle(300);
                }, 1000);
                setTimeout(function () {
                    window.location.replace('profile.php');
                }, 2000)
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