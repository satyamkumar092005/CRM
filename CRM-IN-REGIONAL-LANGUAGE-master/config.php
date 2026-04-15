<?php
$host = "localhost";  // Change if using a different server
$dbname = "crm_database";  // Your database name
$username = "root";  // Default for XAMPP
$password = "";  // Default for XAMPP (leave empty)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Database Connected Successfully!";
} catch (PDOException $e) {
    die("❌ Database connection failed: " . $e->getMessage());
}
?>
