<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employee_id = $_POST['employee_id'];
    $category = $_POST['adjustment_category'];
    $amount = $_POST['proposed_amount'];
    $reason = $_POST['reason'];
    $status = 'Pending'; 

    if (empty($employee_id)) {
        die("Error: No employee selected.");
    }

    $formatted_reason = $category . " - " . $reason;

    // 1. Always record the history in salary_adjustments
    $sql_history = "INSERT INTO salary_adjustments (employee_id, proposed_salary, reason, status, created_at) 
                    VALUES (?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql_history);
    $stmt->bind_param("idss", $employee_id, $amount, $formatted_reason, $status);
    $stmt->execute();

    // 2. NEW: If it's a Daily Rate, update the main employees table immediately
    if ($category === "Daily Rate") {
        // We use an UPDATE query to change the actual rate in the employees table
        $sql_update = "UPDATE employees SET daily_rate = ? WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("di", $amount, $employee_id);
        $stmt_update->execute();
        $stmt_update->close();
    }

    header("Location: compensation.php?msg=success");
    exit();
}

if (empty($employee_id)) {
    // If somehow they get here without an ID, just send them back
    header("Location: compensation.php");
    exit();
}
?>