<?php
include ("./vendor/components/header.php");
?>

<section class="section__barbers">
    <div class="lamps">
        <div class="lamp__1">
            <img class="lamp__long" src="./assets/img/sections/lamp__long.svg" alt="lamp">
        </div>
        <div class="lamp__2">
            <img class="lamp__long" src="./assets/img/sections/lamp__long.svg" alt="lamp">
        </div>
    </div>
    <div class="container">
        <div class="row wow fadeInDown">
            <div class="section__title__block">
                <h2 class="section__title">Наши барберы</h2>
            </div>
        </div>
        <!-- Хлебные крошки -->
        <div class="row mt-3 wow fadeInDown">
            <div class="col-12">
                <nav style="--bs-breadcrumb-divider: '|';" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="./index.php">Главная</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Наши барберы</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Барберы -->
        <div class="row barbers">

            <div class="col-12 d-flex flex-column align-items-center flex-md-row gap-md-3 mt-3 wow fadeInLeft">
                <div class="barber__img">
                    <img src="./assets/img/barbers/b1.jpg" alt="barber">
                </div>
                <div class="barber__body mt-3">
                    <div class="text-center text-md-start barber__name">
                        <h3>Иван Злобин</h3>
                    </div>
                    <div class=" text-center text-md-start barber__description">
                        <p>
                            Опытный барбер с 10 летним стажем, специализируется на классических мужских стрижках и
                            бритье бритвой. Внимателен к деталям и всегда стремится к идеальному результату.
                        </p>
                    </div>
                    <div class="d-flex justify-content-center justify-content-md-end barber__button">
                        <a href="#" class="button__link">Записаться</a>
                    </div>
                </div>
            </div>

            <hr class="hr__dividing wow fadeInLeft">

            <div class="col-12 d-flex flex-column align-items-center flex-md-row gap-md-3 mt-3 wow fadeInLeft">
                <div class="barber__img">
                    <img src="./assets/img/barbers/b2.jpg" alt="barber">
                </div>
                <div class="barber__body mt-3">
                    <div class="text-center text-md-start barber__name">
                        <h3>Даниил Калинин</h3>
                    </div>
                    <div class=" text-center text-md-start barber__description">
                        <p>
                            Творческий барбер с уникальным стилем и видением моды. Владеет техникой стрижки под
                            настроение и всегда готов предложить Вам нестандартные решения.
                        </p>
                    </div>
                    <div class="d-flex justify-content-center justify-content-md-end barber__button">
                        <a href="#" class="button__link">Записаться</a>
                    </div>
                </div>
            </div>

            <hr class="hr__dividing wow fadeInLeft">

            <div class="col-12 d-flex flex-column align-items-center flex-md-row gap-md-3 mt-3 wow fadeInLeft">
                <div class="barber__img">
                    <img src="./assets/img/barbers/b3.jpg" alt="barber">
                </div>
                <div class="barber__body mt-3">
                    <div class="text-center text-md-start barber__name">
                        <h3>Дмитрий Соколов</h3>
                    </div>
                    <div class=" text-center text-md-start barber__description">
                        <p>
                            Мастер бородатого и усатого стиля, обладает умением создавать индивидуальные образы для
                            каждого клиента. Отличается высокой точностью и профессионализмом.
                        </p>
                    </div>
                    <div class="d-flex justify-content-center justify-content-md-end barber__button">
                        <a href="#" class="button__link">Записаться</a>
                    </div>
                </div>
            </div>

            <hr class="hr__dividing wow fadeInLeft">

        </div>
    </div>
</section>

<?php
include ("./vendor/components/footer.php");
?>

<script>
    jQuery(document).ready(function () {
        $("#barbers").toggleClass('active');
    })
</script>

</html>