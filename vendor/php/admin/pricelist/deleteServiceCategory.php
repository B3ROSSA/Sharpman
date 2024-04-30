<?php
include "../../../components/core.php";
$id = $_GET['id'];
$link->query("DELETE FROM `services_categories` WHERE `id` = '$id'");
header('Location: ../../../../admin-panel.php#services_categories_block');
?>