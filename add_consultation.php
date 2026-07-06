<?php

include "admin_auth.php";

if(isset($_POST['save'])){

    $patient_id = $_POST['patient_id'];
    $consult_id = $_POST['consult_id'];
    $diagnosis = $_POST['diagnosis'];
    $address = $_POST['address'];
    $notes = $_POST['notes'];

    mysqli_query($conn,"
    INSERT INTO consultation
    (patient_id,consult_id,diagnosis,address,notes)

    VALUES

    ('$patient_id','$consult_id','$diagnosis','$address','$notes')
    ");

    header("Location: consultation.php?success=1");
    exit();

}

$patients = mysqli_query($conn,"
SELECT patient_id,fullname
FROM patient
ORDER BY fullname");

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Add Consultation</title>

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

<li>

<a href="users.php">

👥 User Accounts

</a>

</li>

<?php } ?>

<li>

<a href="logout.php">

🚪 Logout

</a>

</li>

</ul>

</div>

<div class="content">

<h1>

➕ Add Consultation

</h1>

<form method="POST">

<label>Patient</label>

<br><br>

<select name="patient_id" required>

<option value="">

Select Patient

</option>

<?php while($row=mysqli_fetch_assoc($patients)){ ?>

<option value="<?php echo $row['patient_id']; ?>">

<?php echo htmlspecialchars($row['fullname']); ?>

</option>

<?php } ?>

</select>

<br><br>

<input

type="text"

name="consult_id"

placeholder="Example: CONS-0001"

required>

<br><br>

<input

type="text"

name="diagnosis"

placeholder="Diagnosis"

required>

<br><br>

<textarea

name="address"

placeholder="Address"

required></textarea>

<br><br>

<textarea

name="notes"

placeholder="Consultation Notes"

required></textarea>

<br><br>

<button

name="save"

class="login-btn">

Save Consultation

</button>

<a

href="consultation.php"

class="login-btn"

style="margin-left:10px;">

Cancel

</a>

</form>

</div>

</body>

</html>