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
<?php
include ("./vendor/components/footer.php");
?>