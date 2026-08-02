<?php
session_start();
include 'db.php';

if (!isset($_SESSION['jid'])) { header("Location: j_login.php"); exit; }
$jid = (int)$_SESSION['jid'];

// Auto-add columns
foreach(['status'=>"ALTER TABLE customer_designs ADD COLUMN status VARCHAR(50) DEFAULT 'Order Received'",
         'address'=>"ALTER TABLE customer_designs ADD COLUMN address VARCHAR(500) DEFAULT ''",
         'final_amount'=>'ALTER TABLE customer_designs ADD COLUMN final_amount DECIMAL(10,2) DEFAULT 0',
         'payment_done'=>'ALTER TABLE customer_designs ADD COLUMN payment_done TINYINT DEFAULT 0'] as $c=>$s){
    $cr = mysqli_query($conn, "SHOW COLUMNS FROM customer_designs LIKE '$c'");
    if(mysqli_num_rows($cr)===0) mysqli_query($conn, $s);
}

// UPDATE STATUS + AMOUNT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['design_id'], $_POST['status'])) {
    $did    = (int)$_POST['design_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $allowed = ['Order Received','Order Packed','Order Shipped','Delivered'];
    if (in_array($status, $allowed)) {
        $amount_sql = '';
        if ($status === 'Order Packed' && isset($_POST['final_amount']) && $_POST['final_amount'] > 0) {
            $amt = (float)$_POST['final_amount'];
            $amount_sql = ", final_amount=$amt";
        }
        mysqli_query($conn, "UPDATE customer_designs SET status='$status' $amount_sql WHERE design_id=$did AND jeweller_id=$jid");
    }
    header("Location: customer_uploads.php"); exit;
}

$res = mysqli_query($conn, "
    SELECT cd.*, c.name AS customer_name
    FROM customer_designs cd
    JOIN customers c ON cd.customer_id = c.customer_id
    WHERE cd.jeweller_id = $jid AND cd.is_ordered = 1
    ORDER BY cd.design_id DESC
");
$orders = [];
while ($r = mysqli_fetch_assoc($res)) $orders[] = $r;

$statuses = ['Order Received','Order Packed','Order Shipped','Delivered'];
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
<title>Customer Design Orders</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#fdf6e3,#fff8f0);min-height:100vh;}
.topbar{background:#fff;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 2px 8px rgba(184,134,11,0.1);border-bottom:2px solid rgba(212,175,55,0.2);}
.topbar h2{font-size:17px;color:#b8860b;font-weight:700;}
.topbar a{color:#b8860b;text-decoration:none;font-size:13px;font-weight:600;}
.wrap{max-width:1000px;margin:30px auto;padding:0 16px 50px;}
.order-card{background:#fff;border-radius:18px;box-shadow:0 6px 20px rgba(184,134,11,0.1);padding:20px 22px;margin-bottom:20px;border:1px solid rgba(212,175,55,0.15);}
.order-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px;}
.order-id{font-size:15px;font-weight:700;color:#333;}
.order-meta{font-size:12px;color:#888;margin-top:2px;}
.status-pill{padding:5px 14px;border-radius:999px;font-size:12px;font-weight:700;}
.order-body{display:flex;gap:16px;align-items:flex-start;margin-bottom:16px;}
.order-img{width:110px;height:88px;object-fit:cover;border-radius:12px;flex-shrink:0;}
.order-info h4{font-size:14px;font-weight:700;color:#222;margin-bottom:5px;}
.order-info p{font-size:12px;color:#666;margin-bottom:3px;}
.order-price{font-size:15px;font-weight:700;color:#b8860b;margin-top:6px;}
.addr-box{background:#fffbf0;border-radius:8px;padding:8px 12px;font-size:12px;color:#666;margin-top:6px;border:1px solid rgba(212,175,55,0.2);}
.order-footer{display:flex;align-items:flex-start;justify-content:space-between;border-top:1px solid #f0f0f0;padding-top:14px;flex-wrap:wrap;gap:12px;}
.customer-badge{background:#fff8e0;color:#b8860b;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:600;}

/* Payment status */
.payment-paid{display:flex;align-items:center;gap:8px;background:#d4edda;color:#155724;padding:8px 14px;border-radius:10px;font-size:13px;font-weight:700;}
.payment-pending{background:#fff3cd;color:#856404;padding:8px 14px;border-radius:10px;font-size:12px;font-weight:600;}

.status-form{display:flex;flex-direction:column;gap:8px;align-items:flex-end;}
.status-row{display:flex;align-items:center;gap:8px;}
.status-form select{padding:7px 12px;border-radius:8px;border:1.5px solid #ddd;font-size:13px;font-family:'Poppins',sans-serif;outline:none;}
.status-form select:focus{border-color:#d4af37;}
.status-form button{padding:7px 18px;border:none;border-radius:8px;background:linear-gradient(135deg,#d4af37,#f0c040);color:#fff;font-size:13px;font-weight:600;cursor:pointer;font-family:'Poppins',sans-serif;}
.amount-row{display:flex;align-items:center;gap:8px;font-size:13px;color:#555;}
.amount-row input{padding:7px 10px;border-radius:8px;border:1.5px solid #ddd;font-size:13px;font-family:'Poppins',sans-serif;outline:none;width:140px;}
.amount-row input:focus{border-color:#d4af37;}
.amount-hint{font-size:11px;color:#b8860b;font-style:italic;}

.empty{text-align:center;padding:60px 20px;color:#888;font-size:15px;}
.empty span{font-size:48px;display:block;margin-bottom:10px;}
@media(max-width:600px){.order-body{flex-direction:column;}}
</style>
</head>
<body>
<div class="topbar">
    <h2>📸 Customer Design Orders</h2>
    <a href="j_dashboard.php">← Dashboard</a>
</div>
<div class="wrap">
<?php if (empty($orders)): ?>
    <div class="empty"><span>📭</span>No custom design orders yet.</div>
<?php else: ?>
    <?php foreach ($orders as $o):
        $sc = $status_colors[$o['status']] ?? ['bg'=>'#eee','color'=>'#333'];
        $is_packed  = ($o['status'] === 'Order Packed');
        $is_shipped = in_array($o['status'], ['Order Shipped','Delivered']);
        $has_amount = ($o['final_amount'] > 0);
        $is_paid    = ($o['payment_done'] == 1);
    ?>
    <div class="order-card">
        <div class="order-head">
            <div>
                <div class="order-id">Design Order #<?php echo $o['design_id']; ?></div>
                <div class="order-meta">📅 Delivery by: <?php echo date('d M Y', strtotime($o['delivery_date'])); ?></div>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                <?php if($is_paid): ?>
                    <div class="payment-paid">✅ Payment Received</div>
                <?php elseif($has_amount && $is_packed): ?>
                    <div class="payment-pending">⏳ Awaiting Payment</div>
                <?php endif; ?>
                <span class="status-pill" style="background:<?php echo $sc['bg']; ?>;color:<?php echo $sc['color']; ?>">
                    <?php echo htmlspecialchars($o['status']); ?>
                </span>
            </div>
        </div>

        <div class="order-body">
            <img class="order-img" src="uploads/<?php echo htmlspecialchars($o['design_image']); ?>" alt="">
            <div class="order-info">
                <h4><?php echo ucfirst(htmlspecialchars($o['jewellery_type'])); ?> – <?php echo ucfirst(htmlspecialchars($o['material'])); ?></h4>
                <p>Qty: <?php echo $o['quantity']; ?></p>
                <div class="order-price">
                    <?php if($has_amount): ?>
                        Final Amount: ₹<?php echo number_format($o['final_amount'], 2); ?>
                    <?php else: ?>
                        Est. Budget: ₹<?php echo number_format($o['budget']); ?>
                    <?php endif; ?>
                </div>
                <?php if(!empty($o['address'])): ?>
                <div class="addr-box">📍 <?php echo htmlspecialchars($o['address']); ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="order-footer">
            <span class="customer-badge">👤 <?php echo htmlspecialchars($o['customer_name']); ?></span>

            <form method="POST" class="status-form">
                <input type="hidden" name="design_id" value="<?php echo $o['design_id']; ?>">

                <!-- Show amount input only when changing to Order Packed -->
                <div class="amount-row" id="amtRow_<?php echo $o['design_id']; ?>" style="display:<?php echo ($o['status']==='Order Received')?'flex':'none'; ?>">
                    <label>💰 Final Amount ₹</label>
                    <input type="number" name="final_amount" id="amtInput_<?php echo $o['design_id']; ?>"
                           placeholder="e.g. 25000"
                           value="<?php echo $has_amount ? $o['final_amount'] : ''; ?>">
                    <span class="amount-hint">Required when packing</span>
                </div>

                <div class="status-row">
                    <select name="status" onchange="toggleAmtRow(this, <?php echo $o['design_id']; ?>)">
                        <?php foreach ($statuses as $s):
                            // Disable shipping if payment not done
                            $disabled = ($s === 'Order Shipped' && !$is_paid) ? 'disabled' : '';
                        ?>
                            <option value="<?php echo $s; ?>" <?php echo ($o['status']===$s)?'selected':''; ?> <?php echo $disabled; ?>>
                                <?php echo $s; ?><?php echo ($s==='Order Shipped' && !$is_paid)?' (Pay first)':''; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Update</button>
                </div>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>
<script>
function toggleAmtRow(sel, id){
    const row = document.getElementById('amtRow_' + id);
    if(row) row.style.display = (sel.value === 'Order Packed') ? 'flex' : 'none';
}
</script>
</body>
</html>
