<?php
include "../../components/core.php";
$userAvatar = $_FILES['newAvatar'];
$checkDefaultAvatar = $link->query("SELECT `avatar` FROM `users` WHERE `id` = '{$_SESSION['user']['id']}'");
$defaultAvatar = mysqli_fetch_assoc($checkDefaultAvatar);
if (!empty($userAvatar)) {
    if ("image" == substr($userAvatar['type'], 0, 5)) {
        if ($defaultAvatar['avatar'] != 'default.png') {
            $deleteOldAvatar = $link->query("SELECT `avatar` FROM `users` WHERE `id` = '{$_SESSION['user']['id']}'");
            $deleteResult = mysqli_fetch_assoc($deleteOldAvatar);
            $deleteLink = "../../../assets/img/avatars/{$deleteResult['avatar']}";
            unlink($deleteLink);
        }
        $avatarImgName = uniqid() . "." . substr($userAvatar['type'], 6);
        move_uploaded_file($userAvatar['tmp_name'], "../../../assets/img/avatars/" . $avatarImgName);
        $uploadNewAvatar = $link->query("UPDATE `users` SET `avatar` = '$avatarImgName' WHERE `id` = '{$_SESSION['user']['id']}'");
        $success = "Аватар успешно изменён!";
        echo json_encode($success);
    } else {
        $error = "Неверный формат!";
        echo json_encode($error);
    }
}
?>