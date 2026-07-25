<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

requireAdmin();
$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Atmiya Design World</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Admin CSS -->
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">

<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="admin-sidebar-brand d-flex align-items-center gap-2">
            <i class="fas fa-gift text-danger fs-3"></i>
            <span>Atmiya <span class="text-warning">Admin</span></span>
        </div>
        <ul class="admin-sidebar-menu">
            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
            </li>
            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'products.php' || basename($_SERVER['PHP_SELF']) == 'product-add.php' || basename($_SERVER['PHP_SELF']) == 'product-edit.php') ? 'active' : ''; ?>">
                <a href="products.php"><i class="fas fa-box"></i> Products Catalog</a>
            </li>
            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'categories.php') ? 'active' : ''; ?>">
                <a href="categories.php"><i class="fas fa-tags"></i> Categories</a>
            </li>
            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'orders.php' || basename($_SERVER['PHP_SELF']) == 'order-details.php') ? 'active' : ''; ?>">
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders Manager</a>
            </li>
            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'customers.php') ? 'active' : ''; ?>">
                <a href="customers.php"><i class="fas fa-users"></i> Customers</a>
            </li>
            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'coupons.php') ? 'active' : ''; ?>">
                <a href="coupons.php"><i class="fas fa-ticket-alt"></i> Coupons</a>
            </li>
            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'banners.php') ? 'active' : ''; ?>">
                <a href="banners.php"><i class="fas fa-images"></i> Banners & Sliders</a>
            </li>
            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'reviews.php') ? 'active' : ''; ?>">
                <a href="reviews.php"><i class="fas fa-star"></i> Customer Reviews</a>
            </li>
            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'reports.php') ? 'active' : ''; ?>">
                <a href="reports.php"><i class="fas fa-file-alt"></i> Sales Reports</a>
            </li>
            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'settings.php') ? 'active' : ''; ?>">
                <a href="settings.php"><i class="fas fa-cog"></i> Site Settings</a>
            </li>
            <li class="mt-4">
                <a href="../index.php" target="_blank" class="text-info"><i class="fas fa-external-link-alt"></i> View Website</a>
            </li>
            <li>
                <a href="../login.php?logout=1" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </li>
        </ul>
    </aside>

    <!-- Main Content Container -->
    <main class="admin-main-content">
        <!-- Topbar -->
        <div class="admin-topbar">
            <div>
                <h5 class="fw-bold mb-0 text-dark">Control Center</h5>
                <span class="small text-muted">Atmiya Design World Administration</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-danger px-3 py-2 rounded-pill"><i class="fas fa-user-shield me-1"></i> Administrator</span>
                <span class="fw-bold text-dark"><?php echo e($currentUser['full_name']); ?></span>
            </div>
        </div>

        <?php $flash = getFlash(); if ($flash): ?>
        <div class="alert alert-<?php echo e($flash['type']); ?> alert-dismissible fade show rounded-3 shadow-sm mb-4">
            <i class="fas fa-info-circle me-2"></i> <?php echo e($flash['message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
