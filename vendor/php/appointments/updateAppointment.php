<?php
include "../../components/core.php";

if (isset($_POST['appointment_id'])) {
    $id = $_POST['appointment_id'];
    $appointment = $link->query("UPDATE `appointments` SET `user_id` = '{$_SESSION['user']['id']}',`service_id` = '{$_POST['appointment_services']}', `status` = '1', `barber_id` = '{$_POST['appointment_barbers']}' WHERE `id` = '$id'");
}
header("location: ../../../profile.php#appointments");
?>