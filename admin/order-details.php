<?php
require_once __DIR__ . '/includes/header.php';

$db = getDB();
$orderId = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: orders.php');
    exit;
}

$itemsStmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
$itemsStmt->execute([$orderId]);
$orderItems = $itemsStmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Order Breakdown: #<?php echo e($order['order_number']); ?></h4>
        <span class="text-muted small">Placed on <?php echo date('F d, Y - h:i A', strtotime($order['created_at'])); ?></span>
    </div>
    <div class="d-flex gap-2">
        <a href="../invoice.php?id=<?php echo $order['id']; ?>" target="_blank" class="btn btn-outline-dark rounded-pill px-4"><i class="fas fa-print me-1"></i> Print Tax Invoice</a>
        <a href="orders.php" class="btn btn-outline-secondary rounded-pill px-4">&larr; Back to Orders</a>
    </div>
</div>

<div class="row g-4">
    <!-- Order Items & Status Update -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h5 class="fw-bold mb-3">Order Items Breakdown</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orderItems as $item): ?>
                        <tr>
                            <td>
                                <h6 class="mb-0 fw-bold"><?php echo e($item['product_name']); ?></h6>
                                <?php if($item['custom_text']): ?>
                                    <span class="badge bg-warning-subtle text-dark border me-1">Custom Text: <?php echo e($item['custom_text']); ?></span>
                                <?php endif; ?>
                                <?php if(!empty($item['custom_image'])): ?>
                                    <div class="mt-2 p-2 bg-light rounded border d-flex align-items-center gap-3">
                                        <a href="../uploads/custom_orders/<?php echo e($item['custom_image']); ?>" target="_blank">
                                            <img src="../uploads/custom_orders/<?php echo e($item['custom_image']); ?>" alt="Customer Photo" style="width: 65px; height: 65px; object-fit: cover;" class="rounded border border-danger shadow-sm">
                                        </a>
                                        <div>
                                            <span class="fw-bold text-danger d-block small"><i class="fas fa-camera me-1"></i> Customer Uploaded Photo</span>
                                            <a href="../uploads/custom_orders/<?php echo e($item['custom_image']); ?>" target="_blank" download class="btn btn-sm btn-danger rounded-pill px-3 py-1 mt-1">
                                                <i class="fas fa-download me-1"></i> Download High-Res Image
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo formatPrice($item['price']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td class="text-end fw-bold"><?php echo formatPrice($item['total']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end mt-3">
                <div class="col-md-6">
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Subtotal:</span><span class="fw-bold"><?php echo formatPrice($order['total_amount']); ?></span></div>
                    <?php if($order['discount_amount'] > 0): ?>
                        <div class="d-flex justify-content-between mb-1 text-success"><span>Discount:</span><span class="fw-bold">- <?php echo formatPrice($order['discount_amount']); ?></span></div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Shipping:</span><span class="fw-bold"><?php echo formatPrice($order['shipping_fee']); ?></span></div>
                    <hr>
                    <div class="d-flex justify-content-between fs-4 fw-bold"><span>Grand Total:</span><span class="text-danger"><?php echo formatPrice($order['grand_total']); ?></span></div>
                </div>
            </div>
        </div>

        <!-- Status Lifecyle Form -->
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3">Update Order Status Lifecycle</h5>
            <form action="orders.php" method="POST">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Order Lifecycle Status</label>
                        <select name="order_status" class="form-select rounded-3">
                            <option value="pending" <?php echo ($order['order_status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo ($order['order_status'] === 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="packed" <?php echo ($order['order_status'] === 'packed') ? 'selected' : ''; ?>>Packed</option>
                            <option value="shipped" <?php echo ($order['order_status'] === 'shipped') ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?php echo ($order['order_status'] === 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo ($order['order_status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Payment Gateway Status</label>
                        <select name="payment_status" class="form-select rounded-3">
                            <option value="pending" <?php echo ($order['payment_status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="paid" <?php echo ($order['payment_status'] === 'paid') ? 'selected' : ''; ?>>Paid</option>
                            <option value="failed" <?php echo ($order['payment_status'] === 'failed') ? 'selected' : ''; ?>>Failed</option>
                            <option value="refunded" <?php echo ($order['payment_status'] === 'refunded') ? 'selected' : ''; ?>>Refunded</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-danger rounded-pill px-4 mt-3 fw-bold">Save Status Updates</button>
            </form>
        </div>
    </div>

    <!-- Customer & Delivery Info Card -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-user text-danger me-2"></i> Customer Info</h5>
            <p class="mb-1"><strong>Name:</strong> <?php echo e($order['customer_name']); ?></p>
            <p class="mb-1"><strong>Email:</strong> <?php echo e($order['customer_email']); ?></p>
            <p class="mb-0"><strong>Phone:</strong> <?php echo e($order['customer_phone']); ?></p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-map-marker-alt text-warning me-2"></i> Shipping Address</h5>
            <p class="mb-1"><?php echo e($order['shipping_address']); ?></p>
            <p class="mb-0"><?php echo e($order['city']); ?>, <?php echo e($order['state']); ?> - <?php echo e($order['pincode']); ?></p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
