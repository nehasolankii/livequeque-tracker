<?php
session_start();
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM admin_users 
WHERE username='$username' AND password='$password'");

if ($result->num_rows == 1) {
    $_SESSION['admin'] = $username;
    header("Location: admin.php");
} else {
    echo "Invalid Login";
}
?>
