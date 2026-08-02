<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db.php';
session_start();

$msg = "";

// --- 1. SEND OTP LOGIC ---
if(isset($_POST['send_otp'])){
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile'] ?? '');
    $otp = rand(100000, 999999);

    $_SESSION['otp'] = $otp;
    $_SESSION['mobile'] = $mobile;
    $msg = "OTP Sent. (Testing OTP: $otp)";
}

// --- 2. VERIFY OTP LOGIC ---
if(isset($_POST['verify_otp'])){
    if(isset($_POST['otp'], $_SESSION['otp']) && $_POST['otp'] == $_SESSION['otp']){
        $_SESSION['otp_verified'] = true;
        $msg = "Mobile verified! Please complete your profile.";
    } else {
        $msg = "Invalid OTP. Please try again.";
    }
}

// --- 3. FINAL REGISTRATION LOGIC ---
if(isset($_POST['register']) && isset($_SESSION['otp_verified'])){
    $name   = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $email  = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $mobile = $_SESSION['mobile'] ?? '';
    $city   = mysqli_real_escape_string($conn, $_POST['city'] ?? '');
    $answer = mysqli_real_escape_string($conn, $_POST['security_answer'] ?? '');
    $pass   = $_POST['password'] ?? '';
    $confirm_pass = $_POST['confirm_password'] ?? '';

    if($pass != $confirm_pass){
        $msg = "Passwords do not match!";
    } else {
        $check = mysqli_query($conn, "SELECT customer_id FROM customers WHERE email='$email' LIMIT 1");
        if(mysqli_num_rows($check) > 0){
            $msg = "Email already registered. Please login.";
        } else {
            // Hashing password for security
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
            
           // If you don't have city or security_answer in your DB yet, use this:
$sql = "INSERT INTO customers (name, email, password, mobile)
        VALUES ('$name', '$email', '$pass', '$mobile')";

            if(mysqli_query($conn, $sql)){
                $msg = "Account created successfully! Redirecting...";
                // Clear session after success
                unset($_SESSION['otp'], $_SESSION['otp_verified']); 
                header("refresh:2;url=home.php");
            } else {
                $msg = "Database Error: " . mysqli_error($conn);
            }
        }
    }
}
if (isset($_SESSION['cid'])) {
    echo "<script>
            alert('You are already logged in!');
            window.location='home.php';
          </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account – JewelleryHub</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f6d365, #fda085);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        #bg-video {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            object-fit: cover; z-index: -1;
        }
        .box {
            width: 420px; background: #e6f2ff; border-radius: 22px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.25); padding: 40px; text-align: center;
        }
        .icon { font-size: 42px; margin-bottom: 10px; }
        h2 { margin: 0; font-size: 28px; }
        .sub { font-size: 13px; margin-bottom: 20px; color: #666; }
        input {
            width: 100%; padding: 12px; margin: 8px 0;
            border-radius: 10px; border: 1px solid #ddd; outline: none; box-sizing: border-box;
        }
        button {
            width: 100%; padding: 12px; margin-top: 12px; border: none;
            border-radius: 30px; background: linear-gradient(45deg, #caa45f, #f6e27a);
            color: #333; font-weight: 600; cursor: pointer;
        }
        .msg { font-size: 14px; margin-bottom: 15px; color: #d63031; font-weight: bold; }
        .login { margin-top: 16px; font-size: 13px; }
        .login a { color: #c0842a; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>

<video autoplay muted loop id="bg-video">
    <source src="videos/reg.mp4" type="video/mp4">
</video>

<div class="box">
    <div class="icon">💎</div>
    <h2>Create Account</h2>
    <p class="sub">Register to save and upload your jewellery designs.</p>

    <?php if($msg): ?>
        <div class="msg"><?php echo $msg; ?></div>
    <?php endif; ?>

    <?php if(!isset($_SESSION['otp']) && !isset($_SESSION['otp_verified'])): ?>
        <form method="POST">
            <input type="tel" name="mobile" placeholder="Enter Mobile Number" required>
            <button type="submit" name="send_otp">Send OTP</button>
        </form>

    <?php elseif(isset($_SESSION['otp']) && !isset($_SESSION['otp_verified'])): ?>
        <form method="POST">
            <p style="font-size: 12px;">Sending to: <?php echo $_SESSION['mobile']; ?></p>
            <input type="text" name="otp" placeholder="Enter 6-digit OTP" required>
            <button type="submit" name="verify_otp">Verify OTP</button>
        </form>

    <?php else: ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Create Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <label style="font-size: 11px; display: block; margin-top: 10px;">
                <input type="checkbox" style="width: auto; margin-right: 5px;" required> I agree to Terms & Conditions
            </label>
            <button type="submit" name="register">Complete Registration</button>
        </form>
    <?php endif; ?>

    <p class="login">
        Already have account? <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>