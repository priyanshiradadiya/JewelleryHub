<?php
session_start();
include 'db.php';

if (!isset($_SESSION['jid'])) { header("Location: j_login.php"); exit; }

$jid   = (int)$_SESSION['jid'];
$jname = htmlspecialchars($_SESSION['jname'] ?? 'Jeweller');

$q = mysqli_query($conn, "
    SELECT c.customer_id, c.name,
           m.message    AS last_msg,
           m.created_at AS last_time,
           m.sender_type
    FROM customers c
    INNER JOIN messages m ON m.id = (
        SELECT id FROM messages
        WHERE
            (sender_id=c.customer_id AND sender_type='customer' AND receiver_id=$jid AND receiver_type='jeweller')
            OR
            (sender_id=$jid AND sender_type='jeweller' AND receiver_id=c.customer_id AND receiver_type='customer')
        ORDER BY id DESC LIMIT 1
    )
    ORDER BY m.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Chats – <?php echo $jname; ?></title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:#f0f0f0;min-height:100vh;}
.header{background:linear-gradient(135deg,#b8860b,#d4af37);color:#fff;padding:15px 18px;display:flex;align-items:center;justify-content:space-between;}
.header h2{font-size:17px;}
.header a{color:#fff;text-decoration:none;font-size:13px;opacity:0.9;}
.search-wrap{background:linear-gradient(135deg,#b8860b,#d4af37);padding:0 12px 10px;}
.search-wrap input{width:100%;padding:9px 14px;border-radius:20px;border:none;outline:none;font-size:13px;font-family:'Poppins',sans-serif;}
.list{background:#fff;}
.item{display:flex;align-items:center;gap:13px;padding:12px 16px;border-bottom:1px solid #f2f2f2;text-decoration:none;color:inherit;}
.item:hover{background:#fffbf0;}
.av{width:46px;height:46px;border-radius:50%;background:linear-gradient(135deg,#d4af37,#f0c040);color:#fff;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:19px;font-weight:700;}
.info{flex:1;min-width:0;}
.info .name{font-weight:600;font-size:14px;}
.info .prev{font-size:12px;color:#888;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:220px;}
.meta{text-align:right;flex-shrink:0;}
.meta .time{font-size:11px;color:#aaa;}
.empty{text-align:center;padding:60px 20px;color:#aaa;}
.empty span{font-size:44px;display:block;margin-bottom:10px;}
</style>
</head>
<body>
<div class="header">
    <h2>💬 Customer Chats</h2>
    <a href="j_dashboard.php">← Dashboard</a>
</div>
<div class="search-wrap">
    <input type="text" id="search" placeholder="Search customers..." oninput="filter()">
</div>
<div class="list" id="list">
<?php if ($q && mysqli_num_rows($q) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($q)):
        $name    = htmlspecialchars($row['name']);
        $initial = strtoupper(substr($row['name'],0,1));
        $preview = htmlspecialchars(mb_strimwidth($row['last_msg'],0,45,'...'));
        $is_sent = ($row['sender_type']==='jeweller');
        $t       = strtotime($row['last_time']);
        $tstr    = (date('Y-m-d',$t)===date('Y-m-d')) ? date('h:i A',$t) : date('d M',$t);
    ?>
    <a class="item" href="chat.php?user_id=<?php echo $row['customer_id']; ?>&role=jeweller" data-name="<?php echo strtolower($name); ?>">
        <div class="av"><?php echo $initial; ?></div>
        <div class="info">
            <div class="name"><?php echo $name; ?></div>
            <div class="prev"><?php echo ($is_sent?'✓ ':'').$preview; ?></div>
        </div>
        <div class="meta"><div class="time"><?php echo $tstr; ?></div></div>
    </a>
    <?php endwhile; ?>
<?php else: ?>
    <div class="empty">
        <span>💬</span>
        No chats yet.<br>Customers will appear here once they message you.
    </div>
<?php endif; ?>
</div>
<script>
function filter(){
    const q=document.getElementById('search').value.toLowerCase();
    document.querySelectorAll('.item').forEach(el=>{
        el.style.display=el.dataset.name.includes(q)?'flex':'none';
    });
}
</script>
</body>
</html>
