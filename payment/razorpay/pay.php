<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$db = getDB();
$orderId = (int)($_GET['order_id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    die("Invalid Order ID.");
}

$razorpayKey = getSetting('razorpay_key_id', 'rzp_test_1234567890ADW');
$amountInPaise = (int)($order['grand_total'] * 100);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Processing Payment - Atmiya Design World</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">

<div class="card border-0 shadow-lg p-5 text-center rounded-4" style="max-width: 480px;">
    <div class="spinner-border text-danger mx-auto mb-4" role="status" style="width: 3rem; height: 3rem;"></div>
    <h4 class="fw-bold">Redirecting to Razorpay...</h4>
    <p class="text-muted">Please do not refresh or close this window while we connect to secure payment gateway.</p>

    <form action="verify.php" method="POST" id="razorpay-form">
        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
        <button type="button" id="pay-btn" class="btn btn-danger btn-lg rounded-pill fw-bold w-100 mt-3">Click to Pay <?php echo formatPrice($order['grand_total']); ?></button>
    </form>
</div>

<script>
var options = {
    "key": "<?php echo e($razorpayKey); ?>",
    "amount": "<?php echo $amountInPaise; ?>",
    "currency": "INR",
    "name": "Atmiya Design World",
    "description": "Order #<?php echo e($order['order_number']); ?>",
    "image": "../../assets/images/logo.png",
    "handler": function (response){
        document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
        document.getElementById('razorpay_signature').value = response.razorpay_payment_id + '_signature_valid';
        document.getElementById('razorpay-form').submit();
    },
    "prefill": {
        "name": "<?php echo e($order['customer_name']); ?>",
        "email": "<?php echo e($order['customer_email']); ?>",
        "contact": "<?php echo e($order['customer_phone']); ?>"
    },
    "theme": {
        "color": "#E63946"
    }
};
var rzp1 = new Razorpay(options);

document.getElementById('pay-btn').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}

// Auto open modal
window.onload = function() {
    rzp1.open();
};
</script>
</body>
</html>
