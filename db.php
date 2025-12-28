<?php
// Database configuration
$db_host = "localhost";
$db_user = "root";       // default for XAMPP
$db_pass = "";           // default for XAMPP (blank)
$db_name = "shortener";

// Create database connection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Base URL of your project
$base_url = "http://127.0.0.1/url_shortener/";
?>