<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/mail.php';

$db = getDB();
$userId = $_SESSION['user_id'] ?? null;
$sessionId = getSessionId();

// Fetch Cart Items
if ($userId) {
    $stmt = $db->prepare("SELECT c.*, p.title, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
    $stmt->execute([$userId]);
} else {
    $stmt = $db->prepare("SELECT c.*, p.title, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.session_id = ? AND c.user_id IS NULL");
    $stmt->execute([$sessionId]);
}
$cartItems = $stmt->fetchAll();

if (empty($cartItems)) {
    header('Location: cart.php');
    exit;
}

// Calculate Totals
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$discountAmount = 0;
if (isset($_SESSION['applied_coupon'])) {
    $cp = $_SESSION['applied_coupon'];
    if ($subtotal >= $cp['min_purchase']) {
        $discountAmount = ($cp['type'] === 'percentage') ? ($subtotal * $cp['value']) / 100 : $cp['value'];
    }
}
$shippingFee = ($subtotal > 1500) ? 0.00 : 99.00;
$taxAmount = (($subtotal - $discountAmount) * 0.18);
$grandTotal = max(0, ($subtotal - $discountAmount + $shippingFee));

// Pre-fill user data if logged in
$currentUser = getCurrentUser();

// Handle Order Placement Form Submit (COD or Initiating Razorpay)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'place_order') {
    $fullName = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $state = sanitize($_POST['state'] ?? '');
    $pincode = sanitize($_POST['pincode'] ?? '');
    $paymentMethod = sanitize($_POST['payment_method'] ?? 'razorpay');
    $orderNumber = 'ADW-' . strtoupper(uniqid());

    if (!empty($fullName) && !empty($email) && !empty($address)) {
        // Insert Order Record
        $insOrder = $db->prepare("INSERT INTO orders (order_number, user_id, customer_name, customer_email, customer_phone, shipping_address, city, state, pincode, total_amount, discount_amount, shipping_fee, tax_amount, grand_total, payment_method, payment_status, order_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $initialPaymentStatus = ($paymentMethod === 'cod') ? 'pending' : 'pending';
        $insOrder->execute([
            $orderNumber, $userId, $fullName, $email, $phone, $address, $city, $state, $pincode,
            $subtotal, $discountAmount, $shippingFee, $taxAmount, $grandTotal, $paymentMethod,
            $initialPaymentStatus, 'pending'
        ]);
        $orderId = $db->lastInsertId();

        // Insert Order Items & Update Catalog Stock
        $itemsHtml = '<ul>';
        foreach ($cartItems as $cItem) {
            $itemTotal = $cItem['price'] * $cItem['quantity'];
            $customImg = $cItem['custom_image'] ?? null;
            $insItem = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, total, custom_text, custom_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $insItem->execute([$orderId, $cItem['product_id'], $cItem['title'], $cItem['price'], $cItem['quantity'], $itemTotal, $cItem['custom_text'], $customImg]);
            $itemsHtml .= '<li>' . e($cItem['title']) . ' x ' . $cItem['quantity'] . ' - ' . formatPrice($itemTotal) . '</li>';
        }
        $itemsHtml .= '</ul>';

        updateOrderStock($orderId, 'decrement');

        // Clear Cart
        if ($userId) {
            $db->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$userId]);
        } else {
            $db->prepare("DELETE FROM cart WHERE session_id = ? AND user_id IS NULL")->execute([$sessionId]);
        }
        unset($_SESSION['applied_coupon']);

        // Send Order Confirmation Email
        sendOrderConfirmationEmail($email, $orderNumber, $grandTotal, $itemsHtml);

        if ($paymentMethod === 'cod') {
            setFlash('success', 'Order placed successfully! Order Number: #' . $orderNumber);
            header('Location: orders.php?success=1&order=' . $orderNumber);
            exit;
        } else {
            // Redirect to Razorpay Verification Page
            header('Location: payment/razorpay/pay.php?order_id=' . $orderId);
            exit;
        }
    }
}

$pageTitle = "Checkout & Payment";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="fas fa-lock text-success me-2"></i> Secure Checkout</h2>

    <form action="checkout.php" method="POST">
        <input type="hidden" name="action" value="place_order">

        <div class="row g-4">
            <!-- Shipping Information -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-truck text-danger me-2"></i> Shipping Address</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Full Name *</label>
                            <input type="text" name="full_name" class="form-control rounded-3" value="<?php echo e($currentUser['full_name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email Address *</label>
                            <input type="email" name="email" class="form-control rounded-3" value="<?php echo e($currentUser['email'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Mobile Phone *</label>
                            <input type="tel" name="phone" class="form-control rounded-3" value="<?php echo e($currentUser['phone'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Pincode *</label>
                            <input type="text" name="pincode" class="form-control rounded-3" value="<?php echo e($currentUser['pincode'] ?? ''); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Full Address (House/Street/Locality) *</label>
                            <textarea name="address" rows="2" class="form-control rounded-3" required><?php echo e($currentUser['address'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">City *</label>
                            <input type="text" name="city" class="form-control rounded-3" value="<?php echo e($currentUser['city'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">State *</label>
                            <input type="text" name="state" class="form-control rounded-3" value="<?php echo e($currentUser['state'] ?? ''); ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Payment Method Selector -->
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-credit-card text-primary me-2"></i> Payment Method</h5>

                    <div class="form-check p-3 border rounded-3 mb-3 bg-light d-flex align-items-center justify-content-between">
                        <div>
                            <input class="form-check-input ms-0 me-3" type="radio" name="payment_method" id="pay_razorpay" value="razorpay" checked>
                            <label class="form-check-label fw-bold" for="pay_razorpay">
                                Razorpay Payment Gateway (UPI, Cards, Netbanking)
                            </label>
                            <div class="small text-muted ms-4">Instant payment via GPay, PhonePe, Cards, Wallets</div>
                        </div>
                        <i class="fas fa-shield-alt text-success fs-3"></i>
                    </div>

                    <div class="form-check p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between">
                        <div>
                            <input class="form-check-input ms-0 me-3" type="radio" name="payment_method" id="pay_cod" value="cod">
                            <label class="form-check-label fw-bold" for="pay_cod">
                                Cash on Delivery (COD)
                            </label>
                            <div class="small text-muted ms-4">Pay cash when your customized gift arrives</div>
                        </div>
                        <i class="fas fa-money-bill-wave text-warning fs-3"></i>
                    </div>
                </div>
            </div>

            <!-- Summary Breakdown -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-4">Review Order (<?php echo count($cartItems); ?> Items)</h5>

                    <div class="mb-3 overflow-auto" style="max-height: 250px;">
                        <?php foreach($cartItems as $cItem): ?>
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <img src="uploads/products/<?php echo e($cItem['image']); ?>" alt="img" style="width: 45px; height: 45px; object-fit: cover;" class="rounded-2">
                                <div>
                                    <h6 class="mb-0 small fw-bold"><?php echo e($cItem['title']); ?></h6>
                                    <span class="small text-muted">Qty: <?php echo $cItem['quantity']; ?></span>
                                </div>
                            </div>
                            <span class="fw-bold small"><?php echo formatPrice($cItem['price'] * $cItem['quantity']); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="d-flex justify-content-between mb-2"><span class="text-muted">Subtotal</span><span class="fw-bold"><?php echo formatPrice($subtotal); ?></span></div>
                    <?php if($discountAmount > 0): ?>
                        <div class="d-flex justify-content-between mb-2 text-success"><span>Discount</span><span class="fw-bold">- <?php echo formatPrice($discountAmount); ?></span></div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted">Shipping</span><span class="fw-bold"><?php echo ($shippingFee == 0) ? 'FREE' : formatPrice($shippingFee); ?></span></div>
                    <div class="d-flex justify-content-between mb-3"><span class="text-muted">18% GST Included</span><span class="fw-bold"><?php echo formatPrice($taxAmount); ?></span></div>

                    <hr>

                    <div class="d-flex justify-content-between mb-4 fs-4 fw-bold">
                        <span>Total Payable</span>
                        <span class="text-danger"><?php echo formatPrice($grandTotal); ?></span>
                    </div>

                    <button type="submit" class="btn btn-primary-adw btn-lg w-100 fw-bold">
                        <i class="fas fa-lock me-2"></i> Place Order & Pay Now
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
