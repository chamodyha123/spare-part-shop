<?php
// Database configuration
$host = "localhost";      // Usually localhost
$user = "root";           // Your MySQL username
$password = "1234";       // Your MySQL password
$database = "shop_db";    // Your database name

// Create connection
$conn = new mysqli($host, $user, $password, $database,3309);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset
$conn->set_charset("utf8");

?>
