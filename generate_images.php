<?php
// Image Generator Script for Atmiya Design World Sample Uploads

$dirs = [
    __DIR__ . '/uploads/products/',
    __DIR__ . '/uploads/categories/',
    __DIR__ . '/uploads/banners/',
    __DIR__ . '/uploads/blog/'
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

function createSampleSvg($filePath, $text, $bgColor, $textColor = '#ffffff', $width = 600, $height = 600) {
    $svg = '<?xml version="1.0" encoding="UTF-8"?>
    <svg width="' . $width . '" height="' . $height . '" viewBox="0 0 ' . $width . ' ' . $height . '" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" style="stop-color:' . $bgColor . ';stop-opacity:1" />
                <stop offset="100%" style="stop-color:#111827;stop-opacity:0.9" />
            </linearGradient>
        </defs>
        <rect width="100%" height="100%" fill="url(#grad)"/>
        <circle cx="' . ($width/2) . '" cy="' . ($height/2 - 20) . '" r="70" fill="rgba(255,255,255,0.1)"/>
        <text x="50%" y="48%" font-family="Montserrat, Arial, sans-serif" font-size="28" font-weight="bold" fill="' . $textColor . '" text-anchor="middle" dominant-baseline="middle">' . htmlspecialchars($text) . '</text>
        <text x="50%" y="58%" font-family="Poppins, Arial, sans-serif" font-size="14" fill="#FFD166" text-anchor="middle" dominant-baseline="middle">Atmiya Design World</text>
    </svg>';

    file_put_contents($filePath, $svg);
}

// Products
$products = [
    'prod_crystal_cube.jpg' => ['3D Crystal Cube', '#E63946'],
    'prod_crystal_cube_2.jpg' => ['Crystal Base View', '#457B9D'],
    'prod_crystal_cube_3.jpg' => ['Crystal Box Set', '#1D3557'],
    'prod_infinity_lamp.jpg' => ['Infinity LED Lamp', '#457B9D'],
    'prod_infinity_lamp_2.jpg' => ['Infinity Lamp Glow', '#E63946'],
    'prod_wooden_cube.jpg' => ['Rotary Wooden Frame', '#D62839'],
    'prod_wooden_cube_2.jpg' => ['Rotary Wood Detail', '#457B9D'],
    'prod_explosion_box.jpg' => ['Explosion Photo Box', '#E63946'],
    'prod_explosion_box_2.jpg' => ['Explosion Layers', '#FFD166'],
    'prod_magic_mug.jpg' => ['Magic Color Mug', '#111827'],
    'prod_corporate_set.jpg' => ['Executive Gift Set', '#1D3557'],
    'prod_hands_cast.jpg' => ['Gold Hand Cast Kit', '#FFD166'],
    'prod_peacock_clock.jpg' => ['Royal Peacock Clock', '#457B9D'],
    'prod_gold_ganesha.jpg' => ['24K Gold Ganesha', '#FFD166'],
    'prod_giant_teddy.jpg' => ['5FT Soft Teddy Bear', '#E63946'],
    'default_product.jpg' => ['Premium Gift Item', '#457B9D']
];

foreach ($products as $file => $data) {
    createSampleSvg(__DIR__ . '/uploads/products/' . $file, $data[0], $data[1]);
}

// Categories
$categories = [
    'cat_birthday.jpg' => ['Birthday Gifts', '#E63946'],
    'cat_anniversary.jpg' => ['Anniversary Gifts', '#D62839'],
    'cat_wedding.jpg' => ['Wedding Gifts', '#457B9D'],
    'cat_corporate.jpg' => ['Corporate Gifts', '#1D3557'],
    'cat_festival.jpg' => ['Festival Gifts', '#FFD166'],
    'cat_photoframes.jpg' => ['Photo Frames', '#457B9D'],
    'cat_ledlamps.jpg' => ['LED Lamps', '#E63946'],
    'cat_customized.jpg' => ['Customized Gifts', '#E63946'],
    'cat_mugs.jpg' => ['Mugs & Cups', '#111827'],
    'cat_softtoys.jpg' => ['Soft Toys', '#E63946'],
    'cat_homedecor.jpg' => ['Home Decor', '#457B9D'],
    'cat_religious.jpg' => ['Religious Gifts', '#FFD166'],
    'cat_keychains.jpg' => ['Keychains', '#1D3557'],
    'cat_kids.jpg' => ['Kids Gifts', '#457B9D'],
    'cat_men.jpg' => ['Men Gifts', '#111827'],
    'cat_women.jpg' => ['Women Gifts', '#E63946'],
    'cat_luxury.jpg' => ['Luxury Gifts', '#FFD166'],
    'cat_handmade.jpg' => ['Handmade Gifts', '#D62839'],
    'default_cat.jpg' => ['Category', '#457B9D']
];

foreach ($categories as $file => $data) {
    createSampleSvg(__DIR__ . '/uploads/categories/' . $file, $data[0], $data[1]);
}

// Banners
$banners = [
    'hero_slide_1.jpg' => ['Personalized Gift Boutique', '#E63946'],
    'hero_slide_2.jpg' => ['Festival & Wedding Special', '#457B9D'],
    'hero_slide_3.jpg' => ['Memories Carved in Glass', '#1D3557']
];

foreach ($banners as $file => $data) {
    createSampleSvg(__DIR__ . '/uploads/banners/' . $file, $data[0], $data[1], '#ffffff', 1200, 600);
}

// Blog
$blogs = [
    'blog_1.jpg' => ['10 Personalized Gift Ideas', '#E63946'],
    'blog_2.jpg' => ['Corporate Gifting Guide', '#1D3557'],
    'blog_3.jpg' => ['Festival Lighting & Decor', '#FFD166'],
    'default_blog.jpg' => ['Gift Guide Article', '#457B9D']
];

foreach ($blogs as $file => $data) {
    createSampleSvg(__DIR__ . '/uploads/blog/' . $file, $data[0], $data[1], '#ffffff', 800, 500);
}

echo "Images generated successfully!";
