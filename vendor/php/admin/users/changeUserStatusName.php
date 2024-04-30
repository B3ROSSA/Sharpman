<?php
include "../../../components/core.php";
if (!empty($_POST['user__change__status__name'])) {
    $changeUserStatusName = $link->query("UPDATE `user_statuses` SET `user__status__name` = '{$_POST['user__change__status__name']}' WHERE `id` = '{$_POST['user_status_id']}'");
    header('Location: ../../../../admin-panel.php#user_statuses');
} else {
    header('Location: ../../../../admin-panel.php#user_statuses');
}
?>