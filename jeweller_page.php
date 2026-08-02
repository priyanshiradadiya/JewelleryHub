<?php
session_start();
include 'db.php';

$jid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$q   = mysqli_query($conn, "SELECT * FROM jewellers WHERE jeweller_id=$jid");
$jew = $q ? mysqli_fetch_assoc($q) : null;
if (!$jew) die("Jeweller not found.");

// Auto-create offers table if missing
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS jeweller_offers (id INT AUTO_INCREMENT PRIMARY KEY, jeweller_id INT NOT NULL, type ENUM('image','video') NOT NULL, filename VARCHAR(255) NOT NULL, title VARCHAR(100) DEFAULT '', created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");

// Fetch offers
$offers_res = mysqli_query($conn, "SELECT * FROM jeweller_offers WHERE jeweller_id=$jid ORDER BY id DESC");
$offers = [];
while($r = mysqli_fetch_assoc($offers_res)) $offers[] = $r;

// Fetch design count
$dc = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM jeweller_designs WHERE jeweller_id=$jid"))['c'];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo htmlspecialchars($jew['name']); ?> – JewelleryHub</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#fdf6e3,#fff8f0);min-height:100vh;}

/* Hero */
.hero{
    background:linear-gradient(135deg,#b8860b,#d4af37,#f0c040);
    padding:40px;display:flex;align-items:center;gap:28px;
    position:relative;overflow:hidden;
}
.hero::after{content:'💎';font-size:180px;opacity:0.07;position:absolute;right:20px;top:-20px;line-height:1;}
.hero-avatar{
    width:80px;height:80px;border-radius:50%;
    background:rgba(255,255,255,0.25);border:3px solid rgba(255,255,255,0.5);
    display:flex;align-items:center;justify-content:center;font-size:36px;flex-shrink:0;
}
.hero-info h1{font-size:28px;font-weight:800;color:#fff;margin-bottom:4px;}
.hero-info p{font-size:13px;color:rgba(255,255,255,0.85);}
.hero-stats{display:flex;gap:20px;margin-top:10px;}
.hero-stat{text-align:center;}
.hero-stat .n{font-size:20px;font-weight:800;color:#fff;}
.hero-stat .l{font-size:10px;color:rgba(255,255,255,0.75);text-transform:uppercase;letter-spacing:1px;}

/* Action buttons */
.actions{
    display:flex;gap:14px;padding:24px 40px;
    background:#fff;border-bottom:1px solid #f0e8c8;
    flex-wrap:wrap;
}
.act-btn{
    display:flex;align-items:center;gap:8px;
    padding:12px 24px;border-radius:14px;
    text-decoration:none;font-size:14px;font-weight:600;
    transition:.2s;border:none;cursor:pointer;font-family:'Poppins',sans-serif;
}
.act-btn:hover{transform:translateY(-2px);}
.btn-designs{background:linear-gradient(135deg,#d4af37,#f0c040);color:#fff;box-shadow:0 4px 14px rgba(212,175,55,0.35);}
.btn-upload{background:#fff0f5;color:#e40046;border:1.5px solid rgba(228,0,70,0.2);}
.btn-upload:hover{background:#e40046;color:#fff;}
.btn-chat{background:#f0fff4;color:#2a7a2a;border:1.5px solid rgba(42,122,42,0.2);}
.btn-chat:hover{background:#2a7a2a;color:#fff;}

/* Offers section */
.section{padding:30px 40px;}
.section-title{font-size:20px;font-weight:700;color:#b8860b;margin-bottom:20px;display:flex;align-items:center;gap:8px;}

.offers-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
.offer-card{
    background:#fff;border-radius:18px;overflow:hidden;
    box-shadow:0 6px 24px rgba(184,134,11,0.1);
    border:1px solid rgba(212,175,55,0.2);transition:.3s;
}
.offer-card:hover{transform:translateY(-4px);box-shadow:0 12px 36px rgba(184,134,11,0.18);}
.offer-card img{width:100%;height:200px;object-fit:cover;display:block;}
.offer-card video{width:100%;height:200px;object-fit:cover;display:block;}
.offer-card-body{padding:12px 16px;}
.offer-card-body h4{font-size:14px;font-weight:600;color:#333;}
.offer-type-badge{display:inline-block;font-size:10px;background:#fff8e0;color:#b8860b;padding:2px 8px;border-radius:10px;font-weight:700;margin-top:4px;}

.no-offers{
    text-align:center;padding:50px;color:#bbb;
    background:#fff;border-radius:18px;border:2px dashed rgba(212,175,55,0.3);
}
.no-offers span{font-size:48px;display:block;margin-bottom:10px;}

@media(max-width:900px){.offers-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:580px){
    .offers-grid{grid-template-columns:1fr;}
    .hero{flex-direction:column;text-align:center;padding:28px 20px;}
    .actions{padding:16px 20px;}
    .section{padding:20px;}
}
</style>
</head>
<body>
<?php include 'header.php'; ?>

<!-- Hero -->
<div class="hero">
    <div class="hero-avatar">💎</div>
    <div class="hero-info">
        <h1><?php echo htmlspecialchars($jew['name']); ?></h1>
        <p>✓ Verified Jeweller &nbsp;·&nbsp; Premium Collection</p>
        <div class="hero-stats">
            <div class="hero-stat"><div class="n"><?php echo $dc; ?></div><div class="l">Designs</div></div>
            <div class="hero-stat"><div class="n"><?php echo count($offers); ?></div><div class="l">Offers</div></div>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="actions">
    <a class="act-btn btn-designs" href="view_designs.php?jid=<?php echo $jid; ?>">🛍️ View Designs</a>
    <a class="act-btn btn-upload"  href="upload_and_view.php?jid=<?php echo $jid; ?>">📸 Upload My Design</a>
    <a class="act-btn btn-chat"    href="chat.php?user_id=<?php echo $jid; ?>&role=customer">💬 Chat with Jeweller</a>
</div>

<!-- Offers Section -->
<div class="section">
    <div class="section-title">🎁 Special Offers & Collections</div>

    <?php if(empty($offers)): ?>
        <div class="no-offers">
            <span>🎁</span>
            No offers yet. Check back soon!
        </div>
    <?php else: ?>
        <div class="offers-grid">
            <?php foreach($offers as $of): ?>
            <div class="offer-card">
                <?php
                if($of['type']==='video'){
                    $src = 'videos/'.htmlspecialchars($of['filename']);
                } else {
                    // Try offer_media first, then images folder
                    if(file_exists('offer_media/'.$of['filename'])){
                        $src = 'offer_media/'.htmlspecialchars($of['filename']);
                    } else {
                        $src = 'images/'.htmlspecialchars($of['filename']);
                    }
                }
                ?>
                <?php if($of['type']==='video'): ?>
                    <video src="<?php echo $src; ?>" muted loop autoplay controls></video>
                <?php else: ?>
                    <img src="<?php echo $src; ?>" alt="<?php echo htmlspecialchars($of['title']); ?>">
                <?php endif; ?>
                <div class="offer-card-body">
                    <h4><?php echo htmlspecialchars($of['title'] ?: 'Special Offer'); ?></h4>
                    <span class="offer-type-badge"><?php echo strtoupper($of['type']); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
