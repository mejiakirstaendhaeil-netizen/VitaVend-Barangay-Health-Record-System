<?php

include "admin_auth.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"
SELECT *
FROM medical_history
WHERE history_id='$id'
");

$data = mysqli_fetch_assoc($result);

$patients = mysqli_query($conn,"
SELECT patient_id,fullname
FROM patient
ORDER BY fullname ASC
");

if(isset($_POST['update'])){

    $patient_id = $_POST['patient_id'];
    $illness = trim($_POST['illness']);
    $description = trim($_POST['description']);

    mysqli_query($conn,"
    UPDATE medical_history
    SET
    patient_id='$patient_id',
    illness='$illness',
    description='$description'
    WHERE history_id='$id'
    ");

    header("Location: medical_history.php?updated=1");
    exit();

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Edit Medical History</title>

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

✏ Edit Medical History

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
name="illness"
value="<?php echo htmlspecialchars($data['illness']); ?>"
required>

<br><br>

<textarea
name="description"
required><?php echo htmlspecialchars($data['description']); ?></textarea>

<br><br>

<button
class="login-btn"
name="update">

Update Medical History

</button>

<a
href="medical_history.php"
class="login-btn"
style="margin-left:10px;">

Cancel

</a>

</form>

</div>

</body>

</html>