<!DOCTYPE html>
<html>
<head>
    <title>Special Offers - Jewellery Hub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body{
            margin:0;
            padding:0;
            font-family:'Poppins',sans-serif;
            background:linear-gradient(135deg,#ffe0f0,#fff3c4);
            min-height:100vh;
            display:flex;
            flex-direction:column;
        }
        .page-content{
            flex:1;
            display:flex;
        }
        .offers-wrapper{
            max-width:1200px;
            margin:40px auto;
            padding:0 20px 60px;
        }
        .offers-title{
            text-align:center;
            font-size:34px;
            margin-bottom:10px;
            color:#222;
        }
        .offers-sub{
            text-align:center;
            color:#555;
            margin-bottom:35px;
        }
        .video-grid{
            display:flex;
            flex-direction:column;
            gap:30px;
        }
        .video-card{
            background:#ffffff;
            border-radius:22px;
            box-shadow:0 18px 40px rgba(0,0,0,0.16);
            padding:18px 18px 24px;
            border:1px solid rgba(255,45,120,0.15);
            position:relative;
            overflow:hidden;
        }
        .video-card::before{
            content:"";
            position:absolute;
            top:-60px;
            right:-60px;
            width:180px;
            height:180px;
            background:radial-gradient(circle at center,#ffb3d1,#ff2d78);
            opacity:0.25;
        }
        .video-frame{
            width:100%;
            height:380px;
            border-radius:18px;
            border:none;
            background:#000;
        }
        .video-info{
            margin-top:14px;
            position:relative;
            z-index:1;
        }
        .video-info h3{
            font-size:18px;
            color:#222;
            margin-bottom:4px;
        }
        .video-info p{
            font-size:13px;
            color:#666;
        }
        @media(max-width:768px){
            .video-frame{
                height:220px;
            }
        }
    </style>
</head>
<body>

<div class="page-content">
    <div class="offers-wrapper">
        <h1 class="offers-title">Special Jewellery Offers</h1>
        <p class="offers-sub">Exclusive video offers from our partner jewellers.</p>

        <div class="video-grid">

            <!-- Offer 1 -->
            <div class="video-card">
                <iframe class="video-frame" src="SRC_HERE_1" allowfullscreen></iframe>
                <div class="video-info">
                    <h3>Festive Gold Collection Offer</h3>
                    <p>Limited-time festive discounts on handcrafted gold jewellery.</p>
                </div>
            </div>

            <!-- Offer 2 -->
            <div class="video-card">
                <iframe class="video-frame" src="SRC_HERE_2" allowfullscreen></iframe>
                <div class="video-info">
                    <h3>Diamond Elegance Sale</h3>
                    <p>Save on solitaire rings, necklaces and partywear sets.</p>
                </div>
            </div>

            <!-- Offer 3 -->
            <div class="video-card">
                <iframe class="video-frame" src="SRC_HERE_3" allowfullscreen></iframe>
                <div class="video-info">
                    <h3>Bridal Jewellery Mega Offer</h3>
                    <p>Complete bridal sets with special combo pricing.</p>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
