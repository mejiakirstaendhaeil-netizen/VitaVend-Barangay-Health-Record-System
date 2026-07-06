<?php

session_start();

if (!isset($_SESSION['role'])) {

    header("Location: login.php");
    exit();

}

if ($_SESSION['role'] != "patient") {

    header("Location: login.php");
    exit();

}

include "db.php";

?>