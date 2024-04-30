$("#form__user__avatar").on("submit", function (e) {
    e.preventDefault();
    var fileData = $('#user__avatar__upload').prop('files')[0]; 
    var formData = new FormData();
    formData.append('newAvatar', fileData);
    $.ajax({
        url: "./vendor/php/user/changeAvatar.php",
        cache: false,
        contentType: false,
        processData: false,
        data: formData,
        type: 'post',
        beforeSend: function () {
            $('body,html').animate({scrollTop: 0}, 500);
        },
        success: function (data) {
            data = JSON.parse(data);
            if (data.indexOf("Неверный формат!")) {
                $("#form__user__avatar").trigger('reset');
                $("#saveAvatar").fadeToggle(300);
                $("#successMessageForm").html("<i class='fa-regular fa-face-smile'></i>" + data);
                $("#form__success").fadeToggle(300);
                setTimeout(function () {
                    $("#form__success").fadeToggle(300);
                }, 5000);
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