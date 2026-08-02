<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cid'])) {
    header("Location: login.php"); exit;
}

$cid = (int)$_SESSION['cid'];

if (!isset($_GET['jid'])) die("No jeweller selected.");
$jeweller_id = (int)$_GET['jid'];

// Auto-add status column if missing
$col = mysqli_query($conn, "SHOW COLUMNS FROM customer_designs LIKE 'status'");
if (mysqli_num_rows($col) === 0) {
    mysqli_query($conn, "ALTER TABLE customer_designs ADD COLUMN status VARCHAR(50) DEFAULT 'Order Received'");
    mysqli_query($conn, "UPDATE customer_designs SET status='Order Received' WHERE is_ordered=1 AND (status IS NULL OR status='')");
}
// Auto-add address, final_amount, payment_done columns
foreach(['address'=>"ALTER TABLE customer_designs ADD COLUMN address VARCHAR(500) DEFAULT ''", 'final_amount'=>'ALTER TABLE customer_designs ADD COLUMN final_amount DECIMAL(10,2) DEFAULT 0', 'payment_done'=>'ALTER TABLE customer_designs ADD COLUMN payment_done TINYINT DEFAULT 0'] as $c=>$s){
    $cr = mysqli_query($conn, "SHOW COLUMNS FROM customer_designs LIKE '$c'");
    if(mysqli_num_rows($cr)===0) mysqli_query($conn, $s);
}

// Get jeweller name
$jr = mysqli_query($conn, "SELECT name FROM jewellers WHERE jeweller_id=$jeweller_id");
$jeweller = mysqli_fetch_assoc($jr);
$jeweller_name = $jeweller ? htmlspecialchars($jeweller['name']) : 'Jeweller';

// Price calculator
function getApproxPrice($type, $metal, $gram) {
    $metalBase = ['gold'=>4500,'rose gold'=>4700,'silver'=>80,'diamond'=>15000];
    $g   = ($gram=='0-30') ? 20 : (($gram=='31-60') ? 45 : 70);
    $mul = ['necklace'=>1.4,'earrings'=>1.0,'ring'=>0.9,'bracelet'=>1.1,'chain'=>1.2,'cadas'=>1.0,'bangles'=>1.3,'anklets'=>1.0,'nosepin'=>0.4,'armlet'=>1.2];
    return round((($metalBase[$metal] ?? 0) * $g * ($mul[$type] ?? 1)) / 100) * 100;
}

$success = '';
$address_error = '';

if (isset($_POST['submit'])) {
    $type     = mysqli_real_escape_string($conn, $_POST['type']);
    $material = mysqli_real_escape_string($conn, $_POST['material']);
    $gram     = mysqli_real_escape_string($conn, $_POST['gram']);
    $address  = trim($_POST['address'] ?? '');
    $budget   = getApproxPrice($type, $material, $gram);
    $date     = date('Y-m-d', strtotime('+30 days'));

    if ($address === '') {
        $address_error = 'Please enter your delivery address.';
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] !== 0) {
        $success = 'error';
    } else {
        $ext      = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = time() . '_' . rand(1000,9999) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$filename");
        $address_esc = mysqli_real_escape_string($conn, $address);

        mysqli_query($conn, "
            INSERT INTO customer_designs
                (customer_id, jeweller_id, jewellery_type, material, budget, delivery_date, design_image, quantity, is_ordered, status, address)
            VALUES
                ($cid, $jeweller_id, '$type', '$material', '$budget', '$date', '$filename', 1, 1, 'Order Received', '$address_esc')
        ");
        $success = 'ok';
    }
}

// Load orders for this customer + jeweller
// Fetch last used address
$last_addr = '';
$la = mysqli_query($conn, "SELECT address FROM customer_designs WHERE customer_id=$cid AND address!='' ORDER BY design_id DESC LIMIT 1");
if($la && $lr = mysqli_fetch_assoc($la)) $last_addr = $lr['address'];

$res = mysqli_query($conn, "
    SELECT * FROM customer_designs
    WHERE customer_id=$cid AND jeweller_id=$jeweller_id
    ORDER BY design_id DESC
");
$designs = [];
while ($r = mysqli_fetch_assoc($res)) $designs[] = $r;

$steps       = ['Order Received','Order Packed','Order Shipped','Delivered'];
$step_icons  = ['📋','📦','🚚','✅'];
$status_colors = [
    'Order Received' => ['bg'=>'#fff3cd','color'=>'#856404'],
    'Order Packed'   => ['bg'=>'#cfe2ff','color'=>'#084298'],
    'Order Shipped'  => ['bg'=>'#d1ecf1','color'=>'#0c5460'],
    'Delivered'      => ['bg'=>'#d4edda','color'=>'#155724'],
];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Upload Design – <?php echo $jeweller_name; ?></title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#ffe0f0,#fff3c4);min-height:100vh;}

/* Topbar */
.topbar{background:#fff;padding:13px 28px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 2px 10px rgba(0,0,0,0.08);position:sticky;top:0;z-index:10;}
.topbar-left{display:flex;align-items:center;gap:12px;}
.topbar-left a{color:#ff2d78;text-decoration:none;font-size:20px;}
.topbar-left h2{font-size:16px;font-weight:700;color:#222;}
.topbar-left span{font-size:13px;color:#888;}
.topbar-right{display:flex;gap:14px;}
.topbar-right a{color:#ff2d78;text-decoration:none;font-size:13px;font-weight:600;padding:7px 14px;border:1.5px solid #ff2d78;border-radius:20px;}
.topbar-right a:hover{background:#ff2d78;color:#fff;}

.wrap{max-width:860px;margin:30px auto;padding:0 16px 60px;}

/* Alert */
.alert-ok{background:#d4edda;color:#155724;border:1px solid #c3e6cb;border-radius:12px;padding:14px 18px;margin-bottom:20px;font-size:14px;display:flex;align-items:center;gap:10px;}
.alert-err{background:#fff0f0;color:#c00;border:1px solid #fcc;border-radius:12px;padding:14px 18px;margin-bottom:20px;font-size:14px;}

/* Upload card */
.upload-card{background:#fff;border-radius:24px;box-shadow:0 8px 32px rgba(255,45,120,0.1);padding:32px;margin-bottom:36px;border:1.5px solid #ffe0f0;}
.card-header{display:flex;align-items:center;gap:14px;margin-bottom:24px;}
.card-icon{width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,#ff2d78,#ff8fab);display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0;}
.card-header h3{font-size:18px;font-weight:700;color:#222;}
.card-header p{font-size:13px;color:#888;margin-top:2px;}

.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.form-group{display:flex;flex-direction:column;gap:6px;}
.form-group label{font-size:12px;font-weight:700;color:#555;text-transform:uppercase;letter-spacing:0.5px;}
.form-group select{
    padding:12px 14px;border-radius:10px;border:1.5px solid #eee;
    font-size:14px;font-family:'Poppins',sans-serif;outline:none;
    background:#fafafa;color:#333;cursor:pointer;
    appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23999' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat:no-repeat;background-position:right 12px center;
}
.form-group select:focus{border-color:#ff2d78;background:#fff;}

.file-upload-area{
    border:2px dashed #ffb3cc;border-radius:12px;padding:24px;
    text-align:center;cursor:pointer;background:#fff8fb;
    transition:.2s;position:relative;
}
.file-upload-area:hover{border-color:#ff2d78;background:#fff0f5;}
.file-upload-area input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;}
.file-upload-area .upload-icon{font-size:32px;margin-bottom:8px;}
.file-upload-area p{font-size:13px;color:#888;}
.file-upload-area strong{color:#ff2d78;}

.full{grid-column:1/-1;}

.price-preview{background:linear-gradient(135deg,#fff0f5,#fff8fb);border:1.5px solid #ffe0f0;border-radius:12px;padding:14px 18px;display:flex;align-items:center;justify-content:space-between;}
.price-preview span{font-size:13px;color:#888;}
.price-preview strong{font-size:20px;color:#ff2d78;font-weight:800;}

.btn-upload{
    width:100%;padding:14px;border:none;border-radius:12px;
    background:linear-gradient(135deg,#ff2d78,#ff6b9d);
    color:#fff;font-size:16px;font-weight:700;cursor:pointer;
    font-family:'Poppins',sans-serif;letter-spacing:0.3px;
    box-shadow:0 4px 16px rgba(255,45,120,0.35);transition:.2s;
}
.btn-upload:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(255,45,120,0.45);}

/* Section title */
.section-title{font-size:17px;font-weight:700;color:#333;margin-bottom:16px;display:flex;align-items:center;gap:8px;}

/* Order cards */
.order-card{background:#fff;border-radius:20px;box-shadow:0 4px 18px rgba(0,0,0,0.08);padding:20px 22px;margin-bottom:18px;border:1.5px solid #f5f5f5;}
.order-top{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;flex-wrap:wrap;gap:8px;}
.order-num{font-size:14px;font-weight:700;color:#222;}
.order-date{font-size:11px;color:#aaa;margin-top:2px;}
.status-pill{padding:5px 14px;border-radius:999px;font-size:11px;font-weight:700;}

/* Tracker */
.tracker{display:flex;align-items:flex-start;margin-bottom:18px;position:relative;}
.step{display:flex;flex-direction:column;align-items:center;flex:1;position:relative;}
.step:not(:last-child)::after{content:'';position:absolute;top:17px;left:50%;width:100%;height:3px;background:#f0f0f0;z-index:0;}
.step.done:not(:last-child)::after{background:#ff2d78;}
.step-dot{width:34px;height:34px;border-radius:50%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:15px;z-index:1;position:relative;border:2.5px solid #f0f0f0;transition:.3s;}
.step.done .step-dot{background:#ff2d78;border-color:#ff2d78;}
.step.active .step-dot{background:#fff;border-color:#ff2d78;box-shadow:0 0 0 4px rgba(255,45,120,0.15);}
.step-lbl{font-size:9px;color:#bbb;margin-top:6px;text-align:center;font-weight:600;line-height:1.3;}
.step.done .step-lbl,.step.active .step-lbl{color:#ff2d78;}

.order-body{display:flex;gap:14px;align-items:flex-start;}
.order-img{width:88px;height:70px;object-fit:cover;border-radius:12px;flex-shrink:0;border:2px solid #f5f5f5;}
.order-info h4{font-size:14px;font-weight:700;color:#222;margin-bottom:4px;}
.order-info p{font-size:12px;color:#777;margin-bottom:2px;}
.order-price{font-size:16px;font-weight:800;color:#ff2d78;margin-top:6px;}

.empty{text-align:center;padding:40px 20px;color:#bbb;}
.empty span{font-size:48px;display:block;margin-bottom:10px;}

@media(max-width:600px){
    .form-grid{grid-template-columns:1fr;}
    .order-body{flex-direction:column;}
    .topbar-right{display:none;}
}
</style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="topbar">
    <div class="topbar-left">
        <a href="jewellers.php">&#8592;</a>
        <div>
            <h2>Upload Design</h2>
            <span>to <?php echo $jeweller_name; ?></span>
        </div>
    </div>
    <div class="topbar-right">
        <a href="my_orders.php">📦 My Orders</a>
        <a href="home.php">🏠 Home</a>
    </div>
</div>

<div class="wrap">

    <?php if ($success === 'ok'): ?>
    <div class="alert-ok">
        <span style="font-size:22px;">🎉</span>
        <div><strong>Order Placed Successfully!</strong><br>Your design has been sent to <?php echo $jeweller_name; ?>. Track the status below.</div>
    </div>
    <?php elseif ($success === 'error'): ?>
    <div class="alert-err">❌ Please select a valid image file and try again.</div>
    <?php elseif ($address_error): ?>
    <div class="alert-err">❌ <?php echo htmlspecialchars($address_error); ?></div>
    <?php endif; ?>

    <!-- Upload Form -->
    <div class="upload-card">
        <div class="card-header">
            <div class="card-icon">📸</div>
            <div>
                <h3>Upload Your Custom Design</h3>
                <p>Share your design idea — we'll calculate an estimated price for you.</p>
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data" id="uploadForm">
            <div class="form-grid">
                <div class="form-group">
                    <label>Jewellery Type</label>
                    <select name="type" required onchange="calcPrice()">
                        <option value="">Select type</option>
                        <option value="necklace">Necklace</option>
                        <option value="earrings">Earrings</option>
                        <option value="ring">Ring</option>
                        <option value="bracelet">Bracelet</option>
                        <option value="chain">Chain</option>
                        <option value="cadas">Cadas</option>
                        <option value="bangles">Bangles</option>
                        <option value="anklets">Anklets</option>
                        <option value="nosepin">Nosepin</option>
                        <option value="armlet">Armlet</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Metal Type</label>
                    <select name="material" required onchange="calcPrice()">
                        <option value="">Select metal</option>
                        <option value="gold">Gold</option>
                        <option value="rose gold">Rose Gold</option>
                        <option value="silver">Silver</option>
                        <option value="diamond">Diamond</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Approximate Weight</label>
                    <select name="gram" required onchange="calcPrice()">
                        <option value="">Select weight</option>
                        <option value="0-30">0 – 30 gm</option>
                        <option value="31-60">31 – 60 gm</option>
                        <option value="61+">Above 61 gm</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Estimated Price</label>
                    <div class="price-preview">
                        <span>Approx. cost</span>
                        <strong id="priceDisplay">₹ —</strong>
                    </div>
                </div>
                <div class="form-group full">
                    <label>Upload Design Image</label>
                    <div class="file-upload-area" id="dropArea">
                        <input type="file" name="image" accept="image/*" required onchange="showFileName(this)">
                        <div class="upload-icon">🖼️</div>
                        <p id="fileLabel">Tap to choose image or drag & drop<br><strong>JPG, PNG, WEBP supported</strong></p>
                    </div>
                </div>
                <div class="full">
                    <label style="font-size:12px;font-weight:700;color:#555;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px;">📍 Delivery Address</label>
                    <?php if($last_addr): ?>
                    <div style="background:#fff8fb;border:1.5px dashed #ff2d78;border-radius:10px;padding:10px 14px;font-size:13px;color:#333;cursor:pointer;margin-bottom:8px;" onclick="document.getElementById('addrField').value=this.dataset.addr" data-addr="<?php echo htmlspecialchars($last_addr); ?>">
                        <?php echo htmlspecialchars($last_addr); ?> <span style="font-size:11px;color:#ff2d78;font-weight:600;">✓ Click to use</span>
                    </div>
                    <?php endif; ?>
                    <textarea id="addrField" name="address" placeholder="Enter your full delivery address (House No, Street, City, State, Pincode)" rows="3" style="width:100%;padding:10px 12px;border-radius:10px;border:1.5px solid #eee;outline:none;font-size:13px;font-family:'Poppins',sans-serif;resize:vertical;"><?php echo isset($_POST['address'])?htmlspecialchars($_POST['address']):''; ?></textarea>
                </div>
                <div class="full">
                    <button type="submit" name="submit" class="btn-upload">📤 Upload & Place Order</button>
                </div>
            </div>
        </form>
    </div>

    <!-- My Orders with this Jeweller -->
    <div class="section-title">📋 My Orders with <?php echo $jeweller_name; ?></div>

    <?php if (empty($designs)): ?>
        <div class="empty">
            <span>🛍️</span>
            No orders yet. Upload your first design above!
        </div>
    <?php else: ?>
        <?php foreach ($designs as $d):
            $current = array_search($d['status'], $steps);
            $current = ($current === false) ? 0 : $current;
            $sc = $status_colors[$d['status']] ?? ['bg'=>'#eee','color'=>'#333'];
        ?>
        <div class="order-card">
            <div class="order-top">
                <div>
                    <div class="order-num">Order #<?php echo $d['design_id']; ?></div>
                    <div class="order-date">📅 Delivery by <?php echo date('d M Y', strtotime($d['delivery_date'])); ?></div>
                </div>
                <span class="status-pill" style="background:<?php echo $sc['bg']; ?>;color:<?php echo $sc['color']; ?>">
                    <?php echo htmlspecialchars($d['status']); ?>
                </span>
            </div>

            <!-- Progress Tracker -->
            <div class="tracker">
                <?php foreach ($steps as $i => $step): ?>
                <div class="step <?php echo ($i <= $current) ? 'done' : ''; ?> <?php echo ($i === $current) ? 'active' : ''; ?>">
                    <div class="step-dot"><?php echo $step_icons[$i]; ?></div>
                    <div class="step-lbl"><?php echo $step; ?></div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="order-body">
                <img class="order-img" src="uploads/<?php echo htmlspecialchars($d['design_image']); ?>" alt="">
                <div class="order-info">
                    <h4><?php echo ucfirst(htmlspecialchars($d['jewellery_type'])); ?> &nbsp;·&nbsp; <?php echo ucfirst(htmlspecialchars($d['material'])); ?></h4>
                    <p>Qty: <?php echo $d['quantity']; ?></p>
                    <div class="order-price">₹<?php echo number_format($d['budget']); ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<script>
const metalBase = {gold:4500,'rose gold':4700,silver:80,diamond:15000};
const typeMul   = {necklace:1.4,earrings:1.0,ring:0.9,bracelet:1.1,chain:1.2,cadas:1.0,bangles:1.3,anklets:1.0,nosepin:0.4,armlet:1.2};
const gramMap   = {'0-30':20,'31-60':45,'61+':70};

function calcPrice(){
    const type = document.querySelector('[name=type]').value;
    const mat  = document.querySelector('[name=material]').value;
    const gram = document.querySelector('[name=gram]').value;
    if(!type||!mat||!gram){ document.getElementById('priceDisplay').textContent='₹ —'; return; }
    const price = Math.round(((metalBase[mat]||0) * (gramMap[gram]||0) * (typeMul[type]||1)) / 100) * 100;
    document.getElementById('priceDisplay').textContent = '₹ ' + price.toLocaleString('en-IN');
}

function showFileName(input){
    const label = document.getElementById('fileLabel');
    if(input.files && input.files[0]){
        label.innerHTML = '✅ <strong>' + input.files[0].name + '</strong>';
    }
}
</script>
</body>
</html>
