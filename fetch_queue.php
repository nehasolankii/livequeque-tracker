<?php
include "db.php";
$doctor = $_GET['doctor'];

$current = "No patient";
$waiting = "";

$c = $conn->query("SELECT * FROM patients WHERE doctor_name='$doctor' AND status='current'
ORDER BY token_number ASC");
if ($c->num_rows > 0) {
    $row = $c->fetch_assoc();
    $current = "Token ".$row['token_number']." - ".$row['patient_name'];
}

$q = $conn->query("SELECT * FROM patients WHERE doctor_name='$doctor' AND status='waiting' ORDER BY token_number ASC");
$i = 1;
while ($row = $q->fetch_assoc()) {
    $time = $i * 5;
    $waiting .= "Token ".$row['token_number']." - ".$row['patient_name']." (Wait ~ ".$time." min)<br>";
    $i++;
}

echo json_encode([
    "current" => $current,
    "waiting" => $waiting
]);
?>
