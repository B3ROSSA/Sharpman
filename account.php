<?php
include ('./vendor/components/core.php');
if (isset($_SESSION['user'])) {
    header('location: ./index.php');
}
include ("./vendor/components/header.php");
?>

<section class="d-flex align-items-center section__auth">
    <div class="container">
        <div class="row">
            <div class="col-6 d-flex justify-content-center ms-auto me-auto forms__header__account">
                <div class="form__togglers d-flex justify-content-between">
                    <a class="form__auth__toggler form__toggler__active" href="#" id="form__auth__toggler">
                        <h2 class="mb-0">Авторизация</h2>
                    </a>
                    <a class="form__reg__toggler" href="#" id="form__reg__toggler">
                        <h2 class="mb-0">Регистрация</h2>
                    </a>
                </div>
            </div>
        </div>

        <!-- Ошибки -->
        <div class="row" id="form__errors" style="display:none;">
            <div class="col-12 d-flex justify-content-center ms-auto me-auto">
                <div id="errorMessageForm"
                    class="errorMessageForm d-flex gap-2 justify-content-center align-items-center mt-3"></div>
            </div>
        </div>
        <!-- Успешные операции -->
        <div class="row" id="form__success" style="display:none;">
            <div class="col-12 d-flex justify-content-center ms-auto me-auto">
                <div id="successMessageForm"
                    class="successMessageForm d-flex gap-2 justify-content-center align-items-center mt-3"></div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Авторизация -->
            <div class="col-12 d-flex justify-content-center ms-auto me-auto">
                <form class="form__account" action="#" method="post" id="formAuth">
                    <div class="mb-3">
                        <input type="email" name="user__email" id="user__email" placeholder="Email">
                    </div>

                    <div class="mb-3">
                        <input type="password" name="user__password" id="user__password" placeholder="Пароль"
                            autocomplete="none" minlength="6" maxlength="32" pattern="[A-Za-z0-9]{6,32}">
                    </div>

                    <div class="mb-3 text-center">
                        <a class="form__link" href="#" id="btn__RestorePassword">Восстановить пароль</a>
                    </div>

                    <div>
                        <button type="submit" class="btn__form" id="btnAuth" disabled>Авторизоваться</button>
                    </div>
                </form>
            </div>
            <!-- Регистрация -->
            <div class="col-12 d-flex justify-content-center ms-auto me-auto">
                <form class="form__account" action="#" method="post" id="formReg" style="display: none;">

                    <div class="mb-3">
                        <input type="text" name="reg__user__surname" id="reg__user__surname" placeholder="Фамилия*"
                            pattern="[А-Яа-яЁё]{2,}">
                    </div>

                    <div class="mb-3">
                        <input type="text" name="reg__user__name" id="reg__user__name" placeholder="Имя*"
                            pattern="[А-Яа-яЁё]{2,}">
                    </div>

                    <div class="mb-3">
                        <input type="text" name="reg__user__patronymic" id="reg__user__patronymic"
                            placeholder="Отчество" pattern="[А-Яа-яЁё]{2,}">
                    </div>

                    <div class="mb-3">
                        <input type="email" name="reg__user__email" id="reg__user__email" placeholder="Email*">
                    </div>

                    <div class="mb-3">
                        <input type="phone" name="reg__user__phone" id="reg__user__phone" placeholder="Номер телефона*">
                    </div>

                    <div class="mb-3">
                        <input type="password" name="reg__user__password" id="reg__user__password" placeholder="Пароль*"
                            autocomplete="none" minlength="6" maxlength="32" pattern="[A-Za-z0-9]{6,32}">
                        <div class="form-text">
                            Пароль должен содержать от 6 до 32 латинских символов.
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="reg__user__personalDataAgree">
                        <label class="form-check-label" for="reg__user__personalDataAgree">Я согласен(на) на обработку
                            персональных данных.</label>
                    </div>

                    <div>
                        <button type="submit" class="btn__form" id="btnReg" disabled>Зарегистрироваться</button>
                    </div>
                </form>
            </div>
            <!-- Восстановление пароля -->
            <div class="col-12 d-flex justify-content-center ms-auto me-auto">
                <!-- Ввод email -->
                <form class="form__account" action="#" method="post" id="formRestorePass__email" style="display: none;">
                    <div class="mb-3">
                        <input type="email" name="rp__user__email" id="rp__user__email" placeholder="Email">
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="user__restore__agree">
                        <label class="form-check-label" for="user__restore__agree">Подтверждаю</label>
                    </div>

                    <div>
                        <button type="submit" class="btn__form" id="btn__RestorePass" disabled>Восстановить
                            пароль</button>
                    </div>
                </form>
                <!-- Ввод кода -->
                <form class="form__account" action="#" method="post" id="formRestorePass__code" style="display: none;">
                    <div class="mb-3">
                        <input type="text" name="rp__user__code" id="rp__user__code"
                            placeholder="Введите проверочный код">
                    </div>

                    <div>
                        <button type="submit" class="btn__form" id="btn__SendCode" disabled>Отправить код</button>
                    </div>
                </form>
                <!-- Ввод нового пароля -->
                <form class="form__account" action="#" method="post" id="formRestorePass__newPass"
                    style="display: none;">

                    <div class="mb-3">
                        <input type="password" name="rp__user__newPass" id="rp__user__newPass"
                            placeholder="Введите новый пароль" autocomplete="none" pattern="[A-Za-z0-9]{6,32}">
                    </div>

                    <div class="mb-3">
                        <input type="password" name="rp__user__newPass__repeat" id="rp__user__newPass__repeat"
                            placeholder="Повторите новый пароль" autocomplete="none" pattern="[A-Za-z0-9]{6,32}">
                    </div>

                    <div class="mb-3 form-text">
                        Пароль должен содержать от 6 до 32 латинских символов.
                    </div>

                    <div>
                        <button type="submit" class="btn__form" id="btn__SaveNewPass" disabled>Сохранить</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-12 d-flex justify-content-center ms-auto me-auto">
                <div class="text-center">
                    <i class="fa-solid fa-arrow-left" style="font-size: 12px; color: white;"></i> <a href="./index.php"
                        class="form__link">Главная</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include ("./vendor/components/footer.php");
?>
<script src="./assets/scripts/script-account.js"></script>
<script src="./vendor/ajax/userReg.js"></script>
<script src="./vendor/ajax/userAuth.js"></script>
<script src="./vendor/ajax/userSendRestoreCode.js"></script>
<script src="./vendor/ajax/userCheckRestoreCode.js"></script>
<script src="./vendor/ajax/userRestorePassword.js"></script>
<script>
    jQuery(document).ready(function () {
        $("#account").toggleClass('active');
    })
</script>

</html>