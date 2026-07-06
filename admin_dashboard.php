<?php

include "admin_auth.php";

/* Only Administrator */

if($_SESSION['role']!="administrator"){
    header("Location: health_worker_dashboard.php");
    exit();
}

/* TOTAL PATIENTS */
$patient=mysqli_query($conn,"SELECT COUNT(*) AS total FROM patient");
$patient=mysqli_fetch_assoc($patient);

/* TOTAL CONSULTATIONS */
$consultation=mysqli_query($conn,"SELECT COUNT(*) AS total FROM consultation");
$consultation=mysqli_fetch_assoc($consultation);

/* TOTAL PRESCRIPTIONS */
$prescription=mysqli_query($conn,"SELECT COUNT(*) AS total FROM prescription");
$prescription=mysqli_fetch_assoc($prescription);

/* TOTAL IMMUNIZATIONS */
$immunization=mysqli_query($conn,"SELECT COUNT(*) AS total FROM immunization");
$immunization=mysqli_fetch_assoc($immunization);

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Administrator Dashboard</title>

<link rel="stylesheet" href="dashboard.css">

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo-area">

<img src="images/logo.png" class="logo" alt="Logo">

<h2>VitaVend</h2>

<p>Barangay Health System</p>

</div>

<ul>

<li>

<a href="admin_dashboard.php">

🏠 Dashboard

</a>

</li>

<li>

<a href="users.php">

👥 User Accounts

</a>

</li>

<li>

<a href="reports.php">

📊 System Reports

</a>

</li>

<li>

<a href="logout.php">

🚪 Logout

</a>

</li>

</ul>

</div>

<!-- CONTENT -->

<div class="content">

<h1>

👨‍💼 Welcome, System Administrator

</h1>

<p>

Manage user accounts and monitor the Barangay Health System.

</p>

<div class="cards">

<div class="card">

<h3>

👤 Total Patients

</h3>

<h2>

<?php echo str_pad($patient['total'],3,"0",STR_PAD_LEFT); ?>

</h2>

</div>

<div class="card">

<h3>

🩺 Consultations

</h3>

<h2>

<?php echo str_pad($consultation['total'],3,"0",STR_PAD_LEFT); ?>

</h2>

</div>

<div class="card">

<h3>

💊 Prescriptions

</h3>

<h2>

<?php echo str_pad($prescription['total'],3,"0",STR_PAD_LEFT); ?>

</h2>

</div>

<div class="card">

<h3>

💉 Immunizations

</h3>

<h2>

<?php echo str_pad($immunization['total'],3,"0",STR_PAD_LEFT); ?>

</h2>

</div>

</div>

<div class="welcome-box">

<h2>

📊 Administrator Panel

</h2>

<p>

Use this dashboard to manage user accounts and monitor the overall Barangay Health System.

</p>

</div>

</div>

</body>

</html>