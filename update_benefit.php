<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $type = $_POST['type'];
    $plan = $_POST['plan'];
    $status = $_POST['status'];

    $sql = "UPDATE employee_benefits 
            SET benefit_type = '$type', 
                plan_name = '$plan', 
                status = '$status', 
                last_updated = CURRENT_TIMESTAMP 
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
}
?>