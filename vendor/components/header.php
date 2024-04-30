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
                        </ul>
                        <hr>
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 header__account">
                            <?php
                            if (!isset($_SESSION['user'])):
                                ?>
                                <li class="nav-item">
                                    <a class="nav-link" id="account" href="./account.php">Аккаунт</a>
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
    <a class="back-to-top"></a>
    <main>