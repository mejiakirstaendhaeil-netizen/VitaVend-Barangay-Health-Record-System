<?php

session_start();

if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['role']!="health_worker"){
    header("Location: login.php");
    exit();
}

include "db.php";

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

<title>Health Worker Dashboard</title>

<link rel="stylesheet" href="dashboard.css">

</head>

<body>

<div class="sidebar">

<div class="logo-area">

<img src="images/logo.png" class="logo">

<h2>VitaVend</h2>

<p>Barangay Health System</p>

</div>

<ul>

<li>
<a href="health_worker_dashboard.php">
🏠 Dashboard
</a>
</li>

<li>
<a href="patients.php">
👤 Patients
</a>
</li>

<li>
<a href="consultation.php">
🩺 Consultation
</a>
</li>

<li>
<a href="prescription.php">
💊 Prescription
</a>
</li>

<li>
<a href="immunization.php">
💉 Immunization
</a>
</li>

<li>
<a href="medical_history.php">
📄 Medical History
</a>
</li>

<li>
<a href="logout.php">
🚪 Logout
</a>
</li>

</ul>

</div>

<div class="content">

<h1>

👩‍⚕️ Welcome, Barangay Health Worker

</h1>

<p>

Manage patient healthcare records and consultations.

</p>

<div class="cards">

<div class="card">

<h3>👤 Total Patients</h3>

<h2>

<?php echo str_pad($patient['total'],3,"0",STR_PAD_LEFT); ?>

</h2>

</div>

<div class="card">

<h3>🩺 Consultations</h3>

<h2>

<?php echo str_pad($consultation['total'],3,"0",STR_PAD_LEFT); ?>

</h2>

</div>

<div class="card">

<h3>💊 Prescriptions</h3>

<h2>

<?php echo str_pad($prescription['total'],3,"0",STR_PAD_LEFT); ?>

</h2>

</div>

<div class="card">

<h3>💉 Immunizations</h3>

<h2>

<?php echo str_pad($immunization['total'],3,"0",STR_PAD_LEFT); ?>

</h2>

</div>

</div>

<div class="welcome-box">

<h2>

🏥 Daily Reminder

</h2>

<p>

Always verify patient identity before updating medical records.

<br><br>

Protect patient privacy and follow the Data Privacy Act.

</p>

</div>

</div>

</body>

</html>