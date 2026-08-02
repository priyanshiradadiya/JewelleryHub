<?php
// Jeweller registration is disabled — only admin can add jewellers
header("Location: j_login.php");
exit;
?>

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $plain = $_POST['password'];  // store directly, no hash

    $sql = "INSERT INTO jewellers (name, email, password, photo)
            VALUES ('$name', '$email', '$plain', 'j1.jpg')";
    if (mysqli_query($conn, $sql)) {
        $msg = "Jeweller registered. You can login now.";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Jeweller Register</title>
    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:linear-gradient(135deg,#ffe0f0,#fff3c4);
            display:flex;align-items:center;justify-content:center;
            min-height:100vh;margin:0;
        }
        .box{
            width:420px;background:#fff;border-radius:26px;
            box-shadow:0 20px 60px rgba(0,0,0,0.3);
            padding:34px 40px;text-align:center;
        }
        h2{margin:0 0 6px;}
        p.sub{font-size:13px;margin-bottom:18px;color:#666;}
        input{
            width:100%;padding:10px 12px;margin:7px 0;
            border-radius:10px;border:1px solid #ddd;outline:none;
        }
        button{
            width:100%;padding:11px 12px;margin-top:10px;
            border:none;border-radius:999px;background:#ff2d78;
            color:#fff;font-weight:600;cursor:pointer;
        }
        button:hover{background:#e31463;}
        .msg{font-size:13px;margin-bottom:6px;color:#333;}
        a{color:#444;}
    </style>
</head>
<body>
<div class="box">
    <h2>Jeweller Register</h2>
    <p class="sub">Create your jeweller account to manage designs and orders.</p>
    <?php if($msg){ ?><div class="msg"><?php echo $msg; ?></div><?php } ?>
    <form method="post" autocomplete="off">
        <input type="text" name="name" placeholder="Jeweller Name" required autocomplete="off">
        <input type="email" name="email" placeholder="Email" required autocomplete="off">
        <input type="password" name="password" placeholder="Password" required autocomplete="off">
        <button type="submit">Register</button>
    </form>
    <p style="margin-top:14px;font-size:13px;">
        Already registered? <a href="j_login.php">Login here</a>
    </p>
</div>
</body>
</html>
