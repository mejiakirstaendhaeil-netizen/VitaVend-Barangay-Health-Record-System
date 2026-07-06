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

if(isset($_POST['save'])){

$username=trim($_POST['username']);

$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$role="health_worker";

$check=mysqli_query($conn,"
SELECT *
FROM user_account
WHERE username='$username'");

if(mysqli_num_rows($check)>0){

die("Username already exists.");

}

mysqli_query($conn,"
INSERT INTO user_account
(username,password,role)

VALUES

('$username','$password','$role')
");

header("Location: users.php");

exit();

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Add Health Worker</title>

<link rel="stylesheet" href="dashboard.css">

</head>

<body>

<div class="sidebar">

<div class="logo-area">

<img src="images/logo.png" class="logo">

<h2>VitaVend</h2>

<p>Barangay Health System</p>

</div>

</div>

<div class="content">

<h1>

➕ Add Health Worker

</h1>

<form method="POST">

<input

type="text"

name="username"

placeholder="Username"

required>

<br><br>

<input

type="password"

name="password"

placeholder="Password"

required>

<br><br>

<button

name="save"

class="login-btn">

Create Account

</button>

</form>

</div>

</body>

</html>