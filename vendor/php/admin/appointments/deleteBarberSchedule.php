<?php
include "../../../components/core.php";
$id = $_GET['id'];
$link->query("DELETE FROM `appointments_schedule` WHERE `id` = '$id'");
header('Location: ../../../../admin-panel.php');
?>