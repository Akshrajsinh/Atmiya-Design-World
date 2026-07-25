-- Atmiya Design World Database Schema & Seed Data
-- Target Database: atmiya_design_world

CREATE DATABASE IF NOT EXISTS `atmiya_design_world` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `atmiya_design_world`;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `phone` VARCHAR(20) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'customer') DEFAULT 'customer',
  `status` ENUM('active', 'blocked') DEFAULT 'active',
  `email_verified` TINYINT(1) DEFAULT 0,
  `address` TEXT DEFAULT NULL,
  `city` VARCHAR(100) DEFAULT NULL,
  `state` VARCHAR(100) DEFAULT NULL,
  `pincode` VARCHAR(20) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Categories Table
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(150) NOT NULL UNIQUE,
  `image` VARCHAR(255) DEFAULT 'default_cat.jpg',
  `icon` VARCHAR(100) DEFAULT 'fa-gift',
  `description` TEXT DEFAULT NULL,
  `is_featured` TINYINT(1) DEFAULT 0,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Products Table
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `sku` VARCHAR(100) NOT NULL UNIQUE,
  `price` DECIMAL(10,2) NOT NULL,
  `sale_price` DECIMAL(10,2) DEFAULT NULL,
  `stock_quantity` INT DEFAULT 50,
  `image` VARCHAR(255) NOT NULL DEFAULT 'default_product.jpg',
  `short_description` TEXT DEFAULT NULL,
  `description` LONGTEXT DEFAULT NULL,
  `specifications` TEXT DEFAULT NULL,
  `is_personalized` TINYINT(1) DEFAULT 0,
  `requires_custom_image` TINYINT(1) DEFAULT 0,
  `is_featured` TINYINT(1) DEFAULT 0,
  `is_bestseller` TINYINT(1) DEFAULT 0,
  `is_trending` TINYINT(1) DEFAULT 0,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `rating` DECIMAL(3,2) DEFAULT 5.00,
  `review_count` INT DEFAULT 0,
  `video_url` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Product Images (Gallery)
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Banners Table
CREATE TABLE IF NOT EXISTS `banners` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `subtitle` VARCHAR(255) DEFAULT NULL,
  `image` VARCHAR(255) NOT NULL,
  `link` VARCHAR(255) DEFAULT '#',
  `button_text` VARCHAR(100) DEFAULT 'Shop Now',
  `position` ENUM('hero', 'offer', 'festival', 'popup') DEFAULT 'hero',
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Cart Table
CREATE TABLE IF NOT EXISTS `cart` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `session_id` VARCHAR(255) DEFAULT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT DEFAULT 1,
  `custom_text` VARCHAR(255) DEFAULT NULL,
  `custom_image` VARCHAR(255) DEFAULT NULL,
  `custom_note` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Wishlist Table
CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `user_product` (`user_id`, `product_id`),
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Coupons Table
CREATE TABLE IF NOT EXISTS `coupons` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `type` ENUM('fixed', 'percentage') DEFAULT 'percentage',
  `value` DECIMAL(10,2) NOT NULL,
  `min_purchase` DECIMAL(10,2) DEFAULT 0.00,
  `usage_limit` INT DEFAULT 100,
  `used_count` INT DEFAULT 0,
  `expiry_date` DATE NOT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. Orders Table
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_number` VARCHAR(50) NOT NULL UNIQUE,
  `user_id` INT DEFAULT NULL,
  `customer_name` VARCHAR(150) NOT NULL,
  `customer_email` VARCHAR(150) NOT NULL,
  `customer_phone` VARCHAR(20) NOT NULL,
  `shipping_address` TEXT NOT NULL,
  `city` VARCHAR(100) NOT NULL,
  `state` VARCHAR(100) NOT NULL,
  `pincode` VARCHAR(20) NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `discount_amount` DECIMAL(10,2) DEFAULT 0.00,
  `shipping_fee` DECIMAL(10,2) DEFAULT 0.00,
  `tax_amount` DECIMAL(10,2) DEFAULT 0.00,
  `grand_total` DECIMAL(10,2) NOT NULL,
  `payment_method` ENUM('razorpay', 'cod') DEFAULT 'razorpay',
  `payment_status` ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
  `razorpay_order_id` VARCHAR(100) DEFAULT NULL,
  `razorpay_payment_id` VARCHAR(100) DEFAULT NULL,
  `razorpay_signature` VARCHAR(255) DEFAULT NULL,
  `order_status` ENUM('pending', 'confirmed', 'packed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 10. Order Items Table
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `product_name` VARCHAR(255) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `quantity` INT NOT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  `custom_text` VARCHAR(255) DEFAULT NULL,
  `custom_image` VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 11. Product Reviews Table
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT NOT NULL,
  `user_id` INT DEFAULT NULL,
  `user_name` VARCHAR(150) NOT NULL,
  `rating` INT NOT NULL DEFAULT 5,
  `review_text` TEXT NOT NULL,
  `review_image` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'approved',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 12. Blog Table
CREATE TABLE IF NOT EXISTS `blogs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `image` VARCHAR(255) NOT NULL DEFAULT 'default_blog.jpg',
  `category` VARCHAR(100) DEFAULT 'Gift Ideas',
  `content` LONGTEXT NOT NULL,
  `author` VARCHAR(100) DEFAULT 'Atmiya Team',
  `status` ENUM('published', 'draft') DEFAULT 'published',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 13. Settings Table
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================================
-- SEED DATA INSERTS
-- ========================================================

-- Insert Admin & Demo User (Password for both: admin123)
-- Hash generated via password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO `users` (`full_name`, `email`, `phone`, `password`, `role`, `status`, `email_verified`, `address`, `city`, `state`, `pincode`) VALUES
('Atmiya Admin', 'admin@atmiyadesign.com', '9876543210', '$2y$10$Y41sR3nz6iuoqtglvpw9tOZn82ZqJsn3TJHZXtIMfNzAplUoaMdjq', 'admin', 'active', 1, 'Atmiya HQ, SG Highway', 'Ahmedabad', 'Gujarat', '380015'),
('Solanki Demo', 'demo@atmiyadesign.com', '9988776655', '$2y$10$Y41sR3nz6iuoqtglvpw9tOZn82ZqJsn3TJHZXtIMfNzAplUoaMdjq', 'customer', 'active', 1, '102 Royal Residency', 'Surat', 'Gujarat', '395007');

-- Insert Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `image`, `icon`, `description`, `is_featured`) VALUES
(1, 'Birthday Gifts', 'birthday-gifts', 'cat_birthday.jpg', 'fa-cake-candles', 'Surprise your loved ones with curated birthday delights.', 1),
(2, 'Anniversary Gifts', 'anniversary-gifts', 'cat_anniversary.jpg', 'fa-heart', 'Celebrate eternal love with elegant memory gifts.', 1),
(3, 'Wedding Gifts', 'wedding-gifts', 'cat_wedding.jpg', 'fa-ring', 'Luxurious marriage keepsakes and premium home presents.', 1),
(4, 'Corporate Gifts', 'corporate-gifts', 'cat_corporate.jpg', 'fa-briefcase', 'Professional hampers and customized executive desk items.', 1),
(5, 'Festival Gifts', 'festival-gifts', 'cat_festival.jpg', 'fa-sparkles', 'Brighten celebrations with traditional & modern festive sets.', 1),
(6, 'Photo Frames', 'photo-frames', 'cat_photoframes.jpg', 'fa-image', 'Preserve cherished memories in premium crafted frames.', 1),
(7, 'LED Lamps', 'led-lamps', 'cat_ledlamps.jpg', 'fa-lightbulb', 'Personalized 3D acrylic lamps & glowing warm night lights.', 1),
(8, 'Customized Gifts', 'customized-gifts', 'cat_customized.jpg', 'fa-wand-magic-sparkles', 'Tailor-made gifts with custom names, photos, & messages.', 1),
(9, 'Mugs & Drinkware', 'mugs', 'cat_mugs.jpg', 'fa-mug-hot', 'Magic color changing mugs & vacuum insulated thermoses.', 0),
(10, 'Soft Toys', 'soft-toys', 'cat_softtoys.jpg', 'fa-teddy-bear', 'Adorable plush teddy bears & fluffy cuddly companions.', 0),
(11, 'Home Decor', 'home-decor', 'cat_homedecor.jpg', 'fa-house-chimney-window', 'Vibrant wall art, decorative clocks & aesthetic vases.', 0),
(12, 'Religious Gifts', 'religious-gifts', 'cat_religious.jpg', 'fa-om', 'Gold-plated idols, brass lamps & divine home temple accents.', 0),
(13, 'Keychains', 'keychains', 'cat_keychains.jpg', 'fa-key', 'Engraved metal & wooden key rings for cars & homes.', 0),
(14, 'Kids Gifts', 'kids-gifts', 'cat_kids.jpg', 'fa-gamepad', 'Fun games, school hampers, & interactive creative toys.', 0),
(15, 'Men Gifts', 'men-gifts', 'cat_men.jpg', 'fa-user-tie', 'Stylish leather wallets, watches, & grooming kits for him.', 0),
(16, 'Women Gifts', 'women-gifts', 'cat_women.jpg', 'fa-gem', 'Charming jewelry, vanity organizers, & luxury hampers for her.', 0),
(17, 'Luxury Gifts', 'luxury-gifts', 'cat_luxury.jpg', 'fa-crown', 'High-end wooden boxes, crystal trophies, & gold accents.', 1),
(18, 'Handmade Gifts', 'handmade-gifts', 'cat_handmade.jpg', 'fa-scissors', 'Artisanal resin coasters, explosion boxes & hand-painted items.', 1);

-- Insert Products
INSERT INTO `products` (`id`, `category_id`, `title`, `slug`, `sku`, `price`, `sale_price`, `stock_quantity`, `image`, `short_description`, `description`, `specifications`, `is_personalized`, `is_featured`, `is_bestseller`, `is_trending`, `rating`, `review_count`, `video_url`) VALUES
(1, 8, 'Personalized 3D Crystal LED Cube Light', 'personalized-3d-crystal-led-cube-light', 'ADW-P3D-001', 1999.00, 1499.00, 45, 'prod_crystal_cube.jpg', 'Laser photo engraved optical crystal cube with multi-color RGB rotating wood base.', 'Make your memories immortal with our high-precision sub-surface laser 3D photo engraving inside optical grade crystal glass. Comes with a premium warm LED wooden base that highlights every fine detail of your photo.', 'Material: K9 Crystal Glass\nDimensions: 8cm x 5cm x 5cm\nLight Base: USB Powered Solid Beech Wood\nIncludes: Gift Box & Cable', 1, 1, 1, 1, 4.9, 38, 'https://www.youtube.com/embed/dQw4w9WgXcQ'),
(2, 7, 'Customized Name & Date Infinity LED Lamp', 'customized-name-date-infinity-led-lamp', 'ADW-INF-002', 1299.00, 899.00, 60, 'prod_infinity_lamp.jpg', 'Warm glowing acrylic infinity light featuring engraved names and anniversary date.', 'A mesmerizing night lamp designed for couples. Features sleek laser-cut acrylic with low-power consumption warm LED lights creating an ambient romantic glow in any bedroom.', 'Material: 4mm Premium Acrylic Sheet\nBase: Solid Pinewood Warm LED Base\nPower: 12V DC Adapter\nSize: 9 inch Height', 1, 1, 1, 1, 4.8, 42, NULL),
(3, 6, 'Rotary Wooden Photo Cube Frame', 'rotary-wooden-photo-cube-frame', 'ADW-ROT-003', 1499.00, 1099.00, 30, 'prod_wooden_cube.jpg', 'Holds 6 customized photos with a smooth 360-degree rotating mechanical stand.', 'Showcase 6 of your favorite moments in one compact tabletop piece. Crafted from seasoned teak wood with magnetic photo clips for easy photo switching.', 'Material: Seasoned Teak Wood\nCapacity: 6 Photos (4x4 inches each)\nRotation: 360 Degree Smooth Ball Bearing\nFinish: Matte Polish', 1, 1, 0, 1, 4.7, 29, NULL),
(4, 1, 'Surprise Explosive Photo Box with Chocolates', 'surprise-explosive-photo-box-with-chocolates', 'ADW-EXP-004', 1799.00, 1299.00, 25, 'prod_explosion_box.jpg', 'Handcrafted 4-layer explosion box packed with 24 custom photos & Ferrero Rocher.', 'Open the ribbon and watch all four layers explode into a cascade of vibrant memories, sweet notes, and premium chocolates centered around a mini keepsake drawer.', 'Layers: 4 Nested Layers\nPhoto Capacity: 24 Custom Printed Photos\nIncludes: 6x Ferrero Rocher Chocolates\nBox Dimensions: 15cm x 15cm x 15cm', 1, 1, 1, 0, 5.0, 56, NULL),
(5, 9, 'Magic Color Changing Customized Photo Mug', 'magic-color-changing-customized-photo-mug', 'ADW-MUG-005', 699.00, 449.00, 100, 'prod_magic_mug.jpg', 'Black thermal mug that reveals your hidden custom photo when filled with hot liquid.', 'Watch your loved ones smile with magic! When empty or cold, the mug appears solid matte black. Fill it with hot tea, coffee, or milk to instantly reveal your personalized image.', 'Capacity: 350 ml\nMaterial: High Grade Ceramic\nMicrowave Safe: Yes\nDishwasher Safe: Hand Wash Recommended', 1, 0, 1, 1, 4.6, 67, NULL),
(6, 4, 'Executive Engraved Leather Journal & Pen Gift Box', 'executive-engraved-leather-journal-pen-gift-box', 'ADW-EXE-006', 2499.00, 1899.00, 40, 'prod_corporate_set.jpg', 'Luxurious gift set containing laser engraved journal, metal rollerball pen, & keychain.', 'Impress corporate clients, bosses, and colleagues with this refined gift set. Features a refillable vegan leather journal, temperature display flask, metallic card holder, and ballpoint pen.', 'Set Includes: Journal, Pen, Cardholder, 500ml Temp Flask\nMaterial: PU Leather & Stainless Steel\nPersonalization: Laser Monogram Engraving', 1, 1, 0, 0, 4.9, 18, NULL),
(7, 2, 'Gold Plated Couple Hands Casting Kit Keepsake', 'gold-plated-couple-hands-casting-kit-keepsake', 'ADW-CST-007', 2999.00, 2199.00, 20, 'prod_hands_cast.jpg', 'DIY 3D hand holding mold kit to capture lifetime skin detail and fingerprints.', 'Create an everlasting 3D sculpture of your hands held together. Non-toxic, skin-safe molding powder captures every fine detail, ring, and texture. Includes gold paint finish.', 'Safety: 100% Organic Non-toxic Alginate\nIncludes: Bucket, Clone Powder, Cast Powder, Gold Paint, Brush\nYield: 2 Adult Hands', 0, 1, 1, 1, 4.9, 51, NULL),
(8, 17, 'Royal Golden Metallic Peacock Wall Clock', 'royal-golden-metallic-peacock-wall-clock', 'ADW-CLK-008', 4999.00, 3799.00, 15, 'prod_peacock_clock.jpg', 'Handcrafted iron metallic peacock artwork with quiet sweep quartz clock movement.', 'Transform your living room wall into a palace with this magnificent golden peacock wall timepiece embedded with sparkly crystal accents and hand-painted metallic colors.', 'Material: Wrought Iron & Acrylic Crystals\nDimensions: 75cm x 65cm\nMovement: Silent Non-Ticking Quartz\nWarranty: 2 Years Machine Warranty', 0, 1, 0, 1, 4.8, 14, NULL),
(9, 12, '24K Gold Foil Divine Ganesha Idol Frame', '24k-gold-foil-divine-ganesha-idol-frame', 'ADW-GAN-009', 1599.00, 1199.00, 50, 'prod_gold_ganesha.jpg', 'Authentic 99.9% 24K gold leaf foil embossed Ganesha idol in a sleek acrylic frame.', 'Bring prosperity, luck, and spiritual peace into home temples or gift it on auspicious housewarming ceremonies, Diwali, and weddings.', 'Gold Purity: 24K Swiss Gold Foil Certificate Included\nFrame: Synthetic Teak Finish Acrylic Frame\nSize: 20cm x 15cm', 0, 0, 1, 0, 5.0, 33, NULL),
(10, 10, 'Giant 5-Foot Soft Cuddly Teddy Bear with Bow', 'giant-5-foot-soft-cuddly-teddy-bear-with-bow', 'ADW-TED-010', 3499.00, 2499.00, 18, 'prod_giant_teddy.jpg', 'Ultra-soft non-allergic plush giant brown teddy bear with satin bow tie.', 'The ultimate cozy cuddle buddy! Stuffed with 100% virgin polyester fiber that maintains fluffiness without sagging.', 'Height: 5 Feet (150cm)\nOuter Material: Non-allergic Soft Micro-Velvet\nCare: Surface Washable', 0, 0, 1, 1, 4.7, 49, NULL);

-- Insert Additional Product Gallery Images
INSERT INTO `product_images` (`product_id`, `image`) VALUES
(1, 'prod_crystal_cube_2.jpg'),
(1, 'prod_crystal_cube_3.jpg'),
(2, 'prod_infinity_lamp_2.jpg'),
(3, 'prod_wooden_cube_2.jpg'),
(4, 'prod_explosion_box_2.jpg');

-- Insert Sample Banners
INSERT INTO `banners` (`title`, `subtitle`, `image`, `link`, `button_text`, `position`, `status`) VALUES
('Personalized Gifts That Touch The Heart', 'Crafted with passion, delivered with love across India.', 'hero_slide_1.jpg', 'shop.php?category=customized-gifts', 'Explore Personalization', 'hero', 'active'),
('Grand Festival & Wedding Collection', 'Up to 50% OFF on handcrafted decor & luxury gift hampers.', 'hero_slide_2.jpg', 'shop.php?category=festival-gifts', 'Shop Festival Offers', 'hero', 'active'),
('Memories Carved in Glass & Wood', 'Discover glowing 3D LED lamps & rotating photo cubes.', 'hero_slide_3.jpg', 'shop.php?category=led-lamps', 'Discover Magic', 'hero', 'active');

-- Insert Sample Coupons
INSERT INTO `coupons` (`code`, `type`, `value`, `min_purchase`, `usage_limit`, `expiry_date`, `status`) VALUES
('WELCOME100', 'fixed', 100.00, 500.00, 500, '2027-12-31', 'active'),
('ATMIYA15', 'percentage', 15.00, 1000.00, 200, '2027-12-31', 'active'),
('FESTIVE20', 'percentage', 20.00, 2000.00, 100, '2027-12-31', 'active');

-- Insert Sample Reviews
INSERT INTO `reviews` (`product_id`, `user_id`, `user_name`, `rating`, `review_text`, `status`) VALUES
(1, 2, 'Priya Sharma', 5, 'The 3D crystal cube exceeded my expectations! The photo detail inside glass is insanely sharp and the wooden light base looks super aesthetic at night.', 'approved'),
(1, 2, 'Rohan Verma', 5, 'Fast delivery and very secure packing. My wife loved the surprise anniversary gift.', 'approved'),
(2, 2, 'Aakash Patel', 5, 'Beautiful infinity lamp! The warm glow creates such a peaceful vibe in our bedroom.', 'approved'),
(4, 2, 'Neha Gupta', 5, 'The explosion box was packed with so many memories and yummy chocolates! Loved every detail.', 'approved');

-- Insert Sample Blog Posts
INSERT INTO `blogs` (`title`, `slug`, `image`, `category`, `content`, `author`) VALUES
('10 Unique Personalized Gift Ideas to Wow Your Loved Ones', '10-unique-personalized-gift-ideas-to-wow-your-loved-ones', 'blog_1.jpg', 'Gift Ideas', 'Finding the perfect gift can be tricky, but personalized gifts always create a lasting emotional connection. From laser-engraved 3D crystal cubes to rotating wooden photo cubes, explore our curated list of 10 unforgettable customized presents.', 'Atmiya Editorial'),
('How to Choose the Perfect Corporate Gift for Clients & Employees', 'how-to-choose-the-perfect-corporate-gift', 'blog_2.jpg', 'Corporate Guides', 'Corporate gifting is an art that reflects your brand value and builds long-term professional relationships. Learn the secret to selecting useful, high-end executive sets, personalized journals, and eco-friendly desk organizers.', 'Atmiya Team'),
('Diwali & Festival Decoration Guide: Illuminating Memories', 'diwali-and-festival-decoration-guide', 'blog_3.jpg', 'Festive Special', 'Festivals are all about warmth, joy, and togetherness. Discover creative ways to decorate your living room with LED acrylic lamps, brass idols, and artisanal handmade lamps this festive season.', 'Design Studio');

-- Insert Default Settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_title', 'Atmiya Design World'),
('tagline', 'Designing Smiles, Delivering Memories.'),
('contact_email', 'support@atmiyadesign.com'),
('contact_phone', '+91 98765 43210'),
('whatsapp_number', '919876543210'),
('contact_address', '104, Atmiya Creative Hub, Opposite Iscon Mega Mall, SG Highway, Ahmedabad, Gujarat - 380015'),
('currency', '₹'),
('razorpay_key_id', 'rzp_test_1234567890ADW'),
('razorpay_key_secret', 'secret_1234567890ADW'),
('smtp_host', 'smtp.gmail.com'),
('smtp_port', '587'),
('smtp_user', 'notifications@atmiyadesign.com'),
('smtp_pass', 'demo_app_password'),
('facebook_url', 'https://facebook.com/atmiyadesignworld'),
('instagram_url', 'https://instagram.com/atmiyadesignworld'),
('youtube_url', 'https://youtube.com/atmiyadesignworld');
