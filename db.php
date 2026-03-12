<?php
// Database credentials
$servername = "localhost";    // Usually 'localhost'
$username   = "root";         // Your MySQL username
$password   = "";             // Your MySQL password (default is empty in XAMPP)
$dbnam\\e     = "farmer1_db";    // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set character set to handle special characters
$conn->set_charset("utf8");

// Uncomment below line to confirm connection (for testing)
// echo "Connected successfully";
?>
