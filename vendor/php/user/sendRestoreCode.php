<?php
include "../../components/core.php";
require_once ('../phpMailer/Exception.php');
require_once ('../phpMailer/PHPMailer.php');
require_once ('../phpMailer/SMTP.php');
$email = $_POST['rp__user__email'];
$checkEmail = $link->query("SELECT * FROM `users` WHERE `email` = '$email'");
if ($checkEmail->num_rows == 0) {
    $error = "Некорректный E-Mail!";
    echo json_encode($error);
} else {
    $_SESSION['restore_code'] = rand(1111, 9999);
    $_SESSION['restore_user_email'] = $email;
    $mail = new PHPMailer\PHPMailer\PHPMailer();
    $mail->isSMTP();
    $mail->Host = 'ssl://smtp.mail.ru';
    $mail->SMTPAuth = true;
    $mail->Username = 'thesharpman@mail.ru';
    $mail->Password = 'iiyZ7kgg2D9biSgjWkEa';
    $mail->SMTPSecure = 'ssl';
    $mail->Port = '465';
    $mail->isHTML();
    $mail->SMTPOptions = ['ssl' => ['verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true,]];
    $mail->From = 'thesharpman@mail.ru';
    $mail->FromName = 'The Sharpman - Барбершоп';
    $mail->Subject = 'Восстановление пароля от личного кабинета';
    $mail->Body = '<b>' . $_SESSION['restore_code'] . '</b> - код для восстановления пароля от личного кабинета!';
    $mail->CharSet = 'UTF-8';
    $mail->AddAddress("{$_POST['rp__user__email']}");
    $mail->SMTPDebug = 0;
    if ($mail->send()) {
        $success = 'Код успешно отправлен!';
        echo json_encode($success);
    }
}
?>