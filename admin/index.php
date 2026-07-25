<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

if (isAdminLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE (email = ? OR email LIKE ? OR full_name = ?) AND role = 'admin'");
    $stmt->execute([$email, "$email%", $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = 'admin';

        setFlash('success', 'Logged into Admin Panel successfully!');
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid admin credentials.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Atmiya Design World</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="bg-dark d-flex align-items-center justify-content-center min-vh-100">

<div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="width: 100%; max-width: 420px;">
    <div class="card-header bg-danger text-white text-center py-4">
        <i class="fas fa-gift fs-1 mb-2"></i>
        <h4 class="fw-bold mb-0">Atmiya Design World</h4>
        <span class="small opacity-75">Administrator Control Portal</span>
    </div>
    <div class="card-body p-4 p-lg-5">
        <?php if($error): ?>
            <div class="alert alert-danger rounded-3"><i class="fas fa-exclamation-circle me-2"></i> <?php echo e($error); ?></div>
        <?php endif; ?>

        <form action="index.php" method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold small">Admin Email / Username</label>
                <input type="text" name="email" class="form-control rounded-3" value="admin@atmiyadesign.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold small">Password</label>
                <input type="password" name="password" class="form-control rounded-3" value="admin123" required>
            </div>
            <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold rounded-pill">Login to Dashboard</button>
        </form>

        <div class="mt-4 pt-3 border-top text-center text-muted small">
            Default Login: <code>admin</code> / <code>admin123</code>
        </div>
    </div>
</div>

</body>
</html>
