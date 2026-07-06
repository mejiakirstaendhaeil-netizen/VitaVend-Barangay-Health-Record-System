<?php

include "admin_auth.php";

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM medical_history
WHERE history_id='$id'
");

header("Location: medical_history.php?deleted=1");

exit();

?>