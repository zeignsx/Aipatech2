<?php
// =====================================================
// COMPLETE FIX - Create all missing tables
// Run this file: http://localhost/aipatech-website/complete_fix.php
// =====================================================

$host = 'localhost';
$user = 'root';
$pass = '';
$database = 'aipatech_db';

// Create connection
$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<h2>🔧 AIPATECH Database Fix</h2>";

// Create database if not exists
if (!mysqli_select_db($conn, $database)) {
    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $database");
    echo "<p>✓ Database '$database' created</p>";
}

mysqli_select_db($conn, $database);

// Disable foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

// =====================================================
// CREATE USERS TABLE
// =====================================================
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    company VARCHAR(100) DEFAULT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL DEFAULT NULL,
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p style='color: green;'>✓ Users table created</p>";
} else {
    echo "<p style='color: red;'>Error: " . mysqli_error($conn) . "</p>";
}

// =====================================================
// CREATE PROJECTS TABLE
// =====================================================
$sql = "CREATE TABLE IF NOT EXISTS projects (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    client VARCHAR(100) NOT NULL,
    project_name VARCHAR(200) NOT NULL,
    description TEXT,
    location VARCHAR(100),
    status ENUM('Completed', 'Ongoing', 'Planning') DEFAULT 'Planning',
    date_completed DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_client (client),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p style='color: green;'>✓ Projects table created</p>";
} else {
    echo "<p style='color: red;'>Error: " . mysqli_error($conn) . "</p>";
}

// =====================================================
// CREATE SERVICES TABLE
// =====================================================
$sql = "CREATE TABLE IF NOT EXISTS services (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(200) NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-cogs',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_service_name (service_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p style='color: green;'>✓ Services table created</p>";
} else {
    echo "<p style='color: red;'>Error: " . mysqli_error($conn) . "</p>";
}

// =====================================================
// CREATE CONTACT MESSAGES TABLE
// =====================================================
$sql = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    subject VARCHAR(200) DEFAULT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p style='color: green;'>✓ Contact messages table created</p>";
} else {
    echo "<p style='color: red;'>Error: " . mysqli_error($conn) . "</p>";
}

// =====================================================
// CREATE SITE IMAGES TABLE
// =====================================================
$sql = "CREATE TABLE IF NOT EXISTS site_images (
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
    echo "<p style='color: green;'>✓ Site images table created</p>";
} else {
    echo "<p style='color: red;'>Error: " . mysqli_error($conn) . "</p>";
}

// =====================================================
// INSERT ADMIN USER (if not exists)
// =====================================================
$admin_password = password_hash('Admin@123', PASSWORD_DEFAULT);
$check = mysqli_query($conn, "SELECT id FROM users WHERE email = 'admin@aipatech.com'");
if (mysqli_num_rows($check) == 0) {
    $sql = "INSERT INTO users (fullname, email, password, role, status) VALUES 
            ('Administrator', 'admin@aipatech.com', '$admin_password', 'admin', 'active')";
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color: green;'>✓ Admin user created (admin@aipatech.com / Admin@123)</p>";
    } else {
        echo "<p style='color: red;'>Error creating admin: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: blue;'>✓ Admin user already exists</p>";
}

// =====================================================
// INSERT DEMO USER
// =====================================================
$demo_password = password_hash('Demo@123', PASSWORD_DEFAULT);
$check = mysqli_query($conn, "SELECT id FROM users WHERE email = 'demo@aipatech.com'");
if (mysqli_num_rows($check) == 0) {
    $sql = "INSERT INTO users (fullname, email, password, role, status) VALUES 
            ('Demo User', 'demo@aipatech.com', '$demo_password', 'user', 'active')";
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color: green;'>✓ Demo user created (demo@aipatech.com / Demo@123)</p>";
    } else {
        echo "<p style='color: red;'>Error creating demo user: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: blue;'>✓ Demo user already exists</p>";
}

// =====================================================
// INSERT SAMPLE PROJECTS
// =====================================================
$check = mysqli_query($conn, "SELECT id FROM projects LIMIT 1");
if (mysqli_num_rows($check) == 0) {
    $projects = [
        "INSERT INTO projects (client, project_name, description, location, status, date_completed) VALUES 
        ('Shell Nigeria', 'Bonga Platform Waste Management', 'Waste Evacuation & Cleaning Operations', 'Offshore Nigeria', 'Completed', '2023-12-15')",
        "INSERT INTO projects (client, project_name, description, location, status, date_completed) VALUES 
        ('ExxonMobil Nigeria', 'Corrosion Control Program', 'Comprehensive coating services', 'Akwa Ibom', 'Completed', '2023-11-30')",
        "INSERT INTO projects (client, project_name, description, location, status) VALUES 
        ('Chevron Nigeria', 'Tank Farm Cleaning', 'Tank Cleaning & Waste Management', 'Escravos', 'Ongoing')",
        "INSERT INTO projects (client, project_name, description, location, status) VALUES 
        ('NNPC', 'Refinery Maintenance', 'Pipe Insulation & Integrity Monitoring', 'Kaduna', 'Ongoing')"
    ];
    foreach ($projects as $sql) {
        mysqli_query($conn, $sql);
    }
    echo "<p style='color: green;'>✓ Sample projects added</p>";
} else {
    echo "<p style='color: blue;'>✓ Projects already exist</p>";
}

// =====================================================
// INSERT SAMPLE SERVICES
// =====================================================
$check = mysqli_query($conn, "SELECT id FROM services LIMIT 1");
if (mysqli_num_rows($check) == 0) {
    $services = [
        "INSERT INTO services (service_name, icon, description) VALUES 
        ('Oil & Gas Equipment Design & Manufacturing', 'fa-industry', 'State-of-the-art manufacturing solutions')",
        "INSERT INTO services (service_name, icon, description) VALUES 
        ('Asset Integrity Management', 'fa-chart-line', 'Comprehensive maintenance and corrosion control')",
        "INSERT INTO services (service_name, icon, description) VALUES 
        ('Waste Management & Disposal', 'fa-recycle', 'Environmental waste management solutions')",
        "INSERT INTO services (service_name, icon, description) VALUES 
        ('Consultancy Services', 'fa-chalkboard-user', 'Expert training and manpower supply')",
        "INSERT INTO services (service_name, icon, description) VALUES 
        ('OCTG Oil Tools Sales & Rental', 'fa-oil-can', 'High-quality OCTG oil tools')",
        "INSERT INTO services (service_name, icon, description) VALUES 
        ('Heavy Duty Equipment Supply & Rental', 'fa-truck-ramp-box', 'Heavy-duty equipment supply')"
    ];
    foreach ($services as $sql) {
        mysqli_query($conn, $sql);
    }
    echo "<p style='color: green;'>✓ Sample services added</p>";
} else {
    echo "<p style='color: blue;'>✓ Services already exist</p>";
}

// =====================================================
// INSERT SITE IMAGES
// =====================================================
$default_images = [
    ['hero_main', 'assets/images/placeholder-hero.jpg', 'Nigerian Oil Rig', 'hero', 1],
    ['hero_engineer', 'assets/images/placeholder-engineer.jpg', 'Nigerian Engineer', 'hero', 2],
    ['mission_image', 'assets/images/placeholder-mission.jpg', 'Our Mission', 'about', 1],
    ['vision_image', 'assets/images/placeholder-vision.jpg', 'Our Vision', 'about', 2],
    ['service_1', 'assets/images/placeholder-service1.jpg', 'Service 1', 'services', 1],
    ['service_2', 'assets/images/placeholder-service2.jpg', 'Service 2', 'services', 2],
    ['service_3', 'assets/images/placeholder-service3.jpg', 'Service 3', 'services', 3],
    ['service_4', 'assets/images/placeholder-service4.jpg', 'Service 4', 'services', 4],
    ['service_5', 'assets/images/placeholder-service5.jpg', 'Service 5', 'services', 5],
    ['service_6', 'assets/images/placeholder-service6.jpg', 'Service 6', 'services', 6],
    ['project_1', 'assets/images/placeholder-project1.jpg', 'Project 1', 'projects', 1],
    ['project_2', 'assets/images/placeholder-project2.jpg', 'Project 2', 'projects', 2],
    ['project_3', 'assets/images/placeholder-project3.jpg', 'Project 3', 'projects', 3],
    ['project_4', 'assets/images/placeholder-project4.jpg', 'Project 4', 'projects', 4],
    ['client_1', 'assets/images/placeholder-client1.jpg', 'Client 1', 'clients', 1],
    ['client_2', 'assets/images/placeholder-client2.jpg', 'Client 2', 'clients', 2],
    ['client_3', 'assets/images/placeholder-client3.jpg', 'Client 3', 'clients', 3],
    ['client_4', 'assets/images/placeholder-client4.jpg', 'Client 4', 'clients', 4],
    ['client_5', 'assets/images/placeholder-client5.jpg', 'Client 5', 'clients', 5],
    ['client_6', 'assets/images/placeholder-client6.jpg', 'Client 6', 'clients', 6]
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
echo "<p style='color: green;'>✓ $inserted new image records added</p>";

// Re-enable foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

// =====================================================
// CREATE IMAGES FOLDER AND PLACEHOLDERS
// =====================================================
$images_dir = __DIR__ . '/assets/images/';
if (!file_exists($images_dir)) {
    mkdir($images_dir, 0777, true);
    echo "<p>✓ Created assets/images folder</p>";
}

// Function to create placeholder images
function createPlaceholderImg($filename, $text, $images_dir) {
    if (file_exists($images_dir . $filename)) {
        return false;
    }
    
    $width = 800;
    $height = 600;
    $img = imagecreatetruecolor($width, $height);
    
    $bg = imagecolorallocate($img, 240, 248, 255);
    $border = imagecolorallocate($img, 30, 58, 138);
    $textColor = imagecolorallocate($img, 30, 58, 138);
    
    imagefill($img, 0, 0, $bg);
    imagerectangle($img, 5, 5, $width - 5, $height - 5, $border);
    
    $textX = ($width / 2) - (strlen($text) * 4);
    $textY = ($height / 2) - 10;
    imagestring($img, 5, $textX, $textY, $text, $textColor);
    imagestring($img, 4, ($width/2) - 45, ($height/2) + 10, 'Upload via Admin Panel', $textColor);
    
    imagejpeg($img, $images_dir . $filename, 80);
    imagedestroy($img);
    return true;
}

$placeholders = [
    'placeholder-hero.jpg' => 'Hero Image',
    'placeholder-engineer.jpg' => 'Engineer',
    'placeholder-mission.jpg' => 'Mission',
    'placeholder-vision.jpg' => 'Vision',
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
    'placeholder-client1.jpg' => 'Client 1',
    'placeholder-client2.jpg' => 'Client 2',
    'placeholder-client3.jpg' => 'Client 3',
    'placeholder-client4.jpg' => 'Client 4',
    'placeholder-client5.jpg' => 'Client 5',
    'placeholder-client6.jpg' => 'Client 6'
];

$created = 0;
foreach ($placeholders as $filename => $text) {
    if (createPlaceholderImg($filename, $text, $images_dir)) {
        $created++;
    }
}
echo "<p>✓ $created placeholder images created</p>";

// =====================================================
// VERIFICATION
// =====================================================
echo "<hr>";
echo "<h3>✅ Database Fix Complete!</h3>";

$tables = ['users', 'projects', 'services', 'contact_messages', 'site_images'];
foreach ($tables as $table) {
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM $table");
    $row = mysqli_fetch_assoc($result);
    echo "<p>📊 $table: " . $row['count'] . " records</p>";
}

echo "<hr>";
echo "<h4>🔐 Login Credentials:</h4>";
echo "<ul>";
echo "<li><strong>Admin:</strong> admin@aipatech.com / Admin@123</li>";
echo "<li><strong>Demo User:</strong> demo@aipatech.com / Demo@123</li>";
echo "</ul>";

echo "<div style='margin-top: 20px;'>";
echo "<a href='login.php'><button style='background: #1E3A8A; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>🔐 Go to Login</button></a> ";
echo "<a href='admin/dashboard.php'><button style='background: #2563EB; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>👑 Go to Admin Dashboard</button></a> ";
echo "<a href='index.php'><button style='background: #6B7280; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>🏠 Go to Homepage</button></a>";
echo "</div>";

echo "<p style='color: red; margin-top: 20px;'><strong>⚠️ IMPORTANT:</strong> Delete this file (complete_fix.php) after running for security!</p>";

mysqli_close($conn);
?>