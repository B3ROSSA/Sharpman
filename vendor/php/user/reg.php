<?php
include "../../components/core.php";
// Получение данных с формы
$surname = $_POST['reg__user__surname'];
$name = $_POST['reg__user__name'];
$patronymic = $_POST['reg__user__patronymic'];
$email = $_POST['reg__user__email'];
$phone = $_POST['reg__user__phone'];
$password = md5($_POST['reg__user__password']);

// Проверка на существование аккаунта
$checkEmail = $link->query("SELECT * FROM `users` WHERE `email` = '$email'");
if ($checkEmail->num_rows > 0) {
    $error = "Данный E-Mail уже зарегистрирован!";
    echo json_encode($error);
} else {
    // Отправка данных в БД
    if (!empty($surname) && !empty($name) && !empty($patronymic) && !empty($email) && !empty($phone) && !empty($password)) {
        $link->query("INSERT INTO `users`(`surname`, `name`, `patronymic`, `email`, `phone`, `password`) 
    VALUES ('$surname','$name','$patronymic','$email','$phone','$password')");
        $success = "Вы успешно зарегистрировались!";
        echo json_encode($success);
    } elseif (!empty($surname) && !empty($name) && empty($patronymic) && !empty($email) && !empty($phone) && !empty($password)) {
        $link->query("INSERT INTO `users`(`surname`, `name`, `email`, `phone`, `password`) 
    VALUES ('$surname','$name','$email','$phone','$password')");
        $success = "Вы успешно зарегистрировались!";
        echo json_encode($success);
    }
}
?>