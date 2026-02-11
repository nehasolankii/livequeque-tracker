<!DOCTYPE html>
<html>
<head>
<title>Patient View</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Hospital Queue – Patient View</h2>

<select id="doctor">
    <option value="">Select Doctor</option>
    <option value="Dr. Sharma">Dr. Sharma</option>
    <option value="Dr. Mehta">Dr. Mehta</option>
</select>

<h3>Current Patient</h3>
<div id="current"></div>

<h3>Waiting Queue</h3>
<div id="queue"></div>

<script>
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
