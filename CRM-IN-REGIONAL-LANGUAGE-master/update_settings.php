<?php
include 'db_connect.php';

session_start();
$user_id = 1; // Assume user is logged in with ID = 1

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];

    if (!empty($username) && !empty($email)) {
        $sql = "UPDATE users SET username='$username', email='$email' WHERE id=$user_id";

        if ($conn->query($sql) === TRUE) {
            echo json_encode(["status" => "success", "message" => "Settings updated!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Update failed."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
    }

    $conn->close();
}
?>
