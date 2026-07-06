<?php

include "admin_auth.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"
SELECT *
FROM prescription
WHERE prescription_id='$id'
");

$data = mysqli_fetch_assoc($result);

$consultations = mysqli_query($conn,"
SELECT
consultation.consultation_id,
consultation.consult_id,
patient.fullname

FROM consultation

INNER JOIN patient
ON consultation.patient_id = patient.patient_id

ORDER BY consultation.consultation_id DESC
");

if(isset($_POST['update'])){

    $consultation_id = $_POST['consultation_id'];
    $medicine = trim($_POST['medicine']);
    $dosage = trim($_POST['dosage']);

    mysqli_query($conn,"
    UPDATE prescription
    SET
    consultation_id='$consultation_id',
    medicine='$medicine',
    dosage='$dosage'
    WHERE prescription_id='$id'
    ");

    header("Location: prescription.php?updated=1");
    exit();

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Prescription</title>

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

✏ Edit Prescription

</h1>

<form method="POST">

<label>Consultation</label>

<br><br>

<select name="consultation_id" required>

<?php

while($row=mysqli_fetch_assoc($consultations)){

?>

<option
value="<?php echo $row['consultation_id']; ?>"

<?php

if($row['consultation_id']==$data['consultation_id']){

echo "selected";

}

?>

>

<?php

echo htmlspecialchars($row['consult_id']);

echo " - ";

echo htmlspecialchars($row['fullname']);

?>

</option>

<?php

}

?>

</select>

<br><br>

<input

type="text"

name="medicine"

value="<?php echo htmlspecialchars($data['medicine']); ?>"

required>

<br><br>

<input

type="text"

name="dosage"

value="<?php echo htmlspecialchars($data['dosage']); ?>"

required>

<br><br>

<button

class="login-btn"

name="update">

Update Prescription

</button>

<a

href="prescription.php"

class="login-btn"

style="margin-left:10px;">

Cancel

</a>

</form>

</div>

</body>

</html>