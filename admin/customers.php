<?php
require_once __DIR__ . '/includes/header.php';

$db = getDB();

// Handle User Status Toggle
if (isset($_GET['toggle_status'])) {
    $userId = (int)$_GET['toggle_status'];
    $stmt = $db->prepare("SELECT status FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $u = $stmt->fetch();

    if ($u) {
        $newStatus = ($u['status'] === 'active') ? 'blocked' : 'active';
        $upd = $db->prepare("UPDATE users SET status = ? WHERE id = ?");
        $upd->execute([$newStatus, $userId]);
        setFlash('info', 'Customer account status updated to ' . $newStatus);
    }
    header('Location: customers.php');
    exit;
}

$customers = $db->query("SELECT u.*, COUNT(o.id) as total_orders FROM users u LEFT JOIN orders o ON u.id = o.user_id WHERE u.role = 'customer' GROUP BY u.id ORDER BY u.id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Registered Customers</h4>
        <span class="text-muted small">Manage customer accounts, search profiles, and block/unblock access</span>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Total Orders</th>
                    <th>Account Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($customers as $c): ?>
                <tr>
                    <td class="fw-bold text-dark"><?php echo e($c['full_name']); ?></td>
                    <td><?php echo e($c['email']); ?></td>
                    <td><?php echo e($c['phone'] ?: 'N/A'); ?></td>
                    <td><span class="badge bg-light text-dark border"><?php echo $c['total_orders']; ?> Orders</span></td>
                    <td>
                        <span class="badge <?php echo ($c['status'] === 'active') ? 'bg-success' : 'bg-danger'; ?>">
                            <?php echo strtoupper($c['status']); ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="customers.php?toggle_status=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                            <?php echo ($c['status'] === 'active') ? 'Block User' : 'Unblock'; ?>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
