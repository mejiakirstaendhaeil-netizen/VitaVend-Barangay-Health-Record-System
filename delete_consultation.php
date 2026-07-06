<?php

include "admin_auth.php";

$id=$_GET['id'];

mysqli_query(
$conn,
"DELETE FROM consultation
WHERE consultation_id='$id'"
);

header("Location: consultation.php?deleted=1");
exit();

?>