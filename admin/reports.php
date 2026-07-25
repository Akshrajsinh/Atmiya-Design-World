<?php
require_once __DIR__ . '/includes/header.php';

$db = getDB();

// CSV Export Trigger
if (isset($_GET['export']) && $_GET['export'] === 'sales_csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="Atmiya_Sales_Report_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Order Number', 'Customer Name', 'Date', 'Total Amount', 'Payment Method', 'Payment Status', 'Order Status']);
    
    $rows = $db->query("SELECT order_number, customer_name, created_at, grand_total, payment_method, payment_status, order_status FROM orders ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        fputcsv($output, $row);
    }
    exit;
}

$salesSummary = $db->query("SELECT 
    COUNT(*) as total_orders,
    SUM(grand_total) as total_revenue,
    SUM(tax_amount) as total_gst,
    SUM(discount_amount) as total_discounts
    FROM orders WHERE payment_status = 'paid'")->fetch();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Sales & Financial Reports</h4>
        <span class="text-muted small">Analyze revenue trends, GST taxes, and download CSV report data</span>
    </div>
    <a href="reports.php?export=sales_csv" class="btn btn-success rounded-pill px-4 fw-bold"><i class="fas fa-file-excel me-1"></i> Export Sales CSV</a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
            <span class="text-muted small fw-bold uppercase">Total Paid Orders</span>
            <h3 class="fw-bold text-dark mt-2"><?php echo $salesSummary['total_orders'] ?: 0; ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
            <span class="text-muted small fw-bold uppercase">Total Gross Sales</span>
            <h3 class="fw-bold text-success mt-2"><?php echo formatPrice($salesSummary['total_revenue'] ?: 0); ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
            <span class="text-muted small fw-bold uppercase">Total 18% GST Collected</span>
            <h3 class="fw-bold text-info mt-2"><?php echo formatPrice($salesSummary['total_gst'] ?: 0); ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
            <span class="text-muted small fw-bold uppercase">Discounts Given</span>
            <h3 class="fw-bold text-danger mt-2"><?php echo formatPrice($salesSummary['total_discounts'] ?: 0); ?></h3>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
