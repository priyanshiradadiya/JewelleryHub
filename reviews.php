<?php
session_start();
include 'db.php';

// Auto-create reviews table if missing
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS reviews (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    rating     INT NOT NULL,
    message    TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$success = '';
$error   = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $rating  = (int)($_POST['rating'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $rating < 1 || $rating > 5 || $message === '') {
        $error = 'Please fill all fields and select a rating.';
    } else {
        $name    = mysqli_real_escape_string($conn, $name);
        $message = mysqli_real_escape_string($conn, $message);
        mysqli_query($conn, "INSERT INTO reviews (name, rating, message) VALUES ('$name', $rating, '$message')");
        $success = 'Thank you for your feedback! ⭐';
    }
}

// Fetch all reviews
$res   = mysqli_query($conn, "SELECT * FROM reviews ORDER BY id DESC");
$count = mysqli_num_rows($res);

// Stats
$avg_res = mysqli_query($conn, "SELECT AVG(rating) AS avg, COUNT(*) AS cnt FROM reviews");
$stats   = mysqli_fetch_assoc($avg_res);
$avg     = $stats['cnt'] > 0 ? round($stats['avg'], 1) : 0;

// Rating breakdown
$breakdown = [];
for ($i = 1; $i <= 5; $i++) {
    $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM reviews WHERE rating=$i"));
    $breakdown[$i] = (int)$r['c'];
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Reviews – JewelleryHub</title>
<?php include 'header.php'; ?>
<style>
.page-wrap{max-width:1000px;margin:36px auto;padding:0 20px 60px;}

/* Hero */
.review-hero{
    background:linear-gradient(135deg,#b8860b,#d4af37,#f0c040);
    border-radius:20px;padding:36px;text-align:center;
    margin-bottom:32px;position:relative;overflow:hidden;
}
.review-hero::before{content:'⭐';font-size:180px;opacity:0.07;position:absolute;right:-10px;top:-30px;line-height:1;}
.review-hero h1{font-size:28px;font-weight:800;color:#fff;margin-bottom:6px;}
.review-hero p{font-size:14px;color:rgba(255,255,255,0.85);}
.big-rating{font-size:56px;font-weight:800;color:#fff;line-height:1;margin:10px 0 4px;}
.stars-display{font-size:24px;margin-bottom:4px;}
.total-count{font-size:13px;color:rgba(255,255,255,0.8);}

/* Layout */
.layout{display:grid;grid-template-columns:340px 1fr;gap:24px;}

/* Form card */
.form-card{
    background:#fff;border-radius:18px;padding:26px;
    box-shadow:0 6px 24px rgba(184,134,11,0.12);
    border:1px solid rgba(212,175,55,0.25);
    height:fit-content;position:sticky;top:80px;
}
.form-card h2{font-size:17px;font-weight:700;color:#b8860b;margin-bottom:18px;padding-bottom:12px;border-bottom:2px solid rgba(212,175,55,0.2);}

.field{margin-bottom:14px;}
.field label{font-size:11px;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:5px;}
.field input,.field textarea{
    width:100%;padding:10px 13px;border-radius:9px;
    border:1.5px solid #eee;outline:none;font-size:13px;
    font-family:'Poppins',sans-serif;background:#fafafa;transition:.2s;
}
.field input:focus,.field textarea:focus{border-color:#d4af37;background:#fff;}
.field textarea{resize:vertical;min-height:90px;}

/* Star rating input */
.star-input{display:flex;gap:6px;flex-direction:row-reverse;justify-content:flex-end;}
.star-input input{display:none;}
.star-input label{font-size:28px;cursor:pointer;color:#ddd;transition:.15s;}
.star-input label:hover,.star-input label:hover~label,
.star-input input:checked~label{color:#f0c040;}

.btn-submit{
    width:100%;padding:12px;border:none;border-radius:10px;
    background:linear-gradient(135deg,#d4af37,#f0c040);
    color:#1a1200;font-size:14px;font-weight:700;cursor:pointer;
    font-family:'Poppins',sans-serif;
    box-shadow:0 4px 14px rgba(212,175,55,0.35);transition:.2s;
}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(212,175,55,0.45);}

.alert-ok{background:#e8f8e8;color:#2a7a2a;border:1px solid #b2e0b2;border-radius:9px;padding:10px 14px;font-size:13px;margin-bottom:14px;}
.alert-err{background:#fff0f0;color:#c00;border:1px solid #fcc;border-radius:9px;padding:10px 14px;font-size:13px;margin-bottom:14px;}

/* Breakdown bars */
.breakdown{margin-top:16px;}
.bar-row{display:flex;align-items:center;gap:8px;margin-bottom:6px;}
.bar-row span{font-size:12px;color:#888;width:30px;text-align:right;}
.bar-track{flex:1;height:8px;background:#f0e8c0;border-radius:10px;overflow:hidden;}
.bar-fill{height:100%;background:linear-gradient(90deg,#d4af37,#f0c040);border-radius:10px;transition:.4s;}
.bar-count{font-size:11px;color:#aaa;width:24px;}

/* Reviews list */
.reviews-col h2{font-size:17px;font-weight:700;color:#b8860b;margin-bottom:16px;}
.review-card{
    background:#fff;border-radius:14px;padding:18px 20px;
    margin-bottom:14px;
    box-shadow:0 4px 16px rgba(184,134,11,0.08);
    border:1px solid rgba(212,175,55,0.15);
    transition:.2s;
}
.review-card:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(184,134,11,0.15);}
.review-header{display:flex;align-items:center;gap:12px;margin-bottom:8px;}
.avatar{
    width:42px;height:42px;border-radius:50%;
    background:linear-gradient(135deg,#d4af37,#f0c040);
    display:flex;align-items:center;justify-content:center;
    font-size:18px;font-weight:800;color:#1a1200;flex-shrink:0;
}
.reviewer-name{font-weight:700;font-size:14px;color:#333;}
.review-stars{color:#f0c040;font-size:14px;}
.review-date{font-size:11px;color:#bbb;margin-left:auto;}
.review-text{font-size:13px;color:#555;line-height:1.6;}

.empty{text-align:center;padding:40px;color:#bbb;}
.empty span{font-size:44px;display:block;margin-bottom:8px;}

@media(max-width:800px){
    .layout{grid-template-columns:1fr;}
    .form-card{position:static;}
}
</style>
</head>
<body>

<div class="page-wrap">

    <!-- Hero -->
    <div class="review-hero">
        <h1>⭐ Customer Reviews</h1>
        <p>Share your experience with JewelleryHub</p>
        <div class="big-rating"><?php echo $avg; ?></div>
        <div class="stars-display">
            <?php
            $full  = floor($avg);
            $half  = ($avg - $full) >= 0.5;
            for($i=1;$i<=5;$i++){
                if($i<=$full) echo '⭐';
                elseif($i==$full+1 && $half) echo '✨';
                else echo '☆';
            }
            ?>
        </div>
        <div class="total-count"><?php echo $count; ?> reviews</div>
    </div>

    <div class="layout">

        <!-- LEFT: Form + Breakdown -->
        <div class="form-card">
            <h2>✍️ Write a Review</h2>

            <?php if($success): ?>
                <div class="alert-ok"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert-err"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="field">
                    <label>Your Name</label>
                    <input type="text" name="name" placeholder="Enter your name" required
                           value="<?php echo isset($_SESSION['cname']) ? htmlspecialchars($_SESSION['cname']) : ''; ?>">
                </div>
                <div class="field">
                    <label>Your Rating</label>
                    <div class="star-input">
                        <?php for($i=5;$i>=1;$i--): ?>
                        <input type="radio" name="rating" id="star<?php echo $i; ?>" value="<?php echo $i; ?>">
                        <label for="star<?php echo $i; ?>">★</label>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="field">
                    <label>Your Review</label>
                    <textarea name="message" placeholder="Share your experience..." required></textarea>
                </div>
                <button type="submit" class="btn-submit">⭐ Submit Review</button>
            </form>

            <!-- Rating breakdown -->
            <div class="breakdown">
                <?php for($i=5;$i>=1;$i--):
                    $pct = $count > 0 ? round(($breakdown[$i]/$count)*100) : 0;
                ?>
                <div class="bar-row">
                    <span><?php echo $i; ?>★</span>
                    <div class="bar-track"><div class="bar-fill" style="width:<?php echo $pct; ?>%"></div></div>
                    <span class="bar-count"><?php echo $breakdown[$i]; ?></span>
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- RIGHT: Reviews list -->
        <div class="reviews-col">
            <h2>💬 All Reviews (<?php echo $count; ?>)</h2>

            <?php if($count === 0): ?>
                <div class="empty">
                    <span>💬</span>
                    No reviews yet. Be the first to review!
                </div>
            <?php else: ?>
                <?php while($row = mysqli_fetch_assoc($res)): ?>
                <div class="review-card">
                    <div class="review-header">
                        <div class="avatar"><?php echo strtoupper(substr($row['name'],0,1)); ?></div>
                        <div>
                            <div class="reviewer-name"><?php echo htmlspecialchars($row['name']); ?></div>
                            <div class="review-stars"><?php echo str_repeat('⭐', $row['rating']); ?></div>
                        </div>
                        <div class="review-date"><?php echo date('d M Y', strtotime($row['created_at'])); ?></div>
                    </div>
                    <div class="review-text"><?php echo htmlspecialchars($row['message']); ?></div>
                </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

    </div>
</div>
</body>
</html>
