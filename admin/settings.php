<?php
require_once __DIR__ . '/includes/header.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['settings'] as $key => $val) {
        $cleanKey = sanitize($key);
        $cleanVal = sanitize($val);

        $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->execute([$cleanKey, $cleanVal, $cleanVal]);
    }

    setFlash('success', 'Store configuration settings saved successfully!');
    header('Location: settings.php');
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Website & Gateway Settings</h4>
        <span class="text-muted small">Configure store details, Razorpay API credentials, and SMTP email server settings</span>
    </div>
</div>

<form action="settings.php" method="POST">
    <div class="row g-4">
        <!-- Store Information -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold mb-3"><i class="fas fa-store text-danger me-2"></i> Store Identity</h5>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Site Title</label>
                    <input type="text" name="settings[site_title]" class="form-control rounded-3" value="<?php echo e(getSetting('site_title')); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Brand Tagline</label>
                    <input type="text" name="settings[tagline]" class="form-control rounded-3" value="<?php echo e(getSetting('tagline')); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Contact Phone Number</label>
                    <input type="text" name="settings[contact_phone]" class="form-control rounded-3" value="<?php echo e(getSetting('contact_phone')); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-success"><i class="fab fa-whatsapp me-1"></i> WhatsApp Support Number (e.g. 919876543210)</label>
                    <input type="text" name="settings[whatsapp_number]" class="form-control rounded-3" value="<?php echo e(getSetting('whatsapp_number', '919876543210')); ?>" placeholder="919876543210">
                    <span class="small text-muted">Direct communication link for floating WhatsApp button & custom order chat buttons</span>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Contact Email</label>
                    <input type="email" name="settings[contact_email]" class="form-control rounded-3" value="<?php echo e(getSetting('contact_email')); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Full Address</label>
                    <textarea name="settings[contact_address]" rows="2" class="form-control rounded-3"><?php echo e(getSetting('contact_address')); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Payment & SMTP Gateway -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-credit-card text-primary me-2"></i> Razorpay Payment Gateway</h5>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Razorpay Key ID</label>
                    <input type="text" name="settings[razorpay_key_id]" class="form-control rounded-3" value="<?php echo e(getSetting('razorpay_key_id')); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Razorpay Key Secret</label>
                    <input type="password" name="settings[razorpay_key_secret]" class="form-control rounded-3" value="<?php echo e(getSetting('razorpay_key_secret')); ?>">
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-envelope text-warning me-2"></i> SMTP Email Server Settings</h5>
                <div class="row g-2 mb-3">
                    <div class="col-8">
                        <label class="form-label small fw-bold">SMTP Host</label>
                        <input type="text" name="settings[smtp_host]" class="form-control rounded-3" value="<?php echo e(getSetting('smtp_host')); ?>">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-bold">Port</label>
                        <input type="text" name="settings[smtp_port]" class="form-control rounded-3" value="<?php echo e(getSetting('smtp_port')); ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">SMTP Username / Email</label>
                    <input type="text" name="settings[smtp_user]" class="form-control rounded-3" value="<?php echo e(getSetting('smtp_user')); ?>">
                </div>
            </div>
        </div>

        <div class="col-12 text-end">
            <button type="submit" class="btn btn-danger btn-lg rounded-pill px-5 fw-bold"><i class="fas fa-save me-2"></i> Save All Settings</button>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
