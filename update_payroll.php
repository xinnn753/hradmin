<?php
include 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $abs = $_POST['absents'];
    $late = $_POST['late_minutes'];
    $ot = $_POST['overtime_hrs'];

    // Update query (adjust table/column names to match your DB)
    $sql = "UPDATE payroll_runs SET 
            absents = ?, 
            late_minutes = ?, 
            overtime_hrs = ? 
            WHERE employee_id = ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiii", $abs, $late, $ot, $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
    }
}
?>