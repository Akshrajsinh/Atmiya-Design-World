<?php
require_once __DIR__ . '/includes/header.php';

$db = getDB();

// 1. Metric Calculations
$totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$todayOrders = $db->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$totalRevenue = $db->query("SELECT SUM(grand_total) FROM orders WHERE payment_status = 'paid'")->fetchColumn() ?: 0;
$totalCustomers = $db->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$totalProducts = $db->query("SELECT COUNT(*) FROM products WHERE status = 'active'")->fetchColumn();
$lowStockProducts = $db->query("SELECT COUNT(*) FROM products WHERE stock_quantity <= 20 AND status = 'active'")->fetchColumn();

// 2. Fetch Recent 5 Orders
$recentOrdersStmt = $db->query("SELECT * FROM orders ORDER BY id DESC LIMIT 5");
$recentOrders = $recentOrdersStmt->fetchAll();
?>

<div class="row g-4 mb-4">
    <!-- Metric 1: Orders -->
    <div class="col-sm-6 col-lg-3">
        <div class="metric-card">
            <div>
                <span class="text-muted small fw-bold uppercase d-block mb-1">Today / Total Orders</span>
                <h3 class="fw-bold mb-0 text-dark"><?php echo $todayOrders; ?> / <?php echo $totalOrders; ?></h3>
            </div>
            <div class="metric-icon bg-danger bg-opacity-10 text-danger">
                <i class="fas fa-shopping-bag"></i>
            </div>
        </div>
    </div>

    <!-- Metric 2: Revenue -->
    <div class="col-sm-6 col-lg-3">
        <div class="metric-card">
            <div>
                <span class="text-muted small fw-bold uppercase d-block mb-1">Total Revenue</span>
                <h3 class="fw-bold mb-0 text-success"><?php echo formatPrice($totalRevenue); ?></h3>
            </div>
            <div class="metric-icon bg-success bg-opacity-10 text-success">
                <i class="fas fa-indian-rupee-sign"></i>
            </div>
        </div>
    </div>

    <!-- Metric 3: Customers -->
    <div class="col-sm-6 col-lg-3">
        <div class="metric-card">
            <div>
                <span class="text-muted small fw-bold uppercase d-block mb-1">Total Customers</span>
                <h3 class="fw-bold mb-0 text-primary"><?php echo $totalCustomers; ?></h3>
            </div>
            <div class="metric-icon bg-primary bg-opacity-10 text-primary">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Metric 4: Products & Warnings -->
    <div class="col-sm-6 col-lg-3">
        <div class="metric-card">
            <div>
                <span class="text-muted small fw-bold uppercase d-block mb-1">Active Products</span>
                <h3 class="fw-bold mb-0 text-warning"><?php echo $totalProducts; ?></h3>
                <span class="small text-danger fw-bold"><?php echo $lowStockProducts; ?> Low Stock</span>
            </div>
            <div class="metric-icon bg-warning bg-opacity-10 text-warning">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </div>
</div>

<!-- Sales Revenue Chart -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <h5 class="fw-bold mb-3"><i class="fas fa-chart-area text-danger me-2"></i> Sales & Revenue Overview</h5>
    <div style="height: 280px;">
        <canvas id="revenueChart"></canvas>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0"><i class="fas fa-clock text-primary me-2"></i> Recent Orders</h5>
        <a href="orders.php" class="btn btn-outline-danger btn-sm rounded-pill fw-bold">View All Orders &rarr;</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order #</th>
                    <th>Customer Name</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recentOrders as $ord): ?>
                <tr>
                    <td class="fw-bold text-dark">#<?php echo e($ord['order_number']); ?></td>
                    <td><?php echo e($ord['customer_name']); ?></td>
                    <td class="small text-muted"><?php echo date('M d, Y', strtotime($ord['created_at'])); ?></td>
                    <td class="fw-bold text-danger"><?php echo formatPrice($ord['grand_total']); ?></td>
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
                        <a href="order-details.php?id=<?php echo $ord['id']; ?>" class="btn btn-sm btn-light border rounded-pill px-3">Manage</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
            datasets: [{
                label: 'Monthly Revenue (₹)',
                data: [12000, 19000, 28000, 35000, 42000, 58000, 75000],
                borderColor: '#E63946',
                backgroundColor: 'rgba(230, 57, 70, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
