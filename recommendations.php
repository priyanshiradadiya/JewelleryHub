<?php include 'header.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Smart Jewellery Recommendations</title>

<style>

/* BODY */
body{
font-family:Poppins, Arial;
margin:0;
background:linear-gradient(135deg,#f9e7c4,#f3d1a6);
}

/* HEADER */
.page-header{
text-align:center;
padding:60px 20px;
background:linear-gradient(to right,#f3d7e0,#e9d5b5);
}

/* 🔥 ANIMATED TITLE */
.page-header h1{
font-size:38px;
font-weight:bold;
background:linear-gradient(90deg,#ff4d6d,#c77dff,#4cc9f0);
background-size:300%;
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
animation:gradientMove 5s linear infinite, float 3s ease-in-out infinite;
}

@keyframes gradientMove{
0%{background-position:0%;}
100%{background-position:100%;}
}

@keyframes float{
0%,100%{transform:translateY(0);}
50%{transform:translateY(-8px);}
}

/* SECTION */
.section{
padding:40px 60px;
}

.section h2{
margin-bottom:25px;
color:#333;
}

/* CATEGORY TITLE */
.category-title{
margin:25px 0 15px;
font-size:20px;
color:#4a3b00;
border-left:5px solid #d4af37;
padding-left:10px;
}

/* GRID */
.card-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:25px;
}

/* CARD */
.card{
background:rgba(255,255,255,0.25);
backdrop-filter:blur(10px);
border-radius:15px;
box-shadow:0 8px 25px rgba(0,0,0,0.2);
overflow:hidden;
transition:0.4s;

/* 🔥 animation */
animation:fadeUp 0.8s ease forwards;
opacity:0;
}

/* stagger effect */
.card:nth-child(1){animation-delay:0.1s;}
.card:nth-child(2){animation-delay:0.2s;}
.card:nth-child(3){animation-delay:0.3s;}
.card:nth-child(4){animation-delay:0.4s;}
.card:nth-child(5){animation-delay:0.5s;}
.card:nth-child(6){animation-delay:0.6s;}

.card:hover{
transform:translateY(-10px) scale(1.03);
box-shadow:0 15px 35px rgba(0,0,0,0.3);
}
/* 🔥 FULL WIDTH GRID (for Necklace & Bracelet) */
.wide-grid{
display:grid;
grid-template-columns:1fr 1fr; /* 2 big columns */
gap:30px;
}

/* Make cards BIG */
.wide-grid .card {
    height: 450px; /* Increased slightly to fit video + text content */
    display: flex;
    flex-direction: column;
}

/* 2. Fix the video height to be relative, not 900px */
.wide-grid .jewel-video {
    height: 350px; /* Fixed height for the video part */
    width: 100%;
    object-fit: cover; /* This keeps the video from stretching */
}
/* 🔥 Responsive (mobile fix) */
@media(max-width:768px){
.wide-grid{
grid-template-columns:1fr; /* 1 column on mobile */
}

.wide-grid .card{
height:300px;
}
}
/* VIDEO */
.jewel-video{
width:100%;
height:300px;
object-fit:cover;
transition:0.4s;
}

/* 🔥 video zoom effect */
.card:hover .jewel-video{
transform:scale(1.08);
}

/* CONTENT */
.card-content{
padding:15px;
text-align:center;
}

.jeweller{
font-size:13px;
color:#555;
}

.rating{
color:#ffb400;
}

/* BUTTON */
.btn{
padding:6px 12px;
margin:4px;
border:none;
border-radius:20px;
cursor:pointer;
transition:0.3s;
}

.like{
background:#fff;
color:#e40046;
border:1px solid #e40046;
}

.like.active{
background:#e40046;
color:white;
}

/* 🔥 button hover */
.btn:hover{
transform:scale(1.1);
}

/* ANIMATION */
@keyframes fadeUp{
from{opacity:0; transform:translateY(30px);}
to{opacity:1; transform:translateY(0);}
}

</style>
</head>

<body>

<!-- HEADER -->
<div class="page-header">
<h1>🎥 Recommended Jewellery</h1>
</div>

<div class="section">

<!-- ================= RINGS ================= -->
<h3 class="category-title">💍 Rings</h3>

<div class="card-grid">

<?php for($i=1;$i<=6;$i++){ ?>
<div class="card">
<video autoplay muted loop playsinline class="jewel-video">
<source src="videos/ring<?php echo $i;?>.mp4" type="video/mp4">
</video>

<div class="card-content">
<h4>Ring Design</h4>

<div class="rating">⭐ 4.7</div>

<button class="btn like" onclick="toggleLike(this)">❤️</button>
</div>

</div>
<?php } ?>

</div>


<!-- ================= NECKLACE ================= -->
<h3 class="category-title">📿 Necklace</h3>

<div class="wide-grid">

<div class="card">
<video autoplay muted loop playsinline class="jewel-video">
<source src="videos/necklace.mp4">
</video>
<div class="card-content">
<h4>Necklace Design</h4>

</div>
</div>

<div class="card">
<video autoplay muted loop playsinline class="jewel-video">
<source src="videos/necklace2.mp4">
</video>
<div class="card-content">
<h4>Bridal Necklace</h4>

</div>
</div>

</div>


<!-- ================= BRACELET ================= -->
<h3 class="category-title">🧿 Bracelet</h3>

<div class="wide-grid">

<div class="card">
<video autoplay muted loop playsinline class="jewel-video">
<source src="videos/mi1.mp4">
</video>
<div class="card-content">
<h4>Gold Bracelet</h4>

</div>
</div>

<div class="card">
<video autoplay muted loop playsinline class="jewel-video">
<source src="videos/mi2.mp4">
</video>
<div class="card-content">
<h4>Silver Bracelet</h4>

</div>
</div>

</div>

</div>

<script>
function toggleLike(btn){
btn.classList.toggle("active");
}
</script>

</body>
</html>

<?php include 'footer.php'; ?>