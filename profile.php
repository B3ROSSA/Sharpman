<?php
include ("./vendor/components/header.php");
if (!isset($_SESSION['user'])) {
    header('location: index.php');
}
?>

<section class="section__profile">
    <div class="container">

        <!-- Ошибки -->

        <div class="row" id="form__errors" style="display:none;">
            <div class="col-12 d-flex justify-content-center ms-auto me-auto">
                <div id="errorMessageForm"
                    class="errorMessageForm d-flex gap-2 justify-content-center align-items-center mt-3"></div>
            </div>
        </div>

        <!-- Успешные операции -->
        <div class="row mb-3" id="form__success" style="display:none;">
            <div class="col-12 d-flex justify-content-center ms-auto me-auto">
                <div id="successMessageForm"
                    class="successMessageForm d-flex gap-2 justify-content-center align-items-center mt-3"></div>
            </div>
        </div>

        <!-- Данные пользователя -->
        <?php
        $userData = $link->query("SELECT * FROM `users` WHERE `id` = '{$_SESSION['user']['id']}'");
        $user = mysqli_fetch_assoc($userData);
        ?>
        <div class="row">
            <!-- Аватарка пользователя -->
            <div class="col-12 col-lg-2 d-flex justify-content-center justify-content-lg-start">
                <form class="form__user__avatar" id="form__user__avatar" method="post" action="#"
                    enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="user__avatar" for="user__avatar__upload">
                            <img class="user__avatar__img" id="user__avatar__img"
                                src="./assets/img/avatars/<?= $user['avatar'] ?>">
                        </label>
                        <input type="file" id="user__avatar__upload" name="user__avatar__upload">
                    </div>
                    <div id="saveAvatar">
                        <button class="btn__form" id="btnSaveAvatar">Сохранить</button>
                    </div>
                </form>
            </div>
            <!-- Данные пользователя -->
            <div class="col-12 col-lg-10">
                <div class="user__full__name mb-3">
                    <h2 class="text-center text-lg-start"><?= $user['surname'] ?> <?= $user['name'] ?>
                        <?= $user['patronymic'] ?>
                    </h2>
                </div>
                <!-- Email -->
                <div class="user__profile__data mb-3">
                    <p class="user__info d-flex align-items-center gap-3"><span>Email: </span><?= $user['email'] ?>
                        <a class="btnChangeInfo" href="#" id="btnChangeEmail"><i class="fa-solid fa-pencil"></i></a>
                    </p>
                    <form action="#" method="post" class="user__change__form" id="form__change__email">
                        <div class="mb-3">
                            <input type="email" name="user__new__email" id="user__new__email"
                                placeholder="Введите новый Email">
                        </div>
                        <div class="">
                            <button class="btn__form" id="btnSaveNewEmail" disabled>Сохранить</button>
                        </div>
                    </form>
                </div>
                <!-- Phone -->
                <div class="user__profile__data mb-3">
                    <p class="user__info d-flex align-items-center gap-3"><span>Номер телефона:
                        </span><?= $user['phone'] ?>
                        <a class="btnChangeInfo" href="#" id="btnChangePhone"><i class="fa-solid fa-pencil"></i></a>
                    </p>
                    <form action="#" method="post" class="user__change__form" id="form__change__phone">
                        <div class="mb-3">
                            <input type="phone" id="user__new__phone" name="user__new__phone"
                                placeholder="Введите новый телефон">
                        </div>
                        <div>
                            <button class="btn__form" id="btnSaveNewPhone">Сохранить</button>
                        </div>
                    </form>
                </div>
                <!-- Password -->
                <div class="user__profile__data mb-3">
                    <p class="user__info d-flex align-items-center gap-3"><span>Изменить пароль</span>
                        <a class="btnChangeInfo" href="#" id="btnChangePhone"><i class="fa-solid fa-pencil"></i></a>
                    </p>
                    <form action="#" method="post" class="user__change__form" id="form__change__phone">
                        <div class="mb-3">
                            <input type="phone" id="user__new__phone" name="user__new__phone"
                                placeholder="Введите новый телефон">
                        </div>
                        <div>
                            <button class="btn__form" id="btnSaveNewPhone">Сохранить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include ("./vendor/components/footer.php");
?>
<script src="./assets/scripts/script-profile.js"></script>
<script src="./vendor/ajax/userChangeAvatar.js"></script>
<script src="./vendor/ajax/userChangeEmail.js"></script>
<script src="./vendor/ajax/userChangePhone.js"></script>
<script>
    jQuery(document).ready(function () {
        $("#account").toggleClass('active');
        $("#dropdown__account").toggleClass('dropdown__active');
    })
</script>

</html>