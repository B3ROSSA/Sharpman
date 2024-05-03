<?php
include ("./vendor/components/header.php");
if (!isset($_SESSION['user'])) {
    header('location: index.php');
}
?>

<section class="section__profile">
    <div class="container">

        <!-- Ошибки -->

        <div class="row mb-3" id="form__errors" style="display:none;">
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

        <div class="row wow fadeInDown">
            <div class="section__title__block">
                <h2 class="section__title">Личный кабинет</h2>
            </div>
        </div>

        <!-- Данные пользователя -->
        <?php
        $userData = $link->query("SELECT `user_statuses`.*, `users`.* FROM `users` 
	        LEFT JOIN `user_statuses` ON `users`.`user_status` = `user_statuses`.`id` WHERE `users`.`id` = '{$_SESSION['user']['id']}'");
        $user = mysqli_fetch_assoc($userData);
        ?>
        <div class="row">
            <!-- Аватарка пользователя -->
            <div class="col-12 col-lg-3 d-flex justify-content-center justify-content-lg-end wow fadeInDown">
                <form class="form__user__avatar" id="form__user__avatar" method="post" action="#"
                    enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="user__avatar" for="user__avatar__upload">
                            <img class="user__avatar__img" id="user__avatar__img"
                                src="./assets/img/avatars/<?= $user['avatar'] ?>">
                            <img class="user__avatar__img overlay" src="./assets/img/avatars/overlay.png" alt="avatar">
                        </label>
                        <input type="file" id="user__avatar__upload" name="user__avatar__upload">
                    </div>
                    <div class="mb-3" id="saveAvatar">
                        <button class="btn__form" id="btnSaveAvatar">Сохранить</button>
                    </div>
                </form>
            </div>
            <!-- Данные пользователя -->
            <div class="col-12 col-lg-9">
                <!-- ФИО -->
                <div
                    class="d-flex align-items-center justify-content-center justify-content-lg-between mt-3 mt-lg-0 mb-3 wow fadeInDown">
                    <div
                        class="user__full__name d-flex align-items-center flex-column flex-lg-row gap-lg-3 wow fadeInDown">
                        <h2 class="text-center text-lg-start"><?= $user['surname'] ?> <?= $user['name'] ?>
                            <?= $user['patronymic'] ?>
                        </h2>
                        <span class="mt-1 mt-lg-0"><?= $user['user__status__name'] ?></span>
                    </div>
                    <div class="d-none d-lg-flex align-items-center gap-3">
                        <?php
                        if ($_SESSION['user']['isAdmin'] == 1):
                            ?>
                            <a class="profile__link nav-link" href="./admin-panel.php">Админ-панель</a>
                        <?php endif; ?>
                        <a class="profile__link nav-link" href="./logout.php">Выход</a>
                    </div>

                </div>
                <div class="col d-flex gap-2 flex-column align-items-center gap-lg-3">
                    <!-- Email -->
                    <div class="user__profile__data wow fadeInDown">
                        <div class="user__info d-flex flex-column align-items-center gap-3 flex-wrap m-0 flex-lg-row">
                            <div class="user__info__title">Email:</div>
                            <div class="user__info d-flex align-items-center gap-2">
                                <?= $user['email'] ?>
                                <a class="btnChangeInfo" href="#" id="btnChangeEmail"><i
                                        class="fa-solid fa-pencil"></i></a>
                            </div>
                        </div>
                        <form action="#" method="post" class="user__change__form mt-2" id="form__change__email">
                            <div class="mb-3">
                                <input type="email" name="user__new__email" id="user__new__email"
                                    placeholder="Введите новый Email">
                            </div>
                            <div>
                                <button class="btn__form" id="btnSaveNewEmail" disabled>Сохранить</button>
                            </div>
                        </form>
                    </div>
                    <!-- Phone -->
                    <div class="user__profile__data wow fadeInDown">
                        <div class="user__info d-flex flex-column align-items-center gap-3 flex-wrap m-0 flex-lg-row">
                            <div class="user__info__title">Номер телефона:</div>
                            <div class="user__info d-flex align-items-center gap-2">
                                <?= $user['phone'] ?>
                                <a class="btnChangeInfo" href="#" id="btnChangePhone"><i
                                        class="fa-solid fa-pencil"></i></a>
                            </div>
                        </div>
                        <form action="#" method="post" class="user__change__form mt-2" id="form__change__phone">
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
                    <div class="user__profile__data wow fadeInDown">
                        <div
                            class="user__info d-flex justify-content-center justify-content-lg-start align-items-center gap-3 flex-wrap m-0">
                            <div class="user__info__title">Изменить пароль</div>
                            <div class="user__info d-flex align-items-center gap-2">
                                <a class="btnChangeInfo" href="#" id="btnChangePass"><i
                                        class="fa-solid fa-pencil"></i></a>
                            </div>
                        </div>
                        <form action="#" method="post" class="user__change__form mt-2" id="form__change__password">
                            <div class="mb-3">
                                <input type="password" name="user__change__old__pass" id="user__change__old__pass"
                                    placeholder="Введите старый пароль" autocomplete="none" pattern="[A-Za-z0-9]{6,32}">
                            </div>
                            <div class="mb-3">
                                <input type="password" name="user__change__new__pass" id="user__change__new__pass"
                                    placeholder="Введите новый пароль" autocomplete="none" pattern="[A-Za-z0-9]{6,32}">
                            </div>
                            <div class="mb-3 form-text">
                                Пароль должен содержать от 6 до 32 латинских символов.
                            </div>
                            <div>
                                <button class="btn__form" id="btnSaveNewPassword" disabled>Сохранить</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div
                    class="profile__links mt-3 col d-flex d-lg-none flex-column flex-lg-row justify-content-center justify-content-lg-start align-items-center gap-3 flex-wrap m-lg-0">
                    <?php
                    if ($_SESSION['user']['isAdmin'] == 1):
                        ?>
                        <a class="profile__link nav-link" href="./admin-panel.php">Админ-панель</a>
                    <?php endif; ?>
                    <a class="profile__link nav-link" href="./logout.php">Выход</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section__appointments">
    <div class="container">
        <div class="row wow fadeInDown">
            <div class="section__title__block">
                <h2 class="section__title">Мои записи</h2>
            </div>
        </div>
        <div class="row mt-3">
            <?php
            $checkUserStatus = $link->query("SELECT `user_status` FROM `users` WHERE `id` = '{$_SESSION['user']['id']}'");
            $profileUserStatus = mysqli_fetch_assoc($checkUserStatus);
            if ($profileUserStatus['user_status'] == '1'):
                ?>
                <table class="table table-hover admin__table" id="table_user_appoinment">
                    <thead>
                        <tr>
                            <th scope="col">Барбер</th>
                            <th scope="col">Услуга</th>
                            <th scope="col">Дата</th>
                            <th scope="col">Время</th>
                            <th scope="col">Стоимость</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $userAppointments = $link->query("SELECT `appointments_barbers`.*, `appointments_schedule`.*, `appointments_dates`.*, `services`.*, `appointments`.*, DATE_FORMAT(`time`, '%H:%i') AS `appointment_time`, DATE_FORMAT(`date`, '%d.%m.%Y') AS `appointment_date`
                    FROM `appointments` 
                        LEFT JOIN `appointments_barbers` ON `appointments`.`barber_id` = `appointments_barbers`.`id` 
                        LEFT JOIN `appointments_schedule` ON `appointments`.`schedule_id` = `appointments_schedule`.`id` 
                        LEFT JOIN `appointments_dates` ON `appointments_schedule`.`date_id` = `appointments_dates`.`id` 
                        LEFT JOIN `services` ON `appointments`.`service_id` = `services`.`id` WHERE `appointments`.`user_id` = '{$_SESSION['user']['id']}'");
                        foreach ($userAppointments as $key => $value):
                            ?>
                            <tr>
                                <th scope="row"><?= $value['full_name'] ?></th>
                                <td><?= $value['service_name'] ?></td>
                                <td><?= $value['appointment_date'] ?></td>
                                <td><?= $value['appointment_time'] ?></td>
                                <td><?= $value['service_price'] ?> р.</td>
                                <td>
                                    <a href="./vendor/php/user/deleteUserAppointment.php?id=<?= $value['id'] ?>"
                                        class="admin__table__btn" name="btnCancelAppointment"><i class="fa-solid fa-x"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif;
            if ($profileUserStatus['user_status'] == '2'): ?>
                <table class="table table-hover admin__table" id="table_user_appoinment">
                    <thead>
                        <tr>
                            <th scope="col">Клиент</th>
                            <th scope="col">Телефон</th>
                            <th scope="col">Услуга</th>
                            <th scope="col">Дата</th>
                            <th scope="col">Время</th>
                            <th scope="col">Стоимость</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $userAppointments = $link->query("SELECT  `users`.*, `appointments_barbers`.*, `appointments_schedule`.*, `appointments_dates`.*, `services`.*, `appointments`.*, DATE_FORMAT(`time`, '%H:%i') AS `appointment_time`, DATE_FORMAT(`date`, '%d.%m.%Y') AS `appointment_date`
                    FROM `appointments` 
                        LEFT JOIN `users` ON `appointments`.`user_id` = `users`.`id` 
                        LEFT JOIN `appointments_barbers` ON `appointments`.`barber_id` = `appointments_barbers`.`id` 
                        LEFT JOIN `appointments_schedule` ON `appointments`.`schedule_id` = `appointments_schedule`.`id` 
                        LEFT JOIN `appointments_dates` ON `appointments_schedule`.`date_id` = `appointments_dates`.`id` 
                        LEFT JOIN `services` ON `appointments`.`service_id` = `services`.`id` WHERE `appointments_barbers`.`user_id` = '{$_SESSION['user']['id']}';");
                        foreach ($userAppointments as $key => $value):
                            ?>
                            <tr>
                                <th scope="row"><?= $value['name'] ?>         <?= $value['surname'] ?></th>
                                <td><?= $value['phone'] ?></td>
                                <td><?= $value['service_name'] ?></td>
                                <td><?= $value['appointment_date'] ?></td>
                                <td><?= $value['appointment_time'] ?></td>
                                <td><?= $value['service_price'] ?> р.</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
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
<script src="./vendor/ajax/userChangePassword.js"></script>
<script>
    jQuery(document).ready(function () {
        $("#account").toggleClass('active');
        $("#dropdown__account").toggleClass('dropdown__active');
    })
</script>

</html>