<?php
include "../../../components/core.php";
if (!empty($_POST['user__status'])) {
    $changeUserStatus = $link->query("UPDATE `users` SET `user_status` = '{$_POST['user__status']}' WHERE `id` = '{$_POST['user__id']}'");
    header('Location: ../../../../admin-panel.php#users');
} else {
    header('Location: ../../../../admin-panel.php#users');
}
?>