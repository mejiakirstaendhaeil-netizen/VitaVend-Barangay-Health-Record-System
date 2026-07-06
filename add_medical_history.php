<?php

include "admin_auth.php";

if(isset($_POST['save'])){

    $patient_id = $_POST['patient_id'];
    $illness = trim($_POST['illness']);
    $description = trim($_POST['description']);

    mysqli_query($conn,"
    INSERT INTO medical_history
    (patient_id,illness,description)

    VALUES

    ('$patient_id','$illness','$description')
    ");

    header("Location: medical_history.php?success=1");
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

<title>Add Medical History</title>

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

<h1>📄 Add Medical History</h1>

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
name="illness"
placeholder="Illness"
required>

<br><br>

<textarea
name="description"
placeholder="Description"
required></textarea>

<br><br>

<button
class="login-btn"
name="save">

Save Medical History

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