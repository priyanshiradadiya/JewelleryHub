<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cid'])) {
    header("Location: login.php");
    exit;
}

$cid      = $_SESSION['cid'];
$type     = $_POST['type'];
$material = $_POST['material'];
$budget   = $_POST['budget'];
$date     = $_POST['date'];
$jid      = isset($_POST['jid']) ? (int)$_POST['jid'] : 0;

$image = $_FILES['image']['name'];
$tmp   = $_FILES['image']['tmp_name'];

if (!empty($image)) {
    move_uploaded_file($tmp, "images/" . $image);
}

$sql = "INSERT INTO customer_designs
        (customer_id,jewellery_type,material,budget,delivery_date,design_image)
        VALUES ('$cid','$type','$material','$budget','$date','$image')";

mysqli_query($conn, $sql);

header("Location: upload_and_view.php?jid=" . $jid);
exit();
