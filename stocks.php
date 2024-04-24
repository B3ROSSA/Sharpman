<?php
include ("./vendor/components/header.php");
?>

<section class="section__stocks">
    <div class="container">
        <div class="row">
            <div class="section__title__block">
                <h2 class="section__title">Актуальные акции</h2>
            </div>
        </div>
        <!-- Хлебные крошки -->
        <div class="row mt-3">
            <div class="col-12">
                <nav style="--bs-breadcrumb-divider: '|';" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="./index.php">Главная</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Акции</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Акции -->
        <div class="row">
            <div class="col-12 d-flex flex-column align-items-center mt-3 stock">
                <div class="stock__img">
                    <img src="./assets/img/stocks/sertificate.png" alt="sertificate">
                </div>
                <div class="stock__body mt-3">
                    <div class="text-center stock__title">
                        <h3>Подарочный сертификат</h3>
                    </div>
                    <div class=" text-center stock__description">
                        <p>
                            Бессрочные подарочные сертификаты, номинал которых можно потратить на услуги. Сертификаты
                            можно приобрести у менеджера в нашем барбершопе. Важно: скидки и акции не суммируются, при
                            оплате сертификатом скидки не действуют.
                        </p>
                    </div>
                </div>
            </div>
            <hr class="hr__dividing">
        </div>
    </div>
</section>

<?php
include ("./vendor/components/footer.php");
?>

</html>