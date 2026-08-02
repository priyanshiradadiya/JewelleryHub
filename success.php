<!DOCTYPE html>
<html>
<head>
    <title>Order Successful</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success-body{
            margin:0;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            font-family:'Poppins',Arial,sans-serif;
            background:radial-gradient(circle at top,#3b2604,#000);
            position:relative;
            overflow:hidden;
        }
        .sparkle-card{
            background:linear-gradient(135deg,rgba(255,245,210,0.96),rgba(247,201,115,0.96));
            padding:32px 38px 30px;
            border-radius:26px;
            box-shadow:0 24px 60px rgba(0,0,0,0.85);
            text-align:center;
            max-width:520px;
            width:90%;
        }
        .sparkle-card h1{
            margin:0 0 10px;
            font-size:30px;
            color:#5a3400;
            letter-spacing:1px;
        }
        .sparkle-card p{
            margin:0 0 8px;
            font-size:14px;
            color:#6b4a14;
        }
        .btn-continue{
            margin-top:16px;
            padding:9px 20px;
            border:none;
            border-radius:999px;
            background:#5a3400;
            color:#fff;
            font-weight:600;
            cursor:pointer;
            font-size:14px;
        }
    </style>
</head>
<body class="success-body">

<div class="sparkle-card">
    <h1>Congratulations! ✨</h1>
    <p>Your order has been placed successfully.</p>
    <p>Our jeweller will contact you soon to confirm the final details.</p>

    <!-- NEW: go back to upload_and_view.php -->
    <button class="btn-continue"
            onclick="window.location.href='jewellers.php'">
        Continue shopping
    </button>
</div>

</body>
</html>
