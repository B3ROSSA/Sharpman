<?php
include "../../../components/core.php";
$id = $_GET['id'];
$link->query("DELETE FROM `services` WHERE `id` = '$id'");
header('Location: ../../../../admin-panel.php#pricelist');
?>