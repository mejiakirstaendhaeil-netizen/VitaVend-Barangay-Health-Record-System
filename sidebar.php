<?php

if(!isset($_SESSION)){
    session_start();
}

/* Dashboard depends on role */

if($_SESSION['role']=="administrator"){

    $dashboard="admin_dashboard.php";

}else{

    $dashboard="health_worker_dashboard.php";

}

?>

<div class="sidebar">

<div class="logo-area">

<img src="images/logo.png" class="logo">

<h2>VitaVend</h2>

<p>Barangay Health System</p>

</div>

<ul>

<li>
<a href="<?php echo $dashboard; ?>">
🏠 Dashboard
</a>
</li>

<li>
<a href="patients.php">
👤 Patients
</a>
</li>

<li>
<a href="consultation.php">
🩺 Consultation
</a>
</li>

<li>
<a href="prescription.php">
💊 Prescription
</a>
</li>

<li>
<a href="immunization.php">
💉 Immunization
</a>
</li>

<li>
<a href="medical_history.php">
📄 Medical History
</a>
</li>

<?php if($_SESSION['role']=="administrator"){ ?>

<li>
<a href="users.php">
👥 User Accounts
</a>
</li>

<li>
<a href="reports.php">
📊 System Reports
</a>
</li>

<?php } ?>

<li>
<a href="logout.php">
🚪 Logout
</a>
</li>

</ul>

</div>