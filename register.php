<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Patient Registration</title>

<link rel="stylesheet" href="login.css">

</head>

<body>

<div class="login-container">

<img
src="images/logo.png"
class="logo"
alt="Logo">

<h1>VitaVend</h1>

<p class="subtitle">

Barangay Health System

</p>

<div class="quote">

<p>

<strong>

"Juan for All, All for Juan."

</strong>

</p>

<small>

Kalusugan ng bawat Juan,
Responsibilidad ng bawat isa.

</small>

</div>

<form
action="save_user.php"
method="POST">

<input
type="text"
name="fullname"
placeholder="Full Name"
required>

<input
type="date"
name="birthdate"
required>

<select
name="gender"
required>

<option value="">

Select Gender

</option>

<option value="Male">

Male

</option>

<option value="Female">

Female

</option>

</select>

<textarea
name="address"
placeholder="Address"
required></textarea>

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button
class="login-btn">

REGISTER

</button>

</form>

<div class="divider">

<span>

OR

</span>

</div>

<p>

Already have an account?

<a href="login.php">

Login Here

</a>

</p>

</div>

</body>

</html>