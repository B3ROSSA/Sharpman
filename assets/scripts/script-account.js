jQuery(document).ready(function () {
    // Маски ввода
    $("#reg__user__phone").inputmask("+7 (999)-999-99-99");
    $("#rp__user__code").inputmask("9999");
    // Скрытие всех форм
    $('#formReg').hide();
    $('#formRestorePass__email').hide();
    $('#formRestorePass__code').hide();
    $('#formRestorePass__newPass').hide();

    // -- Включение кнопок -- //

    // Авторизация
    $("#btnAuth").prop('disabled', true);
    $("#formAuth").on('change input paste', 'input', function(e) {
        $("#btnAuth").prop('disabled', !$("#user__email").val() || !$("#user__password").val());
    });

    // Регистрация
    $("#btnReg").prop('disabled', true);
    $("#formReg").on('change input paste', 'input', function(e) {
        $("#btnReg").prop('disabled', !$("#reg__user__surname").val() || !$("#reg__user__name").val() || !$("#reg__user__email").val() || !$("#reg__user__phone").val() || !$("#reg__user__password").val() || $('#reg__user__personalDataAgree').prop('checked') === false);
    });

    // Восстановление пароля | Email
    $("#btn__RestorePass").prop('disabled', true);
    $("#formRestorePass__email").on('change input paste', 'input', function(e) {
        $("#btn__RestorePass").prop('disabled', !$("#rp__user__email").val() || $('#user__restore__agree').prop('checked') === false);
    });

    // Восстановление пароля | Code
    $("#btn__SendCode").prop('disabled', true);
    $("#formRestorePass__code").on('change input paste', 'input', function(e) {
        $("#btn__SendCode").prop('disabled', !$("#rp__user__code").val());
    });

    // Восстановление пароля | NewPass
    $("#btn__SaveNewPass").prop('disabled', true);
    $("#formRestorePass__newPass").on('change input paste', 'input', function(e) {
        $("#btn__SaveNewPass").prop('disabled', !$("#rp__user__newPass").val() || !$("#rp__user__newPass__repeat").val());
    });

    // -- Формы -- //

    // Открытие регистрации
    $('#form__reg__toggler').on('click', function (e) {
        e.preventDefault();
        $('#form__reg__toggler').toggleClass('form__toggler__active');
        $('#form__auth__toggler').removeClass('form__toggler__active');
        $('#formAuth').hide();
        $('#formRestorePass__email').hide();
        $('#formRestorePass__code').hide();
        $('#formRestorePass__newPass').hide();
        $('#formReg').fadeIn(500);
    });

    // Открытие авторизации
    $('#form__auth__toggler').on('click', function openAuthForm (e) {
        e.preventDefault();
        $('#form__reg__toggler').removeClass('form__toggler__active');
        $('#form__auth__toggler').toggleClass('form__toggler__active');
        $('#formReg').hide();
        $('#formRestorePass__email').hide();
        $('#formRestorePass__code').hide();
        $('#formRestorePass__newPass').hide();
        $('#formAuth').fadeIn(500);
    });

    // Открытие восстановления пароля
    $('#btn__RestorePassword').on('click', function (e) {
        e.preventDefault();
        $('#form__reg__toggler').removeClass('form__toggler__active');
        $('#form__auth__toggler').removeClass('form__toggler__active');
        $('#formReg').hide();
        $('#formAuth').hide();
        $('#formRestorePass__email').fadeIn(500);
    });
})