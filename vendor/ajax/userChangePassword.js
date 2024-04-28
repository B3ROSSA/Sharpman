$("#form__change__password").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: "./vendor/php/user/changePassword.php",
        type: "POST",
        cache: false,
        data: $('#form__change__password').serialize(),
        dataType: "html",
        success: function (data) {
            data = JSON.parse(data);
            if (data.indexOf("Пароли совпадают!") && data.indexOf("Неправильный старый пароль!") && data.indexOf("Заполните поля!")) {
                $('body,html').animate({scrollTop: 0}, 500);
                $("#successMessageForm").html("<i class='fa-regular fa-face-smile'></i>" + data);
                $("#form__success").slideToggle(300);
                setTimeout(function () {
                    $("#form__success").slideToggle(300);
                }, 3000);
                setTimeout(function () {
                    window.location.replace('account.php');
                }, 4000);
            } else {
                $('body,html').animate({scrollTop: 0}, 500);
                $("#errorMessageForm").html("<i class='fa-regular fa-face-angry'></i>" + data);
                $("#form__errors").slideToggle(300);
                setTimeout(function () {
                    $("#form__errors").slideToggle(300);
                }, 5000);
            }
        },
    });
});