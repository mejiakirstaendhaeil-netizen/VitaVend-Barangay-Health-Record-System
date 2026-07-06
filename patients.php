<?php

include "admin_auth.php";

$search = "";

$sql = "SELECT * FROM patient";

if(isset($_GET['search']) && !empty($_GET['search'])){

    $search = mysqli_real_escape_string($conn,$search = $_GET['search']);

    $sql .= " WHERE fullname LIKE '%$search%'";

}

$sql .= " ORDER BY fullname ASC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Patient Registry</title>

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

<li>

<a href="<?php echo ($_SESSION['role']=="administrator")
? "admin_dashboard.php"
: "health_worker_dashboard.php"; ?>">

🏠 Dashboard

</a>

</li>

<li><a href="patients.php">👤 Patient Registry</a></li>

<li><a href="consultation.php">🩺 Consultation</a></li>

<li><a href="prescription.php">💊 Prescription</a></li>

<li><a href="immunization.php">💉 Immunization</a></li>

<li><a href="medical_history.php">📄 Medical History</a></li>

<?php if($_SESSION['role']=="administrator"){ ?>

<li><a href="users.php">👥 User Accounts</a></li>

<li><a href="reports.php">📊 System Reports</a></li>

<?php } ?>

<li><a href="logout.php">🚪 Logout</a></li>

</ul>

</div>

<div class="content">

<h1>

👤 Patient Registry

</h1>

<p>

View all registered patients in the Barangay Health System.

</p>

<br>

<div class="welcome-box">

<h2>

ℹ Patient Registration Process

</h2>

<p>

Patients create their own account using the <strong>Register</strong> page.

Once registered, they automatically become part of the Patient Registry.

Barangay Health Workers search for registered patients before recording consultations, prescriptions, immunizations, and medical history.

</p>

</div>

<br>

<?php

if(isset($_GET['updated'])){

echo "<div class='success'>✔ Patient Updated Successfully!</div>";

}

if(isset($_GET['deleted'])){

echo "<div class='success'>✔ Patient Deleted Successfully!</div>";

}

?>

<form method="GET">

<input

type="text"

name="search"

placeholder="Search Registered Patient"

value="<?php echo htmlspecialchars($search); ?>">

<button

class="login-btn"

type="submit">

Search

</button>

</form>

<br>

<table>

<tr>

<th>ID</th>

<th>Full Name</th>

<th>Birthdate</th>

<th>Gender</th>

<th>Address</th>

<th>Action</th>

</tr>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['patient_id']; ?></td>

<td><?php echo htmlspecialchars($row['fullname']); ?></td>

<td><?php echo $row['birthdate']; ?></td>

<td><?php echo htmlspecialchars($row['gender']); ?></td>

<td><?php echo htmlspecialchars($row['address']); ?></td>

<td>

<div class="action-buttons">

<a

class="edit-btn"

href="edit_patient.php?id=<?php echo $row['patient_id']; ?>">

✏ Edit

</a>

<?php if($_SESSION['role']=="administrator"){ ?>

<a

class="delete-btn"

href="delete_patient.php?id=<?php echo $row['patient_id']; ?>"

onclick="return confirm('Delete this patient?');">

🗑 Delete

</a>

<?php } ?>

</div>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6">

No registered patients found.

</td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>