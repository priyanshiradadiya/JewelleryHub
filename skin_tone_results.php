<?php
include 'db.php';

$category = $_POST['category'] ?? '';
$mode = $_POST['mode'] ?? '';

if($mode == "camera"){
    $tone = $_POST['tone'] ?? 'medium';
}else{
    $tone = "medium";
}

$toneMessage = [
    'fair'   => 'Your skin tone is fair. Silver and white gold enhance your natural glow beautifully.',
    'light'  => 'Your skin tone is light. Gold and rose gold add warmth and elegance to your look.',
    'medium' => 'Your skin tone is medium. Yellow gold and rose gold perfectly complement your complexion.',
    'brown'  => 'Your skin tone is brown. Rich gold and diamond jewellery bring out your vibrant tone.',
    'dark'   => 'Your skin tone is dark. Gold, rose gold, and diamond jewellery create a stunning contrast.'
];

$message = $toneMessage[$tone] ?? 'This jewellery suits your skin tone.';

$sql = "SELECT * FROM jeweller_designs WHERE Gender='$category'";
$res = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<style>
body{
    font-family:Poppins, sans-serif;
    background: linear-gradient(135deg, #E8DFC8, #F2E6CC, #E6D8B5);
    margin:0;
}

.wrap{
    max-width:1200px;
    margin:auto;
    padding:30px;
}

.top{
    background:#fff;
    padding:15px;
    border-radius:15px;
    margin-bottom:20px;
    font-weight:600;
}

.grid{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

.card{
    width:23%;
    background:#fff;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}
.grid{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    justify-content:space-between;
}
.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.card-body{
    padding:15px;
}

.name{
    font-weight:600;
}

.metal{
    font-size:13px;
    color:#777;
}

.price{
    color:#ff2d78;
    font-weight:700;
    margin:8px 0;
}


.bottom{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:10px;
}

/* BUTTON */
.cart-btn{
    background:#ff2d78;
    color:#fff;
    border:none;
    padding:6px 10px;
    border-radius:20px;
    font-size:12px;
    white-space:nowrap;
}

.download-icon{
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
}

.download-icon img{
    width:50px;   
    height:auto;
    cursor:pointer;
}

.download-icon img:hover{
    transform:scale(1.1);
}
.tags{
    margin-top:8px;
    font-size:12px;
    color:#888;
}
</style>
</head>

<body>

<div class="wrap">

<div class="top">
<?php echo $message; ?>
</div>

<div class="grid">
<?php while($row=mysqli_fetch_assoc($res)){ ?>
<div class="card">

    <img src="images/<?php echo $row['image']; ?>">

    <div class="card-body">
        <div class="name"><?php echo $row['jewellery_name']; ?></div>
        <div class="metal"><?php echo $row['metal_type']; ?></div>
        <div class="price">₹<?php echo $row['price']; ?></div>

       
        <div class="bottom">
            <button class="cart-btn">Download</button>

          <a href="images/<?php echo $row['image']; ?>" download class="download-icon">
            <img src="images/arrow.jpg" alt="download">
          </a>
        </div>

        <div class="tags">
            <?php echo $category; ?> • <?php echo $row['occasion'] ?? 'style'; ?>
        </div>
    </div>

</div>
<?php } ?>
</div>

</div>

</body>
</html>