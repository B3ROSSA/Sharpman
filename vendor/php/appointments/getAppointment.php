<?php
include "../../components/core.php";
$_POST = (array) json_decode(file_get_contents('php://input'));
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $date = date("Y-m-d");
    $appointment = $link->query("SELECT *, DATE_FORMAT(`time`, '%H:%i') AS `appointment_time` FROM `appointments` WHERE `schedule_id` = '$id' AND `status` = '0'");

    if ($appointment) {
        $data = [];
        foreach ($appointment as $key => $value) {
            array_push($data, $value);
        }

        echo json_encode([
            'status' => true,
            'appointment' => $data,
        ]);
        exit;
    }
}
echo json_encode([
    'status' => false,
]);
?>