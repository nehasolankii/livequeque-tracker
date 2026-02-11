<?php
include "db.php";
$doctor = $_GET['doctor'];

$conn->query("UPDATE patients SET status='done' 
WHERE doctor_name='$doctor' AND status='current'");

$conn->query("UPDATE patients SET status='current' 
WHERE doctor_name='$doctor' AND status='waiting' 
ORDER BY token_number ASC LIMIT 1");
?>
