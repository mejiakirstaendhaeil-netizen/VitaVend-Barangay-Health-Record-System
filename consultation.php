<?php

include "admin_auth.php";

$search="";

$sql="SELECT consultation.*, patient.fullname

FROM consultation

INNER JOIN patient
ON consultation.patient_id = patient.patient_id";

if(isset($_GET['search']) && !empty($_GET['search'])){

$search=mysqli_real_escape_string($conn,$_GET['search']);

$sql.=" WHERE patient.fullname LIKE '%$search%'";

}

$sql.=" ORDER BY consultation.consultation_id DESC";

$result=mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<title>Consultation Management</title>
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

<!-- FIXED DASHBOARD LINK (ROLE SAFE) -->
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

<h1>🩺 Consultation Management</h1>

<p>Manage patient consultation records.</p>

<br>

<?php

if(isset($_GET['success'])){
echo "<div class='success'>✔ Consultation Added Successfully!</div>";
}

if(isset($_GET['updated'])){
echo "<div class='success'>✔ Consultation Updated Successfully!</div>";
}

if(isset($_GET['deleted'])){
echo "<div class='success'>✔ Consultation Deleted Successfully!</div>";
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

<a href="add_consultation.php"
class="login-btn"
style="display:inline-block;width:230px;text-align:center;">

+ Add Consultation

</a>

<br><br>

<table>

<tr>
<th>ID</th>
<th>Patient</th>
<th>Consultation No.</th>
<th>Diagnosis</th>
<th>Address</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['consultation_id']; ?></td>
<td><?php echo htmlspecialchars($row['fullname']); ?></td>
<td><?php echo htmlspecialchars($row['consult_id']); ?></td>
<td><?php echo htmlspecialchars($row['diagnosis']); ?></td>
<td><?php echo htmlspecialchars($row['address']); ?></td>

<td>

<div class="action-buttons">

<a class="edit-btn"
href="edit_consultation.php?id=<?php echo $row['consultation_id']; ?>">
✏ Edit
</a>

<a class="delete-btn"
onclick="return confirm('Delete this consultation?');"
href="delete_consultation.php?id=<?php echo $row['consultation_id']; ?>">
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