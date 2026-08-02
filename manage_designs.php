<?php
session_start();
include 'db.php';

if (!isset($_SESSION['jid'])) {
    echo "Please login.";
    exit;
}
$jid = (int)$_SESSION['jid'];

// DELETE DESIGN
if (isset($_POST['delete_design'])) {
    $did = (int)$_POST['design_id'];

    $rImg = mysqli_query($conn,"SELECT image FROM jeweller_designs WHERE design_id = $did AND jeweller_id = $jid");
    if ($rImg && mysqli_num_rows($rImg) === 1) {
        $imgRow = mysqli_fetch_assoc($rImg);
        $path   = 'images/'.$imgRow['image'];
        if (is_file($path)) { @unlink($path); }
    }

    mysqli_query($conn,"DELETE FROM jeweller_designs WHERE design_id = $did AND jeweller_id = $jid");
}

// ADD DESIGN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_design'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $type     = mysqli_real_escape_string($conn, $_POST['type']);
    $metal    = mysqli_real_escape_string($conn, $_POST['metal']);
    $gender   = mysqli_real_escape_string($conn, $_POST['gender']);
    $occasion = mysqli_real_escape_string($conn, $_POST['occasion']);
    $price    = (int)$_POST['price'];

    $img_name = $_FILES['image']['name'] ?? '';
    $tmp      = $_FILES['image']['tmp_name'] ?? '';

    if ($img_name && $tmp) {
        move_uploaded_file($tmp, "images/".$img_name);
        $sql = "INSERT INTO jeweller_designs
                (jeweller_id,jewellery_name,jewellery_type,metal_type,Gender,occasion,price,image)
                VALUES ($jid,'$name','$type','$metal','$gender','$occasion',$price,'$img_name')";
        mysqli_query($conn,$sql);
    }
}

$q = "SELECT * FROM jeweller_designs WHERE jeweller_id = $jid ORDER BY design_id DESC";
$res = mysqli_query($conn,$q);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Designs</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body{margin:0;font-family:'Poppins',sans-serif;}
        .wrap{padding:24px;}
        h2{margin-top:0;}
        .form-row{
            display:flex;
            flex-wrap:wrap;
            gap:10px;
            margin-bottom:12px;
        }
        .form-row input{
            flex:1;
            min-width:140px;
            padding:7px 10px;
            border-radius:10px;
            border:1px solid #ddd;
            font-size:12px;
        }
        .btn-save{
            padding:8px 18px;
            border-radius:999px;
            border:none;
            background:#ff2d78;
            color:#fff;
            font-size:13px;
            font-weight:600;
            cursor:pointer;
        }
        .grid{
            margin-top:20px;
            display:flex;
            flex-wrap:wrap;
            gap:18px;
        }
        .card{
            width:220px;
            background:rgba(255,255,255,0.8);
            border-radius:18px;
            box-shadow:0 12px 30px rgba(0,0,0,0.18);
            overflow:hidden;
            font-size:12px;
            position:relative;
            display:flex;
            flex-direction:column;
        }
        .card img{
            width:100%;
            height:150px;
            object-fit:cover;
        }
        .card-body{
            padding:10px 12px 36px; /* extra bottom space for button */
            position:relative;
            flex:1;
        }
        .card-title{font-weight:600;margin-bottom:4px;}
        .card-meta{color:#777;font-size:11px;margin-bottom:2px;}
        .btn-delete{
            position:absolute;
            right:10px;
            bottom:8px;
            border:none;
            border-radius:999px;
            background:#ff2d78;
            color:#fff;
            font-size:11px;
            padding:4px 10px;
            cursor:pointer;
        }
    </style>
</head>
<body>
<div class="wrap">
    <h2>My Designs</h2>

    <form method="post" enctype="multipart/form-data">
        <div class="form-row">
            <input type="text" name="name" placeholder="Design Name" required>
            <input type="text" name="type" placeholder="Type (Ring, Chain...)" required>
            <input type="text" name="metal" placeholder="Metal" required>
        </div>
        <div class="form-row">
            <input type="text" name="gender" placeholder="Gender" required>
            <input type="text" name="occasion" placeholder="Occasion" required>
            <input type="number" name="price" placeholder="Price" required>
        </div>
        <div class="form-row">
            <input type="file" name="image" required>
        </div>
        <button type="submit" name="add_design" class="btn-save">Add Design</button>
    </form>

    <div class="grid">
        <?php while($row = mysqli_fetch_assoc($res)){ ?>
            <div class="card">
                <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="">

                <div class="card-body">
                    <div class="card-title">
                        <?php echo htmlspecialchars($row['jewellery_name']); ?>
                    </div>
                    <div class="card-meta">
                        <?php echo htmlspecialchars($row['jewellery_type']); ?> ·
                        <?php echo htmlspecialchars($row['metal_type']); ?>
                    </div>
                    <div class="card-meta">
                        <?php echo htmlspecialchars($row['Gender']); ?> ·
                        <?php echo htmlspecialchars($row['occasion']); ?>
                    </div>
                    <div style="margin-top:4px;font-weight:600;color:#ff2d78;">
                        ₹<?php echo htmlspecialchars($row['price']); ?>
                    </div>

                    <form method="post" onsubmit="return confirm('Delete this design?');">
                        <input type="hidden" name="design_id" value="<?php echo (int)$row['design_id']; ?>">
                        <button type="submit" name="delete_design" class="btn-delete">Delete</button>
                    </form>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
</body>
</html>
