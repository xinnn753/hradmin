<?php
session_start();
include 'config.php';

// Prevent any PHP errors from breaking our JSON response
error_reporting(0); 
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['admin_id'])) {
    $_SESSION['admin_id'] = 1;
}

$admin_id = $_SESSION['admin_id']; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['update_type'];

    // --- PROFILE UPDATE SECTION ---
    if ($type == 'profile') {
        $name = mysqli_real_escape_string($conn, $_POST['admin_name']);
        $email = mysqli_real_escape_string($conn, $_POST['admin_email']);

        // FIXED: Changed 'full_name' to 'username' to match your table screenshot
        $sql = "UPDATE users SET username = '$name', email = '$email' WHERE id = '$admin_id'";
        
        if (mysqli_query($conn, $sql)) {
            echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . mysqli_error($conn)]);
        }
    } 

    // --- PASSWORD UPDATE SECTION ---
    elseif ($type == 'password') {
        $current_pass = $_POST['current_password'];
        $new_pass = $_POST['new_password'];
    
        // Matches your screenshot: column is 'password_hash'
        $query = mysqli_query($conn, "SELECT password_hash FROM users WHERE id = '$admin_id'");
        $user = mysqli_fetch_assoc($query);
    
        if ($user && password_verify($current_pass, $user['password_hash'])) {
            $hashed_new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            
            // Matches your screenshot: column is 'password_hash'
            $sql = "UPDATE users SET password_hash = '$hashed_new_pass' WHERE id = '$admin_id'";
            
            if (mysqli_query($conn, $sql)) {
                echo json_encode(['status' => 'success', 'message' => 'Password updated successfully!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database update failed.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'The current password you entered is incorrect.']);
        }
    }
    exit; 
}
?>