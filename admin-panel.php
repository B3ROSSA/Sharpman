<?php
include ("./vendor/components/header.php");
if ($_SESSION['user']['isAdmin'] != 1) {
    header('location: index.php');
}
?>

<section class="section__profile">
    <div class="container">
        <div class="row">
            <div class="section__title__block">
                <h2 class="section__title">Админ-панель</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-12 admin__block" id="admin__block__pricelist">

                <!--  -->
                <!-- ЗАПИСИ КЛИЕНТОВ -->
                <!--  -->

                <!--Добавление новой акции-->
                <div class="admin__block__form mb-3 mt-3" id="stocks_block">
                    <div class="mb-3 mt-3 d-flex justify-content-between align-items-center gap-3">
                        <h3 class="admin__block__title">Записи клиентов</h3>
                        <a href="./vendor/php/admin/appointments/updateDates.php"
                            class="nav-link active btnAdminLink">Обновить
                            расписание на месяц</a>
                        <a class="nav-link btnToggleBlock" id="toggleStocks">Открыть/Закрыть</a>
                    </div>
                    <!--Добавление новой акции-->
                    <form class="d-flex align-items-center gap-3 admin__form"
                        action="./vendor/php/admin/stocks/addStock.php" method="post" enctype="multipart/form-data">
                        <div>
                            <h3 class="m-0">Добавление рабочих дней для барбера</h3>
                        </div>
                        <div>
                            <select name="all_barbers" id="all_barbers">
                                <option selected disabled>Барберы</option>
                                <?php
                                $allBarbers = $link->query("SELECT * FROM `appointments_barbers`");
                                foreach ($allBarbers as $key => $value):
                                    ?>
                                    <option value="<?= $value['id'] ?>"><?= $value['full_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <select name="all_barbers" id="all_barbers">
                                <option selected disabled>Даты</option>
                                <?php
                                $allDates = $link->query("SELECT *, DATE_FORMAT(`date`, '%d.%m.%Y') AS `appointment_date` FROM `appointments_dates`");
                                foreach ($allDates as $key => $value):
                                    ?>
                                    <option value="<?= $value['id'] ?>"><?= $value['appointment_date'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <button class="admin__table__btn" name="btnAddStock"><i class="fa-solid fa-check"></i>
                        </div>
                    </form>
                </div>
                <!-- Таблица акций -->
                <div class="admin__block__table mb-5" id="table_stocks">
                    <table class="table table-hover admin__table" id="table_user_appoinment">
                        <thead>
                            <tr>
                                <th scope="col">Барбер</th>
                                <th scope="col">Клиент</th>
                                <th scope="col">Телефон клиента</th>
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
                        LEFT JOIN `services` ON `appointments`.`service_id` = `services`.`id` WHERE `appointments`.`status` = '1'");
                            foreach ($userAppointments as $key => $value):
                                ?>
                                <tr>
                                    <th scope="row"><?= $value['full_name'] ?></th>
                                    <td>
                                        <?= $value['name'] ?>     <?= $value['surname'] ?>
                                    </td>
                                    <td><?= $value['phone'] ?></td>
                                    <td><?= $value['service_name'] ?></td>
                                    <td><?= $value['appointment_date'] ?></td>
                                    <td><?= $value['appointment_time'] ?></td>
                                    <td><?= $value['service_price'] ?> р.</td>
                                    <td>
                                        <a href="./vendor/php/user/deleteUserAppointment.php?id=<?= $value['id'] ?>"
                                            class="admin__table__btn" name="btnCancelAppointment"><i
                                                class="fa-solid fa-x"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Изменение акции -->
                <?php
                if (isset($_GET['id_stock'])):
                    $selectStock = $link->query("SELECT * FROM `stocks` WHERE `id` = '{$_GET['id_stock']}'");
                    $stock = mysqli_fetch_assoc($selectStock);
                    ?>
                    <!--<div class="admin__block__form mb-5" id="changeStock">
                                        Изменение акции
                                        <form class="d-flex align-items-center gap-3 admin__form"
                                            action="./vendor/php/admin/stocks/changeStock.php" method="post" enctype="multipart/form-data">
                                            <div>
                                                <h3 class="m-0">Изменение акции</h3>
                                            </div>
                                            <div class="d-flex align-items-center gap-3">
                                                <input type="hidden" name="stock_id" value="<?= $_GET['id_stock'] ?>">
                                                <input type="text" name="stock_title" id="stock_title" placeholder="Наименование акции"
                                                    value="<?= $stock['stock_title'] ?>" required>
                                            </div>
                                            <div>
                                                <textarea name="stock_description" id="stock_description" placeholder="Описание барбера"
                                                    required><?= $stock['stock_description'] ?></textarea>
                                            </div>
                                            <div>
                                                <input type="file" name="stock_img" placeholder="Изображение">
                                            </div>
                                            <div>
                                                <button class="admin__table__btn" name="btnChangeStock"><i class="fa-solid fa-check"></i>
                                            </div>
                                        </form>
                                    </div>-->
                <?php endif; ?>
                <hr class="hr__dividing">

                <!--  -->
                <!-- ЗАПИСИ КЛИЕНТОВ -->
                <!--  -->

                <!--Добавление новой акции-->
                <div class="admin__block__form mb-3 mt-3" id="stocks_block">
                    <div class="mb-3 mt-3 d-flex justify-content-between align-items-center gap-3">
                        <h3 class="admin__block__title">Расписание барберов</h3>
                        <a href="./vendor/php/admin/appointments/updateDates.php"
                            class="nav-link active btnAdminLink">Обновить
                            расписание на месяц</a>
                        <a class="nav-link btnToggleBlock" id="toggleStocks">Открыть/Закрыть</a>
                    </div>
                    <!--Добавление новой акции-->
                    <form class="d-flex align-items-center gap-3 admin__form"
                        action="./vendor/php/admin/appointments/addBarberSchedule.php" method="post"
                        enctype="multipart/form-data">
                        <div>
                            <h3 class="m-0">Добавление рабочих дней для барбера</h3>
                        </div>
                        <div>
                            <select name="all_barbers" id="all_barbers">
                                <option selected disabled>Барберы</option>
                                <?php
                                $allBarbers = $link->query("SELECT * FROM `appointments_barbers`");
                                foreach ($allBarbers as $key => $value):
                                    ?>
                                    <option value="<?= $value['id'] ?>"><?= $value['full_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <select name="all_dates" id="all_dates">
                                <option selected disabled>Даты</option>
                                <?php
                                $allDates = $link->query("SELECT *, DATE_FORMAT(`date`, '%d.%m.%Y') AS `appointment_date` FROM `appointments_dates`");
                                foreach ($allDates as $key => $value):
                                    ?>
                                    <option value="<?= $value['id'] ?>"><?= $value['appointment_date'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <button class="admin__table__btn" name="btnAddStock"><i class="fa-solid fa-check"></i>
                        </div>
                    </form>
                </div>
                <!-- Таблица акций -->
                <div class="admin__block__table mb-5" id="table_stocks">
                    <table class="table table-hover admin__table" id="table_user_appoinment">
                        <thead>
                            <tr>
                                <th scope="col">Барбер</th>
                                <th scope="col">Рабочий день</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $barbersSchedule = $link->query("SELECT `appointments_barbers`.*, `appointments_dates`.*, `appointments_schedule`.*, DATE_FORMAT(`date`, '%d.%m.%Y') AS `appointment_date`
                        FROM `appointments_schedule` 
                            LEFT JOIN `appointments_barbers` ON `appointments_schedule`.`barber_id` = `appointments_barbers`.`id` 
                            LEFT JOIN `appointments_dates` ON `appointments_schedule`.`date_id` = `appointments_dates`.`id`;");
                            foreach ($barbersSchedule as $key => $value):
                                ?>
                                <tr>
                                    <th scope="row"><?= $value['full_name'] ?></th>
                                    <td>
                                        <?= $value['appointment_date'] ?>
                                    </td>
                                    <td>
                                        <a href="./vendor/php/admin/appointments/deleteBarberSchedule.php?id=<?= $value['id'] ?>"
                                            class="admin__table__btn" name="btnCancelAppointment"><i
                                                class="fa-solid fa-x"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Изменение акции -->
                <?php
                if (isset($_GET['id_stock'])):
                    $selectStock = $link->query("SELECT * FROM `stocks` WHERE `id` = '{$_GET['id_stock']}'");
                    $stock = mysqli_fetch_assoc($selectStock);
                    ?>
                    <!--<div class="admin__block__form mb-5" id="changeStock">
                                        Изменение акции
                                        <form class="d-flex align-items-center gap-3 admin__form"
                                            action="./vendor/php/admin/stocks/changeStock.php" method="post" enctype="multipart/form-data">
                                            <div>
                                                <h3 class="m-0">Изменение акции</h3>
                                            </div>
                                            <div class="d-flex align-items-center gap-3">
                                                <input type="hidden" name="stock_id" value="<?= $_GET['id_stock'] ?>">
                                                <input type="text" name="stock_title" id="stock_title" placeholder="Наименование акции"
                                                    value="<?= $stock['stock_title'] ?>" required>
                                            </div>
                                            <div>
                                                <textarea name="stock_description" id="stock_description" placeholder="Описание барбера"
                                                    required><?= $stock['stock_description'] ?></textarea>
                                            </div>
                                            <div>
                                                <input type="file" name="stock_img" placeholder="Изображение">
                                            </div>
                                            <div>
                                                <button class="admin__table__btn" name="btnChangeStock"><i class="fa-solid fa-check"></i>
                                            </div>
                                        </form>
                                    </div>-->
                <?php endif; ?>
                <hr class="hr__dividing">

                <!--  -->
                <!-- СТРАНИЦА АКЦИИ -->
                <!--  -->

                <!-- Добавление новой акции -->
                <div class="admin__block__form mb-3 mt-3" id="stocks_block">
                    <div class="mb-3 mt-3 d-flex justify-content-between align-items-center gap-3">
                        <h3 class="admin__block__title">Страница "Акции"</h3>
                        <a class="nav-link btnToggleBlock" id="toggleStocks">Открыть/Закрыть</a>
                    </div>
                    <!-- Добавление новой акции -->
                    <form class="d-flex align-items-center gap-3 admin__form"
                        action="./vendor/php/admin/stocks/addStock.php" method="post" enctype="multipart/form-data">
                        <div>
                            <h3 class="m-0">Добавление акции</h3>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <input type="text" name="stock_title" id="stock_title" placeholder="Наименование акции"
                                required>
                        </div>
                        <div>
                            <textarea name="stock_description" id="stock_description" placeholder="Описание акции"
                                required></textarea>
                        </div>
                        <div>
                            <input type="file" name="stock_img" placeholder="Картинка">
                        </div>
                        <div>
                            <button class="admin__table__btn" name="btnAddStock"><i class="fa-solid fa-check"></i>
                        </div>
                    </form>
                </div>
                <!-- Таблица акций -->
                <div class="admin__block__table mb-5" style="display: none" id="table_stocks">
                    <table class="table table-hover admin__table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Наименование ации</th>
                                <th scope="col">Описание</th>
                                <th scope="col">Изображение</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stocks = $link->query("SELECT * FROM `stocks`");
                            foreach ($stocks as $key => $value):
                                ?>
                                <tr>
                                    <th scope="row"><?= $value['id'] ?></th>
                                    <td><?= $value['stock_title'] ?></td>
                                    <td class="col-6"><?= $value['stock_description'] ?></td>
                                    <td><img src="./assets/img/stocks/<?= $value['stock_img'] ?>" alt="stock"></td>
                                    <td>
                                        <a href="./vendor/php/admin/stocks/deleteStock.php?id=<?= $value['id'] ?>#stocks_block"
                                            class="admin__table__btn" name="btnDeleteStock"><i
                                                class="fa-solid fa-x"></i></a>
                                        <a href="admin-panel.php?id_stock=<?= $value['id'] ?>#changeStock"
                                            class="admin__table__btn" name="btnChangeStock"><i
                                                class="fa-solid fa-pencil"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Изменение акции -->
                <?php
                if (isset($_GET['id_stock'])):
                    $selectStock = $link->query("SELECT * FROM `stocks` WHERE `id` = '{$_GET['id_stock']}'");
                    $stock = mysqli_fetch_assoc($selectStock);
                    ?>
                    <div class="admin__block__form mb-5" id="changeStock">
                        <!-- Изменение акции -->
                        <form class="d-flex align-items-center gap-3 admin__form"
                            action="./vendor/php/admin/stocks/changeStock.php" method="post" enctype="multipart/form-data">
                            <div>
                                <h3 class="m-0">Изменение акции</h3>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <input type="hidden" name="stock_id" value="< ?= $_GET['id_stock'] ?>">
                                <input type="text" name="stock_title" id="stock_title" placeholder="Наименование акции"
                                    value="< ?= $stock['stock_title'] ?>" required>
                            </div>
                            <div>
                                <textarea name="stock_description" id="stock_description" placeholder="Описание барбера"
                                    required><?= $stock['stock_description'] ?></textarea>
                            </div>
                            <div>
                                <input type="file" name="stock_img" placeholder="Изображение">
                            </div>
                            <div>
                                <button class="admin__table__btn" name="btnChangeStock"><i class="fa-solid fa-check"></i>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
                <hr class="hr__dividing">

                <!--  -->
                <!-- СТРАНИЦА БАРБЕРЫ -->
                <!--  -->

                <!-- Добавление нового барбера -->
                <div class="admin__block__form mb-3 mt-3" id="barbers_block">
                    <div class="mb-3 mt-3 d-flex justify-content-between align-items-center gap-3">
                        <h3 class="admin__block__title">Страница "Наши барберы"</h3>
                        <a class="nav-link btnToggleBlock" id="toggleBarbers">Открыть/Закрыть</a>
                    </div>
                    <!-- Добавление нового барбера -->
                    <form class="d-flex align-items-center gap-3 admin__form"
                        action="./vendor/php/admin/barbers/addBarber.php" method="post" enctype="multipart/form-data">
                        <div>
                            <h3 class="m-0">Добавление барбера</h3>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <input type="text" name="barber_name" id="barber_name" placeholder="Фамилия Имя" required>
                        </div>
                        <div>
                            <textarea name="barber_description" id="barber_description" placeholder="Описание барбера"
                                required></textarea>
                        </div>
                        <div>
                            <input type="file" name="barber_img" placeholder="Аватар">
                        </div>
                        <div>
                            <button class="admin__table__btn" name="btnAddService"><i class="fa-solid fa-check"></i>
                        </div>
                    </form>
                </div>
                <!-- Таблица барберов -->
                <div class="admin__block__table mb-5" id="table_barbers" style="display: none;">
                    <table class="table table-hover admin__table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Имя/Фамилия</th>
                                <th scope="col">Описание</th>
                                <th scope="col">Изображение</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $barbers = $link->query("SELECT * FROM `barbers`");
                            foreach ($barbers as $key => $value):
                                ?>
                                <tr>
                                    <th scope="row"><?= $value['id'] ?></th>
                                    <td><?= $value['barber_name'] ?></td>
                                    <td class="col-6"><?= $value['barber_description'] ?></td>
                                    <td><img src="./assets/img/barbers/<?= $value['barber_img'] ?>" alt="barber">
                                    </td>
                                    <td>
                                        <a href="./vendor/php/admin/barbers/deleteBarber.php?id=<?= $value['id'] ?>#barbers"
                                            class="admin__table__btn" name="btnDeleteBarber"><i
                                                class="fa-solid fa-x"></i></a>
                                        <a href="admin-panel.php?id_barber=<?= $value['id'] ?>#changeBarber"
                                            class="admin__table__btn" name="btnChangeBarber"><i
                                                class="fa-solid fa-pencil"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Изменение барбера -->
                <?php
                if (isset($_GET['id_barber'])):
                    $selectBarber = $link->query("SELECT * FROM `barbers` WHERE `id` = '{$_GET['id_barber']}'");
                    $barber = mysqli_fetch_assoc($selectBarber);
                    ?>
                    <div class="admin__block__form mb-5" id="changeBarber">
                        <!-- Изменение барбера -->
                        <form class="d-flex align-items-center gap-3 admin__form"
                            action="./vendor/php/admin/barbers/changeBarber.php" method="post"
                            enctype="multipart/form-data">
                            <div>
                                <h3 class="m-0">Изменение барбера</h3>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <input type="hidden" name="barber_id" value="< ?= $_GET['id_barber'] ?>">
                                <input type="text" name="barber_name" id="barber_name" placeholder="Фамилия Имя"
                                    value="< ?= $barber['barber_name'] ?>" required>
                            </div>
                            <div>
                                <textarea name="barber_description" id="barber_description" placeholder="Описание барбера"
                                    required><?= $barber['barber_description'] ?></textarea>
                            </div>
                            <div>
                                <input type="file" name="barber_img" placeholder="Аватар">
                            </div>
                            <div>
                                <button class="admin__table__btn" name="btnChangeBarber"><i class="fa-solid fa-check"></i>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
                <hr class="hr__dividing">

                <!--  -->
                <!-- Статусы пользователей -->
                <!--  -->

                <!-- Добавление статуса пользователя -->
                <div class="admin__block__form mb-3 mt-3" id="user_statuses">
                    <div class="mb-3 mt-3 d-flex justify-content-between align-items-center gap-3">
                        <h3 class="admin__block__title">Статусы пользователей</h3>
                        <a class="nav-link btnToggleBlock" id="toggleStatuses">Открыть/Закрыть</a>
                    </div>
                    <!-- Добавление новой статуса пользователя -->
                    <form class="d-flex align-items-center gap-3 admin__form"
                        action="./vendor/php/admin/users/addNewUserStatus.php" method="post">
                        <div>
                            <h3 class="m-0">Добавление статуса пользователя</h3>
                        </div>
                        <div>
                            <input type="text" name="new__user__status" id="new__user__status"
                                placeholder="Наименование статуса" required>
                        </div>
                        <div>
                            <button class="admin__table__btn" name="btnAddNewUserStatus"><i
                                    class="fa-solid fa-check"></i>
                        </div>
                    </form>
                </div>
                <!-- Таблица статусов -->
                <div class="admin__block__table mb-5" style="display: none" id="table_statuses">
                    <table class="table table-hover admin__table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Наименование статуса</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $userStatusesList = $link->query("SELECT * FROM `user_statuses` WHERE `user__status__name` != 'Администратор'");
                            foreach ($userStatusesList as $key => $value):
                                ?>
                                <tr>
                                    <th scope="row"><?= $value['id'] ?></th>
                                    <td><?= $value['user__status__name'] ?></td>
                                    <td>
                                        <a href="./vendor/php/admin/users/deleteUserStatus.php?id=<?= $value['id'] ?>#user_statuses"
                                            class="admin__table__btn" name="btnDeleteUserStatus"><i
                                                class="fa-solid fa-x"></i></a>
                                        <a href="admin-panel.php?id_user_statuses=<?= $value['id'] ?>#changeUserStatusName"
                                            class="admin__table__btn" name="btnChangeUserStatus"><i
                                                class="fa-solid fa-pencil"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Изменение наименования статуса пользователя -->
                <?php
                if (isset($_GET['id_user_statuses'])):
                    $selectUserStatus = $link->query("SELECT * FROM `user_statuses` WHERE `id` = '{$_GET['id_user_statuses']}'");
                    $userStatus = mysqli_fetch_assoc($selectUserStatus);
                    ?>
                    <div class="admin__block__form mb-5" id="changeUserStatusName">
                        <!-- Изменение наименования статуса пользователя -->
                        <form class="d-flex align-items-center gap-3 admin__form"
                            action="./vendor/php/admin/users/changeUserStatusName.php" method="post">
                            <div>
                                <h3 class="m-0">Изменение наименование статуса пользователя</h3>
                            </div>
                            <div>
                                <input type="hidden" name="user_status_id" value="< ?= $_GET['id_user_statuses'] ?>">
                                <input type="text" name="user__change__status__name" id="user__change__status__name"
                                    placeholder="Наименование статуса" value="<
                                            ?= $userStatus['user__status__name'] ?>" required>
                            </div>
                            <div>
                                <button class="admin__table__btn" name="btnChangeUserStatusName"><i
                                        class="fa-solid fa-check"></i>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
                <hr class="hr__dividing">

                <!--  -->
                <!-- ПОЛЬЗОВАТЕЛИ -->
                <!--  -->

                <!-- Таблица пользователей -->
                <div class="admin__block__table mb-5" id="users">
                    <div class="mb-3 mt-3 d-flex justify-content-between align-items-center gap-3">
                        <h3 class="admin__block__title">Пользователи</h3>
                        <a class="nav-link btnToggleBlock" id="toggleUsers">Открыть/Закрыть</a>
                    </div>
                    <table class="table table-hover admin__table" style="display: none" id="table_users">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Статус</th>
                                <th scope="col">ФИО</th>
                                <th scope="col">Email</th>
                                <th scope="col">Телефон</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $allUsers = $link->query("SELECT `user_statuses`.*, `users`.* FROM `user_statuses` 
                            LEFT JOIN `users` ON `users`.`user_status` = `user_statuses`.`id` WHERE `users`.`isAdmin` = 0;");
                            foreach ($allUsers as $key => $value):
                                ?>
                                <tr>
                                    <th scope="row"><?= $value['id'] ?></th>
                                    <td><?= $value['user__status__name'] ?></td>
                                    <td><?= $value['surname'] ?>     <?= $value['name'] ?>     <?= $value['patronymic'] ?>
                                    </td>
                                    <td><?= $value['email'] ?></td>
                                    <td><?= $value['phone'] ?></td>
                                    <td>
                                        <a href="./vendor/php/admin/pricelist/deleteUser.php?id=<?= $value['id'] ?>#users"
                                            class="admin__table__btn" name="btnDeleteService"><i
                                                class="fa-solid fa-x"></i></a>
                                        <a href="admin-panel.php?id_user=<?= $value['id'] ?>#changeUserStatus"
                                            class="admin__table__btn" name="btnChangeUserStatus"><i
                                                class="fa-solid fa-pencil"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Изменение пользователя -->
                <?php
                if (isset($_GET['id_user'])):
                    $selectUser = $link->query("SELECT `user_statuses`.`user__status__name`, `users`.* FROM `user_statuses` 
                    LEFT JOIN `users` ON `users`.`user_status` = `user_statuses`.`id` WHERE `users`.`id` = '{$_GET['id_user']}'");
                    $userChange = mysqli_fetch_assoc($selectUser);
                    ?>
                    <div class="admin__block__form mb-5" id="changeUserStatus">
                        <!-- Изменение пользователя -->
                        <form class="d-flex align-items-center gap-3 admin__form"
                            action="./vendor/php/admin/users/changeUserStatus.php" method="post">
                            <div>
                                <h3 class="m-0">Изменение статуса пользователя</h3>
                            </div>
                            <div>
                                <input type="hidden" name="user__full__name"
                                    value="<?= $userChange['name'] ?> <?= $userChange['surname'] ?>">
                                <?= $userChange['surname'] ?>     <?= $userChange['name'] ?>     <?= $userChange['patronymic'] ?>
                            </div>
                            <div>
                                Текущий статус: <?= $userChange['user__status__name'] ?>
                            </div>
                            <div>
                                <input type="hidden" name="user__id" value="<?= $_GET['id_user'] ?>">
                                <?php
                                $userStatuses = $link->query("SELECT * FROM `user_statuses` WHERE `user__status__name` != 'Администратор'");
                                ?>
                                <select name="user__status" id="user__status" required>
                                    <option selected disabled>Изменить статус</option>
                                    <?php
                                    foreach ($userStatuses as $key => $value):
                                        ?>
                                        <option value="<?= $value['id'] ?>"><?= $value['user__status__name'] ?>
                                        </option>
                                    <?php endforeach;
                                    ?>
                                </select>
                            </div>
                            <div>
                                <button class="admin__table__btn" name="btnChangeUserStatus"><i
                                        class="fa-solid fa-check"></i>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
                <hr class="hr__dividing">

                <!--  -->
                <!-- КАТЕГОРИИ УСЛУГ -->
                <!--  -->

                <!-- Добавление категории услуг -->
                <div class="admin__block__form mb-3 mt-3" id="services_categories_block">
                    <div class="mb-3 mt-3 d-flex justify-content-between align-items-center gap-3">
                        <h3 class="admin__block__title">Категории услуг</h3>
                        <a class="nav-link btnToggleBlock" id="toggleCategories">Открыть/Закрыть</a>
                    </div>
                    <!-- Добавление новой категории услуг -->
                    <form class="d-flex align-items-center gap-3 admin__form"
                        action="./vendor/php/admin/pricelist/addServiceCategory.php" method="post">
                        <div>
                            <h3 class="m-0">Добавление категории услуг</h3>
                        </div>
                        <div>
                            <input type="text" name="service__category__name" id="service__category__name"
                                placeholder="Наименование категории" pattern="[A-Za-zА-Яа-яЁё]{3,}" required>
                        </div>
                        <div>
                            <button class="admin__table__btn" name="btnAddService"><i class="fa-solid fa-check"></i>
                        </div>
                    </form>
                </div>
                <!-- Таблица категорий -->
                <div class="admin__block__table mb-5" style="display: none" id="table_categories">
                    <table class="table table-hover admin__table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Наименование категории</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $priceListCategories = $link->query("SELECT * FROM `services_categories`");
                            foreach ($priceListCategories as $key => $value):
                                ?>
                                <tr>
                                    <th scope="row"><?= $value['id'] ?></th>
                                    <td><?= $value['services_category_name'] ?></td>
                                    <td>
                                        <a href="./vendor/php/admin/pricelist/deleteServiceCategory.php?id=<?= $value['id'] ?>#services_categories_block"
                                            class="admin__table__btn" name="btnDeleteService"><i
                                                class="fa-solid fa-x"></i></a>
                                        <a href="admin-panel.php?id_category=<?= $value['id'] ?>#changeCategory"
                                            class="admin__table__btn" name="btnChangeServiceCategory"><i
                                                class="fa-solid fa-pencil"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Изменение категории -->
                <?php
                if (isset($_GET['id_category'])):
                    $selectCategory = $link->query("SELECT * FROM `services_categories` WHERE `id` = '{$_GET['id_category']}'");
                    $category = mysqli_fetch_assoc($selectCategory);
                    ?>
                    <div class="admin__block__form mb-5" id="changeCategory">
                        <!-- Изменение категории услуг -->
                        <form class="d-flex align-items-center gap-3 admin__form"
                            action="./vendor/php/admin/pricelist/changeServiceCategory.php" method="post">
                            <div>
                                <h3 class="m-0">Изменение категории услуг</h3>
                            </div>
                            <div>
                                <input type="hidden" name="category_id" value="<?= $_GET['id_category'] ?>">
                                <input type="text" name="service__category__name" id="service__category__name"
                                    placeholder="Наименование категории" pattern="[A-Za-zА-Яа-яЁё]{3,}"
                                    value="<?= $category['services_category_name'] ?>" required>
                            </div>
                            <div>
                                <button class="admin__table__btn" name="btnChangeService"><i class="fa-solid fa-check"></i>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
                <hr class="hr__dividing">


                <!--  -->
                <!-- ПРАЙС-ЛИСТ -->
                <!--  -->

                <!-- Добавление услуги в прайс-лист -->
                <div class="admin__block__form mb-3 mt-3" id="pricelist">
                    <div class="mb-3 mt-3 d-flex justify-content-between align-items-center gap-3">
                        <h3 class="admin__block__title">Прайс-лист</h3>
                        <a class="nav-link btnToggleBlock" id="togglePricelist">Открыть/Закрыть</a>
                    </div>
                    <!-- Добавление новой услуги в прайс-лист -->
                    <?php
                    $services_categories = $link->query("SELECT * FROM `services_categories`");
                    ?>
                    <form class="d-flex align-items-center gap-3 admin__form"
                        action="./vendor/php/admin/pricelist/addService.php" method="post">
                        <div>
                            <h3 class="m-0">Добавление услуги</h3>
                        </div>
                        <div>
                            <select name="service__category" id="service__category" required>
                                <option selected disabled>Категория услуги</option>
                                <?php
                                foreach ($services_categories as $key => $value):
                                    ?>
                                    <option value="<?= $value['id'] ?>">
                                        <?= $value['services_category_name'] ?>
                                    </option>
                                <?php endforeach;
                                ?>
                            </select>
                        </div>
                        <div>
                            <input type="text" name="service__name" id="service__name" placeholder="Наименование услуги"
                                pattern="[A-Za-zА-Яа-яЁё0-9]{3,}" required>
                        </div>
                        <div>
                            <input type="text" name="service__price" id="service__price" placeholder="Цена"
                                pattern="[0-9]{,9}" maxlength="9" required>
                            р.
                        </div>
                        <div>
                            <button class="admin__table__btn" name="btnAddService"><i class="fa-solid fa-check"></i>
                        </div>
                    </form>
                </div>
                <!-- Таблица прайс-листа Прайс-лист -->
                <div class="admin__block__table" style="display: none" id="table_pricelist">
                    <table class="table table-hover admin__table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Категория услуги</th>
                                <th scope="col">Наименование услуги</th>
                                <th scope="col">Цена услуги</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $priceList = $link->query("SELECT `services_categories`.*, `services`.* FROM `services` 
                            LEFT JOIN `services_categories` ON `services`.`service_category` = `services_categories`.`id`;");
                            foreach ($priceList as $key => $value):
                                ?>
                                <tr>
                                    <th scope="row"><?= $value['id'] ?></th>
                                    <td><?= $value['services_category_name'] ?></td>
                                    <td><?= $value['service_name'] ?></td>
                                    <td><?= $value['service_price'] ?> р.</td>
                                    <td>
                                        <a href="./vendor/php/admin/pricelist/deleteService.php?id=<?= $value['id'] ?>"
                                            class="admin__table__btn" name="btnDeleteService">
                                            <i class="fa-solid fa-x"></i>
                                        </a>
                                        <a href="admin-panel.php?service_id=<?= $value['id'] ?>#pricelistChange"
                                            class="admin__table__btn" name="btnChangeService">
                                            <i class="fa-solid fa-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Изменение услуги -->
                <?php
                if (isset($_GET['service_id'])):
                    $priceListChange = $link->query("SELECT `services_categories`.*, `services`.* FROM `services` 
                            LEFT JOIN `services_categories` ON `services`.`service_category` = `services_categories`.`id` WHERE `services`.`id` = '{$_GET['service_id']}'");
                    $serviceChange = mysqli_fetch_assoc($priceListChange);
                    ?>
                    <div class="admin__block__form mb-3 mt-3" id="pricelistChange">
                        <?php
                        $services_categories = $link->query("SELECT * FROM `services_categories`");
                        ?>
                        <form class="d-flex align-items-center gap-3 admin__form"
                            action="./vendor/php/admin/pricelist/changeService.php" method="post">
                            <input type="hidden" name="service__id" value="<?= $_GET['service_id'] ?>">
                            <div>
                                <h3 class="m-0">Изменение услуги</h3>
                            </div>
                            <div>
                                Категория: <?= $serviceChange['services_category_name'] ?>
                            </div>
                            <div>
                                <select name="service__category" id="service__category" required>
                                    <option selected disabled>Изменить категорию</option>
                                    <?php
                                    foreach ($services_categories as $key => $value):
                                        ?>
                                        <option value="<?= $value['id'] ?>">
                                            <?= $value['services_category_name'] ?>
                                        </option>
                                    <?php endforeach;
                                    ?>
                                </select>
                            </div>
                            <div>
                                <input type="text" name="service__name" id="service__name" placeholder="Наименование услуги"
                                    value="<?= $serviceChange['service_name'] ?>" required>
                            </div>
                            <div>
                                <input type="text" name="service__price" id="service__price" placeholder="Цена"
                                    pattern="[0-9]{,9}" maxlength="9" value="<?= $serviceChange['service_price'] ?>"
                                    required> р.
                            </div>
                            <div>
                                <button class="admin__table__btn" name="btnChangeService"><i class="fa-solid fa-check"></i>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php
include ("./vendor/components/footer.php");
?>
<script>
    jQuery(document).ready(function () {
        $("#account").toggleClass('active');
        $("#dropdown__admin").toggleClass('dropdown__active');

        $('#toggleStocks').on('click', function () {
            $('#table_stocks').fadeToggle(300);
        });

        $('#toggleBarbers').on('click', function () {
            $('#table_barbers').fadeToggle(300);
        });

        $('#toggleStatuses').on('click', function () {
            $('#table_statuses').fadeToggle(300);
        });

        $('#toggleUsers').on('click', function () {
            $('#table_users').fadeToggle(300);
        });

        $('#toggleCategories').on('click', function () {
            $('#table_categories').fadeToggle(300);
        });

        $('#togglePricelist').on('click', function () {
            $('#table_pricelist').fadeToggle(300);
        });

        if ($(window.location.hash.indexOf('#') !== -1)) {
            $('html,body').animate({ scrollTop: $(window.location.hash).offset().top - 83 }, 500);
        }
        var searchParams = new URLSearchParams(window.location.search);
        if (searchParams.toString() === "") {
        } else {
            $('html,body').animate({ scrollTop: $(window.location.hash).offset().top - 83 }, 500);
        }
    })
</script>

</html>