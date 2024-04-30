<?php
include "../../../components/core.php";
if (!empty($_POST['stock_title']) && !empty($_POST['stock_description']) && !empty($_FILES['stock_img'])) {
    $stockName = $_POST['stock_title'];
    $stockDesc = $_POST['stock_description'];
    $stockImg = $_FILES['stock_img'];
    if ("image" == substr($stockImg['type'], 0, 5)) {
        $stockImgName = uniqid() . "." . substr($stockImg['type'], 6);
        move_uploaded_file($stockImg['tmp_name'], "../../../../assets/img/stocks/" . $stockImgName);
        $addNewStock = $link->query("INSERT INTO `stocks` (`stock_title`, `stock_description`, `stock_img`) VALUES ('$stockName', '$stockDesc', '$stockImgName')");
        header('Location: ../../../../admin-panel.php#stocks_block');
    }
} else {
    header('Location: ../../../../admin-panel.php#stocks_block');
}
?>