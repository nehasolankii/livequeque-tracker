<?php
$conn = new mysqli("localhost", "root", "", "hospital_queue");

if ($conn->connect_error) {
    die("Database connection failed");
}
?>

