<?php
include "../../../components/core.php";

if (isset($_POST['appointment_id'])) {
    $id = $_POST['appointment_id'];
    $appointment = $link->query("UPDATE `appointments` SET `client_name` = '{$_POST['client_name']}',`client_phone` = '{$_POST['client_phone']}',`service_id` = '{$_POST['appointment_services']}', `status` = '1', `barber_id` = '{$_POST['new_appointment_barbers']}' WHERE `id` = '$id'");
}
header('Location: ../../../../admin-panel.php');
?>