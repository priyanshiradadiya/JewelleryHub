<?php
include 'db.php';
$check = mysqli_query($conn, "SHOW COLUMNS FROM customer_designs LIKE 'status'");
if (mysqli_num_rows($check) === 0) {
    mysqli_query($conn, "ALTER TABLE customer_designs ADD COLUMN status VARCHAR(50) DEFAULT 'Order Received'");
    echo "✅ status column added.";
} else {
    echo "✅ status column already exists.";
}
// set existing ordered rows to Order Received if null
mysqli_query($conn, "UPDATE customer_designs SET status='Order Received' WHERE is_ordered=1 AND (status IS NULL OR status='')");
echo "<br>✅ Done. <a href='admin_dashboard.php'>Go to Dashboard</a>";
?>
