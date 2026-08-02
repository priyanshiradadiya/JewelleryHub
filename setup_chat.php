<?php
include 'db.php';

// Step 1: Add sender_type column if missing
$check = mysqli_query($conn, "SHOW COLUMNS FROM messages LIKE 'sender_type'");
if (mysqli_num_rows($check) === 0) {
    mysqli_query($conn, "ALTER TABLE messages ADD COLUMN sender_type ENUM('customer','jeweller') NOT NULL DEFAULT 'customer' AFTER sender_id");
    echo "✅ sender_type column added.<br>";
} else {
    echo "✅ sender_type already exists.<br>";
}

// Step 2: Add receiver_type column if missing
$check2 = mysqli_query($conn, "SHOW COLUMNS FROM messages LIKE 'receiver_type'");
if (mysqli_num_rows($check2) === 0) {
    mysqli_query($conn, "ALTER TABLE messages ADD COLUMN receiver_type ENUM('customer','jeweller') NOT NULL DEFAULT 'jeweller' AFTER receiver_id");
    echo "✅ receiver_type column added.<br>";
} else {
    echo "✅ receiver_type already exists.<br>";
}

// Step 3: Add created_at column if missing
$check3 = mysqli_query($conn, "SHOW COLUMNS FROM messages LIKE 'created_at'");
if (mysqli_num_rows($check3) === 0) {
    mysqli_query($conn, "ALTER TABLE messages ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP");
    echo "✅ created_at column added.<br>";
} else {
    echo "✅ created_at already exists.<br>";
}

// Step 4: Fix ALL existing old messages that have wrong/empty sender_type or receiver_type
// Logic: if sender_id exists in customers table → sender_type = customer, else jeweller
// if receiver_id exists in jewellers table → receiver_type = jeweller, else customer

$fix = mysqli_query($conn, "SELECT id, sender_id, receiver_id FROM messages");
$fixed = 0;
while ($row = mysqli_fetch_assoc($fix)) {
    $sid = (int)$row['sender_id'];
    $rid = (int)$row['receiver_id'];

    // Check if sender is a customer
    $sc = mysqli_query($conn, "SELECT customer_id FROM customers WHERE customer_id = $sid");
    $sender_type = (mysqli_num_rows($sc) > 0) ? 'customer' : 'jeweller';

    // Check if receiver is a jeweller
    $rj = mysqli_query($conn, "SELECT jeweller_id FROM jewellers WHERE jeweller_id = $rid");
    $receiver_type = (mysqli_num_rows($rj) > 0) ? 'jeweller' : 'customer';

    mysqli_query($conn, "UPDATE messages SET sender_type='$sender_type', receiver_type='$receiver_type' WHERE id={$row['id']}");
    $fixed++;
}

echo "✅ Fixed $fixed existing messages with correct sender_type and receiver_type.<br>";

// Step 5: Show current table structure
echo "<br><strong>messages table structure:</strong><br>";
$q = mysqli_query($conn, "DESCRIBE messages");
while ($row = mysqli_fetch_assoc($q)) {
    echo $row['Field'] . " | " . $row['Type'] . " | Default: " . $row['Default'] . "<br>";
}

// Step 6: Show all messages for verification
echo "<br><strong>All messages in DB:</strong><br>";
$all = mysqli_query($conn, "SELECT id, sender_id, sender_type, receiver_id, receiver_type, message FROM messages ORDER BY id ASC");
while ($row = mysqli_fetch_assoc($all)) {
    echo "ID:{$row['id']} | From:{$row['sender_id']}({$row['sender_type']}) → To:{$row['receiver_id']}({$row['receiver_type']}) | {$row['message']}<br>";
}

echo "<br><a href='j_dashboard.php'>Go to Jeweller Dashboard</a> | <a href='home.php'>Go to Home</a>";
?>
