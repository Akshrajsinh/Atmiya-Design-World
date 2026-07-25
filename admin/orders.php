<?php
require_once __DIR__ . '/includes/header.php';

$db = getDB();

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $orderStatus = sanitize($_POST['order_status'] ?? 'pending');
    $paymentStatus = sanitize($_POST['payment_status'] ?? 'pending');

    // Fetch previous order status
    $oldStmt = $db->prepare("SELECT order_status FROM orders WHERE id = ?");
    $oldStmt->execute([$orderId]);
    $oldOrder = $oldStmt->fetch();

    $upd = $db->prepare("UPDATE orders SET order_status = ?, payment_status = ? WHERE id = ?");
    $upd->execute([$orderStatus, $paymentStatus, $orderId]);

    // Handle stock updates on delivered or cancelled
    if ($oldOrder) {
        $prevStatus = $oldOrder['order_status'];
        if ($orderStatus === 'delivered' && $prevStatus !== 'delivered') {
            updateOrderStock($orderId, 'decrement');
            setFlash('success', 'Order #' . $orderId . ' marked as DELIVERED & inventory stock decremented!');
        } elseif ($orderStatus === 'cancelled' && $prevStatus === 'delivered') {
            updateOrderStock($orderId, 'increment');
            setFlash('warning', 'Order #' . $orderId . ' CANCELLED & inventory stock restored!');
        } else {
            setFlash('success', 'Order status updated successfully!');
        }
    }

    header('Location: orders.php');
    exit;
}

$statusFilter = sanitize($_GET['status'] ?? '');
$sql = "SELECT * FROM orders";
$params = [];

if (!empty($statusFilter)) {
    $sql .= " WHERE order_status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY id DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Customer Orders Manager</h4>
        <span class="text-muted small">Process orders, update delivery lifecycle status, and inspect payments</span>
    </div>

    <div class="d-flex gap-2">
        <select class="form-select rounded-pill" onchange="location = 'orders.php?status=' + this.value;" style="width: auto;">
            <option value="" <?php echo empty($statusFilter) ? 'selected' : ''; ?>>All Statuses</option>
            <option value="pending" <?php echo ($statusFilter === 'pending') ? 'selected' : ''; ?>>Pending</option>
            <option value="confirmed" <?php echo ($statusFilter === 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
            <option value="packed" <?php echo ($statusFilter === 'packed') ? 'selected' : ''; ?>>Packed</option>
            <option value="shipped" <?php echo ($statusFilter === 'shipped') ? 'selected' : ''; ?>>Shipped</option>
            <option value="delivered" <?php echo ($statusFilter === 'delivered') ? 'selected' : ''; ?>>Delivered</option>
            <option value="cancelled" <?php echo ($statusFilter === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
        </select>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Method</th>
                    <th>Payment Status</th>
                    <th>Order Lifecycle</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $ord): ?>
                <tr>
                    <td class="fw-bold text-dark">#<?php echo e($ord['order_number']); ?></td>
                    <td>
                        <div class="fw-bold"><?php echo e($ord['customer_name']); ?></div>
                        <span class="small text-muted"><?php echo e($ord['customer_phone']); ?></span>
                    </td>
                    <td class="small text-muted"><?php echo date('M d, Y', strtotime($ord['created_at'])); ?></td>
                    <td class="fw-bold text-danger"><?php echo formatPrice($ord['grand_total']); ?></td>
                    <td><span class="badge bg-light text-dark border"><?php echo strtoupper($ord['payment_method']); ?></span></td>
                    <td>
                        <span class="status-badge <?php echo ($ord['payment_status'] === 'paid') ? 'status-delivered' : 'status-pending'; ?>">
                            <?php echo strtoupper($ord['payment_status']); ?>
                        </span>
                    </td>
                    <td>
                        <span class="status-badge status-<?php echo e($ord['order_status']); ?>">
                            <?php echo strtoupper($ord['order_status']); ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="order-details.php?id=<?php echo $ord['id']; ?>" class="btn btn-sm btn-light border rounded-pill px-3">Details & Status &rarr;</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
