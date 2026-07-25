<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDB();
$stmt = $db->query("SELECT * FROM blogs WHERE status = 'published' ORDER BY id DESC");
$blogs = $stmt->fetchAll();

$pageTitle = "Gift Guides & Creative Inspiration Blog";
require_once __DIR__ . '/includes/header.php';
?>

<div class="bg-dark text-white py-5 mb-5 text-center">
    <div class="container py-3">
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-2">IDEAS & INSIGHTS</span>
        <h1 class="display-4 fw-bold text-white mb-2">Gift Inspiration & Creative Guides</h1>
        <p class="text-white-50">Discover expert tips on choosing personalized gifts, festival decor, and corporate sets.</p>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">
        <?php foreach($blogs as $b): ?>
        <div class="col-md-6 col-lg-4" data-aos="fade-up">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <img src="uploads/blog/<?php echo e($b['image']); ?>" class="card-img-top" alt="<?php echo e($b['title']); ?>" style="height: 220px; object-fit: cover;">
                <div class="card-body p-4 d-flex flex-column">
                    <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-1 rounded-pill align-self-start mb-2"><?php echo e($b['category']); ?></span>
                    <h5 class="fw-bold mb-3"><a href="#" class="text-dark"><?php echo e($b['title']); ?></a></h5>
                    <p class="text-muted small mb-4 flex-grow-1"><?php echo e(substr(strip_tags($b['content']), 0, 140)); ?>...</p>
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="small text-muted"><i class="fas fa-user me-1"></i> <?php echo e($b['author']); ?></span>
                        <span class="small text-muted"><?php echo date('M d, Y', strtotime($b['created_at'])); ?></span>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
