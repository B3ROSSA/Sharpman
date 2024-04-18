<?php
include ("./vendor/components/header.php");
?>

<!-- Главная секция -->
<div class="section__hero">
    <div class="container-fluid">
        <div class="section__hero__body">
            <img src="./assets/img/logos/logo__hero.svg" alt="logo">
            <a href="#" class="btn__appointment">Записаться</a>
        </div>
        <!--<img src="./assets/img/backgrounds/bg__hero__4k.png" alt="hero" class="img-fluid">-->
        <!--<img src="./assets/img/sections/wave.svg" alt="wave" class="img-fluid section__wave__down" id="waveDownLight">-->
    </div>
</div>

<!-- Прайс-лист -->
<section class="section__pricelist" id="pricelist">
    <div class="container">
        <div class="row">
            <div class="section__title__block">
                <h2 class="section__title">Прайс-лист на услуги</h2>
            </div>
        </div>
        <div class="row pricelist__services__header">
            <div><a class="services__title service__active" href="#" id="btnMainServices">Основные</a></div>
            <div><a class="services__title" href="#" id="btnAdditionalServices">Допонительные</a></div>
            <div><a class="services__title" href="#" id="btnComplexServices">Комплексные</a></div>
        </div>
        <div class="row pricelist__services__block" id="mainServices">
            <ul class="services__list">
                <li class="service__item">
                    <p class="service">
                        Стрижка мужская
                        <span class="service__price">1400 р</span>
                    </p>
                    <p class="service">
                        Стрижка детская (до 12 лет)
                        <span class="service__price">700 р</span>
                    </p>
                    <p class="service">
                        Стрижка под машинку
                        <span class="service__price">700 р</span>
                    </p>
                    <p class="service">
                        Бритьё королевское
                        <span class="service__price">1100 р</span>
                    </p>
                    <p class="service">
                        Бритьё головы по-королевски
                        <span class="service__price">1100 р</span>
                    </p>
                    <p class="service">
                        Оформление бороды
                        <span class="service__price">700 р</span>
                    </p>
                </li>
            </ul>
        </div>
        <div class="row pricelist__services__block" id="additionalServices">
            <ul class="services__list">
                <li class="service__item">
                    <p class="service">
                        Камуфляж седины (голова)
                        <span class="service__price">1000-2000 р</span>
                    </p>
                    <p class="service">
                        Камуфляж седины (борода)
                        <span class="service__price">600 р</span>
                    </p>
                    <p class="service">
                        Мытьё и укладка
                        <span class="service__price">400 р</span>
                    </p>
                    <p class="service">
                        BLACK MASK (Чёрная маска)
                        <span class="service__price">600 р</span>
                    </p>
                    <p class="service">
                        Бритьё головы по-королевски
                        <span class="service__price">1100 р</span>
                    </p>
                    <p class="service">
                        Оформление бровей
                        <span class="service__price">500 р</span>
                    </p>
                </li>
            </ul>
        </div>
        <div class="row pricelist__services__block" id="complexServices">
            <ul class="services__list">
                <li class="service__item">
                    <p class="service">
                        Друг + Друг
                        <span class="service__price">2000 р</span>
                    </p>
                    <p class="service">
                        Папа + Сын
                        <span class="service__price">1700 р</span>
                    </p>
                    <p class="service">
                        Стрижка + Оформление бороды
                        <span class="service__price">1700 р</span>
                    </p>
                    <p class="service">
                        Стрижка + королевское бритьё
                        <span class="service__price">1800 р</span>
                    </p>
                </li>
            </ul>
        </div>
        <div class="row pricelist__button d-flex justify-content-center">
            <a href="#" class="button__link">Оформить запись</a>
        </div>
    </div>
</section>

<!-- Достоинства -->
<section class="section__internals">
    <div class="container-fluid">
        <div class="container">
            <div class="row internals__header">
                <img src="./assets/img/logos/internals__logo.svg" alt="logo">
            </div>
            <div class="row d-flex flex-wrap gap-5 mt-5">
                <div class="col internal d-flex align-items-center justify-content-center gap-3">
                    <div class="internal__img">
                        <img src="./assets/img/icons/marker.png" alt="marker">
                    </div>
                    <div class="internal__description">
                        <p>Где находимся?</p>
                        <p class="accent">ул. Гагарина 10</p>
                    </div>
                </div>
                <div class="col internal d-flex align-items-center justify-content-center gap-3">
                    <div class="internal__img">
                        <img src="./assets/img/icons/cash.png" alt="cash">
                    </div>
                    <div class="internal__description">
                        <p>Не понравится?</p>
                        <p class="accent">Вернём деньги!</p>
                    </div>
                </div>
                <div class="col internal d-flex align-items-center justify-content-center gap-3">
                    <div class="internal__img">
                        <img src="./assets/img/icons/clock.png" alt="clock">
                    </div>
                    <div class="internal__description">
                        <p>График работы</p>
                        <p class="accent">10:00 - 20:00</p>
                    </div>
                </div>
                <!--<div class="col internal">
                    <div class="internal__img">
                        <img src="./assets/img/icons/marker.png" alt="marker">
                    </div>
                    <div class="internal__description">
                        <p>Где находимся?</p>
                        <p>ул. Гагарина 10</p>
                    </div>
                </div>
                <div class="col internal">
                    <div class="internal__img">
                        <img src="./assets/img/icons/marker.png" alt="marker">
                    </div>
                    <div class="internal__description">
                        <p>Где находимся?</p>
                        <p>ул. Гагарина 10</p>
                    </div>
                </div>-->
            </div>
        </div>
    </div>
</section>

<!-- Небольшая галерея -->
<section id="indexGallery" class="splide index__gallery">
    <div class="splide__track">
        <ul class="splide__list">
            <li class="splide__slide">
                <img class="img-fluid" src="./assets/img/cuts/1.jpg" alt="cut">
            </li>
            <li class="splide__slide">
                <img class="img-fluid" src="./assets/img/cuts/2.jpg" alt="cut">
            </li>
            <li class="splide__slide">
                <img class="img-fluid" src="./assets/img/cuts/3.jpg" alt="cut">
            </li>
            <li class="splide__slide">
                <img class="img-fluid" src="./assets/img/cuts/4.jpg" alt="cut">
            </li>
            <li class="splide__slide">
                <img class="img-fluid" src="./assets/img/cuts/5.jpg" alt="cut">
            </li>
        </ul>
    </div>
</section>
<?php
include ("./vendor/components/footer.php");
?>