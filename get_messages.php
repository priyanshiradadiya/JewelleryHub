<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

$force_role = $_GET['role'] ?? '';

if ($force_role === 'jeweller' && isset($_SESSION['jid'])) {
    $me_id   = (int)$_SESSION['jid'];
    $me_type = 'jeweller';
    $ot_type = 'customer';
} elseif ($force_role === 'customer' && isset($_SESSION['cid'])) {
    $me_id   = (int)$_SESSION['cid'];
    $me_type = 'customer';
    $ot_type = 'jeweller';
} elseif (isset($_SESSION['cid'])) {
    $me_id   = (int)$_SESSION['cid'];
    $me_type = 'customer';
    $ot_type = 'jeweller';
} elseif (isset($_SESSION['jid'])) {
    $me_id   = (int)$_SESSION['jid'];
    $me_type = 'jeweller';
    $ot_type = 'customer';
} else {
    echo json_encode([]); exit;
}

$other_id = (int)($_GET['user_id'] ?? 0);
if ($other_id === 0) { echo json_encode([]); exit; }

$q = mysqli_query($conn, "
    SELECT sender_id, sender_type, message, created_at
    FROM messages
    WHERE
        (sender_id=$me_id AND sender_type='$me_type' AND receiver_id=$other_id AND receiver_type='$ot_type')
        OR
        (sender_id=$other_id AND sender_type='$ot_type' AND receiver_id=$me_id AND receiver_type='$me_type')
    ORDER BY id ASC
");

$out = [];
while ($row = mysqli_fetch_assoc($q)) {
    $out[] = [
        'message' => $row['message'],
        'side'    => ($row['sender_id']==$me_id && $row['sender_type']==$me_type) ? 'right' : 'left',
        'time'    => date('h:i A', strtotime($row['created_at']))
    ];
}
echo json_encode($out);
