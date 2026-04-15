<?php
$servername = "localhost"; // Change if using a different host
$username = "root"; // Your database username
$password = ""; // Your database password (leave blank for XAMPP)
$dbname = "crm"; // Replace with your actual DB name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
