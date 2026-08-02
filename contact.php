<!DOCTYPE html>
<html>
<head>
<title>Contact JewelleryHub</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:linear-gradient(135deg,#f9d3e6,#d8c7ff);
}

/* Header */
.header{
    text-align:center;
    padding:40px;
}

/* Team Section */
.team{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:20px;
    padding:20px;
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

/* Avatar */
.avatar{
    width:80px;
    height:80px;
    border-radius:50%;
    background:#ff4d8d;
    color:white;
    font-size:30px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
}
.member img{
    width:100px;
    height:100px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:10px;
}

/* Contact Box */
.contact{
    text-align:center;
    margin-top:40px;
}

.btn{
    display:inline-block;
    padding:10px 20px;
    background:#ff4d8d;
    color:white;
    text-decoration:none;
    border-radius:25px;
    margin-top:20px;
}

</style>

</head>

<body>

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

<div class="contact">
<p>Email: supportjwellery04@gmail.com</p>
<p>Phone: +91 9925263325</p>

<a href="home.php" class="btn">Back to Home</a>
</div>

</body>
</html>