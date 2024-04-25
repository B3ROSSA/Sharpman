<?php
include ("./vendor/components/header.php");
?>

<!-- Главная секция -->
<section class="section__hero">
    <div class="container-fluid">
        <div class="section__hero__body wow fadeInDown">
            <img src="./assets/img/logos/logo__hero.svg" alt="logo">
            <a href="#" class="btn__appointment">Записаться</a>
        </div>
        <!--<img src="./assets/img/backgrounds/bg__hero__4k.png" alt="hero" class="img-fluid">-->
        <!--<img src="./assets/img/sections/wave.svg" alt="wave" class="img-fluid section__wave__down" id="waveDownLight">-->
    </div>
</section>

<!-- Прайс-лист -->
<section class="section__pricelist" id="pricelist">
    <div class="container">
        <div class="row wow fadeInDown">
            <div class="section__title__block">
                <h2 class="section__title">Прайс-лист на услуги</h2>
            </div>
        </div>
        <div class="row pricelist__services__header wow fadeInDown">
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
        <div class="row pricelist__button d-flex justify-content-center wow fadeInDown">
            <a href="#" class="button__link">Оформить запись</a>
        </div>
    </div>
</section>

<!-- Достоинства -->
<section class="section__internals">
    <div class="container-fluid">
        <div class="container">
            <div class="row internals__header wow fadeInDown">
                <h2>Выбирайте нас!</h2>
            </div>
            <div class="row d-flex flex-wrap gap-5 mt-5">
                <div class="col-12 internal wow fadeInLeft">
                    <div class="internal__header d-flex align-items-center gap-3">
                        <img src="./assets/img/icons/marker.png" alt="marker">
                        <h3>Где находимся?</h3>
                    </div>
                    <p class="internal__description ps-3 mt-3">
                        Наш барбершоп находится в самом центре города Омска, что делает его легкодоступным для всех
                        клиентов.
                    </p>
                </div>
                <div class="col-12 internal wow fadeInLeft">
                    <div class="internal__header d-flex align-items-center gap-3">
                        <img src="./assets/img/icons/coffee.png" alt="coffee">
                        <h3>Приятный бонус</h3>
                    </div>
                    <p class="internal__description ps-3 mt-3">
                        Для каждого клиента у нас есть приятный бонус - чашечка горячего кофе, которая делает посещение
                        барбершопа
                        еще более уютным.
                    </p>
                </div>
                <div class="col-12 internal wow fadeInLeft">
                    <div class="internal__header d-flex align-items-center gap-3">
                        <img src="./assets/img/icons/brush.png" alt="coffee">
                        <h3>Уютная атмосфера</h3>
                    </div>
                    <p class="internal__description ps-3 mt-3">
                        Уютная атмосфера, созданная в нашем барбершопе, позволяет каждому клиенту максимально
                        расслабиться и насладиться процессом ухода за собой.
                    </p>
                </div>
                <div class="col-12 internal wow fadeInLeft">
                    <div class="internal__header d-flex align-items-center gap-3">
                        <img src="./assets/img/icons/blade.png" alt="blade">
                        <h3>Профессионализм мастеров</h3>
                    </div>
                    <p class="internal__description ps-3 mt-3">
                        Наши барберы обладают мастерством и большим опытом, что гарантирует качественный
                        сервис и безупречный результат для каждого клиента.
                    </p>
                </div>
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

<!-- Контакты -->
<section class="section__contacts" id="contacts">
    <div class="container-fluid">
        <div class="container">
            <div class="row contacts__header wow fadeInDown">
                <h2>Контакты</h2>
            </div>
            <div class="row contacts__map mt-5 wow fadeInDown">
                <script type="text/javascript" charset="utf-8" async
                    src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A8e37f7dd5d51a909ab7fb50973acbf91fb7c73f72ed006c95dec174e4a590719&amp;width=100%25&amp;height=300&amp;lang=ru_RU&amp;scroll=true"></script>
            </div>
            <div
                class="row contacts__info gap-3 justify-content-center justify-content-lg-between flex-column flex-lg-row gap-lg-0 mt-5">
                <div class="col-12 col-lg-3 d-flex justify-content-center gap-3 wow fadeInLeft">
                    <div class="contact__info d-flex flex-column align-items-center">
                        <div class="contact__title d-flex align-items-center gap-3"><i
                                class="fa-solid fa-phone contact__info__icon"></i>
                            <p>Позвоните нам:</p>
                        </div>
                        <a class="contact__body" href="tel:+79081149616">+7-908-114-96-16</a>
                    </div>
                </div>
                <div class="col-12 col-lg-3 d-flex justify-content-center gap-3 wow fadeInLeft">
                    <div class="contact__info d-flex flex-column align-items-center">
                        <div class="contact__title d-flex align-items-center gap-3"><i
                                class="fa-solid fa-envelope contact__info__icon"></i>
                            <p>Напишите нам:</p>
                        </div>
                        <a class="contact__body" href="mailto:job@sharpman.ru">example@sharpman.ru</a>
                    </div>
                </div>
                <div class="col-12 col-lg-3 d-flex justify-content-center gap-3 wow fadeInLeft">
                    <div class="contact__info d-flex flex-column align-items-center">
                        <div class="contact__title d-flex align-items-center gap-3"><i
                                class="fa-solid fa-clock contact__info__icon"></i>
                            <p>График работы:</p>
                        </div>
                        <p class="contact__body">10:00 - 20:00 | Без выходных</p>
                    </div>
                </div>
                <div class="col-12 col-lg-3 d-flex justify-content-center gap-3 wow fadeInLeft">
                    <div class="contact__info d-flex flex-column align-items-center">
                        <div class="contact__title d-flex align-items-center gap-3"><i
                                class="fa-solid fa-location-dot contact__info__icon"></i>
                            <p>Находимся здесь:</p>
                        </div>
                        <a class="contact__body"
                            href="https://yandex.ru/maps/?um=constructor%3A8e37f7dd5d51a909ab7fb50973acbf91fb7c73f72ed006c95dec174e4a590719&source=constructorLink">ул.
                            Карла Либкнехта, 3/12к1</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include ("./vendor/components/footer.php");
?>
<!-- Splide.js -->
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
<!-- Скрипты -->
<script src="./assets/scripts/sliders.js"></script>
<script src="./assets/scripts/script-index.js"></script>
<script src="./assets/scripts/smooth-scroll.js"></script>

</html>