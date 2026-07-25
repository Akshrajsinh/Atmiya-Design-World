<?php
require_once __DIR__ . '/includes/header.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_coupon') {
    $code = strtoupper(sanitize($_POST['code'] ?? ''));
    $type = sanitize($_POST['type'] ?? 'percentage');
    $value = (float)($_POST['value'] ?? 0);
    $minPurchase = (float)($_POST['min_purchase'] ?? 0);
    $expiryDate = sanitize($_POST['expiry_date'] ?? date('Y-12-31'));

    $ins = $db->prepare("INSERT INTO coupons (code, type, value, min_purchase, expiry_date) VALUES (?, ?, ?, ?, ?)");
    $ins->execute([$code, $type, $value, $minPurchase, $expiryDate]);

    setFlash('success', 'Coupon code "' . $code . '" created!');
    header('Location: coupons.php');
    exit;
}

if (isset($_GET['delete'])) {
    $cpId = (int)$_GET['delete'];
    $db->prepare("DELETE FROM coupons WHERE id = ?")->execute([$cpId]);
    setFlash('success', 'Coupon deleted.');
    header('Location: coupons.php');
    exit;
}

$coupons = $db->query("SELECT * FROM coupons ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Discount Coupon Management</h4>
        <span class="text-muted small">Create promotional discount codes, percentage OFF, and expiry rules</span>
    </div>
    <button class="btn btn-danger rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addCouponModal"><i class="fas fa-plus me-1"></i> Create Coupon</button>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Discount Type</th>
                    <th>Value</th>
                    <th>Min Spend</th>
                    <th>Expiry Date</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($coupons as $cp): ?>
                <tr>
                    <td class="fw-bold"><span class="badge bg-dark px-3 py-2"><?php echo e($cp['code']); ?></span></td>
                    <td><span class="badge bg-light text-dark border"><?php echo strtoupper($cp['type']); ?></span></td>
                    <td class="fw-bold text-success"><?php echo ($cp['type'] === 'percentage') ? $cp['value'] . '%' : formatPrice($cp['value']); ?></td>
                    <td><?php echo formatPrice($cp['min_purchase']); ?></td>
                    <td class="small text-muted"><?php echo date('M d, Y', strtotime($cp['expiry_date'])); ?></td>
                    <td class="text-end">
                        <a href="coupons.php?delete=<?php echo $cp['id']; ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Delete coupon?');"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Add Coupon -->
<div class="modal fade" id="addCouponModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Create New Coupon Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="coupons.php" method="POST">
                <input type="hidden" name="action" value="add_coupon">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Coupon Code *</label>
                        <input type="text" name="code" class="form-control rounded-3" placeholder="e.g. FESTIVE20" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Discount Type</label>
                        <select name="type" class="form-select rounded-3">
                            <option value="percentage">Percentage Discount (%)</option>
                            <option value="fixed">Fixed Amount (₹)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Discount Value *</label>
                        <input type="number" step="0.01" name="value" class="form-control rounded-3" placeholder="15" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Minimum Order Purchase (₹)</label>
                        <input type="number" step="0.01" name="min_purchase" class="form-control rounded-3" value="500">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Expiry Date</label>
                        <input type="date" name="expiry_date" class="form-control rounded-3" value="<?php echo date('Y-12-31'); ?>" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-danger rounded-pill w-100 fw-bold">Publish Coupon Code</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
