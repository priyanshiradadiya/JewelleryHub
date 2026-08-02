<?php
session_start();
include 'db.php';

if (!isset($_SESSION['jid'])) {
    header("Location: j_login.php"); exit;
}

$jid      = (int)$_SESSION['jid'];
$jname    = $_SESSION['jname'] ?? 'Jeweller';
$msg      = '';
$msg_type = '';

// ── TOGGLE DISCOUNT ─────────────────────────────────────────────
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS jeweller_discounts (jeweller_id INT PRIMARY KEY, d5 TINYINT DEFAULT 0, d10 TINYINT DEFAULT 0, d20 TINYINT DEFAULT 0)");
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_discounts'])) {
    $d5  = isset($_POST['d5'])  ? 1 : 0;
    $d10 = isset($_POST['d10']) ? 1 : 0;
    $d20 = isset($_POST['d20']) ? 1 : 0;
    mysqli_query($conn, "INSERT INTO jeweller_discounts (jeweller_id,d5,d10,d20) VALUES ($jid,$d5,$d10,$d20) ON DUPLICATE KEY UPDATE d5=$d5,d10=$d10,d20=$d20");
    $msg='✅ Discount settings saved!'; $msg_type='success';
    $_GET['tab']='offers';
}

// ── EDIT OFFER TITLE ───────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['edit_offer'])) {
    $oid   = (int)$_POST['offer_id'];
    $title = mysqli_real_escape_string($conn, trim($_POST['edit_offer_title'] ?? ''));
    mysqli_query($conn, "UPDATE jeweller_offers SET title='$title' WHERE id=$oid AND jeweller_id=$jid");
    $msg='✅ Offer updated!'; $msg_type='success';
    $_GET['tab'] = 'offers';
}

// ── DELETE OFFER ─────────────────────────────────────────────
if (isset($_GET['delete_offer'])) {
    $oid = (int)$_GET['delete_offer'];
    $r = mysqli_query($conn, "SELECT filename,type FROM jeweller_offers WHERE id=$oid AND jeweller_id=$jid");
    if ($r && $of = mysqli_fetch_assoc($r)) {
        $folder = $of['type']==='video' ? 'videos/' : 'offer_media/';
        @unlink($folder . $of['filename']);
        mysqli_query($conn, "DELETE FROM jeweller_offers WHERE id=$oid AND jeweller_id=$jid");
    }
    header("Location: j_dashboard.php?tab=offers&deleted_offer=1"); exit;
}
if (isset($_GET['deleted_offer'])) { $msg='✅ Offer deleted.'; $msg_type='success'; }

// ── ADD OFFER ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_offer'])) {
    $title = mysqli_real_escape_string($conn, trim($_POST['offer_title'] ?? ''));
    if (isset($_FILES['offer_file']) && $_FILES['offer_file']['error']==0) {
        $mime = mime_content_type($_FILES['offer_file']['tmp_name']);
        if (strpos($mime,'video')!==false) {
            $type='video'; $folder='videos/';
        } else {
            $type='image'; $folder='offer_media/';
            if (!is_dir('offer_media')) mkdir('offer_media', 0755, true);
        }
        $ext  = pathinfo($_FILES['offer_file']['name'], PATHINFO_EXTENSION);
        $fname= 'offer_'.$jid.'_'.time().'.'.$ext;
        if (move_uploaded_file($_FILES['offer_file']['tmp_name'], $folder.$fname)) {
            $f = mysqli_real_escape_string($conn, $fname);
            mysqli_query($conn, "INSERT INTO jeweller_offers (jeweller_id,type,filename,title) VALUES ($jid,'$type','$f','$title')");
            $msg='✅ Offer added!'; $msg_type='success';
        } else { $msg='❌ Upload failed.'; $msg_type='error'; }
    } else { $msg='❌ Please select a file.'; $msg_type='error'; }
    $_GET['tab'] = 'offers';
}

// ── DELETE ────────────────────────────────────────────────────
if (isset($_GET['delete_design'])) {
    $did = (int)$_GET['delete_design'];
    mysqli_query($conn, "DELETE FROM jeweller_designs WHERE design_id=$did AND jeweller_id=$jid");
    header("Location: j_dashboard.php?deleted=1"); exit;
}
if (isset($_GET['deleted'])) { $msg = '✅ Design deleted.'; $msg_type = 'success'; }

// ── EDIT ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_design'])) {
    $did      = (int)$_POST['design_id'];
    $ename    = mysqli_real_escape_string($conn, $_POST['e_name']);
    $etype    = mysqli_real_escape_string($conn, $_POST['e_type']);
    $emetal   = mysqli_real_escape_string($conn, $_POST['e_metal']);
    $egender  = mysqli_real_escape_string($conn, $_POST['e_gender']);
    $eoccasion= mysqli_real_escape_string($conn, $_POST['e_occasion']);
    $eprice   = (float)$_POST['e_price'];
    $eimg_sql = '';
    if (isset($_FILES['e_image']) && $_FILES['e_image']['error'] == 0) {
        $eimg = time() . '_' . basename($_FILES['e_image']['name']);
        move_uploaded_file($_FILES['e_image']['tmp_name'], 'images/' . $eimg);
        $eimg_sql = ", image='$eimg'";
    }
    mysqli_query($conn, "UPDATE jeweller_designs SET jewellery_name='$ename', jewellery_type='$etype', metal_type='$emetal', Gender='$egender', occasion='$eoccasion', price=$eprice $eimg_sql WHERE design_id=$did AND jeweller_id=$jid");
    $msg = '✅ Design updated!'; $msg_type = 'success';
}

// ── ADD ───────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_jewellery'])) {
    $jewellery_name = mysqli_real_escape_string($conn, $_POST['jewellery_name']);
    $jewellery_type = mysqli_real_escape_string($conn, $_POST['jewellery_type']);
    $material       = mysqli_real_escape_string($conn, $_POST['material']);
    $gender         = mysqli_real_escape_string($conn, $_POST['gender']);
    $occasion       = mysqli_real_escape_string($conn, $_POST['occasion']);
    $price          = (float)$_POST['price'];

    $image = "no-image.jpg";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], "images/" . $image);
    }

    $sql = "INSERT INTO jeweller_designs (jeweller_id, jewellery_name, metal_type, price, image, Gender, occasion, jewellery_type)
            VALUES ($jid, '$jewellery_name', '$material', $price, '$image', '$gender', '$occasion', '$jewellery_type')";

    if (mysqli_query($conn, $sql)) {
        $msg = "✅ Jewellery added successfully!"; $msg_type = 'success';
    } else {
        $msg = "❌ Error: " . mysqli_error($conn); $msg_type = 'error';
    }
}

// ── FETCH ─────────────────────────────────────────────────────
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS jeweller_offers (id INT AUTO_INCREMENT PRIMARY KEY, jeweller_id INT NOT NULL, type ENUM('image','video') NOT NULL, filename VARCHAR(255) NOT NULL, title VARCHAR(100) DEFAULT '', created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");
$active_tab     = $_GET['tab'] ?? 'designs';
$designs_res    = mysqli_query($conn, "SELECT * FROM jeweller_designs WHERE jeweller_id=$jid ORDER BY design_id DESC");
$offers_res     = mysqli_query($conn, "SELECT * FROM jeweller_offers WHERE jeweller_id=$jid ORDER BY id DESC");
$offers_arr     = [];
while($r = mysqli_fetch_assoc($offers_res)) $offers_arr[] = $r;
$disc_res = mysqli_query($conn, "SELECT * FROM jeweller_discounts WHERE jeweller_id=$jid");
$disc     = $disc_res && mysqli_num_rows($disc_res) ? mysqli_fetch_assoc($disc_res) : ['d5'=>0,'d10'=>0,'d20'=>0];
$total_designs  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM jeweller_designs WHERE jeweller_id=$jid"))['c'];
$total_orders   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders WHERE jeweller_id=$jid"))['c'];
$total_earnings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_price),0) AS s FROM orders WHERE jeweller_id=$jid"))['s'];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>💎 Dashboard – <?php echo htmlspecialchars($jname); ?></title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#fdf6e3,#fff8f0,#fdf6e3);min-height:100vh;}

/* NAVBAR */
.navbar{display:flex;justify-content:space-between;align-items:center;padding:14px 40px;background:#fff;box-shadow:0 2px 12px rgba(212,175,55,0.15);border-bottom:2px solid rgba(212,175,55,0.2);position:sticky;top:0;z-index:100;}
.logo{font-size:20px;font-weight:700;color:#b8860b;}
.nav-links{display:flex;align-items:center;gap:6px;}
.nav-link{text-decoration:none;color:#666;font-size:13px;font-weight:500;padding:7px 14px;border-radius:20px;transition:.2s;}
.nav-link:hover{background:#fdf0c0;color:#b8860b;}
.nav-link.active{background:linear-gradient(135deg,#d4af37,#f0c040);color:#fff;}

/* STATS */
.stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;padding:20px 40px 0;max-width:1300px;margin:0 auto;}
.stat-card{background:#fff;border-radius:16px;box-shadow:0 4px 20px rgba(212,175,55,0.12);border:1px solid rgba(212,175,55,0.2);padding:20px 24px;display:flex;align-items:center;gap:16px;}
.stat-icon{font-size:34px;}
.stat-info .s-label{font-size:12px;color:#aaa;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;}
.stat-info .s-value{font-size:26px;font-weight:800;color:#b8860b;margin-top:2px;}

/* MAIN */
.main{display:grid;grid-template-columns:360px 1fr;gap:24px;padding:24px 40px;max-width:1300px;margin:0 auto;}

/* FORM CARD */
.form-card{background:#fff;border-radius:18px;box-shadow:0 4px 24px rgba(212,175,55,0.15);border:1px solid rgba(212,175,55,0.25);padding:24px;height:fit-content;position:sticky;top:80px;}
.form-card h2{font-size:17px;font-weight:700;color:#b8860b;margin-bottom:18px;padding-bottom:12px;border-bottom:2px solid rgba(212,175,55,0.2);}
.field{margin-bottom:12px;}
.field label{font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:4px;}
.field input,.field select{width:100%;padding:10px 12px;border-radius:9px;border:1.5px solid #eee;outline:none;font-size:13px;font-family:'Poppins',sans-serif;background:#fafafa;transition:.2s;}
.field input:focus,.field select:focus{border-color:#d4af37;background:#fff;}
.field input[type=file]{padding:8px;background:#fff8e8;border-color:rgba(212,175,55,0.3);}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:10px;}
.btn-add{width:100%;padding:12px;border:none;border-radius:10px;background:linear-gradient(135deg,#d4af37,#f0c040);color:#fff;font-size:14px;font-weight:700;cursor:pointer;font-family:'Poppins',sans-serif;margin-top:6px;box-shadow:0 4px 14px rgba(212,175,55,0.35);transition:.2s;}
.btn-add:hover{transform:translateY(-2px);}
.alert{padding:10px 14px;border-radius:9px;font-size:13px;margin-bottom:14px;}
.alert.success{background:#e8f8e8;color:#2a7a2a;border:1px solid #b2e0b2;}
.alert.error{background:#fff0f0;color:#c00;border:1px solid #fcc;}

/* DESIGNS */
.right-col h2{font-size:17px;font-weight:700;color:#b8860b;margin-bottom:16px;}
.designs-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;}
.design-card{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,0.07);border:1px solid rgba(212,175,55,0.15);transition:.25s;}
.design-card:hover{transform:translateY(-4px);box-shadow:0 8px 24px rgba(212,175,55,0.2);}
.design-card img{width:100%;height:140px;object-fit:cover;display:block;}
.dc-body{padding:10px 12px;}
.dc-name{font-size:13px;font-weight:600;color:#333;margin-bottom:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.dc-meta{font-size:11px;color:#aaa;margin-bottom:4px;}
.dc-price{font-size:14px;font-weight:700;color:#b8860b;margin-bottom:8px;}
.dc-actions{display:flex;gap:6px;}
.btn-edit-c{flex:1;padding:6px;border-radius:7px;background:#fff8e0;color:#b8860b;font-size:12px;font-weight:600;cursor:pointer;border:1px solid rgba(212,175,55,0.3);font-family:'Poppins',sans-serif;}
.btn-edit-c:hover{background:#d4af37;color:#fff;}
.btn-del-c{flex:1;padding:6px;border-radius:7px;background:#fff0f0;color:#c00;font-size:12px;font-weight:600;cursor:pointer;border:1px solid #fcc;font-family:'Poppins',sans-serif;text-decoration:none;display:flex;align-items:center;justify-content:center;}
.btn-del-c:hover{background:#c00;color:#fff;}
.no-designs{grid-column:1/-1;text-align:center;padding:40px;color:#bbb;}
.no-designs span{font-size:40px;display:block;margin-bottom:8px;}

/* MODAL */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:999;align-items:center;justify-content:center;}
.modal-overlay.open{display:flex;}
.modal-box{background:#fff;border-radius:18px;padding:28px;width:440px;max-width:95%;box-shadow:0 20px 60px rgba(0,0,0,0.2);border:1px solid rgba(212,175,55,0.3);}
.modal-box h3{font-size:16px;font-weight:700;color:#b8860b;margin-bottom:18px;}
.modal-btns{display:flex;gap:10px;margin-top:16px;}
.btn-save{flex:1;padding:11px;background:linear-gradient(135deg,#d4af37,#f0c040);color:#fff;border:none;border-radius:9px;font-size:14px;font-weight:700;cursor:pointer;font-family:'Poppins',sans-serif;}
.btn-cancel{flex:1;padding:11px;background:#f0f0f0;color:#555;border:none;border-radius:9px;font-size:14px;font-weight:600;cursor:pointer;font-family:'Poppins',sans-serif;}

@media(max-width:900px){.main{grid-template-columns:1fr;padding:16px;}.form-card{position:static;}.designs-grid{grid-template-columns:repeat(2,1fr);}.stats-row{grid-template-columns:1fr;padding:16px 16px 0;}}
@media(max-width:500px){.designs-grid{grid-template-columns:1fr;}.navbar{padding:12px 16px;}.field-row{grid-template-columns:1fr;}}

/* TABS */
.tabs{display:flex;gap:4px;background:#fff;padding:6px;border-radius:12px;box-shadow:0 2px 10px rgba(212,175,55,0.1);width:fit-content;margin:20px 40px 0;}
.tab-btn{padding:9px 22px;border:none;border-radius:9px;font-size:14px;font-weight:600;cursor:pointer;font-family:'Poppins',sans-serif;background:transparent;color:#888;transition:.2s;}
.tab-btn.active{background:linear-gradient(135deg,#d4af37,#f0c040);color:#fff;}
.tab-btn:hover:not(.active){background:#fdf0c0;color:#b8860b;}
.tab-pane{display:none;}.tab-pane.active{display:block;}

/* OFFERS */
.offers-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:16px;}
.offer-card{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,0.07);border:1px solid rgba(212,175,55,0.15);transition:.25s;}
.offer-card:hover{transform:translateY(-4px);}
.offer-card img{width:100%;height:160px;object-fit:cover;display:block;}
.offer-card video{width:100%;height:160px;object-fit:cover;display:block;}
.offer-body{padding:10px 12px;display:flex;justify-content:space-between;align-items:center;}
.offer-title{font-size:13px;font-weight:600;color:#333;}
.offer-type{font-size:10px;background:#fff8e0;color:#b8860b;padding:2px 8px;border-radius:10px;font-weight:600;}
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">💎 <?php echo htmlspecialchars($jname); ?></div>
    <div class="nav-links">
        <a href="j_dashboard.php" class="nav-link active">Dashboard</a>
        <a href="j_chat_list.php" class="nav-link">💬 Chats</a>
        <a href="customer_uploads.php?jid=<?php echo $jid; ?>" class="nav-link">📸 Uploads</a>
        <a href="jweller_orders.php" class="nav-link">📦 Orders</a>
        <a href="j_logout.php" class="nav-link">Logout</a>
    </div>
</div>

<!-- STATS -->
<div class="stats-row">
    <div class="stat-card"><div class="stat-icon">💎</div><div class="stat-info"><div class="s-label">Total Designs</div><div class="s-value"><?php echo $total_designs; ?></div></div></div>
    <div class="stat-card"><div class="stat-icon">📦</div><div class="stat-info"><div class="s-label">Total Orders</div><div class="s-value"><?php echo $total_orders; ?></div></div></div>
    <div class="stat-card"><div class="stat-icon">💰</div><div class="stat-info"><div class="s-label">Total Earnings</div><div class="s-value">₹<?php echo number_format($total_earnings); ?></div></div></div>
</div>

<!-- TABS -->
<div class="tabs">
    <button class="tab-btn <?php echo $active_tab==='designs'?'active':''; ?>" onclick="switchTab('designs',this)">🖼️ Designs</button>
    <button class="tab-btn <?php echo $active_tab==='offers'?'active':''; ?>" onclick="switchTab('offers',this)">🎁 Offers</button>
</div>

<div class="main">

    <!-- ADD FORM (left col) -->
    <div class="form-card">

        <!-- DESIGNS FORM -->
        <div id="form-designs" style="<?php echo $active_tab==='offers'?'display:none':''; ?>">
        <h2>➕ Add Jewellery</h2>
        <?php if($msg && $active_tab!=='offers'): ?><div class="alert <?php echo $msg_type; ?>"><?php echo $msg; ?></div><?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="field"><label>Upload Image</label><input type="file" name="image" accept="image/*" required></div>
            <div class="field"><label>Jewellery Name</label><input type="text" name="jewellery_name" placeholder="e.g. Gold Necklace" required></div>
            <div class="field-row">
                <div class="field"><label>Type</label>
                    <select name="jewellery_type" required>
                        <option value="">Select</option>
                        <option value="necklace">Necklace</option><option value="earrings">Earrings</option>
                        <option value="ring">Ring</option><option value="braselate">Bracelet</option>
                        <option value="chain">Chain</option><option value="kada">Kada</option>
                        <option value="bangles">Bangles</option><option value="enclate">Anklets</option>
                        <option value="watch">Watch</option><option value="payal">Payal</option>
                        <option value="mangalsutra">Mangalsutra</option>
                    </select>
                </div>
                <div class="field"><label>Metal</label>
                    <select name="material" required>
                        <option value="">Select</option>
                        <option value="gold">Gold</option><option value="silver">Silver</option>
                        <option value="rose gold">Rose Gold</option><option value="diamond">Diamond</option>
                    </select>
                </div>
            </div>
            <div class="field-row">
                <div class="field"><label>Gender</label>
                    <select name="gender" required>
                        <option value="">Select</option>
                        <option value="women">Women</option><option value="men">Men</option><option value="children">Children</option>
                    </select>
                </div>
                <div class="field"><label>Occasion</label>
                    <select name="occasion" required>
                        <option value="">Select</option>
                        <option value="wedding">Wedding</option><option value="party">Party</option><option value="simple">Simple</option>
                    </select>
                </div>
            </div>
            <div class="field"><label>Price (₹)</label><input type="number" name="price" placeholder="Enter price" required></div>
            <button type="submit" name="add_jewellery" class="btn-add">+ Add Jewellery</button>
        </form>
        </div>

        <!-- OFFERS FORM -->
        <div id="form-offers" style="<?php echo $active_tab==='designs'?'display:none':''; ?>">
        <h2>🎁 Add Offer</h2>
        <?php if($msg && $active_tab==='offers'): ?><div class="alert <?php echo $msg_type; ?>"><?php echo $msg; ?></div><?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="field">
                <label>Offer Label</label>
                <select name="offer_title" required style="width:100%;padding:10px 12px;border-radius:9px;border:1.5px solid #eee;outline:none;font-size:13px;font-family:'Poppins',sans-serif;background:#fafafa;">
                    <option value="">Select Discount Label</option>
                    <option value="🏷️ 5% OFF on orders above ₹10,00,000">🏷️ 5% OFF on orders above ₹10,00,000</option>
                    <option value="🏷️ 10% OFF on orders above ₹20,00,000">🏷️ 10% OFF on orders above ₹20,00,000</option>
                    <option value="🏷️ 20% OFF on orders above ₹40,00,000">🏷️ 20% OFF on orders above ₹40,00,000</option>
                </select>
            </div>
            <div class="field"><label>Upload Image or Video</label><input type="file" name="offer_file" accept="image/*,video/*" required></div>
            <p style="font-size:11px;color:#aaa;margin-bottom:10px;">Supports JPG, PNG, MP4, WebM. This will show on your jeweller page.</p>
            <button type="submit" name="add_offer" class="btn-add">📤 Upload Offer</button>
        </form>

        <!-- DISCOUNT SETTINGS -->
        <div style="margin-top:22px;padding-top:18px;border-top:2px solid rgba(212,175,55,0.2);">
            <h2 style="margin-bottom:14px;">🏷️ Discount Settings</h2>
            <p style="font-size:12px;color:#888;margin-bottom:14px;">Enable discounts for customers based on order amount. Active discounts apply automatically at checkout.</p>
            <form method="POST">
                <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:14px;">
                    <label style="display:flex;align-items:center;gap:10px;padding:12px;background:#fffbf0;border-radius:10px;border:1.5px solid <?php echo $disc['d5']?'#d4af37':'#eee'; ?>;cursor:pointer;">
                        <input type="checkbox" name="d5" value="1" <?php echo $disc['d5']?'checked':''; ?> style="width:18px;height:18px;accent-color:#d4af37;">
                        <div>
                            <div style="font-size:14px;font-weight:700;color:#b8860b;">5% OFF</div>
                            <div style="font-size:11px;color:#888;">On orders above ₹10,00,000</div>
                        </div>
                    </label>
                    <label style="display:flex;align-items:center;gap:10px;padding:12px;background:#fffbf0;border-radius:10px;border:1.5px solid <?php echo $disc['d10']?'#d4af37':'#eee'; ?>;cursor:pointer;">
                        <input type="checkbox" name="d10" value="1" <?php echo $disc['d10']?'checked':''; ?> style="width:18px;height:18px;accent-color:#d4af37;">
                        <div>
                            <div style="font-size:14px;font-weight:700;color:#b8860b;">10% OFF</div>
                            <div style="font-size:11px;color:#888;">On orders above ₹20,00,000</div>
                        </div>
                    </label>
                    <label style="display:flex;align-items:center;gap:10px;padding:12px;background:#fffbf0;border-radius:10px;border:1.5px solid <?php echo $disc['d20']?'#d4af37':'#eee'; ?>;cursor:pointer;">
                        <input type="checkbox" name="d20" value="1" <?php echo $disc['d20']?'checked':''; ?> style="width:18px;height:18px;accent-color:#d4af37;">
                        <div>
                            <div style="font-size:14px;font-weight:700;color:#b8860b;">20% OFF</div>
                            <div style="font-size:11px;color:#888;">On orders above ₹40,00,000</div>
                        </div>
                    </label>
                </div>
                <button type="submit" name="save_discounts" class="btn-add">💾 Save Discount Settings</button>
            </form>
        </div>
        </div>

    </div>

    <!-- RIGHT COL -->
    <div class="right-col">

        <!-- DESIGNS PANE -->
        <div id="pane-designs" style="<?php echo $active_tab==='offers'?'display:none':''; ?>">
        <h2>🖼️ Your Designs <span id="designCount" style="font-size:13px;color:#aaa;font-weight:400;"></span></h2>
        <div style="display:flex;gap:10px;margin-bottom:16px;flex-wrap:wrap;">
            <input type="text" id="searchDesign" placeholder="🔍 Search by name..." oninput="filterDesigns()" style="flex:1;min-width:160px;padding:9px 14px;border-radius:9px;border:1.5px solid #eee;outline:none;font-size:13px;font-family:'Poppins',sans-serif;">
            <select id="filterMetal" onchange="filterDesigns()" style="padding:9px 12px;border-radius:9px;border:1.5px solid #eee;outline:none;font-size:13px;font-family:'Poppins',sans-serif;">
                <option value="">All Metals</option><option value="gold">Gold</option><option value="silver">Silver</option><option value="rose gold">Rose Gold</option><option value="diamond">Diamond</option>
            </select>
            <select id="filterGender" onchange="filterDesigns()" style="padding:9px 12px;border-radius:9px;border:1.5px solid #eee;outline:none;font-size:13px;font-family:'Poppins',sans-serif;">
                <option value="">All Genders</option><option value="women">Women</option><option value="men">Men</option><option value="children">Children</option>
            </select>
            <select id="filterOccasion" onchange="filterDesigns()" style="padding:9px 12px;border-radius:9px;border:1.5px solid #eee;outline:none;font-size:13px;font-family:'Poppins',sans-serif;">
                <option value="">All Occasions</option><option value="wedding">Wedding</option><option value="party">Party</option><option value="simple">Simple</option>
            </select>
        </div>
        <div class="designs-grid" id="designsGrid">
        <?php if (mysqli_num_rows($designs_res) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($designs_res)): ?>
            <div class="design-card"
                data-name="<?php echo strtolower(htmlspecialchars($row['jewellery_name'])); ?>"
                data-metal="<?php echo strtolower(htmlspecialchars($row['metal_type'])); ?>"
                data-gender="<?php echo strtolower(htmlspecialchars($row['Gender'])); ?>"
                data-occasion="<?php echo strtolower(htmlspecialchars($row['occasion'])); ?>">
                <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="">
                <div class="dc-body">
                    <div class="dc-name"><?php echo htmlspecialchars($row['jewellery_name']); ?></div>
                    <div class="dc-meta"><?php echo htmlspecialchars($row['metal_type']); ?> · <?php echo htmlspecialchars($row['Gender']); ?> · <?php echo htmlspecialchars($row['occasion']); ?></div>
                    <div class="dc-price">₹<?php echo number_format($row['price']); ?></div>
                    <div class="dc-actions">
                        <button class="btn-edit-c" onclick="openEdit(<?php echo $row['design_id']; ?>,'<?php echo addslashes($row['jewellery_name']); ?>','<?php echo addslashes($row['jewellery_type']); ?>','<?php echo addslashes($row['metal_type']); ?>','<?php echo addslashes($row['Gender']); ?>','<?php echo addslashes($row['occasion']); ?>',<?php echo $row['price']; ?>)">✏️ Edit</button>
                        <a class="btn-del-c" href="?delete_design=<?php echo $row['design_id']; ?>" onclick="return confirm('Delete this design?')">🗑️ Delete</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-designs"><span>💎</span>No designs yet.</div>
        <?php endif; ?>
        </div>
        </div>

        <!-- OFFERS PANE -->
        <div id="pane-offers" style="<?php echo $active_tab==='designs'?'display:none':''; ?>">
            <h2>🎁 Your Offers <span style="font-size:13px;color:#aaa;font-weight:400;">(<?php echo count($offers_arr); ?> total)</span></h2>
            <?php if($msg && $active_tab==='offers'): ?><div class="alert <?php echo $msg_type; ?>" style="margin-bottom:14px;"><?php echo $msg; ?></div><?php endif; ?>
            <?php if(empty($offers_arr)): ?>
                <div class="no-designs"><span>🎁</span>No offers yet. Add your first offer using the form on the left!</div>
            <?php else: ?>
            <div class="offers-grid">
                <?php foreach($offers_arr as $of): ?>
                <div class="offer-card">
                    <?php if($of['type']==='video'): ?>
                        <video src="videos/<?php echo htmlspecialchars($of['filename']); ?>" muted loop autoplay></video>
                    <?php else: ?>
                        <img src="offer_media/<?php echo htmlspecialchars($of['filename']); ?>" alt="">
                    <?php endif; ?>
                    <div class="offer-body">
                        <div>
                            <div class="offer-title"><?php echo htmlspecialchars($of['title'] ?: 'Offer'); ?></div>
                            <span class="offer-type"><?php echo strtoupper($of['type']); ?></span>
                        </div>
                        <div style="display:flex;gap:6px;align-items:center;">
                            <button class="btn-edit-c" style="padding:5px 10px;font-size:11px;" onclick="openEditOffer(<?php echo $of['id']; ?>,'<?php echo addslashes($of['title']); ?>');">✏️ Edit</button>
                            <a href="?tab=offers&delete_offer=<?php echo $of['id']; ?>" onclick="return confirm('Delete this offer?')" class="btn-del-c" style="padding:5px 10px;font-size:11px;">🗑️ Delete</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- EDIT OFFER MODAL -->
<div class="modal-overlay" id="editOfferModal">
    <div class="modal-box">
        <h3>✏️ Edit Offer Label</h3>
        <form method="POST">
            <input type="hidden" name="edit_offer" value="1">
            <input type="hidden" name="offer_id" id="edit_offer_id">
            <div class="field">
                <label>Offer Label</label>
                <select name="edit_offer_title" id="edit_offer_title" required style="width:100%;padding:10px 12px;border-radius:9px;border:1.5px solid #eee;outline:none;font-size:13px;font-family:'Poppins',sans-serif;">
                    <option value="🏷️ 5% OFF on orders above ₹10,00,000">🏷️ 5% OFF on orders above ₹10,00,000</option>
                    <option value="🏷️ 10% OFF on orders above ₹20,00,000">🏷️ 10% OFF on orders above ₹20,00,000</option>
                    <option value="🏷️ 20% OFF on orders above ₹40,00,000">🏷️ 20% OFF on orders above ₹40,00,000</option>
                </select>
            </div>
            <div class="modal-btns">
                <button type="submit" class="btn-save">Save</button>
                <button type="button" class="btn-cancel" onclick="closeEditOffer()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT DESIGN MODAL -->
<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <h3>✏️ Edit Design</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="edit_design" value="1">
            <input type="hidden" name="design_id"   id="edit_id">
            <div class="field"><label>Name</label><input type="text" name="e_name" id="edit_name" required></div>
            <div class="field-row">
                <div class="field"><label>Type</label>
                    <select name="e_type" id="edit_type">
                        <option value="necklace">Necklace</option><option value="earrings">Earrings</option>
                        <option value="ring">Ring</option><option value="braselate">Bracelet</option>
                        <option value="chain">Chain</option><option value="kada">Kada</option>
                        <option value="bangles">Bangles</option><option value="enclate">Anklets</option>
                        <option value="watch">Watch</option><option value="payal">Payal</option>
                        <option value="mangalsutra">Mangalsutra</option>
                    </select>
                </div>
                <div class="field"><label>Metal</label>
                    <select name="e_metal" id="edit_metal">
                        <option value="gold">Gold</option><option value="silver">Silver</option>
                        <option value="rose gold">Rose Gold</option><option value="diamond">Diamond</option>
                    </select>
                </div>
            </div>
            <div class="field-row">
                <div class="field"><label>Gender</label>
                    <select name="e_gender" id="edit_gender">
                        <option value="women">Women</option><option value="men">Men</option><option value="children">Children</option>
                    </select>
                </div>
                <div class="field"><label>Occasion</label>
                    <select name="e_occasion" id="edit_occasion">
                        <option value="wedding">Wedding</option><option value="party">Party</option><option value="simple">Simple</option>
                    </select>
                </div>
            </div>
            <div class="field"><label>Price (₹)</label><input type="number" name="e_price" id="edit_price" required></div>
            <div class="field"><label>New Image (optional)</label><input type="file" name="e_image" accept="image/*"></div>
            <div class="modal-btns">
                <button type="submit" class="btn-save">Save Changes</button>
                <button type="button" class="btn-cancel" onclick="closeEdit()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditOffer(id, title){
    document.getElementById('edit_offer_id').value = id;
    const sel = document.getElementById('edit_offer_title');
    // Try to match existing title to dropdown option
    for(let i=0;i<sel.options.length;i++){
        if(sel.options[i].value === title){ sel.selectedIndex=i; break; }
    }
    document.getElementById('editOfferModal').classList.add('open');
}
function closeEditOffer(){
    document.getElementById('editOfferModal').classList.remove('open');
}
document.getElementById('editOfferModal').addEventListener('click', function(e){
    if(e.target===this) closeEditOffer();
});

function openEdit(id, name, type, metal, gender, occasion, price){
    document.getElementById('edit_id').value       = id;
    document.getElementById('edit_name').value     = name;
    document.getElementById('edit_type').value     = type;
    document.getElementById('edit_metal').value    = metal;
    document.getElementById('edit_gender').value   = gender;
    document.getElementById('edit_occasion').value = occasion;
    document.getElementById('edit_price').value    = price;
    document.getElementById('editModal').classList.add('open');
}
function closeEdit(){
    document.getElementById('editModal').classList.remove('open');
}
document.getElementById('editModal').addEventListener('click', function(e){
    if(e.target === this) closeEdit();
});

function filterDesigns(){
    const search   = document.getElementById('searchDesign').value.toLowerCase();
    const metal    = document.getElementById('filterMetal').value.toLowerCase();
    const gender   = document.getElementById('filterGender').value.toLowerCase();
    const occasion = document.getElementById('filterOccasion').value.toLowerCase();
    const cards    = document.querySelectorAll('#designsGrid .design-card');
    let visible = 0;
    cards.forEach(card => {
        const ok =
            (!search   || card.dataset.name.includes(search)) &&
            (!metal    || card.dataset.metal === metal) &&
            (!gender   || card.dataset.gender === gender) &&
            (!occasion || card.dataset.occasion === occasion);
        card.style.display = ok ? '' : 'none';
        if(ok) visible++;
    });
    document.getElementById('designCount').textContent = '(' + visible + ' shown)';
}

function switchTab(name, btn){
    document.getElementById('form-designs').style.display  = name==='designs' ? '' : 'none';
    document.getElementById('form-offers').style.display   = name==='offers'  ? '' : 'none';
    document.getElementById('pane-designs').style.display  = name==='designs' ? '' : 'none';
    document.getElementById('pane-offers').style.display   = name==='offers'  ? '' : 'none';
    document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
}
window.addEventListener('DOMContentLoaded', () => {
    const total = document.querySelectorAll('#designsGrid .design-card').length;
    document.getElementById('designCount').textContent = '(' + total + ' total)';
});
</script>
</body>
</html>
