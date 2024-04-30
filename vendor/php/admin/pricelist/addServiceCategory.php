<?php
include "../../../components/core.php";
if (!empty($_POST['service__category__name'])) {
    $checkServiceCategory = $link->query("SELECT `services_category_name` FROM `services_categories` WHERE `services_category_name` = '{$_POST['service__category__name']}'");
    if ($checkServiceCategory->num_rows == 0) {
        $addServiceCategory = $link->query("INSERT INTO `services_categories` (`services_category_name`) VALUES ('{$_POST['service__category__name']}')");
        header('Location:' . $_SERVER['HTTP_REFERER']);
    } else {
        $error = 'Услуга с таким именем уже существует';
    }
}
?>