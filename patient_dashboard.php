<?php

include "patient_auth.php";

/* GET PATIENT INFORMATION */

$user_id = $_SESSION['user_id'];

$patientQuery = mysqli_query($conn,"
SELECT *
FROM patient
WHERE user_id='$user_id'
LIMIT 1
");

$patient = mysqli_fetch_assoc($patientQuery);

if(!$patient){
    die("Patient profile not found.");
}

$patient_id = $patient['patient_id'];

/* CONSULTATIONS */

$consultations = mysqli_query($conn,"
SELECT *
FROM consultation
WHERE patient_id='$patient_id'
ORDER BY consultation_id DESC
");

/* PRESCRIPTIONS */

$prescriptions = mysqli_query($conn,"
SELECT prescription.*, consultation.consult_id

FROM prescription

INNER JOIN consultation

ON prescription.consultation_id=consultation.consultation_id

WHERE consultation.patient_id='$patient_id'

ORDER BY prescription.prescription_id DESC
");

/* IMMUNIZATION */

$immunizations = mysqli_query($conn,"
SELECT *
FROM immunization
WHERE patient_id='$patient_id'
ORDER BY immunization_id DESC
");

/* MEDICAL HISTORY */

$history = mysqli_query($conn,"
SELECT *
FROM medical_history
WHERE patient_id='$patient_id'
ORDER BY history_id DESC
");

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Patient Dashboard</title>

<link rel="stylesheet" href="dashboard.css">

</head>

<body>

<div class="sidebar">

<div class="logo-area">

<img src="images/logo.png" class="logo">

<h2>VitaVend</h2>

<p>My Health Dashboard</p>

</div>

<ul>

<li><a href="patient_dashboard.php">🏠 Dashboard</a></li>

<li><a href="logout.php">🚪 Logout</a></li>

</ul>

</div>

<div class="content">

<h1>

👋 Welcome,

<?php echo htmlspecialchars($patient['fullname']); ?>

</h1>

<p>

Welcome to your personal health dashboard.
Here you can securely view your profile, consultations,
prescriptions, immunization records, and medical history.

</p>

<br>

<div class="cards">

<div class="card">

<h3>Gender</h3>

<h2>

<?php echo htmlspecialchars($patient['gender']); ?>

</h2>

</div>

<div class="card">

<h3>Birthdate</h3>

<h2>

<?php echo htmlspecialchars($patient['birthdate']); ?>

</h2>

</div>

</div>

<br>

<div class="welcome-box">

<h2>👤 My Profile</h2>

<p>

<strong>Full Name:</strong>

<?php echo htmlspecialchars($patient['fullname']); ?>

<br><br>

<strong>Address:</strong>

<?php echo htmlspecialchars($patient['address']); ?>

<br><br>

<strong>Username:</strong>

<?php echo htmlspecialchars($_SESSION['username']); ?>

</p>

</div>

<br>

<h2>🩺 Consultation Records</h2>

<table>

<tr>

<th>Consultation No.</th>

<th>Diagnosis</th>

<th>Notes</th>

</tr>

<?php while($row=mysqli_fetch_assoc($consultations)){ ?>

<tr>

<td><?php echo htmlspecialchars($row['consult_id']); ?></td>

<td><?php echo htmlspecialchars($row['diagnosis']); ?></td>

<td><?php echo htmlspecialchars($row['notes']); ?></td>

</tr>

<?php } ?>

</table>

<br>

<h2>💊 Prescriptions</h2>

<table>

<tr>

<th>Consultation</th>

<th>Medicine</th>

<th>Dosage</th>

</tr>

<?php while($row=mysqli_fetch_assoc($prescriptions)){ ?>

<tr>

<td><?php echo htmlspecialchars($row['consult_id']); ?></td>

<td><?php echo htmlspecialchars($row['medicine']); ?></td>

<td><?php echo htmlspecialchars($row['dosage']); ?></td>

</tr>

<?php } ?>

</table>

<br>

<h2>💉 Immunization Records</h2>

<table>

<tr>

<th>Vaccine</th>

<th>Dose</th>

<th>Date</th>

</tr>

<?php while($row=mysqli_fetch_assoc($immunizations)){ ?>

<tr>

<td><?php echo htmlspecialchars($row['vaccine_name']); ?></td>

<td><?php echo htmlspecialchars($row['dose_number']); ?></td>

<td><?php echo htmlspecialchars($row['date_given']); ?></td>

</tr>

<?php } ?>

</table>

<br>

<h2>📄 Medical History</h2>

<table>

<tr>

<th>Illness</th>

<th>Description</th>

</tr>

<?php while($row=mysqli_fetch_assoc($history)){ ?>

<tr>

<td><?php echo htmlspecialchars($row['illness']); ?></td>

<td><?php echo htmlspecialchars($row['description']); ?></td>

</tr>

<?php } ?>

</table>

<br>

<div class="welcome-box">

<h2>

❤️ Stay Healthy!

</h2>

<p>

Thank you for using VitaVend Barangay Health System.

Always follow your prescribed medications and attend your scheduled consultations.

If you have concerns about your health, please visit your Barangay Health Center.

</p>

</div>

</div>

</body>

</html>