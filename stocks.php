<?php
include ("./vendor/components/header.php");
?>

<section class="section__stocks">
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
                <h2 class="section__title">Актуальные акции</h2>
            </div>
        </div>
        <!-- Хлебные крошки -->
        <div class="row mt-3 wow fadeInDown">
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
        <div class="row stocks">
            <?php
            $stocks = $link->query("SELECT * FROM `stocks`");
            foreach ($stocks as $key => $value): ?>
                <div class="col-12 d-flex flex-column align-items-center flex-md-row gap-md-3 mt-3 stock wow fadeInLeft">
                    <div class="stock__img">
                        <img src="./assets/img/stocks/<?= $value['stock_img'] ?>" alt="stock">
                    </div>
                    <div class="stock__body mt-3">
                        <div class="text-center text-md-start stock__title">
                            <h3><?= $value['stock_title'] ?></h3>
                        </div>
                        <div class=" text-center text-md-start stock__description">
                            <p>
                                <?= $value['stock_description'] ?>
                            </p>
                        </div>
                    </div>
                </div>
                <hr class="hr__dividing wow fadeInLeft">
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
include ("./vendor/components/footer.php");
?>

<script>
    jQuery(document).ready(function () {
        $("#stocks").toggleClass('active');
    })
</script>

</html>