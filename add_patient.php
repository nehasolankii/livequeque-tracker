<?php
include "db.php";

$name = $_POST['name'];
$doctor = $_POST['doctor'];

$result = $conn->query("SELECT MAX(token_number) as max FROM patients WHERE doctor_name='$doctor'");
$row = $result->fetch_assoc();
$token = $row['max'] + 1;

$conn->query("INSERT INTO patients (patient_name, doctor_name, token_number) 
VALUES ('$name', '$doctor', '$token')");
?>
