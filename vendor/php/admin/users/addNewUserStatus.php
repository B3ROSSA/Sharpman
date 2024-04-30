<?php
include "../../../components/core.php";
if (!empty($_POST['new__user__status'])) {
    $addNewUserStatus = $link->query("INSERT INTO `user_statuses` (`user__status__name`) VALUES ('{$_POST['new__user__status']}')");
    header('Location: ../../../../admin-panel.php#user_statuses');
} else {
    header('Location: ../../../../admin-panel.php#user_statuses');
}
?>