<?php

session_start();

include "db.php";

if($_SERVER["REQUEST_METHOD"] != "POST"){

    header("Location: login.php");
    exit();

}

$username = trim($_POST['username']);
$password = $_POST['password'];

/* Prevent SQL injection improvement */
$username = mysqli_real_escape_string($conn, $username);

$sql = "SELECT * FROM user_account WHERE username='$username' LIMIT 1";
$result = mysqli_query($conn,$sql);

if($result && mysqli_num_rows($result) == 1){

    $user = mysqli_fetch_assoc($result);

    if(password_verify($password, $user['password'])){

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        /* ROLE ROUTING FIXED */
        if($user['role'] == "administrator"){

            header("Location: admin_dashboard.php");
            exit();

        }
        elseif($user['role'] == "health_worker"){

            header("Location: health_worker_dashboard.php");
            exit();

        }
        elseif($user['role'] == "patient"){

            header("Location: patient_dashboard.php");
            exit();

        }
        else {

            /* fallback safety */
            header("Location: login.php");
            exit();

        }

    } else {

        echo "<script>
        alert('Wrong password!');
        window.location='login.php';
        </script>";

    }

} else {

    echo "<script>
    alert('User not found!');
    window.location='login.php';
    </script>";

}

?>