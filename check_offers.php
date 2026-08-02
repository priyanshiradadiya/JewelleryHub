<?php
include 'db.php';
$r = mysqli_query($conn, "SELECT * FROM jeweller_offers ORDER BY id ASC");
while($row = mysqli_fetch_assoc($r)){
    $folder = $row['type']==='video' ? 'videos/' : 'offer_media/';
    $exists = file_exists($folder.$row['filename']) ? '✅ EXISTS' : '❌ MISSING';
    echo "ID:{$row['id']} | JID:{$row['jeweller_id']} | Type:{$row['type']} | File:{$row['filename']} | $exists<br>";
}
?>
