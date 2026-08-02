<?php
session_start();
include 'db.php';

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $design_id = isset($_POST['design_id']) ? (int)$_POST['design_id'] : 0;
    $jid       = isset($_POST['jid']) ? (int)$_POST['jid'] : 0;

    if ($_POST['action'] === 'add' && $design_id > 0) {
        if (!in_array($design_id, $_SESSION['wishlist'])) {
            $_SESSION['wishlist'][] = $design_id;
        }
    }

    if ($_POST['action'] === 'remove' && $design_id > 0) {
        $_SESSION['wishlist'] = array_values(
            array_diff($_SESSION['wishlist'], [$design_id])
        );
    }

    header("Location: view_designs.php?jid=".$jid);
    exit;
}

// show wishlist page itself
$jid   = isset($_GET['jid']) ? (int)$_GET['jid'] : 0;
$items = [];
if (!empty($_SESSION['wishlist'])) {
    $ids = implode(',', array_map('intval', $_SESSION['wishlist']));
    $sql = "SELECT * FROM jeweller_designs WHERE design_id IN ($ids)";
    $res = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($res)) {
        $items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Wishlist</title>
    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:linear-gradient(135deg,#ffe0f0,#fff3c4);
        }
        .page-wrap{max-width:1100px;margin:30px auto;padding:10px;}
        .top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;}
        .card-grid{display:flex;flex-wrap:wrap;gap:16px;}
        .card{
            width:240px;background:#fff;border-radius:16px;
            box-shadow:0 10px 25px rgba(0,0,0,0.15);
            overflow:hidden;
        }
        .img-wrap{
            position:relative;
            width:100%;
            height:200px;
            overflow:hidden;
        }
        .img-wrap img{
            width:100%;
            height:100%;
            object-fit:cover;
        }
        .card-body{padding:12px 14px 14px;}
        .name{font-size:16px;font-weight:600;margin-bottom:4px;}
        .metal{font-size:12px;color:#666;margin-bottom:4px;}
        .price{font-size:14px;font-weight:600;color:#ff2d78;margin-bottom:10px;}
        .btn-row{display:flex;justify-content:space-between;gap:6px;}
        .btn{
            flex:1;border:none;border-radius:999px;padding:7px 14px;
            font-size:12px;font-weight:600;cursor:pointer;
        }
        .btn-remove{background:#f3f3f3;color:#555;}
        .btn-cart{background:#ff2d78;color:#fff;}
        a.icon-link{font-size:13px;color:#333;text-decoration:none;margin-left:10px;}
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="page-wrap">
    <div class="top-bar">
        <h2>My Wishlist</h2>
        <div>
            <a href="view_designs.php?jid=<?php echo $jid; ?>" class="icon-link">Back to Designs</a>
            <a href="jcart.php?jid=<?php echo $jid; ?>" class="icon-link">Cart 🛒</a>
        </div>
    </div>

    <?php if (empty($items)) { ?>
        <p>No designs in wishlist.</p>
    <?php } else { ?>
        <div class="card-grid">
            <?php foreach ($items as $it) { ?>
                <div class="card">
                    <div class="img-wrap">
                        <img src="images/<?php echo htmlspecialchars($it['image']); ?>" alt="">
                    </div>
                    <div class="card-body">
                        <div class="name"><?php echo htmlspecialchars($it['jewellery_name']); ?></div>
                        <div class="metal"><?php echo htmlspecialchars($it['metal_type']); ?></div>
                        <div class="price">₹<?php echo htmlspecialchars($it['price']); ?></div>
                        <div class="btn-row">
                            <!-- remove from wishlist -->
                            <form method="post" style="margin:0;">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="design_id" value="<?php echo (int)$it['design_id']; ?>">
                                <input type="hidden" name="jid" value="<?php echo (int)$it['jeweller_id']; ?>">
                                <button type="submit" class="btn btn-remove">Remove</button>
                            </form>
                            <!-- add to cart -->
                            <form method="post" action="jcart.php?jid=<?php echo (int)$it['jeweller_id']; ?>" style="margin:0;">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="design_id" value="<?php echo (int)$it['design_id']; ?>">
                                <button type="submit" class="btn btn-cart">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</div>
</body>
</html>
