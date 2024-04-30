<?php
include "../../../components/core.php";
if ($_FILES['barber_img']['name'] == "" && !empty($_POST['barber_name']) && !empty($_POST['barber_description'])) {
    $barberName = $_POST['barber_name'];
    $barberDesc = $_POST['barber_description'];
    $updateWithoutImg = $link->query("UPDATE `barbers` SET `barber_name` = '$barberName', `barber_description` = '$barberDesc' WHERE `id` = '{$_POST['barber_id']}'");
    header('Location: ../../../../admin-panel.php#barbers_block');
} elseif ($_FILES['barber_img']['name'] != "" && !empty($_POST['barber_name']) && !empty($_POST['barber_description'])) {
    $barberName = $_POST['barber_name'];
    $barberDesc = $_POST['barber_description'];
    $barberImg = $_FILES['barber_img'];
    if ("image" == substr($barberImg['type'], 0, 5)) {
        //Удаление картинки
        $deleteBarberImg = $link->query("SELECT `barber_img` FROM `barbers` WHERE `id` = '{$_POST['barber_id']}'");
        $deleteResult = mysqli_fetch_assoc($deleteBarberImg);
        $deleteLink = "../../../../assets/img/barbers/{$deleteResult['barber_img']}";
        unlink($deleteLink);
        //Добавление новой
        $barberImgName = uniqid() . "." . substr($barberImg['type'], 6);
        move_uploaded_file($barberImg['tmp_name'], "../../../../assets/img/barbers/" . $barberImgName);
        $updateBarber = $link->query("UPDATE `barbers` SET `barber_img` = '$barberImgName', `barber_name` = '$barberName', `barber_description` = '$barberDesc' WHERE `id` = '{$_POST['barber_id']}'");
        header('Location: ../../../../admin-panel.php#barbers_block');
    }

} else {
    header('Location: ../../../../admin-panel.php#barbers_block');
}
?>