<?php
require_once __DIR__ . '/config.php';
?>

<!-- Newsletter Subscription Section -->
<section class="py-5 bg-danger text-white position-relative overflow-hidden">
    <div class="container position-relative z-2">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <h3 class="fw-bold text-white mb-2"><i class="fas fa-paper-plane me-2"></i> Join Our Gift Club!</h3>
                <p class="mb-0 text-white-50">Subscribe to receive exclusive festival discounts, secret promos, and new design alerts.</p>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <form id="newsletter-form" action="#" method="POST" onsubmit="event.preventDefault(); showToast('success', 'Thank you for subscribing to Atmiya Design World newsletter!'); this.reset();">
                    <div class="input-group input-group-lg bg-white rounded-pill p-1 shadow-lg">
                        <input type="email" class="form-control border-0 rounded-pill px-4" placeholder="Enter your email address..." required>
                        <button class="btn btn-dark rounded-pill px-4 fw-bold" type="submit">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Main Animated Footer -->
<footer>
    <div class="container">
        <div class="row g-4">
            <!-- Col 1: Brand Info -->
            <div class="col-lg-4 col-md-6">
                <a class="navbar-brand d-flex align-items-center gap-2 mb-3" href="index.php">
                    <i class="fas fa-gift text-danger fs-3"></i>
                    <span class="text-white">Atmiya<span class="text-warning">Design</span></span>
                </a>
                <p class="text-white-50 mb-4"><?php echo e(getSetting('tagline', 'Designing Smiles, Delivering Memories.')); ?></p>
                <div class="d-flex gap-3">
                    <a href="<?php echo e(getSetting('facebook_url', '#')); ?>" class="btn btn-outline-light rounded-circle p-2" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo e(getSetting('instagram_url', '#')); ?>" class="btn btn-outline-light rounded-circle p-2" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo e(getSetting('youtube_url', '#')); ?>" class="btn btn-outline-light rounded-circle p-2" target="_blank"><i class="fab fa-youtube"></i></a>
                    <a href="https://wa.me/<?php echo e(getSetting('whatsapp_number', '919876543210')); ?>" class="btn btn-outline-success rounded-circle p-2" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Col 2: Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="shop.php">Shop Catalog</a></li>
                    <li><a href="about.php">Our Story</a></li>
                    <li><a href="blog.php">Gift Guides & Blog</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="faq.php">FAQs</a></li>
                </ul>
            </div>

            <!-- Col 3: Customer Policies -->
            <div class="col-lg-3 col-md-6">
                <h5>Customer Care</h5>
                <ul>
                    <li><a href="privacy-policy.php">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms & Conditions</a></li>
                    <li><a href="shipping-policy.php">Shipping Policy</a></li>
                    <li><a href="refund-policy.php">Refund & Returns</a></li>
                    <li><a href="orders.php">Track Order</a></li>
                </ul>
            </div>

            <!-- Col 4: Contact & Hours -->
            <div class="col-lg-3 col-md-6">
                <h5>Get In Touch</h5>
                <ul class="text-light small">
                    <li class="d-flex gap-2 mb-2"><i class="fas fa-map-marker-alt text-danger fs-5 mt-1"></i> <span class="text-white"><?php echo e(getSetting('contact_address')); ?></span></li>
                    <li class="d-flex gap-2 mb-2"><i class="fas fa-phone-alt text-warning fs-5 mt-1"></i> <span class="text-white"><?php echo e(getSetting('contact_phone')); ?></span></li>
                    <li class="d-flex gap-2 mb-2"><i class="fas fa-envelope text-info fs-5 mt-1"></i> <span class="text-white"><?php echo e(getSetting('contact_email')); ?></span></li>
                    <li class="d-flex gap-2 mb-2"><i class="fas fa-clock text-success fs-5 mt-1"></i> <span class="text-white">Mon - Sat: 9:30 AM - 8:30 PM</span></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> <strong>Atmiya Design World</strong>. All Rights Reserved. Designed for Smiles.</p>
            <div class="d-flex gap-3 fs-4 text-white-50">
                <i class="fab fa-cc-visa text-primary"></i>
                <i class="fab fa-cc-mastercard text-danger"></i>
                <i class="fas fa-wallet text-warning"></i>
                <i class="fas fa-university text-info"></i>
            </div>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/<?php echo e(getSetting('whatsapp_number', '919876543210')); ?>?text=Hi%20Atmiya%20Design%20World,%20I%20want%20to%20customize%20a%20gift!" class="whatsapp-float" target="_blank" title="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- Core JS Libraries -->
<script href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

<!-- Main Custom Script -->
<script src="assets/js/main.js"></script>

<?php
if (isLoggedIn()) {
    $db = getDB();
    $userId = $_SESSION['user_id'];
    $delivStmt = $db->prepare("SELECT DISTINCT p.id as product_id, p.title, p.image 
        FROM orders o 
        JOIN order_items oi ON o.id = oi.order_id 
        JOIN products p ON oi.product_id = p.id 
        WHERE o.user_id = ? AND o.order_status = 'delivered' 
        AND p.id NOT IN (SELECT product_id FROM reviews WHERE user_id = ?) 
        LIMIT 1");
    $delivStmt->execute([$userId, $userId]);
    $unreviewedItem = $delivStmt->fetch();

    if ($unreviewedItem):
?>
<!-- Delivered Product Feedback & Photo Upload Modal Popup -->
<div class="modal fade" id="deliveredFeedbackModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header bg-danger text-white border-0 py-3">
                <h5 class="fw-bold mb-0"><i class="fas fa-gift me-2"></i> Order Delivered! Share Feedback</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="submit_review.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="product_id" value="<?php echo $unreviewedItem['product_id']; ?>">
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center gap-3 bg-light p-3 rounded-3 mb-3 border">
                        <img src="uploads/products/<?php echo e($unreviewedItem['image']); ?>" alt="Gift" style="width: 60px; height: 60px; object-fit: cover;" class="rounded-3">
                        <div>
                            <span class="badge bg-success mb-1">Delivered</span>
                            <h6 class="fw-bold mb-0 text-dark"><?php echo e($unreviewedItem['title']); ?></h6>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Rating *</label>
                        <select name="rating" class="form-select rounded-3">
                            <option value="5">⭐⭐⭐⭐⭐ (5/5 Outstanding)</option>
                            <option value="4">⭐⭐⭐⭐ (4/5 Very Good)</option>
                            <option value="3">⭐⭐⭐ (3/5 Good)</option>
                            <option value="2">⭐⭐ (2/5 Fair)</option>
                            <option value="1">⭐ (1/5 Poor)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Write Your Review Comment *</label>
                        <textarea name="review_text" rows="3" class="form-control rounded-3" placeholder="How did you like the quality and customization?" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-danger"><i class="fas fa-camera me-1"></i> Upload Photo of Delivered Gift (Optional)</label>
                        <input type="file" name="review_image" class="form-control rounded-3" accept="image/*">
                        <span class="small text-muted">Showcase your delivered gift photo to inspire other buyers!</span>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-primary-adw w-100 fw-bold py-2"><i class="fas fa-paper-plane me-1"></i> Submit Review & Upload Photo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    setTimeout(function() {
        var modalEl = document.getElementById('deliveredFeedbackModal');
        if (modalEl) {
            var modal = new bootstrap.Modal(modalEl);
            modal.show();
        }
    }, 1200);
});
</script>
<?php 
    endif;
} 
?>
</body>
</html>
