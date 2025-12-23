<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("localhost","root","","college_complaints");

if (!$conn) {
    die("Database connection failed");
}
?>
