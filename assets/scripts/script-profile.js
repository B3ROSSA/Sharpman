jQuery(document).ready(function () {
    // Изменение аватарки при загрузке в инпут
    $('#user__avatar__upload').change(function (event) {
        let reader = new FileReader();
        reader.onload = e => document.getElementById('user__avatar__img').src = e.target.result;
        reader.readAsDataURL(event.target.files[0]);
        $('#saveAvatar').fadeIn(300);
    });
    // Формы

    // Email
    $('#btnChangeEmail').on('click', function (e) {
        e.preventDefault();
        $('#btnChangeEmail').toggleClass('change__active');
        $('#form__change__email').slideToggle(300);
    });
    $("#btnSaveNewEmail").prop('disabled', true);
    $("#form__change__email").on('change input paste', 'input', function(e) {
        $("#btnSaveNewEmail").prop('disabled', !$("#user__new__email").val());
    });

    // Phone
    $('#btnChangePhone').on('click', function (e) {
        e.preventDefault();
        $('#btnChangePhone').toggleClass('change__active');
        $('#form__change__phone').slideToggle(300);
    });
    $("#user__new__phone").inputmask("+7 (999)-999-99-99");
    $("#btnSaveNewPhone").prop('disabled', true);
    $("#form__change__phone").on('change input paste', 'input', function(e) {
        $("#btnSaveNewPhone").prop('disabled', !$("#user__new__phone").val());
    });

    // Password
    $('#btnChangePass').on('click', function (e) {
        e.preventDefault();
        $('#btnChangePass').toggleClass('change__active');
        $('#form__change__password').slideToggle(300);
    });
    $("#btnSaveNewPassword").prop('disabled', true);
    $("#form__change__password").on('change input paste', 'input', function(e) {
        $("#btnSaveNewPassword").prop('disabled', !$("#user__change__old__pass").val() || !$("#user__change__new__pass").val());
    });
});