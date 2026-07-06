<?php

include "db.php";

$fullname=$_POST['fullname'];

$birthdate=$_POST['birthdate'];

$gender=$_POST['gender'];

$address=$_POST['address'];

$username=$_POST['username'];

$password=password_hash(

$_POST['password'],

PASSWORD_DEFAULT

);

$role="patient";

/* CHECK USERNAME */

$check=mysqli_query(

$conn,

"SELECT *

FROM user_account

WHERE username='$username'"

);

if(mysqli_num_rows($check)>0){

die("Username already exists.");

}

/* INSERT USER */

mysqli_query(

$conn,

"INSERT INTO user_account

(username,password,role)

VALUES

('$username','$password','$role')"

);

/* GET USER ID */

$user_id=mysqli_insert_id($conn);

/* INSERT PATIENT */

mysqli_query(

$conn,

"INSERT INTO patient

(user_id,fullname,birthdate,gender,address)

VALUES

(

'$user_id',

'$fullname',

'$birthdate',

'$gender',

'$address'

)"

);

echo "

<h2>

Registration Successful!

</h2>

<a href='login.php'>

Login Now

</a>

";

?>