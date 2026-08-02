<?php
session_start();
include 'db.php';

if (!isset($_SESSION['jcart'])) {
    $_SESSION['jcart'] = [];
}

$jid = isset($_GET['jid']) ? (int)$_GET['jid'] : 0;

// ADD ITEM
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $design_id = (int)$_POST['design_id'];
    $jid = (int)$_POST['jid'];
    if (!isset($_SESSION['jcart'][$design_id])) {
        $_SESSION['jcart'][$design_id] = 1;
    } else {
        $_SESSION['jcart'][$design_id]++;
    }
    header("Location: jcart.php?jid=".$jid); exit;
}

// UPDATE CART
if (isset($_POST['update_cart']) && !isset($_POST['place_order'])) {
    foreach ($_POST['qty'] as $id => $q) {
        $id = (int)$id; $q = (int)$q;
        if ($q <= 0) unset($_SESSION['jcart'][$id]);
        else $_SESSION['jcart'][$id] = $q;
    }
    header("Location: jcart.php?jid=".$jid); exit;
}

if (isset($_POST['go_designs'])) {
    if (isset($_POST['qty'])) {
        foreach ($_POST['qty'] as $id => $q) {
            $_SESSION['jcart'][(int)$id] = (int)$q;
        }
    }
    header("Location: view_designs.php?jid=".$jid); exit;
}

// PLACE ORDER
if (isset($_POST['place_order'])) {
    if (!isset($_SESSION['cid'])) {
        header("Location: login.php"); exit;
    }

    $address = trim($_POST['address'] ?? '');
    if ($address === '') {
        $address_error = 'Please enter your delivery address.';
    } else {

    if (isset($_POST['qty'])) {
        foreach ($_POST['qty'] as $id => $q) {
            $_SESSION['jcart'][(int)$id] = (int)$q;
        }
    }

    if (!empty($_SESSION['jcart'])) {
        $grand_total = 0;
        $total_qty   = 0;
        $customer_id = (int)$_SESSION['cid'];
        $address_esc = mysqli_real_escape_string($conn, $address);

        foreach ($_SESSION['jcart'] as $design_id => $qty) {
            $res = mysqli_query($conn, "SELECT price FROM jeweller_designs WHERE design_id=$design_id");
            if ($row = mysqli_fetch_assoc($res)) {
                $grand_total += $row['price'] * $qty;
                $total_qty   += $qty;
            }
        }

        // Re-apply discount on server side
        $disc_sv = mysqli_query($conn, "SELECT * FROM jeweller_discounts WHERE jeweller_id=$jid");
        $dv = $disc_sv && mysqli_num_rows($disc_sv) ? mysqli_fetch_assoc($disc_sv) : ['d5'=>0,'d10'=>0,'d20'=>0];
        $dpct = 0;
        if ($dv['d20'] && $grand_total >= 4000000) $dpct = 20;
        elseif ($dv['d10'] && $grand_total >= 2000000) $dpct = 10;
        elseif ($dv['d5']  && $grand_total >= 1000000) $dpct = 5;
        $grand_total = round($grand_total * (1 - $dpct/100));

        mysqli_query($conn, "INSERT INTO orders (customer_id, jeweller_id, quantity, total_price, address, order_date, status)
                             VALUES ($customer_id, $jid, $total_qty, $grand_total, '$address_esc', NOW(), 'Order Received')");
        $order_id = mysqli_insert_id($conn);

        foreach ($_SESSION['jcart'] as $design_id => $qty) {
            $res = mysqli_query($conn, "SELECT price FROM jeweller_designs WHERE design_id=$design_id");
            if ($row = mysqli_fetch_assoc($res)) {
                mysqli_query($conn, "INSERT INTO order_items (order_id, design_id, quantity, price)
                                     VALUES ($order_id, $design_id, $qty, {$row['price']})");
            }
        }

        $_SESSION['jcart_total'] = $grand_total;
        $_SESSION['jcart'] = [];
        $_SESSION['current_order_id'] = $order_id;
        header("Location: checkout.php"); exit;
    }
    } // end address check
}

// REMOVE
if (isset($_GET['remove'])) {
    unset($_SESSION['jcart'][(int)$_GET['remove']]);
    header("Location: jcart.php?jid=".$jid); exit;
}

// LOAD CART
$items = [];
$total = 0;
$address_error = $address_error ?? '';

if (!empty($_SESSION['jcart'])) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['jcart'])));
    $res = mysqli_query($conn, "SELECT * FROM jeweller_designs WHERE design_id IN ($ids)");
    while ($row = mysqli_fetch_assoc($res)) {
        $id              = $row['design_id'];
        $qty             = $_SESSION['jcart'][$id];
        $row['qty']      = $qty;
        $row['subtotal'] = $qty * $row['price'];
        $items[]         = $row;
        $total          += $row['subtotal'];
    }
}

// Fetch last used address for suggestion
$last_address = '';
if (isset($_SESSION['cid'])) {
    $cid_tmp = (int)$_SESSION['cid'];
    $addr_res = mysqli_query($conn, "SELECT address FROM orders WHERE customer_id=$cid_tmp AND address != '' AND address != 'Address' ORDER BY order_id DESC LIMIT 1");
    if ($addr_res && $ar = mysqli_fetch_assoc($addr_res)) {
        $last_address = $ar['address'];
    }
}

// Fetch jeweller discount settings
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS jeweller_discounts (jeweller_id INT PRIMARY KEY, d5 TINYINT DEFAULT 0, d10 TINYINT DEFAULT 0, d20 TINYINT DEFAULT 0)");
$disc_res = mysqli_query($conn, "SELECT * FROM jeweller_discounts WHERE jeweller_id=$jid");
$disc     = $disc_res && mysqli_num_rows($disc_res) ? mysqli_fetch_assoc($disc_res) : ['d5'=>0,'d10'=>0,'d20'=>0];

// Calculate applicable discount
$discount_pct = 0;
$discount_label = '';
if ($disc['d20'] && $total >= 4000000) {
    $discount_pct = 20; $discount_label = '20% OFF (above ₹40,00,000)';
} elseif ($disc['d10'] && $total >= 2000000) {
    $discount_pct = 10; $discount_label = '10% OFF (above ₹20,00,000)';
} elseif ($disc['d5'] && $total >= 1000000) {
    $discount_pct = 5;  $discount_label = '5% OFF (above ₹10,00,000)';
}
$discount_amount = round($total * $discount_pct / 100);
$final_total     = $total - $discount_amount;
?>
<!DOCTYPE html>
<html>
<head>
<title>My Jewellery Cart</title>
<link rel="stylesheet" href="style.css">
<style>
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#fdf6e3,#fff8f0);min-height:100vh;display:flex;flex-direction:column;}
.page-content{flex:1;display:flex;align-items:flex-start;}
.page-wrap{max-width:1000px;margin:40px auto 60px;background:#fff;border-radius:22px;box-shadow:0 12px 30px rgba(184,134,11,0.15);padding:20px 24px 28px;border:1px solid rgba(212,175,55,0.2);}
h1{font-size:24px;margin-bottom:6px;color:#b8860b;}
table{width:100%;border-collapse:collapse;margin-top:10px;}
th,td{padding:8px 6px;font-size:14px;border-bottom:1px solid #eee;text-align:left;}
th{background:#fffbf0;font-weight:600;color:#b8860b;}
.thumb{width:80px;height:60px;object-fit:cover;border-radius:8px;}
.bottom-bar{display:flex;justify-content:space-between;align-items:center;margin-top:15px;}
.btn{padding:10px 22px;border-radius:999px;border:none;font-weight:600;cursor:pointer;font-size:13px;}
.btn-update{background:#f3f3f3;color:#555;margin-right:8px;}
.btn-place{background:linear-gradient(135deg,#d4af37,#f0c040);color:#fff;box-shadow:0 4px 14px rgba(212,175,55,0.35);}
.btn-place:hover{filter:brightness(1.05);}
input[type=number]{width:60px;padding:4px 6px;border-radius:6px;border:1px solid #ccc;text-align:center;}
.subtotal{font-weight:600;color:#b8860b;}
.empty-cart{text-align:center;padding:40px 20px;color:#666;}

/* DISCOUNT BANNER */
.discount-banner{
    background:linear-gradient(135deg,#d4af37,#f0c040);
    color:#fff;border-radius:14px;padding:16px 20px;
    margin-bottom:16px;display:flex;align-items:center;gap:14px;
    box-shadow:0 4px 16px rgba(212,175,55,0.4);
    animation:bannerPop 0.5s ease-out;
}
@keyframes bannerPop{
    0%{transform:scale(0.8);opacity:0;}
    70%{transform:scale(1.05);}
    100%{transform:scale(1);opacity:1;}
}
.discount-banner .disc-icon{font-size:36px;}
.discount-banner h3{font-size:18px;font-weight:800;margin-bottom:2px;}
.discount-banner p{font-size:13px;opacity:0.9;}

/* CONFETTI */
.confetti-piece{
    position:fixed;width:10px;height:10px;border-radius:2px;
    pointer-events:none;z-index:9999;
    animation:confettiFall linear forwards;
}
@keyframes confettiFall{
    0%{transform:translateY(-20px) rotate(0deg);opacity:1;}
    100%{transform:translateY(100vh) rotate(720deg);opacity:0;}
}

/* ADDRESS */
.address-box{margin-top:20px;background:#fffbf0;border-radius:14px;padding:18px;border:1.5px solid rgba(212,175,55,0.2);}
.address-box h3{font-size:15px;font-weight:700;color:#b8860b;margin-bottom:12px;}
.addr-error{background:#fff0f0;color:#c00;border:1px solid #fcc;border-radius:8px;padding:8px 12px;font-size:13px;margin-bottom:10px;}
.addr-suggestion{margin-bottom:10px;}
.addr-suggestion span{font-size:12px;color:#888;display:block;margin-bottom:6px;}
.addr-prev{background:#fff;border:1.5px dashed #d4af37;border-radius:10px;padding:10px 14px;font-size:13px;color:#333;cursor:pointer;transition:.2s;}
.addr-prev:hover{background:#fffbf0;border-style:solid;}
.addr-prev::after{content:' ✓ Click to use';font-size:11px;color:#b8860b;font-weight:600;}
.address-box textarea{width:100%;padding:10px 12px;border-radius:10px;border:1.5px solid #ddd;outline:none;font-size:13px;font-family:'Poppins',sans-serif;resize:vertical;min-height:70px;transition:.2s;}
.address-box textarea:focus{border-color:#d4af37;background:#fff;}
</style>
</head>
<body>
<div class="page-content">
    <div class="page-wrap">
        <h1>🛒 My Jewellery Cart</h1>
        <?php if($discount_pct > 0): ?>
        <div class="discount-banner">
            <div class="disc-icon">🎉</div>
            <div>
                <h3>Congratulations! You got <?php echo $discount_pct; ?>% OFF!</h3>
                <p>Discount of ₹<?php echo number_format($discount_amount); ?> applied on your order above ₹<?php echo $discount_pct==5?'10,00,000':($discount_pct==10?'20,00,000':'40,00,000'); ?></p>
            </div>
        </div>
        <?php endif; ?>
        <?php if (empty($items)): ?>
            <div class="empty-cart"><p>Your cart is empty 😔</p></div>
        <?php else: ?>
            <form method="post" action="jcart.php?jid=<?php echo $jid; ?>" id="cartForm">
                <input type="hidden" name="jid" value="<?php echo $jid; ?>">
                <table>
                    <tr><th>Design</th><th>Image</th><th>Price</th><th>Qty</th><th>Subtotal</th><th>Remove</th></tr>
                    <?php foreach ($items as $it): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($it['jewellery_name']); ?></td>
                        <td><img src="images/<?php echo $it['image']; ?>" class="thumb"></td>
                        <td>₹<?php echo number_format($it['price']); ?></td>
                        <td><input type="number" name="qty[<?php echo $it['design_id']; ?>]" value="<?php echo $it['qty']; ?>" min="1" class="qty-input" data-price="<?php echo $it['price']; ?>" onchange="updateTotals()"></td>
                        <td class="subtotal" id="sub_<?php echo $it['design_id']; ?>">₹<?php echo number_format($it['subtotal']); ?></td>
                        <td><a href="jcart.php?remove=<?php echo $it['design_id']; ?>&jid=<?php echo $jid; ?>" style="color:#b8860b;font-weight:700;text-decoration:none;font-size:18px;">×</a></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="4"><strong>Subtotal</strong></td>
                        <td class="subtotal" id="cartSubtotal"><strong>₹<?php echo number_format($total); ?></strong></td>
                        <td></td>
                    </tr>
                    <?php if($discount_pct > 0): ?>
                    <tr style="background:#fffbf0;">
                        <td colspan="4" style="color:#b8860b;font-weight:600;">🏷️ Discount (<?php echo $discount_label; ?>)</td>
                        <td style="color:#2a7a2a;font-weight:700;" id="cartDiscount">- ₹<?php echo number_format($discount_amount); ?></td>
                        <td></td>
                    </tr>
                    <tr style="background:#fff8e0;">
                        <td colspan="4"><strong>Final Total</strong></td>
                        <td class="subtotal" id="cartFinal"><strong style="color:#b8860b;">₹<?php echo number_format($final_total); ?></strong></td>
                        <td></td>
                    </tr>
                    <?php else: ?>
                    <?php if($disc['d5'] || $disc['d10'] || $disc['d20']): ?>
                    <tr style="background:#fffbf0;" id="discHintRow">
                        <td colspan="6" style="font-size:12px;color:#b8860b;padding:8px 6px;">
                            💡 This jeweller offers discounts:
                            <?php if($disc['d5']): ?> 5% off above ₹10L <?php endif; ?>
                            <?php if($disc['d10']): ?> | 10% off above ₹20L <?php endif; ?>
                            <?php if($disc['d20']): ?> | 20% off above ₹40L <?php endif; ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php endif; ?>
                </table>
                <div class="bottom-bar">
                    <button type="submit" name="go_designs" class="btn btn-update">Add More Items</button>
                    <button type="button" class="btn btn-place" onclick="showAddress()">Place Order</button>
                </div>

                <!-- ADDRESS SECTION - hidden until Place Order clicked -->
                <div class="address-box" id="addressSection" style="<?php echo $address_error ? 'display:block' : 'display:none'; ?>">
                    <h3>📍 Delivery Address</h3>
                    <?php if($address_error): ?>
                        <div class="addr-error"><?php echo htmlspecialchars($address_error); ?></div>
                    <?php endif; ?>
                    <?php if($last_address): ?>
                        <div class="addr-suggestion">
                            <span>📦 Use previous address?</span>
                            <div class="addr-prev" onclick="useAddress(this)"><?php echo htmlspecialchars($last_address); ?></div>
                        </div>
                    <?php endif; ?>
                    <textarea name="address" id="addressField" placeholder="Enter your full delivery address (House No, Street, City, State, Pincode)" rows="3"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                    <button type="submit" name="place_order" class="btn btn-place" style="width:100%;margin-top:12px;border-radius:10px;">✅ Confirm & Place Order</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
<script>
// 1. Track the discount state
let lastTriggeredPct = <?php echo (int)$discount_pct; ?>;
const discD5  = <?php echo (int)$disc['d5']; ?>;
const discD10 = <?php echo (int)$disc['d10']; ?>;
const discD20 = <?php echo (int)$disc['d20']; ?>;

// 2. Formatting function for Currency
function fmt(n){
    return '₹' + Math.round(n).toLocaleString('en-IN');
}

// 3. The "Cracker" function
const colors = ['#d4af37','#f0c040','#ff6b6b','#4ecdc4','#45b7d1','#96ceb4','#ffeaa7','#dfe6e9','#fd79a8','#6c5ce7'];
function launchConfetti(){
    for(let i=0; i<100; i++){
        setTimeout(()=>{
            const el = document.createElement('div');
            el.className = 'confetti-piece';
            el.style.left = Math.random()*100 + 'vw';
            el.style.top  = '-20px';
            el.style.background = colors[Math.floor(Math.random()*colors.length)];
            el.style.width  = (Math.random()*10+6) + 'px';
            el.style.height = (Math.random()*10+6) + 'px';
            el.style.borderRadius = Math.random()>0.5 ? '50%' : '2px';
            el.style.animationDuration = (Math.random()*2+1.5) + 's';
            document.body.appendChild(el);
            setTimeout(()=>el.remove(), 4000);
        }, i * 25);
    }
}

// 4. Update Totals & Check for Discount
function updateTotals(){
    let subtotal = 0;
    document.querySelectorAll('.qty-input').forEach(inp => {
        const qty   = Math.max(1, parseInt(inp.value) || 1);
        const price = parseFloat(inp.dataset.price);
        const sub   = qty * price;
        subtotal   += sub;
        
        const designId = inp.name.match(/\d+/)[0];
        const cell = document.getElementById('sub_' + designId);
        if(cell) cell.textContent = fmt(sub);
    });

    // Update subtotal display
    const subCell = document.getElementById('cartSubtotal');
    if(subCell) subCell.innerHTML = '<strong>' + fmt(subtotal) + '</strong>';

    // Check which discount is unlocked
    let currentPct = 0;
    if(discD20 && subtotal >= 4000000)      currentPct = 20;
    else if(discD10 && subtotal >= 2000000) currentPct = 10;
    else if(discD5  && subtotal >= 1000000) currentPct = 5;

    // --- POP CRACKERS IF NEW DISCOUNT UNLOCKED ---
    if (currentPct > lastTriggeredPct) {
        launchConfetti();
        // Optional: Alert the user
        // alert("🎉 Amazing! You've unlocked a " + currentPct + "% discount!");
    }
    lastTriggeredPct = currentPct;

    // Update Discount and Final Total displays
    const discAmt  = Math.round(subtotal * currentPct / 100);
    const finalAmt = subtotal - discAmt;

    const discCell  = document.getElementById('cartDiscount');
    const finalCell = document.getElementById('cartFinal');
    
    if(discCell)  discCell.textContent  = '- ' + fmt(discAmt);
    if(finalCell) finalCell.innerHTML   = '<strong style="color:#b8860b">' + fmt(finalAmt) + '</strong>';
}

// 5. Address Helper Functions
function useAddress(el){
    document.getElementById('addressField').value = el.textContent.replace(' ✓ Click to use','').trim();
    el.style.borderStyle = 'solid';
    el.style.background  = '#fffbf0';
}

function showAddress(){
    const sec = document.getElementById('addressSection');
    sec.style.display = 'block';
    sec.scrollIntoView({behavior:'smooth', block:'start'});
    document.getElementById('addressField').focus();
}

// 6. Form Validation
document.addEventListener('DOMContentLoaded', function(){
    const form = document.getElementById('cartForm');
    if(!form) return;

    // Trigger crackers on page load if discount already exists
    if(lastTriggeredPct > 0) launchConfetti();

    form.addEventListener('submit', function(e){
        const btn = document.activeElement;
        if(btn && btn.name === 'place_order'){
            const addr = document.getElementById('addressField').value.trim();
            if(addr === ''){
                e.preventDefault();
                document.getElementById('addressSection').style.display = 'block';
                document.getElementById('addressField').focus();
                alert('Please enter your delivery address.');
            }
        }
    });
});
</script>
</body>
</html>
