<?php

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "clothing_system";

// Create database connection
$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

// Check connection
if (!$conn) {

    error_log("Database connection failed: " . mysqli_connect_error());

    http_response_code(500);

    exit("Service temporarily unavailable. Please try again later.");
}

// Set character encoding
if (!mysqli_set_charset($conn, "utf8mb4")) {

    error_log("Failed to set database charset: " . mysqli_error($conn));

    http_response_code(500);

    exit("Service temporarily unavailable. Please try again later.");
}

?>