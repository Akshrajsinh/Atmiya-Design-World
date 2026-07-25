<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDB();
$userId = $_SESSION['user_id'] ?? null;
$sessionId = getSessionId();

// Handle AJAX Post Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = sanitize($_POST['action'] ?? '');
    
    if ($action === 'add') {
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        $customText = sanitize($_POST['custom_text'] ?? '');

        // Handle Custom User Photo Upload
        $customImage = null;
        if (isset($_FILES['custom_image']) && $_FILES['custom_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/uploads/custom_orders/';
            $up = uploadImage($_FILES['custom_image'], $uploadDir);
            if ($up['status']) {
                $customImage = $up['filename'];
            }
        }

        if ($productId > 0) {
            // Insert cart item with custom text and custom photo
            $ins = $db->prepare("INSERT INTO cart (user_id, session_id, product_id, quantity, custom_text, custom_image) VALUES (?, ?, ?, ?, ?, ?)");
            $ins->execute([$userId, $sessionId, $productId, $quantity, $customText, $customImage]);

            echo json_encode([
                'status' => 'success',
                'message' => 'Item & custom photo added to your shopping cart!',
                'cart_count' => getCartCount()
            ]);
            exit;
        }
    }

    if ($action === 'update') {
        $cartId = (int)($_POST['cart_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);

        if ($cartId > 0 && $quantity > 0) {
            $upd = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $upd->execute([$quantity, $cartId]);
        }
        header('Location: cart.php');
        exit;
    }

    if ($action === 'remove') {
        $cartId = (int)($_POST['cart_id'] ?? 0);
        if ($cartId > 0) {
            $del = $db->prepare("DELETE FROM cart WHERE id = ?");
            $del->execute([$cartId]);
        }
        header('Location: cart.php');
        exit;
    }

    if ($action === 'apply_coupon') {
        $code = strtoupper(sanitize($_POST['coupon_code'] ?? ''));
        $stmt = $db->prepare("SELECT * FROM coupons WHERE code = ? AND status = 'active' AND expiry_date >= CURDATE()");
        $stmt->execute([$code]);
        $coupon = $stmt->fetch();

        if ($coupon) {
            $_SESSION['applied_coupon'] = $coupon;
            setFlash('success', 'Coupon "' . $code . '" applied successfully!');
        } else {
            setFlash('danger', 'Invalid or expired coupon code.');
        }
        header('Location: cart.php');
        exit;
    }
}

// Fetch Cart Items for Current User/Session
if ($userId) {
    $stmt = $db->prepare("SELECT c.*, p.title, p.price, p.image, p.slug FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
    $stmt->execute([$userId]);
} else {
    $stmt = $db->prepare("SELECT c.*, p.title, p.price, p.image, p.slug FROM cart c JOIN products p ON c.product_id = p.id WHERE c.session_id = ? AND c.user_id IS NULL");
    $stmt->execute([$sessionId]);
}
$cartItems = $stmt->fetchAll();

// Calculate Subtotal & Summaries
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$discountAmount = 0;
if (isset($_SESSION['applied_coupon'])) {
    $cp = $_SESSION['applied_coupon'];
    if ($subtotal >= $cp['min_purchase']) {
        if ($cp['type'] === 'percentage') {
            $discountAmount = ($subtotal * $cp['value']) / 100;
        } else {
            $discountAmount = $cp['value'];
        }
    } else {
        unset($_SESSION['applied_coupon']);
        setFlash('warning', 'Coupon removed. Minimum purchase requirement of ' . formatPrice($cp['min_purchase']) . ' not met.');
    }
}

$shippingFee = ($subtotal > 1500 || $subtotal == 0) ? 0.00 : 99.00;
$taxAmount = (($subtotal - $discountAmount) * 0.18); // 18% GST
$grandTotal = max(0, ($subtotal - $discountAmount + $shippingFee));

$pageTitle = "Your Shopping Cart";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="fas fa-shopping-bag text-danger me-2"></i> Shopping Cart</h2>

    <?php if(empty($cartItems)): ?>
        <div class="card border-0 shadow-sm rounded-4 text-center py-5">
            <div class="card-body">
                <i class="fas fa-shopping-cart text-muted fs-1 mb-3"></i>
                <h4 class="fw-bold">Your cart is currently empty</h4>
                <p class="text-muted">Explore our custom gift collection to add items.</p>
                <a href="shop.php" class="btn btn-primary-adw mt-2">Start Shopping</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <!-- Cart Items Table -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Product Details</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th class="pe-4 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($cartItems as $item): ?>
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="uploads/products/<?php echo e($item['image']); ?>" alt="<?php echo e($item['title']); ?>" style="width: 70px; height: 70px; object-fit: cover;" class="rounded-3">
                                            <div>
                                                <h6 class="mb-1 fw-bold"><a href="product.php?slug=<?php echo e($item['slug']); ?>"><?php echo e($item['title']); ?></a></h6>
                                                <?php if(!empty($item['custom_text'])): ?>
                                                    <span class="badge bg-warning-subtle text-dark border border-warning small d-inline-block mb-1">Note: <?php echo e($item['custom_text']); ?></span>
                                                <?php endif; ?>
                                                <?php if(!empty($item['custom_image'])): ?>
                                                    <div class="d-flex align-items-center gap-1 mt-1">
                                                        <span class="small text-danger fw-bold"><i class="fas fa-camera me-1"></i> Your Photo:</span>
                                                        <a href="uploads/custom_orders/<?php echo e($item['custom_image']); ?>" target="_blank">
                                                            <img src="uploads/custom_orders/<?php echo e($item['custom_image']); ?>" alt="User Photo" style="width: 40px; height: 40px; object-fit: cover;" class="rounded border border-danger">
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-bold"><?php echo formatPrice($item['price']); ?></td>
                                    <td>
                                        <form action="cart.php" method="POST" class="d-flex align-items-center gap-2">
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="form-control form-control-sm text-center fw-bold" style="width: 60px;" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td class="fw-bold text-danger"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                    <td class="pe-4 text-end">
                                        <form action="cart.php" method="POST">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle"><i class="fas fa-trash-alt"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Coupon Form -->
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h6 class="fw-bold mb-3"><i class="fas fa-ticket-alt text-warning me-2"></i> Apply Promo Coupon</h6>
                    <form action="cart.php" method="POST" class="d-flex gap-2">
                        <input type="hidden" name="action" value="apply_coupon">
                        <input type="text" name="coupon_code" class="form-control rounded-pill px-4" placeholder="Enter coupon code (e.g. WELCOME100)" required>
                        <button type="submit" class="btn btn-dark rounded-pill px-4 fw-bold">Apply</button>
                    </form>
                </div>
            </div>

            <!-- Order Summary Card -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-4">Order Summary</h5>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold"><?php echo formatPrice($subtotal); ?></span>
                    </div>

                    <?php if($discountAmount > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Coupon Discount (<?php echo e($_SESSION['applied_coupon']['code']); ?>)</span>
                        <span class="fw-bold">- <?php echo formatPrice($discountAmount); ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Estimated Shipping</span>
                        <span class="fw-bold"><?php echo ($shippingFee == 0) ? '<span class="text-success">FREE</span>' : formatPrice($shippingFee); ?></span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">GST (18% Included)</span>
                        <span class="fw-bold"><?php echo formatPrice($taxAmount); ?></span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-4 fs-4 fw-bold">
                        <span>Grand Total</span>
                        <span class="text-danger"><?php echo formatPrice($grandTotal); ?></span>
                    </div>

                    <a href="checkout.php" class="btn btn-primary-adw btn-lg w-100 fw-bold">Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
