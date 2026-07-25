<?php
require_once __DIR__ . '/includes/header.php';

$db = getDB();

// Handle Delete Product Action
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    setFlash('success', 'Product deleted successfully.');
    header('Location: products.php');
    exit;
}

// Fetch All Products
$stmt = $db->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
$products = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Products Catalog</h4>
        <span class="text-muted small">Manage gift items, pricing, inventory stock, and customization flags</span>
    </div>
    <a href="product-add.php" class="btn btn-danger rounded-pill px-4 fw-bold"><i class="fas fa-plus me-1"></i> Add New Product</a>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Image</th>
                    <th>Title & SKU</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Flags</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $prod): ?>
                <tr>
                    <td style="width: 70px;">
                        <img src="../uploads/products/<?php echo e($prod['image']); ?>" alt="Product" class="rounded-3" style="width: 50px; height: 50px; object-fit: cover;">
                    </td>
                    <td>
                        <h6 class="fw-bold mb-0 text-dark"><?php echo e($prod['title']); ?></h6>
                        <span class="small text-muted">SKU: <?php echo e($prod['sku']); ?></span>
                    </td>
                    <td><span class="badge bg-light text-dark border"><?php echo e($prod['category_name']); ?></span></td>
                    <td class="fw-bold text-danger"><?php echo formatPrice($prod['price']); ?></td>
                    <td>
                        <?php if($prod['stock_quantity'] <= 20): ?>
                            <span class="badge bg-danger-subtle text-danger border border-danger"><?php echo $prod['stock_quantity']; ?> left</span>
                        <?php else: ?>
                            <span class="badge bg-success-subtle text-success border border-success"><?php echo $prod['stock_quantity']; ?> in stock</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($prod['is_personalized']): ?>
                            <span class="badge bg-warning text-dark"><i class="fas fa-magic me-1"></i> Custom</span>
                        <?php endif; ?>
                        <?php if($prod['is_bestseller']): ?>
                            <span class="badge bg-info text-white">Bestseller</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <a href="product-edit.php?id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-outline-primary rounded-circle me-1" title="Edit"><i class="fas fa-edit"></i></a>
                        <a href="products.php?delete=<?php echo $prod['id']; ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Are you sure you want to delete this product?');" title="Delete"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
