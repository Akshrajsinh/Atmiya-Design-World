<?php
require_once __DIR__ . '/includes/header.php';

$db = getDB();

// Add Category Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_cat') {
    $name = sanitize($_POST['name'] ?? '');
    $icon = sanitize($_POST['icon'] ?? 'fa-gift');
    $description = sanitize($_POST['description'] ?? '');
    $slug = slugify($name);

    $imageName = 'default_cat.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadImage($_FILES['image'], UPLOAD_CATEGORY_PATH);
        if ($upload['status']) {
            $imageName = $upload['filename'];
        }
    }

    $ins = $db->prepare("INSERT INTO categories (name, slug, image, icon, description, is_featured) VALUES (?, ?, ?, ?, ?, 1)");
    $ins->execute([$name, $slug, $imageName, $icon, $description]);

    setFlash('success', 'Category "' . $name . '" added successfully!');
    header('Location: categories.php');
    exit;
}

// Delete Category Action
if (isset($_GET['delete'])) {
    $catId = (int)$_GET['delete'];
    $db->prepare("DELETE FROM categories WHERE id = ?")->execute([$catId]);
    setFlash('success', 'Category deleted successfully.');
    header('Location: categories.php');
    exit;
}

$categories = $db->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Category Management</h4>
        <span class="text-muted small">Manage e-commerce gift categories, icons, and thumbnails</span>
    </div>
    <button class="btn btn-danger rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addCategoryModal"><i class="fas fa-plus me-1"></i> Add Category</button>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Icon</th>
                    <th>Category Name</th>
                    <th>Slug</th>
                    <th>Total Products</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($categories as $cat): ?>
                <tr>
                    <td>
                        <div class="category-icon-box m-0" style="width: 40px; height: 40px; font-size: 1.2rem;">
                            <i class="fas <?php echo e($cat['icon']); ?>"></i>
                        </div>
                    </td>
                    <td class="fw-bold text-dark"><?php echo e($cat['name']); ?></td>
                    <td><code><?php echo e($cat['slug']); ?></code></td>
                    <td><span class="badge bg-light text-dark border"><?php echo $cat['product_count']; ?> Items</span></td>
                    <td class="text-end">
                        <a href="categories.php?delete=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Delete category? All products in this category will be affected.');"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Add Category -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Add Gift Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="categories.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_cat">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Category Name *</label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="e.g. Birthday Gifts" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Font Awesome Icon Class</label>
                        <input type="text" name="icon" class="form-control rounded-3" value="fa-gift" placeholder="fa-cake-candles, fa-heart...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Thumbnail Image</label>
                        <input type="file" name="image" class="form-control rounded-3" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Description</label>
                        <input type="text" name="description" class="form-control rounded-3" placeholder="Short description...">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-danger rounded-pill w-100 fw-bold">Create Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
