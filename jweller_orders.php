<?php
session_start();
include 'db.php';
$payment_status = isset($_POST['payment_status']) ? $_POST['payment_status'] : 'Pending';
if (!isset($_SESSION['jid'])) {
    header("Location: j_login.php"); exit;
}

$jid = (int)$_SESSION['jid'];

// UPDATE STATUS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $oid    = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $allowed = ['Order Received', 'Order Packed', 'Order Shipped', 'Delivered'];
    if (in_array($status, $allowed)) {
        mysqli_query($conn, "UPDATE orders SET status='$status' WHERE order_id=$oid AND jeweller_id=$jid");
    }
    header("Location: jweller_orders.php"); exit;
}

$res = mysqli_query($conn, "
    SELECT o.order_id, o.customer_id, o.total_price, o.order_date, o.status, 
           IFNULL(o.payment_status, 'Pending') AS payment_status,
           o.address,
           c.name AS customer_name,
           oi.quantity AS item_qty,
           jd.jewellery_name, jd.image, jd.metal_type
    FROM orders o
    JOIN customers c     ON o.customer_id = c.customer_id
    JOIN order_items oi  ON oi.order_id   = o.order_id
    JOIN jeweller_designs jd ON jd.design_id = oi.design_id
    WHERE o.jeweller_id = $jid
    ORDER BY o.order_id DESC
");

$orders = [];
while ($row = mysqli_fetch_assoc($res)) {
    $oid = $row['order_id'];
    if (!isset($orders[$oid])) {
        $orders[$oid] = [
            'order_id'      => $oid,
            'customer_name' => $row['customer_name'],
            'total_price'   => $row['total_price'],
            'order_date'    => $row['order_date'],
            'status'        => $row['status'],
            'payment_status'=> !empty($row['payment_status']) ? $row['payment_status'] : 'Pending', // ✅ FIX
            'address'       => $row['address'],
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

$statuses = ['Order Received', 'Order Packed', 'Order Shipped', 'Delivered'];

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
<title>Customer Orders</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#ffe0f0,#fff3c4);min-height:100vh;}
.topbar{background:#fff;padding:14px 30px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
.topbar h2{font-size:18px;color:#333;}
.topbar a{text-decoration:none;color:#ff2d78;font-size:13px;font-weight:600;}
.wrap{max-width:1000px;margin:30px auto;padding:0 16px;}

.order-card{background:#fff;border-radius:18px;box-shadow:0 6px 20px rgba(0,0,0,0.1);padding:20px 24px;margin-bottom:20px;}
.order-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:10px;}
.order-id{font-size:15px;font-weight:700;color:#333;}
.order-meta{font-size:12px;color:#888;margin-top:2px;}
.status-pill{padding:5px 14px;border-radius:999px;font-size:12px;font-weight:700;}

.items-list{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:16px;}
.item-box{display:flex;align-items:center;gap:10px;background:#fafafa;border-radius:12px;padding:8px 12px;}
.item-box img{width:56px;height:44px;object-fit:cover;border-radius:8px;}
.item-info{font-size:12px;}
.item-info strong{display:block;font-size:13px;}

.order-footer{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;border-top:1px solid #f0f0f0;padding-top:14px;}
.total{font-size:15px;font-weight:700;color:#ff2d78;}
.customer{font-size:13px;color:#555;}

.status-form{display:flex;align-items:center;gap:8px;}
.status-form select{padding:7px 12px;border-radius:8px;border:1.5px solid #ddd;font-size:13px;font-family:'Poppins',sans-serif;outline:none;}
.status-form button{padding:7px 18px;border:none;border-radius:8px;background:#ff2d78;color:#fff;font-size:13px;font-weight:600;cursor:pointer;font-family:'Poppins',sans-serif;}
.status-form button:hover{background:#e6005c;}

.empty{text-align:center;padding:60px 20px;color:#888;font-size:15px;}
</style>
</head>
<body>

<div class="topbar">
    <h2>📦 Customer Orders</h2>
    <a href="j_dashboard.php">← Dashboard</a>
</div>

<div class="wrap">
<?php if (empty($orders)): ?>
    <div class="empty">No orders yet. 📭</div>
<?php else: ?>
    <?php foreach ($orders as $o):
        $sc = $status_colors[$o['status']] ?? ['bg'=>'#eee','color'=>'#333'];
    ?>
    <div class="order-card">
        <div class="order-head">
            <div>
                <div class="order-id">Order #<?php echo $o['order_id']; ?></div>
                <div class="order-meta">📅 <?php echo date('d M Y, h:i A', strtotime($o['order_date'])); ?></div>
            </div>
            <span class="status-pill" style="
    background:<?php echo ($o['payment_status']=='Completed') ? '#d4edda' : '#fff3cd'; ?>;
    color:<?php echo ($o['payment_status']=='Completed') ? '#155724' : '#856404'; ?>;
">
    💳 <?php echo htmlspecialchars($o['payment_status']); ?>
</span>
        </div>

        <div class="items-list">
            <?php foreach ($o['items'] as $item): ?>
            <div class="item-box">
                <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="">
                <div class="item-info">
                    <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                    <?php echo htmlspecialchars($item['metal']); ?> · Qty: <?php echo $item['qty']; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="order-footer">
            <div>
                <div class="customer">👤 <?php echo htmlspecialchars($o['customer_name']); ?></div>
                <?php if(!empty($o['address']) && $o['address'] !== 'Address'): ?>
                <div style="font-size:12px;color:#666;margin-top:4px;">📍 <?php echo htmlspecialchars($o['address']); ?></div>
                <?php endif; ?>
                <div class="total">₹<?php echo number_format($o['total_price']); ?></div>
            </div>
            <form method="POST" class="status-form">
                <input type="hidden" name="order_id" value="<?php echo $o['order_id']; ?>">
                <select name="status">
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?php echo $s; ?>" <?php echo ($o['status']===$s)?'selected':''; ?>>
                            <?php echo $s; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Update</button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>
</body>
</html>
