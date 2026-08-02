<?php
include 'db.php';

// 1) Create jewellers table if it does not exist
$sqlTable = "CREATE TABLE IF NOT EXISTS jewellers (
    jeweller_id INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    photo       VARCHAR(100) NOT NULL
) ENGINE=InnoDB";
if (!mysqli_query($conn, $sqlTable)) {
    die('Error creating table: ' . mysqli_error($conn));
}

// 2) Insert 6 sample jewellers (only if table is empty)
$check = mysqli_query($conn, "SELECT COUNT(*) AS c FROM jewellers");
$row   = mysqli_fetch_assoc($check);

if ($row['c'] == 0) {
    $sqlInsert = "INSERT INTO jewellers (name, photo) VALUES
        ('Tanishq',     'j1.jpg'),
        ('Amideep',     'j1.jpg'),
        ('Kalyan',      'j1.jpg'),
        ('Malabar',     'j1.jpg'),
        ('Kalamandir',  'j1.jpg'),
        ('Tribhovandas','j1.jpg')";
    if (!mysqli_query($conn, $sqlInsert)) {
        die('Error inserting data: ' . mysqli_error($conn));
    } else {
        echo '6 jewellers inserted successfully.';
    }
} else {
    echo 'Jewellers table already has data.';
}
?>
