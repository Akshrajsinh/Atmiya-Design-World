# 🎁 Atmiya Design World — Premium Gift Shop E-Commerce Website

> **Tagline:** "Designing Smiles, Delivering Memories."

**Atmiya Design World** is a modern, luxury, fully dynamic, animated, responsive, and production-ready e-commerce web application designed for a premium gift boutique. Customers can browse, search, customize, and purchase personalized gifts online with a smooth, high-end shopping experience similar to Apple, Etsy, and Nykaa.

---

## 🌟 Key Features

### 🛍️ Customer Experience
- **Glassmorphism Header**: Sticky blurred navigation bar, top announcement bar with marquee offers, mega dropdown with 18+ categories, search modal, cart drawer & wishlist counter badges.
- **Dynamic Homepage**: Hero Swiper carousel with GSAP animated captions, featured categories grid, bestseller product carousels, gift personalization highlight section, customer reviews slider, and animated metric counters.
- **Live AJAX Search**: Instant autocomplete search modal providing keyword suggestions, product thumbnails, and live prices without page reload.
- **Catalog & Live Filtering (`shop.php`)**: Filter by Category, Price Range slider, Customer Ratings, Sorting (Price Low-to-High, High-to-Low, Top Rated, Newest), and Pagination.
- **Product Details (`product.php`)**: Multi-image thumbnail gallery, video preview modal tab, custom text engraving box for personalized gifts, stock indicators, social sharing, and customer review form.
- **AJAX Shopping Cart (`cart.php`)**: Real-time quantity adjustments, free shipping threshold calculation, 18% GST tax calculation, coupon discount application.
- **Multi-Step Checkout (`checkout.php`)**: Shipping address collection + Razorpay Standard Payment Gateway popup integration + Cash on Delivery (COD) fallback option.
- **Order Tracking & Tax Invoice (`orders.php`, `invoice.php`)**: Track order lifecycle timeline + printable HTML/PDF tax invoice generator with GST details.
- **Customer Account Portal (`profile.php`, `wishlist.php`)**: Account profile management, shipping address book, order history, and saved wishlist items.

### 🛡️ Admin Management Panel (`admin/`)
- **Dashboard Overview (`admin/dashboard.php`)**: Real-time KPI metric cards (Today's Orders, Gross Revenue, Active Customers, Low Stock Alerts) + Chart.js monthly sales graph + Recent Orders table.
- **Products Catalog CRUD (`admin/products.php`, `admin/product-add.php`, `admin/product-edit.php`)**: Full product management with image gallery upload, stock management, SKU codes, custom flags (Personalized, Featured, Bestseller, Trending).
- **Category Management (`admin/categories.php`)**: Category CRUD with custom FontAwesome icons & thumbnails.
- **Banners & Sliders (`admin/banners.php`)**: Manage homepage hero carousel slides and offer banners.
- **Order Lifecyle Processing (`admin/orders.php`, `admin/order-details.php`)**: Process order statuses (`Pending` ➔ `Confirmed` ➔ `Packed` ➔ `Shipped` ➔ `Delivered` ➔ `Cancelled`) and print tax invoices.
- **Coupons & Review Moderation (`admin/coupons.php`, `admin/reviews.php`)**: Create flat & percentage discount codes with min purchase limits + moderate customer reviews.
- **Sales Reports & Site Settings (`admin/reports.php`, `admin/settings.php`)**: Export sales CSV reports, configure store info, SMTP credentials, and Razorpay API keys.

---

## 🛠️ Technology Stack

| Layer | Technology |
|---|---|
| **Core Backend** | PHP 8+, PDO Database Singleton, Session Auth, CSRF Protection |
| **Database** | MySQL (13 Relational Tables with Foreign Keys & Indexes) |
| **Frontend Framework** | Bootstrap 5, Custom CSS3 Variables & Glassmorphism |
| **Interactivity & AJAX** | Javascript (ES6), Fetch API, jQuery |
| **Animations** | GSAP (GreenSock), AOS (Animate On Scroll), Swiper.js |
| **Payment Gateway** | Razorpay Standard Checkout API Integration |
| **Email System** | PHPMailer / SMTP Email Helper with HTML Templates |
| **Icons & Fonts** | Font Awesome 6 Pro, Google Fonts (Montserrat & Poppins) |

---

## 📁 Directory & Folder Structure

```
c:\xampp\htdocs\Atmiya_design\
├── admin/                     # Admin panel dashboard & modules
│   ├── assets/                # Admin specific stylesheets
│   ├── includes/              # Admin header & footer wrappers
│   ├── index.php              # Admin login page
│   ├── dashboard.php          # Admin metrics, charts & recent orders
│   ├── products.php           # Product listing & CRUD management
│   ├── product-add.php        # Create product with gallery upload
│   ├── product-edit.php       # Edit product details & stock
│   ├── categories.php         # Category CRUD
│   ├── banners.php            # Promotional hero sliders manager
│   ├── orders.php             # Order lifecycle manager
│   ├── order-details.php      # Order breakdown & status updater
│   ├── customers.php          # Customer list & block/unblock
│   ├── coupons.php            # Discount coupon creator
│   ├── reviews.php            # Review moderation
│   ├── reports.php            # Sales CSV report export
│   └── settings.php           # Store, SMTP & Razorpay settings
│
├── includes/                  # Core PHP backend libraries
│   ├── config.php             # System constants, DB credentials & settings
│   ├── database.php           # PDO Database singleton connection
│   ├── functions.php          # Helper functions (sanitize, currency, slug, CSRF)
│   ├── auth.php               # User authentication & session helper
│   ├── header.php             # Global sticky header, navbar & search modal
│   ├── footer.php             # Global animated footer & newsletter form
│   └── mail.php               # SMTP email sender & HTML templates
│
├── assets/                    # Styling & interactive scripts
│   ├── css/
│   │   ├── style.css          # Primary luxury stylesheet (Glassmorphism & Gradients)
│   │   └── admin.css          # Admin panel layout stylesheet
│   ├── js/
│   │   └── main.js            # GSAP, AOS, Swiper, AJAX cart & live search
│   └── images/                # Site assets & logos
│
├── uploads/                   # Media uploads storage
│   ├── products/              # Product featured & gallery images
│   ├── categories/            # Category thumbnails
│   ├── banners/               # Slider banners
│   └── blog/                  # Blog post images
│
├── payment/                   # Razorpay API integration
│   └── razorpay/
│       ├── pay.php            # Razorpay modal checkout trigger
│       └── verify.php         # Signature verification & order paid update
│
├── sql/
│   └── atmiya_design_world.sql # Complete database schema & seed data
│
├── index.php                  # Homepage
├── shop.php                   # Product catalog with live AJAX filters
├── product.php                # Product detail page with customization input
├── cart.php                   # Shopping cart page
├── checkout.php               # Multi-step checkout page
├── wishlist.php               # Customer saved wishlist
├── login.php                  # User authentication login
├── register.php               # Customer registration
├── profile.php                # Account dashboard
├── orders.php                 # Order tracking timeline
├── invoice.php                # Printable Tax Invoice template
├── about.php                  # Brand story & vision
├── contact.php                # Contact form & Google Maps
├── blog.php                   # Creative gift guides
├── faq.php                    # FAQ Accordion
├── privacy-policy.php         # Privacy policy
├── terms.php                  # Terms & conditions
├── shipping-policy.php        # Shipping policy
├── refund-policy.php          # Refund policy
└── .htaccess                  # Clean URLs & security headers
```

---

## ⚡ Setup & Installation Guide

### Prerequisites
- **XAMPP / WAMP / LAMP** server with **PHP 8.0+** and **MySQL 5.7+ / MariaDB**.
- Apache module `mod_rewrite` enabled.

### Step 1: Clone or Copy Project Files
Place the project folder in your web root directory (e.g. `c:\xampp\htdocs\Atmiya_design`).

### Step 2: Database Setup
1. Open **phpMyAdmin** (`http://localhost/phpmyadmin/`).
2. Create a new database named `atmiya_design_world`.
3. Import the SQL file: `c:\xampp\htdocs\Atmiya_design\sql\atmiya_design_world.sql`.

> *Note: The system includes an automatic database builder in `includes/database.php` that will create the database and tables if not already present upon first page load.*

### Step 3: Access Application
- **Customer Storefront**: `http://localhost/Atmiya_design/`
- **Admin Control Panel**: `http://localhost/Atmiya_design/admin/`

---

## 🔑 Default Login Credentials

| User Role | Login URL | Email / Username | Password |
|---|---|---|---|
| **Administrator** | `http://localhost/Atmiya_design/admin/` | `admin@atmiyadesign.com` (or `admin`) | `admin123` |
| **Demo Customer** | `http://localhost/Atmiya_design/login.php` | `demo@atmiyadesign.com` | `admin123` |

---

## 🔒 Security Best Practices Implemented

- **Prepared Statements**: All database operations use PDO prepared statements to prevent SQL injection.
- **Password Hashing**: Passwords stored using `PASSWORD_BCRYPT`.
- **XSS Protection**: Inputs escaped using `htmlspecialchars()` and UTF-8 sanitization.
- **CSRF Tokens**: Form submissions validated against unique session tokens.
- **File Upload Validation**: Image uploads restricted to allowed MIME types and renamed with unique GUIDs.

---

## 📄 License & Credits

Designed and developed for **Atmiya Design World**. All rights reserved.
