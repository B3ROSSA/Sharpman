<?php
include "../../../components/core.php";
$id = $_GET['id'];
$deleteImg = $link->query("SELECT `barber_img` FROM `barbers` WHERE `id` = '$id'");
$deleteResult = mysqli_fetch_assoc($deleteImg);
$deleteLink = "../../../../assets/img/barbers/{$deleteResult['barber_img']}";
unlink($deleteLink);
$deleteBarber = $link->query("DELETE FROM `barbers` WHERE `id` = '$id'");
header('Location: ../../../../admin-panel.php#barbers_block');
?>