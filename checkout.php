<?php
session_start();
include 'db.php';

$jid   = isset($_GET['jid']) ? (int)$_GET['jid'] : 0;
$total = isset($_SESSION['jcart_total']) ? (int)$_SESSION['jcart_total'] : 0;
$order_id = isset($_SESSION['current_order_id']) ? (int)$_SESSION['current_order_id'] : 0;
$customer_id = isset($_SESSION['cid']) ? (int)$_SESSION['cid'] : 0;

// Fallback if not coming from cart
if ($total <= 0) {
    header("Location: jcart.php?jid=".$jid);
    exit;
}

// Fetch user details
$customer_name = 'Guest User';
$customer_email = 'guest@example.com';
$customer_contact = '9999999999';

if ($customer_id > 0) {
    $res = mysqli_query($conn, "SELECT name, email, mobile FROM customers WHERE customer_id=$customer_id");
    if ($row = mysqli_fetch_assoc($res)) {
        $customer_name = $row['name'] ?: 'Guest User';
        $customer_email = $row['email'] ?: 'guest@example.com';
        $customer_contact = $row['mobile'] ?: '9999999999';
    }
}

// --- RAZORPAY SETTINGS ---
$razorpay_test_key = 'rzp_test_SeqJ0hNJxMsMc3'; // Your Key ID
$razorpay_key_secret = 'ao8P06x5Xap89J6V5fQzQTPj'; // IMPORTANT: Replace with your actual Secret Key from Dashboard

// --- GENERATE RAZORPAY ORDER ID ---
// Razorpay now strictly requires an Order ID generated on the backend to process payments (especially UPI).
$api_endpoint = "https://api.razorpay.com/v1/orders";
$orderData = [
    'receipt'         => (string)$order_id,
    'amount'          => $total * 100, // paise
    'currency'        => 'INR'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_endpoint);
curl_setopt($ch, CURLOPT_USERPWD, $razorpay_test_key . ':' . $razorpay_key_secret);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($orderData));
$response = curl_exec($ch);
curl_close($ch);

$razorpayOrderId = '';
$api_error = '';
if ($response) {
    $data = json_decode($response, true);
    if (isset($data['id'])) {
        $razorpayOrderId = $data['id'];
    } else {
        $api_error = "Error generating Razorpay Order: " . ($data['error']['description'] ?? 'Check your Key/Secret.');
    }
} else {
    $api_error = "cURL error while connecting to Razorpay API.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Secure Checkout - Razorpay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-900 via-purple-900 to-black animate-gradient">

<div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-8 relative overflow-hidden">
    
    <!-- Decorative shapes -->
    <div class="absolute -top-10 -right-10 w-32 h-32 bg-purple-200 rounded-full opacity-50 blur-2xl"></div>
    <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-indigo-200 rounded-full opacity-50 blur-2xl"></div>

    <div class="relative z-10">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Secure Payment</h1>
            <p class="text-sm text-gray-500 mt-1">Complete your transaction</p>
        </div>

        <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-5 text-center mb-6 border border-gray-100 shadow-sm">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Total Amount</p>
            <h2 class="text-4xl font-bold text-[#6c5ce7]">₹<?php echo number_format($total); ?></h2>
            <p class="text-xs text-gray-400 mt-2">Order ID: #<?php echo $order_id; ?></p>
        </div>

        <?php if ($api_error): ?>
            <!-- Show Backend API Error -->
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm font-medium">
                ⚠️ <?php echo htmlspecialchars($api_error); ?><br>
                <span class="text-xs font-normal">Did you update `$razorpay_key_secret` in checkout.php?</span>
            </div>
        <?php else: ?>
            <div class="mb-6 space-y-3 bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center text-sm border-b border-gray-50 pb-2">
                    <span class="text-gray-500">Name</span>
                    <span class="font-medium text-gray-800"><?php echo htmlspecialchars($customer_name); ?></span>
                </div>
                <div class="flex justify-between items-center text-sm border-b border-gray-50 pb-2">
                    <span class="text-gray-500">Email</span>
                    <span class="font-medium text-gray-800"><?php echo htmlspecialchars($customer_email); ?></span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500">Mobile</span>
                    <span class="font-medium text-gray-800"><?php echo htmlspecialchars($customer_contact); ?></span>
                </div>
            </div>

            <!-- Alert Box for Success/Failure Messages -->
            <div id="alertBox" class="hidden text-center p-4 rounded-xl mb-5 text-sm font-medium border transition-all duration-300"></div>

            <button id="rzp-button1"
                class="w-full bg-gradient-to-r from-[#6c5ce7] to-[#a29bfe] hover:from-[#5a4dd1] hover:to-[#8c82ff] text-white py-4 rounded-xl font-bold text-lg shadow-[0_10px_20px_rgba(108,92,231,0.3)] transition-all duration-300 transform hover:-translate-y-1">
                Pay Now
            </button>
        <?php endif; ?>

        <div class="flex items-center justify-center gap-2 mt-5 text-xs text-gray-400 font-medium">
            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            100% Secure & Encrypted
        </div>
        <p class="text-center text-[10px] text-gray-300 mt-1">Test Mode Environment</p>
    </div>

    <!-- Overlay Loader -->
    <div id="loader" class="hidden absolute inset-0 bg-white/90 z-50 flex flex-col items-center justify-center backdrop-blur-sm rounded-2xl">
        <div class="animate-spin rounded-full h-14 w-14 border-4 border-gray-200 border-t-[#6c5ce7] mb-3"></div>
        <p class="text-sm font-semibold text-gray-700 tracking-wide">Processing Payment...</p>
        <p class="text-xs text-gray-400 mt-1">Please do not close this window</p>
    </div>

</div>

<?php if (!$api_error): ?>
<!-- Razorpay Checkout Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var options = {
        "key": "<?php echo $razorpay_test_key; ?>", 
        "amount": "<?php echo $total * 100; ?>", // Amount is in currency subunits (paise)
        "currency": "INR",
        "name": "Jewellery Hub",
        "description": "Payment for Order #<?php echo $order_id; ?>",
        "image": "https://cdn.razorpay.com/logos/GHWpiO9M4oM7J6_medium.png", // Demo logo
        "order_id": "<?php echo $razorpayOrderId; ?>", // REQUIRED for UPI and modern integration
        "handler": function (response){
            // On Success Handler
            let alertBox = document.getElementById('alertBox');
            alertBox.classList.remove('hidden', 'bg-red-50', 'text-red-600', 'border-red-200');
            alertBox.classList.add('bg-green-50', 'text-green-700', 'border-green-200');
            alertBox.innerHTML = "✅ <strong>Payment Successful!</strong><br><span class='text-xs opacity-80 mt-1 block'>Txn ID: " + response.razorpay_payment_id + "</span>";
            
            document.getElementById('rzp-button1').style.display = 'none';
            document.getElementById('loader').classList.remove('hidden');

            // Send payment details to backend
            fetch('verify_payment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    order_id: <?php echo $order_id; ?>,
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_order_id: response.razorpay_order_id,
                    razorpay_signature: response.razorpay_signature,
                    status: 'Paid'
                })
            }).then(res => res.json())
              .then(data => {
                  if(data.success) {
                      setTimeout(() => {
                          window.location.href = "success.php?status=success&txn=" + response.razorpay_payment_id;
                      }, 1500); 
                  } else {
                      document.getElementById('loader').classList.add('hidden');
                      alert("Payment recorded, but database update failed.");
                  }
              }).catch(err => {
                  document.getElementById('loader').classList.add('hidden');
                  alert("Error contacting server.");
              });
        },
        "prefill": {
            "name": "<?php echo htmlspecialchars($customer_name); ?>",
            "email": "<?php echo htmlspecialchars($customer_email); ?>",
            "contact": "<?php echo htmlspecialchars($customer_contact); ?>"
        },
        "theme": {
            "color": "#6c5ce7"
        }
    };
    
    var rzp1 = new Razorpay(options);
    
    // On Failure Handler
    rzp1.on('payment.failed', function (response){
        let alertBox = document.getElementById('alertBox');
        alertBox.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'border-green-200');
        alertBox.classList.add('bg-red-50', 'text-red-600', 'border-red-200');
        
        let errorMsg = response.error.description || "Payment Failed.";
        alertBox.innerHTML = "❌ <strong>Payment Failed</strong><br><span class='text-xs opacity-80 mt-1 block'>" + errorMsg + "</span>";
        
        // Save failed status to DB
        fetch('verify_payment.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                order_id: <?php echo $order_id; ?>,
                status: 'Failed',
                reason: errorMsg
            })
        });
    });

    document.getElementById('rzp-button1').onclick = function(e){
        rzp1.open();
        e.preventDefault();
    }
</script>
<?php endif; ?>

</body>
</html>