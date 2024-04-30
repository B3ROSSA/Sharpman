<?php
include "../../../components/core.php";
if (!empty($_POST['service__category']) && !empty($_POST['service__name']) && !empty($_POST['service__price'])) {
    $checkService = $link->query("SELECT `service_name` FROM `services` WHERE `service_name` = '{$_POST['service__name']}'");
    if ($checkService->num_rows == 0) {
        $addService = $link->query("INSERT INTO `services` (`service_name`, `service_category`, `service_price`) 
            VALUES ('{$_POST['service__name']}', '{$_POST['service__category']}', '{$_POST['service__price']}')");
        header('Location: ../../../../admin-panel.php#pricelist');
    } else {
        $error = 'Услуга с таким именем уже существует';
    }
}
?>