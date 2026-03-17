<?php
include 'db_connection.php';

if(isset($_GET['employee_id'])) {
    $emp_id = mysqli_real_escape_string($conn, $_GET['employee_id']);
    
    // Sum gross pay for the current calendar year
    $query = "SELECT SUM(gross_pay) as total_earned FROM payroll_runs 
              WHERE employee_id = '$emp_id' 
              AND YEAR(created_at) = YEAR(CURDATE())";
              
    $res = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($res);
    
    // PHP logic: Total Earned / 12
    $thirteenth_month = ($data['total_earned'] ?? 0) / 12;

    // Return as JSON so JavaScript can read it
    echo json_encode(['amount' => round($thirteenth_month, 2)]);
}
?>  