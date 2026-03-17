<?php
session_start();
include 'config.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

date_default_timezone_set('Asia/Manila');

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. Match HR4 schema: 'id' instead of 'user_id', 'password_hash' instead of 'password'
    $sql = "SELECT id, username, password_hash FROM users WHERE email = ? AND is_active = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {   
        $row = $result->fetch_assoc(); 

        // 2. Verify Hashed Password
        if (password_verify($password, $row['password_hash'])) {
            
            // 3. Generate OTP
            $otp_code = rand(100000, 999999);
            $otp_expires = date('Y-m-d H:i:s', strtotime('+5 minutes'));

            // 4. Update Database (using 'id')
            $update_sql = "UPDATE users SET otp_code = ?, otp_expires = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("ssi", $otp_code, $otp_expires, $row['id']);
            $update_stmt->execute();

            // 5. Send OTP via PHPMailer
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'mingthecat002@gmail.com'; 
                $mail->Password   = 'qxxw lbhj dexr qyne'; 
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom('mingthecat002@gmail.com', 'HR4 System Admin');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Security Verification Code';
                $mail->Body    = "<h3>Login Verification</h3>
                                  <p>Hello <b>{$row['username']}</b>,</p>
                                  <p>Your OTP code is: <b style='font-size: 20px; color: #2ecc71;'>$otp_code</b></p>
                                  <p>This code expires in 5 minutes.</p>";

                $mail->send();

                // 6. Store temp session info to be used in verify_otp.php
                $_SESSION['temp_user_id'] = $row['id'];
                $_SESSION['temp_email'] = $email;

                header("Location: verify_otp.php");
                exit();
            } catch (Exception $e) {
                $error = "Mail error: {$mail->ErrorInfo}";
            }
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Account not found or inactive.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>

    <section id="humburger">
        <div class="form">
            <h1>Login</h1>
            <form action="index.php" method="post">

            <?php if (!empty($error)) : ?>
            <p style="color: red; font-weight: bold;">
                <?php echo $error; ?>
            </p>
            <?php endif; ?>
                
            <div class="input-icon">
                <i class="fa-solid fa-envelope"></i>    
                <input type="email" id="email" name="email" placeholder="Email" required>
            </div>

            <div class="input-icon">
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="password" name="password" placeholder="Password" required>
                <img src="img/eye-close.png" id="eyeicon">  
            </div>

                <button type="submit" name="login" class="normal">Submit</button>
                <p class="section-1">Don't have account? &nbsp;<a href="SignUp.php"> Sign Up</a></p>

            </form>
        </div>
    </section>


    <script>
            let eyeicon = document.getElementById("eyeicon");
            let password = document.getElementById("password");

        eyeicon.onclick = function (){
            if(password.type == "password"){    
                password.type = "text";
                eyeicon.src = "img/eye-open.png"
            }else {
                password.type = "password"
                eyeicon.src = "img/eye-close.png"
                
            }
        }
    </script>
</body>
</html>