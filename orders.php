<?php
session_start();
include 'db.php';

if (!isset($_SESSION['jid'])) {
    header("Location: j_login.php");
    exit;
}

$jid = (int)$_SESSION['jid'];

// ---------------- UPDATE STATUS (when Save clicked) -----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $oid    = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql_upd = "UPDATE orders 
                SET status = '$status'
                WHERE order_id = $oid AND jeweller_id = $jid";
    mysqli_query($conn, $sql_upd) or die(mysqli_error($conn));

    header("Location: orders.php");
    exit;
}

// ---------------- LOAD ORDERS FOR THIS JEWELLER -----------------
$sql = "
    SELECT 
        o.order_id,
        o.customer_id,
        o.jeweller_id,
        o.design_id,
        o.quantity,
        o.total_price,
        o.address,
        o.order_date,
        o.status,
        c.name AS customer_name,
        d.jewellery_name,
        d.image,
        d.metal_type
    FROM orders o
    JOIN customers c        ON o.customer_id = c.customer_id
    JOIN jeweller_designs d ON o.design_id   = d.design_id
    WHERE o.jeweller_id = $jid
    ORDER BY o.order_date DESC, o.order_id DESC
";
$res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

$orders = [];
while ($row = mysqli_fetch_assoc($res)) {
    $orders[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Orders</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:linear-gradient(135deg,#ffe0f0,#fff3c4);
            margin:0;
            padding:0;
        }
        .page-wrap{
            max-width:1200px;
            margin:20px auto 40px;
        }
        h2{
            margin:10px 4px 18px;
        }
        .order-card{
            background:#fff;
            border-radius:20px;
            box-shadow:0 10px 25px rgba(0,0,0,0.12);
            padding:18px 22px;
            margin-bottom:18px;
            display:flex;
            align-items:flex-start;
            gap:18px;
        }
        .order-image{
            width:180px;
            height:140px;
            border-radius:14px;
            overflow:hidden;
            background:#f5f5f5;
            flex-shrink:0;
        }
        .order-image img{
            width:100%;
            height:100%;
            object-fit:cover;
            display:block;
        }
        .order-main{
            flex:1;
        }
        .order-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:6px;
        }
        .order-meta{
            font-size:13px;
            color:#777;
            margin-bottom:4px;
        }
        .status-pill{
            padding:4px 10px;
            border-radius:999px;
            background:#ffe6aa;
            color:#a86a00;
            font-size:12px;
            text-transform:capitalize;
        }
        .order-total{
            font-weight:600;
            margin-top:4px;
        }
        .status-form{
            margin-top:8px;
            font-size:13px;
        }
        .status-form select{
            padding:4px 8px;
            border-radius:6px;
            border:1px solid #ccc;
            font-size:13px;
        }
        .status-form button{
            padding:5px 14px;
            border-radius:999px;
            border:none;
            background:#ff2d78;
            color:#fff;
            font-size:13px;
            margin-left:6px;
            cursor:pointer;
        }
    </style>
</head>
<body>

<div class="page-wrap">
    <h2>Customer Orders (Jeweller ID: <?php echo $jid; ?>)</h2>

    <?php if(empty($orders)){ ?>
        <p>No orders yet.</p>
    <?php } else { ?>
        <?php foreach($orders as $o){ ?>
            <div class="order-card">
                <div class="order-image">
                    <img src="images/<?php echo htmlspecialchars($o['image']); ?>" alt="design">
                </div>

                <div class="order-main">
                    <div class="order-header">
                        <div>
                            <div style="font-weight:600;">
                                Order #<?php echo $o['order_id']; ?> – Design #<?php echo $o['design_id']; ?>
                            </div>
                            <div class="order-meta">
                                Customer: <?php echo htmlspecialchars($o['customer_name']); ?>
                                (CID: <?php echo $o['customer_id']; ?>) · Qty: <?php echo $o['quantity']; ?>
                            </div>
                        </div>
                        <span class="status-pill"><?php echo htmlspecialchars($o['status']); ?></span>
                    </div>

                    <div class="order-meta">
                        Jewellery: <?php echo htmlspecialchars($o['jewellery_name']); ?> · 
                        Metal: <?php echo htmlspecialchars($o['metal_type']); ?>
                    </div>
                    <div class="order-meta">
                        Order Date: <?php echo $o['order_date']; ?>
                    </div>
                    <div class="order-total">
                        Order Total: ₹<?php echo number_format($o['total_price']); ?>
                    </div>

                    <!-- status update form with 4 custom options -->
                    <form method="post" class="status-form">
                        <input type="hidden" name="order_id" value="<?php echo $o['order_id']; ?>">
                        Change Status:
                        <select name="status">
                            <option value="pending"   <?php if($o['status']=='pending')   echo 'selected'; ?>>Pending</option>
                            <option value="packing"   <?php if($o['status']=='packing')   echo 'selected'; ?>>Packing</option>
                            <option value="shipping"  <?php if($o['status']=='shipping')  echo 'selected'; ?>>Shipping</option>
                            <option value="completed" <?php if($o['status']=='completed') echo 'selected'; ?>>Completed</option>
                        </select>
                        <button type="submit">Save</button>
                    </form>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</div>

</body>
</html>
