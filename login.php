<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    session_start();
    setFlash('info', 'You have been logged out successfully.');
    header('Location: login.php');
    exit;
}

if (isLoggedIn()) {
    header('Location: profile.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'blocked') {
                $error = 'Your account has been suspended by administrator.';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];

                setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
                $redirect = sanitize($_GET['redirect'] ?? ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'profile.php'));
                header('Location: ' . $redirect);
                exit;
            }
        } else {
            $error = 'Invalid email address or password.';
        }
    } else {
        $error = 'Please fill in all required fields.';
    }
}

$pageTitle = "Sign In to Your Account";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-danger text-white text-center py-4">
                    <h4 class="fw-bold mb-1"><i class="fas fa-user-circle me-2"></i> Welcome Back</h4>
                    <p class="small text-white-50 mb-0">Sign in to track orders, manage wishlist & addresses</p>
                </div>
                <div class="card-body p-4 p-lg-5">
                    <?php if($error): ?>
                        <div class="alert alert-danger rounded-3"><i class="fas fa-exclamation-circle me-2"></i> <?php echo e($error); ?></div>
                    <?php endif; ?>

                    <form action="login.php<?php echo isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''; ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Email Address</label>
                            <input type="email" name="email" class="form-control form-control-lg rounded-3" placeholder="name@example.com" value="<?php echo e($_POST['email'] ?? 'demo@atmiyadesign.com'); ?>" required>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <label class="form-label fw-bold small">Password</label>
                                <a href="#" onclick="alert('Password reset OTP sent to your registered email.');" class="small text-danger">Forgot Password?</a>
                            </div>
                            <input type="password" name="password" class="form-control form-control-lg rounded-3" value="admin123" placeholder="••••••••" required>
                        </div>

                        <button type="submit" class="btn btn-primary-adw btn-lg w-100 fw-bold mb-3">Sign In</button>

                        <div class="text-center">
                            <span class="text-muted small">Don't have an account yet?</span>
                            <a href="register.php" class="small text-danger fw-bold ms-1">Create Account</a>
                        </div>
                    </form>

                    <!-- Quick Demo Helper -->
                    <div class="mt-4 pt-3 border-top text-center bg-light rounded-3 p-3">
                        <span class="badge bg-dark mb-2">QUICK DEMO CREDENTIALS</span>
                        <div class="small text-muted">Customer: <code>demo@atmiyadesign.com</code> / <code>admin123</code></div>
                        <div class="small text-muted">Admin: <code>admin@atmiyadesign.com</code> / <code>admin123</code></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
