<?php
include ("./vendor/components/header.php");
if (!isset($_SESSION['user'])) {
    header('location: index.php');
}
?>

<section class="d-flex align-items-center section__auth">
    <div class="container">
        <!-- Ошибки -->
        <div class="row" id="form__errors" style="display:none;">
            <div class="col-12 d-flex justify-content-center ms-auto me-auto">
                <div></div>
            </div>
        </div>
    </div>
</section>

<?php
include ("./vendor/components/footer.php");
?>
<script src="./assets/scripts/script-account.js"></script>
<script src="./vendor/ajax/userReg.js"></script>
<script>
    jQuery(document).ready(function () {
        $("#account").toggleClass('active');
    })
</script>

</html>

<!-- 
INSERT INTO `services`(`service_name`, `service_category`, `service_price`) VALUES ('Друг + Друг', '3', '2000');
INSERT INTO `services`(`service_name`, `service_category`, `service_price`) VALUES ('Папа + Сын', '3', '1700');
INSERT INTO `services`(`service_name`, `service_category`, `service_price`) VALUES ('Стрижка + Оформление бороды', '3', '1700');
INSERT INTO `services`(`service_name`, `service_category`, `service_price`) VALUES ('Стрижка + королевское бритьё', '3', '1800');
-->