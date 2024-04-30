$("#form__change__phone").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: "./vendor/php/user/changePhone.php",
        type: "POST",
        cache: false,
        data: $('#form__change__phone').serialize(),
        dataType: "html",
        beforeSend: function () {
            $('body,html').animate({scrollTop: 0}, 500);
            $("#btnSaveNewPhone").prop("disabled", true);
        },
        success: function (data) {
            data = JSON.parse(data);
            if (data.indexOf("Заполните поле!")) {
                $("#successMessageForm").html("<i class='fa-regular fa-face-smile'></i>" + data);
                $("#form__success").fadeToggle(300);
                setTimeout(function () {
                    $("#form__success").fadeToggle(300);
                }, 3000);
                setTimeout(function () {
                    location.reload(true);
                }, 4000);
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