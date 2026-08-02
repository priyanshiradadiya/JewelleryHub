<?php
session_start();
include 'db.php';

$force_role = $_POST['role'] ?? '';

if ($force_role === 'jeweller' && isset($_SESSION['jid'])) {
    $sender_id   = (int)$_SESSION['jid'];
    $sender_type = 'jeweller';
} elseif ($force_role === 'customer' && isset($_SESSION['cid'])) {
    $sender_id   = (int)$_SESSION['cid'];
    $sender_type = 'customer';
} elseif (isset($_SESSION['cid'])) {
    $sender_id   = (int)$_SESSION['cid'];
    $sender_type = 'customer';
} elseif (isset($_SESSION['jid'])) {
    $sender_id   = (int)$_SESSION['jid'];
    $sender_type = 'jeweller';
} else {
    exit;
}

$receiver_id   = (int)($_POST['receiver_id']   ?? 0);
$receiver_type =       $_POST['receiver_type'] ?? '';
$message       = trim($_POST['message']        ?? '');

if ($receiver_id === 0 || $message === '' || !in_array($receiver_type, ['customer','jeweller'])) {
    exit;
}

$message       = mysqli_real_escape_string($conn, $message);
$receiver_type = mysqli_real_escape_string($conn, $receiver_type);

mysqli_query($conn, "
    INSERT INTO messages (sender_id, sender_type, receiver_id, receiver_type, message)
    VALUES ($sender_id, '$sender_type', $receiver_id, '$receiver_type', '$message')
");
