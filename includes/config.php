<?php
// Atmiya Design World Configuration File

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// System Timezone
date_default_timezone_set('Asia/Kolkata');

// Database Credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'atmiya_design_world');

// Base URL & Paths
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://";
$domainName = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
define('BASE_URL', $protocol . $domainName . '/Atmiya_design/');
define('ADMIN_URL', BASE_URL . 'admin/');

// Site Branding Defaults
define('SITE_NAME', 'Atmiya Design World');
define('SITE_TAGLINE', 'Designing Smiles, Delivering Memories.');
define('CURRENCY_SYMBOL', '₹');

// Upload Paths
define('UPLOAD_PRODUCT_PATH', __DIR__ . '/../uploads/products/');
define('UPLOAD_CATEGORY_PATH', __DIR__ . '/../uploads/categories/');
define('UPLOAD_BANNER_PATH', __DIR__ . '/../uploads/banners/');
define('UPLOAD_BLOG_PATH', __DIR__ . '/../uploads/blog/');

// Error Reporting (Development Mode)
error_reporting(E_ALL);
ini_set('display_errors', 1);
