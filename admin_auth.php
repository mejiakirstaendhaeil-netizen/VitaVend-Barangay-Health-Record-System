<?php

session_start();

if (!isset($_SESSION['role'])) {

    header("Location: login.php");
    exit();

}

/*
Administrator
Health Worker

can access admin pages.
*/

if (
    $_SESSION['role'] != "administrator" &&
    $_SESSION['role'] != "health_worker"
) {

    header("Location: login.php");
    exit();

}

include "db.php";

?>