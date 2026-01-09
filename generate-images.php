#!/usr/bin/env php
<?php

// Generate sample product images
// Run: php generate-images.php

$outputDir = __DIR__ . '/storage/app/public/products';

// Create directory if not exists
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
}

// Product images configuration
$products = [
    [
        'name' => 'laptop.jpg',
        'title' => 'LAPTOP',
        'color' => [100, 150, 200],
        'accent' => [50, 100, 150]
    ],
    [
        'name' => 'gado-gado.jpg',
        'title' => 'GADO-GADO',
        'color' => [220, 150, 50],
        'accent' => [200, 120, 20]
    ],
    [
        'name' => 'jacket.jpg',
        'title' => 'JAKET',
        'color' => [120, 80, 60],
        'accent' => [80, 40, 20]
    ],
    [
        'name' => 'novel.jpg',
        'title' => 'BUKU',
        'color' => [150, 100, 200],
        'accent' => [100, 50, 150]
    ],
    [
        'name' => 'shoes.jpg',
        'title' => 'SEPATU',
        'color' => [200, 50, 50],
        'accent' => [150, 20, 20]
    ],
    [
        'name' => 'smartphone.jpg',
        'title' => 'SMARTPHONE',
        'color' => [50, 50, 50],
        'accent' => [100, 200, 100]
    ],
    [
        'name' => 'bag.jpg',
        'title' => 'TAS',
        'color' => [200, 180, 150],
        'accent' => [150, 120, 80]
    ],
    [
        'name' => 'coffee.jpg',
        'title' => 'KOPI',
        'color' => [139, 69, 19],
        'accent' => [101, 40, 10]
    ],
];

echo "Generating sample product images...\n\n";

foreach ($products as $product) {
    // Create image 400x300px
    $img = imagecreatetruecolor(400, 300);
    
    // Allocate colors
    $bgColor = imagecolorallocate($img, $product['color'][0], $product['color'][1], $product['color'][2]);
    $accentColor = imagecolorallocate($img, $product['accent'][0], $product['accent'][1], $product['accent'][2]);
    $textColor = imagecolorallocate($img, 255, 255, 255);
    
    // Fill background
    imagefill($img, 0, 0, $bgColor);
    
    // Draw accent rectangle
    imagefilledrectangle($img, 0, 0, 400, 100, $accentColor);
    
    // Add text using built-in font
    $text = $product['title'];
    $fontSize = 5;
    $textWidth = imagefontwidth($fontSize) * strlen($text);
    $x = (400 - $textWidth) / 2;
    $y = (150 - imagefontheight($fontSize)) / 2;
    
    imagestring($img, $fontSize, $x, $y, $text, $textColor);
    
    // Save image
    $filepath = $outputDir . '/' . $product['name'];
    imagejpeg($img, $filepath, 85);
    imagedestroy($img);
    
    echo "✓ Created: {$product['name']}\n";
}

echo "\n✓ All images generated successfully!\n";
