<?php
include "../../components/core.php";
// Получение данных с формы
$email = $_POST['user__email'];
$password = md5($_POST['user__password']);

// Проверка на существование аккаунта
$checkUser = $link->query("SELECT * FROM `users` WHERE `email` = '$email' AND `password` = '$password'");
if ($checkUser->num_rows == 1) {
    $user = $checkUser->fetch_assoc();
    $_SESSION['user'] = [
        'id' => $user['id'],
        'isAdmin' => $user['isAdmin'],
        'surname' => $user['surname'],
        'name' => $user['name'],
        'patronymic' => $user['name'],
        'email' => $user['email'],
        'phone' => $user['phone'],
    ];
    $success = "Авторизация прошла успешно!";
    echo json_encode($success);
} else {
    $error = "Неправильный логин или пароль!";
    echo json_encode($error);
}
?>