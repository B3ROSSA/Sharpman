<?php
include "../../components/core.php";
$userCode = $_POST['rp__user__code'];
if ($userCode == $_SESSION['restore_code']) {
    $success = "Успешно! Введите новый пароль!";
    echo json_encode($success);
    unset($_SESSION['restore_code']);
} else {
    $error = "Неправильный код! Попробуйте ещё раз!";
    echo json_encode($error);
}
?>