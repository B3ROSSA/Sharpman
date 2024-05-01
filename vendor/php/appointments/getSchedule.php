<?php
include "../../components/core.php";
$_POST = (array) json_decode(file_get_contents('php://input'));
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $date = date("Y-m-d");
    $schedule = $link->query("SELECT `appointments_dates`.*, DATE_FORMAT(`date`, '%d-%m-%y') AS `appointment_date`, `appointments_schedule`.* FROM `appointments_schedule` 
            LEFT JOIN `appointments_dates` ON `appointments_schedule`.`date_id` = `appointments_dates`.`id`
            WHERE `appointments_schedule`.`barber_id` = '{$id}' AND `appointments_dates`.`date` > '{$date}'");

    if ($schedule) {
        $data = [];
        foreach ($schedule as $key => $value) {
            array_push($data, $value);
        }

        echo json_encode([
            'status' => true,
            'schedules' => $data,
        ]);
        exit;
    }
}
echo json_encode([
    'status' => false,
]);
?>