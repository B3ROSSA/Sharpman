<?php
include "../../components/core.php";
if (!empty($_POST['user__change__old__pass']) && !empty($_POST['user__change__new__pass'])) {
    $oldPassword = md5($_POST['user__change__old__pass']);
    $newPassword = md5($_POST['user__change__new__pass']);
    if ($oldPassword != $newPassword) {
        $checkOldPassword = $link->query("SELECT `password` FROM `users` WHERE `id` = '{$_SESSION['user']['id']}' AND `password` = '$oldPassword'");
        if($checkOldPassword -> num_rows > 0){
            $link->query("UPDATE `users` SET `password` = '$newPassword' WHERE `id` = '{$_SESSION['user']['id']}'");
            unset($_SESSION['user']);
            $success = "Успешно! Авторизуйтесь!";
            echo json_encode($success);
        }else{
            $error = "Неправильный старый пароль!";
            echo json_encode($error);
        }
    } else {
        $error = "Пароли совпадают!";
        echo json_encode($error);
    }
} else {
    $error = "Заполните поля!";
    echo json_encode($error);
}
?>