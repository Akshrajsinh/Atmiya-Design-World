<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();
$user = getCurrentUser();
$db = getDB();

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $fullName = sanitize($_POST['full_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $state = sanitize($_POST['state'] ?? '');
    $pincode = sanitize($_POST['pincode'] ?? '');

    $upd = $db->prepare("UPDATE users SET full_name = ?, phone = ?, address = ?, city = ?, state = ?, pincode = ? WHERE id = ?");
    $upd->execute([$fullName, $phone, $address, $city, $state, $pincode, $user['id']]);

    $_SESSION['user_name'] = $fullName;
    setFlash('success', 'Your profile details have been updated successfully.');
    header('Location: profile.php');
    exit;
}

// Fetch User's Recent Orders
$orderStmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
$orderStmt->execute([$user['id']]);
$userOrders = $orderStmt->fetchAll();

$pageTitle = "My Customer Profile";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                <div class="mx-auto bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px; font-size: 2.5rem;">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h5 class="fw-bold mb-1"><?php echo e($user['full_name']); ?></h5>
                <p class="text-muted small mb-3"><?php echo e($user['email']); ?></p>
                <span class="badge bg-success-subtle text-success border border-success px-3 py-1 rounded-pill d-inline-block">Active Customer</span>

                <div class="list-group list-group-flush text-start mt-4">
                    <a href="profile.php" class="list-group-item list-group-item-action fw-bold active bg-danger text-white rounded-2 mb-1"><i class="fas fa-id-card me-2"></i> Account Details</a>
                    <a href="orders.php" class="list-group-item list-group-item-action fw-bold"><i class="fas fa-box-open me-2 text-primary"></i> Order History (<?php echo count($userOrders); ?>)</a>
                    <a href="wishlist.php" class="list-group-item list-group-item-action fw-bold"><i class="fas fa-heart me-2 text-danger"></i> My Wishlist</a>
                    <a href="login.php?logout=1" class="list-group-item list-group-item-action fw-bold text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </div>
            </div>
        </div>

        <!-- Main Content Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">
                <h4 class="fw-bold mb-4"><i class="fas fa-user-edit text-danger me-2"></i> Personal & Shipping Details</h4>

                <form action="profile.php" method="POST">
                    <input type="hidden" name="action" value="update_profile">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Full Name</label>
                            <input type="text" name="full_name" class="form-control rounded-3" value="<?php echo e($user['full_name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email Address (Read-only)</label>
                            <input type="email" class="form-control rounded-3 bg-light" value="<?php echo e($user['email']); ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Phone Number</label>
                            <input type="tel" name="phone" class="form-control rounded-3" value="<?php echo e($user['phone']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Pincode</label>
                            <input type="text" name="pincode" class="form-control rounded-3" value="<?php echo e($user['pincode']); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Shipping Address</label>
                            <textarea name="address" rows="2" class="form-control rounded-3"><?php echo e($user['address']); ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">City</label>
                            <input type="text" name="city" class="form-control rounded-3" value="<?php echo e($user['city']); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">State</label>
                            <input type="text" name="state" class="form-control rounded-3" value="<?php echo e($user['state']); ?>">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary-adw mt-4 px-4 fw-bold">Save Profile Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
