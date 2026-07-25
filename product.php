<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDB();
$slug = sanitize($_GET['slug'] ?? '');

if (empty($slug)) {
    header('Location: shop.php');
    exit;
}

// Fetch Product Details
$stmt = $db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE p.slug = ? AND p.status = 'active'");
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: shop.php');
    exit;
}

$pageTitle = $product['title'];

// Fetch Gallery Images
$imgStmt = $db->prepare("SELECT image FROM product_images WHERE product_id = ?");
$imgStmt->execute([$product['id']]);
$galleryImages = $imgStmt->fetchAll(PDO::FETCH_COLUMN);
array_unshift($galleryImages, $product['image']); // Include main featured image

// Fetch Product Reviews
$revStmt = $db->prepare("SELECT * FROM reviews WHERE product_id = ? AND status = 'approved' ORDER BY id DESC");
$revStmt->execute([$product['id']]);
$reviews = $revStmt->fetchAll();

// Handle Review Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_review') {
    $reviewerName = sanitize($_POST['user_name'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    $reviewText = sanitize($_POST['review_text'] ?? '');
    $userId = $_SESSION['user_id'] ?? null;

    if (!empty($reviewerName) && !empty($reviewText)) {
        $reviewImage = null;
        if (isset($_FILES['review_image']) && $_FILES['review_image']['error'] === UPLOAD_ERR_OK) {
            $up = uploadImage($_FILES['review_image'], UPLOAD_PRODUCT_PATH);
            if ($up['status']) {
                $reviewImage = $up['filename'];
            }
        }

        $insRev = $db->prepare("INSERT INTO reviews (product_id, user_id, user_name, rating, review_text, review_image, status) VALUES (?, ?, ?, ?, ?, ?, 'approved')");
        $insRev->execute([$product['id'], $userId, $reviewerName, $rating, $reviewText, $reviewImage]);

        // Recalculate Rating
        $calcStmt = $db->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM reviews WHERE product_id = ? AND status = 'approved'");
        $calcStmt->execute([$product['id']]);
        $calc = $calcStmt->fetch();

        $updProduct = $db->prepare("UPDATE products SET rating = ?, review_count = ? WHERE id = ?");
        $updProduct->execute([$calc['avg_rating'], $calc['count'], $product['id']]);

        setFlash('success', 'Thank you for your rating & photo feedback!');
        header('Location: product.php?slug=' . $product['slug']);
        exit;
    }
}

// Fetch Related Products
$relStmt = $db->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? AND p.id != ? AND p.status = 'active' LIMIT 4");
$relStmt->execute([$product['category_id'], $product['id']]);
$relatedProducts = $relStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="shop.php">Shop</a></li>
            <li class="breadcrumb-item"><a href="shop.php?category=<?php echo e($product['category_slug']); ?>"><?php echo e($product['category_name']); ?></a></li>
            <li class="breadcrumb-item active"><?php echo e($product['title']); ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Product Images Gallery -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
                <img id="main-product-img" src="uploads/products/<?php echo e($product['image']); ?>" alt="<?php echo e($product['title']); ?>" class="img-fluid w-100" style="max-height: 480px; object-fit: cover;">
            </div>

            <!-- Thumbnail Selector -->
            <?php if(count($galleryImages) > 1): ?>
            <div class="d-flex gap-3 overflow-auto pb-2">
                <?php foreach($galleryImages as $idx => $gImg): ?>
                <img src="uploads/products/<?php echo e($gImg); ?>" alt="Thumbnail" class="rounded-3 cursor-pointer border thumbnail-img <?php echo $idx === 0 ? 'border-danger border-2' : ''; ?>" style="width: 80px; height: 80px; object-fit: cover;" onclick="document.getElementById('main-product-img').src=this.src; document.querySelectorAll('.thumbnail-img').forEach(el=>el.classList.remove('border-danger', 'border-2')); this.classList.add('border-danger', 'border-2');">
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Product Details Info -->
        <div class="col-lg-6">
            <div class="ps-lg-3">
                <span class="badge bg-danger text-white mb-2 px-3 py-2 rounded-pill"><?php echo e($product['category_name']); ?></span>
                <h1 class="fw-bold text-dark display-6 mb-2"><?php echo e($product['title']); ?></h1>
                
                <div class="d-flex align-items-center gap-3 mb-3">
                    <?php echo renderStarRating($product['rating']); ?>
                    <span class="text-muted small">| <?php echo count($reviews); ?> Reviews</span>
                    <span class="badge bg-light text-dark border">SKU: <?php echo e($product['sku']); ?></span>
                </div>

                <div class="d-flex align-items-baseline gap-3 mb-4">
                    <span class="fs-2 fw-bold text-danger"><?php echo formatPrice($product['price']); ?></span>
                    <?php if($product['sale_price']): ?>
                        <span class="fs-4 text-muted text-decoration-line-through"><?php echo formatPrice($product['sale_price']); ?></span>
                        <span class="badge bg-success">SAVE <?php echo round((($product['sale_price'] - $product['price'])/$product['sale_price']) * 100); ?>%</span>
                    <?php endif; ?>
                </div>

                <p class="text-muted mb-4"><?php echo e($product['short_description']); ?></p>

                <!-- Custom Gift Input Box & Photo Upload -->
                <?php if($product['is_personalized'] || $product['requires_custom_image']): ?>
                <div class="card border-danger bg-danger bg-opacity-10 rounded-4 p-3 mb-4">
                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-wand-magic-sparkles text-danger me-2"></i> Custom Gift Personalization</h6>
                    
                    <?php if($product['is_personalized']): ?>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Custom Name / Date / Engraving Text Note:</label>
                        <input type="text" id="custom-text-input" class="form-control rounded-3" placeholder="e.g. Rahul & Neha - 25th Dec 2024">
                    </div>
                    <?php endif; ?>

                    <?php if($product['requires_custom_image']): ?>
                    <div>
                        <label class="form-label small fw-bold text-danger"><i class="fas fa-camera me-1"></i> Upload Photo to Print / Laser Engrave *</label>
                        <input type="file" id="custom-file-input" class="form-control rounded-3" accept="image/*">
                        <span class="small text-muted d-block mt-1">Upload high-resolution image (.jpg, .png, .webp)</span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Stock Status & Quantity -->
                <div class="d-flex align-items-center gap-4 mb-4">
                    <div class="d-flex align-items-center border rounded-pill p-1">
                        <button class="btn btn-sm btn-light rounded-circle" onclick="let input=document.getElementById('product-qty'); if(input.value > 1) input.value--;">-</button>
                        <input type="number" id="product-qty" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" class="form-control border-0 text-center fw-bold" style="width: 60px;">
                        <button class="btn btn-sm btn-light rounded-circle" onclick="let input=document.getElementById('product-qty'); input.value++;">+</button>
                    </div>

                    <?php if($product['stock_quantity'] > 0): ?>
                        <span class="badge bg-success-subtle text-success border border-success px-3 py-2 rounded-pill"><i class="fas fa-check-circle me-1"></i> In Stock (<?php echo $product['stock_quantity']; ?> left)</span>
                    <?php else: ?>
                        <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-2 rounded-pill"><i class="fas fa-times-circle me-1"></i> Out of Stock</span>
                    <?php endif; ?>
                </div>

                <!-- Add to Cart / Buy Now Buttons -->
                <div class="d-flex gap-3 mb-4">
                    <button class="btn btn-primary-adw btn-lg btn-add-cart flex-grow-1" data-product-id="<?php echo $product['id']; ?>">
                        <i class="fas fa-shopping-bag me-2"></i> Add to Shopping Cart
                    </button>
                    <button class="btn btn-outline-danger btn-lg rounded-circle btn-toggle-wishlist" data-product-id="<?php echo $product['id']; ?>" title="Add to Wishlist">
                        <i class="fas fa-heart"></i>
                    </button>
                </div>

                <!-- Social Share -->
                <div class="border-top pt-3 d-flex align-items-center gap-3">
                    <span class="small text-muted fw-bold">Share Gift:</span>
                    <a href="https://api.whatsapp.com/send?text=Check out <?php echo urlencode($product['title']); ?> at <?php echo urlencode(BASE_URL . 'product.php?slug=' . $product['slug']); ?>" target="_blank" class="text-success fs-5"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(BASE_URL . 'product.php?slug=' . $product['slug']); ?>" target="_blank" class="text-primary fs-5"><i class="fab fa-facebook"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Description, Specifications & Reviews Tabs -->
    <div class="card border-0 shadow-sm rounded-4 mt-5 p-4">
        <ul class="nav nav-tabs border-bottom mb-4" id="productTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active fw-bold" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc-pane">Description</button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold" id="spec-tab" data-bs-toggle="tab" data-bs-target="#spec-pane">Specifications</button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold" id="rev-tab" data-bs-toggle="tab" data-bs-target="#rev-pane">Reviews (<?php echo count($reviews); ?>)</button>
            </li>
        </ul>

        <div class="tab-content" id="productTabsContent">
            <!-- Tab 1: Description -->
            <div class="tab-pane fade show active" id="desc-pane">
                <div class="lh-lg text-muted">
                    <?php echo nl2br(e($product['description'])); ?>
                </div>
            </div>

            <!-- Tab 2: Specifications -->
            <div class="tab-pane fade" id="spec-pane">
                <pre class="bg-light p-4 rounded-3 text-dark font-monospace"><?php echo e($product['specifications']); ?></pre>
            </div>

            <!-- Tab 3: Reviews -->
            <div class="tab-pane fade" id="rev-pane">
                <div class="row g-4">
                    <div class="col-lg-7">
                        <h5 class="fw-bold mb-4">Customer Ratings</h5>
                        <?php if(empty($reviews)): ?>
                            <p class="text-muted">No reviews yet for this product. Be the first to review!</p>
                        <?php else: ?>
                            <?php foreach($reviews as $rev): ?>
                            <div class="border-bottom pb-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold mb-0 text-dark"><?php echo e($rev['user_name']); ?></h6>
                                    <span class="small text-muted"><?php echo date('M d, Y', strtotime($rev['created_at'])); ?></span>
                                </div>
                                <?php echo renderStarRating($rev['rating']); ?>
                                <p class="text-muted mt-2 mb-2"><?php echo e($rev['review_text']); ?></p>

                                <?php if(!empty($rev['review_image'])): ?>
                                <div class="mt-2">
                                    <span class="small fw-bold text-danger d-block mb-1"><i class="fas fa-camera me-1"></i> Customer Photo Review:</span>
                                    <a href="uploads/products/<?php echo e($rev['review_image']); ?>" target="_blank">
                                        <img src="uploads/products/<?php echo e($rev['review_image']); ?>" alt="Customer Review Photo" style="width: 85px; height: 85px; object-fit: cover;" class="rounded-3 border border-danger shadow-sm">
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Add Review Form -->
                    <div class="col-lg-5">
                        <div class="bg-light p-4 rounded-4">
                            <h5 class="fw-bold mb-3">Write a Review</h5>
                            <form action="product.php?slug=<?php echo e($product['slug']); ?>" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="action" value="add_review">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Your Name</label>
                                    <input type="text" name="user_name" class="form-control" value="<?php echo isLoggedIn() ? e($_SESSION['user_name']) : ''; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Rating</label>
                                    <select name="rating" class="form-select">
                                        <option value="5">5 Stars - Outstanding</option>
                                        <option value="4">4 Stars - Very Good</option>
                                        <option value="3">3 Stars - Average</option>
                                        <option value="2">2 Stars - Poor</option>
                                        <option value="1">1 Star - Terrible</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Review Comment</label>
                                    <textarea name="review_text" rows="3" class="form-control" placeholder="Share your experience..." required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-danger"><i class="fas fa-camera me-1"></i> Attach Gift Photo (Optional)</label>
                                    <input type="file" name="review_image" class="form-control" accept="image/*">
                                </div>
                                <button type="submit" class="btn btn-primary-adw w-100 fw-bold py-2"><i class="fas fa-paper-plane me-1"></i> Submit Review & Photo</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
