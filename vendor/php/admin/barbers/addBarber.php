<?php
include "../../../components/core.php";
if (!empty($_POST['barber_name']) && !empty($_POST['barber_description']) && !empty($_FILES['barber_img'])) {
    $barberName = $_POST['barber_name'];
    $barberDesc = $_POST['barber_description'];
    $barberImg = $_FILES['barber_img'];
    if ("image" == substr($barberImg['type'], 0, 5)) {
        $barberImgName = uniqid() . "." . substr($barberImg['type'], 6);
        move_uploaded_file($barberImg['tmp_name'], "../../../../assets/img/barbers/" . $barberImgName);
        $addNewBarber = $link->query("INSERT INTO `barbers` (`barber_name`, `barber_description`, `barber_img`) VALUES ('$barberName', '$barberDesc', '$barberImgName')");
        header('Location: ../../../../admin-panel.php#barbers_block');
    }
} else {
    header('Location: ../../../../admin-panel.php#barbers_block');
}
?>