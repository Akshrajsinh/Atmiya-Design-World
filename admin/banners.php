<?php
require_once __DIR__ . '/includes/header.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_banner') {
    $title = sanitize($_POST['title'] ?? '');
    $subtitle = sanitize($_POST['subtitle'] ?? '');
    $link = sanitize($_POST['link'] ?? 'shop.php');

    $imageName = 'hero_slide_1.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadImage($_FILES['image'], UPLOAD_BANNER_PATH);
        if ($upload['status']) {
            $imageName = $upload['filename'];
        }
    }

    $ins = $db->prepare("INSERT INTO banners (title, subtitle, image, link, position, status) VALUES (?, ?, ?, ?, 'hero', 'active')");
    $ins->execute([$title, $subtitle, $imageName, $link]);

    setFlash('success', 'Banner created successfully!');
    header('Location: banners.php');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM banners WHERE id = ?")->execute([$id]);
    setFlash('success', 'Banner deleted.');
    header('Location: banners.php');
    exit;
}

$banners = $db->query("SELECT * FROM banners ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Homepage Banners & Sliders</h4>
        <span class="text-muted small">Manage hero carousel sliders, promotional banners, and CTAs</span>
    </div>
    <button class="btn btn-danger rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addBannerModal"><i class="fas fa-plus me-1"></i> Add Banner</button>
</div>

<div class="row g-4">
    <?php foreach($banners as $b): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <img src="../uploads/banners/<?php echo e($b['image']); ?>" class="card-img-top" style="height: 180px; object-fit: cover;" alt="Banner">
            <div class="card-body p-3">
                <h6 class="fw-bold mb-1"><?php echo e($b['title']); ?></h6>
                <p class="small text-muted mb-2"><?php echo e($b['subtitle']); ?></p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-success"><?php echo strtoupper($b['status']); ?></span>
                    <a href="banners.php?delete=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Delete banner?');"><i class="fas fa-trash-alt"></i></a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Modal: Add Banner -->
<div class="modal fade" id="addBannerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Create Homepage Banner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="banners.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_banner">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Banner Headline *</label>
                        <input type="text" name="title" class="form-control rounded-3" placeholder="e.g. Personalized Gifts That Touch The Heart" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Subtitle</label>
                        <input type="text" name="subtitle" class="form-control rounded-3" placeholder="Subheadline text...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Target Link</label>
                        <input type="text" name="link" class="form-control rounded-3" value="shop.php?category=customized-gifts">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Banner Image *</label>
                        <input type="file" name="image" class="form-control rounded-3" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-danger rounded-pill w-100 fw-bold">Publish Banner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
