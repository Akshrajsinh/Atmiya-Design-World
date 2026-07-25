<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $paymentId = sanitize($_POST['razorpay_payment_id'] ?? '');
    $signature = sanitize($_POST['razorpay_signature'] ?? '');

    if ($orderId > 0 && !empty($paymentId)) {
        // Update Order Payment Status to Paid
        $upd = $db->prepare("UPDATE orders SET payment_status = 'paid', order_status = 'confirmed', razorpay_payment_id = ?, razorpay_signature = ? WHERE id = ?");
        $upd->execute([$paymentId, $signature, $orderId]);

        // Get Order Info for Flash Message
        $stmt = $db->prepare("SELECT order_number FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
        $ord = $stmt->fetch();

        setFlash('success', 'Payment successful! Your order #' . $ord['order_number'] . ' is confirmed.');
        header('Location: ../../orders.php?success=1&order=' . $ord['order_number']);
        exit;
    }
}

setFlash('danger', 'Payment verification failed. Please contact support.');
header('Location: ../../cart.php');
exit;
