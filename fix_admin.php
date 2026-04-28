<?php
require_once 'config.php';

$username = 'admin';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$full_name = 'System Admin';

try {
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        // Update existing admin
        $stmt = $pdo->prepare("UPDATE users SET password = ?, full_name = ?, role = 'admin' WHERE username = ?");
        $stmt->execute([$hashed_password, $full_name, $username]);
        echo "Admin password has been reset successfully!<br>";
    } else {
        // Insert new admin
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, 'admin')");
        $stmt->execute([$username, $hashed_password, $full_name]);
        echo "Admin account created successfully!<br>";
    }
    
    echo "You can now login with:<br>";
    echo "Username: <b>admin</b><br>";
    echo "Password: <b>admin123</b><br><br>";
    echo "<span style='color:red;'><b>IMPORTANT:</b> Delete this file (fix_admin.php) from your server immediately after use for security!</span>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
