$("#formAuth").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: "./vendor/php/user/auth.php",
        type: "POST",
        cache: false,
        data: $('#formAuth').serialize(),
        dataType: "html",
        success: function (data) {
            data = JSON.parse(data);
            if (data.indexOf("Неправильный логин или пароль!")) {
                $("#successMessageForm").html("<i class='fa-regular fa-face-smile'></i>" + data);
                $("#form__success").fadeIn(300);
                setTimeout(function () {
                    $("#form__success").fadeOut(300);
                }, 2000);
                setTimeout(function () {
                    window.location.replace('profile.php');
                }, 3000)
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