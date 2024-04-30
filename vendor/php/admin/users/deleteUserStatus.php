<?php
include "../../../components/core.php";
$id = $_GET['id'];
$link->query("DELETE FROM `user_statuses` WHERE `id` = '$id'");
header('Location: ../../../../admin-panel.php#user_statuses');
?>