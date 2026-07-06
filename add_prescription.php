<?php

include "admin_auth.php";

if(isset($_POST['save'])){

    $consultation_id = $_POST['consultation_id'];
    $medicine = trim($_POST['medicine']);
    $dosage = trim($_POST['dosage']);

    mysqli_query($conn,"
    INSERT INTO prescription
    (consultation_id,medicine,dosage)

    VALUES

    ('$consultation_id','$medicine','$dosage')
    ");

    header("Location: prescription.php?success=1");
    exit();

}

$consultations=mysqli_query($conn,"
SELECT

consultation.consultation_id,
consultation.consult_id,
patient.fullname

FROM consultation

INNER JOIN patient

ON consultation.patient_id=patient.patient_id

ORDER BY consultation.consultation_id DESC

");

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Prescription</title>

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

💊 Add Prescription

</h1>

<form method="POST">

<label>

Select Consultation

</label>

<br><br>

<select

name="consultation_id"

required>

<option value="">

Select Consultation

</option>

<?php

while($row=mysqli_fetch_assoc($consultations)){

?>

<option value="<?php echo $row['consultation_id']; ?>">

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

placeholder="Medicine"

required>

<br><br>

<input

type="text"

name="dosage"

placeholder="Dosage"

required>

<br><br>

<button

class="login-btn"

name="save">

Save Prescription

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