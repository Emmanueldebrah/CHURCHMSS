<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

echo "<h2>Admin Account Diagnostic & Fix</h2>";

try {
    // 1. Check Database Connection
    if (!$pdo) {
        die("<p style='color:red;'>CRITICAL: Database connection failed. Check config.php</p>");
    }
    echo "<p style='color:green;'>✓ Database connection established.</p>";

    // 2. Define Admin Credentials
    $username = 'admin';
    $password = 'admin123';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $full_name = 'System Admin';

    // 3. Check if 'users' table exists
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($tableCheck->rowCount() == 0) {
        die("<p style='color:red;'>ERROR: Table 'users' does not exist. Please import schema.sql first.</p>");
    }
    echo "<p style='color:green;'>✓ Table 'users' exists.</p>";

    // 4. Create or Update Admin
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        $stmt = $pdo->prepare("UPDATE users SET password = ?, full_name = ?, role = 'admin' WHERE username = ?");
        $stmt->execute([$hashed_password, $full_name, $username]);
        echo "<p style='color:blue;'>ℹ Existing admin found. Password has been reset to <b>admin123</b>.</p>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, 'admin')");
        $stmt->execute([$username, $hashed_password, $full_name]);
        echo "<p style='color:green;'>✓ Admin account created successfully with password <b>admin123</b>.</p>";
    }

    // 5. Verify the insertion
    $verify = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $verify->execute([$username]);
    $result = $verify->fetch();
    
    if ($result && password_verify($password, $result['password'])) {
        echo "<p style='color:green; font-weight:bold;'>SUCCESS: Your admin account is ready!</p>";
        echo "<ul>
                <li><b>URL:</b> <a href='login.php'>login.php</a></li>
                <li><b>Username:</b> admin</li>
                <li><b>Password:</b> admin123</li>
              </ul>";
    } else {
        echo "<p style='color:red;'>ERROR: Verification failed. Password hashing might behave unexpectedly on this server.</p>";
    }

    echo "<p style='color:orange;'><b>SECURITY WARNING:</b> Delete this file (debug_admin.php) from your server immediately!</p>";

} catch (Exception $e) {
    echo "<p style='color:red;'>EXCEPTION: " . $e->getMessage() . "</p>";
}
?>
