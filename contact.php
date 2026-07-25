<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/mail.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message)) {
        $subject = "New Inquiry from " . $name;
        $body = "<h2>Contact Form Submission</h2>
                 <p><strong>Name:</strong> " . e($name) . "</p>
                 <p><strong>Email:</strong> " . e($email) . "</p>
                 <p><strong>Phone:</strong> " . e($phone) . "</p>
                 <p><strong>Message:</strong><br>" . nl2br(e($message)) . "</p>";
        sendEmail(getSetting('contact_email'), $subject, $body);

        setFlash('success', 'Thank you! Your message has been sent. Our team will get back to you shortly.');
        header('Location: contact.php');
        exit;
    }
}

$pageTitle = "Contact Us & Store Location";
require_once __DIR__ . '/includes/header.php';
?>

<div class="bg-dark text-white py-5 mb-5 text-center">
    <div class="container py-3">
        <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-bold mb-2">WE'RE HERE TO HELP</span>
        <h1 class="display-4 fw-bold text-white mb-2">Contact Atmiya Design World</h1>
        <p class="text-white-50">Have questions regarding customization, bulk corporate orders, or delivery status?</p>
    </div>
</div>

<div class="container py-4">
    <div class="row g-5 mb-5">
        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">
                <h4 class="fw-bold mb-4"><i class="fas fa-paper-plane text-danger me-2"></i> Send Us a Message</h4>
                <form action="contact.php" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Your Name *</label>
                            <input type="text" name="name" class="form-control rounded-3" placeholder="Rahul Sharma" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email Address *</label>
                            <input type="email" name="email" class="form-control rounded-3" placeholder="rahul@example.com" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Phone Number</label>
                            <input type="tel" name="phone" class="form-control rounded-3" placeholder="+91 98765 43210">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Message Details *</label>
                            <textarea name="message" rows="4" class="form-control rounded-3" placeholder="Tell us how we can help..." required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary-adw btn-lg mt-4 px-5">Send Inquiry</button>
                </form>
            </div>
        </div>

        <!-- Info Sidebar Cards -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <h5 class="fw-bold mb-3"><i class="fas fa-map-marker-alt text-danger me-2"></i> Visit Our Studio</h5>
                <p class="text-muted small mb-0"><?php echo e(getSetting('contact_address')); ?></p>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <h5 class="fw-bold mb-3"><i class="fas fa-headset text-warning me-2"></i> Helpline & WhatsApp</h5>
                <p class="text-muted small mb-1">Phone: <strong><?php echo e(getSetting('contact_phone')); ?></strong></p>
                <p class="text-muted small mb-3">Email: <strong><?php echo e(getSetting('contact_email')); ?></strong></p>
                <a href="https://wa.me/<?php echo e(getSetting('whatsapp_number')); ?>" target="_blank" class="btn btn-success rounded-pill w-100 fw-bold"><i class="fab fa-whatsapp me-2"></i> Chat directly on WhatsApp</a>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h5 class="fw-bold mb-3"><i class="fas fa-clock text-info me-2"></i> Business Hours</h5>
                <p class="text-muted small mb-1">Monday - Saturday: 9:30 AM - 8:30 PM</p>
                <p class="text-muted small mb-0">Sunday: Closed (Online Orders Active 24/7)</p>
            </div>
        </div>
    </div>

    <!-- Google Maps Embed -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3671.5358057211475!2d72.5029312150005!3d23.040854484944883!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e9b4661858509%3A0xc391100b52e3e512!2sIscon%20Mega%20Mall!5e0!3m2!1sen!2sin!4v1680000000000!5m2!1sen!2sin" width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
