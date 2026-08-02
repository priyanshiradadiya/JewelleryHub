<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cid'])) {
    header("Location: login.php");
    exit;
}

$cid = (int)$_SESSION['cid'];

// Get cart total
$sql = "SELECT SUM(budget * COALESCE(quantity, 1)) as total 
        FROM customer_designs WHERE customer_id = $cid";
$res = mysqli_query($conn, $sql);
$total_row = mysqli_fetch_assoc($res);
$total = $total_row['total'] ?? 0;
$half_payment = $total / 2;

if (isset($_POST['pay'])) {
    // 1. Create REAL order
    $sql = "INSERT INTO orders (customer_id, total_amount, status) VALUES ($cid, $total, 'pending')";
    mysqli_query($conn, $sql);
    $order_id = mysqli_insert_id($conn); // Get REAL order ID
    
    // 2. Move designs to order_items (ONCE ONLY)
    mysqli_query($conn, "INSERT INTO order_items (order_id, design_id, quantity) 
                        SELECT $order_id, design_id, COALESCE(quantity, 1) 
                        FROM customer_designs WHERE customer_id = $cid");
    
    // 3. Clear cart
    mysqli_query($conn, "DELETE FROM customer_designs WHERE customer_id = $cid");
    
    // 4. Save to jeweller_orders (for jeweller dashboard)
    $sql = "INSERT INTO customer_designs (customer_id, jeweller_id, jewellery_type, material, budget, delivery_date, design_image, quantity) 
            SELECT customer_id, jeweller_id, jewellery_type, material, budget, delivery_date, design_image, quantity 
            FROM order_items oi 
            JOIN customer_designs cd ON oi.design_id = cd.design_id 
            WHERE oi.order_id = $order_id";
    
    header("Location: order_success.php?order_id=$order_id");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment - JewelleryHub</title>
    <style>
        body { font-family: Poppins, Arial, sans-serif; background: linear-gradient(135deg, #ffe0f0, #fff3c4); min-height: 100vh; margin: 0; display: flex; align-items: center; justify-content: center; }
        .box { background: #fff; width: 95%; max-width: 500px; border-radius: 24px; box-shadow: 0 18px 45px rgba(0,0,0,0.25); padding: 30px; text-align: center; }
        .amount { font-size: 32px; font-weight: 700; color: #ff6b6b; margin: 20px 0; }
        .pay-btn { background: linear-gradient(135deg, #ff8f6a, #ff6b6b); color: white; border: none; padding: 16px 40px; border-radius: 50px; font-size: 18px; font-weight: 600; cursor: pointer; margin: 20px 10px; }
        .back-btn { background: #888; color: white; }
        table { width: 100%; margin: 20px 0; background: #f9f9ff; border-radius: 12px; padding: 20px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>🛍️ Secure Payment</h2>
        
        <table>
            <tr><td>Total Amount:</td><td>₹<?php echo number_format($total, 0); ?></td></tr>
            <tr><td style="color: #ff6b6b; font-weight: 600;">Half Payment (50% Advance):</td><td class="amount">₹<?php echo number_format($half_payment, 0); ?></td></tr>
        </table>
        
        <p style="color: #666; margin-bottom: 30px;">
            Balance will be paid on delivery. Secure UPI Payment.
        </p>
        
        <form method="post">
            <button type="submit" name="pay" class="pay-btn">Pay ₹<?php echo number_format($half_payment, 0); ?> Now</button>
        </form>
        
        <a href="cart.php" class="pay-btn back-btn">← Back to Cart</a>
    </div>
</body>
</html>
