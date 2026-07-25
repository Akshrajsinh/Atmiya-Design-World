<?php
$pageTitle = "Frequently Asked Questions";
require_once __DIR__ . '/includes/header.php';
?>

<div class="bg-dark text-white py-5 mb-5 text-center">
    <div class="container py-3">
        <h1 class="display-5 fw-bold text-white mb-2">Frequently Asked Questions</h1>
        <p class="text-white-50">Everything you need to know about custom gifts, ordering, delivery, and payments.</p>
    </div>
</div>

<div class="container py-4" style="max-width: 900px;">
    <div class="accordion accordion-flush shadow-sm rounded-4 overflow-hidden border p-3" id="faqAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#fq1">
                    How do I submit photos for 3D Crystal laser engraving?
                </button>
            </h2>
            <div id="fq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted">
                    You can enter your custom text right on the product page. For photos, after placing your order, send your high-resolution image to our WhatsApp helpline (<strong>+91 98765 43210</strong>) or email support@atmiyadesign.com mentioning your Order ID.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#fq2">
                    What payment methods do you accept?
                </button>
            </h2>
            <div id="fq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted">
                    We accept Razorpay (UPI, Credit/Debit Cards, Netbanking, Wallets) and Cash on Delivery (COD) for selected pincodes.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#fq3">
                    Can I return or exchange a customized product?
                </button>
            </h2>
            <div id="fq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted">
                    Since customized products feature your personal names/photos, they cannot be returned unless damaged during transit. In case of transit damage, send us an unboxing video within 24 hours for instant replacement.
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
