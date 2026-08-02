<?php
include 'db.php';

// Add video column if missing
$check = mysqli_query($conn, "SHOW COLUMNS FROM jewellers LIKE 'video'");
if (mysqli_num_rows($check) === 0) {
    mysqli_query($conn, "ALTER TABLE jewellers ADD COLUMN video VARCHAR(255) DEFAULT NULL");
    echo "✅ video column added.<br>";
} else {
    echo "✅ video column already exists.<br>";
}

// Assign default videos to original 6 jewellers
$defaults = [1=>'2.mp4', 2=>'3.mp4', 3=>'4.mp4', 4=>'5.mp4', 5=>'6.mp4', 6=>'7.mp4'];
foreach ($defaults as $jid => $vid) {
    mysqli_query($conn, "UPDATE jewellers SET video='$vid' WHERE jeweller_id=$jid AND (video IS NULL OR video='')");
}
echo "✅ Default videos assigned to original 6 jewellers.<br>";
echo "<br><a href='admin_dashboard.php'>→ Go to Admin Dashboard</a>";
?>
