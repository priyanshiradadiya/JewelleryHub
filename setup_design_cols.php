<?php
include 'db.php';
$cols = [
    'address'      => "ALTER TABLE customer_designs ADD COLUMN address VARCHAR(500) DEFAULT ''",
    'final_amount' => "ALTER TABLE customer_designs ADD COLUMN final_amount DECIMAL(10,2) DEFAULT 0",
    'payment_done' => "ALTER TABLE customer_designs ADD COLUMN payment_done TINYINT DEFAULT 0",
];
foreach($cols as $col => $sql){
    $r = mysqli_query($conn, "SHOW COLUMNS FROM customer_designs LIKE '$col'");
    if(mysqli_num_rows($r) === 0){
        mysqli_query($conn, $sql);
        echo "✅ $col column added.<br>";
    } else {
        echo "✅ $col already exists.<br>";
    }
}
echo "<br><a href='j_dashboard.php'>→ Dashboard</a>";
?>
