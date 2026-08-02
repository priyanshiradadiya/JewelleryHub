<?php 
session_start(); 
// Use last jeweller or default to 1
$last_jid = $_SESSION['last_jid'] ?? 1;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Success!</title>
    <style>
        body { font-family: Poppins,Arial,sans-serif; background: linear-gradient(135deg,#d4fc79,#96e6a1); min-height:100vh; margin:0; display:flex; align-items:center; justify-content:center; }
        .box { background:#fff; width:90%; max-width:500px; border-radius:24px; box-shadow:0 20px 50px rgba(0,0,0,0.2); padding:40px; text-align:center; }
        .success-btn { background: linear-gradient(135deg,#ff8f6a,#ff6b6b); color:white; padding:15px 30px; border-radius:50px; text-decoration:none; font-weight:600; font-size:16px; display:inline-block; margin-top:20px; }
    </style>
</head>
<body>
    <div class="box">
        <h1 style="color:#4CAF50;">✅ Order Placed Successfully!</h1>
        <p style="font-size:18px; margin-bottom:20px;">
            Order ID: <strong><?php echo htmlspecialchars($_GET['order_id']); ?></strong>
        </p>
        <p>Half payment received. Remaining on delivery.</p>
        
        <!-- **DIRECT to SAME jeweller's upload page** -->
        <a href="upload_and_view.php?jid=<?php echo $last_jid; ?>" class="success-btn">
            ✨ Upload More Designs
        </a>
    </div>
</body>
</html>
