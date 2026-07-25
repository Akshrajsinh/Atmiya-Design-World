<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$db = getDB();
$userId = $_SESSION['user_id'] ?? null;

// AJAX Toggle Handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle') {
    if (!$userId) {
        echo json_encode(['status' => 'login_required']);
        exit;
    }

    $productId = (int)($_POST['product_id'] ?? 0);
    $check = $db->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $check->execute([$userId, $productId]);
    $exists = $check->fetch();

    if ($exists) {
        $del = $db->prepare("DELETE FROM wishlist WHERE id = ?");
        $del->execute([$exists['id']]);
        $status = 'removed';
    } else {
        $ins = $db->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
        $ins->execute([$userId, $productId]);
        $status = 'added';
    }

    echo json_encode([
        'status' => $status,
        'wishlist_count' => getWishlistCount()
    ]);
    exit;
}

requireLogin();

// Fetch User Wishlist Products
$stmt = $db->prepare("SELECT p.*, c.name as category_name FROM wishlist w JOIN products p ON w.product_id = p.id JOIN categories c ON p.category_id = c.id WHERE w.user_id = ? ORDER BY w.id DESC");
$stmt->execute([$userId]);
$wishlistItems = $stmt->fetchAll();

$pageTitle = "My Saved Wishlist";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="fas fa-heart text-danger me-2"></i> Saved Wishlist Items</h2>

    <?php if(empty($wishlistItems)): ?>
        <div class="card border-0 shadow-sm rounded-4 text-center py-5">
            <div class="card-body">
                <i class="far fa-heart text-muted fs-1 mb-3"></i>
                <h4 class="fw-bold">Your wishlist is empty</h4>
                <p class="text-muted">Save your favorite personalized gifts here to purchase later.</p>
                <a href="shop.php" class="btn btn-primary-adw mt-2">Browse Gift Catalog</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach($wishlistItems as $prod): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card">
                    <button class="product-wishlist-btn btn-toggle-wishlist active" data-product-id="<?php echo $prod['id']; ?>">
                        <i class="fas fa-heart"></i>
                    </button>
                    <a href="product.php?slug=<?php echo e($prod['slug']); ?>" class="product-img-wrapper">
                        <img src="uploads/products/<?php echo e($prod['image']); ?>" alt="<?php echo e($prod['title']); ?>">
                    </a>
                    <div class="product-content">
                        <span class="product-category-name"><?php echo e($prod['category_name']); ?></span>
                        <h6 class="product-title"><a href="product.php?slug=<?php echo e($prod['slug']); ?>"><?php echo e($prod['title']); ?></a></h6>
                        <?php echo renderStarRating($prod['rating']); ?>
                        <div class="product-price-row">
                            <span class="price-current"><?php echo formatPrice($prod['price']); ?></span>
                            <button class="btn btn-sm btn-primary-adw btn-add-cart" data-product-id="<?php echo $prod['id']; ?>">
                                <i class="fas fa-shopping-bag me-1"></i> Add
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
