<?php
session_start();
include 'db.php';

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

$jid = isset($_GET['jid']) ? (int)$_GET['jid'] : 0;

$sql = "SELECT * FROM jeweller_designs WHERE jeweller_id = $jid";
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Jewellery Designs</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body{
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
        .top-bar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:15px;
        }
        .top-right{
            display:flex;
            align-items:center;
            gap:18px;
        }
        a.icon-link{
            font-size:18px;
            color:#333;
            text-decoration:none;
            margin-left:10px;
        }
        .btn-filter{
            border:none;
            border-radius:999px;
            padding:10px 24px;
            font-size:16px;
            font-weight:700;
            cursor:pointer;
            background:#ff2d78;
            color:#fff;
        }

        .layout{
            display:flex;
            align-items:flex-start;
            gap:24px;
        }

        .filter-panel{
            width:260px;
            background:#fff;
            border-radius:18px;
            box-shadow:0 12px 30px rgba(0,0,0,0.18);
            padding:18px 18px 20px;
            font-size:13px;
            display:block;
            align-self:flex-start;
            margin-left:40px;
        }
        .filter-header{
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:12px;
        }
        .filter-panel h3{
            font-size:15px;
            margin:0;
        }
        .filter-back{
            border:none;
            background:transparent;
            font-size:22px;
            cursor:pointer;
            padding:0 4px;
        }
        .filter-group{ margin-bottom:10px; }
        .filter-label{
            font-weight:500;
            margin-bottom:4px;
            display:block;
        }
        .filter-panel select{
            width:100%;
            padding:6px 8px;
            border-radius:8px;
            border:1px solid #ddd;
            font-size:13px;
        }
        .filter-actions{
            margin-top:10px;
            display:flex;
            justify-content:space-between;
            gap:8px;
        }
        .filter-actions button{
            flex:1;
            padding:7px 10px;
            border:none;
            border-radius:999px;
            font-size:12px;
            font-weight:600;
            cursor:pointer;
        }
        .btn-apply{background:#ff2d78;color:#fff;}
        .btn-clear{background:#f3f3f3;color:#555;}

        .card-grid{
            flex:1;
            display:flex;
            flex-wrap:wrap;
            gap:24px;
            margin-top:10px;
        }
        .card{
            width:300px;
            background:#fff;
            border-radius:16px;
            box-shadow:0 10px 25px rgba(0,0,0,0.15);
            overflow:hidden;
            position:relative;
        }
        .img-wrap{
            position:relative;
            width:100%;
            height:250px;
            overflow:hidden;
        }
        .img-wrap img{
            width:100%;
            height:100%;
            object-fit:cover;
        }
        .heart-form{
            position:absolute;
            top:12px;
            right:12px;
        }
        .heart-btn{
            width:34px;
            height:34px;
            border-radius:50%;
            border:none;
            background:#ffffff;
            box-shadow:0 2px 6px rgba(0,0,0,0.15);
            font-size:18px;
            line-height:34px;
            text-align:center;
            cursor:pointer;
        }
        .heart-white{ color:#cccccc; }
        .heart-pink{ color:#ff2d78; }
        .card-body{
            padding:12px 14px 14px;
            position:relative;
        }
        .name{font-size:16px;font-weight:600;margin-bottom:4px;}
        .metal{font-size:12px;color:#666;margin-bottom:4px;}
        .price{font-size:14px;font-weight:600;color:#ff2d78;margin-bottom:6px;}
        .extra{font-size:11px;color:#999;margin-bottom:8px;}
        .btn-row{display:flex;justify-content:flex-start;gap:6px;}
        .btn{
            border:none;
            border-radius:999px;
            padding:7px 14px;
            font-size:12px;
            font-weight:600;
            cursor:pointer;
        }
        .btn-cart{background:#ff2d78;color:#fff;}

        .download-icon{
            position:absolute;
            right:14px;
            bottom:14px;
            width:34px;
            height:32px;
            border-radius:6px;
            background:#f2e1e4;
            display:flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
            text-decoration:none;
            padding:0;
        }
        .download-icon img{
            width:50px;
            height:34px;
            display:block;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="page-content">
    <div class="page-wrap">
        <div class="top-bar">
            <h2>Designs</h2>
            <div class="top-right">
                <a href="jcart.php?jid=<?php echo $jid; ?>" class="icon-link">Cart 🛒</a>
                <a href="wishlist.php?jid=<?php echo $jid; ?>" class="icon-link">Wishlist ❤</a>
                <button class="btn-filter" id="filterToggle">Filter</button>
            </div>
        </div>

        <div class="layout">
            <!-- LEFT: filter -->
            <div class="filter-panel" id="filterPanel">
                <div class="filter-header">
                    <h3>Filter Designs</h3>
                    <button type="button" class="filter-back" id="filterBack">←</button>
                </div>

                <div class="filter-group">
                    <span class="filter-label">Gender</span>
                    <select id="fGender">
                        <option value="">Any</option>
                        <option value="men">Men</option>
                        <option value="women">Women</option>
                        <option value="children">Children</option>
                    </select>
                </div>

                <div class="filter-group">
                    <span class="filter-label">Price</span>
                    <select id="fPrice">
                        <option value="">Any</option>
                        <option value="0-9999">0 - 9,999</option>
                        <option value="10000-29999">10,000 - 29,999</option>
                        <option value="30000-49999">30,000 - 49,999</option>
                        <option value="50000-69999">50,000 - 69,999</option>
                        <option value="70000+">70,000 and above</option>
                    </select>
                </div>

                <div class="filter-group">
                    <span class="filter-label">Type</span>
                    <select id="fType">
                        <option value="">Any</option>
                        <option value="necklace">Necklace</option>
                        <option value="earrings">Earrings</option> <!-- fixed value -->
                        <option value="ring">Ring</option>
                        <option value="braselate">Braselate</option>
                        <option value="chain">Chain</option>
                        <option value="kada">Kada</option>
                        <option value="bangles">Bangles</option>
                        <option value="enclate">Enclate</option>
                        <option value="watch">Watch</option>
                        <option value="payal">Payal</option>
                        <option value="mangalsutra">Mangalsutra</option>
                    </select>
                </div>

                <div class="filter-group">
                    <span class="filter-label">Occasion</span>
                    <select id="fOccasion">
                        <option value="">Any</option>
                        <option value="wedding">Wedding</option>
                        <option value="party">Party</option>
                        <option value="simple">Simple</option>
                    </select>
                </div>

                <div class="filter-group">
                    <span class="filter-label">Metal</span>
                    <select id="fMetal">
                        <option value="">Any</option>
                        <option value="gold">Gold</option>
                        <option value="silver">Silver</option>
                        <option value="rose gold">Rose Gold</option>
                        <option value="diamond">Diomond</option>
                    </select>
                </div>

                <div class="filter-actions">
                    <button class="btn-apply" id="applyFilter">Apply</button>
                    <button class="btn-clear" id="clearFilter">Clear</button>
                </div>
            </div>

            <!-- RIGHT: cards -->
            <div class="card-grid" id="cardGrid">
                <?php while ($row = mysqli_fetch_assoc($res)) {
                    $id     = (int)$row['design_id'];
                    $inWish = in_array($id, $_SESSION['wishlist']);
                    $img    = htmlspecialchars($row['image']);

                    // normalized values for filtering (fix woman -> women)
                    $gender_raw = strtolower(trim($row['Gender']));
                    if ($gender_raw === 'woman') {
                        $gender = 'women';
                    } else {
                        $gender = $gender_raw;
                    }

                    $type     = strtolower(trim($row['jewellery_type']));
                    $occasion = strtolower(trim($row['occasion']));
                    $metal    = strtolower(trim($row['metal_type']));
                    $price    = (int)$row['price'];
                ?>
                    <div class="card"
                         data-gender="<?php echo $gender; ?>"
                         data-price="<?php echo $price; ?>"
                         data-type="<?php echo $type; ?>"
                         data-occasion="<?php echo $occasion; ?>"
                         data-metal="<?php echo $metal; ?>">
                        <div class="img-wrap">
                            <img src="images/<?php echo $img; ?>" alt="">
                            <form class="heart-form" method="post" action="wishlist.php">
                                <input type="hidden" name="design_id" value="<?php echo $id; ?>">
                                <input type="hidden" name="jid" value="<?php echo $jid; ?>">
                                <?php if ($inWish) { ?>
                                    <input type="hidden" name="action" value="remove">
                                    <button type="submit" class="heart-btn heart-pink">❤</button>
                                <?php } else { ?>
                                    <input type="hidden" name="action" value="add">
                                    <button type="submit" class="heart-btn heart-white">❤</button>
                                <?php } ?>
                            </form>
                        </div>
                        <div class="card-body">
                            <div class="name"><?php echo htmlspecialchars($row['jewellery_name']); ?></div>
                            <div class="metal"><?php echo htmlspecialchars($row['metal_type']); ?></div>
                            <div class="price">₹<?php echo htmlspecialchars($row['price']); ?></div>
                            <div class="extra">
                                <?php echo htmlspecialchars($row['Gender']); ?> ·
                                <?php echo htmlspecialchars($row['occasion']); ?> ·
                                <?php echo htmlspecialchars($row['jewellery_type']); ?>
                            </div>
                            <div class="btn-row">
                                <form method="post" action="jcart.php?jid=<?php echo $jid; ?>" style="margin:0;">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="design_id" value="<?php echo $id; ?>">
                                    <input type="hidden" name="jid" value="<?php echo $jid; ?>">
                                    <button type="submit" class="btn btn-cart">Add to Cart</button>
                                </form>
                            </div>

                            <a class="download-icon"
                               href="images/<?php echo $img; ?>"
                               download="<?php echo $img; ?>">
                                <img src="images/arrow.jpg" alt="download">
                            </a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<script>
const filterToggle = document.getElementById('filterToggle');
const filterPanel  = document.getElementById('filterPanel');
const filterBack   = document.getElementById('filterBack');

filterToggle.addEventListener('click', () => {
    filterPanel.style.display = (filterPanel.style.display === 'block') ? 'none' : 'block';
});

filterBack.addEventListener('click', () => {
    filterPanel.style.display = 'none';
});

const cards     = document.querySelectorAll('.card');
const fGender   = document.getElementById('fGender');
const fPrice    = document.getElementById('fPrice');
const fType     = document.getElementById('fType');
const fOccasion = document.getElementById('fOccasion');
const fMetal    = document.getElementById('fMetal');

const allTypeOptions = [
    { value: '',           label: 'Any' },
    { value: 'necklace',   label: 'Necklace' },
    { value: 'earrings',   label: 'Earrings' },
    { value: 'ring',       label: 'Ring' },
    { value: 'braselate',  label: 'Braselate' },
    { value: 'chain',      label: 'Chain' },
    { value: 'kada',       label: 'Kada' },
    { value: 'bangles',    label: 'Bangles' },
    { value: 'enclate',    label: 'Enclate' },
    { value: 'watch',      label: 'Watch' },
    { value: 'payal',      label: 'Payal' },
    { value: 'mangalsutra',label: 'Mangalsutra' }
];

function setTypeOptionsForGender(gender){
    let allowedValues;

    if(gender === 'women'){
        allowedValues = [
            '', 'necklace','earrings','ring','braselate',
            'chain','bangles','enclate','watch','payal','mangalsutra'
        ];
    }else if(gender === 'men'){
        allowedValues = [
            '', 'ring','braselate','chain','kada','watch'
        ];
    }else if(gender === 'children'){
        allowedValues = [
            '', 'earrings','ring','braselate','chain',
        ,'payal'
        ];
    }else{
        allowedValues = allTypeOptions.map(o => o.value);
    }

    fType.innerHTML = '';
    allTypeOptions.forEach(opt => {
        if(allowedValues.includes(opt.value)){
            const o = document.createElement('option');
            o.value = opt.value;
            o.textContent = opt.label;
            fType.appendChild(o);
        }
    });
}

fGender.addEventListener('change', () => {
    setTypeOptionsForGender(fGender.value);
    fType.value = '';
});

setTypeOptionsForGender(fGender.value);

function matchPrice(price, range) {
    price = parseInt(price,10);
    if (!range) return true;
    if (range === '0-9999')      return price >= 0     && price <= 9999;
    if (range === '10000-29999') return price >= 10000 && price <= 29999;
    if (range === '30000-49999') return price >= 30000 && price <= 49999;
    if (range === '50000-69999') return price >= 50000 && price <= 69999;
    if (range === '70000+')      return price >= 70000;
    return true;
}

function applyFilter() {
    const g = fGender.value.toLowerCase();
    const p = fPrice.value;
    const t = fType.value.toLowerCase();
    const o = fOccasion.value.toLowerCase();
    const m = fMetal.value.toLowerCase();

    cards.forEach(card => {
        const cg = (card.dataset.gender   || '').toLowerCase();
        const cp = card.dataset.price     || 0;
        const ct = (card.dataset.type     || '').toLowerCase();
        const co = (card.dataset.occasion || '').toLowerCase();
        const cm = (card.dataset.metal    || '').toLowerCase();

        const okGender   = !g || cg === g;
        const okPrice    = matchPrice(cp, p);
        const okType     = !t || ct === t;
        const okOccasion = !o || co === o;
        const okMetal    = !m || cm === m;

        card.style.display =
            (okGender && okPrice && okType && okOccasion && okMetal)
                ? 'block'
                : 'none';
    });
}

document.getElementById('applyFilter').addEventListener('click', applyFilter);

document.getElementById('clearFilter').addEventListener('click', () => {
    fGender.value   = '';
    fPrice.value    = '';
    fType.value     = '';
    fOccasion.value = '';
    fMetal.value    = '';
    setTypeOptionsForGender('');
    cards.forEach(card => card.style.display = 'block');
});
</script>

</body>
</html>