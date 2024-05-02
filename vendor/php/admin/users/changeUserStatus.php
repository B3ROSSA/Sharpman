<?php
include "../../../components/core.php";
if (!empty($_POST['user__status'])) {
    if ($_POST['user__status'] == 2) {
        $changeUserStatus = $link->query("UPDATE `users` SET `user_status` = '{$_POST['user__status']}' WHERE `id` = '{$_POST['user__id']}'");
        $addAppoinmentBarber = $link->query("INSERT INTO `appointments_barbers` (`user_id`, `full_name`) VALUES ('{$_POST['user__id']}', '{$_POST['user__full__name']}')");
        header('Location: ../../../../admin-panel.php#users');
    } else {
        $checkUserBarber = $link->query("SELECT * FROM `appointments_barbers` WHERE `user_id` = '{$_POST['user__id']}'");
        if ($checkUserBarber->num_rows > 0) {
            $deleteUserBarber = $link->query("DELETE FROM `appointments_barbers` WHERE `user_id` = '{$_POST['user__id']}'");
        }
        $changeUserStatus = $link->query("UPDATE `users` SET `user_status` = '{$_POST['user__status']}' WHERE `id` = '{$_POST['user__id']}'");
        header('Location: ../../../../admin-panel.php#users');
    }
} else {
    header('Location: ../../../../admin-panel.php#users');
}
?>