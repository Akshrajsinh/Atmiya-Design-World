<?php
$pageTitle = "Personalized Gifts & Premium Boutique";
require_once __DIR__ . '/includes/header.php';

$db = getDB();

// Fetch Hero Banners
$bannerStmt = $db->query("SELECT * FROM banners WHERE position = 'hero' AND status = 'active' ORDER BY id DESC");
$heroBanners = $bannerStmt->fetchAll();

// Fetch Featured Categories
$featuredCatStmt = $db->query("SELECT * FROM categories WHERE is_featured = 1 AND status = 'active' LIMIT 8");
$featuredCategories = $featuredCatStmt->fetchAll();

// Fetch Bestseller Products
$bestsellerStmt = $db->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_bestseller = 1 AND p.status = 'active' ORDER BY p.id DESC LIMIT 8");
$bestsellers = $bestsellerStmt->fetchAll();

// Fetch Trending Gifts
$trendingStmt = $db->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_trending = 1 AND p.status = 'active' ORDER BY p.id DESC LIMIT 8");
$trendingProducts = $trendingStmt->fetchAll();

// Fetch Customer Reviews
$reviewStmt = $db->query("SELECT r.*, p.title as product_title FROM reviews r JOIN products p ON r.product_id = p.id WHERE r.status = 'approved' ORDER BY r.id DESC LIMIT 6");
$reviews = $reviewStmt->fetchAll();
?>

<!-- Hero Slider Section -->
<section class="hero-slider-section">
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            <?php foreach($heroBanners as $banner): ?>
            <div class="swiper-slide hero-slide-item" style="background-image: url('uploads/banners/<?php echo e($banner['image']); ?>');">
                <div class="hero-overlay"></div>
                <div class="container h-100 d-flex align-items-center">
                    <div class="hero-content" data-aos="fade-up">
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill font-weight-bold mb-3 d-inline-block">PREMIUM GIFTING</span>
                        <h1><?php echo e($banner['title']); ?></h1>
                        <p><?php echo e($banner['subtitle']); ?></p>
                        <div class="hero-btns d-flex gap-3">
                            <a href="<?php echo e($banner['link']); ?>" class="btn btn-primary-adw btn-lg"><?php echo e($banner['button_text']); ?> <i class="fas fa-arrow-right ms-2"></i></a>
                            <a href="shop.php?category=customized-gifts" class="btn btn-outline-light btn-lg rounded-pill px-4">Customized Gifts</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next text-white"></div>
        <div class="swiper-button-prev text-white"></div>
    </div>
</section>

<!-- Trust Badges Section -->
<section class="py-4 bg-white shadow-sm border-bottom">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="fas fa-truck-fast text-danger fs-2"></i>
                    <div class="text-start">
                        <h6 class="fw-bold mb-0">Express Delivery</h6>
                        <span class="small text-muted">All across India</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="fas fa-wand-magic-sparkles text-warning fs-2"></i>
                    <div class="text-start">
                        <h6 class="fw-bold mb-0">100% Customized</h6>
                        <span class="small text-muted">Laser engraved detail</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="fas fa-shield-halved text-info fs-2"></i>
                    <div class="text-start">
                        <h6 class="fw-bold mb-0">Secure Payments</h6>
                        <span class="small text-muted">Razorpay & COD</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="400">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="fas fa-heart text-success fs-2"></i>
                    <div class="text-start">
                        <h6 class="fw-bold mb-0">Loved by 50K+</h6>
                        <span class="small text-muted">Happy customers</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Categories Grid -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="text-danger fw-bold text-uppercase tracking-wider">Explore Collections</span>
            <h2 class="fw-bold fs-1 mt-1">Shop By Occasion & Style</h2>
            <div class="mx-auto bg-danger mt-2" style="width: 60px; height: 3px; border-radius: 2px;"></div>
        </div>

        <div class="row g-4">
            <?php foreach($featuredCategories as $cat): ?>
            <div class="col-6 col-md-4 col-lg-3" data-aos="zoom-in">
                <a href="shop.php?category=<?php echo e($cat['slug']); ?>" class="category-card d-block">
                    <div class="category-icon-box">
                        <i class="fas <?php echo e($cat['icon']); ?>"></i>
                    </div>
                    <h5 class="fw-bold mb-1"><?php echo e($cat['name']); ?></h5>
                    <span class="small text-muted"><?php echo e($cat['description']); ?></span>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Bestselling Gifts Carousel -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4" data-aos="fade-up">
            <div>
                <span class="text-danger fw-bold text-uppercase">Top Rated Keepsakes</span>
                <h2 class="fw-bold fs-1">Best Selling Gifts</h2>
            </div>
            <a href="shop.php" class="btn btn-outline-adw mt-3 mt-md-0">View All Gifts <i class="fas fa-arrow-right ms-1"></i></a>
        </div>

        <div class="swiper products-swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php foreach($bestsellers as $prod): ?>
                <div class="swiper-slide">
                    <div class="product-card">
                        <div class="product-badge-group">
                            <?php if($prod['is_personalized']): ?>
                                <span class="badge-tag badge-custom"><i class="fas fa-wand-magic-sparkles me-1"></i> Custom</span>
                            <?php endif; ?>
                            <span class="badge-tag badge-bestseller">Bestseller</span>
                        </div>
                        <button class="product-wishlist-btn btn-toggle-wishlist" data-product-id="<?php echo $prod['id']; ?>">
                            <i class="fas fa-heart"></i>
                        </button>
                        <a href="product.php?slug=<?php echo e($prod['slug']); ?>" class="product-img-wrapper">
                            <img src="uploads/products/<?php echo e($prod['image']); ?>" alt="<?php echo e($prod['title']); ?>">
                        </a>
                        <div class="product-content">
                            <span class="product-category-name"><?php echo e($prod['category_name']); ?></span>
                            <h6 class="product-title"><a href="product.php?slug=<?php echo e($prod['slug']); ?>"><?php echo e($prod['title']); ?></a></h6>
                            <?php echo renderStarRating($prod['rating']); ?>
                            <div class="product-price-row">
                                <div>
                                    <span class="price-current"><?php echo formatPrice($prod['price']); ?></span>
                                    <?php if($prod['sale_price']): ?>
                                        <span class="price-old"><?php echo formatPrice($prod['sale_price']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <button class="btn btn-sm btn-primary-adw btn-add-cart" data-product-id="<?php echo $prod['id']; ?>">
                                    <i class="fas fa-shopping-bag me-1"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="products-swiper-pagination text-center mt-4"></div>
        </div>
    </div>
</section>

<!-- Gift Personalization Spotlight Section -->
<section class="py-5 bg-dark text-white my-5 rounded-4 mx-3 mx-lg-5 position-relative overflow-hidden">
    <div class="container py-4 position-relative z-2">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill font-weight-bold mb-3">EXCLUSIVELY YOURS</span>
                <h2 class="text-white fw-bold fs-1 mb-3">Personalize Gifts with Your Photos & Custom Messages</h2>
                <p class="text-white-50 mb-4 fs-5">Make every occasion unforgettable. Add names, dates, quotes, or high-definition photos to 3D optical crystal lamps, wooden photo frames, and thermal magic mugs.</p>
                
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-3 bg-white bg-opacity-10 p-3 rounded-3">
                            <i class="fas fa-camera text-warning fs-3"></i>
                            <div>
                                <h6 class="text-white mb-0 fw-bold">Step 1</h6>
                                <span class="small text-white-50">Upload Your Photo</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-3 bg-white bg-opacity-10 p-3 rounded-3">
                            <i class="fas fa-pen-nib text-danger fs-3"></i>
                            <div>
                                <h6 class="text-white mb-0 fw-bold">Step 2</h6>
                                <span class="small text-white-50">Add Custom Text</span>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="shop.php?category=customized-gifts" class="btn btn-secondary-adw btn-lg">Create Custom Gift <i class="fas fa-wand-magic-sparkles ms-2"></i></a>
            </div>

            <div class="col-lg-6 text-center" data-aos="fade-left">
                <img src="uploads/products/prod_crystal_cube.jpg" alt="3D Crystal Light" class="img-fluid rounded-4 shadow-lg border border-secondary" style="max-height: 400px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Trending Gifts Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="text-danger fw-bold text-uppercase">Handpicked Trends</span>
            <h2 class="fw-bold fs-1 mt-1">Trending Gift Collections</h2>
            <div class="mx-auto bg-danger mt-2" style="width: 60px; height: 3px; border-radius: 2px;"></div>
        </div>

        <div class="row g-4">
            <?php foreach($trendingProducts as $prod): ?>
            <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up">
                <div class="product-card">
                    <div class="product-badge-group">
                        <span class="badge-tag badge-sale">Trending</span>
                    </div>
                    <button class="product-wishlist-btn btn-toggle-wishlist" data-product-id="<?php echo $prod['id']; ?>">
                        <i class="fas fa-heart"></i>
                    </button>
                    <a href="product.php?slug=<?php echo e($prod['slug']); ?>" class="product-img-wrapper">
                        <img src="uploads/products/<?php echo e($prod['image']); ?>" alt="<?php echo e($prod['title']); ?>">
                    </a>
                    <div class="product-content">
                        <span class="product-category-name"><?php echo e($prod['category_name']); ?></span>
                        <h6 class="product-title"><a href="product.php?slug=<?php echo e($prod['slug']); ?>"><?php echo e($prod['title']); ?></a></h6>
                        <?php echo renderStarRating($prod['rating']); ?>
                        <div class="product-price-row">
                            <span class="price-current"><?php echo formatPrice($prod['price']); ?></span>
                            <button class="btn btn-sm btn-primary-adw btn-add-cart" data-product-id="<?php echo $prod['id']; ?>">
                                <i class="fas fa-shopping-bag me-1"></i> Add
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Animated Counter Metrics -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <div class="counter-box">
                    <div class="counter-number" data-target="50000">0</div>
                    <span class="fw-bold text-muted">Happy Customers</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="counter-box">
                    <div class="counter-number" data-target="120000">0</div>
                    <span class="fw-bold text-muted">Gifts Delivered</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="counter-box">
                    <div class="counter-number" data-target="18">0</div>
                    <span class="fw-bold text-muted">Gift Categories</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="counter-box">
                    <div class="counter-number" data-target="100">0</div>
                    <span class="fw-bold text-muted">% Smiles Guaranteed</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Customer Testimonials Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="text-danger fw-bold text-uppercase">Customer Love</span>
            <h2 class="fw-bold fs-1 mt-1">What Our Buyers Say</h2>
            <div class="mx-auto bg-danger mt-2" style="width: 60px; height: 3px; border-radius: 2px;"></div>
        </div>

        <div class="swiper testimonial-swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php foreach($reviews as $rev): ?>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-quote"><i class="fas fa-quote-left"></i></div>
                        <p class="text-muted mb-4"><?php echo e($rev['review_text']); ?></p>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark"><?php echo e($rev['user_name']); ?></h6>
                                <span class="small text-danger fw-bold">Verified Buyer</span>
                            </div>
                            <div><?php echo renderStarRating($rev['rating']); ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- FAQs Accordion Section -->
<section class="py-5 bg-white">
    <div class="container" style="max-width: 850px;">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="text-danger fw-bold text-uppercase">Help Center</span>
            <h2 class="fw-bold fs-1 mt-1">Frequently Asked Questions</h2>
            <div class="mx-auto bg-danger mt-2" style="width: 60px; height: 3px; border-radius: 2px;"></div>
        </div>

        <div class="accordion accordion-flush shadow-sm rounded-4 overflow-hidden border" id="homeFaqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        How do I submit my photo & text for customized gifts?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#homeFaqAccordion">
                    <div class="accordion-body text-muted">
                        On the product details page for any customized item, simply enter your desired custom name/text in the personalization box, or contact our team via WhatsApp after placing your order with your Order ID.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                        What payment options are supported?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                    <div class="accordion-body text-muted">
                        We support Razorpay Payment Gateway (Credit Cards, Debit Cards, Netbanking, UPI / GPay / PhonePe / Paytm, & Wallets) as well as Cash on Delivery across selected pincodes in India.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                        How long does delivery take for personalized items?
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                    <div class="accordion-body text-muted">
                        Customized 3D laser crystals and photo frames take 1-2 working days for laser engraving and production. Dispatch takes 2-4 working days depending on your location.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
