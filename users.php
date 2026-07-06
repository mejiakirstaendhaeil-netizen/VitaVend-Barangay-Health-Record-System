<?php

session_start();

if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['role']!="administrator"){
    header("Location: admin_dashboard.php");
    exit();
}

include "db.php";

$result=mysqli_query($conn,"
SELECT user_id,username,role
FROM user_account
ORDER BY user_id ASC");

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>User Management</title>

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

<li><a href="users.php">👥 User Accounts</a></li>

<li><a href="logout.php">🚪 Logout</a></li>

</ul>

</div>

<div class="content">

<h1>👥 User Management</h1>

<p>Create and manage Health Worker accounts.</p>

<br>

<a href="add_user.php"
class="login-btn"
style="display:inline-block;width:240px;text-align:center;">

+ Add Health Worker

</a>

<br><br>

<table>

<tr>

<th>ID</th>

<th>Username</th>

<th>Role</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['user_id']; ?></td>

<td><?php echo htmlspecialchars($row['username']); ?></td>

<td><?php echo ucfirst(str_replace("_"," ",$row['role'])); ?></td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>