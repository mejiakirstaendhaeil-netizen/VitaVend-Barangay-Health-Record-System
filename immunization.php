<?php

include "admin_auth.php";

$search = "";

$sql = "SELECT immunization.*, patient.fullname

FROM immunization

INNER JOIN patient
ON immunization.patient_id = patient.patient_id";

if(isset($_GET['search']) && !empty($_GET['search'])){

$search = mysqli_real_escape_string($conn,$_GET['search']);

$sql .= " WHERE patient.fullname LIKE '%$search%'";

}

$sql .= " ORDER BY immunization.immunization_id DESC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<title>Immunization Management</title>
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

<h1>💉 Immunization Management</h1>

<p>Manage immunization records.</p>

<br>

<?php

if(isset($_GET['success'])){
echo "<div class='success'>✔ Immunization Added Successfully!</div>";
}

if(isset($_GET['updated'])){
echo "<div class='success'>✔ Immunization Updated Successfully!</div>";
}

if(isset($_GET['deleted'])){
echo "<div class='success'>✔ Immunization Deleted Successfully!</div>";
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

<a href="add_immunization.php"
class="login-btn"
style="display:inline-block;width:230px;text-align:center;">

+ Add Immunization

</a>

<br><br>

<table>

<tr>
<th>ID</th>
<th>Patient</th>
<th>Vaccine</th>
<th>Dose</th>
<th>Date Given</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['immunization_id']; ?></td>
<td><?php echo htmlspecialchars($row['fullname']); ?></td>
<td><?php echo htmlspecialchars($row['vaccine_name']); ?></td>
<td><?php echo $row['dose_number']; ?></td>
<td><?php echo $row['date_given']; ?></td>

<td>

<div class="action-buttons">

<a class="edit-btn"
href="edit_immunization.php?id=<?php echo $row['immunization_id']; ?>">
✏ Edit
</a>

<a class="delete-btn"
onclick="return confirm('Delete this record?');"
href="delete_immunization.php?id=<?php echo $row['immunization_id']; ?>">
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