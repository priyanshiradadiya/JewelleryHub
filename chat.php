<?php
session_start();
include 'db.php';

// Use ?role=jeweller or ?role=customer to force which session to use
// This allows testing both in same browser
$force_role = $_GET['role'] ?? '';

if ($force_role === 'jeweller' && isset($_SESSION['jid'])) {
    $me_id         = (int)$_SESSION['jid'];
    $role          = 'jeweller';
    $receiver_type = 'customer';
    $back_link     = 'j_chat_list.php';
} elseif ($force_role === 'customer' && isset($_SESSION['cid'])) {
    $me_id         = (int)$_SESSION['cid'];
    $role          = 'customer';
    $receiver_type = 'jeweller';
    $back_link     = 'jewellers.php';
} elseif (isset($_SESSION['cid'])) {
    $me_id         = (int)$_SESSION['cid'];
    $role          = 'customer';
    $receiver_type = 'jeweller';
    $back_link     = 'jewellers.php';
} elseif (isset($_SESSION['jid'])) {
    $me_id         = (int)$_SESSION['jid'];
    $role          = 'jeweller';
    $receiver_type = 'customer';
    $back_link     = 'j_chat_list.php';
} else {
    header("Location: login.php"); exit;
}

$receiver_id = (int)($_GET['user_id'] ?? 0);
if ($receiver_id === 0) die("No user selected.");

if ($role === 'customer') {
    $r = mysqli_query($conn, "SELECT name FROM jewellers WHERE jeweller_id=$receiver_id");
} else {
    $r = mysqli_query($conn, "SELECT name FROM customers WHERE customer_id=$receiver_id");
}
$row           = mysqli_fetch_assoc($r);
$receiver_name = $row ? htmlspecialchars($row['name']) : 'Unknown';
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Chat – <?php echo $receiver_name; ?></title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:#ece5dd;display:flex;flex-direction:column;height:100vh;overflow:hidden;}
.header{background:linear-gradient(135deg,#b8860b,#d4af37);color:#fff;padding:12px 16px;display:flex;align-items:center;gap:12px;flex-shrink:0;box-shadow:0 2px 8px rgba(184,134,11,0.3);}
.header a{color:#fff;text-decoration:none;font-size:22px;}
.av{width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,0.25);display:flex;align-items:center;justify-content:center;font-size:17px;font-weight:700;color:#fff;flex-shrink:0;border:2px solid rgba(255,255,255,0.4);}
.hinfo h3{font-size:15px;font-weight:600;margin:0;}
.hinfo p{font-size:11px;opacity:0.8;margin:0;}
#box{flex:1;overflow-y:auto;padding:12px 10px;display:flex;flex-direction:column;gap:4px;}
.wrap{display:flex;width:100%;}
.wrap.right{justify-content:flex-end;}
.wrap.left{justify-content:flex-start;}
.bubble{max-width:68%;padding:8px 12px 4px;border-radius:10px;font-size:14px;line-height:1.4;word-break:break-word;}
.wrap.right .bubble{background:#dcf8c6;border-bottom-right-radius:2px;}
.wrap.left .bubble{background:#fff;border-bottom-left-radius:2px;box-shadow:0 1px 2px rgba(0,0,0,0.1);}
.bubble .t{font-size:10px;color:#999;text-align:right;margin-top:2px;display:block;}
.bar{background:#f0f0f0;padding:8px 10px;display:flex;align-items:center;gap:8px;flex-shrink:0;border-top:1px solid #ddd;}
.bar input{flex:1;padding:10px 15px;border-radius:22px;border:none;outline:none;font-size:14px;font-family:'Poppins',sans-serif;background:#fff;}
.bar button{width:42px;height:42px;border-radius:50%;border:none;background:linear-gradient(135deg,#b8860b,#d4af37);color:#fff;font-size:19px;cursor:pointer;display:flex;align-items:center;justify-content:center;}
.bar button:hover{background:linear-gradient(135deg,#d4af37,#f0c040);}
#hint{text-align:center;color:#aaa;font-size:13px;margin:auto;padding:20px;}
</style>
</head>
<body>
<div class="header">
    <a href="<?php echo $back_link; ?>">&#8592;</a>
    <div class="av"><?php echo strtoupper(substr($receiver_name,0,1)); ?></div>
    <div class="hinfo">
        <h3><?php echo $receiver_name; ?></h3>
        <p><?php echo ($role==='customer') ? 'Jeweller' : 'Customer'; ?></p>
    </div>
</div>
<div id="box"><div id="hint">Loading...</div></div>
<div class="bar">
    <input type="text" id="msg" placeholder="Type a message..." autocomplete="off">
    <button id="btn">&#10148;</button>
</div>
<script>
const RID   = <?php echo $receiver_id; ?>;
const RTYPE = '<?php echo $receiver_type; ?>';
const ROLE  = '<?php echo $role; ?>';
let lastLen = -1;

function esc(s){ return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

function load(){
    fetch('get_messages.php?user_id='+RID+'&role='+ROLE)
    .then(r=>r.json())
    .then(data=>{
        if(data.length===lastLen) return;
        lastLen=data.length;
        const box=document.getElementById('box');
        if(data.length===0){
            box.innerHTML='<div id="hint">No messages yet. Say hello! 👋</div>';
            return;
        }
        box.innerHTML=data.map(m=>
            `<div class="wrap ${m.side}"><div class="bubble">${esc(m.message)}<span class="t">${m.time}</span></div></div>`
        ).join('');
        box.scrollTop=box.scrollHeight;
    }).catch(()=>{});
}

function send(){
    const inp=document.getElementById('msg');
    const txt=inp.value.trim();
    if(!txt) return;
    const fd=new FormData();
    fd.append('receiver_id',  RID);
    fd.append('receiver_type',RTYPE);
    fd.append('role',         ROLE);
    fd.append('message',      txt);
    inp.value='';
    fetch('send_message.php',{method:'POST',body:fd}).then(load);
}

document.getElementById('btn').onclick=send;
document.getElementById('msg').onkeydown=e=>{if(e.key==='Enter')send();};
load();
setInterval(load,2000);
</script>
</body>
</html>
