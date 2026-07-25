<?php
require_once __DIR__ . '/includes/header.php';

$db = getDB();

if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $db->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?")->execute([$id]);
    setFlash('success', 'Review approved.');
    header('Location: reviews.php');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM reviews WHERE id = ?")->execute([$id]);
    setFlash('success', 'Review deleted.');
    header('Location: reviews.php');
    exit;
}

$reviews = $db->query("SELECT r.*, p.title as product_title FROM reviews r JOIN products p ON r.product_id = p.id ORDER BY r.id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Product Reviews & Ratings</h4>
        <span class="text-muted small">Moderate customer feedback and approve ratings</span>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>User</th>
                    <th>Rating</th>
                    <th>Review Comment</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($reviews as $r): ?>
                <tr>
                    <td class="fw-bold text-dark"><?php echo e($r['product_title']); ?></td>
                    <td><?php echo e($r['user_name']); ?></td>
                    <td><?php echo renderStarRating($r['rating']); ?></td>
                    <td class="small text-muted" style="max-width: 300px;"><?php echo e($r['review_text']); ?></td>
                    <td>
                        <span class="badge <?php echo ($r['status'] === 'approved') ? 'bg-success' : 'bg-warning text-dark'; ?>">
                            <?php echo strtoupper($r['status']); ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <?php if($r['status'] !== 'approved'): ?>
                            <a href="reviews.php?approve=<?php echo $r['id']; ?>" class="btn btn-sm btn-success rounded-circle me-1" title="Approve"><i class="fas fa-check"></i></a>
                        <?php endif; ?>
                        <a href="reviews.php?delete=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Delete review?');"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
