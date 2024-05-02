<?php
include "../../../components/core.php";
// Получение текущей даты
$currentDate = date("Y-m-d");

$link->query("DELETE FROM `appointments_dates` WHERE `date` < '$currentDate'");

// Добавление записей на месяц
for ($i = 0; $i < 30; $i++) {
    $dateToAdd = date('Y-m-d', strtotime($currentDate . ' + ' . $i . ' days'));
    // Проверка на существование даты в базе
    $checkDate = "SELECT * FROM `appointments_dates` WHERE `date` = '$dateToAdd'";
    $result = $link->query($checkDate);
    if ($result->num_rows == 0) {  // Если дата отсутствует, добавляем запись
        $link->query("INSERT INTO `appointments_dates` (`date`) VALUES ('$dateToAdd')");
    }
}
header('Location: ../../../../admin-panel.php');
?>