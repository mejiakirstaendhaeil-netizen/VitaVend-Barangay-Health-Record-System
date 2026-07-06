<?php

include "admin_auth.php";

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM immunization
WHERE immunization_id='$id'"
);

header("Location: immunization.php?deleted=1");

exit();

?>