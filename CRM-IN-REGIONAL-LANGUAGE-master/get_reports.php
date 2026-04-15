<?php
include 'db_connect.php';

$sql = "SELECT * FROM reports ORDER BY created_at DESC";
$result = $conn->query($sql);

$reports = [];
while ($row = $result->fetch_assoc()) {
    $reports[] = $row;
}

echo json_encode($reports);
$conn->close();
?>
