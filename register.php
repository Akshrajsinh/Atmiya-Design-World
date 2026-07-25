<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/mail.php';

if (isLoggedIn()) {
    header('Location: profile.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPass = $_POST['confirm_password'] ?? '';

    if (!empty($fullName) && !empty($email) && !empty($password)) {
        if ($password !== $confirmPass) {
            $error = 'Passwords do not match.';
        } else {
            $db = getDB();
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'An account with this email address already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $ins = $db->prepare("INSERT INTO users (full_name, email, phone, password, role, status, email_verified) VALUES (?, ?, ?, ?, 'customer', 'active', 1)");
                $ins->execute([$fullName, $email, $phone, $hash]);
                $newUserId = $db->lastInsertId();

                $_SESSION['user_id'] = $newUserId;
                $_SESSION['user_name'] = $fullName;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = 'customer';

                sendWelcomeEmail($email, $fullName);
                setFlash('success', 'Registration successful! Welcome to Atmiya Design World.');
                header('Location: profile.php');
                exit;
            }
        }
    } else {
        $error = 'Please complete all required fields.';
    }
}

$pageTitle = "Create Your Account";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-dark text-white text-center py-4">
                    <h4 class="fw-bold mb-1"><i class="fas fa-user-plus me-2 text-warning"></i> Create Customer Account</h4>
                    <p class="small text-white-50 mb-0">Join thousands of happy gift lovers in India</p>
                </div>
                <div class="card-body p-4 p-lg-5">
                    <?php if($error): ?>
                        <div class="alert alert-danger rounded-3"><i class="fas fa-exclamation-circle me-2"></i> <?php echo e($error); ?></div>
                    <?php endif; ?>

                    <form action="register.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Full Name *</label>
                            <input type="text" name="full_name" class="form-control rounded-3" placeholder="e.g. Solanki Ramesh" value="<?php echo e($_POST['full_name'] ?? ''); ?>" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Email Address *</label>
                                <input type="email" name="email" class="form-control rounded-3" placeholder="you@example.com" value="<?php echo e($_POST['email'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Mobile Phone *</label>
                                <input type="tel" name="phone" class="form-control rounded-3" placeholder="9876543210" value="<?php echo e($_POST['phone'] ?? ''); ?>" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Password *</label>
                                <input type="password" name="password" class="form-control rounded-3" placeholder="Minimum 6 characters" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Confirm Password *</label>
                                <input type="password" name="confirm_password" class="form-control rounded-3" placeholder="Repeat password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-adw btn-lg w-100 fw-bold mb-3">Create Account</button>

                        <div class="text-center">
                            <span class="text-muted small">Already have an account?</span>
                            <a href="login.php" class="small text-danger fw-bold ms-1">Sign In Instead</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
