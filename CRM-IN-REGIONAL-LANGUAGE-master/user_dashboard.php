<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'user') {
    header("Location: index.html");
    exit();
}
?>
<h1>Welcome, User!</h1>
<a href="user.html">Click to go to dashboard</a>
