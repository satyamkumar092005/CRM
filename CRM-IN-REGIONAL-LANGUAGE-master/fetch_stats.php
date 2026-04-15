<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

$response = ["active_users" => 0, "deals_closed" => 0, "leads_managed" => 0]; // Default values

$query = "SELECT 
            (SELECT COUNT(*) FROM users) AS active_users, 
            (SELECT COUNT(*) FROM deals WHERE status='closed') AS deals_closed, 
            (SELECT COUNT(*) FROM leads) AS leads_managed";

$result = $conn->query($query);

if ($result) {
    $data = $result->fetch_assoc();
    $response = [
        "active_users" => $data["active_users"],
        "deals_closed" => $data["deals_closed"],
        "leads_managed" => $data["leads_managed"]
    ];
} else {
    $response["error"] = "Database query failed: " . $conn->error;
}

echo json_encode($response);
?>
