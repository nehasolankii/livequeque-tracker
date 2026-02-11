<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Hospital Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Hospital Queue – Staff Panel</h2>

<a href="logout.php">
    <button style="float:right;background:red;">Logout</button>
</a>

<select id="doctor">
    <option value="">Select Doctor</option>
    <option value="Dr. Sharma">Dr. Sharma</option>
    <option value="Dr. Mehta">Dr. Mehta</option>
</select>

<input type="text" id="name" placeholder="Patient Name">
<button onclick="addPatient()">Add Patient</button>

<hr>

<button onclick="nextPatient()">Next Patient</button>

<h3>Current Patient</h3>
<div id="current"></div>

<h3>Waiting Queue</h3>
<div id="queue"></div>

<script>
function addPatient() {
    let name = document.getElementById("name").value;
    let doctor = document.getElementById("doctor").value;

    fetch("add_patient.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "name="+name+"&doctor="+doctor
    });
}

function nextPatient() {
    let doctor = document.getElementById("doctor").value;
    fetch("next_patient.php?doctor="+doctor);
}

function loadData() {
    let doctor = document.getElementById("doctor").value;
    fetch("fetch_queue.php?doctor="+doctor)
    .then(res => res.json())
    .then(data => {
        document.getElementById("current").innerHTML = data.current;
        document.getElementById("queue").innerHTML = data.waiting;
    });
}

setInterval(loadData, 2000);
</script>

</body>
</html>
