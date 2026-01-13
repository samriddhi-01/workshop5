<?php
// Database credentials
$servername = "localhost";          // The host where your database is located
$username = "np03cy4s250012";        // Replace with the username you received
$password = "w1g9i01vgW";        // Replace with the password you received
$dbname = "np03cy4s250012";          // The database name is the same as your username

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);  // Display error if connection fails
}

echo "Connected successfully";  // If connected successfully
?>
