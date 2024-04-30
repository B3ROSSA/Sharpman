<?php
include "../../../components/core.php";
if ($_FILES['stock_img']['name'] == "" && !empty($_POST['stock_title']) && !empty($_POST['stock_description'])) {
    $stockName = $_POST['stock_title'];
    $stockDesc = $_POST['stock_description'];
    $updateWithoutImg = $link->query("UPDATE `stocks` SET `stock_title` = '$stockName', `stock_description` = '$stockDesc' WHERE `id` = '{$_POST['stock_id']}'");
    header('Location: ../../../../admin-panel.php#stocks_block');
} elseif ($_FILES['stock_img']['name'] != "" && !empty($_POST['stock_title']) && !empty($_POST['stock_description'])) {
    $stockName = $_POST['stock_title'];
    $stockDesc = $_POST['stock_description'];
    $stockImg = $_FILES['stock_img'];
    if ("image" == substr($stockImg['type'], 0, 5)) {
        //Удаление картинки
        $deleteStockImg = $link->query("SELECT `stock_img` FROM `stocks` WHERE `id` = '{$_POST['stock_id']}'");
        $deleteResult = mysqli_fetch_assoc($deleteStockImg);
        $deleteLink = "../../../../assets/img/stocks/{$deleteResult['stock_img']}";
        unlink($deleteLink);
        //Добавление новой
        $stockImgName = uniqid() . "." . substr($stockImg['type'], 6);
        move_uploaded_file($stockImg['tmp_name'], "../../../../assets/img/stocks/" . $stockImgName);
        $updateStock = $link->query("UPDATE `stocks` SET `stock_img` = '$stockImgName', `stock_title` = '$stockName', `stock_description` = '$stockDesc' WHERE `id` = '{$_POST['stock_id']}'");
        header('Location: ../../../../admin-panel.php#stocks_block');
    }

} else {
    header('Location: ../../../../admin-panel.php#stocks_block');
}
?>