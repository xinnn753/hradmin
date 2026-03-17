<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $approved_amount = $_POST['approved_amount'];

    // Update the claim status and set the final approved amount
    $sql = "UPDATE benefit_claims 
            SET status = '$status', 
                approved_amount = '$approved_amount',
                approved_at = NOW() 
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
}
?>