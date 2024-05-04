</main>

<!-- Подвал -->
<footer>
    <div class="container-fluid">
        <div class="container">
            <div class="row footer__header justify-content-center wow fadeInDown">
                <img src="./assets/img/logos/logo__hero.svg" alt="logo">
            </div>
            <div class="row mt-5">
                <!-- Меню навигации -->
                <div class="col-sm-12 col-lg-4 d-none d-lg-block footer__navigation wow fadeInLeft">
                    <h2 class="text-start">Меню навигации</h2>
                    <ul class="footer__nav d-flex flex-column gap-1">
                        <li class="footer__nav__item">
                            <a href="./index.php" class="nav-link">Главная</a>
                        </li>
                        <li class="footer__nav__item">
                            <a href="./index.php#pricelist" class="nav-link">Прайс-лист</a>
                        </li>
                        <li class="footer__nav__item">
                            <a href="./stocks.php" class="nav-link">Акции</a>
                        </li>
                        <li class="footer__nav__item">
                            <a href="./barbers.php" class="nav-link">Наши барберы</a>
                        </li>
                        <li class="footer__nav__item">
                            <a href="./index.php#contacts" class="nav-link">Контакты</a>
                        </li>
                    </ul>
                </div>

                <!-- Форма рассылки -->
                <div class="col-sm-12 col-lg-4 footer__mailing wow fadeInLeft">
                    <form class="form__mailing" id="form__mailing">
                        <h2 class="text-center">Подпишитесь на рассылку</h2>
                        <div class="mb-3">
                            <input type="email" class="form-control" id="email" aria-describedby="emailHelp"
                                placeholder="Email" autocomplete="true" name="email">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="personalDataAgree">
                            <label class="form-check-label" for="personalDataAgree">Я согласен(на) на обработку
                                персональных данных.</label>
                        </div>
                        <div id="errorMessage" class="errorMessage col-sm-12 d-flex mb-3 gap-2 align-items-center">
                        </div>
                        <button type="submit" class="btn__form" id="subNewsLetter" disabled>Подписаться</button>
                    </form>
                </div>

                <!-- Связь с нами -->
                <div class="col-sm-12 col-lg-4 mt-5 mt-lg-0 footer__social__links wow fadeInLeft">
                    <div>
                        <h2 class="text-center text-lg-end">Свяжитесь с нами</h2>
                        <!-- Контакты -->
                        <div
                            class="footer__contacts d-flex gap-3 flex-column align-items-center gap-lg-2 align-items-lg-end mb-3">
                            <div class="d-flex align-items-center gap-2 footer__contact">
                                <i class="fa-solid fa-phone footer__contact__info__icon" aria-hidden="true"></i>
                                <a class="nav-link footer__contact__link" href="tel:+79081149616">+7-908-114-96-16</a>
                            </div>
                            <div class="d-flex align-items-center gap-2 footer__contact">
                                <i class="fa-solid fa-location-dot footer__contact__info__icon" aria-hidden="true"></i>
                                <a class="nav-link footer__contact__link" href="https://clck.ru/3ASP7q">ул.
                                    Карла Либкнехта, 3/12к1</a>
                            </div>
                            <div class="d-flex align-items-center gap-2 footer__contact">
                                <i class="fa-solid fa-envelope footer__contact__info__icon" aria-hidden="true"></i>
                                <a class="nav-link footer__contact__link"
                                    href="mailto:thesharpman@mail.ru">thesharpman@mail.ru</a>
                            </div>
                        </div>
                        <!-- Мы в соц. сетях -->
                        <div class="social__links d-flex justify-content-center gap-3 justify-content-lg-end">
                            <a href="#"><i class="fa-brands fa-pinterest"></i></a>
                            <a href="#"><i class="fa-brands fa-vk"></i></a>
                            <a href="#"><i class="fa-brands fa-telegram"></i></a>
                            <a href="#"><i class="fa-brands fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-5 wow fadeInDown">
                <div class="col text-center copyright">© 2024 Барбершоп The Sharpman</div>
            </div>
        </div>
    </div>
</footer>


<!-- Успешная подписка на рассылку -->
<div class="modal fade modal__success__newsletter" id="staticBackdrop" data-bs-backdrop="static"
    data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center gap-3" id="staticBackdropLabel">Успешно!</h5>
                <i class="fa-solid fa-xmark" data-bs-dismiss="modal" aria-label="Close"></i>
            </div>
            <div class="modal-body">
                <i class="fa-regular fa-face-smile me-2" style="color: #00ff00;"></i> Проверьте свою почту <span
                    id="modal__user__email" class="accent"></span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn modal__btn" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>


</body>
<!-- Jquery 3.7.1 -->
<script src="./assets/scripts/jquery-3.7.1.min.js"></script>
<!-- FontAwesome - Иконки -->
<script src="https://kit.fontawesome.com/2b9ec3f5f6.js" crossorigin="anonymous"></script>
<!-- Bootstrap 5.0.1 -->
<script src="./assets/scripts/bootstrap.min.js"></script>
<!-- WOW.js -->
<script src="./assets/scripts/wow.min.js"></script>
<!-- Маски ввода -->
<script src="./assets/scripts/maskedinput.js"></script>
<!-- Скрипты -->
<script src="./assets/scripts/script.js"></script>
<script src="./vendor/ajax/newsletter.js"></script>