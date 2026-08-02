<?php
include 'db.php';

$jid = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// use the same connection variable name as in other files (usually $conn)
$q   = mysqli_query($conn, "SELECT * FROM jewellers WHERE jid = $jid");
$jew = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($jew['jname']); ?> - Options</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body{
            min-height:100vh;
            background:linear-gradient(135deg,#ffe0f0,#fff3c4);
            font-family:'Poppins',sans-serif;
            display:flex;
            flex-direction:column;
        }
        .page-content{
            flex:1;
            display:flex;
            align-items:flex-start;
        }
        .centre-box{
            max-width:700px;
            margin:60px auto;
            text-align:center;
            background:#fff;
            padding:30px 30px 40px;
            border-radius:24px;
            box-shadow:0 18px 40px rgba(0,0,0,0.16);
        }
        .choice-buttons a{
            display:inline-block;
            margin:12px 10px 0;
            padding:12px 26px;
            border-radius:24px;
            text-decoration:none;
            font-weight:600;
        }
        .btn-view{background:#ff2d78;color:#fff;}
        .btn-upload{border:2px solid #ff2d78;color:#ff2d78;}
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="page-content">
    <div class="centre-box">
        <h1><?php echo htmlspecialchars($jew['jname']); ?></h1>
        <p>Choose what you want to do with this jeweller.</p>

        <div class="choice-buttons">
            <a class="btn-view" href="view_designs.php?jid=<?php echo $jid; ?>">View Designs</a>
            <a class="btn-upload" href="upload_design.php?jid=<?php echo $jid; ?>">Upload Design</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
