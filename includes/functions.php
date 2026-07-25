<?php
// Core Helper Functions for Atmiya Design World

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/auth.php';

// Sanitize String Inputs
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Format Currency
function formatPrice($amount) {
    return CURRENCY_SYMBOL . ' ' . number_format((float)$amount, 2);
}

// Fetch Dynamic Setting from DB
function getSetting($key, $default = '') {
    $db = getDB();
    $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result ? $result['setting_value'] : $default;
}

// Slug Generator
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'n-a' : $text;
}

// Flash Notifications
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type, // success, danger, warning, info
        'message' => $message
    ];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// CSRF Protection
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Session Session ID for Guest Cart
function getSessionId() {
    if (empty($_SESSION['guest_session_id'])) {
        $_SESSION['guest_session_id'] = session_id();
    }
    return $_SESSION['guest_session_id'];
}

// Cart Items Count
function getCartCount() {
    $db = getDB();
    $userId = $_SESSION['user_id'] ?? null;
    $sessionId = getSessionId();

    if ($userId) {
        $stmt = $db->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
        $stmt->execute([$userId]);
    } else {
        $stmt = $db->prepare("SELECT SUM(quantity) as total FROM cart WHERE session_id = ? AND user_id IS NULL");
        $stmt->execute([$sessionId]);
    }

    $res = $stmt->fetch();
    return (int)($res['total'] ?? 0);
}

// Wishlist Count
function getWishlistCount() {
    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) return 0;
    $db = getDB();
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM wishlist WHERE user_id = ?");
    $stmt->execute([$userId]);
    $res = $stmt->fetch();
    return (int)($res['total'] ?? 0);
}

// Calculate Star Ratings HTML
function renderStarRating($rating) {
    $html = '<div class="star-rating text-warning d-inline-flex gap-1 align-items-center">';
    $full = floor($rating);
    $half = ($rating - $full) >= 0.5;
    
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $full) {
            $html .= '<i class="fas fa-star"></i>';
        } elseif ($i == $full + 1 && $half) {
            $html .= '<i class="fas fa-star-half-alt"></i>';
        } else {
            $html .= '<i class="far fa-star"></i>';
        }
    }
    $html .= ' <span class="ms-1 text-muted small">(' . number_format($rating, 1) . ')</span></div>';
    return $html;
}

// Image Upload Handler
function uploadImage($file, $targetDir, $allowedTypes = ['jpg', 'jpeg', 'png', 'webp']) {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['status' => false, 'message' => 'Upload error or no file selected.'];
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedTypes)) {
        return ['status' => false, 'message' => 'Invalid file extension. Allowed: ' . implode(', ', $allowedTypes)];
    }

    $filename = uniqid('adw_', true) . '.' . $ext;
    $targetPath = $targetDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['status' => true, 'filename' => $filename];
    }

    return ['status' => false, 'message' => 'Failed to move uploaded file.'];
}

// Update Product Inventory Stock for Orders
function updateOrderStock($orderId, $action = 'decrement') {
    $db = getDB();
    $stmt = $db->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
    $stmt->execute([$orderId]);
    $items = $stmt->fetchAll();

    foreach ($items as $item) {
        if ($action === 'decrement') {
            $upd = $db->prepare("UPDATE products SET stock_quantity = GREATEST(0, stock_quantity - ?) WHERE id = ?");
            $upd->execute([$item['quantity'], $item['product_id']]);
        } elseif ($action === 'increment') {
            $upd = $db->prepare("UPDATE products SET stock_quantity = stock_quantity + ? WHERE id = ?");
            $upd->execute([$item['quantity'], $item['product_id']]);
        }
    }
}
