<?php
session_start();
include 'db.php';

// Already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php"); exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        $u   = mysqli_real_escape_string($conn, $username);
        $res = mysqli_query($conn, "SELECT * FROM admins WHERE username='$u' LIMIT 1");
        $row = $res ? mysqli_fetch_assoc($res) : null;

        if ($row && $password === $row['password']) {
            $_SESSION['admin_id']   = $row['id'];
            $_SESSION['admin_name'] = $row['username'];
            header("Location: admin_dashboard.php"); exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login – JewelleryHub</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#1a1a2e,#16213e,#0f3460);
    min-height:100vh;display:flex;align-items:center;justify-content:center;
}
.box{
    width:420px;background:#fff;border-radius:20px;
    box-shadow:0 25px 60px rgba(0,0,0,0.5);
    padding:40px;text-align:center;
}
.logo{font-size:40px;margin-bottom:8px;}
h2{font-size:22px;color:#1a1a2e;margin-bottom:4px;}
p.sub{font-size:13px;color:#888;margin-bottom:24px;}
.field{margin-bottom:14px;text-align:left;}
.field label{font-size:12px;font-weight:600;color:#555;display:block;margin-bottom:5px;}
.field input{
    width:100%;padding:11px 14px;border-radius:10px;
    border:1.5px solid #ddd;outline:none;font-size:14px;
    font-family:'Poppins',sans-serif;transition:border .2s;
}
.field input:focus{border-color:#0f3460;}
.btn{
    width:100%;padding:12px;border:none;border-radius:10px;
    background:linear-gradient(135deg,#0f3460,#533483);
    color:#fff;font-size:15px;font-weight:600;
    cursor:pointer;font-family:'Poppins',sans-serif;margin-top:6px;
}
.btn:hover{opacity:0.9;}
.error{background:#fff0f0;color:#c00;border:1px solid #fcc;border-radius:8px;padding:10px;font-size:13px;margin-bottom:16px;}
</style>
</head>
<body>
<div class="box">
    <div class="logo">👑</div>
    <h2>Admin Panel</h2>
    <p class="sub">JewelleryHub Administration</p>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="field">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter admin username" required autocomplete="off">
        </div>
        <div class="field">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>
        </div>
        <button type="submit" class="btn">Login to Admin Panel</button>
    </form>
</div>
</body>
</html>
