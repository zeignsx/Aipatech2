<?php
// Run this: http://localhost/aipatech-website/reset_password.php

$host = 'localhost';
$user = 'root';
$pass = '';
$database = 'aipatech_db';

$conn = mysqli_connect($host, $user, $pass, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<h2>🔐 Password Reset Tool</h2>";

// Create new hash for Admin@123
$new_hash = password_hash('Admin@123', PASSWORD_DEFAULT);

// Update admin password
$sql = "UPDATE users SET password = '$new_hash' WHERE email = 'admin@aipatech.com'";
if (mysqli_query($conn, $sql)) {
    echo "<p style='color:green'>✓ Admin password reset successfully!</p>";
} else {
    echo "<p style='color:red'>Error: " . mysqli_error($conn) . "</p>";
}

// Also create a direct login test
$check = mysqli_query($conn, "SELECT id, email, password FROM users WHERE email = 'admin@aipatech.com'");
if ($row = mysqli_fetch_assoc($check)) {
    echo "<p><strong>Admin Email:</strong> admin@aipatech.com</p>";
    echo "<p><strong>Admin Password:</strong> Admin@123</p>";
    echo "<p><strong>Password Hash:</strong> " . $row['password'] . "</p>";
}

echo "<hr>";
echo "<a href='login.php' style='background:#1E3A8A; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Go to Login</a>";

mysqli_close($conn);
?>