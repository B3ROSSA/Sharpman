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

        <div class="row">
            <div class="section__title__block">
                <h2 class="section__title">Админ-панель</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-12 admin__block" id="admin__block__pricelist">

                <!--  -->
                <!-- Статусы пользователей -->
                <!--  -->

                <!-- Добавление статуса пользователя -->
                <div class="admin__block__form mb-3 mt-3" id="user_statuses">
                    <div class="mb-3 mt-3">
                        <h3 class="admin__block__title">Статусы пользователей</h3>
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
                <div class="admin__block__table mb-5">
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
                                <input type="hidden" name="user_status_id" value="<?= $_GET['id_user_statuses'] ?>">
                                <input type="text" name="user__change__status__name" id="user__change__status__name"
                                    placeholder="Наименование статуса" value="<?= $userStatus['user__status__name'] ?>"
                                    required>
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
                    <div class="mb-3 mt-3">
                        <h3 class="admin__block__title">Пользователи</h3>
                    </div>
                    <table class="table table-hover admin__table">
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
                                    <td><?= $value['surname'] ?>     <?= $value['name'] ?>     <?= $value['patronymic'] ?></td>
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
                                        <option value="<?= $value['id'] ?>"><?= $value['user__status__name'] ?></option>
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
                    <div class="mb-3 mt-3">
                        <h3 class="admin__block__title">Категории услуг</h3>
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
                <div class="admin__block__table mb-5">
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
                    <div class="mb-3 mt-3">
                        <h3 class="admin__block__title">Прайс-лист</h3>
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
                                    <option value="<?= $value['id'] ?>"><?= $value['services_category_name'] ?>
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
                                pattern="[0-9]{,9}" maxlength="9" required> р.
                        </div>
                        <div>
                            <button class="admin__table__btn" name="btnAddService"><i class="fa-solid fa-check"></i>
                        </div>
                    </form>
                </div>
                <!-- Таблица прайс-листа Прайс-лист -->
                <div class="admin__block__table">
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
                                        <option value="<?= $value['id'] ?>"><?= $value['services_category_name'] ?>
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
<script src="./assets/scripts/script-profile.js"></script>
<script src="./vendor/ajax/userChangeAvatar.js"></script>
<script src="./vendor/ajax/userChangeEmail.js"></script>
<script src="./vendor/ajax/userChangePhone.js"></script>
<script src="./vendor/ajax/userChangePassword.js"></script>
<script>
    jQuery(document).ready(function () {
        $("#account").toggleClass('active');
        $("#dropdown__account").toggleClass('dropdown__active');
        var searchParams = new URLSearchParams(window.location.search);
        if (searchParams.toString() === "") {
            console.log('пустой');
        } else {
            $('html,body').animate({ scrollTop: $(window.location.hash).offset().top - 83 }, 500);
        }
        if ($(window.location.hash)) {
            $('html,body').animate({ scrollTop: $(window.location.hash).offset().top - 83 }, 500);
        }
    })
</script>

</html>