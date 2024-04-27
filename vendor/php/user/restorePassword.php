<?php
include "../../components/core.php";
if($_POST['rp__user__newPass__repeat'] != $_POST['rp__user__newPass']){
    $error = "Пароли не совпадают!";
    echo json_encode($error);
}
else{
    $password = md5($_POST['rp__user__newPass']);
    $link->query("UPDATE `users` SET `password` = '$password' WHERE `email` = '{$_SESSION['restore_user_email']}'");
    unset($_SESSION['restore_user_email']);
    $success = "Успешно! Авторизуйтесь!";
    echo json_encode($success);
}
?>