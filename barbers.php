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
            <?php
            $barbers = $link->query("SELECT * FROM `barbers`");
            foreach ($barbers as $key => $value):
                ?>
                <div class="col-12 d-flex flex-column align-items-center flex-md-row gap-md-3 mt-3 wow fadeInLeft">
                    <div class="barber__img">
                        <img src="./assets/img/barbers/<?= $value['barber_img'] ?>" alt="barber">
                    </div>
                    <div class="barber__body mt-3">
                        <div class="text-center text-md-start barber__name">
                            <h3><?= $value['barber_name'] ?></h3>
                        </div>
                        <div class=" text-center text-md-start barber__description">
                            <p>
                                <?= $value['barber_description'] ?>
                            </p>
                        </div>
                        <div class="d-flex justify-content-center justify-content-md-end barber__button">
                            <?php
                            if (isset($_SESSION['user'])):
                                ?>
                                <a href="#" class="button__link createAppointment">Записаться</a>
                            <?php else: ?>
                                <a href="./account.php" class="button__link">Записаться</a>
                            <?php endif; ?>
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
        $("#barbers").toggleClass('active');
    })
</script>

</html>