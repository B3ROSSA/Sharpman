<?php include ('core.php'); ?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Sharpman - Барбершоп</title>
    <!-- Favicon -->
    <link rel="icon" href="./assets/img/icons/favicon.svg" type="image/svg+xml">
    <!-- Normalize.css -->
    <link rel="stylesheet" href="./assets/styles/normalize.css">
    <!-- Bootstrap 5.0.1-->
    <link rel="stylesheet" href="./assets/styles/bootstrap.min.css">
    <!-- Splide.css -->
    <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="./assets/styles/animate.min.css">
    <!-- Стили -->
    <link rel="stylesheet" href="./assets/styles/style.css">
</head>

<body>
    <!-- Шапка -->
    <header>
        <div class="container-fluid">
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container" id="header__container">
                    <!-- Логотип и бургер -->
                    <a class="navbar-brand" href="./index.php"><img src="./assets/img/logos/header__logo__face.svg"
                            alt="logo"></a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <i class="fa-solid fa-bars" id="burger__icon"></i>
                    </button>
                    <!-- Ссылки -->
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto me-auto mb-2 mb-lg-0 header__navbar">
                            <li class="nav-item">
                                <a class="nav-link scrollto" aria-current="page"
                                    href="./index.php#pricelist">Прайс-лист</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="stocks" href="./stocks.php">Акции</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="barbers" href="./barbers.php">Наши барберы</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link scrollto" href="./index.php#contacts">Контакты</a>
                            </li>
                            <hr>

                            <li class="nav-item d-lg-none">
                                <?php
                                if (isset($_SESSION['user'])):
                                    ?>
                                    <a class="nav-link createAppointment" href="#">Оформить запись</a>
                                <?php else: ?>
                                    <a class="nav-link" href="./account.php">Оформить запись</a>
                                <?php endif; ?>
                            </li>
                            <hr>
                        </ul>
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 header__account">
                            <?php
                            if (!isset($_SESSION['user'])):
                                ?>
                                <li class="nav-item">
                                    <a class="nav-link" id="account" href="./account.php">Личный кабинет</a>
                                </li>
                                <?php
                            else:
                                ?>
                                <li class="nav-item d-none align-items-center gap-3 d-lg-flex">
                                    <div class="dropdown">
                                        <a class="nav-link" id="account" href="#" role="button" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <?= $_SESSION['user']['name'] ?>     <?= $_SESSION['user']['surname'] ?>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-lg-end">
                                            <li id="dropdown__account"><a class="dropdown-item btn__form"
                                                    href="./profile.php">Личный кабинет</a>
                                            </li>
                                            <?php
                                            if ($_SESSION['user']['isAdmin'] != 1):
                                                $userAppointments = $link->query("SELECT `appointments_barbers`.*, `appointments_schedule`.*, `appointments_dates`.*, `services`.*, `appointments`.*, DATE_FORMAT(`time`, '%H:%i') AS `appointment_time`, DATE_FORMAT(`date`, '%d.%m.%Y') AS `appointment_date`
                                                FROM `appointments` 
                                                    LEFT JOIN `appointments_barbers` ON `appointments`.`barber_id` = `appointments_barbers`.`id` 
                                                    LEFT JOIN `appointments_schedule` ON `appointments`.`schedule_id` = `appointments_schedule`.`id` 
                                                    LEFT JOIN `appointments_dates` ON `appointments_schedule`.`date_id` = `appointments_dates`.`id` 
                                                    LEFT JOIN `services` ON `appointments`.`service_id` = `services`.`id` WHERE `appointments`.`user_id` = '{$_SESSION['user']['id']}'");

                                                $barberAppointments = $link->query("SELECT  `users`.*, `appointments_barbers`.*, `appointments_schedule`.*, `appointments_dates`.*, `services`.*, `appointments`.*, DATE_FORMAT(`time`, '%H:%i') AS `appointment_time`, DATE_FORMAT(`date`, '%d.%m.%Y') AS `appointment_date`
                                                FROM `appointments` 
                                                    LEFT JOIN `users` ON `appointments`.`user_id` = `users`.`id` 
                                                    LEFT JOIN `appointments_barbers` ON `appointments`.`barber_id` = `appointments_barbers`.`id` 
                                                    LEFT JOIN `appointments_schedule` ON `appointments`.`schedule_id` = `appointments_schedule`.`id` 
                                                    LEFT JOIN `appointments_dates` ON `appointments_schedule`.`date_id` = `appointments_dates`.`id` 
                                                    LEFT JOIN `services` ON `appointments`.`service_id` = `services`.`id` WHERE `appointments_barbers`.`user_id` = '{$_SESSION['user']['id']}';");
                                                if ($userAppointments->num_rows > 0 || $barberAppointments->num_rows > 0):
                                                    ?>
                                                    <li id="dropdown__account"><a class="dropdown-item btn__form"
                                                            href="./profile.php#appointments">Мои записи</a>
                                                    </li>

                                                <?php endif; endif; ?>

                                            <li id="dropdown__account">
                                                <a class="dropdown-item btn__form createAppointment" href="#">Оформить
                                                    запись</a>
                                            </li>
                                            <?php
                                            if ($_SESSION['user']['isAdmin'] == 1):
                                                ?>
                                                <li id="dropdown__admin"><a class="dropdown-item btn__form"
                                                        href="./admin-panel.php">Админ-панель</a>
                                                </li>
                                            <?php endif; ?>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li><a class="dropdown-item btn__form" href="./logout.php">Выход</a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item d-flex align-items-center gap-3 d-lg-none" id="dropdown__account">
                                    <a class="nav-link" id="dropdown__account"
                                        href="./profile.php"><?= $_SESSION['user']['name'] ?>
                                        <?= $_SESSION['user']['surname'] ?></a>
                                </li>
                                <li class="nav-item d-flex justify-content-center mt-3 gap-3 d-lg-none">
                                    <a class="nav-link logout" href="./logout.php">Выход <i
                                            class="fa-solid fa-right-from-bracket"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    <?php
    if (isset($_SESSION['user'])):
        ?>
        <a href="#" class="appointment__btn createAppointment">
            <img class="appointment__circle" src="./assets/img/icons/appointment__circle.svg" alt="circle">
        </a>
        <?php
    else:
        ?>
        <a href="./account.php" class="appointment__btn">
            <img class="appointment__circle" src="./assets/img/icons/appointment__circle.svg" alt="circle">
        </a>
    <?php endif; ?>
    <a class="back-to-top"></a>
    <!-- Онлайн-запись -->
    <div class="modal fade modal__appointment" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-center">
                    <h5 class="modal-title d-flex justify-content-center align-items-center gap-3"
                        id="staticBackdropLabel">Оформить запись</h5>
                    <i class="fa-solid fa-xmark" data-bs-dismiss="modal" aria-label="Close"></i>
                </div>
                <div class="modal-body">
                    <form class="form__appointment" action="./vendor/php/appointments/updateAppointment.php"
                        method="post">
                        <!-- Выбор барбера -->
                        <div class="d-flex flex-column align-items-center gap-3">
                            <?php
                            $barbers = $link->query("SELECT * FROM `appointments_barbers`");
                            ?>
                            <label for="appointment_barbers">Выберите барбера</label>
                            <select name="appointment_barbers" id="appointment_barbers">
                                <option selected disabled>Барберы</option>
                                <?php
                                foreach ($barbers as $key => $value):
                                    ?>
                                    <option value="<?= $value['id'] ?>"><?= $value['full_name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <hr>
                        </div>
                        <!-- Выбор услуги -->
                        <div class="d-flex flex-column align-items-center gap-3" id="select_service"
                            style="display: none !important;">
                            <?php
                            $appointment_services_categories = $link->query("SELECT * FROM `services_categories`");
                            ?>
                            <label for="appointment_services">Выберите услугу</label>
                            <select name="appointment_services" id="appointment_services">
                                <option selected disabled>Услуги</option>
                                <?php
                                foreach ($appointment_services_categories as $key => $value):
                                    $services = $link->query("SELECT * FROM `services` WHERE `service_category` = '{$value['id']}'");
                                    ?>
                                    <option disabled value="<?= $value['id'] ?>"><?= $value['services_category_name'] ?>
                                    </option>
                                    <?php
                                    foreach ($services as $keyService => $valueService):
                                        ?>
                                        <option value="<?= $valueService['id'] ?>"><?= $valueService['service_name'] ?></option>
                                    <?php endforeach; ?>
                                    <?php
                                endforeach;
                                ?>
                            </select>
                            <hr>
                        </div>
                        <!-- Выбор даты -->
                        <div class="d-flex flex-column align-items-center gap-3" id="select_date"
                            style="display: none !important;">
                            <div class="label">
                                <p>Выберите дату</p>
                            </div>
                            <div id="schedule_id">
                            </div>
                            <hr>
                        </div>
                        <!-- Выбор времени -->
                        <div class="d-flex flex-column align-items-center gap-3" id="select_time"
                            style="display: none !important;">
                            <div class="label">
                                <p>Выберите время</p>
                            </div>
                            <div id="appointment_id"></div>
                        </div>
                        <!-- Кнопка -->
                        <div class="d-flex flex-column align-items-center gap-3 mt-3" id="button"
                            style="display: none !important;">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <main>