<?php
include "../../../components/core.php";
$id = $_GET['id'];
$deleteImg = $link->query("SELECT `stock_img` FROM `stocks` WHERE `id` = '$id'");
$deleteResult = mysqli_fetch_assoc($deleteImg);
$deleteLink = "../../../../assets/img/stocks/{$deleteResult['stock_img']}";
unlink($deleteLink);
$deleteStock = $link->query("DELETE FROM `stocks` WHERE `id` = '$id'");
header('Location: ../../../../admin-panel.php#stocks_block');
?>