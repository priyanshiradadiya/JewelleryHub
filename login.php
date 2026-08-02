<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM customers WHERE email='$email' LIMIT 1");

    if ($res && mysqli_num_rows($res) === 1) {
        $row = mysqli_fetch_assoc($res);

        // plain‑text password compare – DB must store same string
        if ($pass === $row['password']) {
            $_SESSION['cid']   = $row['customer_id'];
            $_SESSION['cname'] = $row['name'];

            header("Location: home.php");
            exit;
        }
    }

    $error = "Invalid email or password";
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
<html>
<head>
    <title>Customer Login – JewelleryHub</title>
    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:linear-gradient(135deg,#ffd194,#70e1f5);
            min-height:100vh;display:flex;align-items:center;justify-content:center;
            margin:0;
        }
                #bg-video{
        position:fixed;
        top:0;
        left:0;
        width:100%;
        height:100%;
        object-fit:cover;
        z-index:-1;
        }
        .box{
    width:420px;
    padding:34px 40px;
    text-align:center;

    /* GOLD GLASS EFFECT */
    background:linear-gradient(135deg, #fff8dc, #ffe8a3, #ffd700);
    border-radius:26px;

    /* SHADOW (GLOW) */
    box-shadow:
        0 20px 60px rgba(212,175,55,0.4),
        inset 0 0 20px rgba(255,255,255,0.6);

    /* BORDER */
    border:1px solid rgba(212,175,55,0.6);

    /* SHINY EFFECT */
    position:relative;
    overflow:hidden;
}

/* SHINE ANIMATION */
.box::before{
    content:'';
    position:absolute;
    top:0;
    left:-75%;
    width:50%;
    height:100%;
    background:linear-gradient(120deg, transparent, rgba(255,255,255,0.6), transparent);
    transform:skewX(-25deg);
}

.box:hover::before{
    animation:shine 1s ease;
}

@keyframes shine{
    100%{
        left:125%;
    }
}
        h1{margin:0 0 6px;}
        p.sub{font-size:13px;margin-bottom:18px;color:#666;}
        input{
            width:100%;padding:10px 12px;margin:7px 0;
            border-radius:10px;border:1px solid #ddd;outline:none;
        }
       button{
    background:linear-gradient(135deg,#d4af37,#b8962e);
}

button:hover{
    background:linear-gradient(135deg,#b8962e,#a17c1a);
}

        .error{font-size:13px;margin-bottom:6px;color:#d00;}
        a{color:#444;}
    </style>
</head>
<body>
<video autoplay muted loop id="bg-video">
    <source src="videos/login.mp4" type="video/mp4">
</video>
<div class="box">
    

    <h1>Login</h1>
    

    <p class="sub">Login to continue exploring and uploading jewellery designs.</p>
    <?php if($error){ ?><div class="error"><?php echo $error; ?></div><?php } ?>
    <form method="post" autocomplete="off">
        <input type="email" name="email" placeholder="Email" required autocomplete="off">
        <input type="password" name="password" placeholder="Password" required autocomplete="new-password">
        <button type="submit">Login</button>
    </form>
    <p style="margin-top:14px;font-size:13px;">
        New user? <a href="registration.php">Register</a>
    </p>
</div>
</body>
</html>
