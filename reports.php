<?php

include "admin_auth.php";

/* Administrator only */

if($_SESSION['role']!="administrator"){
    header("Location: health_worker_dashboard.php");
    exit();
}

/* COUNTS */

$patients=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM patient"));

$consultations=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM consultation"));

$prescriptions=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM prescription"));

$immunizations=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM immunization"));

$history=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM medical_history"));

$workers=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM user_account
WHERE role='health_worker'
"));

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>

System Reports

</title>

<link rel="stylesheet" href="dashboard.css">

</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

<h1>

📊 System Reports

</h1>

<p>

Overall Barangay Health System Statistics

</p>

<div class="cards">

<div class="card">

<h3>

👤 Patients

</h3>

<h2>

<?php echo $patients['total']; ?>

</h2>

</div>

<div class="card">

<h3>

🩺 Consultations

</h3>

<h2>

<?php echo $consultations['total']; ?>

</h2>

</div>

<div class="card">

<h3>

💊 Prescriptions

</h3>

<h2>

<?php echo $prescriptions['total']; ?>

</h2>

</div>

<div class="card">

<h3>

💉 Immunizations

</h3>

<h2>

<?php echo $immunizations['total']; ?>

</h2>

</div>

<div class="card">

<h3>

📄 Medical History

</h3>

<h2>

<?php echo $history['total']; ?>

</h2>

</div>

<div class="card">

<h3>

👩‍⚕️ Health Workers

</h3>

<h2>

<?php echo $workers['total']; ?>

</h2>

</div>

</div>

<div class="welcome-box">

<h2>

📌 Administrator Summary

</h2>

<p>

This page provides a quick overview of the current records stored in the VitaVend Barangay Health System.

Use these statistics to monitor the overall health records maintained by the Barangay Health Center.

</p>

</div>

</div>

</body>

</html>