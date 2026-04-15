<?php
include 'db_connect.php';

header('Content-Type: application/json');

$sql = "SELECT * FROM leads ORDER BY created_at DESC";
$result = $conn->query($sql);

$leads = [];

while ($row = $result->fetch_assoc()) {
    $leads[] = $row;
}

echo json_encode($leads);
$conn->close();
?>
