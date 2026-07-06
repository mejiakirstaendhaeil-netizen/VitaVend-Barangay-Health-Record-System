<?php

include "db.php";

/* Delete existing admin if it exists */

mysqli_query($conn,"DELETE FROM user_account WHERE username='admin'");

/* Create new administrator account */

$username = "admin";

$password = password_hash("admin123", PASSWORD_DEFAULT);

$role = "administrator";

$sql = "INSERT INTO user_account(username,password,role)
VALUES('$username','$password','$role')";

if(mysqli_query($conn,$sql)){

    echo "<h2>Administrator account created successfully!</h2>";

    echo "<br>";

    echo "Username: <b>admin</b>";

    echo "<br>";

    echo "Password: <b>admin123</b>";

}else{

    echo mysqli_error($conn);

}

?>