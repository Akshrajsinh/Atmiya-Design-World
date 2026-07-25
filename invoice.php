<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDB();
$orderId = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    die("Invoice not found.");
}

$itemsStmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
$itemsStmt->execute([$orderId]);
$orderItems = $itemsStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tax Invoice - #<?php echo e($order['order_number']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #fff; color: #333; }
        .invoice-card { max-width: 800px; margin: 40px auto; border: 1px solid #ddd; padding: 40px; border-radius: 12px; }
        @media print {
            .no-print { display: none !important; }
            .invoice-card { border: none; margin: 0; width: 100%; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>

<div class="invoice-card">
    <!-- Top Action Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <a href="orders.php" class="btn btn-outline-secondary btn-sm">&larr; Back to Orders</a>
        <button onclick="window.print()" class="btn btn-danger btn-sm fw-bold"><i class="fas fa-print"></i> Print Invoice</button>
    </div>

    <!-- Invoice Header -->
    <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
        <div>
            <h2 class="fw-bold text-danger mb-1"><?php echo e(getSetting('site_title', 'Atmiya Design World')); ?></h2>
            <p class="small text-muted mb-0"><?php echo e(getSetting('tagline')); ?></p>
            <p class="small text-muted mb-0"><?php echo e(getSetting('contact_address')); ?></p>
            <p class="small text-muted mb-0">Email: <?php echo e(getSetting('contact_email')); ?> | GSTIN: 24AAACA1234F1Z9</p>
        </div>
        <div class="text-end">
            <h4 class="fw-bold text-dark mb-1">TAX INVOICE</h4>
            <span class="badge bg-dark">#<?php echo e($order['order_number']); ?></span>
            <div class="small text-muted mt-2">Date: <?php echo date('d M Y', strtotime($order['created_at'])); ?></div>
        </div>
    </div>

    <!-- Customer & Shipping Information -->
    <div class="row mb-4">
        <div class="col-6">
            <h6 class="fw-bold text-muted uppercase small">Billed / Shipped To:</h6>
            <h5 class="fw-bold mb-1"><?php echo e($order['customer_name']); ?></h5>
            <p class="small mb-1"><?php echo e($order['shipping_address']); ?></p>
            <p class="small mb-1"><?php echo e($order['city']); ?>, <?php echo e($order['state']); ?> - <?php echo e($order['pincode']); ?></p>
            <p class="small mb-0">Phone: <?php echo e($order['customer_phone']); ?> | Email: <?php echo e($order['customer_email']); ?></p>
        </div>
        <div class="col-6 text-end">
            <h6 class="fw-bold text-muted uppercase small">Payment Details:</h6>
            <p class="small mb-1"><strong>Payment Method:</strong> <?php echo strtoupper($order['payment_method']); ?></p>
            <p class="small mb-1"><strong>Payment Status:</strong> <span class="badge bg-success"><?php echo strtoupper($order['payment_status']); ?></span></p>
            <?php if($order['razorpay_payment_id']): ?>
                <p class="small mb-0"><strong>Transaction ID:</strong> <?php echo e($order['razorpay_payment_id']); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Items Table -->
    <table class="table table-bordered align-middle mb-4">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Item Description</th>
                <th class="text-center">Price</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($orderItems as $idx => $item): ?>
            <tr>
                <td><?php echo $idx + 1; ?></td>
                <td>
                    <div class="fw-bold"><?php echo e($item['product_name']); ?></div>
                    <?php if($item['custom_text']): ?>
                        <small class="text-muted d-block">Custom Note: <?php echo e($item['custom_text']); ?></small>
                    <?php endif; ?>
                    <?php if(!empty($item['custom_image'])): ?>
                        <div class="mt-1 d-flex align-items-center gap-2">
                            <small class="text-danger fw-bold">Customer Photo:</small>
                            <img src="uploads/custom_orders/<?php echo e($item['custom_image']); ?>" alt="Customer Photo" style="width: 45px; height: 45px; object-fit: cover;" class="rounded border">
                        </div>
                    <?php endif; ?>
                </td>
                <td class="text-center"><?php echo formatPrice($item['price']); ?></td>
                <td class="text-center"><?php echo $item['quantity']; ?></td>
                <td class="text-end fw-bold"><?php echo formatPrice($item['total']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Total Calculations -->
    <div class="row justify-content-end mb-4">
        <div class="col-6">
            <table class="table table-borderless small">
                <tr>
                    <td class="text-muted">Subtotal:</td>
                    <td class="text-end fw-bold"><?php echo formatPrice($order['total_amount']); ?></td>
                </tr>
                <?php if($order['discount_amount'] > 0): ?>
                <tr class="text-success">
                    <td>Discount:</td>
                    <td class="text-end fw-bold">- <?php echo formatPrice($order['discount_amount']); ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td class="text-muted">Shipping Charges:</td>
                    <td class="text-end fw-bold"><?php echo formatPrice($order['shipping_fee']); ?></td>
                </tr>
                <tr>
                    <td class="text-muted">GST (18% Included):</td>
                    <td class="text-end fw-bold"><?php echo formatPrice($order['tax_amount']); ?></td>
                </tr>
                <tr class="border-top fs-5">
                    <td class="fw-bold">Grand Total:</td>
                    <td class="text-end fw-bold text-danger"><?php echo formatPrice($order['grand_total']); ?></td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Footer Note -->
    <div class="border-top pt-3 text-center text-muted small">
        Thank you for shopping with Atmiya Design World! For support, email us at <?php echo e(getSetting('contact_email')); ?>.
    </div>
</div>

</body>
</html>
