<?php
include 'db.php';

// Receive JSON payload from checkout.php
$data = json_decode(file_get_contents("php://input"), true);

if(isset($data['order_id'])) {
    $order_id = (int)$data['order_id'];
    $status = mysqli_real_escape_string($conn, $data['status']);
    
    if($status === 'Paid' && isset($data['razorpay_payment_id'])) {
        $payment_id = mysqli_real_escape_string($conn, $data['razorpay_payment_id']);
        // Update order status to Paid and save razorpay payment id
        $sql = "UPDATE orders SET payment_status='$status', razorpay_payment_id='$payment_id' WHERE order_id=$order_id";
    } else {
        // Update order status to Failed
        $sql = "UPDATE orders SET payment_status='$status' WHERE order_id=$order_id";
    }

    if(mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid data']);
}
?>
