$("#form__mailing").on("submit", function (e) {
    e.preventDefault();
    let email = $("#email").val().trim();
    if (email == "") {
        $("#errorMessage").html(
            "<i class='fa-regular fa-face-angry'></i> Введите Email!"
        );
        return false;
    }
    $("#errorMessage").html("");

    $.ajax({
        url: "./vendor/php/newsletter/newsletter.php",
        type: "POST",
        cache: false,
        data: { email: email },
        dataType: "html",
        beforeSend: function () {
            $("#subNewsLetter").prop("disabled", true);
        },
        success: function (data) {
            console.log(data);
            data = JSON.parse(data);
            if (data.indexOf("Вы уже подписаны на рассылку!")) {
                var myModal = new bootstrap.Modal(
                    $(".modal__success__newsletter")
                );
                myModal.toggle();
                $("#modal__user__email").html(data);
            } else {
                $("#errorMessage").html(
                    "<i class='fa-regular fa-face-angry'></i>" + data
                );
            }
            console.log(data);
            $("#email").val("");
            $('#personalDataAgree').prop('checked', false);
        },
    });
});