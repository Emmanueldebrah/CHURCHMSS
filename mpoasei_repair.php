<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load configuration
if (!file_exists('config.php')) {
    die("Error: config.php not found. Please upload it first.");
}
require_once 'config.php';

echo "<html><body style='font-family:sans-serif; padding:20px;'>";
echo "<h1>MPOASEI System Repair Tool</h1>";

try {
    // 1. Check Connection
    if (!$pdo) { die("<p style='color:red;'>Database connection failed.</p>"); }
    echo "<p style='color:green;'>✓ Database connected.</p>";

    // 2. Ensure table exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        role ENUM('admin', 'leader') DEFAULT 'leader',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<p style='color:green;'>✓ Users table verified.</p>";

    // 3. Reset Admin
    $username = 'admin';
    $password = 'admin123';
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        $stmt = $pdo->prepare("UPDATE users SET password = ?, role = 'admin' WHERE username = ?");
        $stmt->execute([$hashed, $username]);
        echo "<p style='color:blue;'>✓ Existing admin updated.</p>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, 'System Admin', 'admin')");
        $stmt->execute([$username, $hashed]);
        echo "<p style='color:green;'>✓ New admin created.</p>";
    }

    echo "<hr>";
    echo "<h3>Login Credentials:</h3>";
    echo "<b>Username:</b> admin<br>";
    echo "<b>Password:</b> admin123<br><br>";
    echo "<a href='login.php' style='padding:10px 20px; background:#4e73df; color:white; text-decoration:none; border-radius:5px;'>Go to Login Page</a>";
    echo "<p style='color:red; margin-top:20px;'><b>IMPORTANT: Delete this file (mpoasei_repair.php) immediately after logging in!</b></p>";

} catch (Exception $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
echo "</body></html>";
?>
