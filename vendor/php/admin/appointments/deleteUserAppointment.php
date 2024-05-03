<?php
include "../../../components/core.php";
$id = $_GET['id'];
$link->query("UPDATE `appointments` SET `user_id` = NULL, `service_id` = NULL, `status` = '0', `barber_id` = NULL, `client_name` = NULL, `client_phone` = NULL WHERE `id` = '$id'");
header('Location: ../../../../admin-panel.php');
?>