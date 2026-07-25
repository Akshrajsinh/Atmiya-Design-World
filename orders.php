<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$db = getDB();
$userId = $_SESSION['user_id'] ?? null;

// Guest Order Tracking Search
$trackOrderNum = sanitize($_GET['order'] ?? '');
$orders = [];

if ($userId) {
    $stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? OR order_number = ? ORDER BY id DESC");
    $stmt->execute([$userId, $trackOrderNum]);
    $orders = $stmt->fetchAll();
} elseif (!empty($trackOrderNum)) {
    $stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ? ORDER BY id DESC");
    $stmt->execute([$trackOrderNum]);
    $orders = $stmt->fetchAll();
}

$pageTitle = "Track Orders & History";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="fas fa-box-open text-danger me-2"></i> Order History & Tracking</h2>
            <p class="text-muted small mb-0">Track live order statuses and download tax invoices</p>
        </div>

        <!-- Track Order Search Form -->
        <form action="orders.php" method="GET" class="mt-3 mt-md-0 d-flex gap-2">
            <input type="text" name="order" class="form-control rounded-pill px-4" placeholder="Enter Order # (e.g. ADW-64F...)" value="<?php echo e($trackOrderNum); ?>" required>
            <button type="submit" class="btn btn-dark rounded-pill px-4 fw-bold">Track</button>
        </form>
    </div>

    <?php if(empty($orders)): ?>
        <div class="card border-0 shadow-sm rounded-4 text-center py-5">
            <div class="card-body">
                <i class="fas fa-search-location text-muted fs-1 mb-3"></i>
                <h4 class="fw-bold">No orders found</h4>
                <p class="text-muted">You have not placed any orders yet, or enter your order number above to track.</p>
                <a href="shop.php" class="btn btn-primary-adw mt-2">Explore Gifts Catalog</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach($orders as $ord): ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
                    <div class="card-header bg-light p-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                        <div>
                            <span class="small text-muted me-2">Order Date: <?php echo date('M d, Y - h:i A', strtotime($ord['created_at'])); ?></span>
                            <span class="fw-bold text-dark me-3">#<?php echo e($ord['order_number']); ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-1 rounded-pill">Status: <?php echo strtoupper($ord['order_status']); ?></span>
                            <span class="badge bg-success-subtle text-success border border-success px-3 py-1 rounded-pill">Payment: <?php echo strtoupper($ord['payment_status']); ?></span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-7">
                                <h6 class="fw-bold text-dark mb-1">Customer & Delivery Details:</h6>
                                <p class="small text-muted mb-1"><strong>Name:</strong> <?php echo e($ord['customer_name']); ?> | <strong>Phone:</strong> <?php echo e($ord['customer_phone']); ?></p>
                                <p class="small text-muted mb-2"><strong>Address:</strong> <?php echo e($ord['shipping_address']); ?>, <?php echo e($ord['city']); ?>, <?php echo e($ord['state']); ?> - <?php echo e($ord['pincode']); ?></p>

                                <!-- Items List -->
                                <?php
                                $itemStmt = $db->prepare("SELECT oi.*, p.slug, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                                $itemStmt->execute([$ord['id']]);
                                $items = $itemStmt->fetchAll();
                                ?>
                                <div class="bg-light p-2 rounded-3 border">
                                    <?php foreach($items as $it): ?>
                                    <div class="d-flex align-items-center justify-content-between py-1 border-bottom last-border-0">
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="uploads/products/<?php echo e($it['image']); ?>" alt="Product" style="width: 40px; height: 40px; object-fit: cover;" class="rounded">
                                            <a href="product.php?slug=<?php echo e($it['slug']); ?>" class="fw-bold text-dark small text-decoration-none"><?php echo e($it['product_name']); ?> (x<?php echo $it['quantity']; ?>)</a>
                                        </div>
                                        <?php if(strtolower($ord['order_status']) === 'delivered'): ?>
                                            <a href="product.php?slug=<?php echo e($it['slug']); ?>#rev-pane" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 small fw-bold">
                                                <i class="fas fa-star text-warning me-1"></i> Write Review & Photo
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <span class="small text-muted d-block">Grand Total Paid</span>
                                <span class="fs-3 fw-bold text-danger"><?php echo formatPrice($ord['grand_total']); ?></span>
                                <div class="mt-2">
                                    <a href="invoice.php?id=<?php echo $ord['id']; ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3" target="_blank"><i class="fas fa-file-invoice me-1"></i> Print Invoice</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
