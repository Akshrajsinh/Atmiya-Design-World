<?php
require_once __DIR__ . '/includes/header.php';

$db = getDB();
$categories = $db->query("SELECT * FROM categories WHERE status = 'active' ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    
    $userSku = trim($_POST['sku'] ?? '');
    $sku = !empty($userSku) ? sanitize($userSku) : ('ADW-' . strtoupper(uniqid()));

    // Check SKU uniqueness fallback
    $chkSku = $db->prepare("SELECT id FROM products WHERE sku = ?");
    $chkSku->execute([$sku]);
    if ($chkSku->fetch()) {
        $sku = 'ADW-' . strtoupper(uniqid()) . rand(10, 99);
    }

    // Check Slug uniqueness
    $baseSlug = slugify($title);
    $slug = $baseSlug;
    while (true) {
        $chkSlug = $db->prepare("SELECT id FROM products WHERE slug = ?");
        $chkSlug->execute([$slug]);
        if (!$chkSlug->fetch()) break;
        $slug = $baseSlug . '-' . rand(100, 999);
    }

    $price = (float)($_POST['price'] ?? 0);
    $salePrice = !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null;
    $stockQty = (int)($_POST['stock_quantity'] ?? 50);
    $shortDesc = sanitize($_POST['short_description'] ?? '');
    $desc = sanitize($_POST['description'] ?? '');
    $specs = sanitize($_POST['specifications'] ?? '');
    $isPersonalized = isset($_POST['is_personalized']) ? 1 : 0;
    $requiresCustomImage = isset($_POST['requires_custom_image']) ? 1 : 0;
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $isBestseller = isset($_POST['is_bestseller']) ? 1 : 0;
    $isTrending = isset($_POST['is_trending']) ? 1 : 0;

    // Image Upload
    $imageName = 'default_product.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadImage($_FILES['image'], UPLOAD_PRODUCT_PATH);
        if ($upload['status']) {
            $imageName = $upload['filename'];
        }
    }

    $ins = $db->prepare("INSERT INTO products (category_id, title, slug, sku, price, sale_price, stock_quantity, image, short_description, description, specifications, is_personalized, requires_custom_image, is_featured, is_bestseller, is_trending) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $ins->execute([$categoryId, $title, $slug, $sku, $price, $salePrice, $stockQty, $imageName, $shortDesc, $desc, $specs, $isPersonalized, $requiresCustomImage, $isFeatured, $isBestseller, $isTrending]);

    setFlash('success', 'Product "' . $title . '" created successfully!');
    header('Location: products.php');
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Add New Gift Product</h4>
    <a href="products.php" class="btn btn-outline-secondary rounded-pill px-4">&larr; Back to Catalog</a>
</div>

<form action="product-add.php" method="POST" enctype="multipart/form-data">
    <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">
        <div class="row g-4">
            <div class="col-md-8">
                <label class="form-label fw-bold small">Product Title *</label>
                <input type="text" name="title" class="form-control rounded-3" placeholder="e.g. 3D Optical Crystal Photo Cube" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Category *</label>
                <select name="category_id" class="form-select rounded-3" required>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo e($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small">SKU Code</label>
                <input type="text" name="sku" class="form-control rounded-3" placeholder="Auto-generated if empty">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Selling Price (₹) *</label>
                <input type="number" step="0.01" name="price" class="form-control rounded-3" placeholder="1499.00" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">MRP / Sale Price (₹)</label>
                <input type="number" step="0.01" name="sale_price" class="form-control rounded-3" placeholder="1999.00">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small">Initial Stock Quantity *</label>
                <input type="number" name="stock_quantity" class="form-control rounded-3" value="50" required>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-bold small">Main Product Image *</label>
                <input type="file" name="image" class="form-control rounded-3" accept="image/*" required>
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">Short Teaser Description</label>
                <input type="text" name="short_description" class="form-control rounded-3" placeholder="Brief 1-2 sentence highlight for product cards">
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">Full Product Details & Overview</label>
                <textarea name="description" rows="4" class="form-control rounded-3" placeholder="Detailed product specifications, materials, warranty..."></textarea>
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">Technical Specifications</label>
                <textarea name="specifications" rows="2" class="form-control rounded-3" placeholder="Material: K9 Crystal; Dimensions: 8x5x5 cm..."></textarea>
            </div>

            <!-- Toggles & Badges -->
            <div class="col-12">
                <div class="d-flex flex-wrap gap-4 border p-3 rounded-3 bg-light">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_personalized" id="is_p" checked>
                        <label class="form-check-label fw-bold" for="is_p">Customizable Gift (Text Note Input)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="requires_custom_image" id="req_img" checked>
                        <label class="form-check-label fw-bold text-danger" for="req_img"><i class="fas fa-camera me-1"></i> Require Customer Photo Upload</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_f" checked>
                        <label class="form-check-label fw-bold" for="is_f">Featured Item</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_bestseller" id="is_b">
                        <label class="form-check-label fw-bold" for="is_b">Bestseller Badge</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_trending" id="is_t">
                        <label class="form-check-label fw-bold" for="is_t">Trending Collection</label>
                    </div>
                </div>
            </div>

            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-danger btn-lg px-5 rounded-pill fw-bold">Publish Gift Item</button>
            </div>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
