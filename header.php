<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#fdf6e3,#fff8f0,#fdf6e3);min-height:100vh;}

/* ── GOLDEN NAVBAR ── */
.main-header{position:sticky;top:0;z-index:1000;}
.navbar{
    display:flex;justify-content:space-between;align-items:center;
    padding:0 40px;height:66px;
    background:linear-gradient(135deg,#1a1200,#3d2b00,#1a1200);
    box-shadow:0 4px 20px rgba(0,0,0,0.4);
    border-bottom:2px solid rgba(212,175,55,0.4);
}
.logo{
    font-size:22px;font-weight:800;text-decoration:none;
    background:linear-gradient(135deg,#ffd700,#f0c040,#d4af37);
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;
    background-clip:text;letter-spacing:0.5px;
}
.nav-links{display:flex;align-items:center;gap:6px;}
.nav-links a{
    text-decoration:none;color:#d4af37;font-size:18px;
    width:42px;height:42px;border-radius:10px;
    display:flex;align-items:center;justify-content:center;
    transition:.2s;position:relative;
}
.nav-links a:hover{background:rgba(212,175,55,0.15);color:#ffd700;}
.nav-links i{font-size:18px;}

/* MY ORDERS label */
.orders-link{flex-direction:column;gap:1px;font-size:10px !important;width:auto !important;padding:0 8px !important;}
.orders-link i{font-size:16px !important;}
.orders-link span{font-size:8px;font-weight:700;color:#ffd700;letter-spacing:0.5px;text-transform:uppercase;}

/* Cart badge */
.cart{position:relative;}
.cart-count{
    position:absolute;top:-4px;right:-4px;
    background:linear-gradient(135deg,#d4af37,#f0c040);
    color:#1a1200;font-size:10px;font-weight:800;
    padding:1px 5px;border-radius:50%;min-width:16px;text-align:center;
}

/* User dropdown */
.user-menu{position:relative;}
.dropdown{
    display:none;position:absolute;right:0;top:50px;
    background:linear-gradient(135deg,#1a1200,#2d1f00);
    width:200px;border-radius:14px;
    box-shadow:0 12px 30px rgba(0,0,0,0.5);
    padding:8px 0;
    border:1px solid rgba(212,175,55,0.3);
}
/* --- Update this section in your <style> tag --- */
.dropdown a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    text-decoration: none;
    color: #d4af37;
    font-size: 14px;
    transition: .15s;
    
    /* ADD THESE TWO LINES TO FIX THE SQUEEZING */
    width: 100% ; 
    height: auto ; 
    justify-content: flex-start ;
}

.dropdown a:hover {
    background: rgba(212,175,55,0.12);
    color: #ffd700;
}

/* Skin tone button */
.skin-icon{
    border:none;background:rgba(212,175,55,0.15);color:#d4af37;
    font-size:16px;padding:8px 10px;border-radius:10px;cursor:pointer;
    transition:.2s;
}
.skin-icon:hover{background:rgba(212,175,55,0.3);color:#ffd700;}

/* Admin gear */
.admin-btn{text-decoration:none;color:#d4af37;font-size:18px;width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;transition:.2s;}
.admin-btn:hover{background:rgba(212,175,55,0.15);color:#ffd700;}

/* Gold divider line */
.nav-divider{width:1px;height:28px;background:rgba(212,175,55,0.25);margin:0 4px;}

/* ── GLOBAL GOLDEN THEME ── */
/* Backgrounds */
.page-wrap,.page-content,.wrap,.container,.container-wide{background:transparent;}

/* Buttons */
.btn-primary,.register{
    background:linear-gradient(135deg,#d4af37,#f0c040) !important;
    color:#1a1200 !important;border:none !important;
    box-shadow:0 4px 14px rgba(212,175,55,0.4) !important;
}
.btn-outline,.browse{
    border:2px solid #d4af37 !important;
    color:#b8860b !important;background:transparent !important;
}
.btn-outline:hover,.browse:hover{background:#d4af37 !important;color:#fff !important;}

/* Cards */
.card,.design-card,.review-card,.trending-card,.feature-box{
    border:1px solid rgba(212,175,55,0.2) !important;
    box-shadow:0 6px 20px rgba(184,134,11,0.1) !important;
}
.card:hover,.design-card:hover{
    box-shadow:0 12px 32px rgba(184,134,11,0.2) !important;
    border-color:rgba(212,175,55,0.4) !important;
}

/* Section titles */
.page-title{color:#b8860b !important;}
.sub-text{color:#8a6a00 !important;}

/* Topbar */
.topbar{
    background:linear-gradient(135deg,#b8860b,#d4af37) !important;
    color:#fff !important;font-weight:600;
}
.topbar span{background:rgba(0,0,0,0.25) !important;color:#fff !important;}

/* Hero section */
.hero{background:linear-gradient(135deg,#fdf0c0,#fff8e0,#fdf0c0) !important;}

/* Metal price card */
.metal-price-card{
    background:linear-gradient(145deg,#fdf0c0,#f5e090) !important;
    border:1px solid rgba(212,175,55,0.3) !important;
    box-shadow:0 8px 28px rgba(184,134,11,0.15) !important;
}
.metal-price-card h2{color:#7a5c00 !important;}
.metal-table td:last-child{color:#b8860b !important;}

/* Review section */
.home-review-section .review-left,.review-card{
    border:1px solid rgba(212,175,55,0.2) !important;
}
.feedback-btn{
    background:linear-gradient(135deg,#d4af37,#f0c040) !important;
    color:#1a1200 !important;border:none !important;
}
.feedback-btn:hover{filter:brightness(1.1);}

/* Contact section */
.contact-home{
    background:linear-gradient(135deg,#fdf0c0,#fff8e0,#fdf0c0) !important;
    border-top:2px solid rgba(212,175,55,0.3) !important;
}
.member{border:1px solid rgba(212,175,55,0.2) !important;box-shadow:0 6px 20px rgba(184,134,11,0.1) !important;}

/* Trending section */
.trending-section{background:linear-gradient(135deg,#fdf6e3,#fff8f0) !important;}

/* Scrollbar */
::-webkit-scrollbar{width:6px;}
::-webkit-scrollbar-track{background:#fdf6e3;}
::-webkit-scrollbar-thumb{background:linear-gradient(#d4af37,#b8860b);border-radius:3px;}
</style>

<div class="main-header">
<div class="navbar">
    <a href="home.php" class="logo">💎 JewelleryHub</a>

    <div class="nav-links">
        <a href="home.php" title="Home"><i class="fa-solid fa-house"></i></a>
        <div class="nav-divider"></div>
        <a href="jewellers.php" title="Jewellers"><i class="fa-solid fa-store"></i></a>
        <a href="wishlist.php" title="Wishlist"><i class="fa-regular fa-heart"></i></a>
        <a href="my_orders.php" title="My Orders" class="orders-link" style="display:flex;flex-direction:column;align-items:center;text-decoration:none;color:#d4af37;padding:0 8px;border-radius:10px;transition:.2s;">
            <i class="fa-solid fa-box"></i>
            <span>MY ORDERS</span>
        </a>
        <div class="nav-divider"></div>

        <div class="user-menu">
            <a href="#" onclick="toggleMenu();return false;" title="Account" style="color:#d4af37;font-size:18px;width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;transition:.2s;text-decoration:none;">
                <i class="fa-regular fa-user"></i>
            </a>
            <div class="dropdown" id="dropdownMenu">
                <a href="login.php">🔐 Login</a>
                <a href="registration.php">📝 Sign Up</a>
                <a href="contact.php">📞 Contact Us</a>
                <a href="logout.php">🚪 Logout</a>
            </div>
        </div>

        <a href="jcart.php" class="cart" title="Cart">
            <i class="fa-solid fa-bag-shopping"></i>
            <span class="cart-count"><?php echo isset($_SESSION['jcart']) ? array_sum($_SESSION['jcart']) : 0; ?></span>
        </a>

        <a href="reviews.php" title="Reviews"><i class="fa-regular fa-star"></i></a>
        <div class="nav-divider"></div>
        <button class="skin-icon" type="button" onclick="window.location.href='skin_tone.php'" title="Skin Tone">🧑🏽</button>
        <a href="j_login.php" class="admin-btn" title="Jeweller Login"><i class="fa-solid fa-gear"></i></a>
    </div>
</div>
</div>

<script>
function toggleMenu(){
    var menu = document.getElementById("dropdownMenu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
}
document.addEventListener("click", function(e){
    var menu = document.getElementById("dropdownMenu");
    if(menu && !e.target.closest(".user-menu")) menu.style.display = "none";
});
</script>
