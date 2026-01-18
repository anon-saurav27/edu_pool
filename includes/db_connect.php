<?php
// File: /includes/db_connect.php

// Development mode configuration
define('DEVELOPMENT_MODE', true); // Set to false in production

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');  // Replace with your MySQL username
define('DB_PASS', '');  // Replace with your MySQL password
define('DB_NAME', 'edupool');

// Error reporting configuration
if (DEVELOPMENT_MODE) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// Create database connection
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($mysqli->connect_error) {
    if (DEVELOPMENT_MODE) {
        die("Database connection failed: " . $mysqli->connect_error);
    } else {
        // Log error and show user-friendly message
        error_log("Database connection failed: " . $mysqli->connect_error);
        header("HTTP/1.1 500 Internal Server Error");
        include_once '500.php';
        exit();
    }
}

// Set character set to UTF-8
$mysqli->set_charset("utf8mb4");

// Function to handle database errors gracefully
function handleDatabaseError($error_message) {
    if (DEVELOPMENT_MODE) {
        die("Database Error: " . $error_message);
    } else {
        error_log("Database Error: " . $error_message);
        header("HTTP/1.1 500 Internal Server Error");
        include_once '500.php';
        exit();
    }
}
?>
