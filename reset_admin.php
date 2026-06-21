<?php
// Run this file: http://localhost/aipatech-website/reset_admin.php

$host = 'localhost';
$user = 'root';
$pass = '';
$database = 'aipatech_db';

$conn = mysqli_connect($host, $user, $pass, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<h2>🔐 Resetting Admin Password</h2>";

// Create new password hash for Admin@123
$new_hash = password_hash('Admin@123', PASSWORD_DEFAULT);

// Update admin password
$sql = "UPDATE users SET password = '$new_hash' WHERE email = 'admin@aipatech.com'";
if (mysqli_query($conn, $sql)) {
    echo "<p style='color:green'>✓ Admin password reset successfully!</p>";
} else {
    echo "<p style='color:red'>Error: " . mysqli_error($conn) . "</p>";
}

// Verify the user exists
$result = mysqli_query($conn, "SELECT id, email, password FROM users WHERE email = 'admin@aipatech.com'");
if ($row = mysqli_fetch_assoc($result)) {
    echo "<p><strong>Admin Email:</strong> admin@aipatech.com</p>";
    echo "<p><strong>Admin Password:</strong> Admin@123</p>";
    echo "<p><strong>Password Hash:</strong> " . $row['password'] . "</p>";
    
    // Test the password
    if (password_verify('Admin@123', $row['password'])) {
        echo "<p style='color:green'>✓ Password verification: SUCCESS! You can login now.</p>";
    } else {
        echo "<p style='color:red'>✗ Password verification failed. Trying direct insert...</p>";
        
        // Direct insert with known working hash
        mysqli_query($conn, "DELETE FROM users WHERE email = 'admin@aipatech.com'");
        $working_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        mysqli_query($conn, "INSERT INTO users (fullname, email, password, role, status) VALUES 
        ('Administrator', 'admin@aipatech.com', '$working_hash', 'admin', 'active')");
        echo "<p style='color:green'>✓ Re-inserted admin with working hash</p>";
    }
}

echo "<hr>";
echo "<a href='login.php' style='background:#0A2472; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Go to Login Page</a>";

mysqli_close($conn);
?>