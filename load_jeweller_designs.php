<?php
include 'db.php';

$jeweller_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$designs = mysqli_query($conn, "SELECT * FROM jeweller_designs WHERE jeweller_id = $jeweller_id");

if (mysqli_num_rows($designs) > 0) {

    echo '<h2>Jewellery Designs</h2>';
    echo '<div class="design-grid">';

    while ($d = mysqli_fetch_assoc($designs)) {
        echo '<div class="design-card">';
        echo '<img src="images/'.$d['image'].'" alt="">';
        echo '<h4>'.$d['jewellery_name'].'</h4>';
        echo '<p>₹'.$d['price'].'</p>';
        echo '</div>';
    }

    echo '</div>';
} else {
    echo '<p>No designs available.</p>';
}
?>
