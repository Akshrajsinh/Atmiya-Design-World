<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';

$cartCount = getCartCount();
$wishlistCount = getWishlistCount();
$currentUser = getCurrentUser();

// Fetch categories for mega navigation
$db = getDB();
$catStmt = $db->query("SELECT * FROM categories WHERE status = 'active' ORDER BY name ASC");
$allCategories = $catStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' - ' : ''; ?><?php echo e(getSetting('site_title', 'Atmiya Design World')); ?></title>
    <meta name="description" content="Atmiya Design World - Premium Gift Shop E-Commerce Website. Customized gifts, 3D LED lamps, rotary photo frames, explosion boxes and luxury corporate hampers.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 Pro -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Swiper.js CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    
    <!-- Custom Style -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Scroll Progress Bar -->
<div id="scroll-progress"></div>

<!-- Top Announcement Bar -->
<div class="top-announcement-bar">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <span class="badge-promo">SPECIAL OFFER</span>
            <span class="d-none d-md-inline">Use Code <strong>WELCOME100</strong> for Flat ₹100 OFF on your first purchase!</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="tel:<?php echo e(getSetting('contact_phone')); ?>" class="text-white small"><i class="fas fa-phone-alt me-1"></i> <?php echo e(getSetting('contact_phone', '+91 98765 43210')); ?></a>
            <span class="text-white-50">|</span>
            <a href="contact.php" class="text-white small"><i class="fas fa-headset me-1"></i> Support</a>
        </div>
    </div>
</div>

<!-- Sticky Navbar -->
<header class="sticky-header">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <!-- Brand Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <i class="fas fa-gift text-danger fs-3"></i>
                <span>Atmiya<span class="text-dark">Design</span></span>
            </a>

            <!-- Mobile Toggler -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu Links -->
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'shop.php') ? 'active' : ''; ?>" href="shop.php">Shop All</a>
                    </li>

                    <!-- Categories Mega Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">
                            Categories
                        </a>
                        <div class="dropdown-menu dropdown-menu-end p-3 shadow-lg border-0 rounded-4" style="min-width: 320px; max-height: 400px; overflow-y: auto;">
                            <div class="row g-2">
                                <?php foreach($allCategories as $cat): ?>
                                <div class="col-6">
                                    <a href="shop.php?category=<?php echo e($cat['slug']); ?>" class="dropdown-item d-flex align-items-center gap-2 p-2 rounded-2">
                                        <i class="fas <?php echo e($cat['icon']); ?> text-danger"></i>
                                        <span class="small fw-medium"><?php echo e($cat['name']); ?></span>
                                    </a>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'about.php') ? 'active' : ''; ?>" href="about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'blog.php') ? 'active' : ''; ?>" href="blog.php">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>" href="contact.php">Contact</a>
                    </li>
                </ul>

                <!-- Action Icons -->
                <div class="d-flex align-items-center gap-3">
                    <!-- Live Search Trigger -->
                    <button type="button" class="btn btn-light rounded-circle p-2" data-bs-toggle="modal" data-bs-target="#searchModal">
                        <i class="fas fa-search text-dark"></i>
                    </button>

                    <!-- Wishlist Icon -->
                    <a href="wishlist.php" class="btn btn-light rounded-circle p-2 position-relative">
                        <i class="fas fa-heart text-danger"></i>
                        <span class="badge-icon-count wishlist-badge-count"><?php echo $wishlistCount; ?></span>
                    </a>

                    <!-- Cart Drawer Trigger -->
                    <a href="cart.php" class="btn btn-light rounded-circle p-2 position-relative">
                        <i class="fas fa-shopping-bag text-dark"></i>
                        <span class="badge-icon-count cart-badge-count"><?php echo $cartCount; ?></span>
                    </a>

                    <!-- User Account Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-primary-adw rounded-pill px-3 py-2 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            <?php echo isLoggedIn() ? e(explode(' ', $currentUser['full_name'])[0]) : 'Account'; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3">
                            <?php if(isLoggedIn()): ?>
                                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-id-card me-2 text-primary"></i> My Profile</a></li>
                                <li><a class="dropdown-item" href="orders.php"><i class="fas fa-box-open me-2 text-primary"></i> My Orders</a></li>
                                <li><a class="dropdown-item" href="wishlist.php"><i class="fas fa-heart me-2 text-danger"></i> My Wishlist</a></li>
                                <?php if(isAdminLoggedIn()): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger fw-bold" href="admin/dashboard.php"><i class="fas fa-user-shield me-2"></i> Admin Panel</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="login.php?logout=1"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="login.php"><i class="fas fa-sign-in-alt me-2 text-primary"></i> Login</a></li>
                                <li><a class="dropdown-item" href="register.php"><i class="fas fa-user-plus me-2 text-success"></i> Create Account</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Live AJAX Search Modal -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-search text-danger me-2"></i> Search Gifts</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="input-group input-group-lg mb-3">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" id="live-search-input" class="form-control border-start-0" placeholder="Type crystal, lamp, frame, mug, teddy..." autocomplete="off">
                </div>
                <div id="live-search-results" style="display:none;" class="mt-3"></div>
                <div class="mt-3 pt-2 border-top">
                    <span class="small text-muted me-2">Popular Searches:</span>
                    <a href="shop.php?category=led-lamps" class="badge bg-light text-dark me-1 p-2">3D LED Lamps</a>
                    <a href="shop.php?category=photo-frames" class="badge bg-light text-dark me-1 p-2">Photo Cubes</a>
                    <a href="shop.php?category=customized-gifts" class="badge bg-light text-dark me-1 p-2">Explosion Boxes</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Flash Message Notifications -->
<?php $flash = getFlash(); if ($flash): ?>
<div class="container mt-3">
    <div class="alert alert-<?php echo e($flash['type']); ?> alert-dismissible fade show rounded-3 shadow-sm" role="alert">
        <i class="fas fa-info-circle me-2"></i> <?php echo e($flash['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>
