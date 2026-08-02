<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cid'])) {
    header("Location: login.php"); exit;
}

$cid = (int)$_SESSION['cid'];
$cname = htmlspecialchars($_SESSION['cname'] ?? 'Customer');

// Auto-add columns
foreach(['status'=>"ALTER TABLE customer_designs ADD COLUMN status VARCHAR(50) DEFAULT 'Order Received'",'final_amount'=>'ALTER TABLE customer_designs ADD COLUMN final_amount DECIMAL(10,2) DEFAULT 0','payment_done'=>'ALTER TABLE customer_designs ADD COLUMN payment_done TINYINT DEFAULT 0'] as $c=>$s){
    $cr=mysqli_query($conn,"SHOW COLUMNS FROM customer_designs LIKE '$c'");
    if(mysqli_num_rows($cr)===0) mysqli_query($conn,$s);
}

// HANDLE PAYMENT CONFIRMATION
if(isset($_POST['confirm_payment'])){
    $did=(int)$_POST['design_id'];
    mysqli_query($conn,"UPDATE customer_designs SET payment_done=1 WHERE design_id=$did AND customer_id=$cid");
    header("Location: my_orders.php"); exit;
}

// Fetch design orders
$design_orders_res = mysqli_query($conn, "SELECT cd.*, j.name AS jeweller_name FROM customer_designs cd JOIN jewellers j ON j.jeweller_id=cd.jeweller_id WHERE cd.customer_id=$cid AND cd.is_ordered=1 ORDER BY cd.design_id DESC");
$design_orders = [];
while($r=mysqli_fetch_assoc($design_orders_res)) $design_orders[]=$r;

$res = mysqli_query($conn, "
    SELECT o.order_id, o.total_price, o.order_date, o.status,
           j.name AS jeweller_name,
           oi.quantity AS item_qty,
           jd.jewellery_name, jd.image, jd.metal_type
    FROM orders o
    JOIN jewellers j         ON o.jeweller_id  = j.jeweller_id
    JOIN order_items oi      ON oi.order_id    = o.order_id
    JOIN jeweller_designs jd ON jd.design_id   = oi.design_id
    WHERE o.customer_id = $cid
    ORDER BY o.order_id DESC
");

$orders = [];
while ($row = mysqli_fetch_assoc($res)) {
    $oid = $row['order_id'];
    if (!isset($orders[$oid])) {
        $orders[$oid] = [
            'order_id'      => $oid,
            'jeweller_name' => $row['jeweller_name'],
            'total_price'   => $row['total_price'],
            'order_date'    => $row['order_date'],
            'status'        => $row['status'],
            'items'         => []
        ];
    }
    $orders[$oid]['items'][] = [
        'name'  => $row['jewellery_name'],
        'image' => $row['image'],
        'metal' => $row['metal_type'],
        'qty'   => $row['item_qty']
    ];
}

// Status step map
$steps = ['Order Received', 'Order Packed', 'Order Shipped', 'Delivered'];
$step_icons = ['📋', '📦', '🚚', '✅'];

function getStepIndex($status, $steps) {
    $idx = array_search($status, $steps);
    return $idx === false ? 0 : $idx;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Orders – JewelleryHub</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#ffe0f0,#fff3c4);min-height:100vh;}

.topbar{background:#fff;padding:14px 30px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
.topbar h2{font-size:18px;color:#333;}
.topbar a{text-decoration:none;color:#ff2d78;font-size:13px;font-weight:600;}

.wrap{max-width:900px;margin:30px auto;padding:0 16px 40px;}

.order-card{background:#fff;border-radius:20px;box-shadow:0 6px 24px rgba(0,0,0,0.1);padding:22px 26px;margin-bottom:24px;}

.order-head{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;flex-wrap:wrap;gap:8px;}
.order-id{font-size:16px;font-weight:700;color:#222;}
.order-sub{font-size:12px;color:#888;margin-top:3px;}

/* Progress tracker */
.tracker{display:flex;align-items:center;margin-bottom:20px;}
.step{display:flex;flex-direction:column;align-items:center;flex:1;position:relative;}
.step:not(:last-child)::after{
    content:'';position:absolute;top:18px;left:50%;width:100%;height:3px;
    background:#e0e0e0;z-index:0;
}
.step.done:not(:last-child)::after{background:#ff2d78;}
.step-circle{
    width:36px;height:36px;border-radius:50%;background:#e0e0e0;
    display:flex;align-items:center;justify-content:center;
    font-size:16px;z-index:1;position:relative;border:3px solid #e0e0e0;
}
.step.done .step-circle{background:#ff2d78;border-color:#ff2d78;}
.step.active .step-circle{background:#fff;border-color:#ff2d78;box-shadow:0 0 0 3px rgba(255,45,120,0.2);}
.step-label{font-size:10px;color:#aaa;margin-top:6px;text-align:center;font-weight:600;}
.step.done .step-label,.step.active .step-label{color:#ff2d78;}

/* Items */
.items-list{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:16px;}
.item-box{display:flex;align-items:center;gap:10px;background:#fafafa;border-radius:12px;padding:8px 12px;}
.item-box img{width:60px;height:48px;object-fit:cover;border-radius:8px;}
.item-info strong{display:block;font-size:13px;color:#333;}
.item-info span{font-size:11px;color:#888;}

.order-footer{display:flex;justify-content:space-between;align-items:center;border-top:1px solid #f0f0f0;padding-top:14px;flex-wrap:wrap;gap:8px;}
.jeweller-name{font-size:13px;color:#555;}
.jeweller-name strong{color:#333;}
.total{font-size:16px;font-weight:700;color:#ff2d78;}

.empty{text-align:center;padding:80px 20px;color:#888;}
.empty span{font-size:56px;display:block;margin-bottom:12px;}
</style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="topbar">
    <h2>📦 My Orders</h2>
    <a href="home.php">← Back to Home</a>
</div>

<div class="wrap">
<?php if (empty($orders)): ?>
    <div class="empty">
        <span>🛍️</span>
        You haven't placed any orders yet.<br>
        <a href="jewellers.php" style="color:#ff2d78;font-weight:600;">Browse Jewellers →</a>
    </div>
<?php else: ?>
    <?php foreach ($orders as $o):
        $current_step = getStepIndex($o['status'], $steps);
    ?>
    <div class="order-card">
        <div class="order-head">
            <div>
                <div class="order-id">Order #<?php echo $o['order_id']; ?></div>
                <div class="order-sub">📅 <?php echo date('d M Y, h:i A', strtotime($o['order_date'])); ?></div>
            </div>
        </div>

        <!-- Status Tracker -->
        <div class="tracker">
            <?php foreach ($steps as $i => $step): ?>
            <div class="step <?php
                if ($i < $current_step) echo 'done';
                elseif ($i === $current_step) echo 'active done';
            ?>">
                <div class="step-circle"><?php echo $step_icons[$i]; ?></div>
                <div class="step-label"><?php echo $step; ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Items -->
        <div class="items-list">
            <?php foreach ($o['items'] as $item): ?>
            <div class="item-box">
                <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="">
                <div class="item-info">
                    <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                    <span><?php echo htmlspecialchars($item['metal']); ?> · Qty: <?php echo $item['qty']; ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="order-footer">
            <div class="jeweller-name">💎 Jeweller: <strong><?php echo htmlspecialchars($o['jeweller_name']); ?></strong></div>
            <div class="total">₹<?php echo number_format($o['total_price']); ?></div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>
</body>
</html>
