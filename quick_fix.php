<?php
// =====================================================
// QUICK FIX - Create missing tables
// Run this: http://localhost/aipatech-website/quick_fix.php
// =====================================================

$host = 'localhost';
$user = 'root';
$pass = '';
$database = 'aipatech_db';

$conn = mysqli_connect($host, $user, $pass, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<h2>🔧 Creating Missing Tables...</h2>";

// Create services table
$sql = "CREATE TABLE IF NOT EXISTS services (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(200) NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-cogs',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p style='color:green'>✓ Services table created</p>";
} else {
    echo "<p style='color:red'>Error: " . mysqli_error($conn) . "</p>";
}

// Insert services
$services = [
    "INSERT IGNORE INTO services (service_name, icon, description) VALUES ('Oil & Gas Equipment Design & Manufacturing', 'fa-industry', 'State-of-the-art manufacturing solutions for Nigeria''s oil and gas industry.')",
    "INSERT IGNORE INTO services (service_name, icon, description) VALUES ('Asset Integrity Management', 'fa-chart-line', 'Comprehensive maintenance and corrosion control for Nigerian pipelines.')",
    "INSERT IGNORE INTO services (service_name, icon, description) VALUES ('Waste Management & Disposal', 'fa-recycle', 'Environmental waste management solutions for Nigerian oil operations.')",
    "INSERT IGNORE INTO services (service_name, icon, description) VALUES ('Consultancy Services', 'fa-chalkboard-user', 'Expert training and manpower supply for Nigerian oil companies.')",
    "INSERT IGNORE INTO services (service_name, icon, description) VALUES ('OCTG Oil Tools Sales & Rental', 'fa-oil-can', 'High-quality OCTG oil tools for Nigerian drilling operations.')",
    "INSERT IGNORE INTO services (service_name, icon, description) VALUES ('Heavy Duty Equipment Supply & Rental', 'fa-truck-ramp-box', 'Heavy-duty equipment supply for Nigerian oil and gas operations.')"
];

foreach ($services as $sql) {
    mysqli_query($conn, $sql);
}
echo "<p style='color:green'>✓ Services data inserted</p>";

// Create projects table
$sql = "CREATE TABLE IF NOT EXISTS projects (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    client VARCHAR(100) NOT NULL,
    project_name VARCHAR(200) NOT NULL,
    description TEXT,
    location VARCHAR(100),
    status ENUM('Completed', 'Ongoing', 'Planning') DEFAULT 'Planning',
    date_completed DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p style='color:green'>✓ Projects table created</p>";
} else {
    echo "<p style='color:red'>Error: " . mysqli_error($conn) . "</p>";
}

// Insert projects
$projects = [
    "INSERT IGNORE INTO projects (client, project_name, description, location, status, date_completed) VALUES ('Shell Nigeria', 'Bonga Platform Waste Management', 'Waste Evacuation & Cleaning Operations', 'Offshore Nigeria', 'Completed', '2023-12-15')",
    "INSERT IGNORE INTO projects (client, project_name, description, location, status, date_completed) VALUES ('ExxonMobil Nigeria', 'Corrosion Control Program', 'Comprehensive coating services', 'Akwa Ibom', 'Completed', '2023-11-30')",
    "INSERT IGNORE INTO projects (client, project_name, description, location, status) VALUES ('Chevron Nigeria', 'Tank Farm Cleaning', 'Tank Cleaning & Waste Management', 'Escravos', 'Ongoing')",
    "INSERT IGNORE INTO projects (client, project_name, description, location, status) VALUES ('NNPC', 'Refinery Maintenance', 'Pipe Insulation & Integrity Monitoring', 'Kaduna', 'Ongoing')"
];

foreach ($projects as $sql) {
    mysqli_query($conn, $sql);
}
echo "<p style='color:green'>✓ Projects data inserted</p>";

// Create site_images table
$sql = "CREATE TABLE IF NOT EXISTS site_images (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    image_key VARCHAR(100) NOT NULL UNIQUE,
    image_path VARCHAR(500) NOT NULL,
    image_alt VARCHAR(200) DEFAULT NULL,
    section VARCHAR(100) NOT NULL,
    display_order INT(11) DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p style='color:green'>✓ Site images table created</p>";
} else {
    echo "<p style='color:red'>Error: " . mysqli_error($conn) . "</p>";
}

// Create images folder
$images_dir = __DIR__ . '/assets/images/';
if (!file_exists($images_dir)) {
    mkdir($images_dir, 0777, true);
    echo "<p>✓ Created assets/images folder</p>";
}

echo "<hr>";
echo "<h3 style='color:green'>✅ Fix Complete!</h3>";
echo "<p><a href='index.php'>Go to Homepage</a> | <a href='admin/dashboard.php'>Go to Admin Dashboard</a></p>";
echo "<p style='color:red'><strong>Delete this file after running!</strong></p>";

mysqli_close($conn);
?>