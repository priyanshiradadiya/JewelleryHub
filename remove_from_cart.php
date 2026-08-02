<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cid'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: cart.php");
    exit;
}

$cart_id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM cart WHERE id = $cart_id");
header("Location: cart.php");
exit;
