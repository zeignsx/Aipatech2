<?php
// =====================================================
// AIPATECH DATABASE SETUP SCRIPT
// Run this file once: http://localhost/aipatech-website/setup_database.php
// =====================================================

$host = 'localhost';
$user = 'root';
$pass = '';
$database = 'aipatech_db';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Database Setup - AIPATECH Energy</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f9ff; padding: 50px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1 { color: #1E3A8A; }
        .success { color: green; padding: 10px; background: #e8f5e9; border-radius: 5px; margin: 10px 0; }
        .error { color: red; padding: 10px; background: #ffebee; border-radius: 5px; margin: 10px 0; }
        .info { color: blue; padding: 10px; background: #e3f2fd; border-radius: 5px; margin: 10px 0; }
        button { background: #1E3A8A; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-top: 20px; }
        button:hover { background: #0A2472; }
    </style>
</head>
<body>
<div class='container'>
    <h1>🏗️ AIPATECH Energy Database Setup</h1>";

// Create connection without database
$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    echo "<div class='error'>❌ Connection failed: " . mysqli_connect_error() . "</div>";
    exit();
}

echo "<div class='info'>✓ Connected to MySQL server</div>";

// Drop database if exists (to start fresh)
if (mysqli_query($conn, "DROP DATABASE IF EXISTS $database")) {
    echo "<div class='info'>🗑️ Existing database dropped</div>";
}

// Create new database
if (mysqli_query($conn, "CREATE DATABASE $database")) {
    echo "<div class='success'>✓ Database '$database' created successfully</div>";
} else {
    echo "<div class='error'>❌ Error creating database: " . mysqli_error($conn) . "</div>";
    exit();
}

// Select database
mysqli_select_db($conn, $database);

// Disable foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

// =====================================================
// CREATE TABLES
// =====================================================

echo "<h2>📋 Creating Tables...</h2>";

// 1. Users table
$sql = "CREATE TABLE users (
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
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<div class='success'>✓ Users table created</div>";
} else {
    echo "<div class='error'>❌ Error: " . mysqli_error($conn) . "</div>";
}

// 2. Projects table
$sql = "CREATE TABLE projects (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    client VARCHAR(100) NOT NULL,
    project_name VARCHAR(200) NOT NULL,
    description TEXT,
    location VARCHAR(100),
    status ENUM('Completed', 'Ongoing', 'Planning') DEFAULT 'Planning',
    date_completed DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_client (client)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<div class='success'>✓ Projects table created</div>";
} else {
    echo "<div class='error'>❌ Error: " . mysqli_error($conn) . "</div>";
}

// 3. Services table
$sql = "CREATE TABLE services (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(200) NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-cogs',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<div class='success'>✓ Services table created</div>";
} else {
    echo "<div class='error'>❌ Error: " . mysqli_error($conn) . "</div>";
}

// 4. Contact messages table
$sql = "CREATE TABLE contact_messages (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    subject VARCHAR(200) DEFAULT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<div class='success'>✓ Contact messages table created</div>";
} else {
    echo "<div class='error'>❌ Error: " . mysqli_error($conn) . "</div>";
}

// 5. Password resets table
$sql = "CREATE TABLE password_resets (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<div class='success'>✓ Password resets table created</div>";
} else {
    echo "<div class='error'>❌ Error: " . mysqli_error($conn) . "</div>";
}

// =====================================================
// INSERT DATA
// =====================================================

echo "<h2>📝 Inserting Data...</h2>";

// Insert Admin User (Password: Admin@123)
$admin_password = password_hash('Admin@123', PASSWORD_DEFAULT);
$sql = "INSERT INTO users (fullname, email, password, role, status) VALUES 
('Administrator', 'admin@aipatech.com', '$admin_password', 'admin', 'active')";

if (mysqli_query($conn, $sql)) {
    echo "<div class='success'>✓ Admin user created (admin@aipatech.com / Admin@123)</div>";
} else {
    echo "<div class='error'>❌ Error: " . mysqli_error($conn) . "</div>";
}

// Insert Demo User
$demo_password = password_hash('Demo@123', PASSWORD_DEFAULT);
$sql = "INSERT INTO users (fullname, email, password, role, status) VALUES 
('Demo User', 'demo@aipatech.com', '$demo_password', 'user', 'active')";

if (mysqli_query($conn, $sql)) {
    echo "<div class='success'>✓ Demo user created (demo@aipatech.com / Demo@123)</div>";
} else {
    echo "<div class='error'>❌ Error: " . mysqli_error($conn) . "</div>";
}

// Insert Sample Projects
$projects = [
    "INSERT INTO projects (client, project_name, description, location, status, date_completed) VALUES 
    ('Shell Nigeria', 'Bonga Platform Waste Management', 'Waste Evacuation & Cleaning Operations in the Niger Delta', 'Offshore Nigeria', 'Completed', '2023-12-15')",
    "INSERT INTO projects (client, project_name, description, location, status, date_completed) VALUES 
    ('ExxonMobil Nigeria', 'Corrosion Control Program', 'Comprehensive coating and corrosion monitoring services', 'Akwa Ibom', 'Completed', '2023-11-30')",
    "INSERT INTO projects (client, project_name, description, location, status) VALUES 
    ('Chevron Nigeria', 'Tank Farm Cleaning', 'Tank Cleaning & Waste Management Services at Escravos', 'Escravos, Delta', 'Ongoing')",
    "INSERT INTO projects (client, project_name, description, location, status) VALUES 
    ('NNPC', 'Refinery Maintenance', 'Pipe Insulation & Integrity Monitoring at Kaduna Refinery', 'Kaduna', 'Ongoing')",
    "INSERT INTO projects (client, project_name, description, location, status, date_completed) VALUES 
    ('Dangote Refinery', 'Air Supply Systems', 'Process Systems & Instrumentation Air Supply', 'Lagos', 'Completed', '2023-10-31')"
];

foreach ($projects as $sql) {
    if (mysqli_query($conn, $sql)) {
        // Success - don't show each one
    } else {
        echo "<div class='error'>❌ Project error: " . mysqli_error($conn) . "</div>";
    }
}
echo "<div class='success'>✓ Sample projects added</div>";

// Insert Sample Services
$services = [
    "INSERT INTO services (service_name, icon, description) VALUES 
    ('Oil & Gas Equipment Design & Manufacturing', 'fa-industry', 'State-of-the-art manufacturing solutions for Nigeria''s oil and gas industry.')",
    "INSERT INTO services (service_name, icon, description) VALUES 
    ('Asset Integrity Management', 'fa-chart-line', 'Comprehensive maintenance and corrosion control for Nigerian pipelines.')",
    "INSERT INTO services (service_name, icon, description) VALUES 
    ('Waste Management & Disposal', 'fa-recycle', 'Environmental waste management solutions for Nigerian oil operations.')",
    "INSERT INTO services (service_name, icon, description) VALUES 
    ('Consultancy Services', 'fa-chalkboard-user', 'Expert training and manpower supply for Nigerian oil companies.')",
    "INSERT INTO services (service_name, icon, description) VALUES 
    ('OCTG Oil Tools Sales & Rental', 'fa-oil-can', 'High-quality OCTG oil tools for Nigerian drilling operations.')",
    "INSERT INTO services (service_name, icon, description) VALUES 
    ('Heavy Duty Equipment Supply & Rental', 'fa-truck-ramp-box', 'Heavy-duty equipment supply for Nigerian oil and gas operations.')"
];

foreach ($services as $sql) {
    if (mysqli_query($conn, $sql)) {
        // Success
    } else {
        echo "<div class='error'>❌ Service error: " . mysqli_error($conn) . "</div>";
    }
}
echo "<div class='success'>✓ Sample services added</div>";

// Insert Sample Contact Messages
$sql = "INSERT INTO contact_messages (name, email, phone, message, status) VALUES 
('John Okonkwo', 'john@example.com', '08031234567', 'I am interested in your equipment design services. Please contact me for a consultation.', 'unread'),
('Mary Adebayo', 'mary@example.com', '08029876543', 'Would like to know more about your waste management solutions for our facility.', 'read'),
('Peter Okafor', 'peter@example.com', '08035551234', 'We need manpower supply for our upcoming project. Please send your rates.', 'unread')";

if (mysqli_query($conn, $sql)) {
    echo "<div class='success'>✓ Sample contact messages added</div>";
} else {
    echo "<div class='error'>❌ Error: " . mysqli_error($conn) . "</div>";
}

// Re-enable foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

// =====================================================
// VERIFICATION
// =====================================================

echo "<h2>✅ Verification</h2>";

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
$row = mysqli_fetch_assoc($result);
echo "<div class='info'>👥 Users in database: " . $row['count'] . "</div>";

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM projects");
$row = mysqli_fetch_assoc($result);
echo "<div class='info'>📊 Projects in database: " . $row['count'] . "</div>";

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM services");
$row = mysqli_fetch_assoc($result);
echo "<div class='info'>⚙️ Services in database: " . $row['count'] . "</div>";

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM contact_messages");
$row = mysqli_fetch_assoc($result);
echo "<div class='info'>✉️ Messages in database: " . $row['count'] . "</div>";

// Show tables
$result = mysqli_query($conn, "SHOW TABLES");
echo "<div class='info'>📋 Tables created: ";
$tables = [];
while ($row = mysqli_fetch_array($result)) {
    $tables[] = $row[0];
}
echo implode(", ", $tables);
echo "</div>";

echo "<hr>";
echo "<h3 style='color: green;'>🎉 Database setup completed successfully!</h3>";
echo "<p><strong>Login Credentials:</strong></p>";
echo "<ul>";
echo "<li><strong>Admin:</strong> admin@aipatech.com / Admin@123</li>";
echo "<li><strong>Demo User:</strong> demo@aipatech.com / Demo@123</li>";
echo "</ul>";
echo "<div style='margin-top: 20px;'>";
echo "<a href='login.php'><button>🔐 Go to Login Page</button></a>";
echo "<a href='admin/dashboard.php' style='margin-left: 10px;'><button style='background: #2563EB;'>👑 Go to Admin Dashboard</button></a>";
echo "<a href='index.php' style='margin-left: 10px;'><button style='background: #6B7280;'>🏠 Go to Homepage</button></a>";
echo "</div>";
echo "<p style='color: red; margin-top: 20px;'><strong>⚠️ IMPORTANT:</strong> Delete this file (setup_database.php) after running for security!</p>";

mysqli_close($conn);
?>
</div>
</body>
</html>