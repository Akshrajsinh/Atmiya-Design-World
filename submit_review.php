<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int)($_POST['product_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 5);
    $reviewText = sanitize($_POST['review_text'] ?? '');
    $reviewerName = sanitize($_POST['user_name'] ?? '');
    $userId = $_SESSION['user_id'] ?? null;

    if (empty($reviewerName) && $userId) {
        $user = getCurrentUser();
        $reviewerName = $user['full_name'] ?? 'Verified Buyer';
    }

    if ($productId > 0 && !empty($reviewText)) {
        $db = getDB();

        // Handle Optional Customer Review Image Upload
        $reviewImage = null;
        if (isset($_FILES['review_image']) && $_FILES['review_image']['error'] === UPLOAD_ERR_OK) {
            $up = uploadImage($_FILES['review_image'], UPLOAD_PRODUCT_PATH);
            if ($up['status']) {
                $reviewImage = $up['filename'];
            }
        }

        // Insert Review Record
        $ins = $db->prepare("INSERT INTO reviews (product_id, user_id, user_name, rating, review_text, review_image, status) VALUES (?, ?, ?, ?, ?, ?, 'approved')");
        $ins->execute([$productId, $userId, $reviewerName, $rating, $reviewText, $reviewImage]);

        // Recalculate Product Rating & Review Count
        $calcStmt = $db->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM reviews WHERE product_id = ? AND status = 'approved'");
        $calcStmt->execute([$productId]);
        $calc = $calcStmt->fetch();

        $updProduct = $db->prepare("UPDATE products SET rating = ?, review_count = ? WHERE id = ?");
        $updProduct->execute([$calc['avg_rating'], $calc['count'], $productId]);

        setFlash('success', 'Thank you for your rating and photo feedback!');
    }
}

$redirect = $_SERVER['HTTP_REFERER'] ?? 'orders.php';
header('Location: ' . $redirect);
exit;
