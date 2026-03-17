<?php
session_start();
include 'config.php';

// Set timezone to match your DB entries
date_default_timezone_set('Asia/Manila');

// 1. Security Check: If no temp session exists, they shouldn't be here
if (empty($_SESSION['temp_user_id'])) {
    header("Location: index.php?error=session_expired");
    exit();
}

$error = "";
$user_id = $_SESSION['temp_user_id'];

if (isset($_POST['verify_otp'])) {
    // Combine the 6 inputs into one string
    $otp = $_POST['otp1'] . $_POST['otp2'] . $_POST['otp3'] . $_POST['otp4'] . $_POST['otp5'] . $_POST['otp6'];
    $otp = trim($otp);

    // 2. Fetch User & OTP details from HR4 users table
    $sql = "SELECT otp_code, otp_expires, username FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        $current_time = date('Y-m-d H:i:s');

        // 3. Validate OTP and Expiry
        if ($otp === $user['otp_code'] && $current_time < $user['otp_expires']) {
            
            // 4. Success: Clear OTP and promote to full session
            $clear = $conn->prepare("UPDATE users SET otp_code = NULL, otp_expires = NULL WHERE id = ?");
            $clear->bind_param("i", $user_id);
            $clear->execute();

            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $user['username'];

            // Clean up temp data
            unset($_SESSION['temp_user_id'], $_SESSION['temp_email']);

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid or expired code. Please try again.";
        }
    } else {
        $error = "User account not found.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Verify OTP</title>
  <style>
    :root {
    --primary-color: #0f1c2c;
    --secondary-color: #0b3feb;
    --font-size-base: 16px;
    --secondary-background: #2C333A;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to top, #05c685 0%, #212121 100%);
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      background-color: var(--primary-color);
      border-radius: 12px;
      padding: 40px 30px;
      width: 100%;
      max-width: 380px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      text-align: center;
      animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    h2 {
      margin-bottom: 25px;
      color: #fff;
      font-size: 1.8rem;
    }

    .otp-box {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 25px;
      
    }

    .otp-box input {
      width: 45px;
      height: 55px;
      text-align: center;
      font-size: 1.5rem;
      border: 2px solid #ccc;
      border-radius: 8px;
      transition: all 0.3s ease;
      border-color: black;
    }

    .otp-box input:focus {
      border-color: #007bff;
      outline: none;
      box-shadow: 0 0 8px rgba(0,123,255,0.3);
    }

    button {
      width: 100%;
      background-color: #1c79f3;
      color: white;
      border: none;
      padding: 12px 15px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 1rem;
      font-weight: 600;
      transition: background 0.3s ease;
    }

    button:hover {
      background-color: #1538ab;
    }

    p {
      margin-top: 15px;
      color: red;
      font-size: 0.9rem;
      background: #ffe6e6;
      border-radius: 6px;
      padding: 10px;
      text-align: left;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Verify OTP</h2>
    <form method="POST">
      <div class="otp-box">
        <input type="text" name="otp1" maxlength="1" required>
        <input type="text" name="otp2" maxlength="1" required>
        <input type="text" name="otp3" maxlength="1" required>
        <input type="text" name="otp4" maxlength="1" required>
        <input type="text" name="otp5" maxlength="1" required>
        <input type="text" name="otp6" maxlength="1" required>
      </div>
      <button type="submit" name="verify_otp">Verify</button>
    </form>
    <?php if (!empty($error)) echo "<p>$error</p>"; ?>
  </div>

  <script>
  const inputs = document.querySelectorAll('.otp-box input');

  // Auto focus next input when typing
  inputs.forEach((input, index) => {
    input.addEventListener('input', () => {
      if (input.value && index < inputs.length - 1) {
        inputs[index + 1].focus();
      }
    });

    input.addEventListener('keydown', (e) => {
      if (e.key === "Backspace" && !input.value && index > 0) {
        inputs[index - 1].focus();
      }
    });

    // ✅ Handle paste event (for full 6-digit OTP)
    input.addEventListener('paste', (e) => {
      e.preventDefault();
      const pasteData = (e.clipboardData || window.clipboardData).getData('text');
      const digits = pasteData.replace(/\D/g, '').split(''); // only numbers
      if (digits.length === 0) return;

      // fill inputs one by one
      inputs.forEach((box, i) => {
        box.value = digits[i] || '';
      });

      // focus last filled input
      const lastFilled = digits.length < inputs.length ? digits.length : inputs.length - 1;
      inputs[lastFilled].focus();
    });
  });
</script>
</body>
</html>