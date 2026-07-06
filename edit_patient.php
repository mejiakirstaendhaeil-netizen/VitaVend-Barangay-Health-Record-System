<?php

include "admin_auth.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"
SELECT *
FROM consultation
WHERE consultation_id='$id'
");

$row = mysqli_fetch_assoc($result);

$patients = mysqli_query($conn,"
SELECT *
FROM patient
ORDER BY fullname
");

if(isset($_POST['update'])){

    $patient=$_POST['patient_id'];
    $consult=$_POST['consult_id'];
    $diagnosis=$_POST['diagnosis'];
    $address=$_POST['address'];
    $notes=$_POST['notes'];

    mysqli_query($conn,"
    UPDATE consultation
    SET
    patient_id='$patient',
    consult_id='$consult',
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

<li><a href="logout.php">🚪 Logout</a></li>

</ul>

</div>

<div class="content">

<h1>

✏ Edit Consultation

</h1>

<form method="POST">

<select name="patient_id" required>

<?php

while($p=mysqli_fetch_assoc($patients)){

?>

<option
value="<?php echo $p['patient_id']; ?>"

<?php

if($row['patient_id']==$p['patient_id'])

echo "selected";

?>

>

<?php echo htmlspecialchars($p['fullname']); ?>

</option>

<?php

}

?>

</select>

<br><br>

<input
type="text"
name="consult_id"

value="<?php echo htmlspecialchars($row['consult_id']); ?>"

required>

<br><br>

<input
type="text"
name="diagnosis"

value="<?php echo htmlspecialchars($row['diagnosis']); ?>"

required>

<br><br>

<textarea
name="address"

required><?php echo htmlspecialchars($row['address']); ?></textarea>

<br><br>

<textarea
name="notes"

required><?php echo htmlspecialchars($row['notes']); ?></textarea>

<br><br>

<button

class="login-btn"

name="update">

Update Consultation

</button>

</form>

</div>

</body>

</html>