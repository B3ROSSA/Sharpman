<?php
include "../../../components/core.php";
if (!empty($_POST['service__category__name'])) {
    $changeServiceCategory = $link->query("UPDATE `services_categories` SET `services_category_name` = '{$_POST['service__category__name']}' WHERE `id` = '{$_POST['category_id']}'");
    header('Location: ../../../../admin-panel.php#services_categories_block');
}
?>