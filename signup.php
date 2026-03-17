<?php
session_start();
include 'config.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

date_default_timezone_set('Asia/Manila');

$email_error = "";
$confirm_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $create_password = $_POST['create_password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Validation
    if ($create_password !== $confirm_password) {
        $confirm_error = "Passwords do not match!";
    }

    $sql = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $email_error = "Email already registered!";
    }

    // 2. Insert if no errors
    if (empty($email_error) && empty($confirm_error)) {
        $hashedPassword = password_hash($create_password, PASSWORD_DEFAULT);
        $otp = rand(100000, 999999);
        $otp_expires = date("Y-m-d H:i:s", strtotime("+5 minutes"));

        // Match your HR4 table: username, email, password_hash, otp_code, otp_expires
        $sql = "INSERT INTO users (username, email, password_hash, otp_code, otp_expires) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $username, $email, $hashedPassword, $otp, $otp_expires);

        if ($stmt->execute()) {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'mingthecat002@gmail.com'; 
                $mail->Password   = 'qxxw lbhj dexr qyne'; 
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom('mingthecat002@gmail.com', 'HR4 System');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Verify Your HR Account';
                $mail->Body    = "<h3>Welcome to the HR4 System, {$username}!</h3>
                                  <p>Use the code below to verify your account:</p>
                                  <h2 style='color: #2ecc71;'>{$otp}</h2>
                                  <p>Expires in 5 minutes.</p>";

                $mail->send();
                $_SESSION['temp_email'] = $email; // Used to identify user in verify_otp.php
                header("Location: verify_otp.php");
                exit;
            } catch (Exception $e) {
                $email_error = "Mail Error: " . $mail->ErrorInfo;
            }
        } else {
            $email_error = "Database Error: " . $conn->error;
        }
    }
}
?>
     
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
    <style>
    .input-icon p {
        position: absolute;
        bottom: -10px;     
        left: 0;
        font-size: 13px;
        margin: 0;
        color: red;
        font-weight: bold;
        }
    </style>

    <section id="humburger">
        <div class="form SignUp">
            <h1>Sign Up</h1>
            <form action="signup.php" method="post">
            <div class="input-icon">
                <i class="fa fa-user" aria-hidden="true"></i>
                <input type="text" id="username" name="username" placeholder="Username" required>
                    <!-- Error message -->
                    <p class="error">
                    <?php if(!empty($email_error)) echo $email_error; ?>
                </p>
            </div>

            <div class="input-icon">
                <i class="fa fa-envelope" aria-hidden="true"></i>
                <input type="email" id="email" name="email" placeholder="Email" required>
               
            </div>
            
            <div class="input-icon">
                <i class="fa fa-lock" aria-hidden="true"></i>
                <input type="password" id="createPassword" name="create_password" placeholder="Create Password" required>
                 <!-- Error message -->
                 <p style="color: red; font-weight: bold;">
                    <?php if(!empty($confirm_error)) echo $confirm_error; ?>
                </p>
                <img src="img/eye-close.png" id="eyeicon1">  
            </div>

            <div class="input-icon">
               
                <i class="fa fa-lock" aria-hidden="true"></i>
                <input type="password" id="confirmPassword" name="confirm_password" placeholder="Confirm Password" required>
                <img src="img/eye-close.png" id="eyeicon2">  
            </div>

                <button type="submit" class="normal">Sign Up</button>
                <p class="section-1">You have already an account? &nbsp;<a href="index.php"> Sign In</a></p>
            </form>
        </div>

    <script>
        let eyeicon = document.getElementById("eyeicon");
        let createPassword = document.getElementById("createPassword");
        let confirmPassword = document.getElementById("confirmPassword");

    eyeicon1.onclick = function (){
        if(createPassword.type == "password"){
            createPassword.type = "text";
            eyeicon1.src = "eye-open.png"
        }else {
            createPassword.type = "password"
            eyeicon1.src = "eye-close.png"   
        }
    };

    eyeicon2.onclick = function (){
        if(confirmPassword.type == "password"){
            confirmPassword.type = "text";
            eyeicon2.src = "eye-open.png"
        }else {
            confirmPassword.type = "password"
            eyeicon2.src = "eye-close.png"   
        }
    };
</script>
    </section>
</body>
</html>