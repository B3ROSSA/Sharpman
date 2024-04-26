// Скрытие всех форм
jQuery(document).ready(function () {
    $('#formReg').hide();
    $('#formRestorePass__email').hide();
    $('#formRestorePass__code').hide();
    $('#formRestorePass__newPass').hide();
})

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
$('#form__auth__toggler').on('click', function (e) {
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