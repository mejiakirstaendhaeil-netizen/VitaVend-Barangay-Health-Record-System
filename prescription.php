<?php

include "admin_auth.php";

$search = "";

$sql = "SELECT
prescription.*,
consultation.consult_id,
patient.fullname

FROM prescription

INNER JOIN consultation
ON prescription.consultation_id = consultation.consultation_id

INNER JOIN patient
ON consultation.patient_id = patient.patient_id";

if(isset($_GET['search']) && !empty($_GET['search'])){

$search = mysqli_real_escape_string($conn,$_GET['search']);

$sql .= " WHERE patient.fullname LIKE '%$search%'";

}

$sql .= " ORDER BY prescription.prescription_id DESC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<title>Prescription Management</title>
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

<!-- ROLE SAFE DASHBOARD -->
<li>
<a href="<?php echo ($_SESSION['role']=="administrator")
? "admin_dashboard.php"
: "health_worker_dashboard.php"; ?>">
🏠 Dashboard
</a>
</li>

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

<h1>💊 Prescription Management</h1>

<p>Manage prescribed medicines.</p>

<br>

<?php

if(isset($_GET['success'])){
echo "<div class='success'>✔ Prescription Added Successfully!</div>";
}

if(isset($_GET['updated'])){
echo "<div class='success'>✔ Prescription Updated Successfully!</div>";
}

if(isset($_GET['deleted'])){
echo "<div class='success'>✔ Prescription Deleted Successfully!</div>";
}

?>

<form method="GET">

<input type="text"
name="search"
placeholder="Search Patient"
value="<?php echo htmlspecialchars($search); ?>">

<button class="login-btn" type="submit">Search</button>

</form>

<br>

<a href="add_prescription.php"
class="login-btn"
style="display:inline-block;width:230px;text-align:center;">

+ Add Prescription

</a>

<br><br>

<table>

<tr>
<th>ID</th>
<th>Patient</th>
<th>Consultation</th>
<th>Medicine</th>
<th>Dosage</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['prescription_id']; ?></td>
<td><?php echo htmlspecialchars($row['fullname']); ?></td>
<td><?php echo htmlspecialchars($row['consult_id']); ?></td>
<td><?php echo htmlspecialchars($row['medicine']); ?></td>
<td><?php echo htmlspecialchars($row['dosage']); ?></td>

<td>

<div class="action-buttons">

<a class="edit-btn"
href="edit_prescription.php?id=<?php echo $row['prescription_id']; ?>">
✏ Edit
</a>

<a class="delete-btn"
onclick="return confirm('Delete this prescription?');"
href="delete_prescription.php?id=<?php echo $row['prescription_id']; ?>">
🗑 Delete
</a>

</div>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>