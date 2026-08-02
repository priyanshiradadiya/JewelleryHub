<?php
include 'db.php';
mysqli_query($conn, "DROP TABLE IF EXISTS messages");
mysqli_query($conn, "CREATE TABLE messages (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    sender_id     INT NOT NULL,
    sender_type   ENUM('customer','jeweller') NOT NULL,
    receiver_id   INT NOT NULL,
    receiver_type ENUM('customer','jeweller') NOT NULL,
    message       TEXT NOT NULL,
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
)");
echo "DONE - fresh messages table created. <a href='home.php'>Go Home</a>";
?>
