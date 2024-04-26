
jQuery(document).ready(function () {
    // Скрытие всех форм
    let btnRegFlag1 = false;
    let btnRegFlag2 = false;
    $('#formReg').hide();
    $('#formRestorePass__email').hide();
    $('#formRestorePass__code').hide();
    $('#formRestorePass__newPass').hide();

    // Включение кнопок по чекбоксам //

    // Регистрация
    if ($('#reg__user__personalDataAgree').prop('checked') === false) {
        $("#btnReg").prop("disabled", true);
    }
    $('#reg__user__personalDataAgree').on('change', function () {
        if ($('#reg__user__personalDataAgree').prop('checked') === true) {
            //$("#btnReg").prop("disabled", false);
            btnRegFlag2 = true;
        }
        else {
            btnRegFlag2 = false;
            //$("#btnReg").prop("disabled", true);
        }
    });
    
    // Восстановление пароля
    if ($('#user__restore__agree').prop('checked') === false) {
        $("#btn__RestorePass").prop("disabled", true);
    }
    $('#user__restore__agree').on('change', function () {
        if ($('#user__restore__agree').prop('checked') === true) {
            $("#btn__RestorePass").prop("disabled", false);
        }
        else {
            $("#btn__RestorePass").prop("disabled", true);
        }
    });

    // Включение кнопок по заполнениям полей

    // Авторизация
    $("#btnAuth").prop('disabled', true);
    $("#formAuth").on('change input paste', 'input', function(e) {
        $("#btnAuth").prop('disabled', !$("#user__email").val() || !$("#user__password").val());
    });

    // Регистрация
    $("#btnReg").prop('disabled', true);
    //$("#formReg").on('change input paste', 'input', function (e) {
    //    if (!$("#reg__user__surname").val() && !$("#reg__user__name").val() && !$("#reg__user__email").val() && !$("#reg__user__phone").val() && !$("#reg__user__password").val()) {
    //        btnRegFlag1 = true;
    //    }
    //    else {
    //        btnRegFlag1 = false;
    //    }
    //});
    $("#formReg").on('change', function () {
        console.log('flag1: ' + btnRegFlag1);
        console.log('flag2: ' + btnRegFlag2);
        if ($("#reg__user__surname").val() || $("#reg__user__name").val() || $("#reg__user__email").val() || $("#reg__user__phone").val() || $("#reg__user__password").val()) {
            btnRegFlag1 = false;
        }
        //if ($("#reg__user__surname").val() || !$("#reg__user__name").val()) {
        //    btnRegFlag1 = true;
        //}
        else {
            btnRegFlag1 = true;
        }
        if (btnRegFlag1 === true && btnRegFlag2 === true) {
            $("#btnReg").prop("disabled", false);
        }
        else {
            $("#btnReg").prop("disabled", true);
        }
    })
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

