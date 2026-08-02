<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>JewelleryHub</title>
<?php
include 'db.php'; // MUST BE INCLUDED

$total = 0;
$count = 0;
$ratings = [1=>0,2=>0,3=>0,4=>0,5=>0];

/* GET ALL REVIEWS */
$all = mysqli_query($conn,"SELECT * FROM reviews");

if($all){
    while($row = mysqli_fetch_assoc($all)){
        $total += $row['rating'];
        $count++;
        if(isset($ratings[$row['rating']])){
            $ratings[$row['rating']]++;
        }
    }
}

/* AVERAGE */
$avg = ($count > 0) ? round($total/$count,1) : 0;

/* GET LATEST 6 REVIEWS */
$res = mysqli_query($conn,"SELECT * FROM reviews ORDER BY id DESC LIMIT 6");

/* COLOR FUNCTION */
function getColor($name){
    $colors = ['#ff4d8d','#6c5ce7','#00b894','#fdcb6e','#0984e3','#e17055'];
    return $colors[ord(strtolower($name[0])) % count($colors)];
}
?>
<style>

body{
margin:0;
font-family:Arial, Helvetica, sans-serif;
background:#f5f5f5;
}

/* top bar */

.topbar{
background:#eee;
padding:8px;
text-align:center;
font-size:14px;
}

.topbar span{
background:#e40046;
color:white;
padding:5px 12px;
margin-left:10px;
border-radius:3px;
}

/* hero section */

.hero{
display:flex;
justify-content:space-between;
align-items:center;   /* center both sides vertically */
padding:80px 60px;
background:linear-gradient(to right,#f3d7e0,#e9d5b5);
}
/* FEATURES SECTION */


.features {
    display: flex;
    justify-content: flex-start;
    gap: 15px;
    margin-top: 30px;
    flex-wrap: wrap; /* Helps on smaller screens */
}

.feature-link {
    text-decoration: none;
    color: inherit;
}

.feature-box {
    background: #ffffff;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    
    /* The fix is right here: */
    width: 250px;      
    min-height: 140px; 
    height: auto;      
    
    display: flex;
    flex-direction: column;
    justify-content: center;
    transition: 0.3s ease;
    border: 1px solid rgba(0,0,0,0.05);
}

.feature-box b {
    display: block;
    font-size: 15px;
    margin-bottom: 8px;
    color: #333;
}

.feature-box p {
    font-size: 13px;
    color: #666;
    margin: 0;
    line-height: 1.4; /* Space between lines so they don't look crowded */
}

.feature-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    background: #fffcf8;
}

/* TEXT */

/* HOVER EFFECT */

.feature-box:hover{
transform:translateY(-6px) scale(1.03);
box-shadow:0 12px 28px rgba(0,0,0,0.2);
background:linear-gradient(145deg,#fff8f0,#ffe7d2);
}
/* hero text */

.hero-text{
width:55%;
display:flex;
flex-direction:column;
justify-content:center;
}

.hero-text h1{
font-size:40px;
margin-bottom:20px;
}

.hero-text p{
color:#555;
font-size:16px;
margin-bottom:30px;
}
.hero-buttons{
display:flex;
gap:15px;
margin-top:20px;
align-items:center;
}

.hero-buttons a{
text-decoration:none;
}

.btn{
padding:12px 24px;
border-radius:25px;
border:none;
font-size:15px;
cursor:pointer;
white-space:nowrap;   /* prevents button text breaking */
}
.btn{
padding:12px 26px;
border-radius:25px;
border:none;
font-size:15px;
cursor:pointer;
margin-right:10px;
}

.register{
background:#e40046;
color:white;
}

.browse{
background:white;
border:2px solid #e40046;
color:#e40046;
}
.metal-box{
position:fixed;
right:20px;      /* RIGHT SIDE */
top:120px;

background:rgba(255,255,255,0.12);
border:1px solid rgba(255,255,255,0.4);
backdrop-filter:blur(12px);

border-radius:20px;
padding:20px;
color:white;
width:240px;

box-shadow:0 10px 30px rgba(0,0,0,0.3);
}
.features{
    display:flex;
    gap:25px;
    margin-top:35px;
    flex-wrap:wrap;
}

.feature-link{
    text-decoration:none;
    color:inherit;
}

.feature-box{
    background:linear-gradient(145deg,#ffffff,#fff7fb);
    padding:25px 20px;
    border-radius:18px;
    box-shadow:0 8px 22px rgba(0,0,0,0.12);
    width:220px;          /* box bigger */
    min-height:170px;     /* height bigger */
    display:flex;
    flex-direction:column;
    justify-content:center;
    transition:0.3s ease;
    border:1px solid rgba(0,0,0,0.05);
    cursor:pointer;
}

.feature-box b{
    display:block;
    font-size:18px;       /* title bigger */
    margin:10px 0 8px;
    color:#333;
}

.feature-box p{
    font-size:14px;
    color:#666;
    margin:0;
    line-height:1.6;
}

.feature-box:hover{
    transform:translateY(-8px);
    box-shadow:0 14px 30px rgba(0,0,0,0.18);
    background:linear-gradient(145deg,#fff8f0,#ffe7f1);
}

/* VIDEO CARD */

.video-card{
background:#ffffff;
padding:25px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
text-align:center;
width:340px;
margin-left:auto;
}

.welcome-video{
width:100%;
height:250px;
border-radius:12px;
object-fit:cover;
}
.video-card h2{
text-align:center;
margin-bottom:15px;
font-size:24px;
}
.video-text{
font-size:14px;
color:#555;
}

/* PROFESSIONAL METAL PRICE BOX */
/* METAL PRICE CARD */

.metal-price-card{
background:linear-gradient(145deg,#f4e4c6,#d8c19a);
border-radius:20px;
padding:35px;
box-shadow:0 12px 35px rgba(0,0,0,0.25);
color:#333;
text-align:center;
}

.metal-price-card h2{
margin-bottom:20px;
font-size:22px;
color:#7a5c2e;
}

.metal-table{
width:100%;
border-collapse:collapse;
font-size:15px;
}

.metal-table td{
padding:12px 8px;
border-bottom:1px solid rgba(0,0,0,0.1);
}

.metal-table td:last-child{
text-align:right;
font-weight:600;
color:#b07b00;
}

.metal-note{
margin-top:15px;
font-size:13px;
color:#555;
}

/* offer video box */
.offer-section{
    background:linear-gradient(135deg,#b8860b,#d4af37,#f0c040,#d4af37,#b8860b);
    padding:40px 0;
    position:relative;
    overflow:hidden;
}
.offer-section::before{
    content:'💎';
    font-size:300px;
    opacity:0.05;
    position:absolute;
    left:-40px;
    top:-60px;
    line-height:1;
    pointer-events:none;
}
.offer-video-wrap{
    width:90%;
    max-width:1100px;
    margin:0 auto;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 12px 40px rgba(0,0,0,0.35);
    border:3px solid rgba(255,255,255,0.3);
    position:relative;
}
.offer-video-wrap video{
    width:100%;
    height:600px;
    object-fit:cover;
    display:block;
}
/* progress dots */
.video-dots{
    display:flex;
    justify-content:center;
    gap:10px;
    margin-top:18px;
}
.vdot{
    width:10px;height:10px;border-radius:50%;
    background:rgba(255,255,255,0.4);
    cursor:pointer;transition:.3s;
}
.vdot.active{background:#fff;transform:scale(1.3);}

/* jeweller section */

.page-title{
text-align:center;
margin:30px 0 10px;
font-size:26px;
}

.sub-text{
text-align:center;
color:#666;
margin-bottom:25px;
}

.container-wide{
width:90%;
max-width:1200px;
margin:0 auto 50px;
}

.grid{
display:grid;
grid-template-columns:repeat(3,minmax(260px,1fr));
gap:24px;
margin-bottom:30px;
}

.card{
background:#fff;
border-radius:18px;
box-shadow:0 10px 25px rgba(0,0,0,0.15);
overflow:hidden;
transition:.3s;
text-align:center;
display:flex;
flex-direction:column;
}

.card:hover{
transform:translateY(-4px);
}

.card video{
width:100%;
height:190px;
object-fit:cover;
display:block;
}

.card h3{
padding:10px 0 14px;
font-size:18px;
}

/* trending */

.trending-section{
padding:60px;
background:white;
text-align:center;
}

.trending-container{
display:grid;
grid-template-columns:repeat(3,400px);
justify-content:center;
gap:20px;
margin-top:30px;
}

.trending-card{
background:#f9f9f9;
padding:15px;
border-radius:12px;
box-shadow:0 5px 12px rgba(0,0,0,0.1);
}

.trending-card video{
width:100%;
height:300px;
object-fit:cover;
border-radius:10px;
pointer-events:none;
}
.features{
display:flex;
justify-content:space-between;
gap:20px;
margin-top:30px;
}

/* clickable link */

.feature-link{
text-decoration:none;
color:inherit;
}

/* feature box */

.feature-box{
background:linear-gradient(145deg,#ffffff,#f5f5f5);
padding:20px;
border-radius:15px;
box-shadow:0 6px 18px rgba(0,0,0,0.12);

width:180px;      /* same width */
height:120px;     /* same height */

display:flex;
flex-direction:column;
justify-content:center;

transition:0.3s;
cursor:pointer;
}

/* title */

.feature-box b{
font-size:15px;
margin-bottom:5px;
}

/* description */

.feature-box p{
font-size:13px;
color:#666;
margin:0;
}

/* hover */

.feature-box:hover{
transform:translateY(-6px);
box-shadow:0 12px 28px rgba(0,0,0,0.2);
background:linear-gradient(145deg,#fff8f0,#ffe7d2);
}

/* reviews */
.review-section{
padding:60px;
background:#f7f7f7;
text-align:center;
}

.review-container{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:30px;
max-width:1100px;
margin:auto;
}

.review-card{
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
text-align:center;
}

.review-avatar{
width:70px;
height:70px;
border-radius:50%;
object-fit:cover;
margin-bottom:10px;
}

.stars{
color:#f4b400;
font-size:18px;
margin:5px 0;
}
.home-review-section{
display:flex;
gap:30px;
max-width:1200px;
margin:50px auto;
}

/* LEFT SIDE */
.review-left{
flex:1;
background:#fff;
padding:20px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.review-left h3{
text-align:center;
}

.review-left p{
text-align:center;
color:#666;
}

.rating-row{
display:flex;
align-items:center;
gap:10px;
margin:10px 0;
}

.bar{
flex:1;
height:10px;
background:#eee;
border-radius:10px;
overflow:hidden;
}

.bar-fill{
height:100%;
background:linear-gradient(90deg,#ffc107,#ff9800);
}

.percent{
font-size:12px;
}

/* RIGHT SIDE */
.review-right{
flex:2;
display:grid;
grid-template-columns:repeat(2,1fr);
gap:20px;
}

/* CARD */
.review-card{
background:#fff;
padding:15px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
transition:0.3s;
}

.review-card:hover{
transform:translateY(-5px);
}

/* HEADER */
.review-header{
display:flex;
align-items:center;
gap:10px;
margin-bottom:8px;
}

/* AVATAR */
.avatar{
width:45px;
height:45px;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
color:#fff;
font-weight:bold;
}

/* TEXT */
.name{
font-weight:bold;
}

.stars{
color:gold;
font-size:14px;
}

.review-card p{
font-size:14px;
color:#555;
}
.feedback-btn{
background:#ff9800;
color:white;
border:none;
padding:10px 20px;
border-radius:20px;
cursor:pointer;
font-size:14px;
transition:0.3s;
}

.feedback-btn:hover{
background:#e68900;
transform:scale(1.05);
}
/* CONTACT HOME SECTION */

.contact-home{
    background:linear-gradient(135deg,#f9d3e6,#d8c7ff);
    padding:40px 20px;
    margin-top:40px;
}

/* Header */

.contact-home .header{
    text-align:center;
    margin-bottom:20px;
}

/* Team */

.team{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:20px;
}

/* Member Card */

.member{
    background:white;
    width:220px;
    padding:20px;
    text-align:center;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
    transition:0.3s;
}

.member:hover{
    transform:translateY(-10px);
}

/* Image */

.member img{
    width:100px;
    height:100px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:10px;
}

/* Contact Info */

.contact-info{
    text-align:center;
    margin-top:30px;
    font-size:16px;
}


</style>
</head>

<body>
<?php include 'header.php'; ?>

<!-- NAVBAR REMOVED - using header.php -->

<div class="topbar">
🎮 Login & Play a fun game! &nbsp;
<?php if(isset($_SESSION['cid'])): ?>
<a href="game.php" style="background:#e40046;color:white;border:none;padding:6px 18px;border-radius:20px;font-size:13px;font-weight:600;cursor:pointer;margin-left:8px;text-decoration:none;">🎮 Play Now</a>
<?php else: ?>
<a href="login.php" style="background:#e40046;color:white;border:none;padding:6px 18px;border-radius:20px;font-size:13px;font-weight:600;cursor:pointer;margin-left:8px;text-decoration:none;">🎮 Sign In & Play</a>
<?php endif; ?>
</div>

<div class="hero">

<!-- LEFT SIDE -->

<div class="hero-text">

<h1>💎 Design your dream jewellery with experts ✨</h1>


<p style="text-align:center;color:#777;font-size:15px;margin-top:5px;margin-bottom:30px;">
Share your own design or explore premium collections from verified jewellers.
Get smart recommendations based on your style.
Discover trending gold, silver and diamond jewellery designs loved by our customers.
</p>
<div class="hero-buttons">

<a href="registration.php">
<button class="btn register">Get Started – Register</button>
</a>

<a href="jewellers.php">
<button class="btn browse">Browse Designs</button>
</a>

</div>


<!-- FEATURES (MOVE HERE) -->

<div class="features">



<a href="recommendations.php" class="feature-link">
<div class="feature-box">
✨ <b>Smart Recommendations</b>
<p>Gold, Silver or Diamond suggestions</p>
</div>
</a>

<a href="jewellers.php" class="feature-link">
<div class="feature-box">
🔒 <b>Trusted Jewellers</b>
<p>Connect with verified jewellery experts</p>
</div>
</a>

<a href="how_it_works.php" class="feature-link">
<div class="feature-box">
⚙️ <b>How It Works</b>
<p>Learn how our platform helps you design jewellery</p>
</div>
</a>

</div>

</div>


<!-- RIGHT SIDE VIDEO -->

<div class="hero-right">

<div class="video-card">

<h2>Welcome to Jewellery Hub</h2>

<video class="welcome-video" autoplay muted loop>
<source src="videos/off1.mp4" type="video/mp4">
</video>

<p>Explore beautiful jewellery designs or create your own custom masterpiece.</p>

</div>

</div>

</div>

</div>


<!-- VIDEO SECTION -->
<div class="offer-section">
    <div class="offer-video-wrap">
        <video id="offerVideo" muted playsinline></video>
    </div>
    <div class="video-dots" id="videoDots"></div>
</div>

<script>
const offerVideos = [
    'videos/off1.mp4',
    'videos/off2.mp4',
    'videos/off3.mp4',
    'videos/off4.mp4',
    'videos/off5.mp4',
    'videos/off6.mp4'
];
let offerIdx = 0;
const offerPlayer = document.getElementById('offerVideo');
const dotsWrap    = document.getElementById('videoDots');

// Build dots
offerVideos.forEach((v, i) => {
    const d = document.createElement('div');
    d.className = 'vdot' + (i===0?' active':'');
    d.onclick = () => playOffer(i);
    dotsWrap.appendChild(d);
});

function playOffer(idx){
    offerIdx = idx;
    offerPlayer.src = offerVideos[idx];
    offerPlayer.load();
    offerPlayer.play();
    document.querySelectorAll('.vdot').forEach((d,i) => d.classList.toggle('active', i===idx));
}

offerPlayer.onended = () => playOffer((offerIdx + 1) % offerVideos.length);
playOffer(0);
</script>


<h2 class="page-title">Our Expert Jewellers 💎</h2>
<p class="sub-text">Tap a jeweller to choose between viewing designs or uploading your own design for them.</p>

<div class="container-wide">
<div class="grid">

<div class="card">
<a href="view_designs.php?jid=1">
<video src="videos/2.mp4" muted loop autoplay></video>
<h3>Tanishq</h3>
</a>
</div>

<div class="card">
<a href="view_designs.php?jid=2">
<video src="videos/3.mp4" muted loop autoplay></video>
<h3>Amideep</h3>
</a>
</div>

<div class="card">
<a href="view_designs.php?jid=3">
<video src="videos/4.mp4" muted loop autoplay></video>
<h3>Kalyan</h3>
</a>
</div>

<div class="card">
<a href="view_designs.php?jid=4">
<video src="videos/5.mp4" muted loop autoplay></video>
<h3>Malabar</h3>
</a>
</div>

<div class="card">
<a href="view_designs.php?jid=5">
<video src="videos/6.mp4" muted loop autoplay></video>
<h3>Kalamandir</h3>
</a>
</div>

<div class="card">
<a href="view_designs.php?jid=6">
<video src="videos/7.mp4" muted loop autoplay></video>
<h3>Omkar</h3>
</a>
</div>

</div>
</div>


<section class="trending-section">

<h2>Trending Jewellery</h2>

<div class="trending-container">

<div class="trending-card">
<video autoplay muted loop>
<source src="videos/gold_ring.mp4" type="video/mp4">
</video>
<h3>Gold Ring</h3>
<p>Elegant gold rings crafted for everyday style and special celebrations.</p>
</div>

<div class="trending-card">
<video autoplay muted loop>
<source src="videos/diamond_necklace.mp4" type="video/mp4">
</video>
<h3>Diamond Necklace</h3>
<p>Luxury diamond necklace designed with sparkling stones and premium finish.</p>
</div>

<div class="trending-card">
<video autoplay muted loop>
<source src="videos/silver_bracelet.mp4" type="video/mp4">
</video>
<h3>Silver Bracelet</h3>
<p>Stylish silver bracelets that match modern fashion and daily wear.</p>
</div>

<div class="trending-card">
<video autoplay muted loop>
<source src="videos/wedding_set.mp4" type="video/mp4">
</video>
<h3>Wedding Set</h3>
<p>Beautiful bridal jewellery set specially designed for weddings.</p>
</div>

<div class="trending-card">
<video autoplay muted loop>
<source src="videos/men.mp4" type="video/mp4">
</video>
<h3>Men Jewellery</h3>
<p>Bold and classic jewellery pieces designed especially for men.</p>
</div>

<div class="trending-card">
<video autoplay muted loop>
<source src="videos/baby.mp4" type="video/mp4">
</video>
<h3>Baby Jewellery</h3>
<p>Safe and adorable jewellery items made specially for babies.</p>
</div>

</div>

</section>


<div class="home-review-section">

<!-- LEFT SIDE (SUMMARY) -->
<div class="review-left">

<h3>⭐ <?php echo $avg; ?> out of 5</h3>
<p><?php echo $count; ?> Reviews</p>

<?php for($i=5;$i>=1;$i--){ 
$percent = $count ? ($ratings[$i]/$count)*100 : 0;
?>

<div class="rating-row">
<span><?php echo $i; ?> ⭐</span>

<div class="bar">
<div class="bar-fill" style="width:<?php echo $percent; ?>%"></div>
</div>

<span class="percent"><?php echo round($percent); ?>%</span>

</div>

<?php } ?>
<div style="text-align:center; margin-bottom:15px;">
    <a href="reviews.php">
        <button class="feedback-btn">⭐ Give your Feedback</button>
    </a>
    <p class="feedback-text">
        Your feedback is important to us 💬 It helps us improve and serve you better.
    </p>
</div>
</div>

<!-- RIGHT SIDE (REVIEWS) -->
<div class="review-right">

<?php while($row = mysqli_fetch_assoc($res)){ ?>

<div class="review-card">

<div class="review-header">

<div class="avatar" style="background:<?php echo getColor($row['name']); ?>">
<?php echo strtoupper($row['name'][0]); ?>
</div>

<div>
<div class="name"><?php echo $row['name']; ?></div>
<div class="stars"><?php echo str_repeat("⭐",$row['rating']); ?></div>
</div>

</div>

<p><?php echo $row['message']; ?></p>

</div>

<?php } ?>

</div>

</div>
</section>
<!-- TEAM + CONTACT SECTION -->

<div class="contact-home">

    <div class="header">
        <h1>💎 JewelleryHub Project Team</h1>
        <p>Meet the members who developed this project</p>
    </div>

    <div class="team">

        <div class="member">
            <img src="images/rutu.jpeg">
            <h3>Rutu Vaghasiya</h3>
            <p>Frontend Developer</p>
        </div>

        <div class="member">
            <img src="images/priyanshi.jpeg">
            <h3>Priyanshi Radadiya</h3>
            <p>Backend Developer</p>
        </div>

        <div class="member">
            <img src="images/mitanshi.jpeg">
            <h3>Mitanshi Shihora</h3>
            <p>Database Designer</p>
        </div>

        <div class="member">
            <img src="images/nisha.jpeg">
            <h3>Nisha Mangukiya</h3>
            <p>Testing & Documentation</p>
        </div>

    </div>

    <div class="contact-info">
        <p>Email: supportjwellery04@gmail.com</p>
        <p>Phone: +91 9925263325</p>
    </div>

</div>

<script>


var avatars = [
"images/avtar1.png",
"images/avtar2.jpg",
"images/avtar3.jpg",
"images/avtar4.jpg",
"images/avtar5.png"
];

var images = document.querySelectorAll(".review-avatar");

images.forEach(function(img){

var random = Math.floor(Math.random() * avatars.length);

img.src = avatars[random];

});




</script>

</body>
</html>

<?php include 'footer.php'; ?>