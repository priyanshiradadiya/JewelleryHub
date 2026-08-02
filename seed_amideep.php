<?php
include 'db.php';

$jewellers = [
    1 => 'Tanishq',
    2 => 'Amideep',
    3 => 'Kalyan',
    4 => 'Malabar',
    5 => 'Kalamandir',
    6 => 'Tribhuvandas',
];

$price_map = [
    'gold'      => ['simple'=>8500,  'party'=>15000, 'wedding'=>25000],
    'silver'    => ['simple'=>2500,  'party'=>5000,  'wedding'=>8000],
    'rose gold' => ['simple'=>9000,  'party'=>16000, 'wedding'=>27000],
    'diamond'   => ['simple'=>35000, 'party'=>65000, 'wedding'=>120000],
];

// Each jeweller has slightly different price multiplier to make prices look unique
$jeweller_price_factor = [
    1 => 1.00,  // Tanishq   — base price
    2 => 1.05,  // Amideep   — 5% higher
    3 => 0.95,  // Kalyan    — 5% lower
    4 => 1.10,  // Malabar   — 10% higher (premium)
    5 => 0.90,  // Kalamandir— 10% lower (budget)
    6 => 1.08,  // Tribhuvandas — 8% higher
];

$type_mul = [
    'ring'=>0.6,'earrings'=>0.7,'bangles'=>0.9,'bracelet'=>1.0,
    'braselate'=>1.0,'chain'=>1.1,'necklace'=>1.3,'nacklace'=>1.3,
    'watch'=>1.4,'kada'=>0.8,'anklets'=>0.7,'anklet'=>0.7,
    'payal'=>0.7,'mangalsutra'=>1.5,
];

$type_display = [
    'necklace'=>'Necklace','ring'=>'Ring','bracelet'=>'Bracelet',
    'braselate'=>'Bracelet','chain'=>'Chain','bangles'=>'Bangles',
    'earrings'=>'Earrings','watch'=>'Watch','kada'=>'Kada',
    'anklets'=>'Anklets','anklet'=>'Anklets','payal'=>'Payal',
    'mangalsutra'=>'Mangalsutra','nacklace'=>'Necklace',
];

$gender_map = [
    'woman'=>'women','women'=>'women','men'=>'men',
    'man'=>'men','children'=>'children','child'=>'children',
];

$skip_patterns = [
    'arrow','scanner','jft','rutu','priyanshi','mitanshi','nisha',
    'free-download','img_','tge','rhfhtg','vadapav','whatsapp',
    '1.1','1.2','1.3','2.1','mitanshi','nisha','rutu','priyanshi',
];

// Jeweller-specific name prefixes to make designs look different
$jeweller_prefix = [
    1 => ['Classic','Royal','Heritage','Timeless','Elegant'],
    2 => ['Modern','Trendy','Chic','Stylish','Contemporary'],
    3 => ['Traditional','Bridal','Festive','Ethnic','Cultural'],
    4 => ['Luxury','Premium','Exclusive','Grand','Opulent'],
    5 => ['Affordable','Daily','Simple','Casual','Everyday'],
    6 => ['Antique','Vintage','Handcrafted','Artisan','Bespoke'],
];

$images = array_merge(
    glob('images/*.jpg')  ?: [],
    glob('images/*.jpeg') ?: [],
    glob('images/*.png')  ?: []
);

// Parse all valid images
$parsed = [];
foreach ($images as $img_path) {
    $filename    = basename($img_path);
    $name_no_ext = strtolower(pathinfo($filename, PATHINFO_FILENAME));

    $skip = false;
    foreach ($skip_patterns as $p) {
        if (strpos($name_no_ext, $p) !== false) { $skip = true; break; }
    }
    if ($skip) continue;

    $parts = explode('_', $name_no_ext);
    if (count($parts) < 4) continue;

    if ($parts[0] === 'rose' && ($parts[1] ?? '') === 'gold') {
        $metal = 'rose gold'; $type = $parts[2] ?? ''; $occasion = $parts[3] ?? ''; $gender = $parts[4] ?? '';
    } else {
        $metal = $parts[0]; $type = $parts[1] ?? ''; $occasion = $parts[2] ?? ''; $gender = $parts[3] ?? '';
    }

    if ($metal === 'dimond' || $metal === 'diamond') $metal = 'diamond';
    if ($metal === 'rosegold') $metal = 'rose gold';
    if (!isset($price_map[$metal])) continue;

    $gender_clean = $gender_map[$gender] ?? '';
    if (!in_array($gender_clean, ['men','women','children'])) continue;

    $occasion_clean = in_array($occasion, ['party','wedding','simple']) ? $occasion : 'simple';
    if (!isset($type_display[$type])) continue;

    $price_base = $price_map[$metal][$occasion_clean];
    $mul        = $type_mul[$type] ?? 1.0;
    $price      = round(($price_base * $mul) / 100) * 100;

    $parsed[] = [
        'filename' => $filename,
        'metal'    => $metal,
        'type'     => strtolower($type),
        'type_display' => $type_display[$type],
        'gender'   => $gender_clean,
        'occasion' => $occasion_clean,
        'base_price' => $price,
    ];
}

$total_images = count($parsed);
echo "<h3>Found <strong>$total_images</strong> valid jewellery images.</h3>";

// Clear all 6 jewellers
mysqli_query($conn, "DELETE FROM jeweller_designs WHERE jeweller_id IN (1,2,3,4,5,6)");
echo "🗑️ Cleared old designs for all 6 jewellers.<br><br>";

$total_inserted = 0;

foreach ($jewellers as $jid => $jname) {

    // Shuffle differently for each jeweller using jeweller_id as seed
    $subset = $parsed;
    // Use a deterministic but different shuffle per jeweller
    $seed = $jid * 137 + 42;
    usort($subset, function($a, $b) use ($seed) {
        $ha = crc32($seed . $a['filename']);
        $hb = crc32($seed . $b['filename']);
        return $ha - $hb;
    });

    // Each jeweller gets ~75% of images (different 75% each)
    $count  = (int)($total_images * 0.75);
    $subset = array_slice($subset, 0, $count);

    $prefixes = $jeweller_prefix[$jid];
    $factor   = $jeweller_price_factor[$jid];
    $inserted = 0;

    foreach ($subset as $i => $d) {
        // Pick a unique prefix per item
        $prefix   = $prefixes[$i % count($prefixes)];
        $name     = $prefix . ' ' . ucfirst($d['metal']) . ' ' . $d['type_display'];
        $price    = round(($d['base_price'] * $factor) / 100) * 100;

        $img_esc  = mysqli_real_escape_string($conn, $d['filename']);
        $name_esc = mysqli_real_escape_string($conn, $name);
        $met_esc  = mysqli_real_escape_string($conn, $d['metal']);
        $typ_esc  = mysqli_real_escape_string($conn, $d['type']);
        $gen_esc  = mysqli_real_escape_string($conn, $d['gender']);
        $occ_esc  = mysqli_real_escape_string($conn, $d['occasion']);

        $sql = "INSERT INTO jeweller_designs
            (jeweller_id, jewellery_name, metal_type, price, image, Gender, occasion, jewellery_type)
            VALUES ($jid, '$name_esc', '$met_esc', $price, '$img_esc', '$gen_esc', '$occ_esc', '$typ_esc')";

        if (mysqli_query($conn, $sql)) $inserted++;
    }

    echo "✅ <strong>$jname</strong> (ID $jid) — <strong>$inserted</strong> designs inserted.<br>";
    $total_inserted += $inserted;
}

echo "<br><strong>🎉 Total: $total_inserted designs inserted across all 6 jewellers.</strong><br><br>";
echo "<div style='display:flex;gap:12px;flex-wrap:wrap;margin-top:10px;'>";
foreach ($jewellers as $jid => $jname) {
    echo "<a href='view_designs.php?jid=$jid' style='padding:8px 16px;background:#ff2d78;color:#fff;border-radius:20px;text-decoration:none;font-size:13px;'>→ $jname</a>";
}
echo "</div>";
?>
