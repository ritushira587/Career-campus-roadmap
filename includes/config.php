<?php
// Database Configuration
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'careercampus');

// Session config
session_start();

// Error reporting (Dev mode)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Helper function to check login
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Helper function to check admin
function is_admin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}
?>
