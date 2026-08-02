<?php
include 'db.php';
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS jeweller_offers (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    jeweller_id INT NOT NULL,
    type        ENUM('image','video') NOT NULL,
    filename    VARCHAR(255) NOT NULL,
    title       VARCHAR(100) DEFAULT '',
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
)");
echo "✅ jeweller_offers table ready. <a href='j_dashboard.php'>Go to Dashboard</a>";
?>
