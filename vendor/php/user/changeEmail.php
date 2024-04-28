<?php
include "../../components/core.php";
$email = $_POST['user__new__email'];
if(!empty($email)){
    $link->query("UPDATE `users` SET `email` = '$email' WHERE `id` = '{$_SESSION['user']['id']}'");
    unset($_SESSION['user']);
    $success = "Успешно! Авторизуйтесь!";
    echo json_encode($success);
}else{
    $error = "Заполните поле!";
    echo json_encode($error);
}
?>