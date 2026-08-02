<?php
ini_set('display_errors',1); error_reporting(E_ALL);
include 'db.php';
session_start();
$jewellers = mysqli_query($conn, "SELECT jeweller_id, name, video FROM jewellers ORDER BY jeweller_id ASC");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Our Jewellers – JewelleryHub</title>
<link rel="stylesheet" href="style.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#fdf6e3,#fff8f0);min-height:100vh;}

.container{width:92%;max-width:1200px;margin:36px auto 60px;}

.grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:24px;
}

.card{
    background:#fff;border-radius:18px;overflow:hidden;
    box-shadow:0 6px 24px rgba(184,134,11,0.12);
    border:1px solid rgba(212,175,55,0.2);
    transition:.3s;text-decoration:none;color:inherit;display:block;
}
.card:hover{transform:translateY(-6px);box-shadow:0 14px 40px rgba(184,134,11,0.22);}

.card video{width:100%;height:200px;object-fit:cover;display:block;}
.card .no-video{
    width:100%;height:200px;
    background:linear-gradient(135deg,#d4af37,#f0c040);
    display:flex;align-items:center;justify-content:center;font-size:60px;
}

.card h3{
    padding:14px 16px;font-size:17px;font-weight:700;
    color:#333;text-align:center;
    border-top:1px solid rgba(212,175,55,0.15);
}

@media(max-width:900px){.grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:560px){.grid{grid-template-columns:1fr;}}
</style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <div class="grid">
    <?php while($row = mysqli_fetch_assoc($jewellers)): ?>
        <a class="card" href="jeweller_page.php?id=<?php echo $row['jeweller_id']; ?>">
            <?php if(!empty($row['video'])): ?>
                <video src="videos/<?php echo htmlspecialchars($row['video']); ?>" muted loop autoplay></video>
            <?php else: ?>
                <div class="no-video">💎</div>
            <?php endif; ?>
            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
        </a>
    <?php endwhile; ?>
    </div>
</div>
</body>
</html>
