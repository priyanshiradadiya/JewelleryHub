<?php
include 'db.php';
$queries = [
    "ALTER TABLE orders ADD COLUMN razorpay_order_id VARCHAR(255) DEFAULT NULL",
    "ALTER TABLE orders ADD COLUMN razorpay_payment_id VARCHAR(255) DEFAULT NULL",
    "ALTER TABLE orders ADD COLUMN razorpay_signature VARCHAR(255) DEFAULT NULL"
];

foreach ($queries as $query) {
    if (mysqli_query($conn, $query)) {
        echo "Executed: $query\n";
    } else {
        echo "Error or already exists: " . mysqli_error($conn) . "\n";
    }
}
?>
