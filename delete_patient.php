<?php

include "admin_auth.php";

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM patient
WHERE patient_id='$id'
");

header("Location: patients.php?deleted=1");
exit();

?>