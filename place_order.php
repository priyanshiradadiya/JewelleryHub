<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cid'])) {
    header("Location: login.php");
    exit;
}

$cid = (int)$_SESSION['cid'];

// mark all cart designs as ordered
mysqli_query($conn, "
    UPDATE customer_designs 
    SET is_ordered = 1 
    WHERE customer_id = $cid
");

// redirect to payment
header("Location: payment.php");
exit;
