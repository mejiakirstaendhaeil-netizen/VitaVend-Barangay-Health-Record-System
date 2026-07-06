<?php

include "admin_auth.php";

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Patient Registration</title>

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
<a href="<?php echo ($_SESSION['role']=="administrator")
? "admin_dashboard.php"
: "health_worker_dashboard.php"; ?>">
🏠 Dashboard
</a>
</li>

<li><a href="patients.php">👤 Patients</a></li>

<li><a href="consultation.php">🩺 Consultation</a></li>

<li><a href="prescription.php">💊 Prescription</a></li>

<li><a href="immunization.php">💉 Immunization</a></li>

<li><a href="medical_history.php">📄 Medical History</a></li>

<?php if($_SESSION['role']=="administrator"){ ?>

<li><a href="users.php">👥 User Accounts</a></li>

<li><a href="reports.php">📊 System Reports</a></li>

<?php } ?>

<li><a href="logout.php">🚪 Logout</a></li>

</ul>

</div>

<div class="content">

<h1>

👤 Patient Registration

</h1>

<p>

Patients must register their own account before they can receive healthcare services.

</p>

<div class="welcome-box">

<h2>

ℹ Registration Process

</h2>

<p>

1. The patient opens the VitaVend system.

<br><br>

2. The patient clicks <strong>Register</strong>.

<br><br>

3. The system automatically creates the patient's account and profile.

<br><br>

4. The Barangay Health Worker searches the registered patient before adding consultations, prescriptions, immunizations, and medical history.

</p>

</div>

<br>

<a href="patients.php" class="login-btn">

← Back to Patient Registry

</a>

</div>

</body>

</html>