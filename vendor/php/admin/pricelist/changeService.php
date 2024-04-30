<?php
include "../../../components/core.php";
if (empty($_POST['service__category']) && !empty($_POST['service__name']) && !empty($_POST['service__price'])) {
    $changeService = $link->query("UPDATE `services` SET `service_name` = '{$_POST['service__name']}', `service_price` = '{$_POST['service__price']}' WHERE `id` = '{$_POST['service__id']}'");
    header('Location: ../../../../admin-panel.php#pricelist');
} elseif (!empty($_POST['service__category']) && !empty($_POST['service__name']) && !empty($_POST['service__price'])) {
    $changeService = $link->query("UPDATE `services` SET `service_category` = '{$_POST['service__category']}', `service_name` = '{$_POST['service__name']}', `service_price` = '{$_POST['service__price']}' WHERE `id` = '{$_POST['service__id']}'");
    header('Location: ../../../../admin-panel.php#pricelist');
}
?>