<?php
session_start();
include 'db.php';

echo "<h3>SESSION DATA:</h3>";
echo "cid = " . ($_SESSION['cid'] ?? 'NOT SET') . "<br>";
echo "cname = " . ($_SESSION['cname'] ?? 'NOT SET') . "<br>";
echo "jid = " . ($_SESSION['jid'] ?? 'NOT SET') . "<br>";
echo "jname = " . ($_SESSION['jname'] ?? 'NOT SET') . "<br>";

echo "<h3>MESSAGES TABLE STRUCTURE:</h3>";
$q = mysqli_query($conn, "DESCRIBE messages");
if(!$q){ echo "ERROR: " . mysqli_error($conn) . "<br>"; }
else {
    while($r = mysqli_fetch_assoc($q)){
        echo $r['Field'] . " | " . $r['Type'] . " | Null:" . $r['Null'] . " | Default:" . $r['Default'] . "<br>";
    }
}

echo "<h3>ALL MESSAGES IN DB:</h3>";
$q2 = mysqli_query($conn, "SELECT * FROM messages ORDER BY id ASC");
if(!$q2){ echo "ERROR: " . mysqli_error($conn) . "<br>"; }
else if(mysqli_num_rows($q2) == 0){ echo "NO MESSAGES FOUND IN TABLE<br>"; }
else {
    while($r = mysqli_fetch_assoc($q2)){
        echo "ID:{$r['id']} | sender_id:{$r['sender_id']} | sender_type:{$r['sender_type']} | receiver_id:{$r['receiver_id']} | receiver_type:{$r['receiver_type']} | msg:{$r['message']} | time:{$r['created_at']}<br>";
    }
}

echo "<h3>ALL CUSTOMERS:</h3>";
$q3 = mysqli_query($conn, "SELECT customer_id, name FROM customers");
while($r = mysqli_fetch_assoc($q3)) echo "ID:{$r['customer_id']} | {$r['name']}<br>";

echo "<h3>ALL JEWELLERS:</h3>";
$q4 = mysqli_query($conn, "SELECT jeweller_id, name FROM jewellers");
while($r = mysqli_fetch_assoc($q4)) echo "ID:{$r['jeweller_id']} | {$r['name']}<br>";
?>
