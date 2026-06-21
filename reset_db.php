<?php
// RESET DATABASE SCRIPT - Run once then delete
$host = 'localhost';
$user = 'root';
$pass = '';
$database = 'aipatech_db';

// Create connection without database
$conn = mysqli_connect($host, $user, $pass);

// Drop database if exists
mysqli_query($conn, "DROP DATABASE IF EXISTS $database");
echo "✓ Old database dropped<br>";

// Create new database
mysqli_query($conn, "CREATE DATABASE $database");
echo "✓ New database created<br>";

// Select database
mysqli_select_db($conn, $database);

// Disable foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

// Create users table
mysqli_query($conn, "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    company VARCHAR(100) DEFAULT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
echo "✓ Users table created<br>";

// Create projects table
mysqli_query($conn, "CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client VARCHAR(100) NOT NULL,
    project_name VARCHAR(200) NOT NULL,
    description TEXT,
    location VARCHAR(100),
    status ENUM('Completed', 'Ongoing', 'Planning') DEFAULT 'Planning',
    date_completed DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
echo "✓ Projects table created<br>";

// Create services table
mysqli_query($conn, "CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(200) NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-cogs',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
echo "✓ Services table created<br>";

// Create contact_messages table
mysqli_query($conn, "CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
echo "✓ Contact messages table created<br>";

// Insert admin user
$admin_pass = password_hash('Admin@123', PASSWORD_DEFAULT);
mysqli_query($conn, "INSERT INTO users (fullname, email, password, role, status) VALUES 
('Administrator', 'admin@aipatech.com', '$admin_pass', 'admin', 'active')");
echo "✓ Admin user created (admin@aipatech.com / Admin@123)<br>";

// Insert sample projects
mysqli_query($conn, "INSERT INTO projects (client, project_name, description, location, status) VALUES
('Shell Nigeria', 'Bonga Platform', 'Waste Evacuation & Cleaning', 'Niger Delta', 'Completed'),
('ExxonMobil', 'Corrosion Control', 'Coating and monitoring', 'Akwa Ibom', 'Completed'),
('Chevron', 'Tank Cleaning', 'Waste Management', 'Escravos', 'Ongoing')");
echo "✓ Sample projects added<br>";

// Insert sample services
mysqli_query($conn, "INSERT INTO services (service_name, icon, description) VALUES
('Equipment Design', 'fa-industry', 'Manufacturing solutions'),
('Integrity Management', 'fa-chart-line', 'Maintenance and corrosion control'),
('Waste Management', 'fa-recycle', 'Environmental solutions')");
echo "✓ Sample services added<br>";

// Re-enable foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

echo "<hr>";
echo "<h3 style='color: green;'>✅ Database reset complete!</h3>";
echo "<p>You can now <a href='admin/dashboard.php'>login to admin panel</a></p>";
echo "<p><strong>Login:</strong> admin@aipatech.com</p>";
echo "<p><strong>Password:</strong> Admin@123</p>";
echo "<p style='color: red;'><strong>Important:</strong> Delete this file (reset_db.php) after running!</p>";

mysqli_close($conn);
?>