<?php
// Run this file once to create placeholder images
// Access: http://localhost/aipatech-website/create_placeholders.php

$dir = __DIR__ . '/assets/images/';

// Create directory if not exists
if (!file_exists($dir)) {
    mkdir($dir, 0777, true);
    echo "✓ Created assets/images folder<br>";
}

// Function to create a simple image using GD
function createPlaceholderImage($filename, $text, $width = 800, $height = 600) {
    global $dir;
    
    // Create image
    $image = imagecreatetruecolor($width, $height);
    
    // Colors
    $bgColor = imagecolorallocate($image, 240, 248, 255);
    $borderColor = imagecolorallocate($image, 30, 58, 138);
    $textColor = imagecolorallocate($image, 30, 58, 138);
    
    // Fill background
    imagefill($image, 0, 0, $bgColor);
    
    // Draw border
    imagerectangle($image, 5, 5, $width - 5, $height - 5, $borderColor);
    
    // Add text (using built-in font since we don't have TTF)
    imagestring($image, 5, ($width/2) - (strlen($text)*3), $height/2 - 10, $text, $textColor);
    imagestring($image, 4, ($width/2) - 30, $height/2 + 10, 'Replace with your image', $textColor);
    
    // Save image
    imagejpeg($image, $dir . $filename, 80);
    imagedestroy($image);
    
    return "✓ Created: $filename<br>";
}

// Create all placeholder images
$placeholders = [
    'placeholder-hero.jpg' => 'Hero Image',
    'placeholder-engineer.jpg' => 'Engineer Portrait',
    'placeholder-mission.jpg' => 'Mission Image',
    'placeholder-vision.jpg' => 'Vision Image',
    'placeholder-service1.jpg' => 'Service 1',
    'placeholder-service2.jpg' => 'Service 2',
    'placeholder-service3.jpg' => 'Service 3',
    'placeholder-service4.jpg' => 'Service 4',
    'placeholder-service5.jpg' => 'Service 5',
    'placeholder-service6.jpg' => 'Service 6',
    'placeholder-project1.jpg' => 'Project 1',
    'placeholder-project2.jpg' => 'Project 2',
    'placeholder-project3.jpg' => 'Project 3',
    'placeholder-project4.jpg' => 'Project 4',
    'placeholder-client1.jpg' => 'Client Logo 1',
    'placeholder-client2.jpg' => 'Client Logo 2',
    'placeholder-client3.jpg' => 'Client Logo 3',
    'placeholder-client4.jpg' => 'Client Logo 4',
    'placeholder-client5.jpg' => 'Client Logo 5',
    'placeholder-client6.jpg' => 'Client Logo 6'
];

echo "<h2>Creating Placeholder Images</h2>";

foreach ($placeholders as $filename => $text) {
    createPlaceholderImage($filename, $text);
}

echo "<hr>";
echo "<h3 style='color: green;'>✓ All placeholder images created successfully!</h3>";
echo "<p>Total images created: " . count($placeholders) . "</p>";
echo "<p>Location: <strong>C:/xampp/htdocs/aipatech-website/assets/images/</strong></p>";
echo "<p><a href='index.php'>Go to Homepage</a> | <a href='admin/dashboard.php'>Go to Admin Dashboard</a></p>";
echo "<p style='color: red;'><strong>Important:</strong> Delete this file (create_placeholders.php) after running!</p>";
?>