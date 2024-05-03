<?php
include "../../../components/core.php";
if (!empty($_POST['all_barbers'] && !empty($_POST['all_dates']))) {
    $checkBarberSchedule = $link->query("SELECT * FROM `appointments_schedule` WHERE `barber_id` = '{$_POST['all_barbers']}' AND `date_id` = '{$_POST['all_dates']}'");
    if ($checkBarberSchedule->num_rows == 0) {
        $link->query("INSERT INTO `appointments_schedule` (`barber_id`, `date_id`) VALUES ('{$_POST['all_barbers']}', '{$_POST['all_dates']}')");
        $barberSchedule = $link->query("SELECT * FROM `appointments_schedule` WHERE `barber_id` = '{$_POST['all_barbers']}' AND `date_id` = '{$_POST['all_dates']}'");
        $schedule = mysqli_fetch_assoc($barberSchedule);
        for ($i = 10; $i < 20; $i++) {
            $link->query("INSERT INTO `appointments` (`schedule_id`, `time`) VALUES ('{$schedule['id']}', '$i:00:00')");
        }
        header('Location: ../../../../admin-panel.php');
    } else {
        header('Location: ../../../../admin-panel.php');
    }
} else {
    header('Location: ../../../../admin-panel.php');
}
?>