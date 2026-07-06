<?php

include "admin_auth.php";

if(isset($_POST['save'])){

    $patient_id = $_POST['patient_id'];
    $vaccine_name = trim($_POST['vaccine_name']);
    $dose_number = $_POST['dose_number'];
    $date_given = $_POST['date_given'];

    mysqli_query($conn,"
    INSERT INTO immunization
    (patient_id,vaccine_name,dose_number,date_given)

    VALUES

    ('$patient_id','$vaccine_name','$dose_number','$date_given')
    ");

    header("Location: immunization.php?success=1");
    exit();

}

$patients = mysqli_query($conn,"
SELECT patient_id,fullname
FROM patient
ORDER BY fullname ASC");

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Immunization</title>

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

<li><a href="admin_dashboard.php">🏠 Dashboard</a></li>

<li><a href="patients.php">👤 Patients</a></li>

<li><a href="consultation.php">🩺 Consultation</a></li>

<li><a href="prescription.php">💊 Prescription</a></li>

<li><a href="immunization.php">💉 Immunization</a></li>

<li><a href="medical_history.php">📄 Medical History</a></li>

<?php if($_SESSION['role']=="administrator"){ ?>

<li><a href="users.php">👥 User Accounts</a></li>

<?php } ?>

<li><a href="logout.php">🚪 Logout</a></li>

</ul>

</div>

<div class="content">

<h1>

💉 Add Immunization

</h1>

<form method="POST">

<label>Patient</label>

<br><br>

<select name="patient_id" required>

<option value="">Select Patient</option>

<?php while($row=mysqli_fetch_assoc($patients)){ ?>

<option value="<?php echo $row['patient_id']; ?>">

<?php echo htmlspecialchars($row['fullname']); ?>

</option>

<?php } ?>

</select>

<br><br>

<input

type="text"

name="vaccine_name"

placeholder="Vaccine Name"

required>

<br><br>

<input

type="number"

name="dose_number"

placeholder="Dose Number"

required>

<br><br>

<input

type="date"

name="date_given"

required>

<br><br>

<button

class="login-btn"

name="save">

Save Immunization

</button>

<a

href="immunization.php"

class="login-btn"

style="margin-left:10px;">

Cancel

</a>

</form>

</div>

</body>

</html>