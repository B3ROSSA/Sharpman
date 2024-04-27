<?php
include "../../components/core.php";
require_once ('../phpMailer/Exception.php');
require_once ('../phpMailer/PHPMailer.php');
require_once ('../phpMailer/SMTP.php');
$email = $_POST['email'];
$checkEmail = $link->query("SELECT * FROM `newsletter` WHERE `email` = '$email'");
if ($checkEmail -> num_rows > 0) {
    $error = "Вы уже подписаны на рассылку!";
    echo json_encode($error);
} else {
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
    $mail->Subject = 'Подписка на рассылку от бабершопа The Sharpman';
    $mail->Body = file_get_contents('newsletter.html');
    $mail->CharSet = 'UTF-8';
    $mail->AddAddress("{$_POST['email']}");
    $mail->SMTPDebug = 0;
    if ($mail->send()) {
        $link->query("INSERT INTO `newsletter`(`email`) VALUES ('{$email}')");
        echo json_encode($email);
    }
}
?>