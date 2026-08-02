<?php
// how_it_work.php
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>How JewelleryHub Works</title>

<style>

body{
font-family: 'Segoe UI', sans-serif;
background:#f6f7fb;
margin:0;
}

/* Page Title */

.title{
text-align:center;
padding:60px 20px 30px;
}

.title h1{
font-size:42px;
margin-bottom:10px;
}

.title p{
color:#666;
}

/* Container */

.container{
max-width:1000px;
margin:auto;
padding:20px;
}

/* Step Card */

.step{
background:white;
border-radius:12px;
padding:30px;
margin-bottom:25px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
display:flex;
align-items:flex-start;
gap:20px;

opacity:0;
transform:translateY(50px);
transition:all 0.6s ease;
}

/* Visible animation */

.step.show{
opacity:1;
transform:translateY(0);
}

/* Step number */

.number{
background:linear-gradient(135deg,#ff4d6d,#ff8fa3);
color:white;
width:45px;
height:45px;
display:flex;
align-items:center;
justify-content:center;
border-radius:10px;
font-weight:bold;
font-size:20px;
}

/* Step content */

.step h3{
margin:0 0 10px;
font-size:20px;
}

.step p{
margin:0;
color:#555;
line-height:1.6;
}

/* Hover animation */

.step:hover{
transform:translateY(-5px) scale(1.02);
box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

/* CTA */

.cta{
text-align:center;
margin-top:50px;
}

.cta a{
background:#ff4d6d;
color:white;
padding:15px 35px;
border-radius:30px;
text-decoration:none;
font-weight:bold;
transition:0.3s;
}

.cta a:hover{
background:#e63956;
transform:scale(1.05);
}

</style>

</head>

<body>

<div class="title">
<h1>How JewelleryHub Works</h1>
<p>Create your dream jewellery in a few simple steps</p>
</div>

<div class="container">

<div class="step">
<div class="number">1</div>
<div>
<h3>Create Your Account</h3>
<p>Register on JewelleryHub to start designing your custom jewellery. Your account allows you to upload designs, receive offers, and communicate securely with jewellers.</p>
</div>
</div>

<div class="step">
<div class="number">2</div>
<div>
<h3>Upload Your Jewellery Design</h3>
<p>Share your jewellery idea by uploading an image or describing your custom design such as rings, necklaces, bracelets, or earrings.</p>
</div>
</div>

<div class="step">
<div class="number">3</div>
<div>
<h3>Receive Offers from Jewellers</h3>
<p>Verified jewellers review your request and send price offers based on the metal type, gemstone details, weight, and design complexity.</p>
</div>
</div>

<div class="step">
<div class="number">4</div>
<div>
<h3>Chat with Jewellers</h3>
<p>Use the secure chat system to discuss materials, pricing, delivery time, and design adjustments directly with jewellers.</p>
</div>
</div>

<div class="step">
<div class="number">5</div>
<div>
<h3>Choose the Best Offer</h3>
<p>Compare multiple offers and select the jeweller who provides the best price, quality, and craftsmanship.</p>
</div>
</div>

<div class="step">
<div class="number">6</div>
<div>
<h3>Get Your Custom Jewellery</h3>
<p>Once confirmed, the jeweller begins crafting your jewellery. After completion, your custom jewellery will be delivered to you.</p>
</div>
</div>

<div class="cta">
<a href="jewellers.php">Start Designing Your Jewellery</a>
</div>

</div>

<script>

/* Scroll animation */

const steps = document.querySelectorAll('.step');

function showSteps(){
const trigger = window.innerHeight * 0.85;

steps.forEach(step=>{
const top = step.getBoundingClientRect().top;

if(top < trigger){
step.classList.add('show');
}
});
}

window.addEventListener('scroll',showSteps);
showSteps();

</script>
<?php include 'footer.php'; ?>
</body>
</html>