<?php

include "admin_auth.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"
SELECT *
FROM immunization
WHERE immunization_id='$id'
");

$data = mysqli_fetch_assoc($result);

$patients = mysqli_query($conn,"
SELECT patient_id,fullname
FROM patient
ORDER BY fullname ASC
");

if(isset($_POST['update'])){

    $patient_id = $_POST['patient_id'];
    $vaccine_name = trim($_POST['vaccine_name']);
    $dose_number = $_POST['dose_number'];
    $date_given = $_POST['date_given'];

    mysqli_query($conn,"
    UPDATE immunization
    SET
    patient_id='$patient_id',
    vaccine_name='$vaccine_name',
    dose_number='$dose_number',
    date_given='$date_given'
    WHERE immunization_id='$id'
    ");

    header("Location: immunization.php?updated=1");
    exit();

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Edit Immunization</title>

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

✏ Edit Immunization

</h1>

<form method="POST">

<label>Patient</label>

<br><br>

<select name="patient_id" required>

<?php while($row=mysqli_fetch_assoc($patients)){ ?>

<option
value="<?php echo $row['patient_id']; ?>"

<?php

if($row['patient_id']==$data['patient_id']){

echo "selected";

}

?>

>

<?php echo htmlspecialchars($row['fullname']); ?>

</option>

<?php } ?>

</select>

<br><br>

<input

type="text"

name="vaccine_name"

value="<?php echo htmlspecialchars($data['vaccine_name']); ?>"

required>

<br><br>

<input

type="number"

name="dose_number"

value="<?php echo $data['dose_number']; ?>"

required>

<br><br>

<input

type="date"

name="date_given"

value="<?php echo $data['date_given']; ?>"

required>

<br><br>

<button

class="login-btn"

name="update">

Update Immunization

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