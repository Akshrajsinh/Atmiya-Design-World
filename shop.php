<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDB();

// 1. AJAX Search Autocomplete Handler
if (isset($_GET['ajax_search']) && $_GET['ajax_search'] == '1') {
    $query = sanitize($_GET['query'] ?? '');
    $stmt = $db->prepare("SELECT id, title, slug, price, image FROM products WHERE (title LIKE ? OR description LIKE ?) AND status = 'active' LIMIT 6");
    $stmt->execute(["%$query%", "%$query%"]);
    $results = $stmt->fetchAll();
    header('Content-Type: application/json');
    echo json_encode($results);
    exit;
}

$pageTitle = "Shop Premium Gifts & Customized Presents";

// 2. Filters & Parameters
$categorySlug = sanitize($_GET['category'] ?? '');
$minPrice = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$maxPrice = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 10000;
$sort = sanitize($_GET['sort'] ?? 'latest');
$search = sanitize($_GET['search'] ?? '');
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 9;
$offset = ($page - 1) * $limit;

// Build Query
$where = ["p.status = 'active'"];
$params = [];

if (!empty($categorySlug)) {
    $where[] = "c.slug = ?";
    $params[] = $categorySlug;
}

if (!empty($search)) {
    $where[] = "(p.title LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($minPrice > 0) {
    $where[] = "p.price >= ?";
    $params[] = $minPrice;
}

if ($maxPrice < 10000) {
    $where[] = "p.price <= ?";
    $params[] = $maxPrice;
}

$whereClause = implode(' AND ', $where);

// Sorting
$orderBy = "p.id DESC";
if ($sort === 'price_asc') $orderBy = "p.price ASC";
if ($sort === 'price_desc') $orderBy = "p.price DESC";
if ($sort === 'rating_desc') $orderBy = "p.rating DESC";

// Total Count
$countSql = "SELECT COUNT(*) as total FROM products p JOIN categories c ON p.category_id = c.id WHERE $whereClause";
$countStmt = $db->prepare($countSql);
$countStmt->execute($params);
$totalProducts = $countStmt->fetch()['total'];
$totalPages = ceil($totalProducts / $limit);

// Main Query
$sql = "SELECT p.*, c.name as category_name, c.slug as category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE $whereClause ORDER BY $orderBy LIMIT $limit OFFSET $offset";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Fetch All Categories for Sidebar
$allCatStmt = $db->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id AND p.status = 'active' WHERE c.status = 'active' GROUP BY c.id ORDER BY c.name ASC");
$categoriesList = $allCatStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<!-- Shop Banner Header -->
<div class="bg-dark text-white py-5 position-relative overflow-hidden mb-4">
    <div class="container position-relative z-2 py-3 text-center">
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-2">EXPLORE CATALOG</span>
        <h1 class="text-white fw-bold display-5">Find the Perfect Gift</h1>
        <p class="text-white-50 max-w-600 mx-auto">Browse through our curated collection of laser photo crystals, LED lights, photo frames, and plush toys.</p>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px; z-index: 10;">
                <h5 class="fw-bold mb-3"><i class="fas fa-filter text-danger me-2"></i> Filter Gifts</h5>
                
                <form action="shop.php" method="GET">
                    <!-- Search Input -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Keyword Search</label>
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search title..." value="<?php echo e($search); ?>">
                            <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </div>

                    <!-- Categories Filter -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Categories</label>
                        <div class="list-group list-group-flush border-0" style="max-height: 250px; overflow-y: auto;">
                            <a href="shop.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo empty($categorySlug) ? 'active bg-danger text-white border-0 rounded-2' : ''; ?>">
                                All Categories
                            </a>
                            <?php foreach($categoriesList as $cat): ?>
                            <a href="shop.php?category=<?php echo e($cat['slug']); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo ($categorySlug === $cat['slug']) ? 'active bg-danger text-white border-0 rounded-2' : ''; ?>">
                                <span><i class="fas <?php echo e($cat['icon']); ?> me-2"></i> <?php echo e($cat['name']); ?></span>
                                <span class="badge bg-light text-dark rounded-pill"><?php echo $cat['product_count']; ?></span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Price Filter -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Max Price: ₹ <span id="price-val"><?php echo $maxPrice; ?></span></label>
                        <input type="range" class="form-range" name="max_price" min="200" max="10000" step="100" value="<?php echo $maxPrice; ?>" oninput="document.getElementById('price-val').innerText = this.value">
                    </div>

                    <!-- Hidden Category -->
                    <?php if(!empty($categorySlug)): ?>
                        <input type="hidden" name="category" value="<?php echo e($categorySlug); ?>">
                    <?php endif; ?>

                    <button type="submit" class="btn btn-primary-adw w-100"><i class="fas fa-check me-2"></i> Apply Filters</button>
                    <a href="shop.php" class="btn btn-link text-muted w-100 mt-2 text-center small">Clear Filters</a>
                </form>
            </div>
        </div>

        <!-- Product Grid & Sorting -->
        <div class="col-lg-9">
            <!-- Top Controls -->
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                    <span class="text-muted small">Showing <strong><?php echo count($products); ?></strong> of <strong><?php echo $totalProducts; ?></strong> items</span>
                    
                    <div class="d-flex align-items-center gap-2">
                        <label class="small text-muted mb-0 fw-bold me-1">Sort By:</label>
                        <select class="form-select form-select-sm rounded-pill" onchange="location = this.value;" style="width: auto;">
                            <option value="shop.php?<?php echo http_build_query(array_merge($_GET, ['sort' => 'latest'])); ?>" <?php echo ($sort === 'latest') ? 'selected' : ''; ?>>Newest Arrivals</option>
                            <option value="shop.php?<?php echo http_build_query(array_merge($_GET, ['sort' => 'price_asc'])); ?>" <?php echo ($sort === 'price_asc') ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="shop.php?<?php echo http_build_query(array_merge($_GET, ['sort' => 'price_desc'])); ?>" <?php echo ($sort === 'price_desc') ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="shop.php?<?php echo http_build_query(array_merge($_GET, ['sort' => 'rating_desc'])); ?>" <?php echo ($sort === 'rating_desc') ? 'selected' : ''; ?>>Top Customer Rating</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <?php if(empty($products)): ?>
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <i class="fas fa-box-open text-muted fs-1 mb-3"></i>
                    <h4>No gifts found matching your filter criteria</h4>
                    <p class="text-muted">Try resetting your filters or searching for something else.</p>
                    <a href="shop.php" class="btn btn-primary-adw mt-2">View All Products</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach($products as $prod): ?>
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="product-card">
                            <div class="product-badge-group">
                                <?php if($prod['is_personalized']): ?>
                                    <span class="badge-tag badge-custom"><i class="fas fa-wand-magic-sparkles me-1"></i> Custom</span>
                                <?php endif; ?>
                            </div>
                            <button class="product-wishlist-btn btn-toggle-wishlist" data-product-id="<?php echo $prod['id']; ?>">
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
                                    <div>
                                        <span class="price-current"><?php echo formatPrice($prod['price']); ?></span>
                                        <?php if($prod['sale_price']): ?>
                                            <span class="price-old"><?php echo formatPrice($prod['sale_price']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <button class="btn btn-sm btn-primary-adw btn-add-cart" data-product-id="<?php echo $prod['id']; ?>">
                                        <i class="fas fa-shopping-bag me-1"></i> Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if($totalPages > 1): ?>
                <nav class="mt-5">
                    <ul class="pagination justify-content-center">
                        <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                            <a class="page-link shadow-sm rounded-circle mx-1" href="shop.php?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
