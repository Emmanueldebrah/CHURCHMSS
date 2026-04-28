<?php
/**
 * Database Configuration
 * Hosting: InfinityFree
 */

define('DB_HOST', 'sql107.infinityfree.com');
define('DB_USER', 'if0_41736045');
define('DB_PASS', '********'); // User needs to replace this with their actual password
define('DB_NAME', 'if0_41736045_churchms');

// Create connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}

// Session start
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Base URL (Adjust this to your domain on InfinityFree)
$base_url = "http://" . $_SERVER['HTTP_HOST'] . "/";

/**
 * Helper function to check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Helper function to check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Helper function to redirect
 */
function redirect($path) {
    header("Location: " . $path);
    exit;
}
?>
