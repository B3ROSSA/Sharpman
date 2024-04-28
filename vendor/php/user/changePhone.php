<?php
include "../../components/core.php";
$phone = $_POST['user__new__phone'];
if (!empty($phone)) {
    $link->query("UPDATE `users` SET `phone` = '$phone' WHERE `id` = '{$_SESSION['user']['id']}'");
    $success = "Успешно!";
    echo json_encode($success);
} else {
    $error = "Заполните поле!";
    echo json_encode($error);
}
?>