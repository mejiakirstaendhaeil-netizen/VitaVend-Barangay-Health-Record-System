<?php

include "admin_auth.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"
SELECT *
FROM consultation
WHERE consultation_id='$id'
");

$data = mysqli_fetch_assoc($result);

$patients = mysqli_query($conn,"
SELECT patient_id, fullname
FROM patient
ORDER BY fullname
");

if(isset($_POST['update'])){

    $patient_id = $_POST['patient_id'];
    $consult_id = $_POST['consult_id'];
    $diagnosis = $_POST['diagnosis'];
    $address = $_POST['address'];
    $notes = $_POST['notes'];

    mysqli_query($conn,"
    UPDATE consultation
    SET

    patient_id='$patient_id',
    consult_id='$consult_id',
    diagnosis='$diagnosis',
    address='$address',
    notes='$notes'

    WHERE consultation_id='$id'
    ");

    header("Location: consultation.php?updated=1");
    exit();

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Edit Consultation</title>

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

✏ Edit Consultation

</h1>

<form method="POST">

<label>Patient</label>

<br><br>

<select name="patient_id" required>

<?php

while($row=mysqli_fetch_assoc($patients)){

?>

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

<?php

}

?>

</select>

<br><br>

<input

type="text"

name="consult_id"

value="<?php echo htmlspecialchars($data['consult_id']); ?>"

required>

<br><br>

<input

type="text"

name="diagnosis"

value="<?php echo htmlspecialchars($data['diagnosis']); ?>"

required>

<br><br>

<textarea

name="address"

required><?php echo htmlspecialchars($data['address']); ?></textarea>

<br><br>

<textarea

name="notes"

required><?php echo htmlspecialchars($data['notes']); ?></textarea>

<br><br>

<button

class="login-btn"

name="update">

Update Consultation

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