<?php
// =====================================================
// FIX MISSING SITE_IMAGES TABLE
// Run this file: http://localhost/aipatech-website/fix_missing_table.php
// =====================================================

$host = 'localhost';
$user = 'root';
$pass = '';
$database = 'aipatech_db';

// Create connection
$conn = mysqli_connect($host, $user, $pass, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<h2>Fixing Missing Site Images Table</h2>";

// Check if site_images table exists
$check = mysqli_query($conn, "SHOW TABLES LIKE 'site_images'");
if (mysqli_num_rows($check) == 0) {
    echo "<p>❌ site_images table not found. Creating now...</p>";
    
    // Create the table
    $sql = "CREATE TABLE site_images (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        image_key VARCHAR(100) NOT NULL UNIQUE,
        image_path VARCHAR(500) NOT NULL,
        image_alt VARCHAR(200) DEFAULT NULL,
        section VARCHAR(100) NOT NULL,
        display_order INT(11) DEFAULT 0,
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_section (section),
        INDEX idx_image_key (image_key)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color: green;'>✓ site_images table created successfully!</p>";
    } else {
        die("<p style='color: red;'>Error: " . mysqli_error($conn) . "</p>");
    }
} else {
    echo "<p style='color: blue;'>✓ site_images table already exists</p>";
}

// Insert default images if missing
echo "<p>Checking default images...</p>";

$default_images = [
    ['hero_main', 'assets/images/placeholder-hero.jpg', 'Nigerian Oil Rig', 'hero', 1],
    ['hero_engineer', 'assets/images/placeholder-engineer.jpg', 'Nigerian Engineer Portrait', 'hero', 2],
    ['mission_image', 'assets/images/placeholder-mission.jpg', 'Our Mission', 'about', 1],
    ['vision_image', 'assets/images/placeholder-vision.jpg', 'Our Vision', 'about', 2],
    ['service_1', 'assets/images/placeholder-service1.jpg', 'Equipment Design', 'services', 1],
    ['service_2', 'assets/images/placeholder-service2.jpg', 'Integrity Management', 'services', 2],
    ['service_3', 'assets/images/placeholder-service3.jpg', 'Waste Management', 'services', 3],
    ['service_4', 'assets/images/placeholder-service4.jpg', 'Consultancy Services', 'services', 4],
    ['service_5', 'assets/images/placeholder-service5.jpg', 'OCTG Tools', 'services', 5],
    ['service_6', 'assets/images/placeholder-service6.jpg', 'Equipment Rental', 'services', 6],
    ['project_1', 'assets/images/placeholder-project1.jpg', 'Shell Project', 'projects', 1],
    ['project_2', 'assets/images/placeholder-project2.jpg', 'ExxonMobil Project', 'projects', 2],
    ['project_3', 'assets/images/placeholder-project3.jpg', 'Chevron Project', 'projects', 3],
    ['project_4', 'assets/images/placeholder-project4.jpg', 'NNPC Project', 'projects', 4],
    ['client_1', 'assets/images/placeholder-client1.jpg', 'Shell Logo', 'clients', 1],
    ['client_2', 'assets/images/placeholder-client2.jpg', 'ExxonMobil Logo', 'clients', 2],
    ['client_3', 'assets/images/placeholder-client3.jpg', 'Chevron Logo', 'clients', 3],
    ['client_4', 'assets/images/placeholder-client4.jpg', 'NNPC Logo', 'clients', 4],
    ['client_5', 'assets/images/placeholder-client5.jpg', 'TotalEnergies Logo', 'clients', 5],
    ['client_6', 'assets/images/placeholder-client6.jpg', 'NLNG Logo', 'clients', 6]
];

$inserted = 0;
foreach ($default_images as $img) {
    $check = mysqli_query($conn, "SELECT id FROM site_images WHERE image_key = '{$img[0]}'");
    if (mysqli_num_rows($check) == 0) {
        $sql = "INSERT INTO site_images (image_key, image_path, image_alt, section, display_order) VALUES 
                ('{$img[0]}', '{$img[1]}', '{$img[2]}', '{$img[3]}', {$img[4]})";
        if (mysqli_query($conn, $sql)) {
            $inserted++;
        }
    }
}

echo "<p style='color: green;'>✓ Inserted $inserted new image records</p>";

// Create images folder
$images_dir = __DIR__ . '/assets/images/';
if (!file_exists($images_dir)) {
    mkdir($images_dir, 0777, true);
    echo "<p>✓ Created assets/images folder</p>";
}

// Create placeholder images
echo "<p>Creating placeholder images...</p>";

function createSimpleImage($filename, $text) {
    global $images_dir;
    
    // Skip if file already exists
    if (file_exists($images_dir . $filename)) {
        return false;
    }
    
    $width = 800;
    $height = 600;
    $image = imagecreatetruecolor($width, $height);
    
    // Colors
    $bg = imagecolorallocate($image, 240, 248, 255);
    $border = imagecolorallocate($image, 30, 58, 138);
    $textColor = imagecolorallocate($image, 30, 58, 138);
    
    imagefill($image, 0, 0, $bg);
    imagerectangle($image, 5, 5, $width - 5, $height - 5, $border);
    
    // Add text
    $textX = ($width / 2) - (strlen($text) * 4);
    $textY = ($height / 2) - 10;
    imagestring($image, 5, $textX, $textY, $text, $textColor);
    imagestring($image, 4, ($width/2) - 50, ($height/2) + 10, 'Upload your image via Admin Panel', $textColor);
    
    imagejpeg($image, $images_dir . $filename, 80);
    imagedestroy($image);
    return true;
}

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

$created = 0;
foreach ($placeholders as $filename => $text) {
    if (createSimpleImage($filename, $text)) {
        $created++;
    }
}

echo "<p style='color: green;'>✓ Created $created new placeholder images</p>";

// Verify everything
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM site_images");
$row = mysqli_fetch_assoc($result);

echo "<hr>";
echo "<h3 style='color: green;'>✅ Setup Complete!</h3>";
echo "<ul>";
echo "<li>site_images table: " . $row['total'] . " records</li>";
echo "<li>Images folder: " . (file_exists($images_dir) ? "Created" : "Already exists") . "</li>";
echo "<li>Placeholder images: " . count($placeholders) . " total</li>";
echo "</ul>";
echo "<p><strong>Next steps:</strong></p>";
echo "<ol>";
echo "<li><a href='admin/image_manager.php'>Go to Image Manager</a> to upload your images</li>";
echo "<li><a href='index.php'>View Homepage</a> to see your site</li>";
echo "<li><a href='admin/dashboard.php'>Go to Admin Dashboard</a></li>";
echo "</ol>";
echo "<p style='color: red;'><strong>Important:</strong> Delete this file (fix_missing_table.php) after running!</p>";

mysqli_close($conn);
?>